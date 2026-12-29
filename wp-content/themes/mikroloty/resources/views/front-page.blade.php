@extends('layouts.app')

@section('content')
    @php
        // --- Theme options (Homepage) ---
        $heroImage = get_field('hero_image', 'option');
        // Background: ACF option, else the theme's bundled default photo (if present).
        $heroImageUrl = $heroImage['url'] ?? null;
        $heroImageAlt = $heroImage['alt'] ?? '';
        if (! $heroImageUrl && file_exists(get_theme_file_path('resources/images/hero-default.jpg'))) {
            $heroImageUrl = get_theme_file_uri('resources/images/hero-default.jpg');
            $heroImageAlt = __('Statki mikrolotowe na lotnisku o zachodzie słońca', 'mikroloty');
        }
        $heroTitle = mikroloty_t(get_field('hero_title', 'option') ?: 'Komisja Mikrolotowa<br>Aeroklubu Polskiego');
        $heroLead = mikroloty_t(get_field('hero_lead', 'option') ?: 'Aktualności, kalendarz zawodów, wyniki i kadra narodowa.');
        $btn1Label = mikroloty_t(get_field('hero_btn1_label', 'option') ?: 'Jak zacząć startować');
        $btn1Link = get_field('hero_btn1_link', 'option');
        $btn2Label = mikroloty_t(get_field('hero_btn2_label', 'option') ?: 'Kalendarz zawodów');
        $btn2Link = get_field('hero_btn2_link', 'option');
        $heroCaption = mikroloty_t(get_field('hero_caption', 'option'));


        $gallery = get_field('gallery', 'option') ?: [];
        $galleryLink = get_field('gallery_link', 'option');


        // Section headers (editable via theme options → Strona główna → Nagłówki sekcji)
        $secCompTitle = mikroloty_t(get_field('sec_comp_title', 'option') ?: 'Kalendarz zawodów');
        $secNewsTitle = mikroloty_t(get_field('sec_news_title', 'option') ?: 'Aktualności');
        $secGalleryTitle = mikroloty_t(get_field('sec_gallery_title', 'option') ?: 'Galeria');
        $secSquadTitle = mikroloty_t(get_field('sec_squad_title', 'option') ?: 'Kadra narodowa');

        // --- Queries ---
        // Upcoming only: ongoing, or planned and not over yet (a stale "planned" status must not linger).
        $today = current_time('Ymd');
        $competitionsQ = new WP_Query([
            'post_type' => 'competition',
            'posts_per_page' => 5,
            'orderby' => 'start',
            'order' => 'ASC',
            'meta_query' => [
                'start' => ['key' => 'start_date', 'compare' => 'EXISTS', 'type' => 'NUMERIC'],
                [
                    'relation' => 'OR',
                    ['key' => 'status', 'value' => 'ongoing'],
                    [
                        'relation' => 'AND',
                        ['key' => 'status', 'value' => 'planned'],
                        [
                            'relation' => 'OR',
                            ['key' => 'start_date', 'value' => $today, 'compare' => '>=', 'type' => 'NUMERIC'],
                            ['key' => 'end_date', 'value' => $today, 'compare' => '>=', 'type' => 'NUMERIC'],
                        ],
                    ],
                ],
            ],
        ]);

        $newsQ = new WP_Query(['post_type' => 'post', 'posts_per_page' => 3]);

        $currentSeason = mikroloty_current_season_term();
        $athArgs = ['post_type' => 'athlete', 'posts_per_page' => 6, 'orderby' => 'menu_order title', 'order' => 'ASC'];
        if ($currentSeason) {
            $athArgs['tax_query'] = [['taxonomy' => 'sezon', 'field' => 'term_id', 'terms' => $currentSeason->term_id]];
        }
        $athletesQ = new WP_Query($athArgs);

        $linkUrl = fn ($link, $fallback = '#') => is_array($link) ? ($link['url'] ?? $fallback) : ($link ?: $fallback);
    @endphp

    {{-- ============ HERO ============ --}}
    <section class="relative bg-primary text-white overflow-hidden flex items-stretch" style="min-height:clamp(280px,40vh,400px);">
        @if ($heroImageUrl)
            <img src="{{ $heroImageUrl }}" alt="{{ $heroImageAlt }}" class="absolute inset-0 w-full h-full object-cover" style="object-position:65% 57%;" />
        @endif
        <div class="hero-overlay absolute inset-0"></div>

        <div class="relative z-[2] w-full container-site flex flex-col justify-center" style="padding-block:clamp(56px,9vw,104px);">
            <div style="max-width:700px;">
                <h1 class="font-heading font-bold m-0 mb-[22px]" style="font-size:clamp(30px,4.6vw,48px);line-height:1.1;">{!! $heroTitle !!}</h1>
                <p class="text-white m-0 mb-[34px]" style="font-size:clamp(15px,1.5vw,18px);line-height:1.65;max-width:540px;">{{ $heroLead }}</p>
                <div class="flex flex-wrap items-center gap-3.5">
                    <a href="{{ $linkUrl($btn1Link, home_url('/jak-zaczac/')) }}" class="btn btn-primary">{{ $btn1Label }}</a>
                    <a href="{{ $linkUrl($btn2Link, get_post_type_archive_link('competition')) }}" class="btn btn-secondary">{{ $btn2Label }}</a>
                </div>
            </div>
        </div>

        @if ($heroCaption)
            <div class="absolute bottom-3 z-[2]" style="right:clamp(20px,4vw,40px);font-size:11px;color:rgba(255,255,255,0.45);">{{ $heroCaption }}</div>
        @endif
    </section>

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
                @if ($competitionsQ->have_posts())
                    <div class="flex flex-col">
                        @foreach ($competitionsQ->posts as $competition)
                            @php
                                $start = \DateTime::createFromFormat('Ymd', (string) get_post_meta($competition->ID, 'start_date', true));
                                $meta = array_filter([
                                    mikroloty_date_range(get_post_meta($competition->ID, 'start_date', true), get_post_meta($competition->ID, 'end_date', true)),
                                    get_field('location', $competition->ID),
                                ]);
                                $badge = mikroloty_competition_badge($competition->ID);
                            @endphp
                            <a href="{{ get_permalink($competition) }}" class="group flex items-center gap-4 py-4 border-t border-line first:border-t-0 first:pt-0">
                                <span class="flex-none bg-primary text-white text-center font-heading font-bold" style="width:60px;padding:9px 0 8px;">
                                    <span class="block" style="font-size:24px;line-height:1;">{{ $start ? $start->format('j') : '-' }}</span>
                                    <span class="block uppercase mt-1" style="font-size:12.8px;line-height:1.2;">{{ $start ? mikroloty_month_abbr((int) $start->format('n')) : '' }}</span>
                                </span>
                                <span class="flex-1 min-w-0">
                                    <span class="block font-heading font-semibold text-ink group-hover:text-primary" style="font-size:17px;line-height:1.2;">
                                        {{ get_the_title($competition) }}
                                        @if ($badge)
                                            <span class="title-badge {{ $badge['classes'] }}">{{ $badge['label'] }}</span>
                                        @endif
                                    </span>
                                    <span class="block text-ink-3 mt-1" style="font-size:14.4px;line-height:1.4;">{{ implode(', ', $meta) }}</span>
                                </span>
                            </a>
                        @endforeach
                    </div>
                @else
                    <p class="text-ink-3 m-0">{{ __('Brak zawodów do wyświetlenia.', 'mikroloty') }}</p>
                @endif
                <a href="{{ get_post_type_archive_link('competition') }}" class="panel-btn btn btn-quiet btn-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14M5 12h14" /></svg>{{ __('Pełny kalendarz', 'mikroloty') }}</a>
            </div>
        </div>
    </section>

    {{-- ============ CURRENT SQUAD ============ --}}
    @if ($athletesQ->have_posts())
        <section id="squad" class="section-y bg-surface">
            <div class="container-site">
                <x-section-head :title="$secSquadTitle" />
                <div class="grid gap-x-5 gap-y-7 grid-cols-2 sm:grid-cols-3 lg:grid-cols-6">
                    @while ($athletesQ->have_posts())
                        @php $athletesQ->the_post(); @endphp                        <x-athlete-card />
                    @endwhile
                    @php wp_reset_postdata(); @endphp                </div>
                <a href="{{ get_post_type_archive_link('athlete') }}" class="btn btn-quiet btn-icon mt-9"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14M5 12h14" /></svg>{{ __('Pełna kadra', 'mikroloty') }}</a>
            </div>
        </section>
    @endif

    {{-- ============ GALLERY ============ --}}
    @if (! empty($gallery))
        <section id="gallery" class="section-y bg-white">
            <div class="container-site">
                <x-section-head
                    :title="$secGalleryTitle"
                    :link="$galleryLink['url'] ?? null"
                    :link-label="$galleryLink['title'] ?? ($galleryLink ? __('Wszystkie zdjęcia', 'mikroloty') : null)" />
                <div class="grid gap-3" style="grid-template-columns:repeat(4,1fr);grid-auto-rows:1fr;">
                    @foreach (array_slice($gallery, 0, 5) as $i => $image)
                        <div class="relative overflow-hidden bg-placeholder {{ $i === 0 ? 'col-span-2 row-span-2' : '' }}" style="aspect-ratio:1/1;">
                            <img src="{{ $image['sizes']['large'] ?? $image['url'] }}" alt="{{ $image['alt'] ?: 'Galeria zawodów mikrolotowych' }}" class="absolute inset-0 w-full h-full object-cover transition-transform duration-300 hover:scale-105" />
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
