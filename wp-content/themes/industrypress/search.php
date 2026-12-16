<?php
/**
 * Search results. Uses the Archive Settings.
 *
 * @package IndustryPress
 */

get_header();
get_template_part( 'template-parts/layout/listing', null, array( 'context' => 'archive' ) );
get_footer();
