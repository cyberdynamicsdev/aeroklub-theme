@extends('layouts.app')

@section('content')
    @php
        $postsPage = get_option('page_for_posts');
        $title = is_category() ? single_cat_title('', false) : ($postsPage ? get_the_title($postsPage) : 'Aktualności');
    @endphp

    <x-page-header :title="$title" :crumbs="[['label' => __('Aktualności', 'mikroloty')]]" />

    <section class="bg-white" style="padding-block:clamp(24px,3vw,32px) clamp(44px,6vw,72px);">
        <div class="container-site">
            @if (have_posts())
                <div class="grid gap-5 lg:gap-8 sm:grid-cols-2 lg:grid-cols-3">
                    @while (have_posts())
                        @php the_post(); @endphp                        <x-news-card />
                    @endwhile
                </div>
                <div class="mt-12 empty:hidden">{!! paginate_links(['type' => 'list', 'prev_text' => '←', 'next_text' => '→']) !!}</div>
            @else
                <p class="text-ink-3">{{ __('Brak aktualności do wyświetlenia.', 'mikroloty') }}</p>
            @endif
        </div>
    </section>
@endsection
