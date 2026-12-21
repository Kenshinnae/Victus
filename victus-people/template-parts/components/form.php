<?php
defined( 'ABSPATH' ) || exit;
$id = (int) $args['section_form'];
$anchor = $args['section_id'];
$heading = trim( (string) ( $args['heading'] ?? '' ) );
$subheading = trim( (string) ( $args['subheading'] ?? '' ) );
?>
<section class="component-form panel soft" id="<?php echo esc_attr( $anchor ); ?>"<?php if ( $heading ) : ?> aria-labelledby="<?php echo esc_attr( $anchor . '-heading' ); ?>"<?php endif; ?>>
	<div class="inner">
		<?php if ( $heading || $subheading ) : ?>
			<header class="component-form-intro">
				<?php if ( $heading ) : ?><h2 id="<?php echo esc_attr( $anchor . '-heading' ); ?>"><?php echo nl2br( esc_html( $heading ) ); ?></h2><?php endif; ?>
				<?php if ( $subheading ) : ?><p><?php echo nl2br( esc_html( $subheading ) ); ?></p><?php endif; ?>
			</header>
		<?php endif; ?>
		<div class="component-form-card contact-card vp-form">
			<?php
			if ( vp_form_id( 'contact' ) === $id ) {
				vp_render_contact_form( $id, get_privacy_policy_url(), 'Read our Privacy Notice' );
			} else {
				vp_render_fluent_form( $id );
			}
			?>
		</div>
	</div>
</section>
