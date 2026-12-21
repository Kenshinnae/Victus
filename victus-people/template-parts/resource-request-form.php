<?php
$id = absint( $args['id'] );
$form_id = vp_form_id( 'download' );
$context = static function ( $field, $form ) use ( $id, $form_id ) {
	if ( $form_id === (int) $form->id && 'resource_id' === $field['attributes']['name'] ) {
		$field['attributes']['value'] = (string) $id;
	}
	return $field;
};
$button = static function ( $field, $form ) use ( $id, $form_id ) {
	if ( $id && $form_id === (int) $form->id && ( $label = get_post_meta( $id, 'resource_button', true ) ) ) {
		$field['settings']['button_ui']['text'] = $label;
	}
	return $field;
};
?>
<div class="vp-form <?php echo ! empty( $args['dialog'] ) ? 'resource-dialog-form' : 'vp-download-form'; ?>" data-resource-id="<?php echo (int) $id; ?>">
	<?php
	add_filter( 'fluentform/rendering_field_data_input_hidden', $context, 10, 2 );
	add_filter( 'fluentform/rendering_field_data_button', $button, 10, 2 );
	try { vp_render_fluent_form( $form_id ); }
	finally {
		remove_filter( 'fluentform/rendering_field_data_input_hidden', $context, 10 );
		remove_filter( 'fluentform/rendering_field_data_button', $button, 10 );
	}
	?>
	<p class="resource-request-notice">We record your email address and which resource you request.<?php if ( $policy = get_privacy_policy_url() ) : ?> <a href="<?php echo esc_url( $policy ); ?>">Privacy policy</a>.<?php endif; ?></p>
</div>
