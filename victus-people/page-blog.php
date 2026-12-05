<?php
/* Template Name: Blog Directory */
get_header();
?>
<main id="main" class="editorial-page"><?php vp_editorial_sections( 'blog', get_queried_object_id() ); ?></main>
<?php get_footer();
