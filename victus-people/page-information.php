<?php
/* Template Name: Information and forms */
get_header();
?>
<main class="information-page" id="main"><?php while ( have_posts() ) : the_post(); ?>
	<section class="info-hero panel"><div class="inner vp-enter"><h1><?php the_title(); ?></h1><?php if ( has_excerpt() ) : ?><p><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?></div></section>
	<article class="info-content wrap"><?php the_content(); ?></article>
<?php vp_extra_sections(); endwhile; ?></main>
<?php get_footer();
