<?php
$image = vp_photo( $args['image'] ?? 0, 'large', array( 'class' => 'giving-photo', 'sizes' => '(max-width: 760px) 90vw, 640px' ) );
if ( ! $image ) { get_template_part( 'template-parts/components/text', null, $args ); return; }
?>
<section class="component-media wrap<?php echo 'left' === ( $args['image_side'] ?? '' ) ? ' image-left' : ''; ?>"><div>
	<?php if ( ! empty( $args['heading'] ) ) : ?><h2><?php echo esc_html( $args['heading'] ); ?></h2><?php endif; ?>
	<?php if ( ! empty( $args['body'] ) ) : ?><div class="component-prose"><?php echo wp_kses_post( $args['body'] ); ?></div><?php endif; ?>
</div><?php echo $image; ?></section>
