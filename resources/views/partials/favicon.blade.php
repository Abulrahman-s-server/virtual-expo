@php
    $faviconPath = \App\Models\SiteSetting::get('expo_logo_path');
@endphp
@if ($faviconPath)
    <link rel="icon" href="{{ \App\Support\WebImage::iconUrl($faviconPath) }}">
@endif
