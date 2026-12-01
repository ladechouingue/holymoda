<?php
/**
 * Gabarit des pages WooCommerce (boutique, catégories, fiche produit).
 *
 * @package holymoda
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<?php if ( ! is_product() ) : ?>
	<?php
	$hm_term  = is_product_taxonomy() ? get_queried_object() : null;
	$hm_img   = ( $hm_term instanceof WP_Term ) ? holymoda_term_image_id( $hm_term ) : 0;
	$hm_desc  = $hm_term ? term_description() : '';
	$hm_par   = ( $hm_term instanceof WP_Term && $hm_term->parent ) ? get_term( $hm_term->parent, $hm_term->taxonomy ) : null;
	$hm_eyebr = ( $hm_par && ! is_wp_error( $hm_par ) ) ? $hm_par->name : __( 'La boutique', 'holymoda' );
	$hm_total = (int) $GLOBALS['wp_query']->found_posts;
	?>
	<section class="hm-cat-hero<?php echo $hm_img ? ' has-media' : ''; ?>" data-hm-label="<?php echo esc_attr( woocommerce_page_title( false ) ); ?>">
		<div class="hm-container hm-cat-hero__inner">
			<div class="hm-cat-hero__text">
				<?php woocommerce_breadcrumb(); ?>
				<p class="hm-script hm-gold-shine"><?php echo esc_html( $hm_eyebr ); ?></p>
				<h1 class="hm-archive-title"><?php echo holymoda_title( woocommerce_page_title( false ) ); // phpcs:ignore ?></h1>
				<?php if ( $hm_desc ) : ?>
					<div class="hm-archive-desc"><?php echo wp_kses_post( wpautop( $hm_desc ) ); ?></div>
				<?php endif; ?>
				<p class="hm-cat-hero__count"><span><?php echo esc_html( $hm_total ); ?></span> <?php echo esc_html( _n( 'bijou à découvrir', 'bijoux à découvrir', $hm_total, 'holymoda' ) ); ?></p>
			</div>
			<?php if ( $hm_img ) : ?>
				<div class="hm-cat-hero__media">
					<?php echo wp_get_attachment_image( $hm_img, 'large', false, array( 'class' => 'hm-cover' ) ); ?>
				</div>
			<?php endif; ?>
		</div>
	</section>
<?php endif; ?>

<div class="hm-container hm-wc">

	<?php if ( is_product() ) : ?>

		<?php woocommerce_breadcrumb(); ?>
		<?php woocommerce_content(); ?>

	<?php else : ?>

		<div class="hm-archive-head">
			<?php holymoda_subcat_chips(); ?>
		</div>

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

		<?php $hm_help_wa = holymoda_whatsapp_url( holymoda_opt( 'whatsapp_msg' ) ); ?>
		<?php if ( $hm_help_wa ) : ?>
			<div class="hm-shop-help hm-reveal">
				<div>
					<p class="hm-script hm-gold-shine"><?php esc_html_e( 'Besoin d’un conseil ?', 'holymoda' ); ?></p>
					<h2 class="hm-h2"><?php echo holymoda_title( 'On t’aide à choisir' ); // phpcs:ignore ?></h2>
					<p><?php esc_html_e( 'Un baptême, une communion, un cadeau ? Dis-nous l’occasion et ton budget, on te propose les bijoux qui conviennent.', 'holymoda' ); ?></p>
				</div>
				<a class="hm-btn hm-btn--gold hm-glow" href="<?php echo esc_url( $hm_help_wa ); ?>" target="_blank" rel="noopener"><?php echo holymoda_icon( 'whatsapp', 20 ); // phpcs:ignore ?><?php esc_html_e( 'Demander conseil', 'holymoda' ); ?></a>
			</div>
		<?php endif; ?>

	<?php endif; ?>
</div>

<?php
get_footer();
