<?php
/**
 * One-off content clean-ups, run once in wp-admin (admin_init) and then skipped.
 *
 * 2.53.0: posts imported from the staging site still linked to
 * https://topnotchmall.co.ke/smilescommunity/... (Donate, About, Feeding, Contact and
 * some image URLs), and two Resources articles showed the writer's internal labels
 * ("Quick Answer (Featured Snippet Target)", "Donation Call to Action") to visitors.
 * Every post, page and Elementor template is checked; only matching ones are saved
 * (wp_update_post, so a revision is kept). Result is stored in the option below.
 *
 * @package Smile_Community_Child
 */

defined( 'ABSPATH' ) || exit;

/**
 * Rewrite staging URLs to the live site and drop internal editorial labels.
 *
 * @param string $text  Post content or Elementor JSON.
 * @param bool   $json  True when $text is JSON with escaped slashes.
 * @return string
 */
function smile_fix_content_text( $text, $json = false ) {
	$live = untrailingslashit( home_url() );
	foreach ( array( 'https://topnotchmall.co.ke/smilescommunity', 'http://topnotchmall.co.ke/smilescommunity', 'https://www.topnotchmall.co.ke/smilescommunity', '//topnotchmall.co.ke/smilescommunity' ) as $old ) {
		$new  = ( 0 === strpos( $old, '//' ) ) ? preg_replace( '#^https?:#', '', $live ) : $live;
		$text = str_replace( $old, $new, $text );
		if ( $json ) {
			$text = str_replace( str_replace( '/', '\/', $old ), str_replace( '/', '\/', $new ), $text );
		}
	}
	// Internal labels the writer left in (bold lead-in text inside callout tables).
	$text = preg_replace( '#<(strong|b)>\s*Quick Answer \(Featured Snippet Target\)\s*:?\s*</\1>\s*:?\s*#i', '', $text );
	$text = preg_replace( '#<(strong|b)>\s*Donation Call to Action\s*:?\s*</\1>\s*:?\s*#i', '', $text );
	$text = preg_replace( '#\s*\((?:Featured Snippet Target|Snippet Target)\)#i', '', $text );
	return $text;
}

/**
 * Run the clean-up once.
 */
