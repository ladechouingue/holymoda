<?php
/**
 * Intégration WooCommerce.
 *
 * @package holymoda
 */

defined( 'ABSPATH' ) || exit;

// Pas de barre latérale WooCommerce par défaut : le thème gère ses colonnes.
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );

// Le titre et la description de catégorie sont affichés par woocommerce.php.
add_filter( 'woocommerce_show_page_title', '__return_false' );
remove_action( 'woocommerce_archive_description', 'woocommerce_taxonomy_archive_description', 10 );
remove_action( 'woocommerce_archive_description', 'woocommerce_product_archive_description', 10 );

// Fil d'Ariane affiché par woocommerce.php.
remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );

/**
 * Fil d'Ariane.
 */
add_filter(
	'woocommerce_breadcrumb_defaults',
	function ( $args ) {
		$args['delimiter']   = '<span class="hm-crumb-sep" aria-hidden="true">/</span>';
		$args['wrap_before'] = '<nav class="hm-breadcrumb" aria-label="' . esc_attr__( 'Fil d’Ariane', 'holymoda' ) . '">';
		$args['wrap_after']  = '</nav>';
		$args['home']        = __( 'Accueil', 'holymoda' );
		return $args;
	}
);

/**
 * Fil d'Ariane des fiches produit : préférer une vraie catégorie (Bijoux femmes…) aux « Caractéristiques ».
 */
add_filter(
	'woocommerce_breadcrumb_main_term',
	function ( $main_term, $terms ) {
		$skip = get_term_by( 'slug', 'caracteristiques', 'product_cat' );
		if ( ! $skip || is_wp_error( $skip ) ) {
			return $main_term;
		}
		foreach ( $terms as $t ) {
			$ancestors = get_ancestors( $t->term_id, 'product_cat' );
			if ( (int) $t->term_id !== (int) $skip->term_id && ! in_array( (int) $skip->term_id, array_map( 'intval', $ancestors ), true ) ) {
				return $t;
			}
		}
		return $main_term;
	},
	10,
	2
);

/**
 * 12 produits par page sur les catégories.
 */
add_filter(
	'loop_shop_per_page',
	function () {
		return 12;
	}
);

/**
 * Prix sans décimales inutiles (7 000 FCFA au lieu de 7 000,00).
 */
add_filter( 'woocommerce_price_trim_zeros', '__return_true' );

/**
 * 4 produits associés.
 */
add_filter(
	'woocommerce_output_related_products_args',
	function ( $args ) {
		$args['posts_per_page'] = 4;
		$args['columns']        = 4;
		return $args;
	}
);

/**
 * Matière d'un produit : sous-catégorie de « matieres », sinon attribut pa_matiere.
 *
 * @param WC_Product $product Produit.
 * @return string
 */
function holymoda_product_material( $product ) {
	static $parent_id = null;
	if ( null === $parent_id ) {
		$parent    = get_term_by( 'slug', 'matieres', 'product_cat' );
		$parent_id = ( $parent && ! is_wp_error( $parent ) ) ? (int) $parent->term_id : 0;
	}
	$id = $product->get_parent_id() ? $product->get_parent_id() : $product->get_id();

	if ( $parent_id ) {
		$terms = get_the_terms( $id, 'product_cat' );
		if ( $terms && ! is_wp_error( $terms ) ) {
			$names = array();
			foreach ( $terms as $term ) {
				if ( (int) $term->parent === $parent_id ) {
					$names[] = $term->name;
				}
			}
			if ( $names ) {
				return implode( ' · ', array_slice( $names, 0, 2 ) );
			}
		}
	}

	$attr = $product->get_attribute( 'pa_matiere' );
	if ( ! $attr ) {
		$attr = $product->get_attribute( 'matiere' );
	}
	return $attr ? str_replace( ',', ' ·', $attr ) : '';
}

/**
 * Produit publié il y a moins de 30 jours.
 */
