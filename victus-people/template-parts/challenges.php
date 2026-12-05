<section class="challenges wrap<?php echo count( $args ) > 1 ? ' two-col' : ''; ?>">
	<?php foreach ( $args as $row ) : if ( 'home_problems' === $row['acf_fc_layout'] ) : ?>
		<div><?php vp_heading( $row, 'problem' ); ?>
			<ol class="problem-list"><?php foreach ( $row['problems'] ?: array() as $i => $problem ) : ?><li><span aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span><?php echo esc_html( $problem['text'] ); ?></li><?php endforeach; ?></ol>
		</div>
	<?php else : ?>
		<div class="results angle-panel"><p class="eyebrow"><?php echo esc_html( $row['results_eyebrow'] ); ?></p>
			<h2><em><?php echo preg_replace( '/(\d+)/', '<strong>$1</strong>', esc_html( $row['results_accent'] ) ); ?></em><br><?php echo esc_html( $row['results_title'] ); ?></h2>
			<ul class="liquid-glass"><?php foreach ( $row['results'] ?: array() as $result ) : ?><li><?php echo esc_html( $result['text'] ); ?></li><?php endforeach; ?></ul>
			<?php vp_home_button( $row, 'results_cta' ); ?>
		</div>
	<?php endif; endforeach; ?>
</section>
