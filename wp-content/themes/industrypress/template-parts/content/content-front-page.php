<?php
/**
 * Content of a static front page shown alongside homepage sections.
 *
 * @package IndustryPress
 */

while ( have_posts() ) :
	the_post();
	?>
	<section class="ip-section ip-section--page-content">
		<div class="site-width ip-section-inner">
			<div class="entry-content"><?php the_content(); ?></div>
		</div>
	</section>
	<?php
endwhile;
