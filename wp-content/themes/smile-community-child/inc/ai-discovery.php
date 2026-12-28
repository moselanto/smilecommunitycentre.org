<?php
/**
 * Search and AI crawler readiness.
 *
 * - robots.txt: explicit rules for search, user-requested and training crawlers
 *   (owner decision 11 Nov 2026: allow all, including GPTBot and Google-Extended),
 *   admin kept out, and the current sitemap address.
 * - /llms.txt: a plain-text guide to the site for AI tools (helpful, not a
 *   replacement for robots.txt, sitemaps or canonical tags).
 * - Feeds: X-Robots-Tag noindex, follow (Search Console listed 15 feed URLs as
 *   "Crawled - currently not indexed"; feeds are not pages to rank).
 *
 * Only verified facts are used (docs/SEO.md, management verification Nov 2026).
 *
 * @package SmileCommunity
 */

defined( 'ABSPATH' ) || exit;

/**
 * Address of the XML sitemap index for the active SEO plugin.
 *
 * @return string
 */
function smile_sitemap_url() {
	if ( class_exists( 'RankMath' ) ) {
		return home_url( '/sitemap_index.xml' );
	}
	if ( defined( 'SEOPRESS_VERSION' ) ) {
		return home_url( '/sitemaps.xml' );
	}
	return home_url( '/wp-sitemap.xml' );
}

/**
 * Crawlers named explicitly in robots.txt, grouped by purpose (documentation in
 * docs/crawler-access-matrix.md).
 *
 * @return array
 */
function smile_crawler_agents() {
	return apply_filters(
		'smile_crawler_agents',
		array(
			'Googlebot', 'Googlebot-Image', 'Bingbot', 'Applebot', 'DuckDuckBot',
			'OAI-SearchBot', 'ChatGPT-User', 'PerplexityBot', 'Perplexity-User', 'Claude-SearchBot', 'Claude-User',
			'GPTBot', 'Google-Extended', 'ClaudeBot', 'Applebot-Extended', 'CCBot',
		)
	);
}

/**
 * Build the robots.txt body.
 *
 * @param string $output Existing output.
 * @param bool   $public Blog public setting.
 * @return string
 */
function smile_robots_txt( $output, $public ) {
	if ( ! $public ) {
		return $output; // Staging / discouraged: leave WordPress's block in place.
	}
	$rules  = "Disallow: /wp-admin/\nAllow: /wp-admin/admin-ajax.php\nDisallow: /?s=\nDisallow: /search/\n";
	$lines  = "# Smile Community Centre - search engines and AI assistants are welcome.\n";
	$lines .= "# Policy: docs/crawler-access-matrix.md in the website repository.\n\n";
	$lines .= "User-agent: *\n" . $rules . "\n";
	foreach ( smile_crawler_agents() as $agent ) {
		$lines .= 'User-agent: ' . $agent . "\n";
	}
	$lines .= $rules . "\n";
	$lines .= 'Sitemap: ' . smile_sitemap_url() . "\n";
	return $lines;
}
add_filter( 'robots_txt', 'smile_robots_txt', 999, 2 );

/**
 * Rank Math rewrites robots.txt from its own editor; keep the theme's version
 * authoritative so the policy lives in the repo.
 *
 * @param string $content Rank Math content.
 * @return string
 */
function smile_rank_math_robots( $content ) {
	return smile_robots_txt( $content, (bool) get_option( 'blog_public' ) );
}
add_filter( 'rank_math/robots_txt/content', 'smile_rank_math_robots', 999 );

/**
 * Feeds stay reachable for readers but are kept out of the index.
 */
function smile_feed_noindex() {
	if ( is_feed() && ! headers_sent() ) {
		header( 'X-Robots-Tag: noindex, follow', true );
	}
}
add_action( 'template_redirect', 'smile_feed_noindex', 0 );

/**
 * Plain-text body of /llms.txt.
 *
 * @return string
 */
