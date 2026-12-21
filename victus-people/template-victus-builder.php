<?php
/* Template Name: Victus Page Builder */
defined( 'ABSPATH' ) || exit;
get_header();
?>
<main id="main" class="vp-landing">
	<?php while ( have_posts() ) : the_post(); ?>
		<?php if ( post_password_required() ) : ?>
			<article class="wrap basic-page"><h1><?php the_title(); ?></h1><?php echo get_the_password_form(); ?></article>
		<?php else : ?>
			<?php vp_render_builder( vp_builder_rows() ); ?>
		<?php endif; ?>
	<?php endwhile; ?>
</main>
<?php get_footer(); ?>
