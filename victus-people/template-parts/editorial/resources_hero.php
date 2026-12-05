<section class="resource-hero panel"><header class="inner vp-enter">
	<?php if ( ! empty( $args['eyebrow'] ) ) : ?><p><?php echo esc_html( $args['eyebrow'] ); ?></p><?php endif; ?>
	<?php $tag = $args['primary'] ? 'h1' : 'h2'; ?>
	<<?php echo $tag; ?>><?php echo esc_html( $args['heading'] ); ?><?php if ( ! empty( $args['accent'] ) ) : ?> <em><?php echo esc_html( $args['accent'] ); ?></em><?php endif; ?></<?php echo $tag; ?>>
</header></section>
