<?php
/**
 * Spam guard for the public enquiry forms.
 *
 * Works on top of the nonce, honeypot, signed fill time and per-IP rate limits
 * in forms.php. Those stop simple bots, but the December 2026 wave (fake "Visit
 * request" messages with share.google links, HTML-escaped text such as "&lt;",
 * "prize" / "your account" phrases and fake US numbers) came from bots that load
 * the page, keep the nonce and wait before posting. This file adds:
 *
 *   1. Content scoring: links and link shorteners in free-text fields, HTML or
 *      entity junk, scam phrases, links or digits in the name, disposable email
 *      domains, mostly Cyrillic/CJK text, no sign of a real browser interaction,
 *      and senders staff already marked as spam.
 *   2. Duplicate suppression: the same email + form + message within 24 hours.
 *   3. Optional Cloudflare Turnstile check (free, no puzzles for most people).
 *      Switch it on by adding SMILE_TURNSTILE_SITE_KEY and
 *      SMILE_TURNSTILE_SECRET_KEY to wp-config.php. Keys never go in this repo.
 *
 * Nothing is thrown away. A message that scores at or above the threshold is
 * kept in Enquiries > Spam (private, no email is sent) and the sender sees the
 * normal thank-you, so bots learn nothing. Staff can release a genuine message
 * with "Not spam" (the notification email is sent then), or mark a missed one as
 * spam (its sender is remembered). Held spam is deleted after 30 days.
 *
 * Tuning filters:
 *   smile_spam_threshold        (int, default 5)
 *   smile_spam_score            (array $result, string $type, array $values)
 *   smile_spam_phrases          (array of regex fragments)
 *   smile_spam_retention_days   (int, default 30)
 *   smile_turnstile_enabled     (bool)
 *
 * @package SmileCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Score at or above which a message is held as spam.
 *
 * @return int
 */
function smile_core_spam_threshold() {
	return max( 1, (int) apply_filters( 'smile_spam_threshold', 5 ) );
}

/**
 * Fields that may legitimately hold a link, per form type.
 *
 * @param string $type Form type.
 * @return string[]
 */
function smile_core_spam_link_fields( $type ) {
	$map = array(
		'careers' => array( 'cv_link' ),
		'removal' => array( 'page_url', 'message' ),
	);
	return isset( $map[ $type ] ) ? $map[ $type ] : array();
}

/**
 * Scam and marketing phrases (case-insensitive regex fragments).
 *
 * @return string[]
 */
function smile_core_spam_phrases() {
	$phrases = array(
		'\bprize\b', '\bwinners?\b', 'congratulation', '\blottery\b', '\bjackpot\b', 'claim (?:your|the|now)',
		'\bcrypto', '\bbitcoin\b', '\bbtc\b', '\busdt\b', '\bforex\b', '\bairdrop\b', 'investment opportunit',
		'your account', 'verify your', '\bwallet\b', '\bpayout\b', '\bwithdraw', '\bcasino\b', '\bbetting\b',
		'\bloan offer', '\bseo\b', '\bbacklinks?\b', 'guest post', 'first page of google', 'web ?design services',
		'top priority', 'act now', 'limited time', 'click (?:here|the link|below)', 'unsubscribe', '\bviagra\b',
		'\bcbd\b', '\bdating\b', '\btelegram\b', 'valuable (?:prize|reward|gift)', 'special class', 'new routes',
		'gift ?card', 'cash ?app', 'make money', 'earn \$', 'work from home', 'save this',
		// 1.8.1: wording of the share.google visit-form spam seen on 28 Dec 2026, and QA probes.
		'won an? (?:reward|prize|gift)', 'you(?:.ve| have) (?:won|been selected)', 'special chance', 'thrilling news', 'arranged a goodie', 'possess access', 'holding a valuable', 'automated delivery test',
	);
	return (array) apply_filters( 'smile_spam_phrases', $phrases );
}

/**
 * Disposable / throwaway email domains.
 *
 * @return string[]
 */
function smile_core_spam_disposable_domains() {
	return (array) apply_filters(
		'smile_spam_disposable_domains',
		array( 'mailinator.com', 'guerrillamail.com', 'guerrillamail.net', 'sharklasers.com', '10minutemail.com', 'temp-mail.org', 'tempmail.com', 'yopmail.com', 'trashmail.com', 'getnada.com', 'dispostable.com', 'maildrop.cc', 'fakeinbox.com', 'throwawaymail.com', 'mohmal.com', 'emailondeck.com', 'mintemail.com', 'spamgourmet.com', 'tempail.com', 'moakt.com' )
	);
}

