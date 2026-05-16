<?php
/**
 * Front page template — editorial homepage grid
 *
 * @package laccio
 */

get_header();

$hero      = laccio_get_hero_post();
$secondary = $hero ? laccio_get_secondary_posts( $hero->ID, 4 ) : array();
$opinio    = laccio_get_category_posts( 'opinio', 3 );
$dones     = laccio_get_category_posts( 'dones', 3 );
?>

<!-- ====================================================
     HERO SECTION
     ==================================================== -->
<section class="homepage-section section-hero">

	<div class="hero-grid">

		<!-- Main hero story -->
		<div class="hero-main">
			<?php if ( $hero ) :
				$hero_id  = $hero->ID;
				$hero_url = get_permalink( $hero_id );
				$cats     = get_the_category( $hero_id );
			?>
				<?php if ( has_post_thumbnail( $hero_id ) ) : ?>
					<a href="<?php echo esc_url( $hero_url ); ?>" tabindex="-1" aria-hidden="true">
						<?php echo get_the_post_thumbnail( $hero_id, 'laccio-hero', array(
							'class'          => 'hero-image',
							'loading'        => 'eager',
							'fetchpriority'  => 'high',
							'alt'            => '',
						) ); ?>
					</a>
				<?php else : ?>
					<div class="hero-image-placeholder" aria-hidden="true"></div>
				<?php endif; ?>

				<?php if ( ! empty( $cats ) ) :
					$cat = $cats[0];
				?>
					<a href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>" class="cat-label">
						<?php echo esc_html( $cat->name ); ?>
					</a>
				<?php endif; ?>

				<h2 class="post-title">
					<a href="<?php echo esc_url( $hero_url ); ?>">
						<?php echo esc_html( get_the_title( $hero_id ) ); ?>
					</a>
				</h2>

				<?php
				$excerpt = get_the_excerpt( $hero_id );
				if ( $excerpt ) :
				?>
					<p class="post-excerpt"><?php echo esc_html( $excerpt ); ?></p>
				<?php endif; ?>

				<?php laccio_the_post_meta( $hero_id ); ?>

			<?php else : ?>
				<p><?php esc_html_e( 'No hi ha articles publicats encara.', 'laccio' ); ?></p>
			<?php endif; ?>
		</div><!-- .hero-main -->

		<!-- Secondary stories -->
		<div class="hero-secondary">
			<?php foreach ( $secondary as $post ) :
				$post_id  = $post->ID;
				$post_url = get_permalink( $post_id );
			?>
				<article class="hero-item">
					<div>
						<?php if ( has_post_thumbnail( $post_id ) ) : ?>
							<a href="<?php echo esc_url( $post_url ); ?>" tabindex="-1" aria-hidden="true">
								<?php echo get_the_post_thumbnail( $post_id, 'laccio-thumb', array(
									'class'   => 'thumb',
									'loading' => 'lazy',
									'alt'     => '',
								) ); ?>
							</a>
						<?php else : ?>
							<div class="thumb-placeholder" aria-hidden="true"></div>
						<?php endif; ?>
					</div>
					<div class="item-body">
						<h3 class="item-title">
							<a href="<?php echo esc_url( $post_url ); ?>">
								<?php echo esc_html( get_the_title( $post_id ) ); ?>
							</a>
						</h3>
						<?php laccio_the_post_meta( $post_id ); ?>
					</div>
				</article>
			<?php endforeach; ?>

			<?php if ( empty( $secondary ) ) : ?>
				<p class="post-meta"><?php esc_html_e( 'No hi ha més articles.', 'laccio' ); ?></p>
			<?php endif; ?>
		</div><!-- .hero-secondary -->

	</div><!-- .hero-grid -->

</section><!-- .section-hero -->

<!-- ====================================================
     OPINION SECTION
     ==================================================== -->
<?php if ( ! empty( $opinio ) ) : ?>
<section class="homepage-section section-opinion">

	<h2 class="section-header"><?php esc_html_e( 'Opinió', 'laccio' ); ?></h2>

	<div class="opinion-grid">
		<?php foreach ( $opinio as $post ) :
			$post_id  = $post->ID;
			$post_url = get_permalink( $post_id );
			$author   = get_the_author_meta( 'display_name', $post->post_author );
			$excerpt  = get_the_excerpt( $post_id );
		?>
			<div class="opinion-col">
				<p class="opinion-author"><?php echo esc_html( $author ); ?></p>

				<h3 class="opinion-title">
					<a href="<?php echo esc_url( $post_url ); ?>">
						<?php echo esc_html( get_the_title( $post_id ) ); ?>
					</a>
				</h3>

				<?php if ( $excerpt ) : ?>
					<blockquote class="opinion-pullquote">
						<p><?php echo esc_html( wp_trim_words( $excerpt, 25, '&hellip;' ) ); ?></p>
					</blockquote>
				<?php endif; ?>

				<?php laccio_the_post_meta( $post_id ); ?>
			</div>
		<?php endforeach; ?>
	</div>

</section>
<?php endif; ?>

<!-- ====================================================
     FEMINISMES SECTION
     ==================================================== -->
