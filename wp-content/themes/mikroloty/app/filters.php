<?php

/**
 * Theme filters.
 */

namespace App;

/**
 * Plain ellipsis: excerpts are printed escaped, so a link here would show up as code.
 */
add_filter('excerpt_more', fn () => '…');

/**
 * Keep punctuation as typed: no automatic long dashes or curly quotes.
 */
add_filter('run_wptexturize', '__return_false');

/**
 * Browser tab and search results: cup name with its season, list name as on the page.
 */
add_filter('document_title_parts', function (array $parts): array {
    if (is_singular('compcal_series') && function_exists('compcal_get_series')) {
        $parts['title'] = mikroloty_series_title(compcal_get_series(get_queried_object_id()));
    } elseif (is_post_type_archive('compcal_series')) {
        $parts['title'] = __('Rankingi', 'mikroloty');
    }

    return $parts;
});

/**
 * Blocks and shortcodes of the FlyResult Competitions plugin look like our pages.
 */
add_filter('compcal_template_html', function ($html, string $name, array $data) {
    return match ($name) {
        'row' => view('components.competition-row', ['id' => $data['competition']['id']])->render(),
        'results' => view('partials.competition-results', ['results' => $data['results'], 'resultsStatus' => $data['competition']['results_status']])->render(),
        'standings' => view('partials.standings', ['standings' => $data['standings'], 'competitions' => $data['competitions']])->render(),
        default => $html,
    };
}, 10, 3);

/**
 * Drawings of the competition tasks inside the page text: [rysunek nazwa="trasa"].
 * Inline, so that they use the font and colours of the page.
 */
add_shortcode('rysunek', function ($atts): string {
    $name = sanitize_key(shortcode_atts(['nazwa' => ''], $atts)['nazwa']);
    $file = get_theme_file_path("resources/images/konkurencje/{$name}.svg");

    return $name && is_file($file) ? '<figure class="task-drawing">'.file_get_contents($file).'</figure>' : '';
});
