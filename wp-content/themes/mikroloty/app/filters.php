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
