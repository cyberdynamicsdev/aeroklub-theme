<?php

/**
 * Theme helper functions (global namespace — convenient to call from Blade).
 */

if (! function_exists('mikroloty_month_genitive')) {
    /**
     * Polish month name in the genitive case (e.g. 7 → "lipca").
     * Independent of the installed WP locale — guarantees correct grammar.
     */
    function mikroloty_month_genitive(int $m): string
    {
        $months = [
            1 => 'stycznia', 2 => 'lutego', 3 => 'marca', 4 => 'kwietnia',
            5 => 'maja', 6 => 'czerwca', 7 => 'lipca', 8 => 'sierpnia',
            9 => 'września', 10 => 'października', 11 => 'listopada', 12 => 'grudnia',
        ];

        return $months[$m] ?? '';
    }
}

if (! function_exists('mikroloty_month_abbr')) {
    /**
     * Three-letter Polish month abbreviation (1 → "Sty", 7 → "Lip").
     */
    function mikroloty_month_abbr(int $m): string
    {
        $abbr = [
            1 => 'Sty', 2 => 'Lut', 3 => 'Mar', 4 => 'Kwi',
            5 => 'Maj', 6 => 'Cze', 7 => 'Lip', 8 => 'Sie',
            9 => 'Wrz', 10 => 'Paź', 11 => 'Lis', 12 => 'Gru',
        ];

        return $abbr[$m] ?? '';
    }
}

if (! function_exists('mikroloty_date_range')) {
    /**
     * Formats a date range (Ymd as in ACF, or Y-m-d).
     * Examples: "18-20 lipca 2026", "28 czerwca - 2 lipca 2026", "5 września 2026".
     */
    function mikroloty_date_range($start, $end = null): string
    {
        if (! $start) {
            return '';
        }

        [$start, $end] = str_replace('-', '', [(string) $start, (string) $end]);

        $ds = \DateTime::createFromFormat('Ymd', (string) $start);
        if (! $ds) {
            return '';
        }

        $de = $end ? \DateTime::createFromFormat('Ymd', (string) $end) : null;

        $day = fn ($d) => (int) $d->format('j');
        $month = fn ($d) => mikroloty_month_genitive((int) $d->format('n'));
        $year = fn ($d) => $d->format('Y');

        if (! $de || $ds == $de) {
            return sprintf('%d %s %s', $day($ds), $month($ds), $year($ds));
        }

        // Same month and year: "18-20 lipca 2026"
        if ($ds->format('Ym') === $de->format('Ym')) {
            return sprintf('%d-%d %s %s', $day($ds), $day($de), $month($de), $year($de));
        }

        // Same year, different months: "28 czerwca - 2 lipca 2026"
        if ($ds->format('Y') === $de->format('Y')) {
            return sprintf('%d %s - %d %s %s', $day($ds), $month($ds), $day($de), $month($de), $year($de));
        }

        // Different years
        return sprintf(
            '%d %s %s - %d %s %s',
            $day($ds), $month($ds), $year($ds),
            $day($de), $month($de), $year($de)
        );
    }
}

if (! function_exists('mikroloty_competition_status')) {
    /**
     * Returns the label and pill classes for a competition status.
     *
     * @return array{label: string, classes: string}
     */
    function mikroloty_competition_status(?string $status): array
    {
        return match ($status) {
            'ongoing' => [
                'label' => __('W trakcie', 'mikroloty'),
                'classes' => 'bg-accent text-primary',
            ],
            'finished' => [
                'label' => __('Zakończone', 'mikroloty'),
                'classes' => 'bg-primary-light text-white',
            ],
            'cancelled' => [
                'label' => __('Odwołane', 'mikroloty'),
                'classes' => 'bg-ink text-white',
            ],
            default => [
                'label' => __('Planowane', 'mikroloty'),
                'classes' => 'bg-white text-primary border border-line-2',
            ],
        };
    }
}

