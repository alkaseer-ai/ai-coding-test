<?php
/**
 * Single post.
 *
 * @package najdilands
 */

get_header();
?>
<?php while ( have_posts() ) : the_post(); ?>
	<section class="page-hero">
		<div class="container">
			<h1><?php the_title(); ?></h1>
			<p class="meta"><?php echo esc_html( get_the_date() ); ?></p>
		</div>
	</section>
	<div class="container section-sm">
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry-content' ); ?>>
			<?php
			if ( has_post_thumbnail() ) {
				the_post_thumbnail( 'large' );
			}
			the_content();
			wp_link_pages();
			?>
		</article>
		<?php
		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
		?>
	</div>
<?php endwhile; ?>
<?php
get_footer();
