<?php
/**
 * Generic static page template
 *
 * @package laccio
 */

get_header();

while ( have_posts() ) :
	the_post();
?>

<div class="page-content">
	<h1 class="page-title"><?php the_title(); ?></h1>
	<div class="page-body">
		<?php the_content(); ?>
	</div>
</div>

<?php endwhile; ?>

<?php get_footer(); ?>
