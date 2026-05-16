<?php
/**
 * L'Acció theme functions
 *
 * @package laccio
 */

defined( 'ABSPATH' ) || exit;

// ============================================================
// Theme setup
// ============================================================

function laccio_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	set_post_thumbnail_size( 400, 250, true );

	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);

	add_theme_support( 'automatic-feed-links' );

	add_theme_support( 'editor-color-palette', array(
		array( 'name' => __( 'Text principal', 'laccio' ),    'slug' => 'primary',         'color' => '#1a1a1a' ),
		array( 'name' => __( 'Text secundari', 'laccio' ),    'slug' => 'secondary',        'color' => '#555555' ),
		array( 'name' => __( 'Accent taronja', 'laccio' ),    'slug' => 'accent',           'color' => '#FA6343' ),
		array( 'name' => __( 'Accent fosc', 'laccio' ),       'slug' => 'accent-dark',      'color' => '#C44A2D' ),
		array( 'name' => __( 'Beix', 'laccio' ),              'slug' => 'beige',            'color' => '#E7C6AB' ),
		array( 'name' => __( 'Fons càlid', 'laccio' ),        'slug' => 'background',       'color' => '#FDFCFA' ),
		array( 'name' => __( 'Fons alternatiu', 'laccio' ),   'slug' => 'background-alt',   'color' => '#F6F3EF' ),
	) );

	register_nav_menus( array(
		'editorial' => __( 'Menú editorial', 'laccio' ),
	) );

	add_image_size( 'laccio-hero',    960, 600, true );
	add_image_size( 'laccio-card',    400, 250, true );
	add_image_size( 'laccio-archive', 200, 125, true );
	add_image_size( 'laccio-thumb',   180, 112, true );

	load_theme_textdomain( 'laccio', get_template_directory() . '/languages' );
}
add_action( 'after_setup_theme', 'laccio_setup' );

// ============================================================
// Enqueue styles & scripts
// ============================================================

function laccio_enqueue_assets() {
	// Google Fonts: Fraunces (variable) + Source Sans 3 (variable)
	wp_enqueue_style(
		'laccio-fonts',
		'https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300..900;1,9..144,300..900&family=Source+Sans+3:wght@300..700&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'laccio-style',
		get_stylesheet_uri(),
		array( 'laccio-fonts' ),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'laccio_enqueue_assets' );

// ============================================================
// Font preconnect in <head>
// ============================================================

function laccio_preconnect_fonts() {
	echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
	echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
}
add_action( 'wp_head', 'laccio_preconnect_fonts', 1 );

// ============================================================
// Block styles
// ============================================================

function laccio_block_styles() {
	register_block_style( 'core/group', array(
		'name'  => 'context-box',
		'label' => __( 'Caixa de context', 'laccio' ),
	) );
}
add_action( 'init', 'laccio_block_styles' );

// ============================================================
// Customizer: homepage CTA banner + footer content
// ============================================================

function laccio_customizer( WP_Customize_Manager $wp_customize ) {
	$wp_customize->add_section( 'laccio_cta', array(
		'title'    => __( 'Banner CTA (portada)', 'laccio' ),
		'priority' => 120,
	) );

	$cta_fields = array(
		'laccio_cta_title' => array(
			'label'   => __( 'Títol', 'laccio' ),
			'type'    => 'text',
			'default' => '',
		),
		'laccio_cta_text' => array(
			'label'   => __( 'Text', 'laccio' ),
			'type'    => 'textarea',
			'default' => '',
		),
		'laccio_cta_button_label' => array(
			'label'   => __( 'Text del botó', 'laccio' ),
			'type'    => 'text',
			'default' => '',
		),
		'laccio_cta_button_url' => array(
			'label'     => __( 'URL del botó', 'laccio' ),
			'type'      => 'url',
			'default'   => '',
			'sanitizer' => 'esc_url_raw',
		),
	);

	foreach ( $cta_fields as $id => $args ) {
		$sanitizer = isset( $args['sanitizer'] )
			? $args['sanitizer']
			: ( 'textarea' === $args['type'] ? 'sanitize_textarea_field' : 'sanitize_text_field' );
		$wp_customize->add_setting( $id, array(
			'default'           => $args['default'],
			'sanitize_callback' => $sanitizer,
			'transport'         => 'refresh',
		) );
		$wp_customize->add_control( $id, array(
			'label'   => $args['label'],
			'section' => 'laccio_cta',
			'type'    => $args['type'],
		) );
	}

	$wp_customize->add_panel( 'laccio_footer_panel', array(
		'title'    => __( "L'Acció — Footer", 'laccio' ),
		'priority' => 130,
	) );

	$wp_customize->add_section( 'laccio_contact', array(
		'title' => __( 'Informació de contacte', 'laccio' ),
		'panel' => 'laccio_footer_panel',
	) );

	$contact_fields = array(
		'laccio_description' => array(
			'label'   => __( 'Descripció de la publicació', 'laccio' ),
			'type'    => 'textarea',
			'default' => "L'Acció és la revista digital d'ERC Terrassa. Hereva del diari L'Acció (1931), ha publicat 60 edicions en paper des del 2010.",
		),
		'laccio_address' => array(
			'label'   => __( 'Adreça', 'laccio' ),
			'type'    => 'textarea',
			'default' => '',
		),
		'laccio_email' => array(
			'label'   => __( 'Correu electrònic', 'laccio' ),
			'type'    => 'text',
			'default' => '',
		),
		'laccio_phone' => array(
			'label'   => __( 'Telèfon', 'laccio' ),
			'type'    => 'text',
			'default' => '',
		),
	);

	foreach ( $contact_fields as $id => $args ) {
		$sanitizer = isset( $args['sanitizer'] )
			? $args['sanitizer']
			: ( 'textarea' === $args['type'] ? 'sanitize_textarea_field' : 'sanitize_text_field' );
		$wp_customize->add_setting( $id, array(
			'default'           => $args['default'],
			'sanitize_callback' => $sanitizer,
			'transport'         => 'refresh',
		) );
		$wp_customize->add_control( $id, array(
			'label'   => $args['label'],
			'section' => 'laccio_contact',
			'type'    => $args['type'],
		) );
	}

	$wp_customize->add_section( 'laccio_social', array(
		'title' => __( 'Xarxes socials', 'laccio' ),
		'panel' => 'laccio_footer_panel',
	) );

	$social_fields = array(
		'laccio_twitter_url'   => __( 'URL de Twitter/X', 'laccio' ),
		'laccio_facebook_url'  => __( 'URL de Facebook', 'laccio' ),
		'laccio_instagram_url' => __( "URL d'Instagram", 'laccio' ),
	);

	foreach ( $social_fields as $id => $label ) {
		$wp_customize->add_setting( $id, array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
			'transport'         => 'refresh',
		) );
		$wp_customize->add_control( $id, array(
			'label'   => $label,
			'section' => 'laccio_social',
			'type'    => 'url',
		) );
	}
}
add_action( 'customize_register', 'laccio_customizer' );

