<?php

namespace Tests\Feature;

use App\Exceptions\ExpiredPageResponse;
use App\Http\Controllers\Admin\TeacherActivityController;
use App\Models\ActivityLog;
use App\Models\Application;
use App\Models\School;
use App\Models\SiteSetting;
use App\Models\Teacher;
use App\Models\User;
use App\Services\ActivityLogger;
use App\Support\VideoUrl;
use App\Support\WebImage;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ExpoRegressionTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function teacher(string $status = 'active'): User
    {
        $user = User::factory()->create(['role' => 'teacher']);
        Teacher::create(['user_id' => $user->id, 'phone' => '123', 'status' => $status]);

        return $user;
    }

    private function school(array $attributes = []): School
    {
        $user = User::factory()->create(['role' => 'school']);

        return School::create($attributes + [
            'user_id' => $user->id,
            'name' => 'Test School',
            'slug' => School::uniqueSlug('Test School'),
            'is_published' => true,
            'approved_at' => now(),
        ])->refresh();
    }

    private function cv(string $name = 'cv.pdf'): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, "%PDF-1.4\n%%EOF");
    }

    // --- Security -----------------------------------------------------------

    #[DataProvider('loginRoutes')]
    public function test_every_login_form_is_rate_limited(string $route, string $role): void
    {
        $user = User::factory()->create(['role' => $role]);

        for ($i = 0; $i < 5; $i++) {
            $this->post(route($route), ['email' => $user->email, 'password' => 'wrong']);
        }

        $this->post(route($route), ['email' => $user->email, 'password' => 'password'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public static function loginRoutes(): array
    {
        return [
            'school' => ['login', 'school'],
            'teacher' => ['teacher.login.store', 'teacher'],
            'admin' => ['admin.login.store', 'admin'],
        ];
    }

    public function test_teacher_and_admin_can_log_in(): void
    {
        $this->post(route('teacher.login.store'), ['email' => $this->teacher()->email, 'password' => 'password'])
            ->assertRedirect(route('home', absolute: false));
        $this->post(route('logout'));

        $this->post(route('admin.login.store'), ['email' => $this->admin()->email, 'password' => 'password'])
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_either_door_takes_people_to_their_own_place(): void
    {
        // Asked for a school page first, then signed in as a teacher.
        $this->get(route('school.dashboard'));
        $this->post(route('login'), ['email' => $this->teacher()->email, 'password' => 'password'])
            ->assertRedirect(route('home', absolute: false));
        $this->post(route('logout'));

        $this->post(route('teacher.login.store'), ['email' => $this->school()->user->email, 'password' => 'password'])
            ->assertRedirect(route('school.dashboard', absolute: false));
        $this->post(route('logout'));

        $this->post(route('login'), ['email' => $this->teacher('suspended')->email, 'password' => 'password'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    #[DataProvider('placesWithoutQuickSignIn')]
    public function test_quick_sign_in_is_refused_away_from_the_developers_computer(bool $switchedOn, string $env, string $address, string $host): void
    {
        $teacher = $this->teacher();
        config(['app.dev_sign_in' => $switchedOn]);
        $this->app['env'] = $env;
        $server = ['REMOTE_ADDR' => $address, 'HTTP_X_FORWARDED_FOR' => '127.0.0.1'];

        $this->actingAs($teacher)->withServerVariables($server)->get("http://{$host}/")->assertOk()->assertDontSee('dev/sign-in', false);
        $this->withoutMiddleware(ValidateCsrfToken::class)
            ->withServerVariables($server)->post("http://{$host}/dev/sign-in/teacher")->assertNotFound();
        $this->assertAuthenticatedAs($teacher);
    }

    public static function placesWithoutQuickSignIn(): array
    {
        return [
            'not switched on' => [false, 'local', '127.0.0.1', 'localhost'],
            'live environment' => [true, 'production', '127.0.0.1', 'localhost'],
            'visitor from elsewhere' => [true, 'local', '203.0.113.5', 'localhost'],
            'public address behind a proxy' => [true, 'local', '127.0.0.1', 'expo.example.com'],
        ];
    }

    public function test_account_switch_signs_out_and_opens_the_chosen_login(): void
    {
        $teacher = $this->teacher();
        config(['app.dev_sign_in' => true]);
        $this->app['env'] = 'local';
        $this->withoutMiddleware(ValidateCsrfToken::class);

        $this->get(route('login'))->assertSee('dev/sign-in', false);

        foreach ([
            'teacher' => route('login', ['as' => 'teacher']),
            'school' => route('login', ['as' => 'school']),
            'admin' => route('admin.login'),
        ] as $role => $login) {
            $this->actingAs($teacher)->get(route('home'))->assertSee("dev/sign-in/{$role}", false);
            $this->post(route('dev.sign-in', $role))->assertRedirect($login);
            $this->assertGuest();
            $this->get($login)->assertOk();
        }

        $this->post(route('dev.sign-in', 'nobody'))->assertNotFound();
    }

    public function test_non_admin_cannot_use_the_admin_login(): void
    {
        $this->post(route('admin.login.store'), ['email' => $this->teacher()->email, 'password' => 'password'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_password_is_not_flashed_when_the_wrong_login_form_is_used(): void
    {
        $this->post(route('login'), ['email' => $this->admin()->email, 'password' => 'password'])
            ->assertSessionHasErrors('email');

        $this->assertArrayNotHasKey('password', session('_old_input'));
    }

    public function test_login_tab_cannot_carry_script(): void
    {
        $this->withSession(['_old_input' => ['tab' => "x', y: alert(1), z: '"]])
            ->get(route('login'))
            ->assertOk()
            ->assertDontSee('alert(1)', false);
    }

    public function test_admin_sees_new_activity_on_the_next_page_load(): void
    {
        $admin = $this->admin();
        Queue::fake();

        ActivityLogger::log('school.registered', '<img src=x onerror=alert(1)> registered');

        // Stored during the request, so no worker has to be running.
        Queue::assertNothingPushed();
        $this->assertSame(1, $admin->unreadNotifications()->count());

        // The description holds names typed by the public: always escaped.
        $this->actingAs($admin)->get(route('admin.schools.index'))
            ->assertOk()
            ->assertSee('<img src=x onerror=alert(1)> registered')
            ->assertDontSee('<img src=x onerror=alert(1)>', false);
    }

    public function test_visitors_get_a_small_copy_and_the_original_is_kept(): void
    {
        if (! WebImage::supported()) {
            $this->markTestSkipped('Needs the gd extension with WebP support.');
        }

        Storage::fake('public');
        $school = $this->school();
        $upload = UploadedFile::fake()->image('logo.jpg', 2400, 1200);
        $path = WebImage::store($upload, 'logos');
        $school->update(['logo_path' => $path]);

        $this->assertSame([800, 400], array_slice(getimagesize(Storage::disk('public')->path($path.'.webp')), 0, 2));
        $this->assertSame([2400, 1200], array_slice(getimagesize(Storage::disk('public')->path($path)), 0, 2));
        $this->assertStringEndsWith($path.'.webp', $school->logoUrl());

        // Images from before this existed are picked up by the command, once.
        Storage::disk('public')->delete($path.'.webp');
        $this->assertStringEndsWith($path, $school->logoUrl());
        $this->artisan('app:optimize-images')->expectsOutputToContain('1 web copies made')->assertSuccessful();
        $this->artisan('app:optimize-images')->expectsOutputToContain('0 web copies made')->assertSuccessful();

        $school->deleteWithFiles();
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_booths_show_programs_and_gallery_photos_of_public_schools_only(): void
    {
        Storage::fake('public');
        $schools = ['open' => $this->school(), 'hidden' => $this->school(['is_published' => false])];

        foreach ($schools as $key => $school) {
            $school->programs()->create(['title' => "Program $key", 'description' => '<b>Details</b>']);
            $school->galleryImages()->create(['path' => "gallery/$key.jpg"]);
        }

        $this->actingAs($this->teacher())->get('/')
            ->assertOk()
            ->assertSee('Program open')
            ->assertSee('<b>Details</b>')
            ->assertSee('gallery/open.jpg')
            ->assertDontSee('Program hidden')
            ->assertDontSee('gallery/hidden.jpg');
    }

    public function test_gallery_photos_get_a_thumbnail_that_is_deleted_with_them(): void
    {
        if (! WebImage::supported()) {
            $this->markTestSkipped('The gd extension is not enabled.');
        }

        Storage::fake('public');
        $path = WebImage::store(UploadedFile::fake()->image('photo.jpg', 1200, 900), 'gallery');

        $this->assertStringEndsWith($path.'.thumb.webp', WebImage::thumbUrl($path));
        $this->assertSame(480, getimagesize(Storage::disk('public')->path($path.'.thumb.webp'))[0]);
        $this->assertTrue(WebImage::isCopy($path.'.thumb.webp'));

        WebImage::delete($path);
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_an_unreadable_image_never_blocks_an_upload(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('logos/broken.png', 'not an image');

        $this->assertFalse(WebImage::optimize('logos/broken.png'));
        $this->assertStringEndsWith('logos/broken.png', WebImage::url('logos/broken.png'));
    }

    public function test_registration_flood_is_limited_with_a_friendly_message(): void
    {
        for ($i = 0; $i < 300; $i++) {
            $this->post(route('register'), []);
        }

        $this->from(route('register'))->post(route('register'), ['school_name' => 'Kept', 'password' => 'secret-1'])
            ->assertRedirect(route('register'))
            ->assertSessionHasErrors(['email' => 'Too many sign-ups right now. Please try again in a minute.']);

        $this->assertSame('Kept', session('_old_input.school_name'));
        $this->assertArrayNotHasKey('password', session('_old_input'));
    }

    public function test_applications_are_limited_per_teacher_not_per_address(): void
    {
        $school = $this->school();
        $first = User::factory()->create(['role' => 'teacher']);
        $second = User::factory()->create(['role' => 'teacher']);

        for ($i = 0; $i < 10; $i++) {
            $this->actingAs($first)->postJson(route('apply.store', $school), [])->assertStatus(422);
        }

        $this->actingAs($first)->postJson(route('apply.store', $school), [])->assertStatus(429)
            ->assertJsonPath('message', 'You are sending applications too quickly. Please wait a minute and try again.');
        $this->actingAs($second)->postJson(route('apply.store', $school), [])->assertStatus(422);
    }

    public function test_the_last_admin_cannot_delete_their_account(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->delete(route('profile.destroy'), ['password' => 'password'])
            ->assertSessionHasErrorsIn('userDeletion', 'password');
        $this->assertModelExists($admin);
        $this->assertAuthenticatedAs($admin);

        $this->admin();
        $this->actingAs($admin)->delete(route('profile.destroy'), ['password' => 'password'])->assertRedirect('/');
        $this->assertModelMissing($admin);
    }

    public function test_school_cannot_publish_itself_before_approval(): void
    {
        SiteSetting::set('require_admin_approval', true);
        $school = $this->school(['is_published' => false, 'approved_at' => null]);

        $this->actingAs($school->user)->post(route('school.booth.publish'))->assertSessionHasErrors('publish');
        $this->assertFalse($school->refresh()->is_published);

        $school->update(['approved_at' => now()]);
        $this->actingAs($school->user)->post(route('school.booth.publish'))->assertSessionHasNoErrors();
        $this->assertTrue($school->refresh()->is_published);
    }

    public function test_school_can_publish_and_unpublish_from_its_dashboard(): void
    {
        $school = $this->school();

        $this->actingAs($school->user)->get(route('school.dashboard'))
            ->assertSee(route('school.booth.unpublish'))->assertDontSee(route('school.booth.publish'));
        $this->post(route('school.booth.unpublish'))->assertSessionHasNoErrors();
        $this->assertFalse($school->refresh()->is_published);

        $this->get(route('school.dashboard'))->assertSee(route('school.booth.publish'));
        $this->post(route('school.booth.publish'))->assertSessionHasNoErrors();
        $this->assertTrue($school->refresh()->is_published);
    }

    public function test_booth_only_reads_as_pending_when_approval_is_required(): void
    {
        $school = $this->school(['is_published' => false, 'approved_at' => null]);
        $this->assertSame('Unpublished', $school->boothStatusLabel());

        SiteSetting::set('require_admin_approval', true);
        $this->assertSame('Pending Approval', $school->boothStatusLabel());
    }

    public function test_school_cannot_undo_an_admin_unpublish(): void
    {
        $school = $this->school();
        $admin = $this->admin();
        $this->actingAs($admin)->post(route('admin.schools.unpublish', $school));

        $this->actingAs($school->user)->post(route('school.booth.publish'))->assertSessionHasErrors('publish');
        $this->assertFalse($school->refresh()->is_published);
        $this->flushSession();
        $this->actingAs($school->user)->get(route('school.dashboard'))
            ->assertSee('An administrator has unpublished your booth')
            ->assertDontSee(route('school.booth.publish'));

        $this->actingAs($admin)->post(route('admin.schools.publish', $school));
        $this->assertTrue($school->refresh()->is_published);

        $this->actingAs($school->user)->post(route('school.booth.unpublish'));
        $this->actingAs($school->user)->post(route('school.booth.publish'))->assertSessionHasNoErrors();
        $this->assertTrue($school->refresh()->is_published);
    }

    public function test_failed_backup_is_reported_and_leaves_nothing_behind(): void
    {
        $this->app->useStoragePath($storage = sys_get_temp_dir().'/expo-backup-'.uniqid());

        // The test database is SQLite, which the command does not support.
        $this->artisan('app:backup-database')->assertFailed();

        $this->assertSame([], glob($storage.'/app/backups/*'));
        $this->assertSame('system.backup_failed', ActivityLog::latest('id')->value('action'));
        File::deleteDirectory($storage);
    }

    public function test_only_web_links_are_accepted(): void
    {
        $school = $this->school();
        $data = ['name' => 'Test School', 'school_type' => 'national'];

        $this->actingAs($school->user)->put(route('school.booth.update'), $data + ['zoom_url' => 'file://server/share'])
            ->assertSessionHasErrors('zoom_url');
        $this->put(route('school.booth.update'), $data + ['zoom_url' => 'https://zoom.us/j/123'])
            ->assertSessionHasNoErrors();
    }

    // --- Crashes and data loss ----------------------------------------------

    public function test_overlong_user_agents_are_trimmed_to_fit_the_log(): void
    {
        $this->withHeader('User-Agent', str_repeat('é', 400))
            ->post(route('teacher.login.store'), ['email' => $this->teacher()->email, 'password' => 'password']);

        $this->assertSame(255, mb_strlen(ActivityLog::where('action', 'teacher.logged_in')->sole()->user_agent));
    }

    public function test_setting_defaults_do_not_leak_between_callers(): void
    {
        $this->assertSame('first', SiteSetting::get('unset_key', 'first'));
        $this->assertSame('second', SiteSetting::get('unset_key', 'second'));
        $this->assertNull(SiteSetting::get('unset_key'));

        SiteSetting::set('unset_key', 'stored');
        $this->assertSame('stored', SiteSetting::get('unset_key', 'second'));

        SiteSetting::set('unset_key', null);
        $this->assertNull(SiteSetting::get('unset_key', 'second'));
    }

    public function test_reapplying_replaces_the_cv_and_keeps_one_application(): void
    {
        Storage::fake('local');
        $school = $this->school();
        $teacher = $this->teacher();

        $this->actingAs($teacher)->postJson(route('apply.store', $school), ['cv' => $this->cv()])->assertOk();
        $first = Application::sole()->cv_path;

        $this->postJson(route('apply.store', $school), ['cv' => $this->cv('new.pdf')])->assertOk();
        $second = Application::sole();

        $this->assertSame('new.pdf', $second->cv_original_name);
        Storage::disk('local')->assertMissing($first);
        Storage::disk('local')->assertExists($second->cv_path);
    }

    public function test_the_last_cv_can_be_sent_to_another_school(): void
    {
        Storage::fake('local');
        [$one, $two] = [$this->school(), $this->school()];
        $teacher = $this->teacher();
        $this->actingAs($teacher);

        // Nothing sent yet: a file is still needed.
        $this->postJson(route('apply.store', $one), ['use_last_cv' => 1])->assertJsonValidationErrors('cv');

        $this->postJson(route('apply.store', $one), ['cv' => $this->cv('mine.pdf')])->assertOk()->assertJson(['cv_name' => 'mine.pdf']);
        $this->get(route('home'))->assertSee('mine.pdf');
        $this->postJson(route('apply.store', $two), ['use_last_cv' => 1])->assertOk();

        [$first, $second] = Application::orderBy('id')->get()->all();
        $this->assertSame('mine.pdf', $second->cv_original_name);
        $this->assertNotSame($first->cv_path, $second->cv_path);
        Storage::disk('local')->assertExists([$first->cv_path, $second->cv_path]);

        // Never somebody else's CV.
        $this->actingAs($this->teacher())->postJson(route('apply.store', $two), ['use_last_cv' => 1])->assertJsonValidationErrors('cv');

        // Sending it again to the same school replaces that school's copy only.
        $this->actingAs($teacher)->postJson(route('apply.store', $two), ['use_last_cv' => 1])->assertOk();
        Storage::disk('local')->assertMissing($second->cv_path);
        Storage::disk('local')->assertExists([$first->cv_path, $second->refresh()->cv_path]);
    }

    public function test_opening_a_cv_does_not_change_which_one_was_sent_last(): void
    {
        Storage::fake('local');
        [$one, $two] = [$this->school(), $this->school()];
        $teacher = $this->teacher();

        $this->actingAs($teacher)->postJson(route('apply.store', $one), ['cv' => $this->cv('old.pdf')])->assertOk();
        $this->travel(1)->hours();
        $this->postJson(route('apply.store', $two), ['cv' => $this->cv('new.pdf')])->assertOk();
        $this->travel(1)->hours();

        $this->actingAs($one->user)->get(route('school.applications.cv', Application::where('school_id', $one->id)->sole()))->assertOk();
        $this->assertNotNull(Application::where('school_id', $one->id)->value('viewed_at'));
        $this->assertSame('new.pdf', $teacher->teacher->lastCv()->cv_original_name);
    }

    public function test_missing_cv_file_is_a_404(): void
    {
        Storage::fake('local');
        $school = $this->school();
        $application = $school->applications()->create([
            'applicant_name' => 'A', 'applicant_email' => 'a@example.com',
            'cv_path' => 'cvs/gone.pdf', 'cv_original_name' => 'gone.pdf',
        ]);

        $this->actingAs($school->user)->get(route('school.applications.cv', $application))->assertNotFound();
        $this->actingAs($this->admin())->get(route('admin.applications.cv', $application))->assertNotFound();
    }

    #[DataProvider('schoolDeleters')]
    public function test_deleting_a_school_removes_its_files(bool $byAdmin): void
    {
        Storage::fake('local');
        Storage::fake('public');
        $school = $this->school(['logo_path' => 'logos/a.png']);
        $owner = $school->user;
        $school->galleryImages()->create(['path' => 'gallery/a.png']);
        $school->applications()->create([
            'applicant_name' => 'A', 'applicant_email' => 'a@example.com',
            'cv_path' => 'cvs/a.pdf', 'cv_original_name' => 'a.pdf',
        ]);
        Storage::disk('public')->put('logos/a.png', 'x');
        Storage::disk('public')->put('gallery/a.png', 'x');
        Storage::disk('local')->put('cvs/a.pdf', 'x');

        $byAdmin
            ? $this->actingAs($this->admin())->delete(route('admin.schools.destroy', $school))
            : $this->actingAs($owner)->delete(route('profile.destroy'), ['password' => 'password']);

        $this->assertDatabaseEmpty('schools');
        $this->assertModelMissing($owner);
        Storage::disk('public')->assertMissing(['logos/a.png', 'gallery/a.png']);
        Storage::disk('local')->assertMissing('cvs/a.pdf');
    }

    public static function schoolDeleters(): array
    {
        return ['by admin' => [true], 'by the school itself' => [false]];
    }

    // --- Behaviour ----------------------------------------------------------

    public function test_dashboard_sends_each_role_somewhere_it_may_go(): void
    {
        $this->actingAs($this->teacher())->get('/dashboard')->assertRedirect(route('home'));
        $this->actingAs($this->school()->user)->get('/dashboard')->assertRedirect(route('school.dashboard'));
        $this->actingAs($this->admin())->get('/dashboard')->assertRedirect(route('admin.dashboard'));
    }

    public function test_pages_render_for_each_role(): void
    {
        $school = $this->school();
        $teacher = $this->teacher();

        $this->actingAs($teacher)->get('/')->assertOk()->assertSee('Test School');
        $this->get('/profile')->assertOk()->assertDontSee(route('school.dashboard'));

        $this->actingAs($school->user)->get(route('school.dashboard'))->assertOk();
        $this->get('/profile')->assertOk()->assertSee(route('school.dashboard'));

        $this->actingAs($this->admin());
        foreach (['dashboard', 'schools.index', 'teachers.index', 'applications.index', 'homepage.edit', 'booth-settings.edit', 'activity.index'] as $page) {
            $this->get(route("admin.{$page}"))->assertOk();
        }
        $this->get(route('admin.schools.show', $school))->assertOk();
        $this->get(route('admin.schools.edit', $school))->assertOk();
    }

    public function test_suspended_teacher_cannot_reach_their_profile(): void
    {
        $this->actingAs($this->teacher('suspended'))->get('/profile')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_closed_registration_explains_itself(): void
    {
        SiteSetting::set('allow_registration', false);

        $this->followingRedirects()->get('/register')->assertOk()
            ->assertSee('School registration is currently closed');
    }

    public function test_suspended_schools_are_not_also_counted_as_unpublished(): void
    {
        $this->school(['is_published' => false, 'status' => 'suspended']);

        $this->actingAs($this->admin())->get(route('admin.dashboard'))
            ->assertViewHas('unpublishedSchools', 0)
            ->assertViewHas('suspendedSchools', 1);
    }

    /** Multi-day buckets are the case where the newest one used to go missing. */
    public function test_chart_buckets_cover_the_whole_range(): void
    {
        $method = new \ReflectionMethod(TeacherActivityController::class, 'bucketIndexes');
        $offset = 8 * 3600;

        foreach ([1, 60, 720, 1440, 2880, 10080] as $minutes) {
            $size = $minutes * 60;

            for ($day = 1; $day <= 14; $day++) {
                $start = Carbon::parse("2026-08-{$day} 00:00", 'Asia/Kuala_Lumpur');
                $end = $start->copy()->addMinutes($minutes * 40 + 17);
                $indexes = $method->invoke(new TeacherActivityController, $start, $end, $offset, $size);

                $this->assertSame(intdiv($start->timestamp + $offset, $size), $indexes[0]);
                $this->assertSame(intdiv($end->timestamp + $offset, $size), end($indexes));
            }
        }
    }

    public function test_every_admin_page_opens(): void
    {
        $school = $this->school();
        $this->actingAs($this->admin());

        foreach ([
            route('admin.dashboard'), route('admin.settings.edit'), route('admin.schools.index'),
            route('admin.schools.create'), route('admin.schools.show', $school), route('admin.schools.edit', $school),
            route('admin.schools.programs.index', $school), route('admin.schools.gallery.index', $school),
            route('admin.teachers.index'), route('admin.applications.index'), route('admin.activity.index'),
            route('admin.homepage.edit'), route('admin.booth-settings.edit'),
        ] as $url) {
            $this->get($url)->assertOk();
        }

        $this->get(route('admin.settings.edit'))->assertSee('Guest access link')->assertSee('Maintenance mode');
    }

    public function test_every_school_page_opens(): void
    {
        $school = $this->school();
        $this->actingAs($school->user);

        foreach (['dashboard', 'booth.edit', 'programs.index', 'gallery.index', 'applications.index'] as $page) {
            $this->get(route("school.$page"))->assertOk();
        }
    }

    public function test_admin_and_school_areas_stay_in_english(): void
    {
        $this->actingAs($this->admin())->withCookie('locale', 'ar')
            ->get(route('admin.dashboard'))->assertOk()->assertSee('lang="en"', false);
    }

    public function test_maintenance_page_uses_the_visitors_language(): void
    {
        SiteSetting::set('dev_mode_enabled', true);

        $this->actingAs($this->teacher())->withCookie('locale', 'ar')
            ->get(route('home'))->assertStatus(503)->assertSee('dir="rtl"', false);
    }

    private function saveSettings(array $settings = [])
    {
        return $this->actingAs($this->admin())->from(route('admin.settings.edit'))->put(route('admin.settings.update'), $settings + [
            'site_name' => 'Expo', 'nav_logo_height' => 48, 'allow_registration' => 1, 'allow_applications' => 1,
        ]);
    }

    public function test_maintenance_mode_shows_the_right_page_to_everyone(): void
    {
        $school = $this->school();
        SiteSetting::set('guest_link_token', 'token');
        $this->saveSettings(['dev_mode_enabled' => 1, 'dev_mode_message' => 'Back at noon', 'dev_mode_message_ar' => 'نعود ظهرًا'])->assertSessionHasNoErrors();

        // Admins keep the normal site, with a reminder in their own area.
        $this->get(route('home'))->assertOk();
        $this->get(route('admin.dashboard'))->assertOk()->assertSee('Maintenance mode is on');
        auth()->logout();

        $this->get(route('home'))->assertStatus(503)->assertSee('Back at noon')->assertSee('School login');
        $this->get(route('login'))->assertOk();
        $this->get(route('admin.login'))->assertOk();
        $this->get(route('guest.enter', 'token'));
        $this->get(route('home'))->assertStatus(503);

        $this->actingAs($this->teacher());
        $this->get(route('home'))->assertStatus(503);
        $this->postJson(route('apply.store', $school))->assertStatus(503)->assertJson(['message' => 'Back at noon']);
        $this->withCookie('locale', 'ar')->get(route('home'))->assertSee('نعود ظهرًا')->assertDontSee('Back at noon');

        $this->actingAs($school->user);
        $this->get(route('home'))->assertStatus(503);
        $this->get(route('school.dashboard'))->assertOk();
        $this->get(route('profile.edit'))->assertOk();
    }

    public function test_maintenance_mode_ends_on_time_and_everywhere_at_once(): void
    {
        $this->saveSettings(['dev_mode_enabled' => 1, 'dev_mode_ends_at' => now()->addMinutes(10)->toIso8601String()])->assertSessionHasNoErrors();
        $teacher = $this->teacher();
        $this->actingAs($teacher)->get(route('home'))->assertStatus(503)->assertSee('data-seconds="600"', false);

        $this->travel(11)->minutes();
        $this->get(route('home'))->assertOk();
        $this->actingAs($this->admin())->get(route('admin.settings.edit'))
            ->assertDontSee('Maintenance mode is on')
            ->assertDontSee('name="dev_mode_enabled" value="1" checked', false);
    }

    public function test_maintenance_mode_cannot_be_set_to_end_in_the_past(): void
    {
        $past = now()->subMinute()->toIso8601String();
        $this->saveSettings(['dev_mode_enabled' => 1, 'dev_mode_ends_at' => $past])->assertSessionHasErrors('dev_mode_ends_at');

        // Off: an old time is no obstacle, and is not kept for the next maintenance.
        $this->saveSettings(['dev_mode_ends_at' => $past])->assertSessionHasNoErrors();
        $this->assertNull(SiteSetting::get('dev_mode_ends_at'));
    }

    public function test_switches_stay_as_set_when_a_save_needs_correcting(): void
    {
        $this->followingRedirects();
        $page = $this->saveSettings(['site_name' => '', 'allow_registration' => null, 'require_admin_approval' => 1]);

        $page->assertSee('name="require_admin_approval" value="1" checked', false)
            ->assertSee('name="allow_applications" value="1" checked', false)
            ->assertDontSee('name="allow_registration" value="1" checked', false);
    }

    public function test_settings_that_would_break_the_site_are_refused(): void
    {
        $this->saveSettings(['support_whatsapp' => 'call me'])->assertSessionHasErrors('support_whatsapp');
        $this->saveSettings(['nav_logo_height' => 5000])->assertSessionHasErrors('nav_logo_height');
        $this->saveSettings(['support_whatsapp' => '+971 (50) 123-4567'])->assertSessionHasNoErrors();
    }

    public function test_the_show_opens_with_the_welcome_and_little_text(): void
    {
        $school = $this->school();
        $school->update(['full_description' => 'A long story about the school']);
        SiteSetting::set('hero_headline', 'Where schools meet');
        SiteSetting::set('hero_description', 'An introduction');
        SiteSetting::set('schools_heading_highlight', 'Career Expo');

        $page = $this->actingAs($this->teacher())->get(route('home'))->assertOk()
            ->assertSeeInOrder(['id="top"', 'Career Expo', 'Where schools meet', $school->name, 'id="schools"', 'id="about"', 'An introduction'], false);
        $stage = \Illuminate\Support\Str::between($page->getContent(), 'id="top"', 'id="schools"');

        $this->assertStringNotContainsString('A long story', $stage);
        $this->assertStringNotContainsString('An introduction', $stage);
    }

    // --- Busy moments --------------------------------------------------------

    public function test_the_same_sign_up_twice_at_once_is_explained(): void
    {
        // The other sign-up lands between this one's check and its save.
        User::creating(function (User $user) {
            User::flushEventListeners();
            User::factory()->create(['email' => $user->email]);
        });

        $this->from(route('teacher.register'))->post(route('teacher.register.store'), [
            'name' => 'Twice', 'phone' => '1', 'email' => 'twice@example.test',
            'password' => 'Passw0rd!x', 'password_confirmation' => 'Passw0rd!x',
        ])->assertRedirect(route('teacher.register'))
            ->assertSessionHasErrors(['email' => 'The email has already been taken.']);

        $this->assertArrayNotHasKey('password', session('_old_input'));
    }

    public function test_two_schools_can_take_the_same_name_at_once(): void
    {
        $first = $this->school();
        School::creating(fn (School $school) => $school->slug === 'same-name' && ! School::where('slug', 'same-name')->exists()
            ? School::withoutEvents(fn () => $first->update(['slug' => 'same-name']))
            : null);

        $second = School::createWithSlug(['user_id' => User::factory()->create(['role' => 'school'])->id, 'name' => 'Same Name']);
        School::flushEventListeners();

        $this->assertSame('same-name', $first->refresh()->slug);
        $this->assertMatchesRegularExpression('/^same-name-[a-z0-9]{5}$/', $second->slug);
    }

    public function test_a_cv_waits_for_the_one_being_sent_and_never_hangs(): void
    {
        Storage::fake('local');
        $teacher = $this->teacher();
        $lock = Cache::lock("apply:{$teacher->teacher->id}", 60);
        $lock->get();
        \Illuminate\Support\Sleep::fake(syncWithCarbon: true);

        $this->actingAs($teacher)->postJson(route('apply.store', $this->school()), ['cv' => $this->cv()])
            ->assertStatus(503)->assertJsonPath('message', 'Something went wrong. Please try again.');
        $this->assertSame([], Storage::disk('local')->allFiles());

        $lock->release();
        $this->postJson(route('apply.store', School::first()), ['cv' => $this->cv()])->assertOk();
    }

    public function test_a_failing_activity_log_never_fails_the_cv(): void
    {
        Storage::fake('local');
        ActivityLog::creating(fn () => throw new \RuntimeException('log is broken'));

        $this->actingAs($this->teacher())->postJson(route('apply.store', $this->school()), ['cv' => $this->cv()])->assertOk();
        ActivityLog::flushEventListeners();

        $this->assertSame(1, Application::count());
    }

    public function test_settings_left_stale_by_a_busy_moment_correct_themselves(): void
    {
        SiteSetting::set('site_name', 'New name');
        Cache::put('site_settings', ['site_name' => 'Old name'], 60);
        $this->travel(61)->seconds();
        Cache::memo()->forget('nothing');
        app()->forgetInstance('cache.memo');

        $this->assertSame('New name', SiteSetting::get('site_name'));

        SiteSetting::get('site_name');
        $this->travel(61)->seconds();
        $this->assertFalse(Cache::store()->has('site_settings'));
    }

    public function test_a_picture_that_cannot_be_saved_keeps_the_old_one(): void
    {
        Storage::fake('public');
        $school = $this->school(['logo_path' => 'logos/old.png']);
        Storage::disk('public')->put('logos/old.png', 'picture');
        $logo = \Mockery::mock(UploadedFile::fake()->image('new.png'))->makePartial();
        $logo->shouldReceive('store')->andReturn(false);

        try {
            WebImage::store($logo, 'logos');
            $this->fail('A failed upload has to be noticed.');
        } catch (\RuntimeException) {
            Storage::disk('public')->assertExists('logos/old.png');
        }

        $this->actingAs($school->user)->put(route('school.booth.update'), [
            'name' => 'Test School', 'school_type' => 'online', 'logo' => UploadedFile::fake()->image('new.png'),
        ])->assertSessionHasNoErrors();
        Storage::disk('public')->assertMissing('logos/old.png');
        Storage::disk('public')->assertExists($school->refresh()->logo_path);
    }

    public function test_only_the_school_opening_a_cv_marks_it_as_opened(): void
    {
        Storage::fake('local');
        $this->actingAs($this->teacher())->postJson(route('apply.store', $school = $this->school()), ['cv' => $this->cv()])->assertOk();

        $this->actingAs($this->admin())->get(route('admin.applications.cv', Application::sole()))->assertOk();
        $this->assertNull(Application::sole()->viewed_at);

        $this->actingAs($school->user)->get(route('school.applications.cv', Application::sole()))->assertOk();
        $this->assertNotNull(Application::sole()->viewed_at);
    }

    public function test_thousands_of_alerts_are_marked_read_in_one_go(): void
    {
        $admin = $this->admin();
        foreach (range(1, 5) as $i) {
            ActivityLogger::log('test', "Alert $i");
        }

        $this->actingAs($admin);
        \Illuminate\Support\Facades\DB::enableQueryLog();
        $this->post(route('admin.notifications.read-all'))->assertRedirect();

        $this->assertSame(0, $admin->unreadNotifications()->count());
        $this->assertLessThan(5, count(\Illuminate\Support\Facades\DB::getQueryLog()));
    }

    public function test_plain_http_visitors_are_moved_to_https(): void
    {
        config(['app.url' => 'https://expo.example.test']);

        $this->get('http://expo.example.test/login?as=school')->assertRedirect('https://expo.example.test/login?as=school');
        $this->get('https://expo.example.test/login')->assertOk();
        $this->get('http://expo.example.test/login', ['X-Forwarded-Proto' => 'https'])->assertOk();
        $this->get('http://expo.example.test/up')->assertOk();

        config(['app.url' => 'http://localhost']);
        $this->get('http://localhost/login')->assertOk();
    }

    public function test_error_pages_are_friendly_in_both_languages(): void
    {
        config(['app.debug' => false]);

        $this->get('/no-such-page')->assertNotFound()->assertSee('We could not find that page')->assertSee('لم نعثر على هذه الصفحة');
        $this->actingAs($this->teacher())->get(route('admin.dashboard'))->assertForbidden()->assertSee('not for your account');

        foreach (['429', '500', '503'] as $code) {
            $this->assertStringContainsString('Try again', view("errors.$code")->render());
        }
    }

    public function test_an_expired_form_explains_itself(): void
    {
        $stale = function (string $path, array $server = []) {
            $request = Request::create($path, 'POST', ['email' => 'a@example.test', 'password' => 'secret'], [], [], $server);
            $request->setLaravelSession(session()->driver());
            $request->setUserResolver(fn () => auth()->user());

            return ExpiredPageResponse::for($request);
        };

        $response = $stale('/teacher/login');
        $this->assertSame(302, $response->getStatusCode());
        $this->assertStringContainsString('try again', session('status'));

        $this->assertSame(419, $stale('/schools/x/apply', ['HTTP_ACCEPT' => 'application/json'])->getStatusCode());

        $admin = $this->admin();
        $this->actingAs($admin);
        $this->assertSame(route('admin.dashboard'), $stale('/teacher/login')->headers->get('Location'));
        $this->assertStringContainsString($admin->name, session('status'));
    }

    #[DataProvider('videoUrls')]
    public function test_video_links_are_embedded(string $url, ?string $expected): void
    {
        $this->assertSame($expected, VideoUrl::embedUrl($url));
    }

    public static function videoUrls(): array
    {
        $embed = 'https://www.youtube.com/embed/dQw4w9WgXcQ';

        return [
            ['https://www.youtube.com/watch?v=dQw4w9WgXcQ', $embed],
            ['https://m.youtube.com/watch?app=desktop&v=dQw4w9WgXcQ&t=5', $embed],
            ['https://youtu.be/dQw4w9WgXcQ?si=abc', $embed],
            ['https://www.youtube.com/shorts/dQw4w9WgXcQ', $embed],
            ['https://www.youtube.com/live/dQw4w9WgXcQ', $embed],
            ['https://vimeo.com/12345', 'https://player.vimeo.com/video/12345'],
            ['https://example.com/', null],
        ];
    }
}
