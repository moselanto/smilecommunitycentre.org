<?php
/**
 * Built-in site footer markup. Shown by template-parts/footer.php when no
 * Elementor footer template is chosen, and by the "Smile: Site footer" Elementor widget.
 *
 * @package SmileCommunity
 */

defined( 'ABSPATH' ) || exit;

$smile_email     = smile_setting( 'email', 'info@smilecommunitycentre.org' );
$smile_phone     = smile_setting( 'phone_primary', '0721 318 869' );
$smile_address   = smile_setting( 'address', __( 'Mzesa, Soweto, Kayole (near Donholm Phase 8), Nairobi, Kenya', 'smile-community' ) );
$smile_postal    = smile_setting( 'postal_address', 'P.O. Box 196-00518, Nairobi' );
// 2.61.0: show the phone in international format (+254 7xx xxx xxx); the tel: link is unchanged.
$smile_phone_digits = preg_replace( '/\D+/', '', (string) $smile_phone );
$smile_phone_label  = $smile_phone;
if ( preg_match( '/^(?:254|0)([17]\d{8})$/', $smile_phone_digits, $smile_m ) ) {
	$smile_phone_label = '+254 ' . substr( $smile_m[1], 0, 3 ) . ' ' . substr( $smile_m[1], 3, 3 ) . ' ' . substr( $smile_m[1], 6 );
}
$smile_fi = static function ( $d ) {
	return '<svg class="smile-footer__ico" viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false"><path d="' . $d . '" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>';
};
?>
<footer class="smile-footer" id="site-footer">
	<div class="smile-container smile-footer__grid">
		<div class="smile-footer__about">
			<div class="smile-footer__logo"><?php echo smile_brand_logo( 'footer' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in smile_brand_logo(). ?></div>
			<p><?php echo esc_html( get_theme_mod( 'smile_footer_tagline', __( 'A safe home, daily meals, education and care for orphaned and vulnerable children in Soweto, Kayole, Nairobi.', 'smile-community' ) ) ); ?></p>
			<a class="smile-btn smile-btn--sun" href="<?php echo esc_url( smile_donate_url() ); ?>"><?php esc_html_e( 'Donate Now', 'smile-community' ); ?></a>
		</div>

		<nav class="smile-footer__col" aria-label="<?php esc_attr_e( 'Footer', 'smile-community' ); ?>">
			<h2 class="smile-footer__heading"><?php esc_html_e( 'Explore', 'smile-community' ); ?></h2>
			<?php wp_nav_menu( array( 'theme_location' => 'menu-2', 'container' => false, 'menu_class' => 'smile-footer__list', 'depth' => 1, 'fallback_cb' => false ) ); ?>
		</nav>

		<nav class="smile-footer__col" aria-label="<?php esc_attr_e( 'Programmes', 'smile-community' ); ?>">
			<h2 class="smile-footer__heading"><?php esc_html_e( 'Our Programmes', 'smile-community' ); ?></h2>
			<?php wp_nav_menu( array( 'theme_location' => 'smile-footer-programmes', 'container' => false, 'menu_class' => 'smile-footer__list', 'depth' => 1, 'fallback_cb' => false ) ); ?>
		</nav>

		<div class="smile-footer__col">
			<h2 class="smile-footer__heading"><?php esc_html_e( 'Contact', 'smile-community' ); ?></h2>
			<address class="smile-footer__contact">
				<span class="smile-footer__ci smile-footer__ci--place"><?php echo $smile_fi( 'M12 21s-7-6.2-7-11.5A7 7 0 0 1 19 9.5C19 14.8 12 21 12 21zM12 12.2a2.6 2.6 0 1 0 0-5.2 2.6 2.6 0 0 0 0 5.2z' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?><span><?php echo esc_html( $smile_address ); ?></span></span>
				<span class="smile-footer__ci smile-footer__ci--post"><?php echo $smile_fi( 'M3 10.5 12 4l9 6.5V20H3zM9 20v-5h6v5' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?><span><?php echo esc_html( $smile_postal ); ?></span></span>
				<a class="smile-footer__ci smile-footer__ci--phone" href="<?php echo esc_url( smile_tel_href( $smile_phone ) ); ?>"><?php echo $smile_fi( 'M5 4h3l2 5-2.5 1.5a11 11 0 0 0 6 6L15 14l5 2v3a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?><span><?php echo esc_html( $smile_phone_label ); ?></span></a>
				<a class="smile-footer__ci smile-footer__ci--mail" href="<?php echo esc_url( 'mailto:' . antispambot( $smile_email ) ); ?>"><?php echo $smile_fi( 'M4 6h16v12H4zM4 7l8 6 8-6' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?><span><?php echo esc_html( antispambot( $smile_email ) ); ?></span></a>
			</address>
			<div class="smile-footer__follow">
				<p class="smile-footer__follow-label"><?php esc_html_e( 'Follow us', 'smile-community' ); ?></p>
				<?php echo smile_social_icons( 'smile-footer__social' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in smile_social_icons(). ?>
			</div>
		</div>
	</div>

	<div class="smile-container smile-footer__bottom">
		<p class="smile-footer__copy">&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'All rights reserved.', 'smile-community' ); ?></p>
		<?php wp_nav_menu( array( 'theme_location' => 'smile-footer-legal', 'container' => 'nav', 'container_attributes' => array(), 'menu_class' => 'smile-footer__legal', 'depth' => 1, 'fallback_cb' => false ) ); ?>
	</div>
</footer>
