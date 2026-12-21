<?php
$heading_tag = empty( $args['section_heading'] ) ? 'h2' : 'h3';
$columns = array( 'items' => 'heading', 'second_items' => 'second_heading', 'third_items' => 'third_heading' );
?>
<section class="case-agreements wrap">
	<?php if ( ! empty( $args['section_heading'] ) ) : ?><h2><?php echo esc_html( $args['section_heading'] ); ?></h2><?php endif; ?>
	<div class="<?php echo ! empty( $args['second_items'] ) || ! empty( $args['third_items'] ) ? 'case-commitments' : ''; ?>">
	<?php foreach ( $columns as $items => $heading ) :
		if ( empty( $args[ $items ] ) && empty( $args[ $heading ] ) ) { continue; } ?>
		<div>
			<?php if ( ! empty( $args[ $heading ] ) ) : ?><<?php echo $heading_tag; ?>><?php echo esc_html( $args[ $heading ] ); ?></<?php echo $heading_tag; ?>><?php endif; ?>
			<?php if ( ! empty( $args[ $items ] ) ) : ?>
				<ul style="--rows:<?php echo (int) ceil( count( $args[ $items ] ) / 2 ); ?>">
					<?php foreach ( $args[ $items ] as $item ) : ?><li><?php echo esc_html( $item['label'] ); ?></li><?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>
	<?php endforeach; ?>
</div></section>