// ============================================================
// Helper: Catalan month + year string
// ============================================================

function laccio_catalan_month_year() {
	$months = array(
		1  => 'Gener',  2  => 'Febrer', 3  => 'Març',
		4  => 'Abril',  5  => 'Maig',   6  => 'Juny',
		7  => 'Juliol', 8  => 'Agost',  9  => 'Setembre',
		10 => 'Octubre',11 => 'Novembre',12 => 'Desembre',
	);
	return esc_html( $months[ (int) current_time( 'n' ) ] . ' ' . current_time( 'Y' ) );
}

// ============================================================
// Helper: get the hero post (sticky → most recent)
// ============================================================

function laccio_get_hero_post() {
	$sticky_ids = get_option( 'sticky_posts' );

	if ( ! empty( $sticky_ids ) ) {
		$q = new WP_Query( array(
			'post__in'            => $sticky_ids,
			'posts_per_page'      => 1,
			'ignore_sticky_posts' => true, // We already resolved sticky IDs manually; prevent WP from re-sorting by stickiness
			'no_found_rows'       => true,
		) );
		if ( ! empty( $q->posts ) ) {
			return $q->posts[0];
		}
	}

	$q = new WP_Query( array(
		'posts_per_page'      => 1,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	) );

	return ! empty( $q->posts ) ? $q->posts[0] : null;
}

// ============================================================
// Helper: get secondary posts (excluding one ID)
// ============================================================

function laccio_get_secondary_posts( $exclude_id, $count = 4 ) {
	$q = new WP_Query( array(
		'posts_per_page'      => $count,
		'post__not_in'        => array( (int) $exclude_id ),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	) );
	return $q->posts;
}

// ============================================================
// Helper: get posts from a category slug
// ============================================================

function laccio_get_category_posts( $slug, $count = 3 ) {
	$q = new WP_Query( array(
		'category_name'       => $slug,
		'posts_per_page'      => $count,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	) );
	return $q->posts;
}

// ============================================================
// Helper: render a category label pill for a post
// ============================================================

function laccio_the_category_label( $post_id = null ) {
	if ( null === $post_id ) {
		$post_id = get_the_ID();
	}
	$categories = get_the_category( $post_id );
	if ( empty( $categories ) ) {
		return;
	}
	$cat = $categories[0];
	printf(
		'<a href="%s" class="cat-label">%s</a>',
		esc_url( get_category_link( $cat->term_id ) ),
		esc_html( $cat->name )
	);
}

// ============================================================
// Helper: render post metadata (author + date)
// ============================================================

function laccio_the_post_meta( $post_id = null ) {
	if ( null === $post_id ) {
		$post_id = get_the_ID();
	}
	$author = get_the_author_meta( 'display_name', get_post_field( 'post_author', $post_id ) );
	$date   = get_the_date( 'j F Y', $post_id );
	printf(
		'<p class="post-meta"><span class="post-author">%s</span><span class="sep">·</span><span class="post-date">%s</span></p>',
		esc_html( $author ),
		esc_html( $date )
	);
}