if (! function_exists('mikroloty_competition')) {
    /**
     * Competition from the FlyResult Competitions plugin. Null when it does not
     * exist or the plugin is off. The status comes from the panel or from
     * synchronisation and is never guessed from the dates.
     */
    function mikroloty_competition(int $postId): ?array
    {
        return function_exists('compcal_get_competition') ? compcal_get_competition($postId) : null;
    }
}

if (! function_exists('mikroloty_competitions_url')) {
    /**
     * URL of the competition calendar. Null when the plugin is off.
     */
    function mikroloty_competitions_url(): ?string
    {
        return function_exists('compcal_get_archive_url') ? (compcal_get_archive_url() ?: null) : null;
    }
}

if (! function_exists('mikroloty_finished_competitions')) {
    /**
     * IDs of the latest finished competitions, newest first.
     *
     * @return int[]
     */
    function mikroloty_finished_competitions(int $limit): array
    {
        if ($limit < 1 || ! post_type_exists('compcal_competition')) {
            return [];
        }

        // The plugin has no function for this, so its fields are read directly.
        return get_posts([
            'post_type' => 'compcal_competition',
            'posts_per_page' => $limit,
            'fields' => 'ids',
            'meta_key' => '_compcal_start_date',
            'orderby' => 'meta_value',
            'order' => 'DESC',
            'meta_query' => [['key' => '_compcal_status', 'value' => 'finished']],
            'suppress_filters' => false,
        ]);
    }
}

if (! function_exists('mikroloty_cup_url')) {
    /**
     * URL of the cup of the latest season. Until there is one: the page with
     * the old ranking.
     */
    function mikroloty_cup_url(): ?string
    {
        $cups = post_type_exists('compcal_series') ? get_posts([
            'post_type' => 'compcal_series',
            'posts_per_page' => 1,
            'fields' => 'ids',
            'meta_key' => '_compcal_series_season',
            'orderby' => 'meta_value',
            'order' => 'DESC',
            'meta_query' => [['key' => '_compcal_series_format', 'value' => 'cup']],
            'suppress_filters' => false,
        ]) : [];

        return $cups ? get_permalink($cups[0]) : mikroloty_page_url('ranking');
    }
}

if (! function_exists('mikroloty_series_title')) {
    /**
     * Cup name with its season: "Mikrolotowy Puchar Polski 2026". The season is
     * a separate field, so it is added only when the name does not have it.
     */
    function mikroloty_series_title(array $series): string
    {
        return $series['season'] === '' || str_contains($series['title'], $series['season'])
            ? $series['title']
            : $series['title'].' '.$series['season'];
    }
}

if (! function_exists('mikroloty_points')) {
    /**
     * Points without needless zeros: "68", "12,5", "9 096,1". Some Polish language
     * packs lack the thousands separator, and the default one is a comma as well.
     */
    function mikroloty_points(float $points): string
    {
        global $wp_locale;

        $decimals = strlen(rtrim(substr(strrchr(number_format($points, 3, '.', ''), '.'), 1), '0'));
        $decimalPoint = $wp_locale->number_format['decimal_point'];
        $thousands = $wp_locale->number_format['thousands_sep'];

        return number_format($points, $decimals, $decimalPoint, $thousands === $decimalPoint ? "\u{A0}" : $thousands);
    }
}

if (! function_exists('mikroloty_score')) {
    /**
     * Result as typed, with a space between thousands: "4 305,9". Anything that
     * is not a plain number ("DNF", a time, a distance) stays as it is.
     */
    function mikroloty_score(string $score): string
    {
        return preg_match('/^(\d{4,})([.,]\d+)?$/', $score, $m)
            ? number_format((float) $m[1], 0, '', "\u{A0}").($m[2] ?? '')
            : $score;
    }
}

