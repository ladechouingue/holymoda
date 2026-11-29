<?php
/**
 * Page d'accueil.
 *
 * @package holymoda
 */

defined( 'ABSPATH' ) || exit;

get_header();

// Accueil Elementor / éditeur si l'option est décochée.
if ( ! holymoda_opt( 'home_custom' ) || ! class_exists( 'WooCommerce' ) ) {
	while ( have_posts() ) {
		the_post();
		the_content();
	}
	get_footer();
	return;
}

// Diapos de la bannière.
$hm_slides = array(
	array(
		'eyebrow' => holymoda_opt( 'hero_eyebrow' ),
		'title'   => holymoda_opt( 'hero_title' ),
		'text'    => holymoda_opt( 'hero_text' ),
		'b1'      => holymoda_opt( 'hero_btn1_label' ),
		'u1'      => holymoda_opt( 'hero_btn1_url' ),
		'b2'      => holymoda_opt( 'hero_btn2_label' ),
		'u2'      => holymoda_opt( 'hero_btn2_url' ),
		'img'     => 'hero_img1',
	),
);
foreach ( array( 2, 3 ) as $hm_n ) {
	if ( trim( (string) holymoda_opt( "slide{$hm_n}_title" ) ) ) {
		$hm_slides[] = array(
			'eyebrow' => holymoda_opt( "slide{$hm_n}_eyebrow" ),
			'title'   => holymoda_opt( "slide{$hm_n}_title" ),
			'text'    => holymoda_opt( "slide{$hm_n}_text" ),
			'b1'      => holymoda_opt( "slide{$hm_n}_btn_label" ),
			'u1'      => holymoda_opt( "slide{$hm_n}_btn_url" ),
			'b2'      => '',
			'u2'      => '',
			'img'     => "slide{$hm_n}_img",
		);
	}
}
$hm_total    = count( $hm_slides );
$hm_duration = max( 3, absint( holymoda_opt( 'slide_duration' ) ) );
?>

<section class="hm-hero2" data-hm-label="Accueil" data-duration="<?php echo esc_attr( $hm_duration ); ?>" aria-roledescription="carrousel" aria-label="<?php esc_attr_e( 'À la une', 'holymoda' ); ?>">
	<?php foreach ( $hm_slides as $hm_i => $hm_s ) : ?>
		<div class="hm-slide<?php echo 0 === $hm_i ? ' is-active' : ''; ?>" role="group" aria-roledescription="diapositive" aria-label="<?php echo esc_attr( ( $hm_i + 1 ) . ' / ' . $hm_total ); ?>"<?php echo 0 === $hm_i ? '' : ' aria-hidden="true"'; ?>>
			<div class="hm-slide__media">
				<?php
				$hm_img = holymoda_media( $hm_s['img'], 'full', 'hm-slide__img' );
				echo $hm_img ? $hm_img : '<div class="hm-slide__img hm-slide__img--empty"></div>'; // phpcs:ignore
				?>
			</div>
			<div class="hm-container hm-slide__inner">
				<div class="hm-slide__text">
					<?php if ( $hm_s['eyebrow'] ) : ?>
						<p class="hm-script hm-gold-shine"><?php echo esc_html( $hm_s['eyebrow'] ); ?></p>
					<?php endif; ?>
					<?php if ( 0 === $hm_i ) : ?>
						<h1 class="hm-slide__title"><?php echo holymoda_title( $hm_s['title'] ); // phpcs:ignore ?></h1>
					<?php else : ?>
						<h2 class="hm-slide__title"><?php echo holymoda_title( $hm_s['title'] ); // phpcs:ignore ?></h2>
					<?php endif; ?>
					<?php if ( $hm_s['text'] ) : ?>
						<p class="hm-slide__lead"><?php echo esc_html( $hm_s['text'] ); ?></p>
					<?php endif; ?>
					<div class="hm-btns">
						<?php if ( $hm_s['b1'] ) : ?>
							<a class="hm-btn hm-btn--gold hm-glow" href="<?php echo esc_url( holymoda_url( $hm_s['u1'] ) ); ?>"><?php echo esc_html( $hm_s['b1'] ); ?></a>
						<?php endif; ?>
						<?php if ( $hm_s['b2'] ) : ?>
							<a class="hm-btn hm-btn--ghost-light" href="<?php echo esc_url( holymoda_url( $hm_s['u2'] ) ); ?>"><?php echo esc_html( $hm_s['b2'] ); ?></a>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</div>
	<?php endforeach; ?>


	<?php if ( $hm_total > 1 ) : ?>
		<div class="hm-hero2__rail">
			<button type="button" class="hm-hero2__pause" aria-label="<?php esc_attr_e( 'Mettre le diaporama en pause', 'holymoda' ); ?>" aria-pressed="false">
				<svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><rect x="6" y="5" width="4" height="14" rx="1"/><rect x="14" y="5" width="4" height="14" rx="1"/></svg>
			</button>
			<strong class="hm-hero2__current">01</strong>
			<span class="hm-hero2__of"><?php echo esc_html( sprintf( '%02d', $hm_total ) ); ?></span>
			<?php foreach ( $hm_slides as $hm_i => $hm_s ) : ?>
				<button type="button" class="hm-hero2__dot<?php echo 0 === $hm_i ? ' is-active' : ''; ?>" data-go="<?php echo (int) $hm_i; ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Aller à la diapositive %d', 'holymoda' ), $hm_i + 1 ) ); ?>"><span></span></button>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
	<a class="hm-hero2__down" href="#hm-after-hero" aria-label="<?php esc_attr_e( 'Faire défiler', 'holymoda' ); ?>"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg></a>
