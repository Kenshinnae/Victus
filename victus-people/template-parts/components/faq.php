<?php
$group = wp_unique_id( 'vp-accordion-' );
$items = $args['items'] ?? array();
if ( ! $items && empty( $args['heading'] ) ) { return; }
?>
<section class="faq wrap<?php echo ! empty( $args['event'] ) ? ' event-faq' : ''; ?>"><div>
	<?php if ( ! empty( $args['eyebrow'] ) ) : ?><p class="eyebrow"><?php echo esc_html( $args['eyebrow'] ); ?></p><?php endif; ?>
	<?php if ( ! empty( $args['heading'] ) ) : ?><h2><?php echo vp_case_lines( $args['heading'] ); ?></h2><?php endif; ?>
</div><div class="faq-list">
	<?php foreach ( $items ?: array() as $item ) : ?>
		<details name="<?php echo esc_attr( $group ); ?>"><summary><?php echo esc_html( $item['question'] ); ?></summary><div class="faq-answer"><?php echo wpautop( esc_html( $item['answer'] ) ); ?></div></details>
	<?php endforeach; ?>
</div></section>
