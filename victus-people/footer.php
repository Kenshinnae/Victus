<footer class="footer" id="contact">
	<div class="footer-rule"></div>
	<div class="wrap footer-main">
		<div class="footer-brand"><a href="<?php echo esc_url( vp_language_home() ); ?>" aria-label="Victus People home"><?php echo vp_photo( vp_field( 'footer_logo', 'option' ), 'medium' ) ?: esc_html( get_bloginfo( 'name' ) ); ?></a><p><?php echo nl2br( vp_text( 'footer_description', 'option' ) ); ?></p></div>
		<?php foreach ( array( 'explore' => 'Explore', 'services' => 'Our Service' ) as $location => $fallback ) : ?>
			<nav aria-labelledby="footer-<?php echo esc_attr( $location ); ?>"><h2 id="footer-<?php echo esc_attr( $location ); ?>"><?php echo esc_html( vp_field( 'footer_' . $location . '_title', 'option' ) ?: vp_ui( $fallback ) ); ?></h2><?php vp_menu( $location ); ?></nav>
		<?php endforeach; ?>
		<div class="connect"><h2><?php echo esc_html( vp_field( 'footer_contact_title', 'option' ) ?: vp_ui( 'Let’s connect' ) ); ?></h2>
			<?php if ( $email = vp_field( 'email', 'option' ) ) : ?><a href="<?php echo esc_url( 'mailto:' . $email ); ?>"><?php echo esc_html( $email ); ?></a><?php endif; ?>
			<?php if ( $phone = vp_field( 'phone', 'option' ) ) : ?><a href="<?php echo esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a><?php endif; ?>
			<p><?php echo nl2br( vp_text( 'address', 'option' ) ); ?></p><?php vp_socials(); ?>
		</div>
	</div>
	<div class="footer-base"><div class="wrap">
		<?php
		$marks = array( 'visa' => array( 'Visa', 'visa.png' ), 'paypal' => array( 'PayPal', 'paypal.png' ), 'stripe' => array( 'Stripe', 'stripe.svg' ), 'mastercard' => array( 'Mastercard', 'mastercard.svg' ), 'cash' => array( 'Cash on delivery', 'cash-on-delivery.svg' ) );
		$enabled = get_option( 'options_footer_payments', null ) === null ? array_keys( $marks ) : (array) vp_field( 'footer_payments', 'option' );
		$visible_marks = array_intersect_key( $marks, array_flip( $enabled ) );
		if ( $visible_marks ) : ?>
			<div class="payments"><?php foreach ( $visible_marks as list( $name, $file ) ) : ?>
				<span><img loading="lazy" src="<?php echo vp_icon_url( $file ); ?>" alt="<?php echo esc_attr( $name ); ?>"></span>
			<?php endforeach; ?></div>
		<?php endif; ?>
		<small><?php echo vp_text( 'copyright', 'option' ); ?></small><nav aria-label="Legal"><?php vp_menu( 'legal' ); ?></nav>
	</div></div>
</footer>
<?php if ( is_page() || is_home() || is_singular( 'service' ) ) { get_template_part( 'template-parts/photo-viewer' ); } ?>
<?php wp_footer(); ?></body></html>
