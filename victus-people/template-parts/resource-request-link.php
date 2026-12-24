<?php
$id = (int) $args['id'];
$title = get_the_title( $id );
$label = get_post_meta( $id, 'resource_button', true ) ?: vp_ui( 'Download' );
$is_button = ! empty( $args['button'] );
?>
<a<?php echo $is_button ? ' class="button button-orange"' : ''; ?> href="<?php echo esc_url( vp_request_form_url( $id ) ); ?>" data-resource-id="<?php echo (int) $id; ?>" data-request-title="<?php echo esc_attr( $title ); ?>" data-request-button="<?php echo esc_attr( $label ); ?>"><?php
	echo esc_html( $is_button ? $label : $title );
	if ( $is_button ) : ?><img alt="" width="18" height="18" src="<?php echo vp_icon_url( 'arrow.svg' ); ?>"><?php endif;
?></a>
