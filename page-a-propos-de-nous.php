<?php
/**
 * Page « À propos de nous » (slug : a-propos-de-nous).
 *
 * WordPress utilise ce gabarit automatiquement pour la page dont l'adresse est /a-propos-de-nous/.
 * Les photos et les valeurs se règlent dans Apparence › Personnaliser › Holy Moda.
 *
 * @package holymoda
 */

defined( 'ABSPATH' ) || exit;

get_header();

$hm_hero_img  = holymoda_media( 'slide2_img', 'full', 'hm-cover hm-about-hero__img' );
if ( ! $hm_hero_img ) {
	$hm_hero_img = holymoda_media( 'hero_img1', 'full', 'hm-cover hm-about-hero__img' );
}
$hm_story_img = holymoda_media( 'story_img', 'large', 'hm-cover hm-drift' );
$hm_side_img  = holymoda_media( 'gift_img', 'large', 'hm-cover hm-drift' );
$hm_shop      = class_exists( 'WooCommerce' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
$hm_wa        = holymoda_whatsapp_url( holymoda_opt( 'whatsapp_msg' ) );
?>

<section class="hm-about-hero" data-hm-label="À propos">
	<div class="hm-about-hero__media"><?php echo $hm_hero_img ? $hm_hero_img : '<div class="hm-slide__img--empty hm-cover"></div>'; // phpcs:ignore ?></div>
	<div class="hm-container hm-about-hero__inner">
		<div class="hm-about-hero__text">
			<p class="hm-script hm-gold-shine"><?php esc_html_e( 'À propos de nous', 'holymoda' ); ?></p>
			<h1 class="hm-slide__title"><?php echo holymoda_title( 'La maison des bijoux glorieux' ); // phpcs:ignore ?></h1>
			<p class="hm-slide__lead"><?php esc_html_e( 'Holy Moda crée des bijoux religieux élégants et modernes, pour que chaque chrétien puisse porter sa foi avec fierté, au quotidien.', 'holymoda' ); ?></p>
			<nav class="hm-about-anchors" aria-label="<?php esc_attr_e( 'Sur cette page', 'holymoda' ); ?>">
				<a href="#notre-histoire"><?php esc_html_e( 'Notre histoire', 'holymoda' ); ?></a>
				<a href="#notre-raison-d-etre"><?php esc_html_e( 'Notre raison d’être', 'holymoda' ); ?></a>
				<a href="#nos-valeurs"><?php esc_html_e( 'Nos valeurs', 'holymoda' ); ?></a>
			</nav>
		</div>
	</div>
</section>

<section id="notre-histoire" class="hm-container hm-section hm-about-story hm-reveal" data-hm-label="Notre histoire">
	<div class="hm-about-story__head">
		<p class="hm-script hm-gold-shine"><?php esc_html_e( 'Notre histoire', 'holymoda' ); ?></p>
		<h2 class="hm-h2"><?php echo holymoda_title( 'Tout est parti d’une médaille' ); // phpcs:ignore ?></h2>
	</div>
	<div class="hm-about-story__grid">
		<ol class="hm-timeline hm-stagger">
			<li>
				<span class="hm-timeline__tag"><?php esc_html_e( 'Avant', 'holymoda' ); ?></span>
				<h3><?php esc_html_e( 'Une enfance entourée de bijoux religieux', 'holymoda' ); ?></h3>
				<p><?php esc_html_e( 'Notre fondatrice a grandi auprès de sa mère, qui vendait des bijoux religieux. Elle les voyait chaque jour… sans jamais avoir envie de les porter.', 'holymoda' ); ?></p>
			</li>
			<li>
				<span class="hm-timeline__tag">2019</span>
				<h3><?php esc_html_e( 'La médaille qui a tout changé', 'holymoda' ); ?></h3>
				<p><?php esc_html_e( 'Elle découvre une médaille au nom de Jésus, au design différent de tout ce qu’elle connaissait. Pour la première fois, un bijou religieux lui donne envie d’être porté.', 'holymoda' ); ?></p>
			</li>
			<li>
				<span class="hm-timeline__tag"><?php esc_html_e( 'Aujourd’hui', 'holymoda' ); ?></span>
				<h3><?php esc_html_e( 'Holy Moda est née', 'holymoda' ); ?></h3>
				<p><?php esc_html_e( 'Elle se lance dans la vente de bijoux religieux aux designs plus singuliers, avec une idée simple : des bijoux de foi qu’on a vraiment envie de mettre.', 'holymoda' ); ?></p>
			</li>
		</ol>
		<?php if ( $hm_story_img ) : ?>
			<figure class="hm-about-story__media"><?php echo $hm_story_img; // phpcs:ignore ?></figure>
		<?php endif; ?>
	</div>
</section>

<section id="notre-raison-d-etre" class="hm-about-purpose hm-reveal" data-hm-label="Raison d’être">
	<div class="hm-container hm-section">
		<div class="hm-center">
			<p class="hm-script hm-gold-shine"><?php esc_html_e( 'Pourquoi nous existons', 'holymoda' ); ?></p>
			<h2 class="hm-h2"><?php echo holymoda_title( 'Notre raison d’être' ); // phpcs:ignore ?></h2>
		</div>
		<div class="hm-about-mission">
			<span class="hm-about-mission__label"><?php esc_html_e( 'Notre mission', 'holymoda' ); ?></span>
			<p><?php esc_html_e( 'Rendre le bijou religieux plus attrayant et plus moderne, pour que chaque chrétien puisse exprimer sa foi à travers ses bijoux et ses accessoires.', 'holymoda' ); ?></p>
		</div>
		<div class="hm-about-purpose__grid hm-stagger">
			<div class="hm-about-card">
				<h3><?php esc_html_e( 'Qui nous sommes', 'holymoda' ); ?></h3>
				<p><?php esc_html_e( 'Une maison de bijoux religieux qui veut devenir la référence du bijou de foi : des pièces pensées pour être portées avec fierté, à l’église comme au quotidien.', 'holymoda' ); ?></p>
				<?php if ( $hm_side_img ) : ?>
					<div class="hm-about-card__media"><?php echo $hm_side_img; // phpcs:ignore ?></div>
				<?php endif; ?>
			</div>
			<div class="hm-about-card">
				<h3><?php esc_html_e( 'Ce qui nous rend uniques', 'holymoda' ); ?></h3>
				<ul class="hm-checks">
					<li><strong><?php esc_html_e( '3 qualités de matières', 'holymoda' ); ?></strong> <?php esc_html_e( 'pour que chacun trouve le bijou qui lui correspond.', 'holymoda' ); ?></li>
					<li><strong><?php esc_html_e( 'Uniquement des symboles religieux', 'holymoda' ); ?></strong> <?php esc_html_e( 'comme source d’inspiration.', 'holymoda' ); ?></li>
					<li><strong><?php esc_html_e( 'Une vraie connaissance du religieux', 'holymoda' ); ?></strong> <?php esc_html_e( 'alliée au sens de la mode.', 'holymoda' ); ?></li>
					<li><strong><?php esc_html_e( 'Des designs originaux', 'holymoda' ); ?></strong> <?php esc_html_e( 'qu’on ne trouve pas ailleurs.', 'holymoda' ); ?></li>
					<li><strong><?php esc_html_e( 'Des ateliers choisis avec soin', 'holymoda' ); ?></strong> <?php esc_html_e( 'qui respectent les standards internationaux.', 'holymoda' ); ?></li>
				</ul>
			</div>
		</div>
	</div>
</section>

<section class="hm-dark hm-about-manifesto hm-reveal" data-hm-label="Manifeste">
	<div class="hm-container hm-dark__inner hm-center">
		<p class="hm-script hm-gold-shine"><?php esc_html_e( 'Notre manifeste', 'holymoda' ); ?></p>
		<div class="hm-about-manifesto__text">
			<p><?php esc_html_e( 'À toi qui portes un signe de foi par conviction, et non par habitude.', 'holymoda' ); ?></p>
			<p><?php esc_html_e( 'À toi qui veux honorer ce en quoi tu crois, sans renoncer à l’élégance.', 'holymoda' ); ?></p>
			<p><?php esc_html_e( 'Nous créons pour toi des pièces qui respectent ta foi et la portent avec style.', 'holymoda' ); ?></p>
		</div>
		<p class="hm-about-promise"><?php echo holymoda_title( 'Tu n’as jamais été aussi fier d’être chrétien' ); // phpcs:ignore ?></p>
	</div>
</section>

<section id="nos-valeurs" class="hm-container hm-section hm-reveal" data-hm-label="Nos valeurs">
	<div class="hm-center">
		<p class="hm-script hm-gold-shine"><?php esc_html_e( 'Ce qui nous guide', 'holymoda' ); ?></p>
		<h2 class="hm-h2"><?php echo holymoda_title( 'Nos valeurs' ); // phpcs:ignore ?></h2>
	</div>
	<div class="hm-about-values hm-stagger">
		<?php for ( $hm_i = 1; $hm_i <= 4; $hm_i++ ) : ?>
			<?php if ( holymoda_opt( "val{$hm_i}_title" ) ) : ?>
				<div class="hm-about-value">
					<span class="hm-value__num"><?php echo esc_html( sprintf( '%02d', $hm_i ) ); ?></span>
					<h3><?php echo esc_html( holymoda_opt( "val{$hm_i}_title" ) ); ?></h3>
					<p><?php echo esc_html( holymoda_opt( "val{$hm_i}_text" ) ); ?></p>
				</div>
			<?php endif; ?>
		<?php endfor; ?>
	</div>
</section>

<div class="hm-marquee hm-about-nick" aria-label="<?php esc_attr_e( 'Nos surnoms en Côte d’Ivoire', 'holymoda' ); ?>">
	<div class="hm-marquee__track">
		<?php for ( $hm_r = 0; $hm_r < 2; $hm_r++ ) : ?>
			<ul class="hm-marquee__list"<?php echo $hm_r ? ' aria-hidden="true"' : ''; ?>>
				<?php for ( $hm_k = 0; $hm_k < 2; $hm_k++ ) : ?>
					<li><?php esc_html_e( 'Chez nous, on dit…', 'holymoda' ); ?><span class="hm-marquee__star" aria-hidden="true">✦</span></li>
					<li><?php esc_html_e( 'La maison des bijoux religieux glorieux', 'holymoda' ); ?><span class="hm-marquee__star" aria-hidden="true">✦</span></li>
					<li><?php esc_html_e( 'Les bijoux glorieux', 'holymoda' ); ?><span class="hm-marquee__star" aria-hidden="true">✦</span></li>
				<?php endfor; ?>
			</ul>
		<?php endfor; ?>
	</div>
</div>

<section class="hm-container hm-section hm-about-cta hm-reveal" data-hm-label="Nous rejoindre">
	<div class="hm-about-cta__box">
		<div>
			<p class="hm-script hm-gold-shine"><?php esc_html_e( 'À toi de jouer', 'holymoda' ); ?></p>
			<h2 class="hm-h2"><?php echo holymoda_title( 'Porte ta foi avec fierté' ); // phpcs:ignore ?></h2>
			<p><?php esc_html_e( 'Découvre nos médailles, croix, chapelets et bracelets, ou écris-nous pour un conseil personnalisé.', 'holymoda' ); ?></p>
		</div>
		<div class="hm-btns">
			<a class="hm-btn hm-btn--gold hm-glow" href="<?php echo esc_url( $hm_shop ); ?>"><?php esc_html_e( 'Découvrir les bijoux', 'holymoda' ); ?></a>
			<?php if ( $hm_wa ) : ?>
				<a class="hm-btn hm-btn--ghost-light" href="<?php echo esc_url( $hm_wa ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Nous écrire sur WhatsApp', 'holymoda' ); ?></a>
			<?php endif; ?>
		</div>
	</div>
</section>

<?php
get_footer();
