<?php if ( empty( $args['heading'] ) && empty( $args['body'] ) ) { return; } ?>
<section class="component-copy wrap">
	<?php if ( ! empty( $args['heading'] ) ) : ?><h2><?php echo esc_html( $args['heading'] ); ?></h2><?php endif; ?>
	<?php if ( ! empty( $args['body'] ) ) : ?><div class="component-prose"><?php echo wp_kses_post( $args['body'] ); ?></div><?php endif; ?>
</section>
