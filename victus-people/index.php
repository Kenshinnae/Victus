<?php get_header(); ?>
<main id="main" class="wrap basic-page"><?php while ( have_posts() ) : the_post(); ?>
	<article><h1 class="vp-enter"><?php the_title(); ?></h1><?php the_content(); ?></article>
<?php endwhile; ?></main>
<?php get_footer(); ?>
