@props(['school'])

@if ($school->status === 'suspended')
    <span class="badge badge-bad">Suspended</span>
@elseif ($school->is_published)
    <span class="badge badge-good">Published</span>
@else
    <span class="badge badge-warn">Unpublished</span>
@endif