if (! function_exists('mikroloty_competition_badge')) {
    /**
     * Calendar label: "ongoing", "cancelled", or a countdown in the last 14 days
     * before the start. In season there is an event about every two weeks, so
     * usually only the nearest one is marked. Null = no label.
     *
     * @return array{label: string, classes: string}|null
     */
    function mikroloty_competition_badge(array $competition, int $maxDays = 14): ?array
    {
        if (in_array($competition['status'], ['ongoing', 'cancelled'], true)) {
            return mikroloty_competition_status($competition['status']);
        }

        $days = $competition['days_to_start'];
        if ($competition['status'] !== 'planned' || $days === null || $days < 1 || $days > $maxDays) {
            return null;
        }

        return [
            'label' => $days === 1 ? __('Jutro', 'mikroloty') : sprintf(__('Za %d dni', 'mikroloty'), $days),
            'classes' => 'text-primary border-primary',
        ];
    }
}

if (! function_exists('mikroloty_t')) {
    /**
     * Translate a global (ACF options) string via Polylang, when active.
     * Falls back to the original text if Polylang is not installed.
     * Strings must be registered first (see app/polylang.php).
     */
    function mikroloty_t($text)
    {
        if (($text || $text === '0') && function_exists('pll__')) {
            return pll__($text);
        }

        return $text;
    }
}

if (! function_exists('mikroloty_page_url')) {
    /**
     * Address of a published page by its slug, in the current language when
     * Polylang is active. Null when there is no such page.
     */
    function mikroloty_page_url(string $slug): ?string
    {
        $id = get_page_by_path($slug)?->ID;

        if ($id && function_exists('pll_get_post')) {
            $id = pll_get_post($id) ?: $id;
        }

        return $id && get_post_status($id) === 'publish' ? get_permalink($id) : null;
    }
}

if (! function_exists('mikroloty_current_season_term')) {
    /**
     * The "current" season term for a people taxonomy: the current year if it
     * exists, otherwise the most recent season. Null if no seasons defined.
     */
    function mikroloty_current_season_term(string $taxonomy = 'sezon'): ?\WP_Term
    {
        $year = date('Y');
        $term = get_term_by('name', $year, $taxonomy);

        if ($term instanceof \WP_Term) {
            return $term;
        }

        return mikroloty_seasons()[0] ?? null;
    }
}

if (! function_exists('mikroloty_national_team_years')) {
    /**
     * Years in which the athlete was in the national team, newest first. Names,
     * not term IDs: with Polylang each language has its own season terms.
     *
     * @return string[]
     */
    function mikroloty_national_team_years(int $athleteId): array
    {
        $years = [];
        foreach ((array) get_post_meta($athleteId, 'national_team_seasons', true) as $termId) {
            $term = $termId ? get_term((int) $termId, 'sezon') : null;
            if ($term instanceof \WP_Term) {
                $years[] = $term->name;
            }
        }
        rsort($years);

        return $years;
    }
}

if (! function_exists('mikroloty_national_team')) {
    /**
     * Athletes in the national team in the given season (any season if null).
     *
     * @return \WP_Post[]
     */
    function mikroloty_national_team(?\WP_Term $season = null): array
    {
        $athletes = get_posts(['post_type' => 'athlete', 'posts_per_page' => -1, 'orderby' => 'menu_order title', 'order' => 'ASC']);

        return array_values(array_filter($athletes, function ($athlete) use ($season) {
            $years = mikroloty_national_team_years($athlete->ID);

            return $season ? in_array($season->name, $years, true) : (bool) $years;
        }));
    }
}

if (! function_exists('mikroloty_seasons')) {
    /**
     * Seasons with anyone to show, newest first, including years used only for
     * the national team (WordPress does not count those).
     *
     * @return \WP_Term[]
     */
    function mikroloty_seasons(): array
    {
        $terms = get_terms(['taxonomy' => 'sezon', 'hide_empty' => false, 'orderby' => 'name', 'order' => 'DESC']);
        if (is_wp_error($terms)) {
            return [];
        }

        $teamYears = array_merge([], ...array_map(fn ($athlete) => mikroloty_national_team_years($athlete->ID), mikroloty_national_team()));

        return array_values(array_filter($terms, fn ($term) => $term->count > 0 || in_array($term->name, $teamYears, true)));
    }
}

