@extends('layouts.app')

@section('content')
    <x-page-header
        :title="__('Rankingi', 'mikroloty')"
        :crumbs="[['label' => __('Zawody', 'mikroloty'), 'url' => mikroloty_competitions_url()], ['label' => __('Rankingi', 'mikroloty')]]" />

    <section style="padding-block:clamp(40px,5vw,64px);" class="bg-white">
        <div class="container-site">
            @forelse ($GLOBALS['wp_query']->posts as $post)
                @php $series = compcal_get_series($post->ID); @endphp
                <article class="group relative flex items-center gap-4 py-4 border-t border-line first:border-t-0 first:pt-0">
                    <div class="flex-none bg-primary text-white text-center font-heading font-bold flex items-center justify-center" style="width:60px;height:60px;font-size:20px;line-height:1;">{{ $series['season'] ?: '-' }}</div>
                    <h2 class="flex-1 min-w-0 font-heading font-semibold text-ink group-hover:text-primary m-0" style="font-size:17px;line-height:1.2;">
                        <a href="{{ $series['url'] }}" class="after:absolute after:inset-0">{{ mikroloty_series_title($series) }}</a>
                    </h2>
                </article>
            @empty
                <p class="text-ink-3 m-0">{{ __('Brak rankingów do wyświetlenia.', 'mikroloty') }}</p>
            @endforelse

            <div class="mt-12 empty:hidden">{!! paginate_links(['type' => 'list', 'prev_text' => '←', 'next_text' => '→']) !!}</div>
        </div>
    </section>
@endsection
