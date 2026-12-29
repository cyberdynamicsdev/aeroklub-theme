@php
    $barPhone = get_field('bar_phone', 'option') ?: '22 55 67 300';
    $barEmail = get_field('bar_email', 'option') ?: 'komisja.mikrolotowa@aeroklubpolski.pl';
    $barLinkLabel = mikroloty_t(get_field('bar_link_label', 'option') ?: 'Portal Informacyjny Aeroklubu Polskiego');
    $barLinkUrl = get_field('bar_link_url', 'option') ?: 'https://piap.aeroklub-polski.pl/';
    $barFacebookUrl = get_field('bar_facebook_url', 'option');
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
                <a href="tel:+48{{ preg_replace('/\D/', '', $barPhone) }}" class="inline-flex items-center gap-1.5 text-ink hover:text-primary">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="6" y="2" width="12" height="20" rx="2" /><path d="M11 18h2" /></svg>
                    {{ $barPhone }}
                </a>
                <a href="mailto:{{ $barEmail }}" class="inline-flex items-center gap-1.5 text-ink hover:text-primary">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2" /><path d="M3 7l9 6 9-6" /></svg>
                    {{ $barEmail }}
                </a>
                @if ($barFacebookUrl)
                    <a href="{{ $barFacebookUrl }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 text-ink hover:text-primary">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M13 22v-9h3l.5-4H13V6.5c0-1.1.3-1.9 1.9-1.9H17V1.1C16.6 1.1 15.4 1 14 1c-3 0-5 1.8-5 5.1V9H6v4h3v9h4z" /></svg>
                        Facebook
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Sticky header --}}
<header class="md:sticky md:top-0 z-50 bg-white border-b border-line">
    <div class="container-site flex flex-wrap items-center justify-between gap-x-7 gap-y-3 py-4">
        <x-logo variant="nav" />

        <nav class="flex flex-wrap items-center gap-x-7 gap-y-2" aria-label="{{ __('Menu główne', 'mikroloty') }}">
            @if (has_nav_menu('primary_navigation'))
                {!! wp_nav_menu([
                    'theme_location' => 'primary_navigation',
                    'menu_class' => 'primary-menu',
                    'container' => false,
                    'depth' => 1,
                    'echo' => false,
                ]) !!}
            @else
                <ul class="primary-menu">
                    <li><a href="{{ get_post_type_archive_link('post') ?: home_url('/') }}">Aktualności</a></li>
                    <li><a href="#">O komisji</a></li>
                    <li><a href="{{ get_post_type_archive_link('competition') ?: '#' }}">Zawody</a></li>
                    <li><a href="{{ get_post_type_archive_link('athlete') ?: '#' }}">Kadra</a></li>
                    <li><a href="{{ get_post_type_archive_link('document') ?: '#' }}">Dokumenty</a></li>
                    <li><a href="{{ get_post_type_archive_link('album') ?: '#' }}">Galeria</a></li>
                    <li><a href="#">Jak zacząć</a></li>
                </ul>
            @endif

            @include('partials.language-switcher')
        </nav>
    </div>
</header>
