@php
    $mark = \App\Support\TeamMark::for($name);
    $size = $size ?? 'md';
@endphp
@if ($mark['code'])
    <span class="team-mark team-mark-{{ $size }}" title="{{ $name }}">
        <img src="{{ asset('flags/'.$mark['code'].'.svg') }}" alt="" width="28" height="20">
    </span>
@endif
