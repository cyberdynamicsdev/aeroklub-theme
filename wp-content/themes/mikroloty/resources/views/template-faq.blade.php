{{--
  Template Name: FAQ
--}}

@extends('layouts.app')

@section('content')
    @php
        the_post();
        $title = get_the_title();
        $labels = [
            'start' => __('Start w zawodach', 'mikroloty'),
            'licenses' => __('Licencje i przepisy', 'mikroloty'),
            'squad' => __('Kadra narodowa', 'mikroloty'),
            'other' => __('Inne', 'mikroloty'),
        ];

        // Without a known group a question lands in "Inne" instead of disappearing.
        $groups = array_fill_keys(array_keys($labels), []);
        foreach (get_posts(['post_type' => 'faq', 'posts_per_page' => -1, 'orderby' => 'menu_order', 'order' => 'ASC', 'suppress_filters' => false]) as $question) {
            $group = get_field('group', $question->ID);
            $groups[isset($labels[$group]) ? $group : 'other'][] = $question;
        }
        $groups = array_filter($groups);

        // Contact page (if it exists) for the "Didn't find an answer?" banner
        $contactPage = get_page_by_path('kontakt');
        $contactUrl = $contactPage ? get_permalink($contactPage) : home_url('/kontakt/');
    @endphp

    <x-page-header :title="$title" :crumbs="[['label' => $title]]" />

    <section class="bg-white" style="padding-block:clamp(32px,4vw,40px) clamp(44px,6vw,72px);">
        <div class="container-site"><div style="max-width:900px;">
            @foreach ($groups as $slug => $questions)
                <div class="mb-12">
                    <x-section-head :title="$labels[$slug]" />
                    <div class="border-t border-line">
                        @foreach ($questions as $question)
                            <details class="border-b border-line">
                                <summary class="cursor-pointer flex justify-between gap-5 items-center font-heading font-bold text-ink list-none" style="padding:18px 4px;font-size:17px;">
                                    {{ get_the_title($question) }}
                                    <span class="faq-toggle" aria-hidden="true"></span>
                                </summary>
                                <div class="prose max-w-none" style="padding:0 4px 22px;max-width:760px;">
                                    {!! get_field('answer', $question->ID) !!}
                                </div>
                            </details>
                        @endforeach
                    </div>
                </div>
            @endforeach

            {{-- Didn't find an answer? --}}
            <div class="bg-surface flex flex-wrap gap-5 items-center justify-between" style="padding:clamp(24px,3vw,32px);">
                <div>
                    <h2 class="font-heading font-bold text-primary m-0 mb-1.5" style="font-size:22px;">{{ __('Nie znalazłeś odpowiedzi?', 'mikroloty') }}</h2>
                    <p class="m-0 text-ink-3" style="font-size:15px;">{{ __('Napisz do nas - chętnie pomożemy postawić pierwsze kroki w sporcie mikrolotowym.', 'mikroloty') }}</p>
                </div>
                <a href="{{ $contactUrl }}" class="btn btn-primary whitespace-nowrap">{{ __('Skontaktuj się', 'mikroloty') }}</a>
            </div>
        </div></div>
    </section>
@endsection