if (! function_exists('mikroloty_news_url')) {
    /**
     * URL of the news list. Null when no posts page is set: get_permalink(0)
     * would silently return the current post instead.
     */
    function mikroloty_news_url(): ?string
    {
        $page = get_option('show_on_front') === 'page' ? (int) get_option('page_for_posts') : 0;

        return $page ? (get_permalink($page) ?: null) : null;
    }
}

if (! function_exists('mikroloty_post_category')) {
    /**
     * Name of the post's first real category; WordPress's default
     * "Uncategorized" is skipped.
     */
    function mikroloty_post_category(int $postId): string
    {
        foreach (get_the_category($postId) as $category) {
            if (! in_array($category->slug, ['uncategorized', 'bez-kategorii'], true)) {
                return $category->name;
            }
        }

        return '';
    }
}

if (! function_exists('mikroloty_announcement')) {
    /**
     * Announcement from the panel, or null when it is off, incomplete or past
     * its last day.
     *
     * @return array{title: string, details: string, url: string, image: int, image_mobile: int}|null
     */
    function mikroloty_announcement(): ?array
    {
        $title = (string) get_field('announcement_title', 'option');
        $url = (string) get_field('announcement_url', 'option');
        $until = (string) get_field('announcement_until', 'option');

        if (! get_field('announcement_active', 'option') || ! $title || ! $url || ($until && $until < current_time('Ymd'))) {
            return null;
        }

        return [
            'title' => mikroloty_t($title),
            'details' => (string) mikroloty_t(get_field('announcement_details', 'option')),
            'url' => $url,
            'image' => (int) get_field('announcement_image', 'option'),
            'image_mobile' => (int) get_field('announcement_image_mobile', 'option'),
        ];
    }
}

if (! function_exists('mikroloty_post_competitions')) {
    /**
     * IDs of competitions that have the given news post in "Powiązane
     * aktualności", latest first.
     *
     * @return int[]
     */
    function mikroloty_post_competitions(int $postId): array
    {
        if (! post_type_exists('compcal_competition')) {
            return [];
        }

        // LIKE narrows the list down, in_array() decides: the IDs are stored as a serialized array.
        $ids = get_posts([
            'post_type' => 'compcal_competition',
            'posts_per_page' => -1,
            'fields' => 'ids',
            'meta_query' => [['key' => 'related_posts', 'value' => (string) $postId, 'compare' => 'LIKE']],
            'suppress_filters' => false,
        ]);
        $ids = array_filter($ids, fn ($id) => in_array($postId, array_map('intval', (array) get_post_meta($id, 'related_posts', true)), true));
        usort($ids, fn ($a, $b) => strcmp((string) mikroloty_competition($b)['start_date'], (string) mikroloty_competition($a)['start_date']));

        return $ids;
    }
}

if (! function_exists('mikroloty_competition_signup_url')) {
    /**
     * Sign-up link while entries are open: before the start and not after the
     * deadline. Empty otherwise.
     */
    function mikroloty_competition_signup_url(array $competition): string
    {
        $deadline = (string) get_post_meta($competition['id'], 'signup_deadline', true);
        $open = $competition['status'] === 'planned'
            && ($competition['days_to_start'] === null || $competition['days_to_start'] > 0)
            && (! $deadline || $deadline >= current_time('Ymd'));

        return $open ? (string) get_post_meta($competition['id'], 'signup_url', true) : '';
    }
}

if (! function_exists('mikroloty_start_contact_url')) {
    /**
     * Contact page with the "I want to start competing" topic selected.
     */
    function mikroloty_start_contact_url(): ?string
    {
        $contact = mikroloty_page_url('kontakt');

        return $contact ? add_query_arg('temat', 'start', $contact) : null;
    }
}
