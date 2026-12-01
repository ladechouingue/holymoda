<?php
/**
 * Réglages du Personnalisateur : Apparence › Personnaliser › Holy Moda.
 *
 * @package holymoda
 */

defined( 'ABSPATH' ) || exit;

/**
 * Description des réglages, par section.
 * Types : text, textarea, url, checkbox, number, image.
 */
function holymoda_customizer_spec() {
	return array(
		'hm_general' => array(
			'title'  => 'Général & WhatsApp',
			'fields' => array(
				'topbar_text'  => array( 'text', 'Bandeau du haut (laisser vide pour le masquer)' ),
				'whatsapp'     => array( 'text', 'Numéro WhatsApp (format international, ex. 2250700000000)' ),
				'whatsapp_msg' => array( 'textarea', 'Message WhatsApp prérempli' ),
				'home_custom'  => array( 'checkbox', 'Utiliser l’accueil du thème (décocher pour afficher le contenu de la page d’accueil, ex. Elementor)' ),
			),
		),
		'hm_hero'    => array(
			'title'  => 'Accueil — Bannière',
			'fields' => array(
				'hero_eyebrow'    => array( 'text', 'Surtitre' ),
				'hero_title'      => array( 'textarea', 'Titre' ),
				'hero_text'       => array( 'textarea', 'Texte' ),
				'hero_btn1_label' => array( 'text', 'Bouton 1 — texte' ),
				'hero_btn1_url'   => array( 'text', 'Bouton 1 — lien' ),
				'hero_btn2_label' => array( 'text', 'Bouton 2 — texte' ),
				'hero_btn2_url'   => array( 'text', 'Bouton 2 — lien' ),
				'hero_img1'       => array( 'image', 'Grande photo (portrait, min. 900×1200)' ),
				'hero_img2'       => array( 'image', '(non utilisé depuis la v1.1)' ),
				'slide2_eyebrow'   => array( 'text', 'Diapo 2 — surtitre' ),
				'slide2_title'     => array( 'textarea', 'Diapo 2 — titre (vide = pas de diapo 2)' ),
				'slide2_text'      => array( 'textarea', 'Diapo 2 — texte' ),
				'slide2_btn_label' => array( 'text', 'Diapo 2 — bouton' ),
				'slide2_btn_url'   => array( 'text', 'Diapo 2 — lien' ),
				'slide2_img'       => array( 'image', 'Diapo 2 — photo' ),
				'slide3_eyebrow'   => array( 'text', 'Diapo 3 — surtitre' ),
				'slide3_title'     => array( 'textarea', 'Diapo 3 — titre (vide = pas de diapo 3)' ),
				'slide3_text'      => array( 'textarea', 'Diapo 3 — texte' ),
				'slide3_btn_label' => array( 'text', 'Diapo 3 — bouton' ),
				'slide3_btn_url'   => array( 'text', 'Diapo 3 — lien' ),
				'slide3_img'       => array( 'image', 'Diapo 3 — photo' ),
				'slide_duration'   => array( 'number', 'Durée d’une diapo (secondes)' ),
				'marquee'          => array( 'textarea', 'Bandeau défilant (éléments séparés par |)' ),
			),
		),
		'hm_usp'     => array(
			'title'  => 'Accueil — Engagements',
			'fields' => array(
				'usp1_title' => array( 'text', 'Engagement 1 — titre' ),
				'usp1_text'  => array( 'text', 'Engagement 1 — texte' ),
				'usp2_title' => array( 'text', 'Engagement 2 — titre' ),
				'usp2_text'  => array( 'text', 'Engagement 2 — texte' ),
				'usp3_title' => array( 'text', 'Engagement 3 — titre' ),
				'usp3_text'  => array( 'text', 'Engagement 3 — texte' ),
				'usp4_title' => array( 'text', 'Engagement 4 — titre' ),
				'usp4_text'  => array( 'text', 'Engagement 4 — texte' ),
			),
		),
		'hm_sections' => array(
			'title'  => 'Accueil — Catégories & produits',
			'fields' => array(
				'cats_script'     => array( 'text', 'Catégories — surtitre manuscrit' ),
				'cats_title'      => array( 'text', 'Titre des catégories' ),
				'cats'            => array( 'text', 'Catégories en vignettes (slugs séparés par des virgules ; l’image vient de la catégorie)' ),
				'figures'         => array( 'text', '« Par figure » : slugs de catégories séparés par des virgules' ),
				'new_script'      => array( 'text', 'Nouveautés — surtitre manuscrit' ),
				'new_title'       => array( 'text', 'Titre des nouveautés' ),
				'new_count'       => array( 'number', 'Nombre de nouveautés' ),
				'picks_show'      => array( 'checkbox', 'Afficher « Coups de cœur » (produits mis en avant ★, sinon meilleures ventes)' ),
				'picks_script'    => array( 'text', 'Coups de cœur — surtitre manuscrit' ),
				'picks_title'     => array( 'text', 'Coups de cœur — titre' ),
				'gift_show'       => array( 'checkbox', 'Afficher le bloc cadeaux' ),
				'gift_eyebrow'    => array( 'text', 'Cadeaux — surtitre' ),
				'gift_title'      => array( 'text', 'Cadeaux — titre' ),
				'gift_text'       => array( 'textarea', 'Cadeaux — texte' ),
				'gift_btn1_label' => array( 'text', 'Cadeaux — bouton 1' ),
				'gift_btn1_url'   => array( 'text', 'Cadeaux — lien 1' ),
				'gift_btn2_label' => array( 'text', 'Cadeaux — bouton 2' ),
				'gift_btn2_url'   => array( 'text', 'Cadeaux — lien 2' ),
				'gift_img'        => array( 'image', 'Cadeaux — photo' ),
				'books_script'    => array( 'text', 'Librairie — surtitre manuscrit' ),
				'books_title'     => array( 'text', 'Librairie — titre' ),
				'books_text'      => array( 'text', 'Librairie — texte' ),
				'books_cat'       => array( 'text', 'Librairie — slug de la catégorie' ),
				'reviews_show'    => array( 'checkbox', 'Afficher les avis clients (avis produits WooCommerce approuvés)' ),
				'reviews_script'  => array( 'text', 'Avis — surtitre manuscrit' ),
				'reviews_title'   => array( 'text', 'Avis — titre' ),
			),
		),
		'hm_story'   => array(
			'title'  => 'Accueil — Notre histoire',
			'fields' => array(
				'story_show'  => array( 'checkbox', 'Afficher la section' ),
				'story_title' => array( 'text', 'Titre' ),
				'story_text'  => array( 'textarea', 'Texte' ),
				'story_url'   => array( 'text', 'Lien « Lire notre histoire » (page)' ),
				'story_img'   => array( 'image', 'Photo (fondatrice)' ),
				'story_caption' => array( 'text', 'Légende de la photo' ),
				'val1_title'  => array( 'text', 'Valeur 1 — titre' ),
				'val1_text'   => array( 'textarea', 'Valeur 1 — texte' ),
				'val2_title'  => array( 'text', 'Valeur 2 — titre' ),
				'val2_text'   => array( 'textarea', 'Valeur 2 — texte' ),
				'val3_title'  => array( 'text', 'Valeur 3 — titre' ),
				'val3_text'   => array( 'textarea', 'Valeur 3 — texte' ),
				'val4_title'  => array( 'text', 'Valeur 4 — titre' ),
				'val4_text'   => array( 'textarea', 'Valeur 4 — texte' ),
			),
		),
		'hm_footer'  => array(
			'title'  => 'Réseaux & pied de page',
			'fields' => array(
				'social_handle'  => array( 'text', 'Compte affiché (ex. @holy_moda_shop)' ),
				'instagram'      => array( 'url', 'Instagram' ),
				'tiktok'         => array( 'url', 'TikTok' ),
				'facebook'       => array( 'url', 'Facebook' ),
				'footer_about'   => array( 'textarea', 'Texte de présentation' ),
				'footer_address' => array( 'textarea', 'Adresse / point de retrait' ),
				'footer_email'   => array( 'text', 'E-mail de contact' ),
				'newsletter_sc'  => array( 'text', 'Shortcode newsletter (ex. MailPoet) — vide = bloc masqué' ),
				'footer_tagline' => array( 'text', 'Signature du copyright' ),
			),
		),
		'hm_contact' => array(
			'title'  => 'Page contact',
			'fields' => array(
				'contact_title'   => array( 'text', 'Titre' ),
				'contact_lead'    => array( 'textarea', 'Texte d’introduction' ),
				'contact_address' => array( 'textarea', 'Adresse' ),
				'contact_phone'   => array( 'text', 'Téléphone' ),
				'contact_email'   => array( 'text', 'E-mail' ),
				'contact_hours'   => array( 'textarea', 'Horaires (une ligne par jour)' ),
				'contact_map'     => array( 'text', 'Recherche Google Maps (adresse ou nom du lieu) — vide = carte masquée' ),
				'contact_form'    => array( 'text', 'Shortcode du formulaire (vide = premier formulaire WPForms)' ),
				'faq1'            => array( 'textarea', 'Question 1 (Question|Réponse)' ),
				'faq2'            => array( 'textarea', 'Question 2 (Question|Réponse)' ),
				'faq3'            => array( 'textarea', 'Question 3 (Question|Réponse)' ),
				'faq4'            => array( 'textarea', 'Question 4 (Question|Réponse)' ),
			),
		),
		'hm_product' => array(
			'title'  => 'Fiche produit',
			'fields' => array(
				'product_usp1' => array( 'text', 'Encart 1 (Titre|Texte)' ),
				'product_usp2' => array( 'text', 'Encart 2 (Titre|Texte)' ),
				'product_usp3' => array( 'text', 'Encart 3 (Titre|Texte)' ),
			),
		),
	);
}