/**
 * Score a submission. Higher means more likely spam.
 *
 * @param string $type   Form type.
 * @param array  $values Sanitised values (field key => value).
 * @param array  $meta   Extra signals: 'js' (bool) real browser interaction seen.
 * @return array { score: int, reasons: string[] }
 */
function smile_core_spam_score( $type, $values, $meta = array() ) {
	$score   = 0;
	$reasons = array();
	$fields  = smile_core_form_fields( $type );
	$allowed = smile_core_spam_link_fields( $type );

	// Free text the sender typed (not email, not fields meant for links).
	$text = '';
	foreach ( $fields as $key => $def ) {
		if ( in_array( $def[1], array( 'email', 'checkbox', 'select', 'date', 'url' ), true ) || in_array( $key, $allowed, true ) ) {
			continue;
		}
		$text .= ' ' . ( isset( $values[ $key ] ) ? (string) $values[ $key ] : '' );
	}
	$all = $text;
	foreach ( $allowed as $key ) {
		$all .= ' ' . ( isset( $values[ $key ] ) ? (string) $values[ $key ] : '' );
	}

	// 1. Links where no link is expected.
	$link_re = '~(?:https?://|www\.|\b[a-z0-9-]{2,}\.(?:com|net|org|info|biz|xyz|top|ru|cn|io|ly|site|online|shop|click|link|live|me|co|us|app|page|store|club|icu|cc|tk)(?:/|\b))~i';
	$links   = preg_match_all( $link_re, $text );
	if ( $links ) {
		$score    += 3; // One plain link alone never holds a message.
		$reasons[] = 'link in a field that does not need one';
		if ( $links > 1 ) {
			$score    += 2;
			$reasons[] = 'several links';
		}
	}

	// 2. Link shorteners and redirect hosts (anywhere, including link fields).
	if ( preg_match( '~\b(?:share\.google|bit\.ly|tinyurl\.com|goo\.gl|t\.co|t\.me|cutt\.ly|rebrand\.ly|is\.gd|ow\.ly|buff\.ly|shorturl\.at|rb\.gy|tiny\.cc|s\.id|telegra\.ph|linktr\.ee|qrco\.de)/~i', $all ) ) {
		$score    += 4;
		$reasons[] = 'link shortener';
	}

	// 3. HTML tags, BBCode or escaped entities typed into plain text.
	if ( preg_match( '~&(?:lt|gt|amp|quot|nbsp|#0*39|#x?[0-9a-f]{2,5});|<\s*/?\s*(?:a|script|iframe|img|div|span)\b|\[/?(?:url|link)[=\]]~i', $all ) ) {
		$score    += 3;
		$reasons[] = 'HTML or escaped code in the text';
	}

	// 4. Scam / marketing phrases.
	$hits = array();
	foreach ( smile_core_spam_phrases() as $p ) {
		if ( preg_match( '~' . $p . '~iu', $text ) ) {
			$hits[] = $p;
		}
	}
	if ( $hits ) {
		$score    += min( 6, 2 * count( $hits ) );
		$reasons[] = 'scam or marketing wording (' . count( $hits ) . ')';
	}

	// 5. Name looks machine-made.
	$name = isset( $values['name'] ) ? (string) $values['name'] : '';
	if ( '' !== $name && preg_match( '~(?:https?:|www\.|@|\d{2,})~i', $name ) ) {
		$score    += 3;
		$reasons[] = 'link, email or numbers in the name';
	}

	// 6. Mostly Cyrillic / CJK text on an English-language Kenyan site.
	$letters = preg_match_all( '/\p{L}/u', $text );
	$foreign = preg_match_all( '/[\p{Cyrillic}\p{Han}\p{Hangul}\p{Hiragana}\p{Katakana}]/u', $text );
	if ( $letters > 20 && $foreign / max( 1, $letters ) > 0.3 ) {
		$score    += 2;
		$reasons[] = 'mostly Cyrillic or East Asian script';
	}

	// 7. Throwaway email address.
	$email  = isset( $values['email'] ) ? strtolower( (string) $values['email'] ) : '';
	$domain = $email && false !== strpos( $email, '@' ) ? substr( strrchr( $email, '@' ), 1 ) : '';
	if ( $domain && in_array( $domain, smile_core_spam_disposable_domains(), true ) ) {
		$score    += 3;
		$reasons[] = 'disposable email address';
	}

	// 8. Sender already marked as spam by staff.
	if ( $email && in_array( $email, smile_core_spam_blocked_senders(), true ) ) {
		$score    += 5;
		$reasons[] = 'sender previously marked as spam';
	}

	// 9. No keyboard, mouse or touch seen in the browser (plain HTTP bots).
	if ( empty( $meta['js'] ) ) {
		$score    += 2;
		$reasons[] = 'no browser interaction detected';
	}

	// 10. Very large groups on the visit form are rare but possible (schools, churches): weak signal.
	if ( 'visit' === $type && isset( $values['group_size'] ) && (int) $values['group_size'] > 50 ) {
		$score    += 1;
		$reasons[] = 'unusually large group';
	}

	$result = array( 'score' => $score, 'reasons' => $reasons );
	return (array) apply_filters( 'smile_spam_score', $result, $type, $values );
}

