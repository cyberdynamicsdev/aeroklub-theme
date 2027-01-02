@extends('layouts.app')

@section('content')
    @while (have_posts())
        @php the_post(); @endphp
        @php
            $tag = mikroloty_post_category(get_the_ID());
            $archiveUrl = mikroloty_news_url() ?: home_url('/');

            $competitions = post_password_required() ? [] : mikroloty_post_competitions(get_the_ID());

            // Same category first, topped up with the latest news.
            $categoryIds = array_diff(wp_get_post_categories(get_the_ID()), [(int) get_option('default_category')]);
            $relatedArgs = ['posts_per_page' => 3, 'fields' => 'ids', 'suppress_filters' => false];
            $related = $categoryIds
                ? get_posts($relatedArgs + ['category__in' => $categoryIds, 'post__not_in' => [get_the_ID()]])
                : [];
            if (count($related) < 3) {
                $latest = get_posts($relatedArgs + ['post__not_in' => [get_the_ID(), ...$related]]);
                $related = array_slice([...$related, ...$latest], 0, 3);
            }
        @endphp

        {{-- Układ jak w paralotniach: nagłówek na środku, zdjęcie na szerokość treści; tekst w węższej kolumnie. --}}
        <article class="bg-white" style="padding-block:clamp(32px,4vw,48px) clamp(48px,6vw,72px);">
            <div class="container-site">
                <header class="text-center">
                    @if ($tag)
                        <div class="uppercase font-bold text-primary mb-2" style="font-size:12px;line-height:1.4;">{{ $tag }}</div>
                    @endif
                    <h1 class="font-heading font-bold text-ink m-0 mx-auto text-balance" style="font-size:clamp(28px,4vw,42px);line-height:1.2;max-width:960px;">{{ get_the_title() }}</h1>
                    <div class="text-ink-3 mt-3" style="font-size:14.4px;line-height:1.4;">{{ get_the_date('d.m.Y') }}</div>
                </header>

                @if (has_post_thumbnail())
                    {!! get_the_post_thumbnail(get_the_ID(), 'full', ['class' => 'block w-full object-cover mt-5', 'style' => 'aspect-ratio:2/1;', 'sizes' => '(max-width: 1240px) 100vw, 1160px']) !!}
                @endif

                <div class="mx-auto" style="max-width:820px;">
                    @if (has_excerpt())
                        <p class="text-ink font-medium m-0 mt-8" style="font-size:19px;line-height:1.6;">{{ get_the_excerpt() }}</p>
                    @endif
                    <div class="prose prose-lg max-w-none mt-8 prose-headings:font-heading prose-headings:font-bold prose-headings:text-primary prose-a:text-primary">
                        @php the_content(); @endphp
                    </div>

                    @if ($competitions)
                        <div class="mt-12">
                            <h2 class="section-title heading-line mb-6">{{ __('Zawody', 'mikroloty') }}</h2>
                            <div>
                                @foreach ($competitions as $competition)
                                    <x-competition-row :id="$competition" actions />
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="flex flex-wrap gap-4 items-center justify-between mt-12">
                        <a href="{{ $archiveUrl }}" class="btn btn-quiet">{{ __('Wróć do aktualności', 'mikroloty') }}</a>
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(get_permalink()) }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 text-ink hover:text-primary" style="font-size:15px;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M13 22v-9h3l.5-4H13V6.5c0-1.1.3-1.9 1.9-1.9H17V1.1C16.6 1.1 15.4 1 14 1c-3 0-5 1.8-5 5.1V9H6v4h3v9h4z" /></svg>
                            {{ __('Udostępnij na Facebooku', 'mikroloty') }}
                        </a>
                    </div>
                </div>
            </div>
        </article>

        @if ($related)
            <section class="bg-white" style="padding-bottom:clamp(48px,6vw,72px);">
                <div class="container-site">
                    <x-section-head :title="__('Powiązane aktualności', 'mikroloty')" />
                    <div class="grid gap-5 lg:gap-8 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($related as $relatedId)
                            <x-news-card :id="$relatedId" />
                        @endforeach
                    </div>
                </div>
            </section>
        @endif
    @endwhile
@endsection
