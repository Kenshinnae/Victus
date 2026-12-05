<?php
/* Template Name: Contact Us */
get_header();
?>
<main id="main" class="contact-page"><?php vp_editorial_sections( 'contact', get_queried_object_id() ); ?></main>
<?php get_footer();
