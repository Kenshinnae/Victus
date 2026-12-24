<?php
$link = $args['link'] ?? array();
if ( empty( $args['heading'] ) && empty( $args['accent'] ) && empty( $args['body'] ) && empty( $link['url'] ) ) { return; }
?>
<section class="closing angle-panel wrap"><div>
	<?php if ( ! empty( $args['heading'] ) || ! empty( $args['accent'] ) ) : ?><h2><?php echo vp_case_lines( $args['heading'] ); ?> <em><?php echo esc_html( $args['accent'] ); ?></em></h2><?php endif; ?>
</div><div class="closing-action">
	<?php if ( ! empty( $args['body'] ) ) : ?><p><?php echo vp_case_lines( $args['body'] ); ?></p><?php endif; ?>
	<?php if ( ! empty( $link['url'] ) ) { get_template_part( 'template-parts/cta', null, array(
		'label' => $link['title'] ?: vp_ui( 'Learn more' ), 'url' => $link['url'], 'style' => 'orange', 'new_tab' => '_blank' === ( $link['target'] ?? '' ),
		'local_anchor' => is_page_template( 'template-victus-builder.php' ),
	) ); } ?>
</div></section>
