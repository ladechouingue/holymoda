<?php
/**
 * Fonctions utilitaires.
 *
 * @package holymoda
 */

defined( 'ABSPATH' ) || exit;

/**
 * Valeurs par défaut de toutes les options du Personnalisateur.
 */
function holymoda_defaults() {
	return array(
		'topbar_text'     => 'Livraison à Abidjan et dans toute la Côte d’Ivoire · Commande facile sur WhatsApp',
		'whatsapp'        => '',
		'whatsapp_msg'    => 'Bonjour Holy Moda, je souhaite passer une commande.',
		'home_custom'     => true,

		'hero_eyebrow'    => 'Holy Moda · La maison des bijoux glorieux',
		'hero_title'      => 'Tu n’as jamais été aussi fier d’être chrétien.',
		'hero_text'       => 'Des bijoux religieux épurés, élégants et modernes, à porter au quotidien. Parce que ta foi mérite l’excellence.',
		'hero_btn1_label' => 'Découvrir les bijoux',
		'hero_btn1_url'   => '/categorie-produit/bijouterie/',
		'hero_btn2_label' => 'Voir la librairie',
		'hero_btn2_url'   => '/categorie-produit/librairie/',
		'hero_img1'       => '',
		'hero_img2'       => '',
		'slide2_eyebrow'  => 'Nouvel arrivage',
		'slide2_title'    => 'Les bijoux glorieux.',
		'slide2_text'     => 'Médailles, croix et bracelets en acier, plaqué or et argent : découvre les dernières pièces.',
		'slide2_btn_label' => 'Voir les nouveautés',
		'slide2_btn_url'  => '/boutique/',
		'slide2_img'      => '',
		'slide3_eyebrow'  => '',
		'slide3_title'    => '',
		'slide3_text'     => '',
		'slide3_btn_label' => '',
		'slide3_btn_url'  => '',
		'slide3_img'      => '',
		'slide_duration'  => 7,
		'marquee'         => 'Acier inoxydable|Plaqué or|Argent 925|Or 18 carats|Bijoux à graver|Conseil spirituel|Livraison à Abidjan',
		'cats_script'     => 'Pour chaque foi',
		'new_script'      => 'Fraîchement arrivés',
		'picks_show'      => true,
		'picks_script'    => 'Choisis par nos conseillères',
		'picks_title'     => 'Nos coups de cœur',
		'books_script'    => 'Pour nourrir ta foi',
		'reviews_script'  => 'Ils en parlent',
		'hero_card_title' => '3 qualités de matières',
		'hero_card_text'  => 'Acier inoxydable, plaqué or, argent et or',

		'usp1_title'      => 'Ateliers sélectionnés',
		'usp1_text'       => 'Fabrication aux normes internationales',
		'usp2_title'      => 'Livraison rapide',
		'usp2_text'       => 'Abidjan et intérieur du pays',
		'usp3_title'      => 'Paiement flexible',
		'usp3_text'       => 'Mobile Money ou à la livraison',
		'usp4_title'      => 'Conseil spirituel & style',
		'usp4_text'       => 'Nos conseillères t’aident à choisir, dans le respect de ta foi',

		'cats_title'      => 'Trouver le bijou qui te ressemble',
		'cats'            => 'bijoux-femmes,bijoux-hommes,bijoux-enfant,chapelets',
		'figures'         => 'sainte-vierge-marie,jesus,les-saints,autres',

		'new_title'       => 'Nouveautés',
		'new_count'       => 8,

		'gift_show'       => true,
		'gift_eyebrow'    => 'Idées cadeaux',
		'gift_title'      => 'Un cadeau qui a du sens',
		'gift_text'       => 'Baptême, première communion, confirmation, mariage, fête des mères : offre un bijou qui porte un message.',
		'gift_btn1_label' => 'Bijoux enfant',
		'gift_btn1_url'   => '/categorie-produit/bijoux-enfant/',
		'gift_btn2_label' => 'Ensembles femme',
		'gift_btn2_url'   => '/categorie-produit/ensemble-femmes/',
		'gift_img'        => '',

		'books_title'     => 'La librairie',
		'books_text'      => 'Bibles, neuvaines et livres pour enfants.',
		'books_cat'       => 'librairie',

		'story_show'      => true,
		'story_title'     => 'Sanctifier la mode, une pièce à la fois.',
		'story_text'      => 'Tout est parti d’une médaille au nom de Jésus, découverte en 2019, qui a fait flasher notre fondatrice. Elle avait grandi entourée de bijoux religieux sans jamais avoir envie de les porter. Holy Moda est née de là : des bijoux religieux qui donnent vraiment envie d’être mis.',
		'story_url'       => '',
		'story_img'       => '',
		'story_caption'   => '',
		'val1_title'      => 'Le respect du sacré',
		'val1_text'       => 'Des designs choisis avec soin, conformes à notre foi, et manipulés avec respect.',
		'val2_title'      => 'La modernité',
		'val2_text'       => 'Dépoussiérer le bijou religieux pour le porter au quotidien, de génération en génération.',
		'val3_title'      => 'L’alignement',
		'val3_text'       => 'Un signe visible de ta foi, en harmonie avec ton style.',
		'val4_title'      => 'La gloire',
		'val4_text'       => 'Ce qui est beau et noble revient au Créateur : chaque pièce reflète sa gloire.',

		'reviews_show'    => true,
		'reviews_title'   => 'Ils nous font confiance',

		'instagram'       => 'https://www.instagram.com/holy_moda_shop/',
		'tiktok'          => 'https://www.tiktok.com/@holymoda.shop',
		'facebook'        => 'https://www.facebook.com/HolyModa',
		'social_handle'   => '@holy_moda_shop',

		'footer_about'    => 'Bijoux religieux et librairie chrétienne, Abidjan.',
		'footer_address'  => '',
		'footer_email'    => '',
		'newsletter_sc'   => '',
		'footer_tagline'  => 'La maison des bijoux glorieux',

		'contact_title'   => 'Prendre contact',
		'contact_lead'    => 'Une question sur un bijou, une commande ou un cadeau ? Écris-nous : nous te répondons avec plaisir.',
		'contact_address' => 'En face du stade d’Angré, Cocody, Abidjan, Côte d’Ivoire',
		'contact_phone'   => '+225 01 52 13 29 93',
		'contact_email'   => 'info@holymoda.com',
		'contact_hours'   => "Lundi – samedi : 8h – 19h\nDimanche : 10h – 18h",
		'contact_map'     => 'Holy Moda, stade d’Angré, Cocody, Abidjan',
		'contact_form'    => '',
		'faq1'            => 'Comment passer commande ?|Ajoute tes bijoux au panier et valide ta commande sur le site, ou écris-nous sur WhatsApp : nous t’aidons à choisir et à commander.',
		'faq2'            => 'Où vous trouver ?|Nous sommes en face du stade d’Angré, à Cocody (Abidjan). Pense à vérifier nos horaires avant de passer.',
		'faq3'            => 'Comment se passe la livraison ?|Les délais et les frais dépendent de ton lieu de livraison. Écris-nous sur WhatsApp avec ton adresse : nous te donnons toutes les informations.',
		'faq4'            => 'Je ne sais pas quel bijou choisir, pouvez-vous m’aider ?|Bien sûr ! Envoie-nous l’occasion (baptême, communion, mariage…) et ton budget sur WhatsApp : nous te proposons une sélection.',

		'product_usp1'    => 'Livraison|Abidjan et intérieur',
		'product_usp2'    => 'Paiement|Mobile Money, à la livraison',
		'product_usp3'    => 'Conseil|Sur WhatsApp',
	);
}

