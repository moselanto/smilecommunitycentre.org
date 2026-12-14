<?php
/**
 * 301 redirects from old URLs. Runs only when WordPress would otherwise show a 404,
 * so it can never hide a real page. Editable at Smile Centre > Redirects.
 *
 * Every address listed in the old site's sitemaps (smilecommunitycentre.org,
 * audited 19 Oct 2026: 28 posts, 16 pages, 12 categories) is covered here, so
 * nothing Google or other websites link to breaks when the new site replaces it.
 *
 * @package SmileCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Built-in redirect map from the old-site URL audit. Always active, so the old
 * addresses keep working even if the editable list is cleared. Rules saved at
 * Smile Centre > Redirects take precedence over these.
 *
 * Old category archives (/charity/, /children/ ...) are handled separately by
 * smile_core_category_redirect(), and old posts keep their slug, so they only
 * appear here when the post no longer exists on the new site.
 *
 * @return array old path => new path
 */
function smile_core_builtin_redirects() {
	$map = array(
		// Old pages replaced by new ones.
		'/blog/'                  => '/stories/',
		'/photos/'                => '/gallery/',
		'/sitemap/'               => '/',
		'/hiv-and-the-community/' => '/health-and-wellbeing/',
		'/education/'             => '/category/education/',

		// Old posts not carried over: closest matching new page.
		'/a-day-in-the-life-of-our-founder-margrets-work-routine-in-slums/' => '/our-founder/',
		'/did-you-know-children-account-for-half-of-the-worlds-extreme-poor/' => '/our-impact/',
		'/real-life-stories-from-smile-community-centre-childrens-home/' => '/stories/',
		'/what-vulnerability-feels-like/' => '/stories/',
		'/life-as-it-is/'                 => '/stories/',
		'/a-journey-cut-short-reflections-on-the-titanic-submarine-experience/' => '/stories/',
		'/empowering-kenyan-youth-the-significance-of-the-hustler-fund-in-informal-settlements/' => '/stories/',
		'/building-bridges-the-shared-commitment-of-comoros-and-kenya-in-supporting-orphaned-and-vulnerable-children/' => '/stories/',
		'/smile-community-centre-childrens-home-announcement-in-regards-to-the-fifteenth-15th-presidential-address-on-the-coronavirus-pandemic/' => '/category/announcements/',

		// Search Console 404s (Nov 2026): leftover shop links from the old WooCommerce install.
		'/shop/'                  => '/donate/',
		'/cart/'                  => '/donate/',
		'/checkout/'              => '/donate/',
		'/my-account/'            => '/',

		// Very old static-HTML site (www.../*.html), still crawled by Google.
		'/volunteer.html'                    => '/volunteer/',
		'/smile-children-s-home-kenya.html'  => '/',
		'/index.html'                        => '/',
		'/donate.html'                       => '/donate/',
		'/contact.html'                      => '/contact-us/',
		'/about.html'                        => '/about-us/',

		// Bing Site Explorer 404 warnings (14 Dec 2026, Core 1.7.1).
		'/contact-us.html'                                => '/contact-us/',
		'/about/our-story/9-about/2-mission-vision.html' => '/our-goals/',

		// Search Console (13 Dec 2026): mistyped or truncated addresses of live posts (2.55.0 / Core 1.7.0).
		'/5-things-to-do-while-visiting-a-childrnes-home/' => '/5-things-to-do-while-visiting-a-childrens-home/',
		'/how-to-child-sponsor-a-child-in-kenya-a-donors-guide-to-real-lasting-impact/' => '/how-to-sponsor-a-child-in-kenya-a-donors-guide-to-real-lasting-impact/',
		'/how-to-sponsor-a-child-in-kenya-a-doors-guide-to-real-lasting-impact/' => '/how-to-sponsor-a-child-in-kenya-a-donors-guide-to-real-lasting-impact/',
		'/how-to-sponsor-a-child-in-kenya-a-real-lasting-impact/' => '/how-to-sponsor-a-child-in-kenya-a-donors-guide-to-real-lasting-impact/',
		'/how-to-sponsor-a-child-in-kenya-a-last-impact/'        => '/how-to-sponsor-a-child-in-kenya-a-donors-guide-to-real-lasting-impact/',
		'/how-to-sponsor-a-child-in-kenya/'                      => '/how-to-sponsor-a-child-in-kenya-a-donors-guide-to-real-lasting-impact/',
		'/what-to-know-about-childrens-homes-in-nairobi/'        => '/what-you-need-to-know-about-childrens-homes-in-nairobi/',

		// Short addresses people type for the knowledge centre pages.
		'/faq/'                     => '/faq-page/',
		'/faqs/'                    => '/faq-page/',
		'/child-protection/'        => '/child-protection-in-kenya/',
		'/childrens-home-nairobi/'  => '/childrens-home-in-nairobi/',
	);

	// Old sitemap files: point to the sitemap of the active SEO plugin. Only used
	// when the address would otherwise 404, so a plugin's real sitemap always wins.
	if ( class_exists( 'RankMath' ) ) {
		$map += array(
			'/sitemaps.xml'          => '/sitemap_index.xml',
			'/sitemap.xml'           => '/sitemap_index.xml',
			'/wp-sitemap.xml'        => '/sitemap_index.xml',
			'/post-sitemap1.xml'     => '/post-sitemap.xml',
			'/page-sitemap1.xml'     => '/page-sitemap.xml',
			'/category-sitemap1.xml' => '/category-sitemap.xml',
		);
	} else {
		$map += array(
			'/sitemaps.xml'          => '/wp-sitemap.xml',
			'/sitemap.xml'           => '/wp-sitemap.xml',
			'/sitemap_index.xml'     => '/wp-sitemap.xml',
			'/post-sitemap1.xml'     => '/wp-sitemap-posts-post-1.xml',
			'/page-sitemap1.xml'     => '/wp-sitemap-posts-page-1.xml',
			'/category-sitemap1.xml' => '/wp-sitemap-taxonomies-category-1.xml',
		);
	}

	/**
	 * Filter the built-in redirect map.
	 *
	 * @param array $map old path => new path.
	 */
	return (array) apply_filters( 'smile_core_builtin_redirects', $map );
}

