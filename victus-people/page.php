<?php get_header(); ?>
<main id="main"><?php while ( have_posts() ) : the_post(); ?>
	<article class="wrap basic-page"><h1 class="vp-enter"><?php the_title(); ?></h1><?php the_content(); ?></article>
	<?php vp_extra_sections(); endwhile; ?>
</main>
<?php get_footer(); ?>
