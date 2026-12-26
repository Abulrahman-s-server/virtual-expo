<x-admin-layout title="Booth Settings">
    <div class="grid gap-8 lg:grid-cols-3">
        <form method="POST" action="{{ route('admin.booth-settings.update') }}" enctype="multipart/form-data" class="space-y-6 lg:col-span-2">
            @csrf
            @method('PUT')

            <div class="card p-6">
                <h2 class="card-title">Booth Template</h2>
                <div class="mt-4">
                    <label for="template-input" class="field-label">Transparent Booth PNG</label>
                    <input type="file" name="booth_template" accept="image/png" id="template-input" class="mt-1 w-full field-file">
                    <p class="mt-1 text-sm text-gray-500">Transparent PNG. If left empty, a placeholder graphic is used.</p>
                </div>
            </div>

            <div class="card p-6">
                <h2 class="card-title">Logo Position</h2>
                <p class="mt-1 text-sm text-gray-500">Move the logo anywhere across the booth. All values are percentages of the booth frame.</p>
                <div class="mt-4 space-y-4">
                    <div>
                        <div class="flex items-center justify-between">
                            <label for="logo-x" class="field-label">Horizontal Position</label>
                            <span class="text-sm font-semibold text-brand-700"><span id="logo-x-value">{{ $settings['booth_logo_x'] }}</span>%</span>
                        </div>
                        <input type="range" name="booth_logo_x" id="logo-x" min="0" max="100" step="0.5" value="{{ old('booth_logo_x', $settings['booth_logo_x']) }}" class="mt-1 w-full">
                    </div>
                    <div>
                        <div class="flex items-center justify-between">
                            <label for="logo-y" class="field-label">Vertical Position</label>
                            <span class="text-sm font-semibold text-brand-700"><span id="logo-y-value">{{ $settings['booth_logo_y'] }}</span>%</span>
                        </div>
                        <input type="range" name="booth_logo_y" id="logo-y" min="0" max="100" step="0.5" value="{{ old('booth_logo_y', $settings['booth_logo_y']) }}" class="mt-1 w-full">
                    </div>
                    <div>
                        <div class="flex items-center justify-between">
                            <label for="logo-width" class="field-label">Logo Width</label>
                            <span class="text-sm font-semibold text-brand-700"><span id="logo-width-value">{{ $settings['booth_logo_width'] }}</span>%</span>
                        </div>
                        <input type="range" name="booth_logo_width" id="logo-width" min="20" max="60" step="0.5" value="{{ old('booth_logo_width', $settings['booth_logo_width']) }}" class="mt-1 w-full">
                    </div>
                    <div>
                        <div class="flex items-center justify-between">
                            <label for="logo-height" class="field-label">Logo Max Height</label>
                            <span class="text-sm font-semibold text-brand-700"><span id="logo-height-value">{{ $settings['booth_logo_max_height'] }}</span>%</span>
                        </div>
                        <input type="range" name="booth_logo_max_height" id="logo-height" min="6" max="18" step="0.5" value="{{ old('booth_logo_max_height', $settings['booth_logo_max_height']) }}" class="mt-1 w-full">
                    </div>
                </div>
            </div>

            <div class="card p-6">
                <h2 class="card-title">School Name</h2>
                <p class="mt-1 text-sm text-gray-500">Move the school name anywhere across the booth and control how strongly it curves.</p>
                <div class="mt-4 space-y-4">
                    <div>
                        <div class="flex items-center justify-between">
                            <label for="name-x" class="field-label">Horizontal Position</label>
                            <span class="text-sm font-semibold text-brand-700"><span id="name-x-value">{{ $settings['booth_name_x'] }}</span>%</span>
                        </div>
                        <input type="range" name="booth_name_x" id="name-x" min="0" max="100" step="0.5" value="{{ old('booth_name_x', $settings['booth_name_x']) }}" class="mt-1 w-full">
                    </div>
                    <div>
                        <div class="flex items-center justify-between">
                            <label for="name-y" class="field-label">Vertical Position</label>
                            <span class="text-sm font-semibold text-brand-700"><span id="name-y-value">{{ $settings['booth_name_y'] }}</span>%</span>
                        </div>
                        <input type="range" name="booth_name_y" id="name-y" min="0" max="100" step="0.5" value="{{ old('booth_name_y', $settings['booth_name_y']) }}" class="mt-1 w-full">
                    </div>
                    <div>
                        <div class="flex items-center justify-between">
                            <label for="name-curve" class="field-label">Curve</label>
                            <span class="text-sm font-semibold text-brand-700"><span id="name-curve-value">{{ $settings['booth_name_curve'] }}</span></span>
                        </div>
                        <input type="range" name="booth_name_curve" id="name-curve" min="0" max="160" step="5" value="{{ old('booth_name_curve', $settings['booth_name_curve']) }}" class="mt-1 w-full">
                    </div>
                </div>
            </div>

            <div class="card p-6">
                <h2 class="card-title">Booth Grid</h2>
                <p class="mt-1 text-sm text-gray-500">Controls the public booth hall layout.</p>
                <div class="mt-4 space-y-4">
                    <div>
                        <label for="f-booth_grid_columns" class="field-label">Booths per Row</label>
                        <select id="f-booth_grid_columns" name="booth_grid_columns" class="mt-1 w-full field">
                            @foreach ([1, 2, 3, 4] as $n)
                                <option value="{{ $n }}" @selected((int) old('booth_grid_columns', $settings['booth_grid_columns']) === $n)>{{ $n }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <div class="flex items-center justify-between">
                            <label for="grid-gap" class="field-label">Space Between Booths</label>
                            <span class="text-sm font-semibold text-brand-700"><span id="grid-gap-value">{{ $settings['booth_grid_gap'] }}</span>rem</span>
                        </div>
                        <input type="range" name="booth_grid_gap" id="grid-gap" min="0" max="20" step="0.5" value="{{ old('booth_grid_gap', $settings['booth_grid_gap']) }}" class="mt-1 w-full">
                    </div>
                </div>
            </div>

            <button class="btn btn-primary">Save Booth Settings</button>
        </form>

        <div>
            <div class="sticky top-24">
                <h2 class="mb-3 card-title">Live Preview</h2>
                <div class="hall mx-auto max-w-sm rounded-xl p-8">
                    <div class="booth-frame" id="preview-frame">
                        @if (! empty($settings['booth_template_path']))
                            <img id="preview-template" src="{{ \App\Support\WebImage::url($settings['booth_template_path']) }}" class="booth-template-img" alt="">
                        @else
                            <x-booth-placeholder-svg class="booth-template-svg" id="preview-template-svg" />
                        @endif
                        <div class="booth-logo-placeholder" id="preview-logo"
                            style="top:{{ $settings['booth_logo_y'] }}%; left:{{ $settings['booth_logo_x'] }}%; width:{{ $settings['booth_logo_width'] }}%; height:{{ $settings['booth_logo_max_height'] }}%;">
                            LOGO
                        </div>
                        <x-booth-name-svg name="Sample School" path-id="admin-preview-name-path" :curve="$settings['booth_name_curve']"
                            :x="$settings['booth_name_x']" :y="$settings['booth_name_y']" />
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const previewLogo = document.getElementById('preview-logo');

        function bindSlider(id, valueId, styleProp) {
            const input = document.getElementById(id);
            const valueLabel = document.getElementById(valueId);
            input?.addEventListener('input', (e) => {
                valueLabel.textContent = e.target.value;
                previewLogo.style[styleProp] = e.target.value + '%';
            });
        }

        bindSlider('logo-x', 'logo-x-value', 'left');
        bindSlider('logo-y', 'logo-y-value', 'top');
        bindSlider('logo-width', 'logo-width-value', 'width');
        bindSlider('logo-height', 'logo-height-value', 'height');

        function updateNamePath() {
            const x = parseFloat(document.getElementById('name-x').value);
            const y = parseFloat(document.getElementById('name-y').value);
            const curve = parseFloat(document.getElementById('name-curve').value);

            const centerX = (x / 100) * 1089;
            const centerY = (y / 100) * 1444;
            const halfWidth = 404.5;
            const startX = centerX - halfWidth;
            const endX = centerX + halfWidth;
            const half = curve / 2;
            const endY = centerY + half;
            const controlY = centerY - half;

            const path = document.getElementById('admin-preview-name-path');
            path.setAttribute('d', `M ${startX} ${endY} Q ${centerX} ${controlY} ${endX} ${endY}`);
            window.fitBoothCurvedText(path.closest('svg'));
        }

        document.getElementById('name-x')?.addEventListener('input', (e) => {
            document.getElementById('name-x-value').textContent = e.target.value;
            updateNamePath();
        });

        document.getElementById('name-y')?.addEventListener('input', (e) => {
            document.getElementById('name-y-value').textContent = e.target.value;
            updateNamePath();
        });

        document.getElementById('name-curve')?.addEventListener('input', (e) => {
            document.getElementById('name-curve-value').textContent = e.target.value;
            updateNamePath();
        });

        document.getElementById('grid-gap')?.addEventListener('input', (e) => {
            document.getElementById('grid-gap-value').textContent = e.target.value;
        });

        document.getElementById('template-input')?.addEventListener('change', (e) => {
            const file = e.target.files[0];
            if (! file) return;
            const reader = new FileReader();
            reader.onload = (ev) => {
                let img = document.getElementById('preview-template');
                if (! img) {
                    const old = document.getElementById('preview-template-svg');
                    img = document.createElement('img');
                    img.id = 'preview-template';
                    img.className = 'booth-template-img';
                    old.replaceWith(img);
                }
                img.src = ev.target.result;
            };
            reader.readAsDataURL(file);
        });
    </script>
</x-admin-layout>
