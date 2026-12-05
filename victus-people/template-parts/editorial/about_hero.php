<section class="about-hero panel soft"><div class="inner">
	<header class="vp-enter"><?php if ( ! empty( $args['eyebrow'] ) ) : ?><p class="eyebrow"><?php echo esc_html( $args['eyebrow'] ); ?></p><?php endif; vp_editorial_title( $args ); ?></header>
	<?php echo vp_photo( $args['image'], 'full', array( 'loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '(min-width:1440px) 1300px, 94vw' ) ); ?>
</div></section>
