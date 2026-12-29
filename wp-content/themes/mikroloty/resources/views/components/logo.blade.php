@props([
    'variant' => 'nav',
])

@php
    // Układ jak w pozostałych sekcjach AP: sygnet + nazwa. Wariant nav (na jasnym tle) vs footer (na fiolecie).
    $markSize = $variant === 'footer' ? 44 : 72;
    $nameClass = $variant === 'footer' ? 'text-white text-[24px]' : 'text-primary text-[32px]';
@endphp

<a href="{{ home_url('/') }}" {{ $attributes->merge(['class' => 'flex items-center gap-3 shrink-0']) }}>
    <img src="{{ get_theme_file_uri('resources/images/ap-signet.png') }}" width="{{ $markSize }}" height="{{ $markSize }}" alt="" />
    <span class="font-heading font-normal leading-none {{ $nameClass }}">MIKROLOTY</span>
</a>