/**
 * Lit une option du thème.
 *
 * @param string $key Clé.
 * @return mixed
 */
function holymoda_opt( $key ) {
	$defaults = holymoda_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
	return get_theme_mod( 'hm_' . $key, $default );
}

/**
 * Transforme une URL relative (/boutique/) en URL absolue du site.
 */
function holymoda_url( $url ) {
	$url = trim( (string) $url );
	if ( '' === $url ) {
		return '';
	}
	if ( 0 === strpos( $url, '/' ) ) {
		return home_url( $url );
	}
	return $url;
}

/**
 * Lien WhatsApp (wa.me) avec message prérempli.
 */
function holymoda_whatsapp_url( $message = '' ) {
	$number = preg_replace( '/\D+/', '', (string) holymoda_opt( 'whatsapp' ) );
	if ( '' === $number ) {
		// Repli : téléphone de la page contact.
		$number = preg_replace( '/\D+/', '', (string) holymoda_opt( 'contact_phone' ) );
	}
	if ( '' === $number ) {
		return '';
	}
	if ( '' === trim( (string) $message ) ) {
		$message = holymoda_opt( 'whatsapp_msg' );
	}
	if ( '' === trim( (string) $message ) ) {
		$defaults = holymoda_defaults();
		$message  = $defaults['whatsapp_msg'];
	}
	return 'https://wa.me/' . $number . '?text=' . rawurlencode( $message );
}

