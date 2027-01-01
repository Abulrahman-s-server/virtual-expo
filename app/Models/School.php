<?php

namespace App\Models;

use App\Support\WebImage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class School extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'school_type',
        'slug',
        'contact_person',
        'logo_path',
        'theme_color',
        'short_description',
        'full_description',
        'video_url',
        'website',
        'contact_email',
        'contact_phone',
        'address',
        'zoom_url',
        'is_published',
        'approved_at',
        'admin_unpublished_at',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'approved_at' => 'datetime',
            'admin_unpublished_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function programs(): HasMany
    {
        return $this->hasMany(Program::class)->orderBy('sort_order');
    }

    public function galleryImages(): HasMany
    {
        return $this->hasMany(GalleryImage::class)->orderBy('sort_order');
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function isVisible(): bool
    {
        return $this->is_published && $this->isActive();
    }

    public function isPendingApproval(): bool
    {
        return ! $this->is_published
            && ! $this->approved_at
            && ! $this->admin_unpublished_at
            && SiteSetting::get('require_admin_approval', false);
    }

    /**
     * Why the school may not publish its own booth right now, or null if it may.
     */
    public function publishBlockedReason(): ?string
    {
        return match (true) {
            $this->admin_unpublished_at !== null => 'An administrator has unpublished your booth. Please contact them to have it published again.',
            $this->isPendingApproval() => 'Your booth is awaiting administrator approval and cannot be published yet.',
            default => null,
        };
    }

    public function boothStatusLabel(): string
    {
        if ($this->is_published) {
            return 'Published';
        }

        return $this->isPendingApproval() ? 'Pending Approval' : 'Unpublished';
    }

    public function schoolTypeLabel(): string
    {
        return match ($this->school_type) {
            'national' => 'National',
            'international' => 'International',
            'online' => 'Online',
            default => '—',
        };
    }

    public function logoUrl(): ?string
    {
        return WebImage::url($this->logo_path);
    }

    /**
     * Delete the school's login, which cascades to the school and everything
     * under it, then the uploads those rows pointed at. The database goes
     * first so a failed delete never leaves live records without their files.
     */
    public function deleteWithFiles(): void
    {
        $public = $this->galleryImages()->pluck('path')->push($this->logo_path)->filter()->all();
        $private = $this->applications()->pluck('cv_path')->filter()->all();

        $this->user()->delete();

        WebImage::delete($public);
        Storage::disk('local')->delete($private);
    }

    public static function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'school';
        $slug = $base;
        $i = 1;
        while (static::where('slug', $slug)->exists()) {
            $slug = $base.'-'.(++$i);
        }

        return $slug;
    }

    /**
     * Create a school under a free web address. If another school takes the
     * same one in the same instant, a short random ending settles it.
     */
    public static function createWithSlug(array $attributes): static
    {
        $slug = static::uniqueSlug($attributes['name']);

        try {
            return static::create($attributes + ['slug' => $slug]);
        } catch (UniqueConstraintViolationException $e) {
            if (! preg_match('/schools[._]slug/', $e->getMessage())) {
                throw $e;
            }

            return static::create($attributes + ['slug' => $slug.'-'.Str::lower(Str::random(5))]);
        }
    }

    public function profileCompletion(): int
    {
        $fields = [
            $this->name,
            $this->logo_path,
            $this->full_description,
            $this->contact_email,
        ];

        $filled = count(array_filter($fields, fn ($v) => filled($v)));

        return (int) round(($filled / count($fields)) * 100);
    }
}
