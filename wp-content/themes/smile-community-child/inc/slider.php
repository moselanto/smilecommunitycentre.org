<?php
/**
 * Home page hero slider: [smile_hero_slider].
 * Slides are edited in Appearance > Customize > Smile: Home slider (image, text, buttons).
 * Accessible: pause control, keyboard and swipe, no autoplay with reduced motion,
 * inactive slides hidden from assistive tech.
 *
 * @package SmileCommunity
 */

defined( 'ABSPATH' ) || exit;

/**
 * Default slide content (verified copy) and the photo key each uses.
 *
 * @return array
 */
function smile_slider_defaults() {
	return array(
		0 => array(
			'img'     => '',
			'file'    => 'feeding-tables',
			'alt'     => __( 'Young children at Smile Community Centre sitting together at tables enjoying a meal', 'smile-community' ),
			'layout'  => 'split',
			'eyebrow' => __( 'Because of you,', 'smile-community' ),
			'title'   => __( 'They eat. They dream. They smile.', 'smile-community' ),
			'text'    => __( 'Your kindness puts a nutritious meal on every plate and gives the children of Soweto, Kayole hope and a brighter future.', 'smile-community' ),
			'note'    => __( 'Change a life today.', 'smile-community' ),
			'b1'      => __( 'Donate Now', 'smile-community' ),
			'u1'      => '/donate/',
			'b2'      => __( 'Feeding Programme', 'smile-community' ),
			'u2'      => '/feeding-program/',
		),
		1 => array(
			'img'     => 'founder-children',
			'file'    => 'founder-children',
			'alt'     => __( 'Founder Margaret smiling as she walks outdoors holding hands with children', 'smile-community' ),
			'eyebrow' => __( "Children's home in Soweto, Kayole", 'smile-community' ),
			'title'   => __( 'A safe home for every child', 'smile-community' ),
			'text'    => __( 'Help us give orphaned and vulnerable children shelter, daily meals, schooling and access to healthcare.', 'smile-community' ),
			'b1'      => __( 'Support a Child', 'smile-community' ),
			'u1'      => '/donate/',
			'b2'      => __( 'Our Story', 'smile-community' ),
			'u2'      => '/about-us/',
		),
		2 => array(
			'img'     => 'edu-uniforms',
			'file'    => 'education-uniforms',
			'alt'     => __( "Children in red school uniforms holding colourful learning rolls outside Smile Community Centre Children's Home", 'smile-community' ),
			'eyebrow' => __( 'Education programme', 'smile-community' ),
			'title'   => __( 'Keep every child in school', 'smile-community' ),
			'text'    => __( 'Your gift pays school fees, uniforms and books so the children in our care never miss a term.', 'smile-community' ),
			'b1'      => __( 'Support Education', 'smile-community' ),
			'u1'      => '/donate/',
			'b2'      => __( 'Education Programme', 'smile-community' ),
			'u2'      => '/education-program/',
		),
		3 => array(
			'img'     => 'sports-court',
			'file'    => 'sports-court',
			'alt'     => __( 'Children and youth in sports attire gathered together on an outdoor playing court', 'smile-community' ),
			'eyebrow' => __( 'Sports and talent', 'smile-community' ),
			'title'   => __( 'Room to play, grow and shine', 'smile-community' ),
			'text'    => __( 'Football, basketball and activities help children build teamwork, confidence and their talents.', 'smile-community' ),
			'b1'      => __( 'Support Sports', 'smile-community' ),
			'u1'      => '/donate/',
			'b2'      => __( 'Sports and Talent', 'smile-community' ),
			'u2'      => '/sports/',
		),
	);
}

/**
 * Attachment ID imported for a photo key.
 *
 * @param string $key Key.
 * @return int
 */