// ============================================================
// Helper: calculate estimated reading time (200 wpm)
// ============================================================

function laccio_reading_time( $post_id = null ) {
	static $cache = array();
	if ( null === $post_id ) {
		$post_id = get_the_ID();
	}
	if ( isset( $cache[ $post_id ] ) ) {
		return $cache[ $post_id ];
	}
	$content           = get_post_field( 'post_content', $post_id );
	$word_count        = str_word_count( wp_strip_all_tags( $content ) );
	$minutes           = (int) max( 1, round( $word_count / 200 ) );
	$cache[ $post_id ] = $minutes;
	return $minutes;
}

// ============================================================
// Helper: render reading time
// ============================================================

function laccio_the_reading_time( $post_id = null ) {
	$minutes = laccio_reading_time( $post_id );
	/* translators: %d: number of minutes to read the article */
	$text = sprintf(
		_n( "Lectura d'1 minut", 'Lectura de %d minuts', $minutes, 'laccio' ),
		$minutes
	);
	printf(
		'<p class="reading-time"><span class="reading-time-icon" aria-hidden="true"></span>%s</p>',
		esc_html( $text )
	);
}

// ============================================================
// Helper: get related posts (tags first, then category)
// ============================================================

function laccio_get_related_posts( $post_id, $count = 3 ) {
	// get_the_terms() checks the object cache; wp_get_object_terms() always hits the DB
	$tag_terms = get_the_terms( $post_id, 'post_tag' );
	$cat_terms = get_the_terms( $post_id, 'category' );
	$tag_ids   = is_array( $tag_terms ) ? wp_list_pluck( $tag_terms, 'term_id' ) : array();
	$cat_ids   = is_array( $cat_terms ) ? wp_list_pluck( $cat_terms, 'term_id' ) : array();

	$base_args = array(
		'post__not_in'        => array( (int) $post_id ),
		'posts_per_page'      => $count,
		'no_found_rows'       => true,
		'ignore_sticky_posts' => true,
		'orderby'             => 'date',
		'order'               => 'DESC',
	);

	if ( ! empty( $tag_ids ) ) {
		$q = new WP_Query( array_merge( $base_args, array( 'tag__in' => $tag_ids ) ) );
		if ( ! empty( $q->posts ) ) {
			return $q->posts;
		}
	}

	if ( ! empty( $cat_ids ) ) {
		$q = new WP_Query( array_merge( $base_args, array( 'category__in' => $cat_ids ) ) );
		return $q->posts;
	}

	return array();
}

// ============================================================
// Helper: get ticker posts (3 most recent IDs)
// ============================================================

function laccio_get_ticker_posts( $count = 3 ) {
	$q = new WP_Query( array(
		'posts_per_page'      => $count,
		'no_found_rows'       => true,
		'ignore_sticky_posts' => true,
	) );
	return $q->posts;
}

// ============================================================
// Helper: shared wp_nav_menu() arguments for editorial menu
// ============================================================

function laccio_nav_menu_args( $with_fallback = true ) {
	return array(
		'theme_location' => 'editorial',
		'container'      => false,
		'items_wrap'     => '<ul>%3$s</ul>',
		'depth'          => 1,
		'fallback_cb'    => $with_fallback ? 'laccio_fallback_nav' : false,
	);
}

// ============================================================
// Helper: fallback nav when no menu is assigned
// ============================================================

function laccio_fallback_nav() {
	?>
	<ul>
		<li><a href="<?php echo esc_url( home_url( '/category/noticies/' ) ); ?>">Notícies</a></li>
		<li><a href="<?php echo esc_url( home_url( '/category/opinio/' ) ); ?>">Opinió</a></li>
		<li><a href="<?php echo esc_url( home_url( '/category/propostes/' ) ); ?>">Propostes</a></li>
		<li><a href="<?php echo esc_url( home_url( '/category/dones/' ) ); ?>">Feminismes</a></li>
		<li><a href="<?php echo esc_url( home_url( '/category/terrassa/' ) ); ?>">Terrassa</a></li>
		<li><a href="<?php echo esc_url( home_url( '/enpaper/' ) ); ?>">Arxiu</a></li>
	</ul>
	<?php
}

// ============================================================
// Expose custom image sizes to the block editor
// ============================================================

function laccio_add_image_sizes_to_editor( $sizes ) {
	return array_merge( $sizes, array(
		'laccio-hero'    => __( "L'Acció: Hero (960×600)", 'laccio' ),
		'laccio-card'    => __( "L'Acció: Targeta (400×250)", 'laccio' ),
		'laccio-archive' => __( "L'Acció: Arxiu (200×125)", 'laccio' ),
		'laccio-thumb'   => __( "L'Acció: Miniatura (180×112)", 'laccio' ),
	) );
}
add_filter( 'image_size_names_choose', 'laccio_add_image_sizes_to_editor' );