/**
 * Default text for the editable list (kept for the Redirects screen and activation).
 *
 * @return string One rule per line: /old-path/ /new-path/
 */
function smile_core_default_redirects() {
	$lines = array();
	foreach ( smile_core_builtin_redirects() as $old => $new ) {
		$lines[] = $old . ' ' . $new;
	}
	return implode( "\n", $lines );
}

/**
 * Normalise a path into a lookup key.
 *
 * @param string $path Path.
 * @return string
 */
function smile_core_redirect_key( $path ) {
	return untrailingslashit( strtolower( (string) $path ) );
}

/**
 * Parse rules: built-in map first, then the editable list (which wins).
 *
 * @return array
 */
function smile_core_redirect_rules() {
	$rules = array();
	foreach ( smile_core_builtin_redirects() as $old => $new ) {
		$rules[ smile_core_redirect_key( $old ) ] = $new;
	}
	foreach ( explode( "\n", (string) get_option( 'smile_core_redirects', '' ) ) as $line ) {
		$parts = preg_split( '/\s+/', trim( $line ) );
		if ( count( $parts ) < 2 || 0 !== strpos( $parts[0], '/' ) ) {
			continue;
		}
		$target = smile_core_valid_redirect_target( $parts[1] );
		if ( '' === $target ) {
			continue; // Skip unsafe or malformed targets (javascript:, data:, //host, etc.).
		}
		$rules[ smile_core_redirect_key( $parts[0] ) ] = $target;
	}
	// Sitemap addresses always follow the active SEO plugin. Older saved lists
	// (copied from the defaults on activation) still point to /wp-sitemap.xml,
	// which made /sitemaps.xml take two hops once Rank Math was active.
	foreach ( smile_core_builtin_redirects() as $old => $new ) {
		if ( '.xml' === substr( $old, -4 ) ) {
			$rules[ smile_core_redirect_key( $old ) ] = $new;
		}
	}
	return $rules;
}

/**
 * Accept only a site-relative path ("/new-page/") or an absolute http(s) URL.
 * Rejects protocol-relative "//evil.example", "javascript:", "data:" and other schemes.
 *
 * @param string $target Raw target from the redirect list.
 * @return string Clean target, or '' when it is not allowed.
 */
