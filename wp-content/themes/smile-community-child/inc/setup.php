<?php
/**
 * Theme setup: supports, menus, assets.
 *
 * @package SmileCommunity
 */

defined( 'ABSPATH' ) || exit;

/**
 * Theme supports and menu locations.
 */
function smile_theme_setup() {
	load_child_theme_textdomain( 'smile-community', SMILE_THEME_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 120,
			'width'       => 320,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	// Hello Elementor registers menu-1 (header) and menu-2 (footer). Add two footer columns.
	register_nav_menus(
		array(
			'smile-footer-programmes' => __( 'Footer: Programmes', 'smile-community' ),
			'smile-footer-legal'      => __( 'Footer: Legal & Safeguarding', 'smile-community' ),
		)
	);

	add_image_size( 'smile-card', 720, 480, true );
	add_image_size( 'smile-hero', 1920, 1080, true );
	add_image_size( 'smile-hero-md', 1280, 720, true );
	add_image_size( 'smile-hero-sm', 768, 432, true );
}
add_action( 'after_setup_theme', 'smile_theme_setup', 20 );

/**
 * Hello Elementor must keep displaying a header and footer (our template-parts
 * override its markup). Its own header/footer stylesheet is not needed.
 */
add_filter( 'hello_elementor_header_footer', '__return_true' );
add_filter( 'hello_elementor_enqueue_theme_style', '__return_true' );
// 2.58.1: the parent theme prints its own <meta name="description"> from the excerpt on posts,
// a second copy next to Rank Math's (Bing SEO report: "multiple descriptions"). Rank Math or the
// theme fallback in inc/seo.php is the only source now.
add_filter( 'hello_elementor_description_meta_tag', '__return_false' );
add_action( 'init', function () {
	remove_action( 'wp_head', 'hello_elementor_add_description_meta_tag' );
} );
add_action(
	'wp_enqueue_scripts',
	function () {
		wp_dequeue_style( 'hello-elementor-header-footer' );
	},
	30
);

/**
 * Is this a page that uses the home components (slider, home sections)?
 *
 * @return bool
 */
function smile_is_home_layout() {
	return is_front_page();
}

/**
 * Does this request need the full CSS bundles (with the home-page section styles)?
 * Other pages get the lighter *-inner.min.css files built by scripts/build-css.py.
 * Full bundles are kept for the home page, the Elementor editor and Customizer previews, and any
 * page where an editor has placed one of the home sections or the hero slider.
 *
 * @return bool
 */
function smile_needs_full_css() {
	if ( is_front_page() || is_customize_preview() || ( function_exists( 'smile_is_elementor_preview' ) && smile_is_elementor_preview() ) ) {
		return true;
	}
	if ( ! is_singular() ) {
		return false;
	}
	$id   = get_queried_object_id();
	$data = (string) get_post_meta( $id, '_elementor_data', true ) . (string) get_post_field( 'post_content', $id );
	return (bool) preg_match( '/smile-(?:slide|slider|pillars|intro2|community2|head-row|pcard|appeal|founder2|help-head|voices2|closing)|hero[_-]slider/', $data );
}

/**
 * Asset URL: minified build when available (and SCRIPT_DEBUG is off), else source.
 *
 * @param string $rel  Path relative to the theme, e.g. assets/css/main.css.
 * @param string $min  Minified path.
 * @return array [url, version]
 */
function smile_asset( $rel, $min ) {
	$use_min = ! ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ) && file_exists( SMILE_THEME_DIR . '/' . $min );
	$path    = $use_min ? $min : $rel;
	$file    = SMILE_THEME_DIR . '/' . $path;
	return array( SMILE_THEME_URI . '/' . $path, file_exists( $file ) ? SMILE_THEME_VERSION . '.' . filemtime( $file ) : SMILE_THEME_VERSION );
}

/**
 * Enqueue styles and scripts (lean: home-only assets load on the home page only).
 */
