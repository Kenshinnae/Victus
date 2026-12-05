<?php
defined( 'ABSPATH' ) || exit;

// Each label follows the arc of its phase in the journey diagram.
$wheel_id = wp_unique_id( 'leadership-wheel-' );
$phases = array(
	array( 'Discovery', 'M265 9 A256 256 0 0 1 521 265 L459 265 A194 194 0 0 0 265 71 Z', 'M265 38 A227 227 0 0 1 492 265' ),
	array( 'Build',     'M521 265 A256 256 0 0 1 265 521 L265 459 A194 194 0 0 0 459 265 Z', 'M265 492 A227 227 0 0 0 492 265' ),
	array( 'Integrate', 'M265 521 A256 256 0 0 1 9 265 L71 265 A194 194 0 0 0 265 459 Z', 'M38 265 A227 227 0 0 0 265 492' ),
	array( 'Impact',    'M9 265 A256 256 0 0 1 265 9 L265 71 A194 194 0 0 0 71 265 Z', 'M38 265 A227 227 0 0 1 265 38' ),
);
?>
<div class="sd-wheel" role="group" aria-label="Six-month leadership journey">
	<svg class="sd-wheel-art" viewBox="0 0 530 530" aria-label="Four leadership phases">
		<defs>
			<filter id="<?php echo esc_attr( $wheel_id . '-shadow' ); ?>" x="-20%" y="-20%" width="140%" height="145%">
				<feDropShadow dx="0" dy="4" stdDeviation="5" flood-color="#102343" flood-opacity=".16"/>
			</filter>
		</defs>
		<circle cx="265" cy="265" r="171" fill="#f4f6f9" filter="url(#<?php echo esc_attr( $wheel_id . '-shadow' ); ?>)"/>
		<g class="sd-wheel-hub" aria-hidden="true">
			<text x="244" y="258" text-anchor="end" font-size="74" font-weight="600">6</text>
			<text x="254" y="258" font-size="29">Month</text>
			<text x="265" y="312" text-anchor="middle" font-size="56">Journey</text>
		</g>
		<?php foreach ( $phases as $i => list( $label, $outline, $baseline ) ) :
			$arc_id = $wheel_id . '-label-' . $i;
			?>
			<g class="sd-wheel-sector" data-phase="<?php echo (int) $i + 1; ?>" data-label="<?php echo esc_attr( $label ); ?>">
				<g class="sd-wheel-face" aria-hidden="true">
					<path class="sd-wheel-rim" d="<?php echo esc_attr( $outline ); ?>"/>
					<path class="sd-wheel-surface" d="<?php echo esc_attr( $outline ); ?>"/>
					<path id="<?php echo esc_attr( $arc_id ); ?>" d="<?php echo esc_attr( $baseline ); ?>" fill="none"/>
					<text class="sd-wheel-label" text-anchor="middle" dy=".35em"><textPath href="#<?php echo esc_attr( $arc_id ); ?>" startOffset="50%"><?php echo esc_html( strtoupper( $label ) ); ?></textPath></text>
				</g>
				<path class="sd-wheel-hit" d="<?php echo esc_attr( $outline ); ?>"/>
			</g>
		<?php endforeach; ?>
	</svg>
</div>
