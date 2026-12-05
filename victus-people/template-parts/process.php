<section id="process" class="process panel">
	<div class="inner"><h2><?php echo esc_html( $args['process_title'] ); ?><br><em><?php echo esc_html( $args['process_accent'] ); ?></em></h2>
	<?php $steps = ( $args['steps'] ?: array() ); ?>
	<ol class="steps" role="list" data-steps style="--step-count:<?php echo max( 1, count( $steps ) ); ?>">
		<?php foreach ( $steps as $i => $step ) : ?>
			<li class="step" style="--step-row:<?php echo (int) $i + 1; ?>">
				<button type="button" aria-expanded="<?php echo $i ? 'false' : 'true'; ?>" aria-controls="step-copy-<?php echo (int) $i; ?>">
					<span class="step-number"><span class="step-disc" aria-hidden="true"></span><span class="step-digit"><?php echo (int) $i + 1; ?></span></span>
					<span class="step-name" data-label="<?php echo esc_attr( $step['title'] ); ?>"><span><?php echo esc_html( $step['title'] ); ?></span></span>
				</button>
				<p id="step-copy-<?php echo (int) $i; ?>" class="step-copy" tabindex="0" aria-hidden="<?php echo $i ? 'true' : 'false'; ?>" <?php if ( $i ) { echo 'inert'; } ?>><?php echo esc_html( $step['description'] ); ?></p>
			</li>
		<?php endforeach; ?>
	</ol></div>
</section>
