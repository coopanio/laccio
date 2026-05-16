<?php
/**
 * 404 Not Found template
 *
 * @package laccio
 */

get_header();
?>

<div class="error-404">
	<p class="error-code" aria-hidden="true">404</p>
	<h1><?php esc_html_e( 'Pàgina no trobada', 'laccio' ); ?></h1>
	<p><?php esc_html_e( 'El contingut que busques no existeix o ha estat mogut. Podeu tornar a la portada o fer una cerca.', 'laccio' ); ?></p>
	<p>
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( '← Tornar a la portada', 'laccio' ); ?></a>
	</p>
	<div style="margin-top: 1.5rem; max-width: 360px; margin-inline: auto;">
		<?php get_search_form(); ?>
	</div>
</div>

<?php get_footer(); ?>
