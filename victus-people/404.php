<?php get_header(); ?>
<main id="main" class="information-page"><section class="info-hero panel"><div class="inner vp-enter">
	<p class="eyebrow">404</p><h1>Page not found</h1><p>This page may have moved. You can continue from the homepage.</p>
	<div class="actions"><?php get_template_part( 'template-parts/cta', null, array( 'label' => 'Back to home', 'url' => vp_language_home(), 'style' => 'navy' ) ); ?></div>
</div></section></main>
<?php get_footer();
