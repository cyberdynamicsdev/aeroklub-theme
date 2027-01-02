@extends('layouts.app')

@section('content')
    @while (have_posts())
        @php
            the_post();
            $series = compcal_get_series(get_the_ID());
            $locked = post_password_required();
            $title = get_the_title();
            if ($series['season'] !== '' && ! str_contains($title, $series['season'])) {
                $title .= ' ' . $series['season'];
            }
            $standings = $locked ? [] : compcal_get_standings(get_the_ID());
            $listed = array_column(array_filter($series['competitions'], fn ($item) => $item['included'] && is_post_publicly_viewable($item['id'])), 'id');
            $competitions = $locked ? [] : array_filter(array_map('mikroloty_competition', $listed));
        @endphp

        <x-page-header
            :title="$title"
            :crumbs="[['label' => __('Zawody', 'mikroloty'), 'url' => mikroloty_competitions_url()], ['label' => $title]]" />

        <section style="padding-block:clamp(32px,5vw,64px);" class="bg-white">
            <div class="container-site grid grid-cols-[minmax(0,1fr)] gap-y-14">
                @if (get_the_content())
                    <div class="prose prose-lg max-w-[820px] prose-headings:font-heading prose-headings:font-bold prose-headings:text-primary prose-a:text-primary">
                        @php the_content(); @endphp
                    </div>
                @endif

                @if ($standings)
                    @include('partials.standings')
                @elseif (! $locked)
                    <p class="text-ink-3 m-0" style="font-size:17px;">{{ __('Klasyfikacja pojawi się po pierwszych oficjalnych wynikach.', 'mikroloty') }}</p>
                @endif

                @if ($competitions)
                    <div>
                        <x-section-head :title="__('Zawody w klasyfikacji', 'mikroloty')" />
                        <div>
                            @foreach ($competitions as $competition)
                                <x-competition-row :id="$competition['id']" actions />
                            @endforeach
                        </div>
                    </div>
                @endif

                <a href="{{ mikroloty_competitions_url() }}" class="btn btn-quiet justify-self-start">{{ __('Wróć do kalendarza', 'mikroloty') }}</a>
            </div>
        </section>
    @endwhile
@endsection
