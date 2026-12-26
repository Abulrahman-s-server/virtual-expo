{{-- $school, $boothSettings, $previewNamePathId: follows the fields #preview-name and #logo-input as they change. --}}
<div class="booth-frame" id="preview-frame">
    @if (! empty($boothSettings['booth_template_path']))
        <img src="{{ \App\Support\WebImage::url($boothSettings['booth_template_path']) }}" class="booth-template-img" alt="">
    @else
        <x-booth-placeholder-svg class="booth-template-svg" />
    @endif
    <img id="preview-logo" @if($school->logo_path) src="{{ $school->logoUrl() }}" @endif alt="" class="booth-logo {{ $school->logo_path ? '' : 'hidden' }}"
        style="top:{{ $boothSettings['booth_logo_y'] ?? 71.5 }}%; left:{{ $boothSettings['booth_logo_x'] ?? 50 }}%; width:{{ $boothSettings['booth_logo_width'] ?? 48 }}%; max-height:{{ $boothSettings['booth_logo_max_height'] ?? 13 }}%;">
    <x-booth-name-svg :name="$school->name" :path-id="$previewNamePathId" :curve="$boothSettings['booth_name_curve'] ?? 120"
        :x="$boothSettings['booth_name_x'] ?? 50" :y="$boothSettings['booth_name_y'] ?? 7.3" />
</div>

<script>
    document.getElementById('preview-name')?.addEventListener('input', (e) => {
        const svg = document.getElementById('preview-frame').querySelector('[data-booth-name-svg]');
        const textPath = svg.querySelector('textPath');
        textPath.textContent = e.target.value;
        window.fitBoothCurvedText(svg);
    });
    document.getElementById('logo-input')?.addEventListener('change', (e) => {
        const file = e.target.files[0];
        if (! file) return;
        const reader = new FileReader();
        reader.onload = (ev) => {
            const img = document.getElementById('preview-logo');
            img.src = ev.target.result;
            img.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    });
</script>
