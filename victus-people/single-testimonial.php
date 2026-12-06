<?php get_header(); ?>
<main id="main" class="case-page case-story">
	<?php while ( have_posts() ) : the_post(); ?>
		<section class="case-intro wrap"><h1><?php the_title(); ?></h1></section>
		<?php if ( post_password_required() ) : echo get_the_password_form(); else : ?>
			<?php get_template_part( 'template-parts/cases/testimonial', null, vp_case_original_quotation( get_the_ID() ) ); ?>
			<?php get_template_part( 'template-parts/cases/recommendation' ); ?>
		<?php endif; ?>
	<?php endwhile; ?>
</main>
<?php get_footer();