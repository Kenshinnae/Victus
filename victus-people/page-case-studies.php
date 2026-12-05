<?php
/* Template Name: Case Study Directory */
get_header();
?>
<main id="main" class="case-page"><?php while ( have_posts() ) : the_post(); vp_case_directory_sections(); endwhile; ?></main>
<?php get_footer();
