<?php
$closing_line = '';
if ( 'home_problems' === $args[0]['acf_fc_layout'] && 'home_outcomes' === ( $args[1]['acf_fc_layout'] ?? '' ) ) {
	$closing_line = $args[1]['results_eyebrow'] ?? '';
}
?>
<section class="challenges wrap<?php echo count( $args ) > 1 ? ' two-col' : ''; ?>">
	<?php foreach ( $args as $row ) : if ( 'home_problems' === $row['acf_fc_layout'] ) : ?>
		<div><?php vp_heading( $row, 'problem' ); ?>
			<ul class="problem-list"><?php foreach ( $row['problems'] ?: array() as $problem ) : ?><li><?php echo esc_html( $problem['text'] ); ?></li><?php endforeach; ?></ul>
			<?php if ( $closing_line ) : ?><p class="problem-closing"><?php echo esc_html( $closing_line ); ?></p><?php endif; ?>
		</div>
	<?php else : ?>
		<div class="results angle-panel">
			<?php if ( ! $closing_line && $row['results_eyebrow'] ) : ?><p class="eyebrow"><?php echo esc_html( $row['results_eyebrow'] ); ?></p><?php endif; ?>
			<h2><em><?php echo preg_replace( '/(\d+)/', '<strong>$1</strong>', esc_html( $row['results_accent'] ) ); ?></em><br><?php echo esc_html( $row['results_title'] ); ?></h2>
			<ul class="liquid-glass"><?php foreach ( $row['results'] ?: array() as $result ) : ?><li><?php echo esc_html( $result['text'] ); ?></li><?php endforeach; ?></ul>
			<?php vp_home_button( $row, 'results_cta' ); ?>
		</div>
	<?php endif; endforeach; ?>
</section>