function smile_theme_assets() {
	$inner = ! smile_needs_full_css();
	// 2.53.5: the front page uses purged copies (scripts/purge-front-css.py) holding only the rules its markup uses.
	// 2.53.6: add ?smile_full_css=1 to the Home URL to load the full stylesheets instead (for side-by-side checks).
	$front = is_front_page() && ! is_customize_preview() && ! isset( $_GET['elementor-preview'] ) && ! isset( $_GET['smile_full_css'] ) && file_exists( SMILE_THEME_DIR . '/assets/build/main-front.min.css' ) && file_exists( SMILE_THEME_DIR . '/assets/build/home-front.min.css' ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only check.
	list( $css_url, $css_ver ) = smile_asset( 'assets/css/main.css', $front ? 'assets/build/main-front.min.css' : ( $inner && file_exists( SMILE_THEME_DIR . '/assets/build/main-inner.min.css' ) ? 'assets/build/main-inner.min.css' : 'assets/build/main.min.css' ) );
	wp_enqueue_style( 'smile-community', $css_url, array(), $css_ver );

	list( $js_url, $js_ver ) = smile_asset( 'assets/js/main.js', 'assets/build/main.min.js' );
	wp_enqueue_script( 'smile-community', $js_url, array(), $js_ver, array( 'in_footer' => true, 'strategy' => 'defer' ) );

	// Section components (programme cards, timeline, community, related rows) are used on many pages,
	// so their styles load everywhere; only the slider script is home-only.
	list( $h_url, $h_ver ) = smile_asset( 'assets/css/home.css', $front ? 'assets/build/home-front.min.css' : ( $inner && file_exists( SMILE_THEME_DIR . '/assets/build/home-inner.min.css' ) ? 'assets/build/home-inner.min.css' : 'assets/build/home.min.css' ) );
	wp_enqueue_style( 'smile-home', $h_url, array( 'smile-community' ), $h_ver );
	if ( ! file_exists( SMILE_THEME_DIR . '/assets/build/home.min.css' ) || ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ) ) {
		wp_enqueue_style( 'smile-slider', SMILE_THEME_URI . '/assets/css/slider.css', array( 'smile-community' ), SMILE_THEME_VERSION );
	}
	if ( smile_is_home_layout() ) {
		list( $s_url, $s_ver ) = smile_asset( 'assets/js/slider.js', 'assets/build/slider.min.js' );
		wp_enqueue_script( 'smile-slider', $s_url, array(), $s_ver, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	}

	wp_localize_script(
		'smile-community',
		'smileTheme',
		array(
			'copied'    => __( 'Copied', 'smile-community' ),
			'copyFail'  => __( 'Press and hold to copy', 'smile-community' ),
			'menuOpen'  => __( 'Open menu', 'smile-community' ),
			'menuClose' => __( 'Close menu', 'smile-community' ),
			'overview'  => __( 'Go to', 'smile-community' ),
			'officeOpen'   => __( 'Office open now', 'smile-community' ),
			'officeClosed' => __( 'Office closed now', 'smile-community' ),
			'kes'          => __( 'KES', 'smile-community' ),
			'aboutUsd'     => __( 'about US$', 'smile-community' ),
			'play'         => __( 'Play slideshow', 'smile-community' ),
			'pause'        => __( 'Pause slideshow', 'smile-community' ),
		)
	);

	// Not needed with the Smile header/footer and Elementor pages.
	wp_dequeue_style( 'hello-elementor-theme-style' );
	wp_dequeue_script( 'hello-theme-frontend' );
	if ( is_page() || is_front_page() ) {
		wp_dequeue_style( 'wp-block-library' );
		wp_dequeue_style( 'wp-block-library-theme' );
		wp_dequeue_style( 'global-styles' );
		wp_dequeue_style( 'classic-theme-styles' );
	}
}
add_action( 'wp_enqueue_scripts', 'smile_theme_assets', 20 );

/**
 * Load Google Fonts without blocking rendering (text shows immediately in fallback fonts).
 *
 * @param string $tag    Link tag.
 * @param string $handle Handle.
 * @return string
 */
function smile_async_fonts( $tag, $handle ) {
	if ( in_array( $handle, array( 'smile-fonts', 'smile-fonts-hand' ), true ) ) {
		$noscript = '<noscript>' . $tag . '</noscript>';
		$tag      = str_replace( "media='all'", "media='print' onload=\"this.media='all'\"", $tag );
		return $tag . $noscript;
	}
	return $tag;
}
add_filter( 'style_loader_tag', 'smile_async_fonts', 10, 2 );

/**
 * Drop jQuery Migrate on the front end (Elementor and the theme do not need it).
 *
 * @param WP_Scripts $scripts Scripts.
 */
function smile_drop_jquery_migrate( $scripts ) {
	if ( ! is_admin() && isset( $scripts->registered['jquery'] ) ) {
		$scripts->registered['jquery']->deps = array_diff( $scripts->registered['jquery']->deps, array( 'jquery-migrate' ) );
	}
}
add_action( 'wp_default_scripts', 'smile_drop_jquery_migrate' );

/**
 * Preload the first slider photo (the largest element on the home page) so it starts downloading at once.
 */
function smile_preload_lcp() {
	if ( ! smile_is_home_layout() || ! function_exists( 'smile_slider_slides' ) ) {
		return;
	}
	$slides = smile_slider_slides();
	if ( empty( $slides[0]['image'] ) && ! empty( $slides[0]['file'] ) ) {
		// Bundled slide photo (the default): it had no preload, so phones found it only
		// after about 90 KB of inline CSS. Same srcset/sizes as the <img> (2.50.0).
		$base = SMILE_THEME_URI . '/assets/images/slides/' . $slides[0]['file'];
		echo '<link rel="preload" as="image" href="' . esc_url( $base . '-1600.webp' ) . '" imagesrcset="' . esc_attr( $base . '-1600.webp 1600w, ' . $base . '-1200.webp 1200w, ' . $base . '-960.webp 960w, ' . $base . '-720.webp 720w' ) . '" imagesizes="(min-width: 901px) 62vw, 100vw" fetchpriority="high">' . "\n";
		return;
	}
	if ( empty( $slides[0]['image'] ) ) {
		return;
	}
	$id     = (int) $slides[0]['image'];
	$src    = wp_get_attachment_image_url( $id, 'smile-hero' );
	$srcset = wp_get_attachment_image_srcset( $id, 'smile-hero' );
	if ( ! $src ) {
		return;
	}
	echo '<link rel="preload" as="image" href="' . esc_url( $src ) . '"' . ( $srcset ? ' imagesrcset="' . esc_attr( $srcset ) . '" imagesizes="100vw"' : '' ) . ' fetchpriority="high">' . "\n";
}
add_action( 'wp_head', 'smile_preload_lcp', 2 );

/**
 * Remove head clutter that costs bytes and requests on every page.
 */
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wp_shortlink_wp_head' );
add_filter( 'emoji_svg_url', '__return_false' );

/**
 * Preconnect to Google Fonts.
 *
 * @param array  $urls          URLs.
 * @param string $relation_type Relation.
 * @return array
 */
function smile_theme_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type && apply_filters( 'smile_load_google_fonts', false ) ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'smile_theme_resource_hints', 10, 2 );

