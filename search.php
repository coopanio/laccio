<?php
/**
 * Search results template
 *
 * @package laccio
 */

get_header();
?>

<div class="archive-page">

	<header class="archive-header search-header">
		<h1 class="archive-title">
			<?php
			printf(
				/* translators: %s: search query */
				esc_html__( 'Resultats per: %s', 'laccio' ),
				'<span>' . esc_html( get_search_query() ) . '</span>'
			);
			?>
		</h1>
	</header>

	<?php if ( have_posts() ) : ?>

		<div class="archive-list">
			<?php while ( have_posts() ) : the_post();
				$post_id  = get_the_ID();
				$post_url = get_permalink();
				$excerpt  = get_the_excerpt();
			?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'archive-item' ); ?>>

					<div class="archive-thumb">
						<?php if ( has_post_thumbnail() ) : ?>
							<a href="<?php echo esc_url( $post_url ); ?>" tabindex="-1" aria-hidden="true">
								<?php the_post_thumbnail( 'laccio-archive', array(
									'class'   => 'thumb',
									'loading' => 'lazy',
									'alt'     => '',
								) ); ?>
							</a>
						<?php else : ?>
							<div class="thumb-placeholder" aria-hidden="true"></div>
						<?php endif; ?>
					</div>

					<div class="archive-body">
						<?php laccio_the_category_label(); ?>

						<h2 class="item-title">
							<a href="<?php echo esc_url( $post_url ); ?>"><?php the_title(); ?></a>
						</h2>

						<?php if ( $excerpt ) : ?>
							<p class="item-excerpt"><?php echo esc_html( $excerpt ); ?></p>
						<?php endif; ?>

						<?php laccio_the_post_meta(); ?>
					</div>

				</article>
			<?php endwhile; ?>
		</div><!-- .archive-list -->

		<nav class="pagination" aria-label="<?php esc_attr_e( 'Navegació per pàgines de resultats', 'laccio' ); ?>">
			<?php
			the_posts_pagination( array(
				'prev_text' => '&larr; ' . esc_html__( 'Anteriors', 'laccio' ),
				'next_text' => esc_html__( 'Següents', 'laccio' ) . ' &rarr;',
			) );
			?>
		</nav>

	<?php else : ?>

		<p>
			<?php
			printf(
				/* translators: %s: search query */
				esc_html__( 'No s\'han trobat resultats per "%s". Proveu amb altres paraules clau.', 'laccio' ),
				esc_html( get_search_query() )
			);
			?>
		</p>

		<div style="margin-top: 1.5rem; max-width: 400px;">
			<?php get_search_form(); ?>
		</div>

	<?php endif; ?>

</div><!-- .archive-page -->

<?php get_footer(); ?>
