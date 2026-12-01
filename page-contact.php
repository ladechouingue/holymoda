<?php
/**
 * Page « Nous contacter » (slug : contact).
 *
 * Coordonnées, horaires, carte et questions fréquentes : Apparence › Personnaliser › Holy Moda › Page contact.
 *
 * @package holymoda
 */

defined( 'ABSPATH' ) || exit;

get_header();

$hm_img     = holymoda_media( 'hero_img1', 'large', 'hm-cover hm-contact-hero__img' );
$hm_address = trim( (string) holymoda_opt( 'contact_address' ) );
$hm_phone   = trim( (string) holymoda_opt( 'contact_phone' ) );
$hm_email   = trim( (string) holymoda_opt( 'contact_email' ) );
$hm_hours   = array_filter( array_map( 'trim', explode( "\n", (string) holymoda_opt( 'contact_hours' ) ) ) );
$hm_map     = trim( (string) holymoda_opt( 'contact_map' ) );
$hm_wa      = holymoda_whatsapp_url( holymoda_opt( 'whatsapp_msg' ) );

// Formulaire : shortcode choisi, sinon premier formulaire WPForms du site.
$hm_form_sc = trim( (string) holymoda_opt( 'contact_form' ) );
if ( '' === $hm_form_sc && post_type_exists( 'wpforms' ) ) {
	$hm_forms = get_posts(
		array(
			'post_type'   => 'wpforms',
			'numberposts' => 1,
			'orderby'     => 'ID',
			'order'       => 'ASC',
			'fields'      => 'ids',
		)
	);
	if ( $hm_forms ) {
		$hm_form_sc = '[wpforms id="' . (int) $hm_forms[0] . '" title="false" description="false"]';
	}
}
$hm_form = $hm_form_sc ? do_shortcode( $hm_form_sc ) : '';

$hm_faq = array();
for ( $hm_i = 1; $hm_i <= 4; $hm_i++ ) {
	$hm_raw = trim( (string) holymoda_opt( "faq{$hm_i}" ) );
	if ( '' !== $hm_raw ) {
		$hm_parts = array_map( 'trim', explode( '|', $hm_raw, 2 ) );
		$hm_faq[] = array( $hm_parts[0], isset( $hm_parts[1] ) ? $hm_parts[1] : '' );
	}
}
?>

<section class="hm-contact-hero" data-hm-label="Contact">
	<div class="hm-container hm-contact-hero__inner">
		<div class="hm-contact-hero__text">
			<p class="hm-script hm-gold-shine"><?php esc_html_e( 'À ton écoute', 'holymoda' ); ?></p>
			<h1 class="hm-slide__title"><?php echo holymoda_title( holymoda_opt( 'contact_title' ) ); // phpcs:ignore ?></h1>
			<p class="hm-slide__lead"><?php echo esc_html( holymoda_opt( 'contact_lead' ) ); ?></p>
			<div class="hm-btns">
				<?php if ( $hm_wa ) : ?>
					<a class="hm-btn hm-btn--gold hm-glow" href="<?php echo esc_url( $hm_wa ); ?>" target="_blank" rel="noopener"><?php echo holymoda_icon( 'whatsapp', 20 ); // phpcs:ignore ?><?php esc_html_e( 'Écrire sur WhatsApp', 'holymoda' ); ?></a>
				<?php endif; ?>
				<?php if ( $hm_form ) : ?>
					<a class="hm-btn hm-btn--ghost-light" href="#hm-contact-form"><?php esc_html_e( 'Envoyer un message', 'holymoda' ); ?></a>
				<?php endif; ?>
			</div>
		</div>
		<?php if ( $hm_img ) : ?>
			<div class="hm-contact-hero__media"><?php echo $hm_img; // phpcs:ignore ?></div>
		<?php endif; ?>
	</div>
</section>

<section class="hm-container hm-contact-cards hm-stagger hm-reveal" aria-label="<?php esc_attr_e( 'Nos coordonnées', 'holymoda' ); ?>">
	<?php if ( $hm_address ) : ?>
		<a class="hm-contact-card" href="<?php echo esc_url( 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( $hm_map ? $hm_map : $hm_address ) ); ?>" target="_blank" rel="noopener">
			<span class="hm-contact-card__icon"><?php echo holymoda_icon( 'pin', 24 ); // phpcs:ignore ?></span>
			<span class="hm-contact-card__label"><?php esc_html_e( 'Nous trouver', 'holymoda' ); ?></span>
			<span class="hm-contact-card__value"><?php echo esc_html( $hm_address ); ?></span>
			<span class="hm-contact-card__more"><?php esc_html_e( 'Itinéraire', 'holymoda' ); ?> →</span>
		</a>
	<?php endif; ?>
	<?php if ( $hm_phone ) : ?>
		<a class="hm-contact-card" href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $hm_phone ) ); ?>">
			<span class="hm-contact-card__icon"><?php echo holymoda_icon( 'phone', 24 ); // phpcs:ignore ?></span>
			<span class="hm-contact-card__label"><?php esc_html_e( 'Appeler', 'holymoda' ); ?></span>
			<span class="hm-contact-card__value"><?php echo esc_html( $hm_phone ); ?></span>
			<span class="hm-contact-card__more"><?php esc_html_e( 'Appeler maintenant', 'holymoda' ); ?> →</span>
		</a>
	<?php endif; ?>
	<?php if ( $hm_email ) : ?>
		<a class="hm-contact-card" href="mailto:<?php echo esc_attr( antispambot( $hm_email ) ); ?>">
			<span class="hm-contact-card__icon"><?php echo holymoda_icon( 'mail', 24 ); // phpcs:ignore ?></span>
			<span class="hm-contact-card__label"><?php esc_html_e( 'Écrire', 'holymoda' ); ?></span>
			<span class="hm-contact-card__value"><?php echo esc_html( antispambot( $hm_email ) ); ?></span>
			<span class="hm-contact-card__more"><?php esc_html_e( 'Envoyer un e-mail', 'holymoda' ); ?> →</span>
		</a>
	<?php endif; ?>
	<?php if ( $hm_hours ) : ?>
		<div class="hm-contact-card">
			<span class="hm-contact-card__icon"><?php echo holymoda_icon( 'clock', 24 ); // phpcs:ignore ?></span>
			<span class="hm-contact-card__label"><?php esc_html_e( 'Horaires', 'holymoda' ); ?></span>
			<span class="hm-contact-card__value">
				<?php foreach ( $hm_hours as $hm_line ) : ?>
					<span class="hm-contact-card__line"><?php echo esc_html( $hm_line ); ?></span>
				<?php endforeach; ?>
			</span>
		</div>
	<?php endif; ?>
