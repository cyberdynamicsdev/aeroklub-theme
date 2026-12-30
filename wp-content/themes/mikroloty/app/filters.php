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