function smile_image_by_key( $key ) {
	// A photo chosen in a Smile Elementor widget wins for that widget only.
	$forced = (int) apply_filters( 'smile_image_key_override', 0, $key );
	if ( $forced > 0 ) {
		return $forced;
	}
	// A photo chosen in Smile Centre > Site text & photos wins.
	if ( function_exists( 'smile_image_overrides' ) ) {
		$over = smile_image_overrides();
		if ( ! empty( $over[ $key ] ) ) {
			return (int) $over[ $key ];
		}
	}
	static $map = null;
	if ( null === $map ) {
		$map = get_transient( 'smile_image_map' );
		if ( ! is_array( $map ) ) {
			global $wpdb;
			$rows = $wpdb->get_results( $wpdb->prepare( "SELECT post_id, meta_value FROM {$wpdb->postmeta} WHERE meta_key = %s", '_smile_img_key' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$map  = array();
			foreach ( (array) $rows as $r ) {
				$map[ $r->meta_value ] = (int) $r->post_id;
			}
			set_transient( 'smile_image_map', $map, DAY_IN_SECONDS );
		}
	}
	return isset( $map[ $key ] ) ? (int) $map[ $key ] : 0;
}

/**
 * Forget the cached photo map when attachments change.
 */
function smile_flush_image_map() {
	delete_transient( 'smile_image_map' );
}
add_action( 'add_attachment', 'smile_flush_image_map' );
add_action( 'delete_attachment', 'smile_flush_image_map' );
add_action( 'added_post_meta', function ( $mid, $obj, $key ) { if ( '_smile_img_key' === $key ) { smile_flush_image_map(); } }, 10, 3 );

/**
 * Resolved slides.
 *
 * @return array
 */
function smile_slider_slides() {
	$slides = array();
	foreach ( smile_slider_defaults() as $n => $d ) {
		$get = function ( $field ) use ( $n, $d ) {
			return get_theme_mod( 'smile_slide_' . $n . '_' . $field, $d[ $field ] );
		};
		$title = trim( (string) $get( 'title' ) );
		if ( '' === $title ) {
			continue;
		}
		$img = absint( get_theme_mod( 'smile_slide_' . $n . '_image', 0 ) );
		if ( ! $img && empty( $d['file'] ) ) {
			$img = smile_image_by_key( $d['img'] );
		}
		$slides[] = array(
			'image'   => $img,
			'eyebrow' => $get( 'eyebrow' ),
			'title'   => $title,
			'text'    => $get( 'text' ),
			'b1'      => $get( 'b1' ),
			'u1'      => $get( 'u1' ),
			'b2'      => $get( 'b2' ),
			'u2'      => $get( 'u2' ),
			'file'    => ( $img || empty( $d['file'] ) ) ? '' : $d['file'],
			'layout'  => isset( $d['layout'] ) ? $d['layout'] : '',
			'note'    => isset( $d['note'] ) ? $d['note'] : '',
			'alt'     => isset( $d['alt'] ) ? $d['alt'] : '',
		);
	}
	return $slides;
}

/**
 * Make /path links relative to this install (works in sub-folder staging).
 *
 * @param string $url URL.
 * @return string
 */
function smile_slider_url( $url ) {
	$url = (string) $url;
	return 0 === strpos( $url, '/' ) ? home_url( $url ) : $url;
}

/**
 * Render.
 *
 * @return string
 */
function smile_hero_slider() {
	$slides = smile_slider_slides();
	if ( ! $slides ) {
		return '';
	}
	$count  = count( $slides );

	ob_start();
	?>
	<section class="smile-slider" aria-roledescription="carousel" aria-label="<?php esc_attr_e( 'Highlights from Smile Community Centre', 'smile-community' ); ?>" data-count="<?php echo esc_attr( $count ); ?>">
		<div class="smile-slider__track" aria-live="off">
			<?php foreach ( $slides as $i => $s ) : ?>
				<div class="smile-slide<?php echo 0 === $i ? ' is-active' : ''; ?><?php echo 'split' === $s['layout'] ? ' smile-slide--split' : ''; ?>" role="group" aria-roledescription="slide" aria-label="<?php echo esc_attr( sprintf( /* translators: 1 current 2 total */ __( '%1$d of %2$d', 'smile-community' ), $i + 1, $count ) ); ?>"<?php echo 0 === $i ? '' : ' aria-hidden="true" inert'; ?>>
					<div class="smile-slide__media">
						<?php
						if ( $s['image'] ) {
							echo wp_get_attachment_image(
								$s['image'],
								0 === $i ? 'smile-hero' : 'smile-hero-md', // Later slides: 1280 px is plenty and saves bytes on phones.
								false,
								array(
									'class'         => 'smile-slide__img',
									'sizes'         => '100vw',
									'loading'       => 0 === $i ? 'eager' : 'lazy',
									'fetchpriority' => 0 === $i ? 'high' : 'low',
									'decoding'      => 0 === $i ? 'sync' : 'async',
								)
							);
						} elseif ( $s['file'] ) {
							$base = SMILE_THEME_URI . '/assets/images/slides/' . $s['file'];
							printf(
								'<img class="smile-slide__img" src="%1$s" srcset="%1$s 1600w, %7$s 1200w, %2$s 960w, %6$s 720w" sizes="(min-width: 901px) 62vw, 100vw" width="1600" height="871" alt="%3$s" loading="%4$s" fetchpriority="%5$s" decoding="async">',
								esc_url( $base . '-1600.webp' ),
								esc_url( $base . '-960.webp' ),
								esc_attr( $s['alt'] ),
								0 === $i ? 'eager' : 'lazy',
								0 === $i ? 'high' : 'low',
								esc_url( $base . '-720.webp' ), // Phones: 720 px is enough at 1.75x density.
								esc_url( $base . '-1200.webp' ) // Most phones (about 2.6x density) pick this instead of the 1600 px file (2.50.0).
							);
						}
						?>
					</div>
					<div class="smile-slide__shade" aria-hidden="true"></div>
					<div class="smile-container smile-slide__content">
						<p class="smile-slide__eyebrow"><?php echo esc_html( $s['eyebrow'] ); ?></p>
						<?php $tag = ( 0 === $i && ! ( function_exists( 'smile_kc_home_has_intro' ) && smile_kc_home_has_intro() ) ) ? 'h1' : 'h2'; // 2.55.0: the Home intro carries the H1 when present. ?>
						<<?php echo esc_html( $tag ); ?> class="smile-slide__title"><?php
						if ( 'split' === $s['layout'] ) {
							$lines = preg_split( '/(?<=[.!?])\s+/', trim( $s['title'] ) );
							$last  = count( $lines ) - 1;
							foreach ( $lines as $li => $line ) {
								if ( $li === $last && $last > 0 ) {
									// Put the smile arc under the last word only ("smile.").
									$words = preg_split( '/\s+/', $line );
									$word  = array_pop( $words );
									echo '<span class="smile-slide__line smile-slide__line--accent">' . ( $words ? esc_html( implode( ' ', $words ) ) . ' ' : '' ) . '<span class="smile-slide__word">' . esc_html( $word ) . '</span></span> ';
								} else {
									echo '<span class="smile-slide__line">' . esc_html( $line ) . '</span> ';
								}
							}
						} else {
							echo esc_html( $s['title'] );
						}
						?></<?php echo esc_html( $tag ); ?>>
						<?php if ( $s['text'] ) : ?>
							<p class="smile-slide__text"><?php echo esc_html( $s['text'] ); ?></p>
						<?php endif; ?>
						<div class="smile-btn-row">
							<?php if ( $s['b1'] ) : ?>
								<a class="smile-btn smile-btn--sun" href="<?php echo esc_url( smile_slider_url( $s['u1'] ) ); ?>"><?php echo esc_html( $s['b1'] ); ?></a>
							<?php endif; ?>
							<?php if ( $s['b2'] ) : ?>
								<a class="smile-btn smile-btn--ghost-light" href="<?php echo esc_url( smile_slider_url( $s['u2'] ) ); ?>"><?php echo esc_html( $s['b2'] ); ?></a>
							<?php endif; ?>
						</div>
						<?php if ( $s['note'] ) : ?>
							<p class="smile-slide__note"><?php echo esc_html( $s['note'] ); ?></p>
						<?php endif; ?>
					</div>
				</div>
			<?php endforeach; ?>
		</div>

		<?php if ( $count > 1 ) : ?>
			<button type="button" class="smile-slider__btn smile-slider__arrow smile-slider__arrow--prev" data-dir="-1" aria-label="<?php esc_attr_e( 'Previous slide', 'smile-community' ); ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 5l-7 7 7 7" fill="none" stroke="currentColor" stroke-width="1.8"/></svg></button>
			<button type="button" class="smile-slider__btn smile-slider__arrow smile-slider__arrow--next" data-dir="1" aria-label="<?php esc_attr_e( 'Next slide', 'smile-community' ); ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5l7 7-7 7" fill="none" stroke="currentColor" stroke-width="1.8"/></svg></button>
			<div class="smile-slider__controls">
				<div class="smile-slider__dots" role="group" aria-label="<?php esc_attr_e( 'Choose a slide', 'smile-community' ); ?>">
					<?php foreach ( $slides as $i => $s ) : ?>
						<button type="button" class="smile-slider__dot<?php echo 0 === $i ? ' is-active' : ''; ?>" data-go="<?php echo esc_attr( $i ); ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: 1 number 2 title */ __( 'Slide %1$d: %2$s', 'smile-community' ), $i + 1, $s['title'] ) ); ?>"<?php echo 0 === $i ? ' aria-current="true"' : ''; ?>><span></span></button>
					<?php endforeach; ?>
				</div>
				<button type="button" class="smile-slider__pause" aria-pressed="false" aria-label="<?php esc_attr_e( 'Pause slideshow', 'smile-community' ); ?>"><svg viewBox="0 0 24 24" aria-hidden="true" class="i-pause"><path d="M9 6v12M15 6v12" fill="none" stroke="currentColor" stroke-width="2.2"/></svg><svg viewBox="0 0 24 24" aria-hidden="true" class="i-play"><path d="M9 6l9 6-9 6z" fill="currentColor"/></svg></button>
			</div>
			<div class="smile-slider__progress" aria-hidden="true"><span></span></div>
		<?php endif; ?>
	</section>

	<?php
	return ob_get_clean();
}
add_shortcode( 'smile_hero_slider', 'smile_hero_slider' );

/**
 * Customizer: edit slides.
 *
 * @param WP_Customize_Manager $c Manager.
 */
function smile_slider_customize( $c ) {
	$c->add_section( 'smile_slider', array( 'title' => __( 'Smile: Home slider', 'smile-community' ), 'priority' => 31, 'description' => __( 'Up to four slides. Leave a slide title empty to hide that slide. Use bright, landscape photos at least 1600px wide.', 'smile-community' ) ) );
	$labels = array(
		'eyebrow' => __( 'Small label', 'smile-community' ),
		'title'   => __( 'Headline', 'smile-community' ),
		'text'    => __( 'Short text', 'smile-community' ),
		'b1'      => __( 'Main button text', 'smile-community' ),
		'u1'      => __( 'Main button link', 'smile-community' ),
		'b2'      => __( 'Second button text', 'smile-community' ),
		'u2'      => __( 'Second button link', 'smile-community' ),
	);
	foreach ( smile_slider_defaults() as $n => $d ) {
		/* translators: %d slide number */
		$prefix = sprintf( __( 'Slide %d: ', 'smile-community' ), $n + 1 );
		$c->add_setting( 'smile_slide_' . $n . '_image', array( 'default' => 0, 'sanitize_callback' => 'absint' ) );
		$c->add_control( new WP_Customize_Media_Control( $c, 'smile_slide_' . $n . '_image', array( 'label' => $prefix . __( 'Photo', 'smile-community' ), 'section' => 'smile_slider', 'mime_type' => 'image' ) ) );
		foreach ( $labels as $field => $label ) {
			$is_url = in_array( $field, array( 'u1', 'u2' ), true );
			$c->add_setting( 'smile_slide_' . $n . '_' . $field, array( 'default' => $d[ $field ], 'sanitize_callback' => $is_url ? 'smile_sanitize_link' : ( 'text' === $field ? 'sanitize_textarea_field' : 'sanitize_text_field' ) ) );
			$c->add_control( 'smile_slide_' . $n . '_' . $field, array( 'label' => $prefix . $label, 'section' => 'smile_slider', 'type' => 'text' === $field ? 'textarea' : 'text' ) );
		}
	}
}
add_action( 'customize_register', 'smile_slider_customize' );

/**
 * Allow relative (/donate/) or absolute links.
 *
 * @param string $v Value.
 * @return string
 */
function smile_sanitize_link( $v ) {
	$v = trim( (string) $v );
	if ( 0 === strpos( $v, '/' ) ) {
		return '/' . ltrim( sanitize_text_field( $v ), '/' );
	}
	return esc_url_raw( $v );
}