</section>

<section class="hm-container hm-section hm-contact-main hm-reveal" data-hm-label="Message">
	<div id="hm-contact-form" class="hm-contact-form">
		<p class="hm-script hm-gold-shine"><?php esc_html_e( 'Un message ?', 'holymoda' ); ?></p>
		<h2 class="hm-h2"><?php echo holymoda_title( 'Écris-nous' ); // phpcs:ignore ?></h2>
		<p class="hm-contact-form__intro"><?php esc_html_e( 'Remplis ce formulaire, nous te répondons par e-mail au plus vite.', 'holymoda' ); ?></p>
		<?php if ( $hm_form ) : ?>
			<div class="hm-form"><?php echo $hm_form; // phpcs:ignore ?></div>
		<?php elseif ( $hm_wa ) : ?>
			<a class="hm-btn hm-btn--gold" href="<?php echo esc_url( $hm_wa ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Nous écrire sur WhatsApp', 'holymoda' ); ?></a>
		<?php endif; ?>
	</div>

	<aside class="hm-contact-side">
		<?php if ( $hm_wa ) : ?>
			<div class="hm-contact-wa">
				<span class="hm-contact-wa__icon"><?php echo holymoda_icon( 'whatsapp', 28 ); // phpcs:ignore ?></span>
				<h3><?php esc_html_e( 'Le plus rapide : WhatsApp', 'holymoda' ); ?></h3>
				<p><?php esc_html_e( 'Envoie-nous la photo ou le nom du bijou qui te plaît : on te conseille et on prépare ta commande.', 'holymoda' ); ?></p>
				<a class="hm-btn hm-btn--gold" href="<?php echo esc_url( $hm_wa ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Ouvrir WhatsApp', 'holymoda' ); ?></a>
			</div>
		<?php endif; ?>
		<?php
		$hm_socials = array(
			'instagram' => 'Instagram',
			'tiktok'    => 'TikTok',
			'facebook'  => 'Facebook',
		);
		$hm_has_social = false;
		foreach ( $hm_socials as $hm_k => $hm_l ) {
			if ( holymoda_opt( $hm_k ) ) {
				$hm_has_social = true;
			}
		}
		?>
		<?php if ( $hm_has_social ) : ?>
			<div class="hm-contact-social">
				<h3><?php esc_html_e( 'Suis-nous', 'holymoda' ); ?></h3>
				<?php if ( holymoda_opt( 'social_handle' ) ) : ?>
					<p><?php echo esc_html( holymoda_opt( 'social_handle' ) ); ?></p>
				<?php endif; ?>
				<div class="hm-contact-social__links">
					<?php foreach ( $hm_socials as $hm_k => $hm_l ) : ?>
						<?php if ( holymoda_opt( $hm_k ) ) : ?>
							<a href="<?php echo esc_url( holymoda_opt( $hm_k ) ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $hm_l ); ?></a>
						<?php endif; ?>
					<?php endforeach; ?>
				</div>
			</div>
		<?php endif; ?>
	</aside>
</section>

<?php if ( $hm_map ) : ?>
	<section class="hm-container hm-contact-map hm-reveal" data-hm-label="Carte">
		<iframe title="<?php esc_attr_e( 'Plan d’accès Holy Moda', 'holymoda' ); ?>" src="<?php echo esc_url( 'https://maps.google.com/maps?q=' . rawurlencode( $hm_map ) . '&z=15&output=embed' ); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
	</section>
<?php endif; ?>

<?php if ( $hm_faq ) : ?>
	<section class="hm-container hm-section hm-contact-faq hm-reveal" data-hm-label="Questions">
		<div class="hm-center">
			<p class="hm-script hm-gold-shine"><?php esc_html_e( 'Questions fréquentes', 'holymoda' ); ?></p>
			<h2 class="hm-h2"><?php echo holymoda_title( 'Vous avez une question ?' ); // phpcs:ignore ?></h2>
		</div>
		<div class="hm-faq">
			<?php foreach ( $hm_faq as $hm_n => $hm_item ) : ?>
				<details class="hm-faq__item"<?php echo 0 === $hm_n ? ' open' : ''; ?>>
					<summary><?php echo esc_html( $hm_item[0] ); ?><span class="hm-faq__plus" aria-hidden="true"></span></summary>
					<?php if ( $hm_item[1] ) : ?>
						<p><?php echo esc_html( $hm_item[1] ); ?></p>
					<?php endif; ?>
				</details>
			<?php endforeach; ?>
		</div>
	</section>
<?php endif; ?>

<?php
get_footer();