/**
 * Icônes SVG (trait).
 */
function holymoda_icon( $name, $size = 22 ) {
	$paths = array(
		'user'     => '<circle cx="12" cy="8" r="4"/><path d="M4 21c1.5-4 4.5-6 8-6s6.5 2 8 6"/>',
		'bag'      => '<path d="M5 8h14l-1.2 12H6.2z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/>',
		'search'   => '<circle cx="11" cy="11" r="6"/><path d="M20 20l-4.5-4.5"/>',
		'menu'     => '<path d="M4 7h16M4 12h16M4 17h16"/>',
		'close'    => '<path d="M6 6l12 12M18 6L6 18"/>',
		'home'     => '<path d="M4 11l8-6 8 6v9H4z"/>',
		'chat'     => '<path d="M20 11.5a8 8 0 0 1-11.7 7.1L4 20l1.4-4.1A8 8 0 1 1 20 11.5z"/>',
		'grid'     => '<rect x="4" y="4" width="7" height="7"/><rect x="13" y="4" width="7" height="7"/><rect x="4" y="13" width="7" height="7"/><rect x="13" y="13" width="7" height="7"/>',
		'pin'      => '<path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/>',
		'phone'    => '<path d="M5 4h4l1.5 4.5-2.3 1.4a11 11 0 0 0 5.9 5.9l1.4-2.3L20 15v4a1 1 0 0 1-1 1A16 16 0 0 1 4 5a1 1 0 0 1 1-1z"/>',
		'mail'     => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/>',
		'clock'    => '<circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/>',
		'truck'    => '<path d="M3 6h11v10H3zM14 9h4l3 3v4h-7"/><circle cx="7" cy="17.5" r="1.8"/><circle cx="17" cy="17.5" r="1.8"/>',
		'card'     => '<rect x="3" y="6" width="18" height="13" rx="2"/><path d="M3 10h18M7 15h4"/>',
		'spark'    => '<path d="M12 3l2 6.5L20.5 12 14 14.5 12 21l-2-6.5L3.5 12 10 9.5z"/>',
		'arrow'    => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'whatsapp' => '<path d="M4 20l1.3-3.9A8 8 0 1 1 8 19z"/><path d="M9.5 9.5c.3 1.6 1.6 3.2 3.4 4l1.1-1 1.6.7c-.2.9-1 1.6-2 1.5-2.7-.4-5.2-2.9-5.6-5.6-.1-1 .6-1.8 1.5-2l.7 1.6z"/>',
	);
	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}
	return '<svg class="hm-icon" width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths[ $name ] . '</svg>';
}

/**
 * Logo : logo personnalisé WordPress, sinon logo fourni avec le thème.
 */
function holymoda_logo( $class = 'hm-logo' ) {
	if ( has_custom_logo() ) {
		$id  = get_theme_mod( 'custom_logo' );
		$img = wp_get_attachment_image( $id, 'full', false, array( 'class' => $class . '__img', 'alt' => get_bloginfo( 'name' ) ) );
	} else {
		$img = '<img class="' . esc_attr( $class ) . '__img" src="' . esc_url( HOLYMODA_URI . '/assets/img/logo-holymoda.png' ) . '" width="480" height="166" alt="' . esc_attr( get_bloginfo( 'name' ) ) . '">';
	}
	echo '<a class="' . esc_attr( $class ) . '" href="' . esc_url( home_url( '/' ) ) . '" rel="home">' . $img . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput
}