/**
 * Editor styles so Gutenberg long-form posts look like the front end.
 */
function smile_theme_editor_styles() {
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor.css' );
}
add_action( 'after_setup_theme', 'smile_theme_editor_styles', 30 );

/**
 * Block editor colour palette matching the design tokens.
 */
function smile_theme_palette() {
	add_theme_support(
		'editor-color-palette',
		array(
			array( 'name' => __( 'Teal', 'smile-community' ), 'slug' => 'smile-teal', 'color' => '#146C3C' ),
			array( 'name' => __( 'Forest', 'smile-community' ), 'slug' => 'smile-forest', 'color' => '#0B4021' ),
			array( 'name' => __( 'Sunshine', 'smile-community' ), 'slug' => 'smile-sun', 'color' => '#FDDC05' ),
			array( 'name' => __( 'Cream', 'smile-community' ), 'slug' => 'smile-cream', 'color' => '#FFF9EF' ),
			array( 'name' => __( 'White', 'smile-community' ), 'slug' => 'smile-white', 'color' => '#FFFFFF' ),
			array( 'name' => __( 'Charcoal', 'smile-community' ), 'slug' => 'smile-ink', 'color' => '#24312D' ),
			array( 'name' => __( 'Grey green', 'smile-community' ), 'slug' => 'smile-muted', 'color' => '#6B7872' ),
		)
	);
}
add_action( 'after_setup_theme', 'smile_theme_palette', 30 );

