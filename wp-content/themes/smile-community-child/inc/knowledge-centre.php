<?php
/**
 * FAQ Knowledge Centre (2.55.0).
 *
 * One source of truth: demo/knowledge-centre.json (60 FAQs in sections A-G, 15
 * extra conversational questions in section H, the 7 specialist landing pages
 * and the list of facts that stay hidden until management confirms them).
 *
 * The same data renders:
 *   [smile_faq_centre]          the full /faq-page/ (accordion sections, crawlable HTML)
 *   [smile_faq_list page=""]    related FAQs on a landing page
 *   [smile_landing slug=""]     the body of a specialist landing page
 *   [smile_kc_fact key=""]      a gated sentence (only shown once confirmed)
 *   [smile_home_intro]          the Home SEO introduction with the page H1
 * and the FAQPage JSON-LD on /faq-page/ only (joined to the theme graph by @id).
 *
 * Gated facts: Tools > Smile facts (option smile_kc_confirmed), or the
 * smile_kc_fact_confirmed filter. Nothing gated is shown or put in schema until ticked.
 *
 * Off switch for the schema part: add_filter( 'smile_kc_schema', '__return_false' );
 *
 * @package SmileCommunity
 */

defined( 'ABSPATH' ) || exit;

/**
 * Knowledge centre data.
 *
 * @return array
 */
