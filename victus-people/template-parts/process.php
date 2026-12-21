<section id="<?php echo esc_attr( $args['section_id'] ?? 'process' ); ?>" class="process panel">
	<div class="inner"><h2><?php echo esc_html( $args['process_title'] ); ?><br><em><?php echo esc_html( $args['process_accent'] ); ?></em></h2>
	<?php $steps = ( $args['steps'] ?: array() ); ?>
	<?php if ( $steps ) : ?><ol class="steps" role="list" data-steps style="--step-count:<?php echo count( $steps ); ?>">
		<?php foreach ( $steps as $i => $step ) : $copy_id = wp_unique_id( 'step-copy-' ); ?>
			<li class="step" style="--step-row:<?php echo (int) $i + 1; ?>">
				<button type="button" aria-expanded="<?php echo $i ? 'false' : 'true'; ?>" aria-controls="<?php echo esc_attr( $copy_id ); ?>">
					<span class="step-number"><span class="step-disc" aria-hidden="true"></span><span class="step-digit"><?php echo (int) $i + 1; ?></span></span>
					<span class="step-name" data-label="<?php echo esc_attr( $step['title'] ); ?>"><span><?php echo esc_html( $step['title'] ); ?></span></span>
				</button>
				<div class="step-answer"><div class="step-clip">
				<p id="<?php echo esc_attr( $copy_id ); ?>" class="step-copy" tabindex="0" aria-hidden="<?php echo $i ? 'true' : 'false'; ?>" <?php if ( $i ) { echo 'inert'; } ?>><?php echo esc_html( $step['description'] ); ?></p>
				</div></div>
			</li>
		<?php endforeach; ?>
	</ol><?php endif; ?></div>
</section>