/**
 * Has the same sender sent the same message to the same form in the last 24 hours?
 * Records the message so the next identical one is caught.
 *
 * @param string $type   Form type.
 * @param array  $values Values.
 * @return bool
 */
function smile_core_spam_is_duplicate( $type, $values ) {
	$email = isset( $values['email'] ) ? strtolower( trim( (string) $values['email'] ) ) : '';
	$msg   = isset( $values['message'] ) ? strtolower( preg_replace( '/\s+/', ' ', trim( (string) $values['message'] ) ) ) : '';
	$key   = 'smile_dup_' . substr( hash( 'sha256', $type . '|' . $email . '|' . $msg ), 0, 32 );
	if ( get_transient( $key ) ) {
		return true;
	}
	set_transient( $key, 1, DAY_IN_SECONDS );
	return false;
}

/**
 * Senders staff have marked as spam (lower-case emails, newest last, max 500).
 *
 * @return string[]
 */
function smile_core_spam_blocked_senders() {
	$list = get_option( 'smile_spam_blocked_senders', array() );
	return is_array( $list ) ? $list : array();
}

/**
 * Add or remove a sender from the blocked list.
 *
 * @param string $email Email.
 * @param bool   $block True to block, false to unblock.
 */
function smile_core_spam_set_sender( $email, $block ) {
	$email = strtolower( trim( (string) $email ) );
	if ( ! is_email( $email ) ) {
		return;
	}
	$list = array_values( array_diff( smile_core_spam_blocked_senders(), array( $email ) ) );
	if ( $block ) {
		$list[] = $email;
		$list   = array_slice( $list, -500 );
	}
	update_option( 'smile_spam_blocked_senders', $list, false );
}

/**
 * Count blocked attempts per day for the Spam screen (kept 30 days).
 *
 * @param string $layer honeypot|too_fast|expired|turnstile|scored|duplicate.
 */
function smile_core_spam_count( $layer ) {
	$stats = get_option( 'smile_spam_stats', array() );
	$stats = is_array( $stats ) ? $stats : array();
	$day   = gmdate( 'Y-m-d' );
	if ( ! isset( $stats[ $day ] ) ) {
		$stats[ $day ] = array();
	}
	$stats[ $day ][ $layer ] = isset( $stats[ $day ][ $layer ] ) ? (int) $stats[ $day ][ $layer ] + 1 : 1;
	krsort( $stats );
	$stats = array_slice( $stats, 0, 30, true );
	update_option( 'smile_spam_stats', $stats, false );
}

/**
 * Totals per layer over the last 30 days.
 *
 * @return array layer => count
 */
function smile_core_spam_totals() {
	$stats  = get_option( 'smile_spam_stats', array() );
	$totals = array();
	if ( is_array( $stats ) ) {
		foreach ( $stats as $day ) {
			foreach ( (array) $day as $layer => $n ) {
				$totals[ $layer ] = ( isset( $totals[ $layer ] ) ? $totals[ $layer ] : 0 ) + (int) $n;
			}
		}
	}
	return $totals;
}

/* -------------------------------------------------------------------------
 * Browser-interaction proof
 * ---------------------------------------------------------------------- */

/**
 * Expected value of the hidden smile_js field for a form timestamp.
 *
 * @param string $ts_field The signed smile_ts value printed in the form.
 * @return string
 */
function smile_core_spam_js_token( $ts_field ) {
	return substr( hash_hmac( 'sha256', 'js|' . $ts_field, wp_salt( 'nonce' ) ), 0, 16 );
}

/**
 * Hidden field + tiny inline script: the value is only filled in after a real
 * key press, click, touch or focus inside the form, and it is stored reversed
 * in the page so a scraper that copies attributes does not get it right.
 *
 * @param string $ts_field Signed timestamp.
 * @param string $uid      Form wrapper id.
 * @return string HTML.
 */
