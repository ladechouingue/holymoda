<?php
/**
 * Page introuvable.
 *
 * @package holymoda
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<div class="hm-container hm-page hm-404">
	<p class="hm-eyebrow"><?php esc_html_e( 'Erreur 404', 'holymoda' ); ?></p>
	<h1 class="hm-page-title"><?php esc_html_e( 'Cette page est introuvable.', 'holymoda' ); ?></h1>
	<p><?php esc_html_e( 'Le lien est peut-être ancien. Retourne à l’accueil ou explore nos bijoux.', 'holymoda' ); ?></p>
	<div class="hm-btns">
		<a class="hm-btn" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Accueil', 'holymoda' ); ?></a>
		<?php if ( function_exists( 'wc_get_page_permalink' ) ) : ?>
			<a class="hm-btn hm-btn--ghost" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'La boutique', 'holymoda' ); ?></a>
		<?php endif; ?>
	</div>
</div>
<?php
get_footer();
