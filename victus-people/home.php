<?php
get_header();
?>
<main id="main" class="editorial-page"><?php vp_editorial_sections( 'blog', (int) get_option( 'page_for_posts' ) ); ?></main>
<?php get_footer();