function smile_core_spam_js_field( $ts_field, $uid ) {
	$token = strrev( smile_core_spam_js_token( $ts_field ) );
	$id    = esc_attr( $uid . '-js' );
	$out   = '<input type="hidden" name="smile_js" id="' . $id . '" value="" data-k="' . esc_attr( $token ) . '" />';
	$out  .= '<script>(function(){var i=document.getElementById(' . wp_json_encode( $uid . '-js' ) . ');if(!i){return;}var f=i.form;function s(){if(!i.value){i.value=i.getAttribute("data-k").split("").reverse().join("");}}["keydown","pointerdown","touchstart","focusin"].forEach(function(e){f.addEventListener(e,s,{once:true,passive:true});});})();</script>';
	return $out;
}

/**
 * Did the posted form carry a valid interaction token?
 *
 * @param string $ts_field Signed timestamp as posted.
 * @return bool
 */
function smile_core_spam_js_ok( $ts_field ) {
	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce checked in smile_core_form_submit().
	$posted = isset( $_POST['smile_js'] ) ? sanitize_text_field( wp_unslash( $_POST['smile_js'] ) ) : '';
	return '' !== $posted && hash_equals( smile_core_spam_js_token( $ts_field ), $posted );
}

/* -------------------------------------------------------------------------
 * Cloudflare Turnstile (optional)
 * ---------------------------------------------------------------------- */

/**
 * Is Turnstile switched on (both keys present in wp-config.php)?
 *
 * @return bool
 */
function smile_core_turnstile_enabled() {
	$on = defined( 'SMILE_TURNSTILE_SITE_KEY' ) && defined( 'SMILE_TURNSTILE_SECRET_KEY' ) && SMILE_TURNSTILE_SITE_KEY && SMILE_TURNSTILE_SECRET_KEY;
	return (bool) apply_filters( 'smile_turnstile_enabled', $on );
}

/**
 * Widget markup. "interaction-only" keeps it invisible unless Cloudflare needs
 * the visitor to tick a box. The script is printed once per page, only on
 * pages that show a form, so other pages keep their speed scores.
 *
 * @param string $type Form type.
 * @return string HTML.
 */
function smile_core_turnstile_widget( $type ) {
	if ( ! smile_core_turnstile_enabled() ) {
		return '';
	}
	static $script_printed = false;
	$out = '<div class="smile-form__field smile-form__turnstile"><div class="cf-turnstile" data-sitekey="' . esc_attr( SMILE_TURNSTILE_SITE_KEY ) . '" data-action="' . esc_attr( 'smile_' . $type ) . '" data-appearance="interaction-only" data-size="flexible" data-theme="light"></div></div>';
	if ( ! $script_printed ) {
		$out           .= '<script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>'; // phpcs:ignore WordPress.WP.EnqueuedResources.NonEnqueuedScript -- loaded only where a form is shown.
		$script_printed = true;
	}
	return $out;
}

/**
 * Verify the Turnstile token server-side.
 *
 * @param string $type Form type.
 * @return string 'ok', 'fail' (missing/invalid token) or 'unavailable' (Cloudflare not reachable).
 */
function smile_core_turnstile_verify( $type ) {
	if ( ! smile_core_turnstile_enabled() ) {
		return 'ok';
	}
	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce checked in smile_core_form_submit().
	$token = isset( $_POST['cf-turnstile-response'] ) ? sanitize_text_field( wp_unslash( $_POST['cf-turnstile-response'] ) ) : '';
	if ( '' === $token || strlen( $token ) > 2048 ) {
		return 'fail';
	}
	$res = wp_remote_post(
		'https://challenges.cloudflare.com/turnstile/v0/siteverify',
		array(
			'timeout' => 8,
			'body'    => array(
				'secret'   => SMILE_TURNSTILE_SECRET_KEY,
				'response' => $token,
				'remoteip' => smile_core_client_ip(),
			),
		)
	);
	if ( is_wp_error( $res ) || 200 !== (int) wp_remote_retrieve_response_code( $res ) ) {
		return 'unavailable';
	}
	$data = json_decode( wp_remote_retrieve_body( $res ), true );
	if ( empty( $data['success'] ) ) {
		return 'fail';
	}
	$host = wp_parse_url( home_url(), PHP_URL_HOST );
	if ( ! empty( $data['hostname'] ) && $host && strtolower( $data['hostname'] ) !== strtolower( $host ) ) {
		return 'fail';
	}
	if ( ! empty( $data['action'] ) && 'smile_' . $type !== $data['action'] ) {
		return 'fail';
	}
	return 'ok';
}
