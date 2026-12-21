<section class="case-next wrap"><header><?php vp_case_heading( $args ); ?><div class="case-prose"><?php echo vp_case_copy( $args['body'] ); ?></div></header>
	<?php if ( $args['wins'] || $args['goals'] ) : ?><div class="case-progress">
	<?php foreach ( array( 'wins' => 'worked', 'goals' => 'growing' ) as $list => $title ) :
		if ( empty( $args[ $list ] ) ) { continue; } ?>
		<div class="case-progress-<?php echo esc_attr( $list ); ?>">
		<h3><?php echo esc_html( $args[ $title ] ); ?></h3><ul><?php foreach ( $args[ $list ] as $entry ) : ?><li><?php if ( '' !== (string) $entry['value'] ) : ?><b><?php echo esc_html( $entry['value'] ); ?></b><?php endif; ?><span><?php echo esc_html( $entry['label'] ); ?></span></li><?php endforeach; ?></ul>
	</div><?php endforeach; ?></div><?php endif; ?>
	<?php if ( ! empty( $args['reflection'] ) ) : ?><div class="case-reflection case-prose"><?php echo vp_case_copy( $args['reflection'] ); ?></div><?php endif; ?>
	<?php if ( $args['recaps'] ) : ?><div class="case-recaps"><?php foreach ( $args['recaps'] as $entry ) : ?><article><h3><?php echo esc_html( $entry['title'] ); ?></h3><?php echo vp_case_copy( $entry['body'] ); vp_case_quote( $entry, 'case-inline-quote' ); ?></article><?php endforeach; ?></div><?php endif; ?>
</section>
