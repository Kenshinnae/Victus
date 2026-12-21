<section class="case-results panel"><div class="inner"><header><?php vp_case_heading( $args ); ?></header>
	<?php if ( $args['measures'] ) :
		$columns = array( 'measure', 'before', 'after' );
		$has_change = array_filter( array_column( $args['measures'], 'delta' ), static function ( $value ) { return '' !== trim( (string) $value ); } );
		if ( $has_change ) { $columns[] = 'change'; }
		?>
	<div class="case-table-scroll">
	<table role="table" aria-label="<?php echo esc_attr( $args['heading'] ?: 'Survey results' ); ?>">
		<thead role="rowgroup"><tr role="row"><?php foreach ( $columns as $key ) : ?><th scope="col" role="columnheader"><?php echo esc_html( $args[ $key ] ); ?></th><?php endforeach; ?></tr></thead>
		<tbody role="rowgroup"><?php foreach ( $args['measures'] as $row ) : ?><tr role="row">
			<th scope="row" role="rowheader"><?php echo esc_html( $row['label'] ); ?></th>
			<td role="cell"><span class="case-mobile-label" aria-hidden="true"><?php echo esc_html( $args['before'] ); ?></span><span><?php echo esc_html( $row['before'] ); ?></span></td>
			<td role="cell"><span class="case-mobile-label" aria-hidden="true"><?php echo esc_html( $args['after'] ); ?></span><b><?php echo esc_html( $row['after'] ); ?></b></td>
			<?php if ( $has_change ) : ?>
				<td role="cell"><span class="case-mobile-label" aria-hidden="true"><?php echo esc_html( $args['change'] ); ?></span><span class="case-change <?php echo esc_attr( $row['trend'] ); ?>"><?php echo esc_html( $row['delta'] ); ?></span></td>
			<?php endif; ?>
		</tr><?php endforeach; ?></tbody>
	</table></div><?php endif; ?>
	<?php foreach ( array( 'note', 'second_note' ) as $name ) :
		$title = $args[ $name . '_heading' ] ?? '';
		$copy = $args[ $name ] ?? '';
		if ( ! $title && ! $copy ) { continue; } ?>
		<aside><?php if ( $title ) : ?><h3><?php echo esc_html( $title ); ?></h3><?php endif; ?><?php echo vp_case_copy( $copy ); ?></aside>
	<?php endforeach; ?>
	<?php if ( $args['source'] ) : ?><p class="case-source"><?php echo esc_html( $args['source'] ); ?></p><?php endif; ?>
</div></section>
