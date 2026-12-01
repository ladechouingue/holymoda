<?php
/**
 * Pied de page.
 *
 * @package holymoda
 */

defined( 'ABSPATH' ) || exit;
$hm_wa      = holymoda_whatsapp_url();
$hm_has_wc  = class_exists( 'WooCommerce' );
$hm_count   = ( $hm_has_wc && WC()->cart ) ? WC()->cart->get_cart_contents_count() : 0;
$hm_number  = holymoda_opt( 'whatsapp' ) ? holymoda_opt( 'whatsapp' ) : holymoda_opt( 'contact_phone' );
?>
</main>

<footer class="hm-footer">
	<div class="hm-container hm-footer__grid">
		<div class="hm-footer__brand">
			<?php holymoda_logo( 'hm-footer-logo' ); ?>
			<?php if ( holymoda_opt( 'footer_about' ) ) : ?>
				<p><?php echo esc_html( holymoda_opt( 'footer_about' ) ); ?></p>
			<?php endif; ?>
			<p>
				<?php if ( $hm_wa ) : ?>
					<a href="<?php echo esc_url( $hm_wa ); ?>" target="_blank" rel="noopener">WhatsApp : +<?php echo esc_html( preg_replace( '/\D+/', '', $hm_number ) ); ?></a><br>
				<?php endif; ?>
				<?php if ( holymoda_opt( 'footer_email' ) ) : ?>
					<a href="mailto:<?php echo esc_attr( antispambot( holymoda_opt( 'footer_email' ) ) ); ?>"><?php echo esc_html( antispambot( holymoda_opt( 'footer_email' ) ) ); ?></a><br>
				<?php endif; ?>
				<?php echo nl2br( esc_html( holymoda_opt( 'footer_address' ) ) ); ?>
			</p>
			<div class="hm-socials">
				<?php foreach ( array( 'instagram' => 'Instagram', 'tiktok' => 'TikTok', 'facebook' => 'Facebook' ) as $hm_key => $hm_label ) : ?>
					<?php if ( holymoda_opt( $hm_key ) ) : ?>
						<a href="<?php echo esc_url( holymoda_opt( $hm_key ) ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $hm_label ); ?></a>
					<?php endif; ?>
				<?php endforeach; ?>
			</div>
		</div>

		<?php if ( has_nav_menu( 'footer-shop' ) ) : ?>
			<div>
				<h2 class="hm-footer__title"><?php esc_html_e( 'Boutique', 'holymoda' ); ?></h2>
				<?php wp_nav_menu( array( 'theme_location' => 'footer-shop', 'container' => false, 'menu_class' => 'hm-footer__menu', 'depth' => 1 ) ); ?>
			</div>
		<?php endif; ?>

		<?php if ( has_nav_menu( 'footer-help' ) ) : ?>
			<div>
				<h2 class="hm-footer__title"><?php esc_html_e( 'Aide', 'holymoda' ); ?></h2>
				<?php wp_nav_menu( array( 'theme_location' => 'footer-help', 'container' => false, 'menu_class' => 'hm-footer__menu', 'depth' => 1 ) ); ?>
			</div>
		<?php endif; ?>

		<?php if ( holymoda_opt( 'newsletter_sc' ) ) : ?>
			<div class="hm-footer__newsletter">
				<h2 class="hm-footer__title"><?php esc_html_e( 'Nouveautés et offres', 'holymoda' ); ?></h2>
				<p><?php esc_html_e( 'Reçois les arrivages en avant-première.', 'holymoda' ); ?></p>
				<?php echo do_shortcode( holymoda_opt( 'newsletter_sc' ) ); // phpcs:ignore ?>
			</div>
		<?php endif; ?>
	</div>

	<div class="hm-container hm-footer__bottom">
		<span>© <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?><?php echo holymoda_opt( 'footer_tagline' ) ? ' · ' . esc_html( holymoda_opt( 'footer_tagline' ) ) : ''; ?></span>
		<?php
		if ( has_nav_menu( 'footer-legal' ) ) {
			wp_nav_menu( array( 'theme_location' => 'footer-legal', 'container' => false, 'menu_class' => 'hm-footer__legal', 'depth' => 1 ) );
		}
		?>
	</div>
</footer>

<?php if ( $hm_wa ) : ?>
	<a class="hm-wa-float" href="<?php echo esc_url( $hm_wa ); ?>" target="_blank" rel="noopener" aria-label="<?php esc_attr_e( 'Commander sur WhatsApp', 'holymoda' ); ?>">
		<?php echo holymoda_icon( 'whatsapp' ); // phpcs:ignore ?><span><?php esc_html_e( 'Commander', 'holymoda' ); ?></span>
	</a>
<?php endif; ?>

<button type="button" class="hm-totop" aria-label="<?php esc_attr_e( 'Revenir en haut de la page', 'holymoda' ); ?>">
	<svg class="hm-totop__ring" width="52" height="52" viewBox="0 0 52 52" aria-hidden="true"><circle cx="26" cy="26" r="24" fill="none" stroke="currentColor" stroke-width="2" pathLength="100" stroke-dasharray="100" stroke-dashoffset="100"/></svg>
	<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 19V5M6 11l6-6 6 6"/></svg>
</button>

<nav class="hm-bottombar" aria-label="<?php esc_attr_e( 'Raccourcis', 'holymoda' ); ?>">
	<a href="<?php echo esc_url( home_url( '/' ) ); ?>"<?php echo is_front_page() ? ' class="is-current"' : ''; ?>><?php echo holymoda_icon( 'home', 24 ); // phpcs:ignore ?><span><?php esc_html_e( 'Accueil', 'holymoda' ); ?></span></a>
	<?php if ( $hm_has_wc ) : ?>
		<a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"<?php echo ( is_shop() || is_product_taxonomy() ) ? ' class="is-current"' : ''; ?>><?php echo holymoda_icon( 'grid', 24 ); // phpcs:ignore ?><span><?php esc_html_e( 'Boutique', 'holymoda' ); ?></span></a>
		<a class="hm-bottombar__cart" href="<?php echo esc_url( wc_get_cart_url() ); ?>">
			<span class="hm-bottombar__bubble"><?php echo holymoda_icon( 'bag', 24 ); // phpcs:ignore ?><span class="hm-cart-count<?php echo $hm_count ? '' : ' is-empty'; ?>"><?php echo (int) $hm_count; ?></span></span>
			<span><?php esc_html_e( 'Panier', 'holymoda' ); ?></span>
		</a>
	<?php endif; ?>
	<?php if ( $hm_wa ) : ?>
		<a href="<?php echo esc_url( $hm_wa ); ?>" target="_blank" rel="noopener"><?php echo holymoda_icon( 'chat', 24 ); // phpcs:ignore ?><span>WhatsApp</span></a>
	<?php endif; ?>
	<?php if ( $hm_has_wc ) : ?>
		<a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>"<?php echo is_account_page() ? ' class="is-current"' : ''; ?>><?php echo holymoda_icon( 'user', 24 ); // phpcs:ignore ?><span><?php esc_html_e( 'Compte', 'holymoda' ); ?></span></a>
	<?php endif; ?>
</nav>

<?php wp_footer(); ?>
</body>
</html>