</section>

<?php
$hm_marquee = array_filter( array_map( 'trim', explode( '|', (string) holymoda_opt( 'marquee' ) ) ) );
if ( $hm_marquee ) :
	?>
	<div class="hm-marquee" id="hm-after-hero" aria-label="<?php esc_attr_e( 'Nos engagements', 'holymoda' ); ?>">
		<div class="hm-marquee__track">
			<?php for ( $hm_r = 0; $hm_r < 2; $hm_r++ ) : ?>
				<ul class="hm-marquee__list"<?php echo $hm_r ? ' aria-hidden="true"' : ''; ?>>
					<?php foreach ( $hm_marquee as $hm_item ) : ?>
						<li><?php echo esc_html( $hm_item ); ?><span class="hm-marquee__star" aria-hidden="true">✦</span></li>
					<?php endforeach; ?>
				</ul>
			<?php endfor; ?>
		</div>
	</div>
<?php endif; ?>

<section class="hm-usp hm-reveal" aria-label="<?php esc_attr_e( 'Nos engagements', 'holymoda' ); ?>">
	<div class="hm-container hm-usp__grid hm-stagger">
		<?php for ( $hm_i = 1; $hm_i <= 4; $hm_i++ ) : ?>
			<?php if ( holymoda_opt( "usp{$hm_i}_title" ) ) : ?>
				<div>
					<span class="hm-usp__num"><?php echo esc_html( sprintf( '%02d', $hm_i ) ); ?></span>
					<strong><?php echo esc_html( holymoda_opt( "usp{$hm_i}_title" ) ); ?></strong>
					<span><?php echo esc_html( holymoda_opt( "usp{$hm_i}_text" ) ); ?></span>
				</div>
			<?php endif; ?>
		<?php endfor; ?>
	</div>
</section>

