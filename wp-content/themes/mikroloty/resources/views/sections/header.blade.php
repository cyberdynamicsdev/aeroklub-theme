@include('partials.announcement-bar')
@php
    $barPhone = get_field('bar_phone', 'option');
    $barEmail = get_field('bar_email', 'option') ?: 'komisja.mikrolotowa@aeroklubpolski.pl';
    $barLinkLabel = mikroloty_t(get_field('bar_link_label', 'option') ?: 'Portal Informacyjny Aeroklubu Polskiego');
    $barLinkUrl = get_field('bar_link_url', 'option') ?: 'https://piap.aeroklub-polski.pl/';
    $barFacebookUrl = get_field('bar_facebook_url', 'option');
    $barInstagramUrl = get_field('bar_instagram_url', 'option');
@endphp

{{-- Top utility bar --}}
<div class="bg-white text-[13px] md:text-[15px]">
    <div class="container-site">
        <div class="flex flex-wrap items-center justify-between gap-x-6 gap-y-1.5 py-2 border-b border-line">
            <a href="{{ $barLinkUrl }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2.5 text-ink hover:text-primary">
                <img src="{{ get_theme_file_uri('resources/images/bip.png') }}" width="36" height="15" alt="BIP" />
                {{ $barLinkLabel }}
            </a>
            <div class="flex flex-wrap items-center gap-x-5 gap-y-1.5">
                @if ($barPhone)
                    <a href="tel:+48{{ preg_replace('/\D/', '', $barPhone) }}" class="inline-flex items-center gap-1.5 text-ink hover:text-primary">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="6" y="2" width="12" height="20" rx="2" /><path d="M11 18h2" /></svg>
                        {{ $barPhone }}
                    </a>
                @endif
                <a href="mailto:{{ $barEmail }}" class="inline-flex items-center gap-1.5 text-ink hover:text-primary">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2" /><path d="M3 7l9 6 9-6" /></svg>
                    {{ $barEmail }}
                </a>
                @if ($barFacebookUrl)
                    <a href="{{ $barFacebookUrl }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 text-ink hover:text-primary">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M13 22v-9h3l.5-4H13V6.5c0-1.1.3-1.9 1.9-1.9H17V1.1C16.6 1.1 15.4 1 14 1c-3 0-5 1.8-5 5.1V9H6v4h3v9h4z" /></svg>
                        <span class="sr-only md:not-sr-only">Facebook</span>
                    </a>
                @endif
                @if ($barInstagramUrl)
                    <a href="{{ $barInstagramUrl }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 text-ink hover:text-primary">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M7 2h10a5 5 0 0 1 5 5v10a5 5 0 0 1-5 5H7a5 5 0 0 1-5-5V7a5 5 0 0 1 5-5zM12 8a4 4 0 1 0 0 8 4 4 0 0 0 0-8zM17.5 6.5h.01" /></svg>
                        <span class="sr-only md:not-sr-only">Instagram</span>
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Sticky header. Below 1024px the menu is folded under a button. --}}
<header class="site-header md:sticky md:top-0 z-50 bg-white border-b border-line" :class="{ 'is-small': small }" x-data="{ open: false, small: window.scrollY > 120 }" @scroll.window.passive="small = window.scrollY > 120" @keydown.escape="open = false">
    <div class="site-header-row container-site flex flex-wrap items-center justify-between gap-x-3 lg:gap-x-7 gap-y-3 py-3 md:py-4">
        <x-logo variant="nav" />

        <button type="button" class="lg:hidden inline-flex items-center gap-2 min-h-[44px] uppercase text-ink cursor-pointer" style="font-size:17px;" aria-expanded="false" :aria-expanded="open.toString()" aria-controls="main-menu" @click="open = ! open">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path x-show="! open" d="M3 6h18M3 12h18M3 18h18" /><path x-show="open" x-cloak d="M5 5l14 14M19 5L5 19" /></svg>
            {{ __('Menu', 'mikroloty') }}
        </button>

        <nav id="main-menu" class="max-lg:hidden max-lg:basis-full flex flex-wrap items-center gap-x-7 gap-y-2" :class="{ 'max-lg:hidden': ! open }" aria-label="{{ __('Menu główne', 'mikroloty') }}">
            @if (has_nav_menu('primary_navigation'))
                {!! wp_nav_menu([
                    'theme_location' => 'primary_navigation',
                    'menu_class' => 'primary-menu',
                    'container' => false,
                    'depth' => 1,
                    'echo' => false,
                ]) !!}
            @else
                {{-- Until a menu is set in the panel. Items without an existing page are left out. --}}
                @php
                    $menu = array_filter([
                        'Aktualności' => [mikroloty_news_url(), is_home() || is_singular('post') || is_category()],
                        'Zawody' => [mikroloty_competitions_url(), is_post_type_archive(['compcal_competition', 'compcal_series']) || is_singular(['compcal_competition', 'compcal_series'])],
                        'Jak zacząć' => [mikroloty_page_url('jak-zaczac'), is_page('jak-zaczac')],
                        'Kadra' => [get_post_type_archive_link('athlete'), is_post_type_archive('athlete') || is_tax('sezon')],
                        'Dokumenty' => [mikroloty_page_url('dokumenty'), is_page('dokumenty')],
                        'Galeria' => [get_post_type_archive_link('album'), is_post_type_archive('album') || is_singular('album')],
                        'Kontakt' => [mikroloty_page_url('kontakt'), is_page('kontakt')],
                    ], fn ($item) => $item[0]);
                @endphp
                <ul class="primary-menu">
                    @foreach ($menu as $label => [$url, $isCurrent])
                        <li @class(['current-menu-item' => $isCurrent])><a href="{{ $url }}" @if ($isCurrent) aria-current="page" @endif>{{ $label }}</a></li>
                    @endforeach
                </ul>
            @endif

            @include('partials.language-switcher')
        </nav>
    </div>
</header>
