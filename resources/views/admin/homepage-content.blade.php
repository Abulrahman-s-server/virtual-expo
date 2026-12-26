<x-admin-layout title="Homepage Content">
    <form method="POST" action="{{ route('admin.homepage.update') }}" enctype="multipart/form-data" class="max-w-3xl space-y-6">
        @csrf
        @method('PUT')

        <div class="card p-6">
            <h2 class="card-title">Headline and Photo</h2>
            <div class="mt-4 grid gap-4">
                <div>
                    <label for="f-hero_headline" class="field-label">Headline</label>
                    <p class="text-sm text-gray-500">A short line under the welcome on the homepage.</p>
                    <input id="f-hero_headline" type="text" name="hero_headline" value="{{ old('hero_headline', $settings['hero_headline']) }}" required class="mt-1 w-full field">
                    <label for="f-hero_headline_ar" class="mt-3 block text-sm font-medium text-gray-500">Arabic (optional)</label>
                    <input id="f-hero_headline_ar" type="text" dir="rtl" name="hero_headline_ar" value="{{ old('hero_headline_ar', $settings['hero_headline_ar'] ?? '') }}" class="mt-1 w-full field">
                </div>
                <div>
                    <label for="f-hero_description" class="field-label">Introduction</label>
                    <p class="text-sm text-gray-500">Shown at the start of the About section.</p>
                    <textarea id="f-hero_description" name="hero_description" rows="3" class="mt-1 w-full field">{{ old('hero_description', $settings['hero_description']) }}</textarea>
                    <label for="f-hero_description_ar" class="mt-3 block text-sm font-medium text-gray-500">Arabic (optional)</label>
                    <textarea id="f-hero_description_ar" dir="rtl" name="hero_description_ar" rows="3" class="mt-1 w-full field">{{ old('hero_description_ar', $settings['hero_description_ar'] ?? '') }}</textarea>
                </div>
                <div>
                    <div class="flex items-center justify-between">
                        <label for="hero-opacity" class="field-label">Photo shade</label>
                        <span class="text-sm font-semibold text-brand-700"><span id="hero-opacity-value">{{ $settings['hero_overlay_opacity'] ?? 70 }}</span>%</span>
                    </div>
                    <p class="text-sm text-gray-500">How dark the shade over the opening photo is. Higher makes the welcome easier to read.</p>
                    <input type="range" name="hero_overlay_opacity" id="hero-opacity" min="0" max="100" step="5" value="{{ old('hero_overlay_opacity', $settings['hero_overlay_opacity'] ?? 70) }}" class="mt-1 w-full">
                </div>
                <div>
                    <label for="f-site_background" class="field-label">Opening photo</label>
                    <p class="text-sm text-gray-500">The large photo behind the booths when the homepage opens, also used on the sign-in pages. A drawn expo hall shows if you leave it empty.</p>
                    @if (! empty($settings['site_background_path']))
                        <img src="{{ \App\Support\WebImage::url($settings['site_background_path']) }}" class="mt-2 h-16 w-full max-w-xs rounded-lg object-cover ring-1 ring-gray-200">
                    @endif
                    <input id="f-site_background" type="file" name="site_background" accept="image/*" class="mt-2 w-full field-file">
                </div>
            </div>
        </div>

        <div class="card p-6">
            <h2 class="card-title">Welcome</h2>
            <p class="mt-1 text-sm text-gray-500">The first thing visitors see on the homepage, e.g. "Welcome to the Virtual School Expo".</p>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="f-schools_heading_prefix" class="field-label">Text</label>
                    <input id="f-schools_heading_prefix" type="text" name="schools_heading_prefix" value="{{ old('schools_heading_prefix', $settings['schools_heading_prefix'] ?? 'Welcome to the') }}" class="mt-1 w-full field">
                    <label for="f-schools_heading_prefix_ar" class="mt-3 block text-sm font-medium text-gray-500">Arabic (optional)</label>
                    <input id="f-schools_heading_prefix_ar" type="text" dir="rtl" name="schools_heading_prefix_ar" value="{{ old('schools_heading_prefix_ar', $settings['schools_heading_prefix_ar'] ?? '') }}" class="mt-1 w-full field">
                </div>
                <div>
                    <label for="f-schools_heading_highlight" class="field-label">Highlighted Text</label>
                    <input id="f-schools_heading_highlight" type="text" name="schools_heading_highlight" value="{{ old('schools_heading_highlight', $settings['schools_heading_highlight'] ?? 'Virtual School Expo') }}" class="mt-1 w-full field">
                    <label for="f-schools_heading_highlight_ar" class="mt-3 block text-sm font-medium text-gray-500">Arabic (optional)</label>
                    <input id="f-schools_heading_highlight_ar" type="text" dir="rtl" name="schools_heading_highlight_ar" value="{{ old('schools_heading_highlight_ar', $settings['schools_heading_highlight_ar'] ?? '') }}" class="mt-1 w-full field">
                </div>
            </div>
        </div>

        <div class="card p-6">
            <h2 class="card-title">About Section</h2>
            <textarea aria-label="About text" name="about_content" rows="5" class="mt-4 w-full field">{{ old('about_content', $settings['about_content']) }}</textarea>
            <label for="f-about_content_ar" class="mt-3 block text-sm font-medium text-gray-500">Arabic (optional)</label>
            <textarea id="f-about_content_ar" dir="rtl" name="about_content_ar" rows="5" class="mt-1 w-full field">{{ old('about_content_ar', $settings['about_content_ar'] ?? '') }}</textarea>
        </div>

        <div class="card p-6">
            <h2 class="card-title">Contact &amp; Support</h2>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="f-contact_email" class="field-label">Contact Email</label>
                    <input id="f-contact_email" type="email" name="contact_email" value="{{ old('contact_email', $settings['contact_email']) }}" class="mt-1 w-full field">
                </div>
                <div>
                    <label for="f-contact_phone" class="field-label">Phone / WhatsApp</label>
                    <input id="f-contact_phone" type="text" name="contact_phone" value="{{ old('contact_phone', $settings['contact_phone']) }}" class="mt-1 w-full field">
                </div>
                <div class="sm:col-span-2">
                    <label for="f-contact_address" class="field-label">Address</label>
                    <input id="f-contact_address" type="text" name="contact_address" value="{{ old('contact_address', $settings['contact_address']) }}" class="mt-1 w-full field">
                    <label for="f-contact_address_ar" class="mt-3 block text-sm font-medium text-gray-500">Arabic (optional)</label>
                    <input id="f-contact_address_ar" type="text" dir="rtl" name="contact_address_ar" value="{{ old('contact_address_ar', $settings['contact_address_ar'] ?? '') }}" class="mt-1 w-full field">
                </div>
                <div class="sm:col-span-2">
                    <label for="f-support_info" class="field-label">Support Info</label>
                    <textarea id="f-support_info" name="support_info" rows="2" class="mt-1 w-full field">{{ old('support_info', $settings['support_info']) }}</textarea>
                    <label for="f-support_info_ar" class="mt-3 block text-sm font-medium text-gray-500">Arabic (optional)</label>
                    <textarea id="f-support_info_ar" dir="rtl" name="support_info_ar" rows="2" class="mt-1 w-full field">{{ old('support_info_ar', $settings['support_info_ar'] ?? '') }}</textarea>
                </div>
            </div>
        </div>

        <div class="card p-6">
            <h2 class="card-title">Footer</h2>
            <input type="text" aria-label="Footer text" name="footer_text" value="{{ old('footer_text', $settings['footer_text']) }}" class="mt-4 w-full field">
            <label for="f-footer_text_ar" class="mt-3 block text-sm font-medium text-gray-500">Arabic (optional)</label>
            <input id="f-footer_text_ar" type="text" dir="rtl" name="footer_text_ar" value="{{ old('footer_text_ar', $settings['footer_text_ar'] ?? '') }}" class="mt-1 w-full field">
        </div>

        <button class="btn btn-primary">Save Homepage Content</button>
    </form>

    <script>
        document.getElementById('hero-opacity')?.addEventListener('input', (e) => {
            document.getElementById('hero-opacity-value').textContent = e.target.value;
        });
    </script>
</x-admin-layout>
