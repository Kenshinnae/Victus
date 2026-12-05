<?php
/* Template Name: Homepage */
get_header();
?>
<main id="main"><?php vp_render_home( vp_home_sections( get_queried_object_id() ) ); ?></main>
<?php get_footer(); ?>
