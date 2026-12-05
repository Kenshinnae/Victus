<section class="event-benefits panel"><div class="inner">
	<h2><em><?php echo esc_html( $args['accent'] ); ?></em> <?php echo esc_html( $args['heading'] ); ?></h2>
	<?php foreach ( (array) ( $args['items'] ?: array() ) as $item ) : ?>
		<div class="event-reason"><h3><?php echo esc_html( $item['text'] ); ?></h3><?php echo vp_photo( $item['image'], 'large', array( 'sizes' => '(max-width: 700px) 90vw, 602px' ) ); ?></div>
	<?php endforeach; ?>
</div></section>
