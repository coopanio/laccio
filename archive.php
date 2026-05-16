<?php
/**
 * Archive / category / tag template
 *
 * @package laccio
 */

get_header();
?>

<div class="archive-page">

	<header class="archive-header">
		<h1 class="archive-title"><?php the_archive_title(); ?></h1>
		<?php
		$archive_desc = get_the_archive_description();
		if ( $archive_desc ) :
		?>
			<div class="archive-desc"><?php echo wp_kses_post( $archive_desc ); ?></div>
		<?php endif; ?>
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

		<nav class="pagination" aria-label="<?php esc_attr_e( 'Navegació per pàgines', 'laccio' ); ?>">
			<?php
			the_posts_pagination( array(
				'prev_text' => '&larr; ' . esc_html__( 'Més recents', 'laccio' ),
				'next_text' => esc_html__( 'Més antigues', 'laccio' ) . ' &rarr;',
			) );
			?>
		</nav>

	<?php else : ?>

		<p><?php esc_html_e( 'No s\'han trobat articles en aquesta secció.', 'laccio' ); ?></p>

	<?php endif; ?>

</div><!-- .archive-page -->

<?php get_footer(); ?>
