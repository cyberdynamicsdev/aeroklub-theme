{{--
  Unified Kadra body: season switcher + three groups for the given season:
  1. Reprezentacja (athletes with this year ticked in national_team_seasons)
  2. Zawodnicy (athlete)
  3. Sędziowie (judge)
  Empty groups are skipped.
  Expects: $term (WP_Term|null) - the active season.
--}}
@php
    $activeTerm = $term ?? null;

    $people = function (string $postType) use ($activeTerm) {
        $args = ['post_type' => $postType, 'posts_per_page' => -1, 'orderby' => 'menu_order title', 'order' => 'ASC'];
        if ($activeTerm) {
            $args['tax_query'] = [['taxonomy' => 'sezon', 'field' => 'term_id', 'terms' => $activeTerm->term_id]];
        }

        return get_posts($args);
    };

    $groups = [
        ['title' => __('Reprezentacja', 'mikroloty'), 'people' => mikroloty_national_team($activeTerm)],
        ['title' => __('Zawodnicy', 'mikroloty'), 'people' => $people('athlete')],
        ['title' => __('Sędziowie', 'mikroloty'), 'people' => $people('judge')],
    ];
    $groups = array_filter($groups, fn ($group) => $group['people']);
@endphp

<section class="bg-white" style="padding-block:clamp(40px,5vw,64px);">
    <div class="container-site">
        @include('partials.season-nav', ['activeTermId' => $activeTerm?->term_id])

        @forelse ($groups as $group)
            <div class="mt-14 first:mt-0 [nav+&]:mt-0">
                <x-section-head :title="$group['title']" />
                <div class="grid gap-x-5 gap-y-7 grid-cols-2 sm:grid-cols-3 lg:grid-cols-6">
                    @foreach ($group['people'] as $person)
                        <x-athlete-card :id="$person->ID" />
                    @endforeach
                </div>
            </div>
        @empty
            <p class="text-ink-3 m-0">{{ __('Brak osób do wyświetlenia w tym sezonie.', 'mikroloty') }}</p>
        @endforelse
    </div>
</section>