function smile_core_valid_redirect_target( $target ) {
	$target = trim( (string) $target );
	if ( '' === $target ) {
		return '';
	}
	if ( '/' === $target[0] ) {
		return ( 0 === strpos( $target, '//' ) || false !== strpos( $target, '\\' ) ) ? '' : $target;
	}
	$scheme = strtolower( (string) wp_parse_url( $target, PHP_URL_SCHEME ) );
	if ( ! in_array( $scheme, array( 'http', 'https' ), true ) || ! wp_parse_url( $target, PHP_URL_HOST ) ) {
		return '';
	}
	return esc_url_raw( $target, array( 'http', 'https' ) );
}

/**
 * Let wp_safe_redirect() follow absolute targets that an administrator added to the
 * redirect list (previously they were silently sent to wp-admin). Only hosts typed
 * into Smile Centre > Redirects are allowed; visitors cannot add hosts.
 *
 * @param string[] $hosts Allowed hosts.
 * @return string[]
 */
function smile_core_redirect_hosts( $hosts ) {
	foreach ( smile_core_redirect_rules() as $target ) {
		$host = wp_parse_url( $target, PHP_URL_HOST );
		if ( $host ) {
			$hosts[] = strtolower( $host );
		}
	}
	return array_values( array_unique( $hosts ) );
}
add_filter( 'allowed_redirect_hosts', 'smile_core_redirect_hosts' );

/**
 * Old site had no "category" base: /charity/, /charity/page/2/, /charity/feed/.
 * Send those to the matching category archive on this site.
 *
 * @param string $path Request path relative to the site root.
 * @return string Target URL or ''.
 */
function smile_core_category_redirect( $path ) {
	$segments = array_values( array_filter( explode( '/', strtolower( $path ) ), 'strlen' ) );
	if ( empty( $segments ) ) {
		return '';
	}
	$cat = get_category_by_slug( sanitize_title( $segments[0] ) );
	if ( ! $cat ) {
		return '';
	}
	$rest = array_slice( $segments, 1 );
	$tail = '';
	if ( 2 === count( $rest ) && 'page' === $rest[0] && ctype_digit( $rest[1] ) ) {
		// Old page numbers do not match the new archive (different posts per page),
		// so old /charity/page/N/ always goes to page 1 of the category: one hop, never a 404.
		$tail = '';
	} elseif ( 1 === count( $rest ) && 'feed' === $rest[0] ) {
		$tail = 'feed/';
	} elseif ( ! empty( $rest ) ) {
		return '';
	}
	$link = get_category_link( $cat->term_id );
	if ( ! $link || is_wp_error( $link ) ) {
		return '';
	}
	$target = trailingslashit( $link ) . $tail;
	// Never redirect a URL to itself (e.g. if the category base is removed).
	$target_path = (string) wp_parse_url( $target, PHP_URL_PATH );
	$home_path   = untrailingslashit( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ) );
	if ( smile_core_redirect_key( $home_path . $path ) === smile_core_redirect_key( $target_path ) ) {
		return '';
	}
	return $target;
}

/**
 * Old archive addresses that have no direct equivalent: old tag pages
 * (/tag/impact/, with /page/N/ or /feed/) and the old blog's later pages
 * (/blog/page/2/). Both go to Stories. Only runs on a 404, so a tag that
 * exists on the new site still opens normally.
 *
 * @param string $path Request path relative to the site root.
 * @return string Target URL or ''.
 */
function smile_core_archive_redirect( $path ) {
	// Old pages still link to the old development copy (/dev/...), e.g. photos at
	// /dev/wp-content/uploads/2021/01/kusoma2.jpg. Drop the /dev prefix.
	if ( preg_match( '#^/dev(/.*)$#i', $path, $m ) && '/' !== $m[1] ) {
		return home_url( $m[1] );
	}
	$path = strtolower( $path );
	if ( preg_match( '#^/tag/[a-z0-9\-_%]+(/(page/\d+|feed))?/?$#', $path ) || preg_match( '#^/blog/page/\d+/?$#', $path ) ) {
		$stories = get_page_by_path( 'stories' );
		return $stories ? get_permalink( $stories ) : home_url( '/stories/' );
	}
	return '';
}

/**
 * Old numeric links (?p=2299, ?page_id=263) from smilecommunitycentre.org.
 * Post IDs differ on the new site, so map each old ID to its old address
 * (audited 20 Oct 2026 from the live site's REST API: 27 posts, 15 pages).
 *
 * @return array old ID => old path
 */
