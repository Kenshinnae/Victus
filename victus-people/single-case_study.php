<?php get_header(); ?>
<main id="main" class="case-page case-story">
	<?php while ( have_posts() ) : the_post(); vp_case_detail_sections(); endwhile; ?>
</main>
<?php get_footer();
