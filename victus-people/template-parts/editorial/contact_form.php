<section class="contact-section panel"><div class="inner contact-columns">
	<div class="contact-card vp-form" id="contact-form-<?php echo absint( $args['index'] ); ?>">
		<h2><?php echo esc_html( $args['heading'] ); ?></h2>
		<?php
		vp_render_contact_form(
			absint( $args['fluent_form'] ?? 0 ) ?: vp_form_id( 'contact' ),
			( $args['notice_url'] ?? '' ) ?: get_privacy_policy_url(),
			( $args['notice_label'] ?? '' ) ?: 'Read our Privacy Notice'
		);
		?>
	</div>
	<aside class="contact-info"><h2><?php echo esc_html( $args['contact_heading'] ); ?></h2>
		<address>
		<?php if ( $address = vp_field( 'address', 'option' ) ) : ?><div><img src="<?php echo vp_icon_url( 'contact-location.svg' ); ?>" alt=""><?php echo vp_case_lines( $address ); ?></div><?php endif; ?>
		<?php if ( $phone = vp_field( 'phone', 'option' ) ) : ?><div><img src="<?php echo vp_icon_url( 'contact-phone.svg' ); ?>" alt=""><a href="<?php echo esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $phone ) ); ?>"><strong><?php echo esc_html( $phone ); ?></strong></a></div><?php endif; ?>
		<?php if ( $email = vp_field( 'email', 'option' ) ) : ?><div><img src="<?php echo vp_icon_url( 'contact-email.svg' ); ?>" alt=""><a href="<?php echo esc_url( 'mailto:' . $email ); ?>"><?php echo esc_html( $email ); ?></a></div><?php endif; ?>
		</address><?php vp_socials(); ?>
	</aside>
</div></section>
