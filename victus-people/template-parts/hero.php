<?php
$title_id = $args['section_id'] ?? 'hero-title';
$tag = empty( $args['secondary'] ) ? 'h1' : 'h2';
?>
<section class="hero panel" aria-labelledby="<?php echo esc_attr( $title_id ); ?>">
	<?php echo vp_photo( $args['hero_image'], 'full', array( 'class' => 'hero-art', 'alt' => '', 'sizes' => '100vw', 'loading' => 'eager', 'fetchpriority' => 'high' ) ); ?>
	<div class="hero-copy vp-enter">
		<?php if ( '' !== esc_html( $args['hero_rating'] ) ) : ?><div class="rating liquid-glass"><b><?php echo esc_html( $args['hero_rating'] ); ?></b><img width="12" height="12" alt="" src="<?php echo vp_icon_url( 'star.svg' ); ?>"><span><?php echo esc_html( $args['hero_rating_label'] ); ?></span></div><?php endif; ?>
		<<?php echo $tag; ?> id="<?php echo esc_attr( $title_id ); ?>"><?php
			echo esc_html( $args['hero_first'] );
			if ( $args['hero_first'] && ( $args['hero_second'] || $args['hero_accent'] ) ) { echo '<br>'; }
			echo esc_html( $args['hero_second'] );
			if ( $args['hero_accent'] ) { echo ' <em>' . esc_html( $args['hero_accent'] ) . '</em>'; }
		?></<?php echo $tag; ?>>
		<?php if ( $args['hero_intro'] ) : ?><p><?php echo nl2br( esc_html( $args['hero_intro'] ) ); ?></p><?php endif; ?>
		<?php vp_home_button( $args, 'hero_cta' ); ?>
	</div>
</section>