<?php $hm_cats = holymoda_terms_from_slugs( holymoda_opt( 'cats' ) ); ?>
<?php if ( $hm_cats ) : ?>
	<section class="hm-container hm-section hm-reveal" data-hm-label="Univers">
		<?php holymoda_script( 'cats_script' ); ?>
		<h2 class="hm-h2"><?php echo holymoda_title( holymoda_opt( 'cats_title' ) ); // phpcs:ignore ?></h2>
		<div class="hm-cats hm-stagger">
			<?php foreach ( $hm_cats as $hm_n => $hm_term ) : ?>
				<?php $hm_thumb = holymoda_term_image_id( $hm_term ); ?>
				<a class="hm-cat hm-cat--card" href="<?php echo esc_url( get_term_link( $hm_term ) ); ?>">
					<div class="hm-cat__media">
						<?php echo $hm_thumb ? wp_get_attachment_image( $hm_thumb, 'woocommerce_thumbnail', false, array( 'class' => 'hm-cover', 'loading' => 'lazy' ) ) : ''; // phpcs:ignore ?>
						<span class="hm-cat__badge"><?php echo esc_html( sprintf( '%02d', $hm_n + 1 ) ); ?></span>
					</div>
					<div class="hm-cat__body">
						<span class="hm-cat__count"><?php echo esc_html( sprintf( _n( '%d bijou', '%d bijoux', $hm_term->count, 'holymoda' ), $hm_term->count ) ); ?></span>
						<span class="hm-cat__name"><?php echo esc_html( $hm_term->name ); ?></span>
						<span class="hm-cat__go" aria-hidden="true"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
					</div>
				</a>
			<?php endforeach; ?>
		</div>

		<?php $hm_figs = holymoda_terms_from_slugs( holymoda_opt( 'figures' ) ); ?>
		<?php if ( $hm_figs ) : ?>
			<div class="hm-chips hm-chips--figures">
				<span class="hm-chips__label"><?php esc_html_e( 'Par figure :', 'holymoda' ); ?></span>
				<?php foreach ( $hm_figs as $hm_term ) : ?>
					<a class="hm-chip" href="<?php echo esc_url( get_term_link( $hm_term ) ); ?>"><?php echo esc_html( $hm_term->name ); ?></a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</section>
<?php endif; ?>

<section class="hm-section hm-reveal" data-hm-label="Nouveautés">
	<div class="hm-container">
		<div class="hm-section__head">
			<div>
				<?php holymoda_script( 'new_script' ); ?>
				<h2 class="hm-h2"><?php echo holymoda_title( holymoda_opt( 'new_title' ) ); // phpcs:ignore ?></h2>
			</div>
			<div class="hm-carousel__nav">
				<button type="button" class="hm-round" data-dir="-1" aria-label="<?php esc_attr_e( 'Précédent', 'holymoda' ); ?>">←</button>
				<button type="button" class="hm-round hm-round--fill" data-dir="1" aria-label="<?php esc_attr_e( 'Suivant', 'holymoda' ); ?>">→</button>
			</div>
		</div>
	</div>
	<div class="hm-carousel">
		<?php echo do_shortcode( '[products limit="' . absint( holymoda_opt( 'new_count' ) ) . '" columns="4" orderby="date" order="DESC"]' ); // phpcs:ignore ?>
	</div>
	<div class="hm-container hm-center"><a class="hm-link" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'Toute la boutique', 'holymoda' ); ?> →</a></div>
</section>

<?php
if ( holymoda_opt( 'picks_show' ) ) :
	$hm_featured = wc_get_featured_product_ids();
	$hm_sc       = $hm_featured
		? '[products limit="6" columns="3" visibility="featured"]'
		: '[products limit="6" columns="3" best_selling="true"]';
	?>
	<section class="hm-dark hm-reveal" data-hm-label="Coups de cœur">
		<div class="hm-container hm-dark__inner">
			<div class="hm-center">
				<?php holymoda_script( 'picks_script' ); ?>
				<h2 class="hm-h2"><?php echo holymoda_title( holymoda_opt( 'picks_title' ) ); // phpcs:ignore ?></h2>
			</div>
			<div class="hm-stagger-products"><?php echo do_shortcode( $hm_sc ); // phpcs:ignore ?></div>
		</div>
	</section>
<?php endif; ?>