<?php if ( ! empty( $dones ) ) : ?>
<section class="homepage-section section-theme">

	<h2 class="section-header"><?php esc_html_e( 'Feminismes', 'laccio' ); ?></h2>

	<div class="grid-3">
		<?php foreach ( $dones as $post ) :
			$post_id  = $post->ID;
			$post_url = get_permalink( $post_id );
			$excerpt  = get_the_excerpt( $post_id );
		?>
			<article class="article-card">
				<div class="card-image-wrapper">
					<?php if ( has_post_thumbnail( $post_id ) ) : ?>
						<a href="<?php echo esc_url( $post_url ); ?>" tabindex="-1" aria-hidden="true">
							<?php echo get_the_post_thumbnail( $post_id, 'laccio-card', array(
								'class'   => 'card-image',
								'loading' => 'lazy',
								'alt'     => '',
							) ); ?>
						</a>
					<?php else : ?>
						<div class="card-image-placeholder" aria-hidden="true"></div>
					<?php endif; ?>
				</div>

				<?php laccio_the_category_label( $post_id ); ?>

				<h3 class="card-title">
					<a href="<?php echo esc_url( $post_url ); ?>">
						<?php echo esc_html( get_the_title( $post_id ) ); ?>
					</a>
				</h3>

				<?php if ( $excerpt ) : ?>
					<p class="card-excerpt"><?php echo esc_html( $excerpt ); ?></p>
				<?php endif; ?>

				<?php laccio_the_post_meta( $post_id ); ?>
			</article>
		<?php endforeach; ?>
	</div>

</section>
<?php endif; ?>

<!-- ====================================================
     CTA BANNER
     ==================================================== -->
<?php
$cta_title  = get_theme_mod( 'laccio_cta_title', '' );
$cta_text   = get_theme_mod( 'laccio_cta_text', '' );

if ( $cta_title || $cta_text ) :
	$cta_label = get_theme_mod( 'laccio_cta_button_label', '' );
	$cta_url   = get_theme_mod( 'laccio_cta_button_url', '' );
?>
<section class="section-cta" aria-label="<?php esc_attr_e( 'Crida a l\'acció', 'laccio' ); ?>">
	<div class="cta-inner">
		<?php if ( $cta_title ) : ?>
			<h2 class="cta-title"><?php echo esc_html( $cta_title ); ?></h2>
		<?php endif; ?>
		<?php if ( $cta_text ) : ?>
			<p class="cta-text"><?php echo esc_html( $cta_text ); ?></p>
		<?php endif; ?>
		<?php if ( $cta_label && $cta_url ) : ?>
			<a href="<?php echo esc_url( $cta_url ); ?>" class="cta-button">
				<?php echo esc_html( $cta_label ); ?>
			</a>
		<?php endif; ?>
	</div>
</section>
<?php endif; ?>

<!-- ====================================================
     PRINT ARCHIVE SECTION
     ==================================================== -->
<section class="homepage-section section-paper" aria-label="<?php esc_attr_e( 'Arxiu de les edicions en paper', 'laccio' ); ?>">

	<h2 class="section-header"><?php esc_html_e( "L'Acció en paper · Arxiu", 'laccio' ); ?></h2>

	<div class="paper-grid">
		<?php
		$paper_posts = laccio_get_category_posts( 'enpaper', 5 );
		$count       = count( $paper_posts );

		foreach ( $paper_posts as $post ) :
			$post_id  = $post->ID;
			$post_url = get_permalink( $post_id );
			$title    = get_the_title( $post_id );
			$date     = get_the_date( 'F Y', $post_id );
		?>
			<div class="paper-item">
				<a href="<?php echo esc_url( $post_url ); ?>">
					<?php if ( has_post_thumbnail( $post_id ) ) : ?>
						<?php echo get_the_post_thumbnail( $post_id, array( 150, 200 ), array(
							'class'   => 'cover-image',
							'loading' => 'lazy',
							'alt'     => sprintf(
								/* translators: %s: edition title */
								esc_attr__( "Portada de l'edició: %s", 'laccio' ),
								esc_attr( $title )
							),
						) ); ?>
					<?php else : ?>
						<div class="cover-placeholder" aria-hidden="true">
							<span class="edition-num"><?php echo esc_html( $title ); ?></span>
						</div>
					<?php endif; ?>
				</a>
				<p class="cover-date"><?php echo esc_html( $date ); ?></p>
				<p class="cover-edition"><?php echo esc_html( $title ); ?></p>
			</div>
		<?php endforeach; ?>

		<?php for ( $i = $count; $i < 5; $i++ ) : ?>
			<div class="paper-item" aria-hidden="true">
				<div class="cover-placeholder">
					<span class="edition-num">#<?php echo esc_html( 5 - $i ); ?></span>
				</div>
				<p class="cover-date">&mdash;</p>
			</div>
		<?php endfor; ?>
	</div>

	<p class="paper-link">
		<a href="<?php echo esc_url( home_url( '/enpaper/' ) ); ?>">
			<?php esc_html_e( 'Veure totes les edicions des del 2010 →', 'laccio' ); ?>
		</a>
	</p>

</section>

<?php get_footer(); ?>