/**
 * Image du Personnalisateur (ID de média) ou bloc vide.
 */
function holymoda_media( $key, $size = 'large', $class = '' ) {
	$id = absint( holymoda_opt( $key ) );
	if ( $id ) {
		return wp_get_attachment_image( $id, $size, false, array( 'class' => $class, 'loading' => 'lazy' ) );
	}
	return '';
}

/**
 * Liste de termes product_cat à partir d'une liste de slugs séparés par des virgules.
 */
function holymoda_terms_from_slugs( $slugs ) {
	$out = array();
	foreach ( array_filter( array_map( 'trim', explode( ',', (string) $slugs ) ) ) as $slug ) {
		$term = get_term_by( 'slug', sanitize_title( $slug ), 'product_cat' );
		if ( $term && ! is_wp_error( $term ) ) {
			$out[] = $term;
		}
	}
	return $out;
}

/**
 * Titre façon « Nos packs. » : point final doré si le titre ne finit pas déjà par une ponctuation.
 */
function holymoda_title( $text ) {
	$text = trim( (string) $text );
	if ( '' === $text ) {
		return '';
	}
	if ( preg_match( '/[.!?…:]$/u', $text ) ) {
		$last = mb_substr( $text, -1, 1, 'UTF-8' );
		return esc_html( mb_substr( $text, 0, -1, 'UTF-8' ) ) . '<span class="hm-dot">' . esc_html( $last ) . '</span>';
	}
	return esc_html( $text ) . '<span class="hm-dot">.</span>';
}

/**
 * Surtitre manuscrit doré.
 */
function holymoda_script( $key ) {
	$text = holymoda_opt( $key );
	if ( $text ) {
		echo '<p class="hm-script hm-gold-shine">' . esc_html( $text ) . '</p>';
	}
}

/**
 * Image d'une catégorie de produits.
 * 1) l'image définie dans Produits › Catégories ;
 * 2) sinon, la photo du produit le plus vendu de la catégorie (ou du plus récent).
 * Le résultat est mis en cache 12 h et vidé à chaque modification de produit.
 *
 * @param WP_Term $term Catégorie.
 * @return int ID de pièce jointe (0 si rien).
 */
function holymoda_term_image_id( $term ) {
	$id = absint( get_term_meta( $term->term_id, 'thumbnail_id', true ) );
	if ( $id ) {
		return $id;
	}
	$key    = 'hm_cat_img_' . $term->term_id;
	$cached = get_transient( $key );
	if ( false !== $cached ) {
		return absint( $cached );
	}
	$base = array(
		'post_type'      => 'product',
		'post_status'    => 'publish',
		'posts_per_page' => 1,
		'fields'         => 'ids',
		'no_found_rows'  => true,
		'meta_query'     => array( array( 'key' => '_thumbnail_id', 'compare' => 'EXISTS' ) ), // phpcs:ignore
		'tax_query'      => array( // phpcs:ignore
			array(
				'taxonomy'         => 'product_cat',
				'field'            => 'term_id',
				'terms'            => $term->term_id,
				'include_children' => true,
			),
		),
	);
	// Le plus vendu…
	$ids = get_posts( array_merge( $base, array( 'meta_key' => 'total_sales', 'orderby' => array( 'meta_value_num' => 'DESC', 'date' => 'DESC' ) ) ) ); // phpcs:ignore
	// …sinon le plus récent.
	if ( ! $ids ) {
		$ids = get_posts( array_merge( $base, array( 'orderby' => 'date', 'order' => 'DESC' ) ) );
	}
	$id = $ids ? absint( get_post_thumbnail_id( $ids[0] ) ) : 0;
	set_transient( $key, $id, 12 * HOUR_IN_SECONDS );
	return $id;
}

add_action(
	'save_post_product',
	function () {
		global $wpdb;
		$wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE '\_transient\_hm\_cat\_img\_%' OR option_name LIKE '\_transient\_timeout\_hm\_cat\_img\_%'" ); // phpcs:ignore
	}
);
