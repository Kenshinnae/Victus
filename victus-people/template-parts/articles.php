<section class="articles panel soft" id="articles"><div class="inner">
	<?php vp_heading( $args, 'articles' ); ?>
	<?php
	$ids = array_filter( $args['articles'] ?: array(), static function ( $id ) {
		return 'publish' === get_post_status( $id ) && 'post' === get_post_type( $id );
	} );
	if ( $ids ) : ?>
	<div class="home-card-navigation article-stage" data-home-carousel>
		<div class="article-track" data-home-track tabindex="0" role="group" aria-label="Selected articles">
			<?php foreach ( $ids as $id ) { get_template_part( 'template-parts/article-card', null, array( 'id' => $id ) ); } ?>
		</div>
		<?php get_template_part( 'template-parts/slider-controls', null, array( 'count' => count( $ids ), 'label' => 'article', 'hidden' => true ) ); ?>
	</div><?php endif; ?>
	<?php
	$directory = vp_blog_page_id();
	$url = $args['articles_cta_url'];
	if ( ! $url && $directory && 'publish' === get_post_status( $directory ) ) { $url = get_permalink( $directory ); }
	?>
	<div class="article-action"><?php get_template_part( 'template-parts/cta', null, array( 'label' => $args['articles_cta_label'], 'url' => $url, 'style' => 'orange' ) ); ?></div>
</div></section>
