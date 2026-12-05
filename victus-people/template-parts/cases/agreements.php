<section class="case-agreements wrap"><div><h2><?php echo esc_html( $args['heading'] ); ?></h2>
	<?php if ( $args['items'] ) : ?><ul style="--rows:<?php echo (int) ceil( count( $args['items'] ) / 2 ); ?>"><?php foreach ( $args['items'] as $item ) : ?><li><?php echo esc_html( $item['label'] ); ?></li><?php endforeach; ?></ul><?php endif; ?>
</div></section>
