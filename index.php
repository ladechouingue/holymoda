<?php
/**
 * Gabarit par défaut (articles, archives, recherche).
 *
 * @package holymoda
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<div class="hm-container hm-page">
	<?php if ( is_singular() ) : ?>
		<?php while ( have_posts() ) : the_post(); ?>
			<article <?php post_class( 'hm-prose' ); ?>>
				<h1 class="hm-page-title"><?php the_title(); ?></h1>
				<?php if ( has_post_thumbnail() ) : ?>
					<div class="hm-page-thumb"><?php the_post_thumbnail( 'large' ); ?></div>
				<?php endif; ?>
				<?php the_content(); ?>
				<?php wp_link_pages(); ?>
			</article>
			<?php
			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
			?>
		<?php endwhile; ?>
	<?php else : ?>
		<h1 class="hm-page-title">
			<?php
			if ( is_search() ) {
				/* translators: %s: search terms */
				printf( esc_html__( 'Résultats pour « %s »', 'holymoda' ), esc_html( get_search_query() ) );
			} else {
				the_archive_title();
			}
			?>
		</h1>
		<?php if ( have_posts() ) : ?>
			<div class="hm-posts">
				<?php while ( have_posts() ) : the_post(); ?>
					<article <?php post_class( 'hm-post-card' ); ?>>
						<a href="<?php the_permalink(); ?>">
							<?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'medium_large', array( 'class' => 'hm-cover' ) ); } ?>
							<h2><?php the_title(); ?></h2>
						</a>
						<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24 ) ); ?></p>
					</article>
				<?php endwhile; ?>
			</div>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<p><?php esc_html_e( 'Aucun résultat. Essaie une autre recherche.', 'holymoda' ); ?></p>
		<?php endif; ?>
	<?php endif; ?>
</div>
<?php
get_footer();
