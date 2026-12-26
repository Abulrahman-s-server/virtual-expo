<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GeneralSettingsRequest;
use App\Models\SiteSetting;
use App\Services\ActivityLogger;
use App\Support\LocalTime;
use App\Support\Maintenance;
use App\Support\WebImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function edit(): View
    {
        $guestToken = SiteSetting::get('guest_link_token');

        if (! $guestToken) {
            $guestToken = Str::random(32);
            SiteSetting::set('guest_link_token', $guestToken);
        }

        return view('admin.settings', [
            'settings' => [
                'dev_mode_enabled' => Maintenance::isOn(),
                'dev_mode_ends_at' => Maintenance::endsAt()?->toIso8601String(),
            ] + SiteSetting::getMany([
                'site_name', 'site_name_ar', 'support_whatsapp', 'support_whatsapp_enabled',
                'allow_registration', 'allow_applications', 'require_admin_approval',
                'link_preview_image_path', 'expo_logo_path', 'show_site_name_in_nav', 'nav_logo_height',
                'expo_timezone', 'dev_mode_message', 'dev_mode_message_ar',
            ]),
            'guestLink' => route('guest.enter', $guestToken),
        ]);
    }

    public function update(GeneralSettingsRequest $request): RedirectResponse
    {
        $data = [
            'site_name' => $request->validated('site_name'),
            'site_name_ar' => $request->validated('site_name_ar'),
            'support_whatsapp' => $request->validated('support_whatsapp'),
            'support_whatsapp_enabled' => $request->boolean('support_whatsapp_enabled'),
            'allow_registration' => $request->boolean('allow_registration'),
            'allow_applications' => $request->boolean('allow_applications'),
            'require_admin_approval' => $request->boolean('require_admin_approval'),
            'show_site_name_in_nav' => $request->boolean('show_site_name_in_nav'),
            'nav_logo_height' => $request->validated('nav_logo_height'),
            'expo_timezone' => $request->validated('expo_timezone') ?: 'Asia/Kuala_Lumpur',
            'dev_mode_enabled' => $request->boolean('dev_mode_enabled'),
            'dev_mode_message' => $request->validated('dev_mode_message'),
            'dev_mode_message_ar' => $request->validated('dev_mode_message_ar'),
            // A time left behind would switch the next maintenance off at once.
            'dev_mode_ends_at' => $request->boolean('dev_mode_enabled') ? $request->validated('dev_mode_ends_at') : null,
        ];

        if ($request->hasFile('link_preview_image')) {
            $existing = SiteSetting::get('link_preview_image_path');
            if ($existing) {
                WebImage::delete($existing);
            }
            $data['link_preview_image_path'] = WebImage::store($request->file('link_preview_image'), 'site');
        }

        if ($request->hasFile('expo_logo')) {
            $existing = SiteSetting::get('expo_logo_path');
            if ($existing) {
                WebImage::delete($existing);
            }
            $data['expo_logo_path'] = WebImage::store($request->file('expo_logo'), 'site');
        }

        $wasDevMode = Maintenance::isOn();

        SiteSetting::setMany($data);

        if ($data['dev_mode_enabled'] && ! $wasDevMode) {
            ActivityLogger::log('admin.dev_mode_enabled', 'Admin turned on maintenance mode'.($data['dev_mode_ends_at'] ? ' until '.LocalTime::current()->local($data['dev_mode_ends_at'])->format('j F, H:i') : ''));
        } elseif (! $data['dev_mode_enabled'] && $wasDevMode) {
            ActivityLogger::log('admin.dev_mode_disabled', 'Admin turned off maintenance mode');
        }

        ActivityLogger::log('admin.settings_updated', 'Admin updated general site settings');

        return back()->with('status', 'Settings updated.');
    }

    public function regenerateGuestLink(): RedirectResponse
    {
        SiteSetting::set('guest_link_token', Str::random(32));

        ActivityLogger::log('admin.guest_link_regenerated', 'Admin regenerated the guest access link');

        return back()->with('status', 'Guest link regenerated. The previous link no longer works.');
    }
}