function smile_core_old_id_map() {
	$map = array(
		2755 => 'how-to-sponsor-a-child-in-kenya-a-donors-guide-to-real-lasting-impact',
		2745 => 'best-charities-to-donate-to-in-kenya-and-how-to-vet-them-yourself',
		2718 => 'how-to-volunteer-your-time-at-a-childrens-home',
		2715 => 'how-can-children-homes-foster-education-and-personal-growth',
		2712 => 'how-community-involvement-strengthens-childrens-homes',
		2708 => 'what-to-consider-when-choosing-to-support-a-childrens-home',
		2688 => 'meeting-the-needs-of-orphans-and-vulnerable-children-in-nairobi-childrens-homes',
		2684 => 'what-you-need-to-know-about-childrens-homes-in-nairobi',
		2679 => 'the-importance-of-providing-a-safe-and-loving-environment-for-children',
		2675 => 'debunking-myths-about-childrens-homes',
		2656 => 'how-can-donors-make-a-lasting-difference-in-nairobis-childrens-homes',
		2649 => 'the-mental-health-of-orphans-and-vulnerable-children-ovcs-in-nairobi-childrens-homes',
		2607 => 'what-vulnerability-feels-like',
		2596 => 'a-journey-cut-short-reflections-on-the-titanic-submarine-experience',
		2590 => 'empowering-kenyan-youth-the-significance-of-the-hustler-fund-in-informal-settlements',
		2585 => 'building-bridges-the-shared-commitment-of-comoros-and-kenya-in-supporting-orphaned-and-vulnerable-children',
		2526 => 'orphaned-and-vulnerable-children-need-support-for-a-promising-future',
		2454 => 'life-as-it-is',
		2374 => 'a-day-in-the-life-of-our-founder-margrets-work-routine-in-slums',
		2299 => 'a-place-to-call-home',
		2206 => 'is-there-one-way-in-which-you-can-change-someones-life',
		2199 => '5-things-to-do-while-visiting-a-childrens-home',
		2178 => 'real-life-stories-from-smile-community-centre-childrens-home',
		2167 => 'smile-community-centre-childrens-home-announcement-in-regards-to-the-fifteenth-15th-presidential-address-on-the-coronavirus-pandemic',
		2020 => 'did-you-know-children-account-for-half-of-the-worlds-extreme-poor',
		2017 => 'our-impact-in-infographic',
		1730 => 'from-a-children-home-in-slums-to-university',
		2349 => 'faq-page',
		2279 => 'sitemap',
		2266 => 'photos',
		2203 => 'privacy-policy',
		2055 => 'volunteer',
		2040 => 'our-founder',
		1993 => 'donate',
		1953 => 'feeding-program',
		1944 => 'sports',
		1931 => 'hiv-and-the-community',
		1911 => 'education-program',
		1895 => 'our-goals',
		355  => 'contact-us',
		263  => 'about-us',
		246  => 'blog',
	);
	return (array) apply_filters( 'smile_core_old_id_map', $map );
}

/**
 * Redirect old ?p= / ?page_id= links to the right page in one hop.
 * Skipped for previews. Runs before WordPress resolves the ID, because the
 * same number may belong to different content on the new site.
 */
function smile_core_old_id_redirect() {
	// phpcs:disable WordPress.Security.NonceVerification.Recommended
	if ( isset( $_GET['preview'] ) || is_admin() ) {
		return;
	}
	$id = 0;
	if ( isset( $_GET['p'] ) ) {
		$id = absint( wp_unslash( $_GET['p'] ) );
	} elseif ( isset( $_GET['page_id'] ) ) {
		$id = absint( wp_unslash( $_GET['page_id'] ) );
	}
	// phpcs:enable
	$map = smile_core_old_id_map();
	if ( ! $id || ! isset( $map[ $id ] ) ) {
		return;
	}
	$path  = '/' . $map[ $id ] . '/';
	$rules = smile_core_redirect_rules();
	$key   = smile_core_redirect_key( $path );
	if ( isset( $rules[ $key ] ) ) {
		$target = 0 === strpos( $rules[ $key ], 'http' ) ? $rules[ $key ] : home_url( $rules[ $key ] );
	} else {
		$target = home_url( $path );
	}
	wp_safe_redirect( $target, 301, 'Smile Community Core' );
	exit;
}
add_action( 'template_redirect', 'smile_core_old_id_redirect', 0 );

