<?php
/**
 * Carte produit dans les listes (boutique, catégories, produits associés, accueil).
 *
 * Remplace le gabarit WooCommerce content-product.php.
 *
 * @package holymoda
 * @version 9.4.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( empty( $product ) || ! $product->is_visible() ) {
	return;
}

$hm_mat   = holymoda_product_material( $product );
$hm_link  = get_permalink( $product->get_id() );
$hm_name  = holymoda_soft_case( $product->get_name(), $product->get_id() );
$hm_ajax  = $product->is_type( 'simple' ) && $product->is_purchasable() && $product->is_in_stock();
?>
<li <?php wc_product_class( 'hm-card', $product ); ?>>
	<a class="hm-card__link" href="<?php echo esc_url( $hm_link ); ?>">
		<div class="hm-card__media">
			<?php echo $product->get_image( 'woocommerce_thumbnail', array( 'class' => 'hm-card__img', 'loading' => 'lazy' ) ); // phpcs:ignore ?>
			<?php if ( $product->is_on_sale() ) : ?>
				<span class="hm-badge hm-badge--sale"><?php esc_html_e( 'Promo', 'holymoda' ); ?></span>
			<?php elseif ( holymoda_is_new( $product ) ) : ?>
				<span class="hm-badge"><?php esc_html_e( 'Nouveau', 'holymoda' ); ?></span>
			<?php endif; ?>
			<?php if ( ! $product->is_in_stock() ) : ?>
				<span class="hm-badge hm-badge--out"><?php esc_html_e( 'Épuisé', 'holymoda' ); ?></span>
			<?php endif; ?>
		</div>
		<?php if ( $hm_mat ) : ?>
			<span class="hm-card__mat"><?php echo esc_html( $hm_mat ); ?></span>
		<?php endif; ?>
		<h3 class="hm-card__title"><?php echo esc_html( $hm_name ); ?></h3>
	</a>
	<div class="hm-card__foot">
		<span class="hm-card__price"><?php echo $product->get_price_html(); // phpcs:ignore ?></span>
		<?php if ( $hm_ajax ) : ?>
			<a href="<?php echo esc_url( $product->add_to_cart_url() ); ?>" data-quantity="1" data-product_id="<?php echo esc_attr( $product->get_id() ); ?>" data-product_sku="<?php echo esc_attr( $product->get_sku() ); ?>" class="hm-card__add add_to_cart_button ajax_add_to_cart" rel="nofollow" aria-label="<?php echo esc_attr( sprintf( __( 'Ajouter « %s » au panier', 'holymoda' ), $hm_name ) ); ?>">
				<svg class="hm-plus" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
				<svg class="hm-check" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>
			</a>
		<?php elseif ( $product->is_in_stock() ) : ?>
			<a href="<?php echo esc_url( $hm_link ); ?>" class="hm-card__add hm-card__add--choose" aria-label="<?php echo esc_attr( sprintf( __( 'Choisir les options de « %s »', 'holymoda' ), $hm_name ) ); ?>">
				<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
			</a>
		<?php endif; ?>
	</div>
</li>
