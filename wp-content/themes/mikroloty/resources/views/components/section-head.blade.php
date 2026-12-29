@props([
    'title' => '',
    'link' => null,
    'linkLabel' => null,
])

<div class="section-head heading-line">
    <h2 class="section-title">{{ $title }}</h2>
    @if ($link && $linkLabel)
        <a href="{{ $link }}" class="section-link">{{ $linkLabel }} →</a>
    @endif
</div>
