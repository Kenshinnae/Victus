<section class="hero panel" aria-labelledby="hero-title">
	<?php echo vp_photo( $args['hero_image'], 'full', array( 'class' => 'hero-art', 'alt' => '', 'sizes' => '100vw', 'loading' => 'eager', 'fetchpriority' => 'high' ) ); ?>
	<div class="hero-copy vp-enter">
		<?php if ( '' !== esc_html( $args['hero_rating'] ) ) : ?><div class="rating liquid-glass"><b><?php echo esc_html( $args['hero_rating'] ); ?></b><img width="12" height="12" alt="" src="<?php echo vp_icon_url( 'star.svg' ); ?>"><span><?php echo esc_html( $args['hero_rating_label'] ); ?></span></div><?php endif; ?>
		<h1 id="hero-title"><?php echo esc_html( $args['hero_first'] ); ?><br><?php echo esc_html( $args['hero_second'] ); ?> <em><?php echo esc_html( $args['hero_accent'] ); ?></em></h1>
		<p><?php echo nl2br( esc_html( $args['hero_intro'] ) ); ?></p>
		<?php vp_home_button( $args, 'hero_cta' ); ?>
	</div>
</section>
