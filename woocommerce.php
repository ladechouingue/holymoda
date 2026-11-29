<?php
/**
 * Gabarit des pages WooCommerce (boutique, catégories, fiche produit).
 *
 * @package holymoda
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<div class="hm-container hm-wc">
	<?php woocommerce_breadcrumb(); ?>

	<?php if ( is_product() ) : ?>

		<?php woocommerce_content(); ?>

	<?php else : ?>

		<header class="hm-archive-head">
			<h1 class="hm-archive-title"><?php woocommerce_page_title(); ?></h1>
			<?php
			$hm_desc = is_product_taxonomy() ? term_description() : '';
			if ( $hm_desc ) :
				?>
				<div class="hm-archive-desc"><?php echo wp_kses_post( wpautop( $hm_desc ) ); ?></div>
			<?php endif; ?>
			<?php holymoda_subcat_chips(); ?>
		</header>

		<div class="hm-shop">
			<aside class="hm-shop__filters" aria-label="<?php esc_attr_e( 'Filtres', 'holymoda' ); ?>">
				<details class="hm-filters-toggle" open>
					<summary><?php esc_html_e( 'Filtrer', 'holymoda' ); ?></summary>
					<div class="hm-filters-body">
						<?php
						if ( is_active_sidebar( 'shop-filters' ) ) {
							dynamic_sidebar( 'shop-filters' );
						} else {
							holymoda_auto_filters();
						}
						?>
					</div>
				</details>
			</aside>

			<div class="hm-shop__main">
				<?php
				if ( woocommerce_product_loop() ) {
					do_action( 'woocommerce_before_shop_loop' );
					woocommerce_product_loop_start();
					while ( have_posts() ) {
						the_post();
						do_action( 'woocommerce_shop_loop' );
						wc_get_template_part( 'content', 'product' );
					}
					woocommerce_product_loop_end();
					do_action( 'woocommerce_after_shop_loop' );
				} else {
					do_action( 'woocommerce_no_products_found' );
				}
				?>
			</div>
		</div>

	<?php endif; ?>
</div>

<?php
get_footer();
