<?php
/* Template Name: About Victus People */
get_header();
?>
<main id="main" class="editorial-page"><?php vp_editorial_sections( 'about', get_queried_object_id() ); ?></main>
<?php get_footer();
