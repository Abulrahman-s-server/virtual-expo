<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class GeneralSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'site_name' => ['required', 'string', 'max:255'],
            'site_name_ar' => ['nullable', 'string', 'max:255'],
            'support_whatsapp' => ['nullable', 'string', 'max:32', 'regex:/^\+?(?:[\s().-]*\d){7,15}\s*$/'],
            'support_whatsapp_enabled' => ['nullable', 'boolean'],
            'allow_registration' => ['nullable', 'boolean'],
            'allow_applications' => ['nullable', 'boolean'],
            'require_admin_approval' => ['nullable', 'boolean'],
            'link_preview_image' => ['nullable', 'image', 'max:2048'],
            'expo_logo' => ['nullable', 'image', 'max:2048'],
            'show_site_name_in_nav' => ['nullable', 'boolean'],
            'nav_logo_height' => ['required', 'integer', 'min:16', 'max:120'],
            'expo_timezone' => ['nullable', 'string', 'timezone'],
            'dev_mode_enabled' => ['nullable', 'boolean'],
            'dev_mode_message' => ['nullable', 'string', 'max:2000'],
            'dev_mode_message_ar' => ['nullable', 'string', 'max:2000'],
            'dev_mode_ends_at' => ['nullable', 'date', ...($this->boolean('dev_mode_enabled') ? ['after:now'] : [])],
        ];
    }

    public function messages(): array
    {
        return [
            'support_whatsapp.regex' => 'Enter the WhatsApp number with its country code, e.g. +60177245793.',
            'nav_logo_height.*' => 'The logo height must be between 16 and 120 pixels.',
            'dev_mode_ends_at.after' => 'The time to come back online has already passed. Choose a later time, or leave it blank.',
        ];
    }
}