<?php if ( holymoda_opt( 'gift_show' ) ) : ?>
	<section class="hm-container hm-section hm-reveal" data-hm-label="Cadeaux">
		<div class="hm-gift">
			<div class="hm-gift__text">
				<p class="hm-script hm-gold-shine"><?php echo esc_html( holymoda_opt( 'gift_eyebrow' ) ); ?></p>
				<h2 class="hm-h2"><?php echo holymoda_title( holymoda_opt( 'gift_title' ) ); // phpcs:ignore ?></h2>
				<p><?php echo esc_html( holymoda_opt( 'gift_text' ) ); ?></p>
				<div class="hm-btns">
					<?php if ( holymoda_opt( 'gift_btn1_label' ) ) : ?>
						<a class="hm-btn hm-btn--gold hm-glow" href="<?php echo esc_url( holymoda_url( holymoda_opt( 'gift_btn1_url' ) ) ); ?>"><?php echo esc_html( holymoda_opt( 'gift_btn1_label' ) ); ?></a>
					<?php endif; ?>
					<?php if ( holymoda_opt( 'gift_btn2_label' ) ) : ?>
						<a class="hm-btn hm-btn--ghost-light" href="<?php echo esc_url( holymoda_url( holymoda_opt( 'gift_btn2_url' ) ) ); ?>"><?php echo esc_html( holymoda_opt( 'gift_btn2_label' ) ); ?></a>
					<?php endif; ?>
				</div>
			</div>
			<div class="hm-gift__media"><?php echo holymoda_media( 'gift_img', 'large', 'hm-cover hm-drift' ); // phpcs:ignore ?></div>
		</div>
	</section>
<?php endif; ?>

<?php
$hm_books_cat = get_term_by( 'slug', sanitize_title( holymoda_opt( 'books_cat' ) ), 'product_cat' );
if ( $hm_books_cat && ! is_wp_error( $hm_books_cat ) && $hm_books_cat->count ) :
	?>
	<section class="hm-container hm-section hm-books hm-reveal" data-hm-label="Librairie">
		<div class="hm-section__head">
			<div>
				<?php holymoda_script( 'books_script' ); ?>
				<h2 class="hm-h2"><?php echo holymoda_title( holymoda_opt( 'books_title' ) ); // phpcs:ignore ?></h2>
				<p class="hm-muted"><?php echo esc_html( holymoda_opt( 'books_text' ) ); ?></p>
			</div>
			<a class="hm-link" href="<?php echo esc_url( get_term_link( $hm_books_cat ) ); ?>"><?php esc_html_e( 'Toute la librairie', 'holymoda' ); ?> →</a>
		</div>
		<div class="hm-stagger-products"><?php echo do_shortcode( '[products limit="4" columns="4" category="' . esc_attr( $hm_books_cat->slug ) . '" orderby="date" order="DESC"]' ); // phpcs:ignore ?></div>
	</section>
<?php endif; ?>

<?php if ( holymoda_opt( 'story_show' ) ) : ?>
	<section class="hm-story hm-reveal" data-hm-label="Notre histoire">
		<div class="hm-container hm-story__inner">
			<?php $hm_story_img = holymoda_media( 'story_img', 'large', 'hm-cover hm-drift' ); ?>
			<?php if ( $hm_story_img ) : ?>
				<figure class="hm-story__media">
					<?php echo $hm_story_img; // phpcs:ignore ?>
					<?php if ( holymoda_opt( 'story_caption' ) ) : ?>
						<figcaption><?php echo esc_html( holymoda_opt( 'story_caption' ) ); ?></figcaption>
					<?php endif; ?>
				</figure>
			<?php endif; ?>
			<div class="hm-story__text">
				<p class="hm-script hm-gold-shine"><?php esc_html_e( 'Notre histoire', 'holymoda' ); ?></p>
				<h2 class="hm-h2"><?php echo holymoda_title( holymoda_opt( 'story_title' ) ); // phpcs:ignore ?></h2>
				<p><?php echo esc_html( holymoda_opt( 'story_text' ) ); ?></p>
				<?php if ( holymoda_opt( 'story_url' ) ) : ?>
					<a class="hm-btn hm-btn--ghost-light" href="<?php echo esc_url( holymoda_url( holymoda_opt( 'story_url' ) ) ); ?>"><?php esc_html_e( 'Lire notre histoire', 'holymoda' ); ?></a>
				<?php endif; ?>
			</div>
			<div class="hm-values hm-stagger">
				<?php for ( $hm_i = 1; $hm_i <= 4; $hm_i++ ) : ?>
					<?php if ( holymoda_opt( "val{$hm_i}_title" ) ) : ?>
						<div class="hm-value">
							<span class="hm-value__num"><?php echo esc_html( sprintf( '%02d', $hm_i ) ); ?></span>
							<h3><?php echo esc_html( holymoda_opt( "val{$hm_i}_title" ) ); ?></h3>
							<p><?php echo esc_html( holymoda_opt( "val{$hm_i}_text" ) ); ?></p>
						</div>
					<?php endif; ?>
				<?php endfor; ?>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php
