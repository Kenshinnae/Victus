<?php
$id = absint( $args['resource'] ?? 0 );
if ( ! vp_request_destination( $id ) ) { return; }
$title = get_the_title( $id );
$accent = trim( $args['accent'] ?? '' );
if ( '' !== $accent && 0 !== strpos( $title, $accent ) ) { $accent = ''; }
$image = get_post_thumbnail_id( $id );
?>
<section class="resource-feature <?php echo 'right' === ( $args['image_side'] ?? '' ) ? 'image-right' : 'image-left'; ?><?php echo $image ? '' : ' no-cover'; ?>">
	<?php if ( $image ) { echo vp_photo( $image, 'full', array( 'class' => 'resource-feature-image', 'sizes' => '(max-width:700px) 94vw, (min-width:1440px) 640px, 45vw' ) ); } ?>
	<div class="resource-feature-copy">
		<h2><?php if ( $accent ) : ?><em><?php echo esc_html( $accent ); ?></em> <?php endif; ?><?php echo esc_html( ltrim( substr( $title, strlen( $accent ) ) ) ); ?></h2>
		<?php $summary = vp_resource_summary( $id ); if ( $summary ) : ?><div class="resource-description"><?php echo $summary; ?></div><?php endif; ?>
		<?php if ( get_post_meta( $id, 'resource_inline_form', true ) ) {
			get_template_part( 'template-parts/resource-request-form', null, array( 'id' => $id, 'label' => get_post_meta( $id, 'resource_button', true ) ?: vp_ui( 'Download' ) ) );
		} else {
			get_template_part( 'template-parts/resource-request-link', null, array( 'id' => $id, 'button' => true ) );
		} ?>
	</div>
</section>
