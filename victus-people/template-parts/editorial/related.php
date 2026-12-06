<?php
$options = array(
	'post_type' => 'post', 'numberposts' => 6, 'post_status' => 'publish', 'post__not_in' => array( get_the_ID() ),
	'orderby' => array( 'date' => 'DESC', 'ID' => 'DESC' ), 'suppress_filters' => false,
);
$directory = vp_blog_page_id();
foreach ( $directory ? (array) vp_field( 'blog_sections', $directory ) : array() as $row ) {
	if ( 'articles' !== ( $row['acf_fc_layout'] ?? '' ) ) { continue; }
	$options['vp_pinned_posts'] = $row['pinned'] ?: array();
	$options['category__in'] = $row['categories'] ?: array();
	break;
}
$related = get_posts( $options );
if ( ! $related ) { return; }
?>
<section class="other-articles panel soft" data-gallery><div class="inner">
	<h2>Other Articles</h2>
	<div class="related-carousel"><div class="gallery-track" tabindex="0" aria-label="Other articles"><?php foreach ( $related as $article ) { get_template_part( 'template-parts/article-card', null, array( 'id' => $article->ID ) ); } ?></div>
	<?php get_template_part( 'template-parts/slider-controls', null, array( 'label' => 'articles', 'count' => count( $related ) ) ); ?></div>
	<div class="carousel-dots related-dots" role="group" aria-label="Article carousel positions"></div>
</div></section>