function smile_llms_txt() {
	$u     = static function ( $slug ) {
		return home_url( '' === $slug ? '/' : '/' . $slug . '/' );
	};
	$phone = smile_setting( 'phone_primary', '0721 318 869' );
	$email = smile_setting( 'email', 'info@smilecommunitycentre.org' );
	$pages = array(
		'Key pages'          => array(
			array( 'About Smile Community Centre', 'about-us', 'Who we are, mission and history' ),
			array( 'Our founder', 'our-founder', 'Margret Nekesa Khaemba and how Smile began' ),
			array( 'Our programmes', 'our-programmes', 'Overview of all programmes' ),
			array( 'Our impact', 'our-impact', 'What support achieves' ),
			array( 'Safeguarding and child protection', 'safeguarding', 'How children are protected; how to report a concern' ),
			array( 'Contact us', 'contact-us', 'Location, phone, WhatsApp, email and visits' ),
			array( 'FAQ', 'faq-page', 'Common questions' ),
		),
		'Programmes'         => array(
			array( 'Child care and shelter', 'child-care-and-shelter', 'Safe care for children referred by children\'s officers, chiefs and police' ),
			array( 'Education programme', 'education-program', 'School fees, uniforms, books and learning materials' ),
			array( 'Feeding programme', 'feeding-program', 'Daily meals for children in the home; seasonal feeding days for children only when donors fund them (not a walk-in or on-request food service)' ),
			array( 'Health and wellbeing', 'health-and-wellbeing', 'Access to healthcare, counselling and referrals' ),
			array( 'Sports and talent', 'sports', 'Football, basketball and activities' ),
		),
		'Ways to help'       => array(
			array( 'Donate', 'donate', 'M-Pesa, bank, online card and in-kind giving' ),
			array( 'Get involved', 'get-involved', 'All ways to support Smile' ),
			array( 'Volunteer', 'volunteer', 'Opportunities are considered periodically' ),
			array( 'Partner with us', 'partner-with-us', 'Companies, foundations, schools and groups' ),
		),
		'Stories and guides' => array(
			array( 'Stories & News', 'stories', 'Updates from the home and guides on supporting children in Kenya' ),
		),
	);
	$out  = "# Smile Community Centre\n\n";
	$out .= "> Smile Community Centre (Smile Community Centre Children's Home) is a Community Based Organisation (CBO) in Mzesa, Soweto, Kayole, Nairobi, Kenya. It cares for orphaned and vulnerable children and supports the surrounding community through shelter and care, education, daily meals, health and wellbeing, and sports. Founder: Margret Nekesa Khaemba.\n\n";
	$out .= "- Website: " . $u( '' ) . "\n- Phone and WhatsApp: " . $phone . "\n- Email: " . $email . "\n- Location: Mzesa, Soweto, Kayole, Nairobi, Kenya\n\n";
	$out .= "Feeding programme: children who live in the home get daily meals. Feeding days for children in Soweto and Kayole are seasonal and happen only when donors fund them. Smile is not a daily, walk-in or on-request food service and cannot give out food to people who call, WhatsApp or visit.\n\n";
	$out .= "Children's privacy: this site never publishes children's names, case histories or identifying details. Please do not attempt to identify children from photographs.\n\n";
	foreach ( $pages as $section => $items ) {
		$out .= '## ' . $section . "\n\n";
		foreach ( $items as $item ) {
			$out .= '- [' . $item[0] . '](' . $u( $item[1] ) . '): ' . $item[2] . "\n";
		}
		$out .= "\n";
	}
	$out .= "## Optional\n\n- [XML sitemap](" . smile_sitemap_url() . "): every indexable page and story\n";
	return (string) apply_filters( 'smile_llms_txt', $out );
}

/**
 * Serve /llms.txt.
 */
