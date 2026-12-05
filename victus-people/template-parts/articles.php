<section class="articles panel soft" id="articles"><div class="inner">
	<?php vp_heading( $args, 'articles' ); ?>
	<?php $ids = ( $args['articles'] ?: array() ); if ( $ids ) : ?>
	<div class="article-track" tabindex="0" aria-label="Selected articles"><?php foreach ( $ids as $id ) {
		if ( 'publish' === get_post_status( $id ) && 'post' === get_post_type( $id ) ) { get_template_part( 'template-parts/article-card', null, array( 'id' => $id ) ); }
	} ?></div><?php endif; ?>
	<?php
	$directory = vp_blog_page_id();
	$url = $args['articles_cta_url'];
	if ( ! $url && $directory && 'publish' === get_post_status( $directory ) ) { $url = get_permalink( $directory ); }
	?>
	<div class="article-action"><?php get_template_part( 'template-parts/cta', null, array( 'label' => $args['articles_cta_label'], 'url' => $url, 'style' => 'orange' ) ); ?></div>
</div></section>
