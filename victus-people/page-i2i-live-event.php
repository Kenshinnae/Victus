<?php
/* Template Name: i2i Live Event */
get_header();
?>
<main id="main" class="event-page"><?php vp_editorial_sections( 'event', get_queried_object_id() ); ?></main>
<?php get_footer();
