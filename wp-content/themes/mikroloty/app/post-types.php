<?php

/**
 * Custom Post Type registration.
 *
 * Data model (post-type keys are English; rewrite slugs stay Polish for SEO):
 *  - competition — event calendar and results
 *  - athlete     — one post per national-squad athlete (Kadra list + profile)
 *  - document    — downloadable PDF files
 *  - faq         — questions and answers
 *  - album       — photo gallery albums
 *  - news        — native WordPress posts + categories (Zawody / Kadra / Komisja / Szkolenie)
 *
 * Fields are provided by ACF Pro (see app/acf.php and the acf-json/ directory).
 */

namespace App;

/**
 * CPT: Competition — calendar and results.
 */
add_action('init', function () {
    register_post_type('competition', [
        'labels' => [
            'name' => __('Zawody', 'mikroloty'),
            'singular_name' => __('Zawody', 'mikroloty'),
            'menu_name' => __('Zawody', 'mikroloty'),
            'add_new' => __('Dodaj zawody', 'mikroloty'),
            'add_new_item' => __('Dodaj nowe zawody', 'mikroloty'),
            'edit_item' => __('Edytuj zawody', 'mikroloty'),
            'view_item' => __('Zobacz zawody', 'mikroloty'),
            'search_items' => __('Szukaj zawodów', 'mikroloty'),
            'not_found' => __('Nie znaleziono zawodów', 'mikroloty'),
            'all_items' => __('Wszystkie zawody', 'mikroloty'),
            'archives' => __('Kalendarz zawodów', 'mikroloty'),
        ],
        'public' => true,
        'has_archive' => true,
        'menu_position' => 20,
        'menu_icon' => 'dashicons-awards',
        'supports' => ['title', 'editor', 'thumbnail', 'excerpt', 'revisions'],
        'rewrite' => ['slug' => 'zawody', 'with_front' => false],
        'show_in_rest' => true,
    ]);
}, 10);

/**
 * Competition archive order: ongoing and upcoming first (nearest on top), then
 * past ones (latest on top). Undated ones close the first group. Done in SQL so that it also holds
 * across pages.
 */
add_filter('posts_clauses', function (array $clauses, \WP_Query $query): array {
    if (is_admin() || ! $query->is_main_query() || ! $query->is_post_type_archive('competition')) {
        return $clauses;
    }

    global $wpdb;

    foreach (['start' => 'start_date', 'end' => 'end_date', 'status' => 'status'] as $alias => $key) {
        $clauses['join'] .= $wpdb->prepare(
            " LEFT JOIN {$wpdb->postmeta} AS comp_{$alias} ON comp_{$alias}.post_id = {$wpdb->posts}.ID AND comp_{$alias}.meta_key = %s",
            $key
        );
    }

    $start = "COALESCE(comp_start.meta_value, '')";
    $end = "COALESCE(NULLIF(comp_end.meta_value, ''), {$start})";
    $status = "COALESCE(comp_status.meta_value, '')";
    $past = $wpdb->prepare("({$status} = 'finished' OR ({$status} <> 'ongoing' AND {$end} <> '' AND {$end} < %s))", current_time('Ymd'));

    $clauses['groupby'] = "{$wpdb->posts}.ID";
    $clauses['orderby'] = "{$past} ASC, ({$start} = '') ASC, CASE WHEN {$past} THEN '' ELSE {$start} END ASC, {$start} DESC, {$wpdb->posts}.ID DESC";

    return $clauses;
}, 10, 2);

/**
 * People CPTs shown together on one "Kadra" page (per season):
 *  - athlete — squad members and the national team
 *  - judge   — competition judges
 *
 * Both share one season taxonomy (`sezon`) so a year selects all groups at once.
 * The national team is not a separate list: its years are ticked on the athlete
 * (ACF field `national_team_seasons`), independently of the squad years. Only
 * `athlete` has an archive (/kadra/ renders all sections); no single views.
 */
