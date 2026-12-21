<?php
$cta = vp_field( 'case_recommendation' );
if ( empty( $cta['heading'] ) ) {
	$cta = array(
		'heading' => 'Does your team feel like a team,',
		'accent' => 'or just talented individuals working together?',
		'body' => "In every team we work with, we see the same thing: a team's communication is only as good as the relationships behind it.",
		'button' => 'Talk to Us', 'url' => '',
		'metrics' => array(
			array( 'value' => '9.2 / 10', 'label' => 'Recommendation score on the day of the workshop' ),
			array( 'value' => '96 / 100', 'label' => 'Recommendation score 90 days later' ),
		),
	);
}
?>
<section class="case-recommend closing angle-panel wrap">
	<div>
		<h2><?php echo vp_case_lines( $cta['heading'] ); ?> <em><?php echo vp_case_lines( $cta['accent'] ); ?></em></h2>
		<?php if ( $cta['body'] ) : ?><p><?php echo vp_case_lines( $cta['body'] ); ?></p><?php endif; ?>
		<?php vp_case_button( array( 'button' => $cta['button'], 'url' => $cta['url'] ?: vp_contact_permalink() ) ); ?>
	</div>
	<?php if ( $cta['metrics'] ) : ?><dl>
		<?php foreach ( $cta['metrics'] as $stat ) : ?>
			<div class="liquid-glass"><dt><?php echo esc_html( $stat['label'] ); ?></dt><dd><?php echo esc_html( $stat['value'] ); ?></dd></div>
		<?php endforeach; ?>
	</dl><?php endif; ?>
</section>
