<?php
$id = $args['post']->ID;
$url = vp_url( vp_field( 'service_cta_url', $id ) ?: get_permalink( $id ) );
$teaser = vp_field( 'teaser', $id );
$label = vp_text( 'service_cta_label', $id );
?>
<article id="service-<?php echo absint( $id ); ?>" class="service-card<?php echo $args['featured'] ? ' featured' : ''; ?>"<?php echo $teaser && ! $url ? ' tabindex="0"' : ''; ?>>
	<?php echo vp_photo( get_post_thumbnail_id( $id ), 'large', array( 'sizes' => '(max-width: 699px) 82vw, (max-width: 1440px) ' . ( $args['featured'] ? '40vw' : '25vw' ) . ', 560px' ) ); ?>
	<div class="service-body"><div><h3><?php if ( $url && ! $label ) : ?><a href="<?php echo $url; ?>"><?php echo esc_html( get_the_title( $id ) ); ?></a><?php else : ?><?php echo esc_html( get_the_title( $id ) ); ?><?php endif; ?></h3>
		<?php if ( $teaser ) : ?><div class="service-reveal"><p class="teaser"><?php echo esc_html( $teaser ); ?></p></div><?php endif; ?></div>
		<?php if ( $label ) :
			echo $url ? '<a class="service-link" aria-label="' . esc_attr( wp_strip_all_tags( $label ) . ' — ' . get_the_title( $id ) ) . '" href="' . $url . '">' : '<span class="service-link">';
			echo '<span>' . $label . '</span><img width="18" height="18" loading="lazy" alt="" src="' . vp_icon_url( 'arrow-service.svg' ) . '">';
			echo $url ? '</a>' : '</span>';
		endif; ?></div>
</article>
