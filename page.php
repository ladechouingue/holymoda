<?php
/**
 * Pages (compatibles Elementor : le contenu prend toute la largeur).
 *
 * @package holymoda
 */

defined( 'ABSPATH' ) || exit;

get_header();

$hm_elementor = defined( 'ELEMENTOR_VERSION' ) && class_exists( '\Elementor\Plugin' )
	&& \Elementor\Plugin::$instance->documents->get( get_the_ID() )
	&& \Elementor\Plugin::$instance->documents->get( get_the_ID() )->is_built_with_elementor();

$hm_wc_page = function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() );

while ( have_posts() ) :
	the_post();
	if ( $hm_elementor ) {
		the_content();
		continue;
	}
	?>
	<div class="hm-container hm-page<?php echo $hm_wc_page ? ' hm-page--wc' : ''; ?>">
		<article <?php post_class( $hm_wc_page ? '' : 'hm-prose' ); ?>>
			<h1 class="hm-page-title"><?php the_title(); ?></h1>
			<?php the_content(); ?>
		</article>
	</div>
	<?php
endwhile;

get_footer();