/**
 * Lazy-load and async-decode content images by default (WordPress core handles most cases).
 */
add_filter( 'wp_img_tag_add_decoding_attr', '__return_true' );

/**
 * Remove emoji scripts (not needed, saves a request on slow connections).
 */
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );


/**
 * Speed: Elementor's own Google Fonts (Roboto etc.) are never shown, because the
 * theme sets Newsreader and Figtree everywhere. Skipping them saves several requests.
 */
add_filter( 'elementor/frontend/print_google_fonts', '__return_false' );


/* -------------------------------------------------------------------------
 * Speed: self-hosted fonts, smarter Elementor loading, instant navigation
 * ---------------------------------------------------------------------- */

/**
 * Fonts are served from the theme (assets/fonts, latin subset, woff2) instead of
 * Google Fonts: no extra DNS lookups or connections, and nothing to wait for.
 * The @font-face rules are printed inline and the two main files are preloaded.
 */
function smile_local_fonts() {
	$base  = SMILE_THEME_URI . '/assets/fonts/';
	$range = 'U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD';
	$faces = array(
		array( 'Nunito', 'normal', '200 1000', 'nunito-latin.woff2', 'optional' ), // Brand heading font (Smile Logo Kit), SIL OFL 1.1. 'optional' (2.53.0): preloaded, so it is used when it arrives in time (and on every later page from cache); otherwise the metric-matched fallback stays and headings never jump (mobile CLS on the slide and article h1).
		array( 'Figtree', 'normal', '300 900', 'figtree-latin.woff2', 'optional' ), // 2.53.2: body font, preloaded; 'optional' so text never re-wraps after first paint (pillars strip CLS).
		array( 'Newsreader', 'normal', '500', 'newsreader-latin.woff2' ),
		array( 'Newsreader', 'italic', '500', 'newsreader-italic-latin.woff2' ),
		array( 'Caveat', 'normal', '600', 'caveat-latin.woff2', 'optional' ), // Decorative only: never swap late (no layout shift).
	);
	echo '<link rel="preload" href="' . esc_url( $base . 'nunito-latin.woff2' ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
	echo '<link rel="preload" href="' . esc_url( $base . 'figtree-latin.woff2' ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
	// 2.53.8: Caveat is preloaded again on the front page only, so the handwritten slider lines
	// ("Because of you," / "Change a life today.") show in handwriting on a first visit. It stays
	// font-display: optional and the lines keep fixed line boxes (2.53.7), so nothing can shift.
	// Low fetch priority so it does not compete with the hero photo (the 2.50.0 concern).
	if ( is_front_page() ) {
		echo '<link rel="preload" href="' . esc_url( $base . 'caveat-latin.woff2' ) . '" as="font" type="font/woff2" crossorigin fetchpriority="low">' . "\n";
	}
	$css = '';
	foreach ( $faces as $f ) {
		$css .= "@font-face{font-family:'" . $f[0] . "';font-style:" . $f[1] . ';font-weight:' . $f[2] . ';font-display:' . ( isset( $f[4] ) ? $f[4] : 'swap' ) . ';src:url(' . esc_url( $base . $f[3] ) . ") format('woff2');unicode-range:" . $range . ';}';
	}
	// Metric-matched fallback for Nunito (headings): Arial resized to Nunito's widths and line
	// metrics (measured from the font files), so text does not re-wrap or move when Nunito
	// loads. Regular weights match Arial; 600+ match Arial Bold. Fixes the mobile CLS on the hero h1.
	$css .= "@font-face{font-family:'Nunito Fallback';font-style:normal;font-weight:200 500;src:local('Arial'),local('ArialMT'),local('Liberation Sans'),local('Arimo');size-adjust:100.19%;ascent-override:100.91%;descent-override:35.23%;line-gap-override:0%;}@font-face{font-family:'Nunito Fallback';font-style:normal;font-weight:600 1000;src:local('Arial Bold'),local('Arial-BoldMT'),local('Liberation Sans Bold'),local('Arimo Bold');size-adjust:95.35%;ascent-override:106.03%;descent-override:37.02%;line-gap-override:0%;}";
	// 2.54.0: metric-matched fallback for Figtree (body text and the slide headings), measured from
	// figtree-latin.woff2 (upm 1000, ascent 950, descent 250, weighted average width 0.446 at 400 and
	// 0.466 at 800) against Arial (0.441) / Arial Bold (0.480). If Figtree arrives inside its short
	// block period after first layout, text keeps the same size, so the slide and the care strip below
	// it cannot move (intermittent desktop CLS on 7a9bc3d).
	$css .= "@font-face{font-family:'Figtree Fallback';font-style:normal;font-weight:100 500;src:local('Arial'),local('ArialMT'),local('Liberation Sans'),local('Arimo');size-adjust:101.09%;ascent-override:93.98%;descent-override:24.73%;line-gap-override:0%;}@font-face{font-family:'Figtree Fallback';font-style:normal;font-weight:600 1000;src:local('Arial Bold'),local('Arial-BoldMT'),local('Liberation Sans Bold'),local('Arimo Bold');size-adjust:97.00%;ascent-override:97.94%;descent-override:25.77%;line-gap-override:0%;}";
	echo '<style id="smile-fonts">' . $css . '</style>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from fixed values and esc_url().
}
add_action( 'wp_head', 'smile_local_fonts', 1 );

/**
 * Elementor's icon font (eicons, about 50 KB) is only needed by a few Elementor
 * widgets. Load it only on pages that use one of them.
 */
function smile_trim_elementor_assets() {
	if ( function_exists( 'smile_builder_active' ) && smile_builder_active() ) {
		return; // Header/footer templates may use Elementor icons.
	}
	if ( is_admin() || ! is_singular() || ( isset( $_GET['elementor-preview'] ) ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only check.
		return;
	}
	if ( is_user_logged_in() && current_user_can( 'edit_posts' ) ) {
		return; // Keep everything for editors (admin bar, Elementor tools).
	}
	$data  = (string) get_post_meta( get_queried_object_id(), '_elementor_data', true );
	$needs = array( '"accordion"', '"toggle"', '"tabs"', '"icon-list"', '"icon-box"', '"icon"', '"social-icons"', '"image-carousel"', '"star-rating"', '"testimonial-carousel"' );
	foreach ( $needs as $widget ) {
		if ( false !== strpos( $data, '"widgetType":' . $widget ) ) {
			return;
		}
	}
	wp_dequeue_style( 'elementor-icons' );
}
add_action( 'wp_enqueue_scripts', 'smile_trim_elementor_assets', 100 );

/**
 * Instant page changes: when a visitor hovers or presses on a link, the next page
 * is prepared in the background (WordPress 6.8+ speculative loading), so it opens
 * almost immediately. Forms, the dashboard and log-in links are excluded by WordPress.
 *
 * @param array|null $config Configuration.
 * @return array|null
 */
function smile_speculation_rules( $config ) {
	if ( is_array( $config ) ) {
		$config['mode']      = 'prerender';
		$config['eagerness'] = 'moderate';
	}
	return $config;
}
add_filter( 'wp_speculation_rules_configuration', 'smile_speculation_rules' );

/**
 * Main landmark for pages built with Elementor's "Full width" (header-footer) template.
 * Gives screen readers a <main> region and makes the "Skip to content" links (#content) land
 * on the page content. Elementor prints no <main> in that template.
 */
function smile_main_landmark_open() {
	echo '<main id="content" class="site-main smile-main" tabindex="-1">';
}
function smile_main_landmark_close() {
	echo '</main>';
}
add_action( 'elementor/page_templates/header-footer/before_content', 'smile_main_landmark_open' );
add_action( 'elementor/page_templates/header-footer/after_content', 'smile_main_landmark_close' );