add_action('init', function () {
    register_post_type('athlete', [
        'labels' => [
            'name' => __('Kadra', 'mikroloty'),
            'singular_name' => __('Zawodnik', 'mikroloty'),
            'menu_name' => __('Kadra', 'mikroloty'),
            'add_new' => __('Dodaj zawodnika', 'mikroloty'),
            'add_new_item' => __('Dodaj nowego zawodnika', 'mikroloty'),
            'edit_item' => __('Edytuj zawodnika', 'mikroloty'),
            'search_items' => __('Szukaj zawodników', 'mikroloty'),
            'not_found' => __('Nie znaleziono zawodników', 'mikroloty'),
            'all_items' => __('Zawodnicy', 'mikroloty'),
            'archives' => __('Kadra narodowa', 'mikroloty'),
        ],
        'public' => true,
        'has_archive' => true,
        'menu_position' => 21,
        'menu_icon' => 'dashicons-groups',
        'supports' => ['title', 'thumbnail', 'revisions'],
        'rewrite' => ['slug' => 'kadra', 'with_front' => false],
        'show_in_rest' => true,
    ]);

    register_post_type('judge', [
        'labels' => [
            'name' => __('Sędziowie', 'mikroloty'),
            'singular_name' => __('Sędzia', 'mikroloty'),
            'menu_name' => __('Sędziowie', 'mikroloty'),
            'add_new' => __('Dodaj sędziego', 'mikroloty'),
            'add_new_item' => __('Dodaj nowego sędziego', 'mikroloty'),
            'edit_item' => __('Edytuj sędziego', 'mikroloty'),
            'search_items' => __('Szukaj sędziów', 'mikroloty'),
            'not_found' => __('Nie znaleziono sędziów', 'mikroloty'),
            'all_items' => __('Wszyscy sędziowie', 'mikroloty'),
        ],
        'public' => true,
        'has_archive' => false,
        'show_in_menu' => 'edit.php?post_type=athlete',
        'supports' => ['title', 'thumbnail', 'revisions'],
        'rewrite' => ['slug' => 'sedziowie', 'with_front' => false],
        'show_in_rest' => true,
    ]);

    /**
     * Taxonomy: Sezon — the season(s) a person belongs to, shared by both
     * people CPTs. Non-hierarchical (tag-style): editors type years
     * comma-separated ("2025, 2026"). Powers the per-year Kadra view.
     */
    register_taxonomy('sezon', ['athlete', 'judge'], [
        'labels' => [
            'name' => __('Sezony', 'mikroloty'),
            'singular_name' => __('Sezon', 'mikroloty'),
            'menu_name' => __('Sezony kadry', 'mikroloty'),
            'add_new_item' => __('Dodaj rok', 'mikroloty'),
            'new_item_name' => __('Rok (np. 2026)', 'mikroloty'),
            'separate_items_with_commas' => __('Lata po przecinku, np. 2025, 2026', 'mikroloty'),
        ],
        'public' => true,
        'hierarchical' => false,
        'show_admin_column' => true,
        'rewrite' => ['slug' => 'kadra-sezon', 'with_front' => false],
        'show_in_rest' => true,
    ]);
}, 10);

/**
 * No individual profile for people CPTs — redirect any single URL to the
 * unified Kadra page.
 */
add_action('template_redirect', function () {
    if (is_singular(['athlete', 'judge'])) {
        wp_safe_redirect(get_post_type_archive_link('athlete'), 301);
        exit;
    }
});

/**
 * National team years in the athlete list (wp-admin).
 */
add_filter('manage_athlete_posts_columns', function (array $columns): array {
    $columns['national_team'] = __('Reprezentacja', 'mikroloty');

    return $columns;
});
add_action('manage_athlete_posts_custom_column', function (string $column, int $postId): void {
    if ($column === 'national_team') {
        echo esc_html(implode(', ', mikroloty_national_team_years($postId)) ?: '-');
    }
}, 10, 2);

/**
 * CPT: Document — downloadable PDF files (regulations, rules, forms…).
 */
