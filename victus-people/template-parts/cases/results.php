<section class="case-results panel"><div class="inner"><header><?php vp_case_heading( $args ); ?></header>
	<?php if ( $args['measures'] ) : ?><div class="case-table-scroll" role="region" tabindex="0" aria-label="<?php echo esc_attr( $args['heading'] ?: 'Survey results' ); ?>">
	<table><thead><tr><?php foreach ( array( 'measure', 'before', 'after', 'change' ) as $key ) : ?><th scope="col"><?php echo esc_html( $args[ $key ] ); ?></th><?php endforeach; ?></tr></thead>
	<tbody><?php foreach ( $args['measures'] as $row ) : ?><tr>
		<th scope="row"><?php echo esc_html( $row['label'] ); ?></th><td><?php echo esc_html( $row['before'] ); ?></td><td><b><?php echo esc_html( $row['after'] ); ?></b></td>
		<td><span class="case-change <?php echo esc_attr( $row['trend'] ); ?>"><?php echo esc_html( $row['delta'] ); ?></span></td>
	</tr><?php endforeach; ?></tbody></table></div><?php endif; ?>
	<?php if ( $args['note_heading'] || $args['note'] ) : ?><aside><h3><?php echo esc_html( $args['note_heading'] ); ?></h3><?php echo vp_case_copy( $args['note'] ); ?></aside><?php endif; ?>
	<?php if ( $args['source'] ) : ?><p class="case-source"><?php echo esc_html( $args['source'] ); ?></p><?php endif; ?>
</div></section>
