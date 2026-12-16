<?php
/**
 * Category, tag, author and date archives.
 *
 * @package IndustryPress
 */

get_header();
get_template_part( 'template-parts/layout/listing', null, array( 'context' => 'archive' ) );
get_footer();