if ( holymoda_opt( 'reviews_show' ) ) :
	$hm_reviews = get_comments(
		array(
			'post_type'  => 'product',
			'status'     => 'approve',
			'type'       => 'review',
			'number'     => 3,
			'meta_query' => array( // phpcs:ignore WordPress.DB.SlowDBQuery
				array(
					'key'     => 'rating',
					'value'   => 4,
					'compare' => '>=',
					'type'    => 'NUMERIC',
				),
			),
		)
	);
	if ( $hm_reviews ) :
		?>
		<section class="hm-container hm-section hm-reveal" data-hm-label="Avis">
			<div class="hm-center">
				<?php holymoda_script( 'reviews_script' ); ?>
				<h2 class="hm-h2"><?php echo holymoda_title( holymoda_opt( 'reviews_title' ) ); // phpcs:ignore ?></h2>
			</div>
			<div class="hm-reviews hm-stagger">
				<?php foreach ( $hm_reviews as $hm_review ) : ?>
					<?php $hm_rating = (int) get_comment_meta( $hm_review->comment_ID, 'rating', true ); ?>
					<figure class="hm-review">
						<div class="hm-stars" role="img" aria-label="<?php echo esc_attr( sprintf( __( '%d sur 5', 'holymoda' ), $hm_rating ) ); ?>"><?php echo esc_html( str_repeat( '★', $hm_rating ) ); ?></div>
						<blockquote><?php echo esc_html( wp_trim_words( $hm_review->comment_content, 40 ) ); ?></blockquote>
						<figcaption><strong><?php echo esc_html( $hm_review->comment_author ); ?></strong> · <a href="<?php echo esc_url( get_permalink( $hm_review->comment_post_ID ) ); ?>"><?php echo esc_html( holymoda_soft_case( get_the_title( $hm_review->comment_post_ID ), $hm_review->comment_post_ID ) ); ?></a></figcaption>
					</figure>
				<?php endforeach; ?>
			</div>
		</section>
		<?php
	endif;
endif;
?>

<?php if ( holymoda_opt( 'instagram' ) || holymoda_opt( 'tiktok' ) || holymoda_opt( 'facebook' ) ) : ?>
	<section class="hm-container hm-section hm-social-band hm-reveal" data-hm-label="Réseaux">
		<div>
			<p class="hm-script hm-gold-shine"><?php esc_html_e( 'Suis-nous', 'holymoda' ); ?></p>
			<h2 class="hm-h2"><?php echo esc_html( holymoda_opt( 'social_handle' ) ); ?></h2>
		</div>
		<div class="hm-btns">
			<?php foreach ( array( 'instagram' => 'Instagram', 'tiktok' => 'TikTok', 'facebook' => 'Facebook' ) as $hm_key => $hm_label ) : ?>
				<?php if ( holymoda_opt( $hm_key ) ) : ?>
					<a class="hm-btn hm-btn--ghost" href="<?php echo esc_url( holymoda_opt( $hm_key ) ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $hm_label ); ?></a>
				<?php endif; ?>
			<?php endforeach; ?>
		</div>
	</section>
<?php endif; ?>

<?php
get_footer();
