<?php
$id = $args['id'];
?>
<article class="resource-card">
	<?php if ( has_post_thumbnail( $id ) ) : ?><div class="resource-cover"><?php echo vp_photo( get_post_thumbnail_id( $id ), 'large', array( 'alt' => '', 'sizes' => '(max-width:650px) 91vw, (max-width:960px) 45vw, (min-width:1440px) 412px, 29vw' ) ); ?></div><?php endif; ?>
	<p class="resource-category"><?php echo esc_html( $args['category'] ); ?></p>
	<h3><?php get_template_part( 'template-parts/resource-request-link', null, array( 'id' => $id ) ); ?></h3>
	<div class="resource-summary"><?php echo vp_resource_summary( $id ); ?></div>
	<span class="button resource-download" aria-hidden="true"><?php echo esc_html( get_post_meta( $id, 'resource_button', true ) ?: vp_ui( 'Download' ) ); ?></span>
</article>