add_action('init', function () {
    register_post_type('document', [
        'labels' => [
            'name' => __('Dokumenty', 'mikroloty'),
            'singular_name' => __('Dokument', 'mikroloty'),
            'menu_name' => __('Dokumenty', 'mikroloty'),
            'add_new' => __('Dodaj dokument', 'mikroloty'),
            'add_new_item' => __('Dodaj nowy dokument', 'mikroloty'),
            'edit_item' => __('Edytuj dokument', 'mikroloty'),
            'view_item' => __('Zobacz dokument', 'mikroloty'),
            'search_items' => __('Szukaj dokumentów', 'mikroloty'),
            'not_found' => __('Nie znaleziono dokumentów', 'mikroloty'),
            'all_items' => __('Wszystkie dokumenty', 'mikroloty'),
        ],
        'public' => true,
        'has_archive' => false,
        'menu_position' => 22,
        'menu_icon' => 'dashicons-media-document',
        'supports' => ['title', 'revisions'],
        'rewrite' => ['slug' => 'dokumenty', 'with_front' => false],
        'show_in_rest' => true,
    ]);
}, 10);

/**
 * CPT: FAQ — questions and answers, grouped by topic.
 */
add_action('init', function () {
    register_post_type('faq', [
        'labels' => [
            'name' => __('FAQ', 'mikroloty'),
            'singular_name' => __('Pytanie FAQ', 'mikroloty'),
            'menu_name' => __('FAQ', 'mikroloty'),
            'add_new' => __('Dodaj pytanie', 'mikroloty'),
            'add_new_item' => __('Dodaj nowe pytanie', 'mikroloty'),
            'edit_item' => __('Edytuj pytanie', 'mikroloty'),
            'view_item' => __('Zobacz pytanie', 'mikroloty'),
            'search_items' => __('Szukaj w FAQ', 'mikroloty'),
            'not_found' => __('Nie znaleziono pytań', 'mikroloty'),
            'all_items' => __('Wszystkie pytania', 'mikroloty'),
        ],
        'public' => true,
        'publicly_queryable' => false,
        'has_archive' => false,
        'menu_position' => 23,
        'menu_icon' => 'dashicons-editor-help',
        'supports' => ['title', 'page-attributes'],
        'rewrite' => false,
        'show_in_rest' => true,
    ]);
}, 10);

/**
 * CPT: Album - photo gallery, one post per event. Newest first.
 */
add_action('init', function () {
    register_post_type('album', [
        'labels' => [
            'name' => __('Galeria', 'mikroloty'),
            'singular_name' => __('Album', 'mikroloty'),
            'menu_name' => __('Galeria', 'mikroloty'),
            'add_new' => __('Dodaj album', 'mikroloty'),
            'add_new_item' => __('Dodaj nowy album', 'mikroloty'),
            'edit_item' => __('Edytuj album', 'mikroloty'),
            'view_item' => __('Zobacz album', 'mikroloty'),
            'search_items' => __('Szukaj albumów', 'mikroloty'),
            'not_found' => __('Nie znaleziono albumów', 'mikroloty'),
            'all_items' => __('Wszystkie albumy', 'mikroloty'),
            'archives' => __('Galeria', 'mikroloty'),
        ],
        'public' => true,
        'has_archive' => true,
        'menu_position' => 24,
        'menu_icon' => 'dashicons-format-gallery',
        'supports' => ['title', 'thumbnail', 'revisions'],
        'rewrite' => ['slug' => 'galeria', 'with_front' => false],
        'show_in_rest' => true,
    ]);
}, 10);

/**
 * Full rows of three albums per page.
 */
add_action('pre_get_posts', function (\WP_Query $query): void {
    if (! is_admin() && $query->is_main_query() && $query->is_post_type_archive('album')) {
        $query->set('posts_per_page', 12);
    }
});

/**
 * Default news categories — created once, on theme activation.
 * Editors get ready-made tile labels: Zawody / Kadra / Komisja / Szkolenie.
 */
add_action('after_switch_theme', function () {
    $categories = [
        'zawody' => __('Zawody', 'mikroloty'),
        'kadra' => __('Kadra', 'mikroloty'),
        'komisja' => __('Komisja', 'mikroloty'),
        'szkolenie' => __('Szkolenie', 'mikroloty'),
    ];

    foreach ($categories as $slug => $name) {
        if (! term_exists($slug, 'category')) {
            wp_insert_term($name, 'category', ['slug' => $slug]);
        }
    }
});
