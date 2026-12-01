<?php
/**
 * Holy Moda — fonctions du thème.
 *
 * @package holymoda
 */

defined( 'ABSPATH' ) || exit;

define( 'HOLYMODA_VERSION', '1.3.6' );
define( 'HOLYMODA_URI', get_template_directory_uri() );
define( 'HOLYMODA_DIR', get_template_directory() );

require HOLYMODA_DIR . '/inc/helpers.php';
require HOLYMODA_DIR . '/inc/customizer.php';
if ( class_exists( 'WooCommerce' ) ) {
	require HOLYMODA_DIR . '/inc/woocommerce.php';
}

/**
 * Supports du thème.
 */
function holymoda_setup() {
	load_theme_textdomain( 'holymoda', HOLYMODA_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 166,
			'width'       => 480,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	add_theme_support(
		'woocommerce',
		array(
			'thumbnail_image_width' => 600,
			'single_image_width'    => 900,
			'product_grid'          => array(
				'default_rows'    => 4,
				'min_rows'        => 1,
				'default_columns' => 3,
				'min_columns'     => 2,
				'max_columns'     => 4,
			),
		)
	);
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	register_nav_menus(
		array(
			'primary'     => __( 'Menu principal', 'holymoda' ),
			'footer-shop' => __( 'Pied de page — Boutique', 'holymoda' ),
			'footer-help' => __( 'Pied de page — Aide', 'holymoda' ),
			'footer-legal' => __( 'Pied de page — Mentions', 'holymoda' ),
		)
	);
}
add_action( 'after_setup_theme', 'holymoda_setup' );

/**
 * Zones de widgets.
 */
function holymoda_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Filtres boutique', 'holymoda' ),
			'id'            => 'shop-filters',
			'description'   => __( 'Colonne de gauche des pages catégorie. Laisse vide pour afficher les filtres automatiques (matière, figure, confession).', 'holymoda' ),
			'before_widget' => '<div id="%1$s" class="hm-filter-block %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h3 class="hm-filter-title">',
			'after_title'   => '</h3>',
		)
	);
}
add_action( 'widgets_init', 'holymoda_widgets_init' );

/**
 * Styles et scripts.
 */
/**
 * Renvoie l'URL d'une copie du fichier dont le NOM change à chaque modification.
 * Le cache serveur de l'hébergeur ignore le « ?ver= » : un nouveau nom de fichier
 * garantit que les visiteurs reçoivent toujours la dernière version.
 */
function holymoda_asset_url( $rel ) {
	$src = HOLYMODA_DIR . '/' . $rel;
	if ( ! file_exists( $src ) ) {
		return HOLYMODA_URI . '/' . $rel;
	}
	$hash = substr( md5_file( $src ), 0, 10 );
	$info = pathinfo( $rel );
	$name = $info['filename'] . '-' . $hash . '.' . $info['extension'];
	$up   = wp_upload_dir( null, false );
	if ( ! empty( $up['error'] ) ) {
		return HOLYMODA_URI . '/' . $rel . '?ver=' . $hash;
	}
	$dir  = trailingslashit( $up['basedir'] ) . 'holymoda-assets';
	$dest = $dir . '/' . $name;
	if ( ! file_exists( $dest ) ) {
		if ( ! wp_mkdir_p( $dir ) || ! @copy( $src, $dest ) ) {
			return HOLYMODA_URI . '/' . $rel . '?ver=' . $hash;
		}
		foreach ( (array) glob( $dir . '/' . $info['filename'] . '-*.' . $info['extension'] ) as $old ) {
			if ( $old && $old !== $dest ) {
				@unlink( $old );
			}
		}
	}
	return set_url_scheme( trailingslashit( $up['baseurl'] ) . 'holymoda-assets/' . $name );
}

function holymoda_assets() {
	wp_enqueue_style( 'holymoda-fonts', 'https://fonts.googleapis.com/css2?family=Cookie&family=Jost:wght@400;500;600;700;800&display=swap', array(), null );
	wp_enqueue_style( 'holymoda-main', holymoda_asset_url( 'assets/css/main.css' ), array(), null );
	wp_enqueue_script( 'holymoda-main', holymoda_asset_url( 'assets/js/main.js' ), array(), null, true );
}
add_action( 'wp_enqueue_scripts', 'holymoda_assets' );

/**
 * Préconnexion Google Fonts.
 */
function holymoda_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'holymoda_resource_hints', 10, 2 );

/**
 * Menu par défaut si aucun menu n'est assigné : catégories principales.
 */
function holymoda_fallback_menu() {
	$links = array();
	foreach ( array( 'bijoux-femmes', 'bijoux-hommes', 'bijoux-enfant', 'librairie', 'accessoires' ) as $slug ) {
		$term = get_term_by( 'slug', $slug, 'product_cat' );
		if ( $term && ! is_wp_error( $term ) ) {
			$links[] = '<li><a href="' . esc_url( get_term_link( $term ) ) . '">' . esc_html( $term->name ) . '</a></li>';
		}
	}
	if ( empty( $links ) && function_exists( 'wc_get_page_permalink' ) ) {
		$links[] = '<li><a href="' . esc_url( wc_get_page_permalink( 'shop' ) ) . '">' . esc_html__( 'Boutique', 'holymoda' ) . '</a></li>';
	}
	echo '<ul class="hm-menu">' . implode( '', $links ) . '</ul>'; // phpcs:ignore WordPress.Security.EscapeOutput
}

/**
 * Après chaque nouvelle version du thème (déployée depuis GitHub),
 * vide le cache de WP Fastest Cache pour que les visiteurs voient tout de suite les changements.
 */
add_action(
	'init',
	function () {
		if ( get_option( 'holymoda_deployed_version' ) === HOLYMODA_VERSION ) {
			return;
		}
		update_option( 'holymoda_deployed_version', HOLYMODA_VERSION, false );
		if ( function_exists( 'wpfc_clear_all_cache' ) ) {
			wpfc_clear_all_cache( true );
		}
		if ( isset( $GLOBALS['wp_fastest_cache'] ) && method_exists( $GLOBALS['wp_fastest_cache'], 'deleteCache' ) ) {
			$GLOBALS['wp_fastest_cache']->deleteCache( true );
		}
		do_action( 'litespeed_purge_all' );
	},
	99
);