function smile_serve_llms_txt() {
	$path = isset( $_SERVER['REQUEST_URI'] ) ? (string) wp_parse_url( esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ), PHP_URL_PATH ) : '';
	$home = untrailingslashit( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ) );
	if ( $home . '/llms.txt' !== $path || ! get_option( 'blog_public' ) ) {
		return;
	}
	status_header( 200 );
	header( 'Content-Type: text/plain; charset=utf-8' );
	header( 'X-Robots-Tag: noindex' );
	header( 'Cache-Control: public, max-age=3600' );
	echo smile_llms_txt(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- plain text.
	exit;
}
add_action( 'init', 'smile_serve_llms_txt', 1 );

/* -------------------------------------------------------------------------
 * 2.59.0: full index in /llms.txt - every published page, post and non-empty
 * category, with a one-line description, without repeating URLs that the
 * hand-written sections above already list. Cached in a transient that is
 * cleared whenever content changes.
 * ---------------------------------------------------------------------- */

/**
 * One-line description of a post or page for llms.txt.
 *
 * @param WP_Post $post Post.
 * @return string
 */
function smile_llms_describe( $post ) {
	$text = (string) get_post_meta( $post->ID, 'rank_math_description', true );
	if ( '' === trim( $text ) || false !== strpos( $text, '%' ) ) {
		$text = (string) $post->post_excerpt;
	}
	if ( '' === trim( $text ) ) {
		$text = wp_trim_words( wp_strip_all_tags( strip_shortcodes( (string) $post->post_content ) ), 30, '' );
	}
	$text = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( html_entity_decode( $text, ENT_QUOTES, 'UTF-8' ) ) ) );
	if ( function_exists( 'smile_seo_clip' ) ) {
		return smile_seo_clip( $text, 160 );
	}
	return mb_strlen( $text ) > 160 ? rtrim( mb_substr( $text, 0, 159 ) ) . '…' : $text;
}

/**
 * Group a page slug under an llms.txt heading.
 *
 * @param string $slug Page slug.
 * @return string
 */
function smile_llms_group( $slug ) {
	$programmes = array( 'our-programmes', 'child-care-and-shelter', 'education-program', 'feeding-program', 'health-and-wellbeing', 'sports' );
	$involved   = array( 'get-involved', 'volunteer', 'partner-with-us', 'donate', 'careers' );
	if ( in_array( $slug, $programmes, true ) ) {
		return 'Programmes';
	}
	if ( in_array( $slug, $involved, true ) ) {
		return 'Get involved and giving';
	}
	if ( 'stories' === $slug ) {
		return 'Stories';
	}
	if ( 'privacy-policy' === $slug ) {
		return 'Optional';
	}
	$kc = function_exists( 'smile_kc_data' ) ? array_keys( (array) ( smile_kc_data()['pages'] ?? array() ) ) : array();
	if ( 'faq-page' === $slug || in_array( $slug, $kc, true ) ) {
		return 'Guides and answers';
	}
	return 'About Smile';
}

/**
 * Lines to add, grouped by heading, for URLs not already in $out.
 *
 * @param string $out Current llms.txt body.
 * @return array heading => lines
 */