function holymoda_is_new( $product ) {
	$created = $product->get_date_created();
	return $created && ( time() - $created->getTimestamp() ) < 30 * DAY_IN_SECONDS;
}

/**
 * Compteur du panier rafraîchi en AJAX.
 */
add_filter(
	'woocommerce_add_to_cart_fragments',
	function ( $fragments ) {
		$count                       = WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
		$fragments['span.hm-cart-count'] = '<span class="hm-cart-count' . ( $count ? '' : ' is-empty' ) . '">' . (int) $count . '</span>';
		return $fragments;
	}
);

/**
 * Fiche produit : bouton « Commander sur WhatsApp ».
 */
function holymoda_single_whatsapp() {
	global $product;
	if ( ! $product ) {
		return;
	}
	$msg = sprintf(
		/* translators: 1: product name, 2: price, 3: url */
		__( 'Bonjour Holy Moda, je souhaite commander : %1$s (%2$s). %3$s', 'holymoda' ),
		$product->get_name(),
		wp_strip_all_tags( wc_price( wc_get_price_to_display( $product ) ) ),
		get_permalink( $product->get_id() )
	);
	$url = holymoda_whatsapp_url( html_entity_decode( $msg ) );
	if ( ! $url ) {
		return;
	}
	echo '<a class="hm-btn hm-btn--whatsapp" href="' . esc_url( $url ) . '" target="_blank" rel="noopener">' . holymoda_icon( 'whatsapp', 20 ) . esc_html__( 'Commander sur WhatsApp', 'holymoda' ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput
}
add_action( 'woocommerce_single_product_summary', 'holymoda_single_whatsapp', 35 );

/**
 * Fiche produit : encarts de réassurance.
 */
function holymoda_single_usp() {
	$items = array();
	foreach ( array( 'product_usp1', 'product_usp2', 'product_usp3' ) as $key ) {
		$raw = trim( (string) holymoda_opt( $key ) );
		if ( '' === $raw ) {
			continue;
		}
		$parts   = array_map( 'trim', explode( '|', $raw, 2 ) );
		$icon    = array( 'product_usp1' => 'truck', 'product_usp2' => 'card', 'product_usp3' => 'chat' );
		$items[] = '<div><span class="hm-usp__icon">' . holymoda_icon( $icon[ $key ], 22 ) . '</span><strong>' . esc_html( $parts[0] ) . '</strong>' . ( isset( $parts[1] ) ? '<span>' . esc_html( $parts[1] ) . '</span>' : '' ) . '</div>';
	}
	if ( $items ) {
		echo '<div class="hm-product-usp">' . implode( '', $items ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
}
add_action( 'woocommerce_single_product_summary', 'holymoda_single_usp', 36 );

/**
 * Fiche produit : catégorie principale au-dessus du titre.
 */
function holymoda_single_eyebrow() {
	global $product;
	if ( ! $product ) {
		return;
	}
	$mat = holymoda_product_material( $product );
	if ( $mat ) {
		echo '<div class="hm-eyebrow">' . esc_html( $mat ) . '</div>';
	}
}
add_action( 'woocommerce_single_product_summary', 'holymoda_single_eyebrow', 4 );

/**
 * Nettoie les noms : « ANGE DECOUPE » → « Ange decoupe » à l'affichage si tout est en majuscules.
 * (Corriger aussi les accents dans les fiches produits.)
 */
function holymoda_soft_case( $title, $id = 0 ) {
	if ( is_admin() || ! $id || 'product' !== get_post_type( $id ) ) {
		return $title;
	}
	$letters = preg_replace( '/[^\p{L}]/u', '', $title );
	if ( $letters && mb_strtoupper( $letters, 'UTF-8' ) === $letters && mb_strlen( $letters, 'UTF-8' ) > 3 ) {
		$lower = mb_strtolower( $title, 'UTF-8' );
		return mb_strtoupper( mb_substr( $lower, 0, 1, 'UTF-8' ), 'UTF-8' ) . mb_substr( $lower, 1, null, 'UTF-8' );
	}
	return $title;
}
add_filter( 'the_title', 'holymoda_soft_case', 10, 2 );
add_filter(
	'woocommerce_product_title',
	function ( $title, $product ) {
		return holymoda_soft_case( $title, $product->get_id() );
	},
	10,
	2
);

/**
 * Filtres automatiques (si la zone « Filtres boutique » est vide).
 * Les caractéristiques de Holy Moda sont des catégories : on liste celles des groupes Matières, Personnages, Religion.
 */
function holymoda_auto_filters() {
	$groups = array(
		'matieres'    => __( 'Matière', 'holymoda' ),
		'personnages' => __( 'Figure', 'holymoda' ),
		'religion'    => __( 'Confession', 'holymoda' ),
	);
	$current = is_product_category() ? get_queried_object_id() : 0;

	foreach ( $groups as $slug => $label ) {
		$parent = get_term_by( 'slug', $slug, 'product_cat' );
		if ( ! $parent || is_wp_error( $parent ) ) {
			continue;
		}
		$children = get_terms(
			array(
				'taxonomy'   => 'product_cat',
				'parent'     => $parent->term_id,
				'hide_empty' => true,
			)
		);
		if ( empty( $children ) || is_wp_error( $children ) ) {
			continue;
		}
		echo '<div class="hm-filter-block"><h3 class="hm-filter-title">' . esc_html( $label ) . '</h3><ul>';
		foreach ( $children as $child ) {
			$active = ( $current === (int) $child->term_id ) ? ' aria-current="page" class="is-active"' : '';
			echo '<li><a href="' . esc_url( get_term_link( $child ) ) . '"' . $active . '>' . esc_html( $child->name ) . ' <span>(' . (int) $child->count . ')</span></a></li>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo '</ul></div>';
	}
}

/**
 * Pastilles des sous-catégories en haut d'une catégorie.
 */
function holymoda_subcat_chips() {
	if ( ! is_product_category() ) {
		return;
	}
	$term       = get_queried_object();
	$has_kids   = (bool) get_terms( array( 'taxonomy' => 'product_cat', 'parent' => $term->term_id, 'hide_empty' => true, 'fields' => 'ids', 'number' => 1 ) );
	$parent     = ( $has_kids || ! $term->parent ) ? (int) $term->term_id : (int) $term->parent;
	$children = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'parent'     => $parent,
			'hide_empty' => true,
		)
	);
	if ( empty( $children ) || is_wp_error( $children ) ) {
		return;
	}
	$parent_term = get_term( $parent, 'product_cat' );
	echo '<div class="hm-chips">';
	echo '<a class="hm-chip' . ( $parent === (int) $term->term_id ? ' is-active' : '' ) . '" href="' . esc_url( get_term_link( $parent_term ) ) . '">' . esc_html__( 'Tout', 'holymoda' ) . '</a>';
	foreach ( $children as $child ) {
		echo '<a class="hm-chip' . ( (int) $child->term_id === (int) $term->term_id ? ' is-active' : '' ) . '" href="' . esc_url( get_term_link( $child ) ) . '">' . esc_html( $child->name ) . '</a>';
	}
	echo '</div>';
}


/**
 * Fiche produit : titre « Tu aimeras aussi » dans le style du thème.
 */
add_filter( 'woocommerce_product_related_products_heading', '__return_empty_string' );
add_action(
	'woocommerce_after_single_product_summary',
	function () {
		global $product;
		if ( ! $product || ! wc_get_related_products( $product->get_id(), 1 ) ) {
			return;
		}
		echo '<div class="hm-related-head hm-reveal"><p class="hm-script hm-gold-shine">' . esc_html__( 'Tu aimeras aussi', 'holymoda' ) . '</p><h2 class="hm-h2">' . holymoda_title( __( 'Dans le même esprit', 'holymoda' ) ) . '</h2></div>'; // phpcs:ignore WordPress.Security.EscapeOutput
	},
	19
);