/**
 * Perform redirect on 404.
 */
function smile_core_maybe_redirect() {
	if ( ! is_404() ) {
		return;
	}
	$path = isset( $_SERVER['REQUEST_URI'] ) ? wp_parse_url( esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ), PHP_URL_PATH ) : '';
	$path = (string) $path;
	$home = wp_parse_url( home_url( '/' ), PHP_URL_PATH );
	if ( $home && '/' !== $home && 0 === strpos( $path, untrailingslashit( $home ) ) ) {
		$path = substr( $path, strlen( untrailingslashit( $home ) ) ); // Support sub-folder installs (staging).
	}
	$key = smile_core_redirect_key( $path );
	if ( '' === $key ) {
		return;
	}
	$rules  = smile_core_redirect_rules();
	$target = '';
	if ( isset( $rules[ $key ] ) ) {
		$target = $rules[ $key ];
		$target = 0 === strpos( $target, 'http' ) ? $target : home_url( $target );
	} else {
		$target = smile_core_category_redirect( $path );
		if ( '' === $target ) {
			$target = smile_core_archive_redirect( $path );
		}
	}
	if ( '' === $target ) {
		return;
	}
	wp_safe_redirect( $target, 301, 'Smile Community Core' );
	exit;
}
add_action( 'template_redirect', 'smile_core_maybe_redirect', 1 );

/**
 * Keep post addresses identical to the old site (/post-name/, not /2021/04/24/post-name/).
 * Runs once per core version for an administrator. Switch off with the
 * smile_core_postname_permalinks filter.
 */
function smile_core_postname_permalinks() {
	if ( ! current_user_can( 'manage_options' ) || ! apply_filters( 'smile_core_postname_permalinks', true ) ) {
		return;
	}
	if ( get_option( 'smile_core_permalinks_checked' ) === SMILE_CORE_VERSION ) {
		return;
	}
	update_option( 'smile_core_permalinks_checked', SMILE_CORE_VERSION );
	if ( '/%postname%/' !== (string) get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
		flush_rewrite_rules();
	}
}
add_action( 'admin_init', 'smile_core_postname_permalinks' );

/**
 * Save redirects.
 */
function smile_core_save_redirects() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Not allowed.', 'smile-core' ), 403 );
	}
	check_admin_referer( 'smile_core_redirects' );
	$raw = isset( $_POST['smile_redirects'] ) ? sanitize_textarea_field( wp_unslash( $_POST['smile_redirects'] ) ) : '';
	update_option( 'smile_core_redirects', $raw );
	wp_safe_redirect( add_query_arg( array( 'page' => 'smile-redirects', 'updated' => '1' ), admin_url( 'admin.php' ) ) );
	exit;
}
add_action( 'admin_post_smile_core_save_redirects', 'smile_core_save_redirects' );

/**
 * Render redirects screen.
 */
function smile_core_render_redirects() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Redirects from old addresses', 'smile-core' ); ?></h1>
		<p><?php esc_html_e( 'One rule per line: the old path, a space, then the new path or full URL. Rules only apply when the old address no longer exists, so they never hide a live page.', 'smile-core' ); ?></p>
		<p><?php esc_html_e( 'All addresses from the old website are already redirected automatically, including old category pages such as /charity/. Rules you add here take priority.', 'smile-core' ); ?></p>
		<?php if ( isset( $_GET['updated'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
			<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Saved.', 'smile-core' ); ?></p></div>
		<?php endif; ?>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="smile_core_save_redirects" />
			<?php wp_nonce_field( 'smile_core_redirects' ); ?>
			<label class="screen-reader-text" for="smile-redirects"><?php esc_html_e( 'Redirect rules', 'smile-core' ); ?></label>
			<textarea id="smile-redirects" name="smile_redirects" class="large-text code" rows="18"><?php echo esc_textarea( (string) get_option( 'smile_core_redirects', '' ) ); ?></textarea>
			<?php submit_button( __( 'Save redirects', 'smile-core' ) ); ?>
		</form>
		<h2><?php esc_html_e( 'Built-in redirects', 'smile-core' ); ?></h2>
		<pre style="background:#fff;border:1px solid #ccd0d4;padding:12px;max-height:320px;overflow:auto;white-space:pre-wrap"><?php echo esc_html( smile_core_default_redirects() ); ?></pre>
	</div>
	<?php
}
