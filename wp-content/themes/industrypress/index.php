<?php
/**
 * Main template: the blog (latest posts) and fallback for every view.
 *
 * @package IndustryPress
 */

get_header();
get_template_part( 'template-parts/layout/listing', null, array( 'context' => is_home() ? 'blog' : 'archive' ) );
get_footer();
