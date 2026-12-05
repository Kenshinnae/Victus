<?php
defined( 'ABSPATH' ) || exit;
$score = min( 100, max( 0, (float) $args['value'] ) );
?>
<figure class="score <?php echo esc_attr( $args['class'] ?? '' ); ?>" data-score="<?php echo esc_attr( $score ); ?>">
	<div class="score-graphic"><svg viewBox="0 0 300 300" aria-hidden="true"><circle cx="150" cy="150" r="135" pathLength="100" class="score-arc" /></svg><span aria-hidden="true" class="score-number"><?php echo esc_html( number_format_i18n( $score, 1 ) ); ?>%</span></div>
	<figcaption><span class="sr-only"><?php echo esc_html( $score . '%. ' . ( $args['label'] ?? '' ) ); ?></span><?php echo nl2br( esc_html( $args['note'] ?? '' ) ); ?></figcaption>
</figure>
