<?php
$id = $args['post']->ID;
$url = vp_url( vp_field( 'service_cta_url', $id ) ) ?: esc_url( get_permalink( $id ) );
$title = get_the_title( $id );
$teaser = vp_field( 'teaser', $id );
$label = vp_field( 'service_cta_label', $id );
?>
<a id="<?php echo esc_attr( $args['prefix'] ?? 'service' ); ?>-<?php echo absint( $id ); ?>" class="service-card<?php echo $args['featured'] ? ' featured' : ''; ?>" href="<?php echo $url; ?>" aria-label="<?php echo esc_attr( $label ? $label . ' — ' . $title : $title ); ?>">
	<?php echo vp_photo( get_post_thumbnail_id( $id ), 'large', array( 'sizes' => '(max-width: 699px) 82vw, (max-width: 1440px) ' . ( $args['featured'] ? '40vw' : '25vw' ) . ', 560px' ) ); ?>
	<div class="service-body">
		<div>
			<h3><?php echo esc_html( $title ); ?></h3>
			<?php if ( $teaser ) : ?><div class="service-reveal"><p class="teaser"><?php echo esc_html( $teaser ); ?></p></div><?php endif; ?>
		</div>
		<?php if ( $args['featured'] && $label ) : ?>
			<span class="service-link service-link-label" aria-hidden="true"><?php echo esc_html( $label ); ?></span>
		<?php endif; ?>
		<span class="service-link service-link-corner<?php echo $args['featured'] || ! $label ? ' service-link-mobile' : ''; ?>" aria-hidden="true">
			<img width="18" height="18" alt="" src="<?php echo vp_icon_url( 'arrow-service.svg' ); ?>">
		</span>
	</div>
</a>
