<x-admin-layout title="General Settings">
    @php
        // After a save that needs correcting, show the switches as they were just set.
        $on = fn (string $name, bool $default) => session()->hasOldInput() ? (bool) old($name) : (bool) ($settings[$name] ?? $default);
    @endphp

    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="grid items-start gap-6 lg:grid-cols-2">
            <div class="card p-6">
                <h2 class="card-title"><x-icon name="image" /> Branding</h2>

                <div class="mt-5 space-y-5">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="site_name" class="field-label">Expo name</label>
                            <input id="site_name" type="text" name="site_name" value="{{ old('site_name', $settings['site_name']) }}" required class="field mt-1.5 w-full">
                        </div>
                        <div>
                            <label for="site_name_ar" class="field-label">Expo name in Arabic <span class="font-normal text-gray-500">(optional)</span></label>
                            <input id="site_name_ar" type="text" dir="rtl" name="site_name_ar" value="{{ old('site_name_ar', $settings['site_name_ar'] ?? '') }}" class="field mt-1.5 w-full">
                        </div>
                    </div>

                    <div>
                        <label for="expo_logo" class="field-label">Expo logo</label>
                        <p class="hint">Shown at the top of every page. A wide logo on a white or transparent background looks best.</p>
                        @if (! empty($settings['expo_logo_path']))
                            <img src="{{ \App\Support\WebImage::url($settings['expo_logo_path']) }}" alt="Current logo" style="height: {{ $settings['nav_logo_height'] ?? 48 }}px;" class="mt-3 w-auto max-w-full rounded-lg border border-gray-200 object-contain">
                        @endif
                        <input id="expo_logo" type="file" name="expo_logo" accept="image/*" class="field-file mt-3 w-full">
                    </div>

                    <div>
                        <label for="nav_logo_height" class="field-label">Logo height in pixels</label>
                        <p class="hint">The width follows the logo's shape. 48 suits most logos.</p>
                        <input id="nav_logo_height" type="number" name="nav_logo_height" value="{{ old('nav_logo_height', $settings['nav_logo_height'] ?? 48) }}" min="16" max="120" required class="field mt-1.5 w-32">
                    </div>

                    <div class="border-t border-gray-100 pt-5">
                        <x-toggle name="show_site_name_in_nav" label="Show the expo name next to the logo" hint="Turn off if your logo already includes the name." :checked="$on('show_site_name_in_nav', true)" />
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="card p-6">
                    <h2 class="card-title"><x-icon name="shield" /> Access</h2>
                    <div class="mt-5 space-y-5 divide-y divide-gray-100 [&>*+*]:pt-5">
                        <x-toggle name="allow_registration" label="Allow new school registration" hint="When off, the public registration form is closed." :checked="$on('allow_registration', true)" />
                        <x-toggle name="allow_applications" label="Allow applications" hint="When off, teachers cannot submit new CVs." :checked="$on('allow_applications', true)" />
                        <x-toggle name="require_admin_approval" label="Require admin approval" hint="New schools stay unpublished until you approve them." :checked="$on('require_admin_approval', false)" />
                    </div>
                </div>

                <div class="card p-6">
                    <h2 class="card-title"><x-icon name="phone" /> WhatsApp support</h2>
                    <div class="mt-5 space-y-5">
                        <x-toggle name="support_whatsapp_enabled" label="Show the WhatsApp help button" hint="The floating button teachers and schools see on every page." :checked="$on('support_whatsapp_enabled', true)" />
                        <div>
                            <label for="support_whatsapp" class="field-label">WhatsApp number</label>
                            <p class="hint">Include the country code, e.g. +60177245793.</p>
                            <input id="support_whatsapp" type="text" name="support_whatsapp" placeholder="+60177245793" value="{{ old('support_whatsapp', $settings['support_whatsapp'] ?? '') }}" class="field mt-1.5 w-full max-w-xs">
                        </div>
                    </div>
                </div>
            </div>

            <div class="card p-6">
                <h2 class="card-title"><x-icon name="link" /> Link preview image</h2>
                <label for="link_preview_image" class="hint mt-1 block">Shown when your link is shared on WhatsApp or social media. Best at 1200×630.</label>
                @if (! empty($settings['link_preview_image_path']))
                    <img src="{{ \App\Support\WebImage::url($settings['link_preview_image_path']) }}" alt="Current link preview" class="mt-4 h-32 w-full max-w-xs rounded-lg border border-gray-200 object-cover">
                @endif
                <input id="link_preview_image" type="file" name="link_preview_image" accept="image/*" class="field-file mt-4 w-full">
            </div>

            <div class="card p-6">
                <h2 class="card-title"><x-icon name="clock" /> Reporting time zone</h2>
                <label for="expo_timezone" class="hint mt-1 block">Dates and times across the site are shown in this zone.</label>
                @php $currentTz = old('expo_timezone', $settings['expo_timezone'] ?? 'Asia/Kuala_Lumpur'); @endphp
                <select id="expo_timezone" name="expo_timezone" class="field mt-4 w-full max-w-sm">
                    @foreach (timezone_identifiers_list() as $tz)
                        <option value="{{ $tz }}" @selected($currentTz === $tz)>{{ $tz }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div id="maintenance" class="card scroll-mt-24 border-amber-300 p-6">
            <h2 class="card-title"><x-icon name="alert" class="!text-amber-700" /> Maintenance mode</h2>
            <div class="mt-5 grid gap-6 lg:grid-cols-2">
                <div class="space-y-5">
                    <x-toggle name="dev_mode_enabled" label="Take the site offline" hint="Teachers and visitors see a maintenance page. Schools can still sign in and prepare their booths. Admins see the normal site, so to check it, open the site in a private window." :checked="$on('dev_mode_enabled', false)" />
                    <div>
                        <label for="dev_mode_ends_at_local" class="field-label">Come back online at <span class="font-normal text-gray-500">(optional)</span></label>
                        <p class="hint">In your own local time. Visitors see a countdown. Leave blank to turn it off yourself.</p>
                        <input type="datetime-local" id="dev_mode_ends_at_local" class="field mt-1.5 w-full max-w-xs">
                        <input type="hidden" name="dev_mode_ends_at" id="dev_mode_ends_at_hidden" value="{{ old('dev_mode_ends_at', $settings['dev_mode_ends_at']) }}">
                    </div>
                </div>
                <div>
                    <label for="dev_mode_message" class="field-label">Message to visitors <span class="font-normal text-gray-500">(optional)</span></label>
                    <textarea id="dev_mode_message" name="dev_mode_message" rows="3" placeholder="We're making some updates behind the scenes. Please check back soon." class="field mt-1.5 w-full">{{ old('dev_mode_message', $settings['dev_mode_message']) }}</textarea>
                    <label for="dev_mode_message_ar" class="field-label mt-4 block">Message in Arabic <span class="font-normal text-gray-500">(optional)</span></label>
                    <textarea id="dev_mode_message_ar" name="dev_mode_message_ar" dir="rtl" rows="3" class="field mt-1.5 w-full">{{ old('dev_mode_message_ar', $settings['dev_mode_message_ar']) }}</textarea>
                </div>
            </div>
        </div>

            <script>
                (function () {
                    const pad = (n) => String(n).padStart(2, '0');

                    function toLocalInputValue(isoString) {
                        const d = new Date(isoString);
                        if (isNaN(d.getTime())) return '';
                        return `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}T${pad(d.getHours())}:${pad(d.getMinutes())}`;
                    }

                    // A datetime-local input submits a timezone-less wall-clock
                    // string, which the server would read as UTC. Each visible
                    // input therefore feeds a hidden field carrying a real UTC
                    // instant, and is seeded back from it on load.
                    const pairs = [
                        ['dev_mode_ends_at_local', 'dev_mode_ends_at_hidden'],
                    ];

                    pairs.forEach(([localId, hiddenId]) => {
                        const local = document.getElementById(localId);
                        const hidden = document.getElementById(hiddenId);
                        if (! local || ! hidden) return;

                        const sync = () => {
                            hidden.value = local.value ? new Date(local.value).toISOString() : '';
                        };

                        if (hidden.value) {
                            local.value = toLocalInputValue(hidden.value);
                        }

                        local.addEventListener('input', sync);
                        local.closest('form')?.addEventListener('submit', sync);
                    });
                })();
            </script>

        <button class="btn btn-primary px-8">Save Settings</button>
    </form>

    <div class="card mt-10 p-6">
        <h2 class="card-title"><x-icon name="link" /> Guest access link</h2>
        <p class="hint mt-1 max-w-3xl">Anyone with this link can view the expo without registering, but they can't submit a CV. In maintenance mode they see the maintenance page.</p>

        <div class="mt-4 flex flex-wrap items-center gap-3">
            <input id="guest-link-input" type="text" readonly value="{{ $guestLink }}" onclick="this.select()" aria-label="Guest access link" class="field min-w-0 flex-1 basis-64 bg-gray-50 font-mono">
            <button type="button" onclick="navigator.clipboard.writeText(document.getElementById('guest-link-input').value); this.textContent='Copied'; setTimeout(() => this.textContent='Copy', 1500);" class="btn btn-secondary">Copy</button>
            <form method="POST" action="{{ route('admin.guest-link.regenerate') }}" onsubmit="return confirm('This invalidates the current guest link — anyone using the old one will lose access. Continue?')">
                @csrf
                <button class="btn btn-danger-quiet">Create a new link</button>
            </form>
        </div>
    </div>
</x-admin-layout>
