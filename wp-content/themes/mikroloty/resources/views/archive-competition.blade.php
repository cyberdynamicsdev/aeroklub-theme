@extends('layouts.app')

@section('content')
    <x-page-header
        :title="mikroloty_t(get_field('archive_comp_title', 'option') ?: 'Kalendarz zawodów')"
        :lead="mikroloty_t(get_field('archive_comp_lead', 'option') ?: 'Pełna lista zawodów mikrolotowych - terminy, miejsca i wyniki zakończonych rund.')"
        :crumbs="[['label' => __('Zawody', 'mikroloty')]]" />

    @php
        // The query already sorts past events last (see app/post-types.php).
        [$past, $upcoming] = collect($GLOBALS['wp_query']->posts)
            ->partition(fn ($post) => mikroloty_competition_state($post->ID) === 'finished');
        $groups = array_filter([__('Nadchodzące', 'mikroloty') => $upcoming->all()]);
        foreach ($past as $post) {
            $year = substr((string) get_post_meta($post->ID, 'start_date', true), 0, 4);
            $groups[trim(__('Zakończone', 'mikroloty') . ' ' . $year)][] = $post;
        }
    @endphp

    <section style="padding-block:clamp(40px,5vw,64px);" class="bg-white">
        <div class="container-site">
            @forelse ($groups as $title => $competitions)
                <div class="mt-14 first:mt-0">
                    <x-section-head :title="$title" />
                    <div>
                        @foreach ($competitions as $competition)
                            <x-competition-row :id="$competition->ID" actions />
                        @endforeach
                    </div>
                </div>
            @empty
                <p class="text-ink-3 m-0">{{ __('Brak zawodów do wyświetlenia.', 'mikroloty') }}</p>
            @endforelse

            <div class="mt-12 empty:hidden">{!! paginate_links(['type' => 'list', 'prev_text' => '←', 'next_text' => '→']) !!}</div>
        </div>
    </section>
@endsection
