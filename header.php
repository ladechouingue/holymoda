<?php
/**
 * En-tête.
 *
 * @package holymoda
 */

defined( 'ABSPATH' ) || exit;
$hm_has_wc  = class_exists( 'WooCommerce' );
$hm_count   = ( $hm_has_wc && WC()->cart ) ? WC()->cart->get_cart_contents_count() : 0;
$hm_topbar  = holymoda_opt( 'topbar_text' );
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#4D1434">
<script>document.documentElement.classList.add('hm-js');</script>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="hm-skip" href="#hm-main"><?php esc_html_e( 'Aller au contenu', 'holymoda' ); ?></a>

<?php if ( $hm_topbar ) : ?>
	<div class="hm-topbar"><?php echo esc_html( $hm_topbar ); ?></div>
<?php endif; ?>

<header class="hm-header">
	<div class="hm-container hm-header__inner">
		<button class="hm-icon-btn hm-menu-toggle" type="button" aria-controls="hm-nav" aria-expanded="false" aria-label="<?php esc_attr_e( 'Ouvrir le menu', 'holymoda' ); ?>">
			<?php echo holymoda_icon( 'menu' ); // phpcs:ignore ?>
		</button>

		<?php holymoda_logo(); ?>

		<nav id="hm-nav" class="hm-nav" aria-label="<?php esc_attr_e( 'Navigation principale', 'holymoda' ); ?>">
			<button class="hm-icon-btn hm-nav__close" type="button" aria-label="<?php esc_attr_e( 'Fermer le menu', 'holymoda' ); ?>"><?php echo holymoda_icon( 'close' ); // phpcs:ignore ?></button>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'hm-menu',
					'depth'          => 2,
					'fallback_cb'    => 'holymoda_fallback_menu',
				)
			);
			?>
		</nav>

		<div class="hm-header__actions">
			<button class="hm-icon-btn hm-search-toggle" type="button" aria-controls="hm-searchbar" aria-expanded="false" aria-label="<?php esc_attr_e( 'Rechercher', 'holymoda' ); ?>"><?php echo holymoda_icon( 'search' ); // phpcs:ignore ?></button>
			<?php if ( $hm_has_wc ) : ?>
				<a class="hm-icon-btn hm-account-link" href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>" aria-label="<?php esc_attr_e( 'Mon compte', 'holymoda' ); ?>"><?php echo holymoda_icon( 'user' ); // phpcs:ignore ?></a>
				<a class="hm-icon-btn hm-cart-link" href="<?php echo esc_url( wc_get_cart_url() ); ?>" aria-label="<?php esc_attr_e( 'Panier', 'holymoda' ); ?>">
					<?php echo holymoda_icon( 'bag' ); // phpcs:ignore ?>
					<span class="hm-cart-count<?php echo $hm_count ? '' : ' is-empty'; ?>"><?php echo (int) $hm_count; ?></span>
				</a>
			<?php endif; ?>
		</div>
	</div>
	<div id="hm-searchbar" class="hm-searchbar" hidden>
		<form class="hm-container hm-search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<label class="screen-reader-text" for="hm-q"><?php esc_html_e( 'Rechercher', 'holymoda' ); ?></label>
			<?php echo holymoda_icon( 'search', 22 ); // phpcs:ignore ?>
			<input id="hm-q" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Rechercher un bijou, un saint, un livre…', 'holymoda' ); ?>">
			<?php if ( $hm_has_wc ) : ?><input type="hidden" name="post_type" value="product"><?php endif; ?>
			<button type="submit" class="hm-btn hm-btn--gold"><?php esc_html_e( 'Rechercher', 'holymoda' ); ?></button>
			<button type="button" class="hm-icon-btn hm-searchbar__close" aria-label="<?php esc_attr_e( 'Fermer la recherche', 'holymoda' ); ?>"><?php echo holymoda_icon( 'close', 20 ); // phpcs:ignore ?></button>
		</form>
	</div>
	<div class="hm-indicator" aria-hidden="true">
		<div class="hm-container hm-indicator__inner">
			<span class="hm-indicator__label"></span>
			<span class="hm-indicator__line"><span class="hm-indicator__fill"></span><span class="hm-indicator__dot"></span></span>
		</div>
	</div>
</header>
<div class="hm-nav-overlay" hidden></div>

<main id="hm-main" class="hm-main">
