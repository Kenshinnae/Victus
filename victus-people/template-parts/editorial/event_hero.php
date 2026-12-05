<section class="hero panel event-hero">
	<?php echo vp_photo( $args['background'], 'full', array( 'class' => 'hero-art', 'alt' => '', 'sizes' => '100vw', 'loading' => $args['index'] ? 'lazy' : 'eager', 'fetchpriority' => $args['index'] ? 'auto' : 'high' ) ); ?>
	<div class="hero-copy vp-enter">
		<?php if ( $args['badge'] || $args['edition'] ) : ?><div class="rating liquid-glass event-badge"><?php echo esc_html( $args['badge'] ); ?> <b><?php echo esc_html( $args['edition'] ); ?></b></div><?php endif; ?>
		<?php vp_editorial_title( $args ); ?>
	</div>
</section>
