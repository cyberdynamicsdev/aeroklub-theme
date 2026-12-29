@extends('layouts.app')

@section('content')
    <x-page-header :title="__('Galeria', 'mikroloty')" :crumbs="[['label' => __('Galeria', 'mikroloty')]]" />

    <section class="bg-white" style="padding-block:24px clamp(44px,6vw,72px);">
        <div class="container-site">
            @if (have_posts())
                <div class="grid gap-5 lg:gap-8 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($GLOBALS['wp_query']->posts as $album)
                        <x-album-card :id="$album->ID" />
                    @endforeach
                </div>
                <div class="mt-12 empty:hidden">{!! paginate_links(['type' => 'list', 'prev_text' => '←', 'next_text' => '→']) !!}</div>
            @else
                <p class="text-ink-3 m-0">{{ __('Brak albumów do wyświetlenia.', 'mikroloty') }}</p>
            @endif
        </div>
    </section>
@endsection
