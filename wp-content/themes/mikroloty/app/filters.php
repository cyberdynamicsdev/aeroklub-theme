<?php

/**
 * Theme filters.
 */

namespace App;

/**
 * Plain ellipsis: excerpts are printed escaped, so a link here would show up as code.
 */
add_filter('excerpt_more', fn () => '…');