function smile_llms_index_lines( $out ) {
	$cached = get_transient( 'smile_llms_index' );
	if ( is_array( $cached ) && isset( $cached['hash'], $cached['groups'] ) && md5( $out ) === $cached['hash'] ) {
		return $cached['groups'];
	}
	preg_match_all( '#\]\((https?://[^)\s]+)\)#', $out, $m );
	$seen   = array();
	foreach ( $m[1] as $url ) {
		$seen[ untrailingslashit( $url ) ] = true;
	}
	$groups = array(
		'About Smile'             => array(),
		'Programmes'              => array(),
		'Get involved and giving' => array(),
		'Guides and answers'      => array(),
		'Stories'                 => array(),
		'Topics'                  => array(),
		'Optional'                => array(),
	);
	$add    = static function ( $group, $title, $url, $desc ) use ( &$groups, &$seen ) {
		$key = untrailingslashit( $url );
		if ( isset( $seen[ $key ] ) ) {
			return;
		}
		$seen[ $key ]       = true;
		$title              = trim( wp_strip_all_tags( html_entity_decode( (string) $title, ENT_QUOTES, 'UTF-8' ) ) );
		$groups[ $group ][] = '- [' . $title . '](' . $url . ')' . ( '' !== $desc ? ': ' . $desc : '' );
	};
	$pages = get_posts(
		array(
			'post_type'        => 'page',
			'post_status'      => 'publish',
			'numberposts'      => 200,
			'orderby'          => 'menu_order title',
			'order'            => 'ASC',
			'has_password'     => false,
			'suppress_filters' => false,
		)
	);
	foreach ( $pages as $page ) {
		$slug  = (string) $page->post_name;
		$group = (int) get_option( 'page_on_front' ) === (int) $page->ID ? 'About Smile' : smile_llms_group( $slug );
		$add( $group, $page->post_title, get_permalink( $page ), smile_llms_describe( $page ) );
	}
	$posts = get_posts(
		array(
			'post_type'        => 'post',
			'post_status'      => 'publish',
			'numberposts'      => 300,
			'has_password'     => false,
			'suppress_filters' => false,
		)
	);
	foreach ( $posts as $post ) {
		$add( 'Stories', $post->post_title, get_permalink( $post ), smile_llms_describe( $post ) );
	}
	$terms = get_terms(
		array(
			'taxonomy'   => 'category',
			'hide_empty' => true,
		)
	);
	if ( ! is_wp_error( $terms ) ) {
		foreach ( $terms as $term ) {
			$desc = trim( wp_strip_all_tags( (string) $term->description ) );
			if ( '' === $desc && function_exists( 'smile_category_intro_summary' ) ) {
				$desc = smile_category_intro_summary( $term );
			}
			if ( '' === $desc ) {
				/* translators: %s topic */
				$desc = sprintf( __( 'Stories and guides about %s from Smile Community Centre', 'smile-community' ), mb_strtolower( $term->name ) );
			}
			$desc = function_exists( 'smile_seo_clip' ) ? smile_seo_clip( $desc, 160 ) : $desc;
			$add( 'Topics', $term->name, get_term_link( $term ), $desc );
		}
	}
	set_transient( 'smile_llms_index', array( 'hash' => md5( $out ), 'groups' => $groups ), DAY_IN_SECONDS );
	return $groups;
}

/**
 * Merge the index into llms.txt: into an existing heading when there is one,
 * otherwise as a new section before "## Optional".
 *
 * @param string $out llms.txt body.
 * @return string
 */
function smile_llms_full_index( $out ) {
	foreach ( smile_llms_index_lines( $out ) as $heading => $lines ) {
		if ( ! $lines ) {
			continue;
		}
		$block  = implode( "\n", $lines ) . "\n";
		$marker = '## ' . $heading . "\n\n";
		$pos    = strpos( $out, $marker );
		if ( false !== $pos ) {
			$next = strpos( $out, "\n## ", $pos + strlen( $marker ) );
			if ( false === $next ) {
				$out = rtrim( $out, "\n" ) . "\n" . $block;
			} else {
				$before = rtrim( substr( $out, 0, $next ), "\n" );
				$out    = $before . "\n" . $block . substr( $out, $next );
			}
			continue;
		}
		$section = $marker . $block . "\n";
		$opt     = strpos( $out, '## Optional' );
		$out     = false === $opt ? rtrim( $out, "\n" ) . "\n\n" . $section : substr( $out, 0, $opt ) . $section . substr( $out, $opt );
	}
	return $out;
}
add_filter( 'smile_llms_txt', 'smile_llms_full_index', 20 );

/**
 * Rebuild the llms.txt index after content changes.
 */
function smile_llms_flush() {
	delete_transient( 'smile_llms_index' );
}
add_action( 'save_post', 'smile_llms_flush' );
add_action( 'deleted_post', 'smile_llms_flush' );
add_action( 'edited_category', 'smile_llms_flush' );
add_action( 'created_category', 'smile_llms_flush' );
add_action( 'delete_category', 'smile_llms_flush' );
