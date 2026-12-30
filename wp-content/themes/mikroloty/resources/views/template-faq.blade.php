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
                    <x-faq-list :questions="$questions" />
                </div>
            @endforeach

            <x-contact-box :title="__('Nie znalazłeś odpowiedzi?', 'mikroloty')" :url="$contactUrl" />
        </div></div>
    </section>
@endsection
