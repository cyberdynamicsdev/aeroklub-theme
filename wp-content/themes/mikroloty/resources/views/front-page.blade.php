@extends('layouts.app')

@section('content')
    @php
        $linkUrl = fn ($link, $fallback = '#') => is_array($link) ? ($link['url'] ?? $fallback) : ($link ?: $fallback);

        // --- Theme options (Homepage) ---
        $heroImage = get_field('hero_image', 'option');
        // Background: ACF option, else the theme's bundled default photo (if present).
        $heroImageUrl = $heroImage['url'] ?? null;
        $heroImageAlt = $heroImage['alt'] ?? '';
        if (! $heroImageUrl && file_exists(get_theme_file_path('resources/images/hero-default.jpg'))) {
            $heroImageUrl = get_theme_file_uri('resources/images/hero-default.jpg');
            $heroImageAlt = __('Statki mikrolotowe na lotnisku o zachodzie słońca', 'mikroloty');
        }
        $heroTitle = mikroloty_t(get_field('hero_title', 'option') ?: 'Sport mikrolotowy');
        $heroLead = mikroloty_t(get_field('hero_lead', 'option') ?: 'Na zawodach mikrolotowych rozgrywane są konkurencje nawigacyjne, ekonomiczne i precyzyjne. Zawodnicy rywalizują w Pucharze Polski i Mistrzostwach Polski, a Kadra Narodowa bierze udział w mistrzostwach świata FAI.');
        $btn1Label = mikroloty_t(get_field('hero_btn1_label', 'option') ?: 'Jak zacząć startować');
        $btn1Link = get_field('hero_btn1_link', 'option');
        $btn2Label = mikroloty_t(get_field('hero_btn2_label', 'option') ?: 'Puchar Polski');
        $btn2Link = $linkUrl(get_field('hero_btn2_link', 'option'), mikroloty_cup_url());
        $heroCaption = mikroloty_t(get_field('hero_caption', 'option'));


        $albums = get_posts(['post_type' => 'album', 'posts_per_page' => 3, 'fields' => 'ids', 'suppress_filters' => false]);


        // Section headers (editable via theme options → Strona główna → Nagłówki sekcji)
        $secCompTitle = mikroloty_t(get_field('sec_comp_title', 'option') ?: 'Kalendarz zawodów');
        $secNewsTitle = mikroloty_t(get_field('sec_news_title', 'option') ?: 'Aktualności');
        $secGalleryTitle = mikroloty_t(get_field('sec_gallery_title', 'option') ?: 'Galeria');
        $secSquadTitle = mikroloty_t(get_field('sec_squad_title', 'option') ?: 'Kadra Narodowa');

        // --- Queries ---
        $upcoming = function_exists('compcal_get_upcoming') ? array_column(compcal_get_upcoming(5), 'id') : [];
        // Few or no upcoming events (off season): fill the panel up with the latest finished ones.
        $finished = count($upcoming) < 3 ? mikroloty_finished_competitions(4 - count($upcoming)) : [];

        $newsQ = new WP_Query(['post_type' => 'post', 'posts_per_page' => 3]);

        $announcement = mikroloty_announcement();

        $currentSeason = mikroloty_current_season_term();
        $squad = array_slice(mikroloty_national_team($currentSeason), 0, 6);

    @endphp

    <h1 class="sr-only">{{ __('Komisja Mikrolotowa Aeroklubu Polskiego', 'mikroloty') }}</h1>

    {{-- ============ ANNOUNCEMENT ============ --}}
    @if ($announcement && $announcement['image'])
        <section class="bg-white" style="padding-top:clamp(20px,3vw,40px);">
            <div class="container-site">
                <a href="{{ esc_url($announcement['url']) }}" target="_blank" rel="noopener" class="block">
                    <picture>
                        @if ($announcement['image_mobile'])
                            <source media="(max-width: 767px)" srcset="{{ wp_get_attachment_image_url($announcement['image_mobile'], 'full') }}" width="1080" height="1080">
                        @endif
                        <img src="{{ wp_get_attachment_image_url($announcement['image'], 'full') }}" width="2320" height="320" alt="{{ implode(', ', array_filter([$announcement['title'], $announcement['details']])) }}" class="block w-full h-auto" />
                    </picture>
                </a>
            </div>
        </section>
    @endif

    {{-- ============ NEWS + COMPETITION CALENDAR (panels, as in the other AP sections) ============ --}}
    <section class="bg-white" style="padding-block:clamp(40px,5vw,64px);">
        <div class="container-site grid gap-5 lg:grid-cols-[3fr_2fr]">

            {{-- News: featured on top, two smaller below --}}
            <div id="news" class="panel">
                <h2 class="section-title heading-line">{{ $secNewsTitle }}</h2>
                @if ($newsQ->have_posts())
                    @php
                        $featured = $newsQ->posts[0];
                        $side = array_slice($newsQ->posts, 1);
                    @endphp
                    <article>
                        <a href="{{ get_permalink($featured) }}" class="relative flex items-end min-h-[280px] sm:min-h-0 sm:aspect-[3/2] overflow-hidden text-white">
                            <x-post-thumb :id="$featured->ID" />
                            <div class="news-overlay relative w-full">
                                <div class="mb-2 text-[12.8px]/[1.4] md:text-[14.4px]/[1.4]">{{ get_the_date('d.m.Y', $featured) }}</div>
                                <h3 class="font-heading font-bold m-0 text-[20px]/[1.2] md:text-[24px]/[1.5]">{{ get_the_title($featured) }}</h3>
                                <p class="m-0 mt-2 line-clamp-2" style="font-size:16px;line-height:1.2;">{{ get_the_excerpt($featured) }}</p>
                            </div>
                        </a>
                    </article>
                    @if ($side)
                        <div class="grid gap-5 sm:grid-cols-2 mt-5">
                            @foreach ($side as $item)
                                <article>
                                    <a href="{{ get_permalink($item) }}" class="flex gap-5">
                                        <span class="relative flex-none overflow-hidden" style="width:120px;height:62px;">
                                            <x-post-thumb :id="$item->ID" size="medium" />
                                        </span>
                                        <h3 class="flex-1 min-w-0 self-start font-heading font-semibold text-ink m-0 line-clamp-3" style="font-size:15px;line-height:1.2;">{{ get_the_title($item) }}</h3>
                                    </a>
                                </article>
                            @endforeach
                        </div>
                    @endif
                @else
                    <p class="text-ink-3 m-0">{{ __('Brak aktualności do wyświetlenia.', 'mikroloty') }}</p>
                @endif
                @if (mikroloty_news_url())
                    <a href="{{ mikroloty_news_url() }}" class="panel-btn btn btn-quiet btn-icon" aria-label="{{ __('Wszystkie aktualności', 'mikroloty') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14M5 12h14" /></svg>{{ __('Wszystkie', 'mikroloty') }}</a>
                @endif
            </div>

            {{-- Competition calendar --}}
            <div id="competitions" class="panel">
                <h2 class="section-title heading-line">{{ $secCompTitle }}</h2>
                @if ($upcoming || $finished)
                    <div class="flex flex-col">
                        @foreach ($upcoming as $competition)
                            <x-competition-row :id="$competition" />
                        @endforeach
                        @if ($finished)
                            <p @class(['font-heading font-bold text-primary m-0 mb-4', 'mt-6' => $upcoming]) style="font-size:20px;line-height:1.3;">{{ __('Ostatnio zakończone', 'mikroloty') }}</p>
                            <div>
                                @foreach ($finished as $competition)
                                    <x-competition-row :id="$competition" />
                                @endforeach
                            </div>
                        @endif
                    </div>
                @else
                    <p class="text-ink-3 m-0">{{ __('Brak zawodów do wyświetlenia.', 'mikroloty') }}</p>
                @endif
                <a href="{{ mikroloty_competitions_url() ?: home_url('/') }}" class="panel-btn btn btn-quiet btn-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14M5 12h14" /></svg>{{ __('Pełny kalendarz', 'mikroloty') }}</a>
            </div>
        </div>
    </section>

    {{-- ============ SPORT (photo strip: newcomers and current competitors) ============ --}}
    <section id="sport" class="relative bg-primary text-white overflow-hidden flex items-stretch" style="min-height:clamp(280px,40vh,400px);">
        @if ($heroImageUrl)
            <img src="{{ $heroImageUrl }}" loading="lazy" alt="{{ $heroImageAlt }}" class="absolute inset-0 w-full h-full object-cover" style="object-position:65% 57%;" />
        @endif
        <div class="hero-overlay absolute inset-0"></div>

        <div class="relative z-[2] w-full container-site flex flex-col justify-center" style="padding-block:clamp(56px,9vw,104px);">
            <div style="max-width:700px;">
                <h2 class="font-heading font-bold m-0 mb-5" style="font-size:clamp(30px,4.6vw,48px);line-height:1.1;">{!! $heroTitle !!}</h2>
                <p class="font-normal text-white m-0 mb-[30px]" style="font-size:clamp(16px,1.5vw,18px);line-height:1.6;max-width:600px;">{{ $heroLead }}</p>
                <div class="flex flex-wrap items-center gap-3.5">
                    <a href="{{ $linkUrl($btn1Link, home_url('/jak-zaczac/')) }}" class="btn btn-primary">{{ $btn1Label }}</a>
                    @if ($btn2Link)
                        <a href="{{ $btn2Link }}" class="btn btn-secondary">{{ $btn2Label }}</a>
                    @endif
                </div>
            </div>
        </div>

        @if ($heroCaption)
            <div class="absolute bottom-3 z-[2]" style="right:clamp(20px,4vw,40px);font-size:11px;color:rgba(255,255,255,0.45);">{{ $heroCaption }}</div>
        @endif
    </section>

    {{-- ============ CURRENT SQUAD ============ --}}
    @if ($squad)
        <section id="squad" class="section-y bg-surface">
            <div class="container-site">
                <x-section-head :title="$secSquadTitle" />
                <div class="grid gap-x-5 gap-y-7 grid-cols-2 sm:grid-cols-3 lg:grid-cols-6">
                    @foreach ($squad as $athlete)
                        <x-athlete-card :id="$athlete->ID" />
                    @endforeach
                </div>
                <a href="{{ get_post_type_archive_link('athlete') }}" class="btn btn-quiet btn-icon mt-9"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14M5 12h14" /></svg>{{ __('Pełna kadra', 'mikroloty') }}</a>
            </div>
        </section>
    @endif

    {{-- ============ GALLERY ============ --}}
    @if ($albums)
        <section id="gallery" class="section-y bg-white">
            <div class="container-site">
                <x-section-head :title="$secGalleryTitle" />
                <div class="grid gap-5 lg:gap-8 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($albums as $albumId)
                        <x-album-card :id="$albumId" />
                    @endforeach
                </div>
                <a href="{{ get_post_type_archive_link('album') }}" class="btn btn-quiet btn-icon mt-9" aria-label="{{ __('Wszystkie albumy', 'mikroloty') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14M5 12h14" /></svg>{{ __('Wszystkie', 'mikroloty') }}</a>
            </div>
        </section>
    @endif
@endsection