function smile_fix_staging_content_2530() {
	if ( get_option( 'smile_content_fix_2530' ) || ! current_user_can( 'edit_others_posts' ) ) {
		return;
	}
	global $wpdb;
	$like = '%' . $wpdb->esc_like( 'topnotchmall.co.ke' ) . '%';
	$ids  = $wpdb->get_col(
		$wpdb->prepare(
			"SELECT ID FROM {$wpdb->posts} WHERE post_type NOT IN ('revision','attachment') AND post_status IN ('publish','draft','pending','private','future') AND ( post_content LIKE %s OR post_content LIKE %s OR post_content LIKE %s )",
			$like,
			'%Featured Snippet Target%',
			'%Donation Call to Action%'
		)
	); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	$meta_ids = $wpdb->get_col( $wpdb->prepare( "SELECT DISTINCT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_elementor_data' AND meta_value LIKE %s", '%topnotchmall.co.ke%' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	$log = array( 'content' => array(), 'elementor' => array() );
	foreach ( array_map( 'intval', (array) $ids ) as $id ) {
		$post = get_post( $id );
		if ( ! $post ) {
			continue;
		}
		$new = smile_fix_content_text( $post->post_content );
		if ( $new !== $post->post_content ) {
			wp_update_post( wp_slash( array( 'ID' => $id, 'post_content' => $new ) ) );
			$log['content'][] = $id;
		}
	}
	foreach ( array_map( 'intval', (array) $meta_ids ) as $id ) {
		$raw = get_post_meta( $id, '_elementor_data', true );
		if ( ! is_string( $raw ) ) {
			continue;
		}
		$new = smile_fix_content_text( $raw, true );
		if ( $new !== $raw && null !== json_decode( $new ) ) {
			update_post_meta( $id, '_elementor_data', wp_slash( $new ) );
			delete_post_meta( $id, '_elementor_css' );
			$log['elementor'][] = $id;
		}
	}
	if ( class_exists( '\Elementor\Plugin' ) && ! empty( $log['elementor'] ) ) {
		\Elementor\Plugin::$instance->files_manager->clear_cache();
	}
	if ( function_exists( 'wp_cache_clear_cache' ) ) {
		wp_cache_clear_cache();
	}
	update_option( 'smile_content_fix_2530', array( 'time' => time(), 'fixed' => $log ), false );
}
add_action( 'admin_init', 'smile_fix_staging_content_2530', 30 );


/**
 * 2.53.5: drop an empty browser-extension element pasted into the Home text
 * (<div id="jw-selection-toolbar-host" hidden>) from rendered Elementor widgets.
 *
 * @param string $content Rendered widget HTML.
 * @return string
 */
function smile_strip_editor_junk( $content ) {
	if ( false === strpos( $content, 'jw-selection-toolbar' ) ) {
		return $content;
	}
	$content = preg_replace( '#<div id="jw-selection-toolbar-host"[^>]*>\s*</div>#', '', $content );
	// 2.56.0: the variant without an id (<div hidden="" data-jw-selection-toolbar="">&nbsp;</div>).
	return preg_replace( '#<div\b[^>]*\bdata-jw-selection-toolbar\b[^>]*>(?:\s|&nbsp;|\xC2\xA0)*</div>#', '', $content );
}
add_filter( 'elementor/widget/render_content', 'smile_strip_editor_junk', 30 );
add_filter( 'the_content', 'smile_strip_editor_junk', 30 );


/* -------------------------------------------------------------------------
 * 2.56.0: rebalance the Home "A home, care and opportunity" section
 * (Elementor section 790dc57, .smile-intro2). One-off, versioned and
 * idempotent, same pattern as smile_kc_setup() in 2.55.0: the previous
 * _elementor_data is kept in post meta _smile_intro2_previous_elementor and
 * only the widgets below are touched, by Elementor id. Missing ids are logged
 * and skipped. Result: option smile_intro2_fix_log; stamp: smile_intro2_fix.
 * ---------------------------------------------------------------------- */

/**
 * Target content for the intro section widgets (kept in step with demo/pages.json).
 *
 * @return array
 */
function smile_intro2_2560_targets() {
	return array(
		'text'   => '<p class="smile-lead">Smile Community Centre gives orphaned, abandoned and vulnerable children in Soweto, Kayole, Nairobi a safe, caring home. In line with Kenya\'s national care reform, we put family and community-based care first and work alongside children\'s officers and child protection partners to keep every child safe.</p><p>Each child receives schooling, nutritious meals and healthcare, with the long-term support they need to grow with confidence. Some of the first children we cared for have gone on to university and employment.</p>',
		'ticks'  => '<ul><li>Referrals from children\'s officers, local chiefs and the police</li><li>Safe accommodation, nutritious meals and schooling</li><li>Healthcare and long-term wellbeing support</li></ul>',
		'button' => array(
			'id'         => '5a56b01',
			'elType'     => 'widget',
			'settings'   => array(
				'text'         => 'Support a Child',
				'link'         => array( 'url' => '/donate/', 'is_external' => '', 'nofollow' => '' ),
				'_css_classes' => 'smile-btn-el smile-btn-el--ghost',
			),
			'elements'   => array(),
			'widgetType' => 'button',
		),
	);
}

/**
 * Apply the 2.56.0 changes to an Elementor tree (by reference).
 *
 * @param array $nodes Elementor elements.
 * @param array $log   Log of what was done (by reference).
 * @return bool True when something changed.
 */
function smile_intro2_2560_apply( array &$nodes, array &$log ) {
	$t       = smile_intro2_2560_targets();
	$changed = false;
	foreach ( $nodes as $i => &$node ) {
		if ( ! is_array( $node ) ) {
			continue;
		}
		$id = isset( $node['id'] ) ? (string) $node['id'] : '';
		if ( '347e2be' === $id ) {
			$log['found'][] = $id;
			if ( ( $node['settings']['editor'] ?? '' ) !== $t['text'] ) {
				$node['settings']['editor'] = $t['text'];
				$changed                    = true;
			}
		} elseif ( 'c8d09b8' === $id ) {
			$log['found'][] = $id;
			if ( ( $node['settings']['editor'] ?? '' ) !== $t['ticks'] ) {
				$node['settings']['editor'] = $t['ticks'];
				$changed                    = true;
			}
			$classes = trim( (string) ( $node['settings']['_css_classes'] ?? '' ) );
			if ( ! preg_match( '/(^|\s)smile-ticks(\s|$)/', $classes ) ) {
				$node['settings']['_css_classes'] = trim( $classes . ' smile-ticks' );
				$changed                          = true;
			}
		}
		if ( ! empty( $node['elements'] ) && is_array( $node['elements'] ) ) {
			// Add "Support a Child" right after button 6034619, once.
			$ids = array_map(
				function ( $c ) {
					return is_array( $c ) && isset( $c['id'] ) ? (string) $c['id'] : '';
				},
				$node['elements']
			);
			$at  = array_search( '6034619', $ids, true );
			if ( false !== $at ) {
				$log['found'][] = '6034619';
				if ( ! in_array( $t['button']['id'], $ids, true ) ) {
					array_splice( $node['elements'], $at + 1, 0, array( $t['button'] ) );
					$changed = true;
				}
			}
			if ( smile_intro2_2560_apply( $node['elements'], $log ) ) {
				$changed = true;
			}
		}
	}
	unset( $node );
	return $changed;
}

/**
 * Run once per stamp for an administrator.
 */
function smile_intro2_fix_2560() {
	$stamp = '2.56.0';
	if ( get_option( 'smile_intro2_fix' ) === $stamp || ! current_user_can( 'manage_options' ) || ! apply_filters( 'smile_intro2_fix', true ) ) {
		return;
	}
	$log     = array( 'found' => array(), 'missing' => array(), 'home' => '' );
	$home_id = (int) get_option( 'page_on_front' );
	$raw     = $home_id ? (string) get_post_meta( $home_id, '_elementor_data', true ) : '';
	$tree    = $raw ? json_decode( $raw, true ) : null;
	if ( ! is_array( $tree ) ) {
		$log['home'] = 'skipped: no Elementor data on the front page';
	} elseif ( false === strpos( $raw, '790dc57' ) ) {
		$log['home'] = 'skipped: section 790dc57 not found';
	} else {
		$changed        = smile_intro2_2560_apply( $tree, $log );
		$log['found']   = array_values( array_unique( $log['found'] ) );
		$log['missing'] = array_values( array_diff( array( '347e2be', 'c8d09b8', '6034619' ), $log['found'] ) );
		if ( $changed ) {
			$new = wp_json_encode( $tree );
			if ( $new && null !== json_decode( $new ) ) {
				update_post_meta( $home_id, '_smile_intro2_previous_elementor', wp_slash( $raw ) );
				update_post_meta( $home_id, '_elementor_data', wp_slash( $new ) );
				delete_post_meta( $home_id, '_elementor_css' );
				$log['home'] = 'updated';
				if ( class_exists( '\Elementor\Plugin' ) ) {
					\Elementor\Plugin::$instance->files_manager->clear_cache();
				}
				if ( function_exists( 'wp_cache_clear_cache' ) ) {
					wp_cache_clear_cache();
				}
			} else {
				$log['home'] = 'skipped: could not encode the new data';
			}
		} else {
			$log['home'] = 'unchanged: already up to date or widgets missing';
		}
	}
	update_option( 'smile_intro2_fix', $stamp, false );
	update_option( 'smile_intro2_fix_log', array( 'time' => time(), 'log' => $log ), false );
}
add_action( 'admin_init', 'smile_intro2_fix_2560', 45 );


/* -------------------------------------------------------------------------
 * 2.56.1: centre the Home "Supporter voices" header (Elementor section
 * 4f56137, .smile-voices2). The theme CSS centres it as well; this sets the
 * Elementor alignment of the eyebrow ce5f826, the heading 348e58f and the quote
 * text dc68d82 to "center" (desktop, tablet and mobile) so a left alignment set
 * in the editor cannot pull the H2 to the left. One-off, versioned and
 * idempotent like smile_intro2_fix_2560(): backup in post meta
 * _smile_voices2_previous_elementor, log smile_voices2_fix_log, stamp
 * smile_voices2_fix. Missing ids are logged and skipped. Filter
 * smile_voices2_fix (return false) switches it off.
 * ---------------------------------------------------------------------- */

/**
 * Apply the 2.56.1 alignment to an Elementor tree (by reference).
 *
 * @param array $nodes Elementor elements.
 * @param array $log   Log (by reference).
 * @return bool True when something changed.
 */
function smile_voices2_2561_apply( array &$nodes, array &$log ) {
	$targets = array( 'ce5f826', '348e58f', 'dc68d82' );
	$changed = false;
	foreach ( $nodes as &$node ) {
		if ( ! is_array( $node ) ) {
			continue;
		}
		$id = isset( $node['id'] ) ? (string) $node['id'] : '';
		if ( in_array( $id, $targets, true ) ) {
			$log['found'][] = $id;
			if ( ! isset( $node['settings'] ) || ! is_array( $node['settings'] ) ) {
				$node['settings'] = array();
			}
			foreach ( array( 'align', 'align_tablet', 'align_mobile' ) as $key ) {
				$current = isset( $node['settings'][ $key ] ) ? (string) $node['settings'][ $key ] : '';
				// Desktop is always set; tablet/mobile only when an editor value overrides it.
				if ( 'align' === $key ? 'center' !== $current : ( '' !== $current && 'center' !== $current ) ) {
					$node['settings'][ $key ] = 'center';
					$changed                  = true;
				}
			}
		}
		if ( ! empty( $node['elements'] ) && is_array( $node['elements'] ) && smile_voices2_2561_apply( $node['elements'], $log ) ) {
			$changed = true;
		}
	}
	unset( $node );
	return $changed;
}

/**
 * Run once per stamp for an administrator.
 */
function smile_voices2_fix_2561() {
	$stamp = '2.56.1';
	if ( get_option( 'smile_voices2_fix' ) === $stamp || ! current_user_can( 'manage_options' ) || ! apply_filters( 'smile_voices2_fix', true ) ) {
		return;
	}
	$log     = array( 'found' => array(), 'missing' => array(), 'home' => '' );
	$home_id = (int) get_option( 'page_on_front' );
	$raw     = $home_id ? (string) get_post_meta( $home_id, '_elementor_data', true ) : '';
	$tree    = $raw ? json_decode( $raw, true ) : null;
	if ( ! is_array( $tree ) ) {
		$log['home'] = 'skipped: no Elementor data on the front page';
	} elseif ( false === strpos( $raw, '4f56137' ) ) {
		$log['home'] = 'skipped: section 4f56137 not found';
	} else {
		$changed        = smile_voices2_2561_apply( $tree, $log );
		$log['found']   = array_values( array_unique( $log['found'] ) );
		$log['missing'] = array_values( array_diff( array( 'ce5f826', '348e58f', 'dc68d82' ), $log['found'] ) );
		if ( $changed ) {
			$new = wp_json_encode( $tree );
			if ( $new && null !== json_decode( $new ) ) {
				update_post_meta( $home_id, '_smile_voices2_previous_elementor', wp_slash( $raw ) );
				update_post_meta( $home_id, '_elementor_data', wp_slash( $new ) );
				delete_post_meta( $home_id, '_elementor_css' );
				$log['home'] = 'updated';
				if ( class_exists( '\Elementor\Plugin' ) ) {
					\Elementor\Plugin::$instance->files_manager->clear_cache();
				}
				if ( function_exists( 'wp_cache_clear_cache' ) ) {
					wp_cache_clear_cache();
				}
			} else {
				$log['home'] = 'skipped: could not encode the new data';
			}
		} else {
			$log['home'] = 'unchanged: already centred or widgets missing';
		}
	}
	update_option( 'smile_voices2_fix', $stamp, false );
	update_option( 'smile_voices2_fix_log', array( 'time' => time(), 'log' => $log ), false );
}
add_action( 'admin_init', 'smile_voices2_fix_2561', 46 );



/* -------------------------------------------------------------------------
 * 2.56.2: remove the unconfirmed founding year "since 2009" from two places
 * the setup wizard wrote into the live database (the founding date is not
 * confirmed; the Home intro already says "For many years" since 2.56.1):
 *   1. About Us (page about-us) fallback content: "Since 2009, Smile has grown
 *      ..." -> "For many years, Smile has grown ..." in post_content and, if it
 *      is there, in any Elementor text of the page.
 *   2. Our Impact (page our-impact) meta description in Rank Math
 *      (rank_math_description) and the old SEOPress key (_seopress_titles_desc):
 *      replaced ONLY when the stored value still equals the old theme text, so a
 *      hand-typed description is never touched.
 * One-off, versioned and idempotent like smile_voices2_fix_2561(): runs once
 * per stamp for an administrator (option smile_since2009_fix = 2.56.2), backs
 * up every value it changes in post meta _smile_since2009_previous (array of
 * field => old value), logs to option smile_since2009_fix_log, and skips
 * missing pages or values that were already changed. Filter smile_since2009_fix
 * (return false) switches it off.
 * ---------------------------------------------------------------------- */

/**
 * Old and new wording for the 2.56.2 founding-year fix.
 *
 * @return array
 */
function smile_since2009_2562_pairs() {
	return array(
		'about'  => array(
			'Since 2009, Smile has grown from one woman’s commitment to her neighbours into a children’s home serving orphaned and vulnerable children in Soweto, Kayole.',
			'For many years, Smile has grown from one woman’s commitment to her neighbours into a children’s home serving orphaned and vulnerable children in Soweto, Kayole.',
		),
		'impact' => array(
			'How Smile Community Centre has grown since 2009 and what support makes possible for orphaned and vulnerable children in Soweto, Kayole, Nairobi.',
			'How Smile Community Centre has grown over the years and what support makes possible for orphaned and vulnerable children in Soweto, Kayole, Nairobi.',
		),
	);
}

/**
 * Replace a sentence in every string of an Elementor tree (by reference).
 *
 * @param mixed  $node Elementor data.
 * @param string $old  Old text.
 * @param string $new  New text.
 * @return bool True when something changed.
 */
function smile_since2009_2562_tree( &$node, $old, $new ) {
	$changed = false;
	if ( is_string( $node ) ) {
		if ( false !== strpos( $node, $old ) ) {
			$node    = str_replace( $old, $new, $node );
			$changed = true;
		}
		return $changed;
	}
	if ( is_array( $node ) ) {
		foreach ( $node as &$child ) {
			if ( smile_since2009_2562_tree( $child, $old, $new ) ) {
				$changed = true;
			}
		}
		unset( $child );
	}
	return $changed;
}

/**
 * Keep a backup of a value before it is changed (first backup wins).
 *
 * @param int    $id    Post ID.
 * @param string $field Field name.
 * @param string $value Old value.
 */
function smile_since2009_2562_backup( $id, $field, $value ) {
	$backup = get_post_meta( $id, '_smile_since2009_previous', true );
	$backup = is_array( $backup ) ? $backup : array();
	if ( ! array_key_exists( $field, $backup ) ) {
		$backup[ $field ] = $value;
		update_post_meta( $id, '_smile_since2009_previous', wp_slash( $backup ) );
	}
}

/**
 * Run once per stamp for an administrator.
 */
function smile_since2009_fix_2562() {
	$stamp = '2.56.2';
	if ( get_option( 'smile_since2009_fix' ) === $stamp || ! current_user_can( 'manage_options' ) || ! apply_filters( 'smile_since2009_fix', true ) ) {
		return;
	}
	$pairs = smile_since2009_2562_pairs();
	$log   = array();

	// 1. About Us fallback content (and Elementor text, if the sentence was copied there).
	$about = get_page_by_path( 'about-us' );
	if ( ! $about ) {
		$log['about'] = 'skipped: page about-us not found';
	} else {
		$done = array();
		if ( false !== strpos( (string) $about->post_content, $pairs['about'][0] ) ) {
			smile_since2009_2562_backup( $about->ID, 'post_content', (string) $about->post_content );
			$res = wp_update_post(
				wp_slash(
					array(
						'ID'           => $about->ID,
						'post_content' => str_replace( $pairs['about'][0], $pairs['about'][1], (string) $about->post_content ),
					)
				),
				true
			);
			$done[] = is_wp_error( $res ) ? 'post_content failed: ' . $res->get_error_message() : 'post_content updated';
		}
		$raw  = (string) get_post_meta( $about->ID, '_elementor_data', true );
		$tree = $raw ? json_decode( $raw, true ) : null;
		if ( is_array( $tree ) && smile_since2009_2562_tree( $tree, $pairs['about'][0], $pairs['about'][1] ) ) {
			$new = wp_json_encode( $tree );
			if ( $new && null !== json_decode( $new ) ) {
				smile_since2009_2562_backup( $about->ID, '_elementor_data', $raw );
				update_post_meta( $about->ID, '_elementor_data', wp_slash( $new ) );
				delete_post_meta( $about->ID, '_elementor_css' );
				$done[] = '_elementor_data updated';
			} else {
				$done[] = '_elementor_data skipped: could not encode the new data';
			}
		}
		$log['about'] = $done ? implode( '; ', $done ) : 'unchanged: old sentence not present';
	}

	// 2. Our Impact meta description, only where it still equals the old theme text.
	$impact = get_page_by_path( 'our-impact' );
	if ( ! $impact ) {
		$log['impact'] = 'skipped: page our-impact not found';
	} else {
		$done = array();
		foreach ( array( 'rank_math_description', '_seopress_titles_desc' ) as $key ) {
			$current = (string) get_post_meta( $impact->ID, $key, true );
			if ( $current === $pairs['impact'][0] ) {
				smile_since2009_2562_backup( $impact->ID, $key, $current );
				update_post_meta( $impact->ID, $key, $pairs['impact'][1] );
				$done[] = $key . ' updated';
			} else {
				$done[] = $key . ' unchanged (' . ( '' === $current ? 'empty' : 'different value' ) . ')';
			}
		}
		$log['impact'] = implode( '; ', $done );
	}

	if ( ( false !== strpos( wp_json_encode( $log ), 'updated' ) ) ) {
		if ( class_exists( '\Elementor\Plugin' ) ) {
			\Elementor\Plugin::$instance->files_manager->clear_cache();
		}
		if ( function_exists( 'wp_cache_clear_cache' ) ) {
			wp_cache_clear_cache();
		}
	}
	update_option( 'smile_since2009_fix', $stamp, false );
	update_option( 'smile_since2009_fix_log', array( 'time' => time(), 'log' => $log ), false );
}
add_action( 'admin_init', 'smile_since2009_fix_2562', 47 );


/**
 * 2.62.0: drop cap only where it reads well.
 * Desktop QA (15 Dec 2026) found the big first letter on "(5 minutes read)" lines, on "Featured Photo :" captions
 * and on the Privacy Policy. The drop cap is now opt-in: on single posts only, the first of the first three
 * paragraphs that starts with a letter and has at least 120 characters gets class "smile-dropcap".
 */
function smile_mark_dropcap_paragraph( $content ) {
	if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() || false !== strpos( $content, 'smile-dropcap' ) ) {
		return $content;
	}
	if ( ! preg_match_all( '#<p(\s[^>]*)?>(.*?)</p>#is', $content, $m, PREG_OFFSET_CAPTURE ) ) {
		return $content;
	}
	$checked = 0;
	foreach ( $m[0] as $i => $whole ) {
		if ( ++$checked > 3 ) {
			break;
		}
		$text = trim( html_entity_decode( wp_strip_all_tags( $m[2][ $i ][0] ), ENT_QUOTES, 'UTF-8' ) );
		if ( mb_strlen( $text ) < 120 || ! preg_match( '/^\p{L}/u', $text ) ) {
			continue;
		}
		$attrs = isset( $m[1][ $i ][0] ) ? $m[1][ $i ][0] : '';
		if ( preg_match( '/\sclass\s*=\s*"([^"]*)"/i', $attrs ) ) {
			$new_attrs = preg_replace( '/\sclass\s*=\s*"([^"]*)"/i', ' class="$1 smile-dropcap"', $attrs, 1 );
		} else {
			$new_attrs = $attrs . ' class="smile-dropcap"';
		}
		$new_open = '<p' . $new_attrs . '>';
		$old_open_len = strlen( '<p' . $attrs . '>' );
		return substr_replace( $content, $new_open, $whole[1], $old_open_len );
	}
	return $content;
}
add_filter( 'the_content', 'smile_mark_dropcap_paragraph', 30 );


/* -------------------------------------------------------------------------
 * 2.65.1: feeding programme wording (reported by Peter Wafula, 27 Dec 2026).
 * AI assistants (Meta AI on WhatsApp) were telling families that Smile runs
 * "community feeding" for families and to call or WhatsApp the centre for
 * food. The facts: the feeding programme is for children, it is seasonal and
 * a feeding day only happens when donors fund it; there is no daily, walk-in
 * or on-request food service. The old sentences live in the database
 * (Elementor data written by the setup wizard), so they are replaced at
 * output time on every page; nothing in the database is changed and the
 * filter can be switched off with add_filter( 'smile_feeding_wording', '__return_false' ).
 * demo/*.json, inc/elementor/registry.php and the PHP sections carry the same
 * new wording at source.
 * ---------------------------------------------------------------------- */

/**
 * Old sentence => new sentence.
 *
 * @return array
 */
function smile_feeding_2651_pairs() {
	return array(
		'Support nutritious daily meals for children in our home and community feeding when resources allow.' => 'Support nutritious daily meals for children in our home and seasonal feeding days for children when donors make them possible.',
		'through counselling, health referrals and community feeding.' => 'through counselling and health referrals, with seasonal feeding days for children when donors make them possible.',
		'and community outreach support widows, single parents and neighbours in need.' => 'reaches children on seasonal, donor-funded feeding days, and community outreach supports widows, single parents and neighbours in need.',
		'Through community feeding and outreach we also support women, children, widows and single parents in the surrounding neighbourhood who struggle to afford food or clothing.' => 'Through seasonal feeding days for children and community outreach, we also reach children and families in the surrounding neighbourhood when donors make it possible.',
		'Daily meals at home and a seasonal community feeding programme.' => 'Daily meals at home and seasonal feeding days for children.',
		'Food support for widows and single parents, and donated clothes for neighbours in need.' => 'Donated clothes for widows, single parents and neighbours in need, when items are given.',
		'We feed the children in our home every day and run a community feeding programme in Soweto and Kayole.' => 'We feed the children in our home every day, and hold seasonal feeding days for children in Soweto and Kayole when donors make them possible.',
		'It mainly reaches women and children who cannot afford a meal, and it involves other children’s homes in Kayole, Donholm and Soweto.' => 'It is for children, and it involves other children’s homes in Kayole, Donholm and Soweto.',
		'When enough food is donated, families come to our office for a meal and receive cereals or flour to take home.' => 'A feeding day happens only when donors give enough food and funds. It is not a daily, walk-in or on-request food service, and we are not able to give out food to callers or by WhatsApp.',
		'Outside it, a seasonal community feeding programme reaches women and children in Soweto and Kayole who cannot afford a meal, working alongside other children’s homes in Kayole, Donholm and Soweto.' => 'Outside it, seasonal feeding days reach children in Soweto and Kayole, working alongside other children’s homes in Kayole, Donholm and Soweto.',
		'When well-wishers donate enough food, families come to our office for a meal and take cereals or flour home.' => 'Feeding days happen only when well-wishers donate enough food and funds; there is no daily or walk-in food service at our office.',
		'Photographs from community feeding days are in our' => 'Photographs from children’s feeding days are in our',
		'The seasonal community feeding programme mainly reaches women and children in Soweto and Kayole who cannot afford a meal, and it involves other children’s homes in Kayole, Donholm and Soweto.' => 'The seasonal community feeding programme is for children in Soweto and Kayole, and it involves other children’s homes in Kayole, Donholm and Soweto.',
		'Families receive a meal and, when food allows, cereals or flour to take home.' => 'It runs only on feeding days that donors fund; it is not a walk-in or on-request food service.',
		'Children reached by community feeding' => 'Children reached on feeding days',
		'children reached by community feeding' => 'children reached on seasonal feeding days',
		'It cares for children who live in the home and runs community programmes for families in Soweto and Kayole, including seasonal community feeding and links to schools and health facilities.' => 'It cares for children who live in the home, holds seasonal feeding days for children in Soweto and Kayole when donors fund them, and links children to schools and health facilities. It does not run a daily or walk-in food service.',
		'It also supports families in Soweto and Kayole through community feeding and referrals to schools and health facilities.' => 'It also holds seasonal feeding days for children in Soweto and Kayole when donors fund them, and refers children to schools and health facilities.',
		'support daily meals for the children and community feeding days.' => 'support daily meals for the children and seasonal feeding days for children.',
		'Smile also runs a seasonal community feeding programme in Soweto and Kayole when enough food is donated, mainly reaching women and children who cannot afford a meal.' => 'Smile also holds seasonal feeding days for children in Soweto and Kayole, only when donors fund them. It is not a daily, walk-in or on-request food service.',
		'cooking essentials for daily meals and community feeding days.' => 'cooking essentials for daily meals and seasonal feeding days for children.',
		'Beyond residential care, homes like Smile support families through community feeding, food support for widows and single parents, links to schools and health facilities, and safe return of children to capable relatives.' => 'Beyond residential care, homes like Smile hold seasonal feeding days for children when donors fund them, link children to schools and health facilities, and help children return safely to capable relatives. Smile does not run a regular food distribution for families.',
		'meals every day, plus community feeding days when food is donated (' => 'meals every day for the children in the home, plus seasonal feeding days for children when donors fund them (',
		'Daily meals at Smile Community Centre and community feeding days in Soweto and Kayole, Nairobi.' => 'Daily meals at Smile Community Centre and seasonal, donor-funded feeding days for children in Soweto and Kayole, Nairobi.',
		'Daily meals for the children in our home and community feeding in Soweto and Kayole when food is donated.' => 'Daily meals for the children in our home, and seasonal feeding days for children in Soweto and Kayole when donors make them possible.',
		'Smile Community Centre feeds the children in its home every day and runs a community feeding programme in Soweto and Kayole, Nairobi, when enough food is donated.' => 'Smile Community Centre feeds the children in its home every day and holds seasonal feeding days for children in Soweto and Kayole, Nairobi, only when donors fund them; it is not a walk-in food service.',
		'The programme runs seasonally with the support of well-wishers and mainly reaches women and children who cannot afford a meal, working alongside other children\'s homes in Kayole, Donholm and Soweto.' => 'The programme is for children and runs seasonally with the support of well-wishers, working alongside other children\'s homes in Kayole, Donholm and Soweto.',
		'When enough food is donated, families come to the centre for a meal and receive cereals or flour to take home.' => 'A feeding day happens only when donors give enough food and funds. The centre cannot give out food on request, by phone or by WhatsApp.',
		' Smile also gives food support to widows and single parents.' => '',
		'Daily meals at home, and community feeding for more than 300 children.' => 'Daily meals at home, and seasonal feeding days for children when donors make them possible.',
		'Food support for widows, single parents and neighbouring families.' => 'Outreach to widows, single parents and neighbouring families.',
		'and the community feeding programme in Soweto and Kayole reaches more than 300 children when enough food is donated.' => 'and seasonal feeding days for children in Soweto and Kayole have reached more than 300 children when donors funded them. It is not a walk-in food service.',
		'the community feeding programme reaches more than 300' => 'a donor-funded feeding day reaches more than 300',
		'Feeding, education and health support where the need is greatest.' => 'Seasonal feeding days for children, education and health support, as donors allow.',
		'community feeding days, outreach to widows and single parents' => 'seasonal feeding days for children, outreach to widows and single parents',
		'see how community feeding works on our' => 'see how our seasonal feeding days for children work on our',
		'supports widows and single parents in the neighbourhood through community feeding and outreach.' => 'reaches children in the neighbourhood through seasonal feeding days and supports widows and single parents through outreach.',
		'such as food for a community feeding day' => 'such as food for a children’s feeding day',
		'We also organise feeding support for vulnerable children and community members in Soweto, Kayole and nearby areas when donations make it possible.' => 'We also hold seasonal feeding days for vulnerable children in Soweto, Kayole and nearby areas, only when donors make them possible. This is not a walk-in or on-request food service.',
		'Daily meals and community feeding when resources allow' => 'Daily meals for children in the home; seasonal feeding days for children only when donors fund them (not a walk-in or on-request food service)',
	);
}

/**
 * Replace the old feeding wording in rendered HTML (straight, curly and
 * entity-encoded apostrophes).
 *
 * @param string $html Rendered HTML.
 * @return string
 */
function smile_feeding_2651_filter( $html ) {
	static $map = null;
	if ( ! is_string( $html ) || '' === $html || false === stripos( $html, 'feed' ) && false === stripos( $html, 'widows' ) && false === stripos( $html, 'famil' ) ) {
		return $html;
	}
	if ( ! apply_filters( 'smile_feeding_wording', true ) ) {
		return $html;
	}
	if ( null === $map ) {
		$map = array();
		foreach ( smile_feeding_2651_pairs() as $old => $new ) {
			$map[ $old ] = $new;
			foreach ( array( '&#8217;', '&rsquo;', '\'', '&#039;' ) as $apos ) {
				$map[ str_replace( '’', $apos, $old ) ] = str_replace( '’', $apos, $new );
			}
			foreach ( array( '&#039;', '&#39;', '&#x27;', '&#8217;', '’' ) as $apos ) {
				$map[ str_replace( '\'', $apos, $old ) ] = str_replace( '\'', $apos, $new );
			}
		}
	}
	return strtr( $html, $map );
}
add_filter( 'elementor/widget/render_content', 'smile_feeding_2651_filter', 40 );
add_filter( 'elementor/frontend/the_content', 'smile_feeding_2651_filter', 40 );
add_filter( 'the_content', 'smile_feeding_2651_filter', 40 );
add_filter( 'the_excerpt', 'smile_feeding_2651_filter', 40 );
