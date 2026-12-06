<?php
if ( $args['count'] < 2 && empty( $args['counter'] ) ) { return; }
$label = $args['label'];
?>
<div class="slider-controls"<?php if ( ! empty( $args['hidden'] ) ) : ?> hidden<?php endif; ?>>
	<?php if ( ! empty( $args['counter'] ) ) : ?><span class="counter" aria-live="polite" aria-atomic="true"><span data-current>01</span> / <?php echo esc_html( sprintf( '%02d', $args['count'] ) ); ?></span><?php endif; ?>
	<?php if ( $args['count'] > 1 ) : foreach ( array( 'prev' => 'Previous', 'next' => 'Next' ) as $dir => $text ) : ?>
		<button type="button" data-dir="<?php echo esc_attr( $dir ); ?>" aria-label="<?php echo esc_attr( $text . ' ' . $label ); ?>"><img alt="" width="24" height="24" loading="eager" src="<?php echo vp_icon_url( 'chevron.svg' ); ?>"></button>
	<?php endforeach; endif; ?>
</div>