/**
 * Enregistre panneau, sections, réglages et contrôles.
 *
 * @param WP_Customize_Manager $wp_customize Gestionnaire.
 */
function holymoda_customize_register( $wp_customize ) {
	$defaults = holymoda_defaults();

	$wp_customize->add_panel(
		'holymoda',
		array(
			'title'    => 'Holy Moda',
			'priority' => 30,
		)
	);

	$priority = 10;
	foreach ( holymoda_customizer_spec() as $section_id => $section ) {
		$wp_customize->add_section(
			$section_id,
			array(
				'title'    => $section['title'],
				'panel'    => 'holymoda',
				'priority' => $priority,
			)
		);
		$priority += 10;

		foreach ( $section['fields'] as $key => $field ) {
			list( $type, $label ) = $field;
			$setting_id           = 'hm_' . $key;

			switch ( $type ) {
				case 'checkbox':
					$sanitize = 'holymoda_sanitize_checkbox';
					break;
				case 'number':
				case 'image':
					$sanitize = 'absint';
					break;
				case 'url':
					$sanitize = 'esc_url_raw';
					break;
				case 'textarea':
					$sanitize = 'sanitize_textarea_field';
					break;
				default:
					$sanitize = 'sanitize_text_field';
			}

			$wp_customize->add_setting(
				$setting_id,
				array(
					'default'           => isset( $defaults[ $key ] ) ? $defaults[ $key ] : '',
					'sanitize_callback' => $sanitize,
					'transport'         => 'refresh',
				)
			);

			if ( 'image' === $type ) {
				$wp_customize->add_control(
					new WP_Customize_Media_Control(
						$wp_customize,
						$setting_id,
						array(
							'label'     => $label,
							'section'   => $section_id,
							'mime_type' => 'image',
						)
					)
				);
			} else {
				$wp_customize->add_control(
					$setting_id,
					array(
						'label'   => $label,
						'section' => $section_id,
						'type'    => $type,
					)
				);
			}
		}
	}
}
add_action( 'customize_register', 'holymoda_customize_register' );

/**
 * Nettoie une case à cocher.
 */
function holymoda_sanitize_checkbox( $value ) {
	return (bool) $value;
}