function smile_kc_data() {
	static $data = null;
	if ( null === $data ) {
		$data = json_decode( (string) file_get_contents( SMILE_THEME_DIR . '/demo/knowledge-centre.json' ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- local theme file.
		$data = is_array( $data ) ? $data : array();
		$data = (array) apply_filters( 'smile_kc_data', $data );
	}
	return $data;
}

/**
 * Has management confirmed a gated fact?
 *
 * @param string $key Gate key.
 * @return bool
 */
function smile_kc_fact_confirmed( $key ) {
	$on = in_array( $key, (array) get_option( 'smile_kc_confirmed', array() ), true );
	if ( 'tuk_article' === $key && '' === smile_kc_tuk_url() ) {
		$on = false;
	}
	return (bool) apply_filters( 'smile_kc_fact_confirmed', $on, $key );
}

/**
 * TU-K article URL (empty until pasted in Tools > Smile facts).
 *
 * @return string
 */
function smile_kc_tuk_url() {
	return esc_url_raw( (string) get_option( 'smile_kc_tuk_url', '' ) );
}

/**
 * Replace {placeholders} with the live Centre details.
 *
 * @param string $html Text.
 * @return string
 */
function smile_kc_fill( $html ) {
	$get = function ( $key, $fallback ) {
		return function_exists( 'smile_setting' ) ? (string) smile_setting( $key, $fallback ) : $fallback;
	};
	$map = array(
		'{phone}'        => esc_html( $get( 'phone_primary', '0721 318 869' ) ),
		'{email}'        => esc_html( antispambot( $get( 'email', 'info@smilecommunitycentre.org' ) ) ),
		'{paybill}'      => esc_html( $get( 'mpesa_paybill', '247247' ) ),
		'{account}'      => esc_html( $get( 'mpesa_account', '147516' ) ),
		'{office_hours}' => esc_html( $get( 'office_hours', 'Office: Mon–Sat 9am–5pm · Sun from 2pm' ) ),
		'{tuk_url}'      => esc_url( smile_kc_tuk_url() ),
	);
	return strtr( (string) $html, $map );
}

/**
 * The answer to show for a FAQ (confirmed wording only when its fact is confirmed).
 *
 * @param array $faq FAQ row.
 * @return string Plain text with placeholders filled.
 */
function smile_kc_answer( $faq ) {
	$text = ( ! empty( $faq['gate'] ) && ! empty( $faq['a_confirmed'] ) && smile_kc_fact_confirmed( $faq['gate'] ) ) ? $faq['a_confirmed'] : $faq['a'];
	return smile_kc_fill( $text );
}

/**
 * FAQs, optionally limited to one section or to those tagged for a page.
 *
 * @param string $section Section letter.
 * @param string $page    Page path, e.g. /childrens-home-in-nairobi/.
 * @return array
 */
function smile_kc_faqs( $section = '', $page = '' ) {
	$data = smile_kc_data();
	$out  = array();
	foreach ( (array) ( $data['faqs'] ?? array() ) as $faq ) {
		if ( $section && $faq['section'] !== $section ) {
			continue;
		}
		if ( $page && ! in_array( $page, (array) $faq['pages'], true ) ) {
			continue;
		}
		$out[] = $faq;
	}
	return $out;
}

/**
 * One accessible accordion item (native details/summary: works without JS, crawlable).
 *
 * @param array  $faq     FAQ row.
 * @param string $heading Heading tag for the question.
 * @return string
 */
function smile_kc_item( $faq, $heading = 'h3' ) {
	$heading = in_array( $heading, array( 'h2', 'h3', 'h4' ), true ) ? $heading : 'h3';
	$link    = '';
	if ( ! empty( $faq['link'] ) ) {
		$link = '<p class="smile-kc-faq__more"><a href="' . esc_url( home_url( $faq['link'] ) ) . '">' . esc_html( $faq['link_label'] ) . '</a></p>';
	}
	return '<details class="smile-kc-faq" id="faq-' . esc_attr( $faq['id'] ) . '">'
		. '<summary><' . $heading . ' class="smile-kc-faq__q">' . esc_html( $faq['q'] ) . '</' . $heading . '></summary>'
		. '<div class="smile-kc-faq__a"><p>' . wp_kses_post( smile_kc_answer( $faq ) ) . '</p>' . $link . '</div>'
		. '</details>';
}

/**
 * Specialist landing pages, for "Guides" lists.
 *
 * @param string $except Slug to leave out.
 * @return string
 */
function smile_kc_guides( $except = '' ) {
	$data = smile_kc_data();
	$out  = '';
	foreach ( (array) ( $data['pages'] ?? array() ) as $slug => $p ) {
		if ( $slug === $except ) {
			continue;
		}
		$out .= '<li><a href="' . esc_url( home_url( '/' . $slug . '/' ) ) . '">' . esc_html( $p['title'] ) . '</a></li>';
	}
	return '<ul class="smile-kc-guides">' . $out . '</ul>';
}

/**
 * [smile_faq_centre]: the full FAQ page.
 *
 * @return string
 */
function smile_kc_sc_faq_centre() {
	$data = smile_kc_data();
	$nav  = '';
	$body = '';
	foreach ( (array) ( $data['sections'] ?? array() ) as $sec ) {
		$items = smile_kc_faqs( $sec[0] );
		if ( ! $items ) {
			continue;
		}
		$anchor = 'faq-section-' . strtolower( $sec[0] );
		$nav   .= '<li><a href="#' . esc_attr( $anchor ) . '">' . esc_html( $sec[1] ) . '</a></li>';
		$body  .= '<section class="smile-kc-section" id="' . esc_attr( $anchor ) . '" aria-labelledby="' . esc_attr( $anchor ) . '-h"><h2 id="' . esc_attr( $anchor ) . '-h">' . esc_html( $sec[1] ) . '</h2>';
		foreach ( $items as $faq ) {
			$body .= smile_kc_item( $faq );
		}
		$body .= '</section>';
	}
	$urgent = '<p class="smile-kc-urgent"><strong>' . esc_html__( 'Worried about a child right now?', 'smile-community' ) . '</strong> ' . esc_html__( 'Call 116 (Childline Kenya, free, 24 hours) or the police on 999 or 112.', 'smile-community' ) . '</p>';
	$out    = '<div class="smile-kc smile-kc--centre">' . $urgent
		. '<nav class="smile-kc-toc" aria-label="' . esc_attr__( 'FAQ sections', 'smile-community' ) . '"><h2 class="smile-kc-toc__h">' . esc_html__( 'Jump to a topic', 'smile-community' ) . '</h2><ol>' . $nav . '</ol></nav>'
		. $body
		. '<aside class="smile-kc-related"><h2>' . esc_html__( 'Guides', 'smile-community' ) . '</h2>' . smile_kc_guides() . '</aside>'
		. smile_kc_reviewed() . '</div>';
	return $out;
}
add_shortcode( 'smile_faq_centre', 'smile_kc_sc_faq_centre' );

/**
 * "Last reviewed" line (freshness signal, from the data file).
 *
 * @return string
 */
function smile_kc_reviewed() {
	$data = smile_kc_data();
	if ( empty( $data['reviewed'] ) ) {
		return '';
	}
	$time = strtotime( $data['reviewed'] );
	return '<p class="smile-kc-reviewed">' . esc_html__( 'Last reviewed:', 'smile-community' ) . ' <time datetime="' . esc_attr( $data['reviewed'] ) . '">' . esc_html( $time ? wp_date( 'j F Y', $time ) : $data['reviewed'] ) . '</time></p>';
}

/**
 * [smile_faq_list page="/childrens-home-in-nairobi/"]: related FAQs.
 *
 * @param array $atts Attributes.
 * @return string
 */
function smile_kc_sc_faq_list( $atts ) {
	$atts  = shortcode_atts( array( 'page' => '', 'title' => __( 'Questions people ask', 'smile-community' ) ), $atts, 'smile_faq_list' );
	$page  = '/' . trim( sanitize_title_with_dashes( trim( (string) $atts['page'], '/' ) ), '/' ) . '/';
	$items = smile_kc_faqs( '', $page );
	if ( ! $items ) {
		return '';
	}
	$out = '<section class="smile-kc-section smile-kc-section--related"><h2>' . esc_html( $atts['title'] ) . '</h2>';
	foreach ( $items as $faq ) {
		$out .= smile_kc_item( $faq );
	}
	return $out . '<p class="smile-kc-faq__more"><a href="' . esc_url( home_url( '/faq-page/' ) ) . '">' . esc_html__( 'See all frequently asked questions', 'smile-community' ) . '</a></p></section>';
}
add_shortcode( 'smile_faq_list', 'smile_kc_sc_faq_list' );

/**
 * [smile_kc_fact key=""]: a sentence that is only shown once management confirms it.
 *
 * @param array $atts Attributes.
 * @return string
 */
function smile_kc_sc_fact( $atts ) {
	$atts = shortcode_atts( array( 'key' => '' ), $atts, 'smile_kc_fact' );
	$key  = sanitize_key( $atts['key'] );
	$data = smile_kc_data();
	if ( '' === $key || empty( $data['gates'][ $key ]['text'] ) || ! smile_kc_fact_confirmed( $key ) ) {
		return '';
	}
	$text = (string) apply_filters( 'smile_kc_fact_text', $data['gates'][ $key ]['text'], $key );
	if ( false !== strpos( $text, '[CONFIRM' ) ) {
		return ''; // Placeholder not yet replaced with the confirmed wording.
	}
	return wp_kses_post( smile_kc_fill( $text ) );
}
add_shortcode( 'smile_kc_fact', 'smile_kc_sc_fact' );

/**
 * [smile_landing slug=""]: body of a specialist landing page.
 *
 * @param array $atts Attributes.
 * @return string
 */
function smile_kc_sc_landing( $atts ) {
	$atts = shortcode_atts( array( 'slug' => '' ), $atts, 'smile_landing' );
	$slug = sanitize_title( $atts['slug'] );
	$data = smile_kc_data();
	if ( empty( $data['pages'][ $slug ] ) ) {
		return '';
	}
	$p   = $data['pages'][ $slug ];
	$out = '<div class="smile-kc smile-kc--landing">';
	$out .= '<div class="smile-kc-answer"><p>' . wp_kses_post( smile_kc_fill( $p['answer'] ) ) . '</p></div>';
	foreach ( (array) $p['sections'] as $sec ) {
		$out .= '<section class="smile-kc-block"><h2>' . esc_html( $sec[0] ) . '</h2>' . do_shortcode( wp_kses_post( smile_kc_fill( $sec[1] ) ) ) . '</section>';
	}
	if ( ! empty( $p['links'] ) ) {
		$out .= '<p class="smile-btn-row smile-kc-actions">';
		foreach ( (array) $p['links'] as $i => $l ) {
			$out .= '<a class="smile-btn ' . ( 0 === $i ? 'smile-btn--sun' : 'smile-btn--ghost' ) . '" href="' . esc_url( home_url( $l[0] ) ) . '">' . esc_html( $l[1] ) . '</a> ';
		}
		$out .= '</p>';
	}
	$out .= smile_kc_sc_faq_list( array( 'page' => $slug ) );
	$out .= '<aside class="smile-kc-related"><h2>' . esc_html__( 'Related guides', 'smile-community' ) . '</h2>' . smile_kc_guides( $slug ) . '</aside>';
	$out .= smile_kc_reviewed() . '</div>';
	return $out;
}
add_shortcode( 'smile_landing', 'smile_kc_sc_landing' );

/**
 * [smile_home_intro]: the Home SEO introduction (strategy section 8) with the page H1.
 *
 * @return string
 */
function smile_kc_sc_home_intro() {
	$links = array(
		array( '/childrens-home-in-nairobi/', __( 'About our home in Kayole', 'smile-community' ) ),
		array( '/donate-to-childrens-home-kenya/', __( 'Ways to give', 'smile-community' ) ),
		array( '/volunteer-at-childrens-home-nairobi/', __( 'Volunteer or visit', 'smile-community' ) ),
		array( '/faq-page/', __( 'Questions and answers', 'smile-community' ) ),
	);
	$nav = '';
	foreach ( $links as $l ) {
		$nav .= '<li><a href="' . esc_url( home_url( $l[0] ) ) . '">' . esc_html( $l[1] ) . '</a></li>';
	}
	return '<div class="smile-home-intro">'
		. '<p class="smile-eyebrow smile-home-intro__eyebrow">' . esc_html__( 'Welcome to Smile', 'smile-community' ) . '</p>'
		// 2.56.1: same H1 text for search engines ("Children’s Home in Nairobi, Kenya – Smile Community Centre"),
		// set as a main line plus a softer brand-green subline; the dash stays in the text but is visually hidden.
		. '<h1 class="smile-home-intro__h1"><span class="smile-home-intro__main">' . esc_html__( 'Children’s Home in Nairobi, Kenya', 'smile-community' ) . '</span> '
		. '<span class="smile-home-intro__sub"><span class="smile-home-intro__dash">– </span>' . esc_html__( 'Smile Community Centre', 'smile-community' ) . '</span></h1>'
		. '<p class="smile-lead">' . esc_html__( 'Smile Community Centre is a children’s home in Soweto, Kayole, Nairobi, Kenya, supporting orphaned and vulnerable children through safe shelter, education, daily meals, healthcare and child development programmes. For many years, the centre has worked to give children opportunities to grow, learn and build brighter futures.', 'smile-community' ) . '</p>'
		. '<p class="smile-home-intro__body">' . esc_html__( 'Through its education, feeding, child care, health and community outreach work, Smile welcomes individuals, families, businesses, churches and organisations who want to support vulnerable children in Nairobi and across Kenya: by donating, volunteering, visiting by arrangement or partnering with the centre.', 'smile-community' ) . '</p>'
		. '<ul class="smile-home-intro__links">' . $nav . '</ul></div>';
}
add_shortcode( 'smile_home_intro', 'smile_kc_sc_home_intro' );

/**
 * Does the front page carry the Home intro (so the slider uses H2 for its first title)?
 *
 * @return bool
 */
function smile_kc_home_has_intro() {
	static $has = null;
	if ( null === $has ) {
		$id  = (int) get_option( 'page_on_front' );
		$raw = $id ? (string) get_post_meta( $id, '_elementor_data', true ) . (string) get_post_field( 'post_content', $id ) : '';
		$has = false !== strpos( $raw, 'smile_home_intro' );
	}
	return (bool) apply_filters( 'smile_kc_home_has_intro', $has );
}

/* -------------------------------------------------------------------------
 * Schema: FAQPage on /faq-page/ only, from the same data as the visible page
 * ---------------------------------------------------------------------- */

/**
 * Add FAQPage to the FAQ page's WebPage node, and link landing pages to their FAQs.
 *
 * @param array $graph Theme graph.
 * @return array
 */
function smile_kc_schema( $graph ) {
	if ( ! apply_filters( 'smile_kc_schema', true ) || ! is_page() ) {
		return $graph;
	}
	$slug = get_post_field( 'post_name', get_queried_object_id() );
	$data = smile_kc_data();
	$url  = smile_seo_current_url();
	$faq_url = home_url( '/faq-page/' );
	foreach ( $graph as $i => $node ) {
		if ( ! isset( $node['@id'] ) || $url . '#webpage' !== $node['@id'] ) {
			continue;
		}
		if ( 'faq-page' === $slug ) {
			$questions = array();
			foreach ( smile_kc_faqs() as $faq ) {
				$questions[] = array(
					'@type'          => 'Question',
					'@id'            => $url . '#faq-' . $faq['id'],
					'name'           => $faq['q'],
					'url'            => $url . '#faq-' . $faq['id'],
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => wp_strip_all_tags( smile_kc_answer( $faq ) ),
					),
				);
			}
			$graph[ $i ]['@type']      = array( 'WebPage', 'FAQPage' );
			$graph[ $i ]['mainEntity'] = $questions;
			$graph[ $i ]['lastReviewed'] = $data['reviewed'] ?? '';
		} elseif ( isset( $data['pages'][ $slug ] ) ) {
			$mentions = array();
			foreach ( smile_kc_faqs( '', '/' . $slug . '/' ) as $faq ) {
				$mentions[] = array( '@id' => $faq_url . '#faq-' . $faq['id'] );
			}
			if ( $mentions ) {
				$graph[ $i ]['mentions'] = $mentions;
			}
			$graph[ $i ]['lastReviewed'] = $data['reviewed'] ?? '';
			$graph[ $i ]['keywords']     = implode( ', ', (array) $data['pages'][ $slug ]['targets'] );
		}
	}
	return $graph;
}
add_filter( 'smile_seo_graph', 'smile_kc_schema' );

/**
 * List the knowledge centre in /llms.txt.
 *
 * @param string $out llms.txt body.
 * @return string
 */
function smile_kc_llms( $out ) {
	$data  = smile_kc_data();
	$lines = "## Guides and answers\n\n- [Frequently asked questions](" . home_url( '/faq-page/' ) . "): " . count( (array) ( $data['faqs'] ?? array() ) ) . " questions and answers about the home, child protection, donating, volunteering and visiting\n";
	foreach ( (array) ( $data['pages'] ?? array() ) as $slug => $p ) {
		$lines .= '- [' . $p['title'] . '](' . home_url( '/' . $slug . '/' ) . '): ' . wp_strip_all_tags( $p['lead'] ) . "\n";
	}
	$lines .= "\nChild protection: Smile Community Centre is a community children's home, not a government rescue centre. It does not accept children directly from the public; in an emergency call the National Child Helpline 116 (free, 24 hours) or the police on 999 / 112. Smile does not arrange adoptions.\n\n";
	$pos = strpos( $out, '## Optional' );
	return false === $pos ? $out . $lines : substr( $out, 0, $pos ) . $lines . substr( $out, $pos );
}
add_filter( 'smile_llms_txt', 'smile_kc_llms' );

/* -------------------------------------------------------------------------
 * Tools > Smile facts: management ticks a fact once it is confirmed
 * ---------------------------------------------------------------------- */

/**
 * Register the screen.
 */
function smile_kc_admin_menu() {
	add_management_page( __( 'Smile facts to confirm', 'smile-community' ), __( 'Smile facts', 'smile-community' ), 'manage_options', 'smile-kc-facts', 'smile_kc_admin_page' );
}
add_action( 'admin_menu', 'smile_kc_admin_menu' );

/**
 * Render and save the screen.
 */
function smile_kc_admin_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$data  = smile_kc_data();
	$gates = (array) ( $data['gates'] ?? array() );
	if ( isset( $_POST['smile_kc_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['smile_kc_nonce'] ) ), 'smile_kc_facts' ) ) {
		$picked = isset( $_POST['smile_kc'] ) ? array_map( 'sanitize_key', (array) wp_unslash( $_POST['smile_kc'] ) ) : array();
		update_option( 'smile_kc_confirmed', array_values( array_intersect( $picked, array_keys( $gates ) ) ), false );
		update_option( 'smile_kc_tuk_url', isset( $_POST['smile_kc_tuk_url'] ) ? esc_url_raw( wp_unslash( $_POST['smile_kc_tuk_url'] ) ) : '', false );
		if ( function_exists( 'wp_cache_clear_cache' ) ) {
			wp_cache_clear_cache();
		}
		echo '<div class="notice notice-success"><p>' . esc_html__( 'Saved. Clear the page cache if a change does not show.', 'smile-community' ) . '</p></div>';
	}
	$on = (array) get_option( 'smile_kc_confirmed', array() );
	echo '<div class="wrap"><h1>' . esc_html__( 'Smile facts to confirm', 'smile-community' ) . '</h1><p>' . esc_html__( 'These statements stay hidden on the website and in search data until the centre confirms them. Tick a box only when the named person has confirmed the fact in writing.', 'smile-community' ) . '</p><form method="post">';
	wp_nonce_field( 'smile_kc_facts', 'smile_kc_nonce' );
	echo '<table class="widefat striped"><tbody>';
	foreach ( $gates as $key => $g ) {
		echo '<tr><td style="width:2em"><input type="checkbox" name="smile_kc[]" id="smile-kc-' . esc_attr( $key ) . '" value="' . esc_attr( $key ) . '"' . checked( in_array( $key, $on, true ), true, false ) . '></td><td><label for="smile-kc-' . esc_attr( $key ) . '"><strong>' . esc_html( $g['label'] ) . '</strong></label><br><small>' . esc_html__( 'Confirm with:', 'smile-community' ) . ' ' . esc_html( $g['confirm_with'] ) . '</small><br><code>' . esc_html( wp_strip_all_tags( $g['text'] ) ) . '</code></td></tr>';
	}
	echo '</tbody></table><p><label>' . esc_html__( 'TU-K article URL', 'smile-community' ) . ' <input type="url" class="regular-text" name="smile_kc_tuk_url" value="' . esc_attr( smile_kc_tuk_url() ) . '"></label></p>';
	submit_button();
	echo '</form></div>';
}

/* -------------------------------------------------------------------------
 * One-off setup: create the new pages and upgrade FAQ + Home, without
 * "Apply latest design" (which would rebuild every page).
 * ---------------------------------------------------------------------- */

/**
 * Elementor section that holds [smile_home_intro].
 *
 * @return array
 */
function smile_kc_home_intro_section() {
	return array(
		'id'       => 'a55e001',
		'elType'   => 'section',
		'isInner'  => false,
		'settings' => array( 'gap' => 'extended', 'css_classes' => 'smile-sec smile-home-intro-sec' ),
		'elements' => array(
			array(
				'id'       => 'a55e002',
				'elType'   => 'column',
				'isInner'  => false,
				'settings' => array( '_column_size' => 100, '_inline_size' => null ),
				'elements' => array(
					array(
						'id'         => 'a55e003',
						'elType'     => 'widget',
						'widgetType' => 'shortcode',
						'settings'   => array( 'shortcode' => '[smile_home_intro]' ),
						'elements'   => array(),
					),
				),
			),
		),
	);
}

/**
 * Write one page from demo/pages.json (create, or replace when $id is given).
 *
 * @param array $def Page definition.
 * @param int   $id  Existing page ID or 0.
 * @return int
 */
function smile_kc_write_page( $def, $id = 0 ) {
	$images  = function_exists( 'smile_demo_image_map' ) ? smile_demo_image_map() : array();
	$postarr = array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => $def['title'],
		'post_name'    => $def['slug'],
		'post_content' => wp_kses_post( $def['html'] ),
		'menu_order'   => (int) $def['order'],
	);
	if ( $id ) {
		$postarr['ID'] = $id;
		$id            = wp_update_post( wp_slash( $postarr ), true );
	} else {
		$id = wp_insert_post( wp_slash( $postarr ), true );
	}
	if ( is_wp_error( $id ) ) {
		return 0;
	}
	update_post_meta( $id, '_smile_setup', '1' );
	update_post_meta( $id, '_wp_page_template', 'elementor_header_footer' );
	update_post_meta( $id, '_elementor_edit_mode', 'builder' );
	update_post_meta( $id, '_elementor_template_type', 'wp-page' );
	update_post_meta( $id, '_elementor_version', defined( 'ELEMENTOR_VERSION' ) ? ELEMENTOR_VERSION : '3.20.0' );
	$el = function_exists( 'smile_demo_swap_images' ) ? smile_demo_swap_images( $def['elementor'], $images ) : $def['elementor'];
	if ( function_exists( 'smile_demo_fix_links' ) ) {
		$el = smile_demo_fix_links( $el );
	}
	update_post_meta( $id, '_elementor_data', wp_slash( wp_json_encode( $el ) ) );
	update_post_meta( $id, '_elementor_page_settings', array( 'hide_title' => 'yes' ) );
	delete_post_meta( $id, '_elementor_css' );
	foreach ( array( 'rank_math_title' => 'seo_title', '_seopress_titles_title' => 'seo_title', 'rank_math_description' => 'seo_desc', '_seopress_titles_desc' => 'seo_desc' ) as $meta => $field ) {
		$current = (string) get_post_meta( $id, $meta, true );
		$old     = function_exists( 'smile_seo_old_values' ) ? smile_seo_old_values( 'seo_title' === $field ? 'title' : 'desc' ) : array();
		if ( '' === $current || in_array( $current, $old, true ) ) {
			update_post_meta( $id, $meta, sanitize_text_field( $def[ $field ] ) );
		}
	}
	return (int) $id;
}

/**
 * Run once per knowledge-centre version for an administrator.
 */
function smile_kc_setup() {
	$stamp = '2.55.0';
	if ( get_option( 'smile_kc_setup' ) === $stamp || ! current_user_can( 'manage_options' ) || ! function_exists( 'smile_demo_json' ) || ! apply_filters( 'smile_kc_setup', true ) ) {
		return;
	}
	$data = smile_kc_data();
	$defs = array();
	foreach ( smile_demo_json( 'pages.json' ) as $p ) {
		$defs[ $p['slug'] ] = $p;
	}
	$log = array( 'created' => array(), 'faq' => '', 'home' => '' );
	foreach ( array_keys( (array) ( $data['pages'] ?? array() ) ) as $slug ) {
		if ( isset( $defs[ $slug ] ) && ! get_page_by_path( $slug ) ) {
			$id = smile_kc_write_page( $defs[ $slug ] );
			if ( $id ) {
				$log['created'][] = $slug;
			}
		}
	}
	$faq = get_page_by_path( 'faq-page' );
	if ( $faq && isset( $defs['faq-page'] ) ) {
		if ( '1' === get_post_meta( $faq->ID, '_smile_setup', true ) ) {
			update_post_meta( $faq->ID, '_smile_kc_previous_elementor', wp_slash( (string) get_post_meta( $faq->ID, '_elementor_data', true ) ) );
			smile_kc_write_page( $defs['faq-page'], $faq->ID );
			$log['faq'] = 'upgraded';
		} else {
			$log['faq'] = 'kept: not built by the theme; add [smile_faq_centre] by hand';
		}
	}
	$home_id = (int) get_option( 'page_on_front' );
	$raw     = $home_id ? (string) get_post_meta( $home_id, '_elementor_data', true ) : '';
	$tree    = $raw ? json_decode( $raw, true ) : null;
	if ( is_array( $tree ) && false === strpos( $raw, 'smile_home_intro' ) && apply_filters( 'smile_kc_insert_home_intro', true ) ) {
		$at = -1;
		foreach ( $tree as $n => $section ) {
			if ( false !== strpos( wp_json_encode( $section ), 'smile_hero_slider' ) ) {
				$at = $n;
				break;
			}
		}
		array_splice( $tree, $at + 1, 0, array( smile_kc_home_intro_section() ) );
		update_post_meta( $home_id, '_smile_kc_previous_elementor', wp_slash( $raw ) );
		update_post_meta( $home_id, '_elementor_data', wp_slash( wp_json_encode( $tree ) ) );
		delete_post_meta( $home_id, '_elementor_css' );
		$log['home'] = 'intro inserted after section ' . ( $at + 1 );
	} else {
		$log['home'] = $tree ? 'intro already present or switched off' : 'no Elementor data on the front page';
	}
	if ( class_exists( '\Elementor\Plugin' ) ) {
		\Elementor\Plugin::$instance->files_manager->clear_cache();
	}
	if ( function_exists( 'wp_cache_clear_cache' ) ) {
		wp_cache_clear_cache();
	}
	update_option( 'smile_kc_setup', $stamp, false );
	update_option( 'smile_kc_setup_log', array( 'time' => time(), 'log' => $log ), false );
}
add_action( 'admin_init', 'smile_kc_setup', 40 );

/**
 * Post titles and descriptions for low-CTR stories (demo/post-seo.json), used
 * only when no title or description has been typed into Rank Math for that post.
 *
 * @param string $value Rank Math value.
 * @param string $field title|desc.
 * @return string
 */
function smile_kc_post_seo( $value, $field ) {
	if ( ! is_singular( 'post' ) ) {
		return $value;
	}
	$id = get_queried_object_id();
	if ( function_exists( 'smile_seo_meta' ) && '' !== smile_seo_meta( $id, $field ) ) {
		return $value;
	}
	static $map = null;
	if ( null === $map ) {
		$map = json_decode( (string) file_get_contents( SMILE_THEME_DIR . '/demo/post-seo.json' ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- local theme file.
		$map = is_array( $map ) ? $map : array();
	}
	$slug = get_post_field( 'post_name', $id );
	$key  = 'title' === $field ? 'title' : 'desc';
	return isset( $map[ $slug ][ $key ] ) ? (string) $map[ $slug ][ $key ] : $value;
}
add_filter( 'rank_math/frontend/title', function ( $v ) { return smile_kc_post_seo( $v, 'title' ); }, 100 );
add_filter( 'rank_math/frontend/description', function ( $v ) { return smile_kc_post_seo( $v, 'desc' ); }, 100 );
add_filter( 'pre_get_document_title', function ( $v ) { return smile_kc_post_seo( $v, 'title' ); }, 100 );

/**
 * 2.58.0: create specialist pages added after the 2.55.0 setup (the Christmas guide),
 * once, for an administrator. Existing pages are never touched.
 */
function smile_kc_setup_new_pages() {
	$stamp = '2.58.0';
	if ( get_option( 'smile_kc_pages_setup' ) === $stamp || ! current_user_can( 'manage_options' ) || ! function_exists( 'smile_demo_json' ) || ! apply_filters( 'smile_kc_setup', true ) ) {
		return;
	}
	$data = smile_kc_data();
	$defs = array();
	foreach ( smile_demo_json( 'pages.json' ) as $p ) {
		$defs[ $p['slug'] ] = $p;
	}
	$created = array();
	foreach ( array_keys( (array) ( $data['pages'] ?? array() ) ) as $slug ) {
		if ( isset( $defs[ $slug ] ) && ! get_page_by_path( $slug ) ) {
			$id = smile_kc_write_page( $defs[ $slug ] );
			if ( $id ) {
				$created[] = $slug;
			}
		}
	}
	if ( $created ) {
		if ( class_exists( '\\Elementor\\Plugin' ) ) {
			\Elementor\Plugin::$instance->files_manager->clear_cache();
		}
		if ( function_exists( 'wp_cache_clear_cache' ) ) {
			wp_cache_clear_cache();
		}
	}
	update_option( 'smile_kc_pages_setup', $stamp, false );
	update_option( 'smile_kc_pages_setup_log', array( 'time' => time(), 'created' => $created ), false );
}
add_action( 'admin_init', 'smile_kc_setup_new_pages', 41 );

/**
 * 2.59.0: one-off refresh of the pages rewritten for the Bing SEO/AEO/GEO audit
 * (14 Dec 2026), for an administrator. Before a page is rewritten its content,
 * Elementor data and SEO fields are saved to the _smile_backup_259 post meta
 * (never overwritten once saved), so the old version can be restored.
 * Titles that were too long or too short are written explicitly.
 */
function smile_pages_refresh_259() {
	$stamp = '2.59.0';
	if ( get_option( 'smile_pages_refresh' ) === $stamp || ! current_user_can( 'manage_options' ) || ! function_exists( 'smile_demo_json' ) || ! apply_filters( 'smile_pages_refresh', true ) ) {
		return;
	}
	$defs = array();
	foreach ( smile_demo_json( 'pages.json' ) as $p ) {
		$defs[ $p['slug'] ] = $p;
	}
	$slugs     = array( 'our-goals', 'about-us', 'our-programmes', 'education-program', 'feeding-program', 'health-and-wellbeing', 'sports', 'gallery', 'child-care-and-shelter' );
	$refreshed = array();
	$skipped   = array();
	foreach ( $slugs as $slug ) {
		$page = get_page_by_path( $slug );
		if ( ! $page || ! isset( $defs[ $slug ] ) ) {
			$skipped[] = $slug;
			continue;
		}
		$id = (int) $page->ID;
		if ( ! metadata_exists( 'post', $id, '_smile_backup_259' ) ) {
			add_post_meta(
				$id,
				'_smile_backup_259',
				array(
					'post_content'          => $page->post_content,
					'_elementor_data'       => (string) get_post_meta( $id, '_elementor_data', true ),
					'rank_math_title'       => (string) get_post_meta( $id, 'rank_math_title', true ),
					'rank_math_description' => (string) get_post_meta( $id, 'rank_math_description', true ),
				),
				true
			);
		}
		if ( smile_kc_write_page( $defs[ $slug ], $id ) ) {
			$refreshed[] = $slug;
		} else {
			$skipped[] = $slug;
		}
	}

	// Titles to 30-60 characters; Christmas description to 120-155.
	$titles = array();
	foreach ( array( 'about-us', 'donate', 'faq-page', 'child-protection-in-kenya' ) as $slug ) {
		$page = get_page_by_path( $slug );
		if ( $page && ! empty( $defs[ $slug ]['seo_title'] ) ) {
			update_post_meta( $page->ID, 'rank_math_title', sanitize_text_field( $defs[ $slug ]['seo_title'] ) );
			$titles[] = $slug;
		}
	}
	$post_titles = json_decode( (string) file_get_contents( SMILE_THEME_DIR . '/demo/post-seo.json' ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- local theme file.
	foreach ( array( 'orphaned-and-vulnerable-children-need-support-for-a-promising-future', 'a-place-to-call-home' ) as $slug ) {
		$post = get_page_by_path( $slug, OBJECT, 'post' );
		if ( $post && ! empty( $post_titles[ $slug ]['title'] ) ) {
			update_post_meta( $post->ID, 'rank_math_title', sanitize_text_field( $post_titles[ $slug ]['title'] ) );
			$titles[] = $slug;
		}
	}
	$xmas = get_page_by_path( 'christmas-at-childrens-home-nairobi' );
	if ( $xmas && ! empty( $defs['christmas-at-childrens-home-nairobi']['seo_desc'] ) ) {
		update_post_meta( $xmas->ID, 'rank_math_description', sanitize_text_field( $defs['christmas-at-childrens-home-nairobi']['seo_desc'] ) );
		$titles[] = 'christmas-at-childrens-home-nairobi (description)';
	}

	if ( class_exists( '\\Elementor\\Plugin' ) ) {
		\Elementor\Plugin::$instance->files_manager->clear_cache();
	}
	if ( function_exists( 'wp_cache_clear_cache' ) ) {
		wp_cache_clear_cache();
	}
	delete_transient( 'smile_llms_index' );
	update_option( 'smile_pages_refresh', $stamp, false );
	update_option(
		'smile_pages_refresh_log',
		array(
			'time'      => time(),
			'refreshed' => $refreshed,
			'skipped'   => $skipped,
			'seo'       => $titles,
		),
		false
	);
}
add_action( 'admin_init', 'smile_pages_refresh_259', 42 );
