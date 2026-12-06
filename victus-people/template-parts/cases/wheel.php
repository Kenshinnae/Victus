<?php
if ( ! $args['energies'] ) { return; }
$art = wp_json_file_decode( get_theme_file_path( 'assets/case-chart/artwork.json' ), array( 'associative' => true ) );
if ( empty( $art['shadow'] ) ) { return; }
$slices = array();
foreach ( $args['energies'] as $slice ) {
	if ( in_array( $slice['energy'], array( 'red', 'blue', 'yellow', 'green' ), true ) ) { $slices[ $slice['energy'] ] = $slice; }
}
if ( ! $slices ) { return; }
$total = array_sum( array_column( $slices, 'people' ) );
$uid = wp_unique_id( 'case-wheel-' );
$interactive = empty( $args['linked'] );
$show_tip = $interactive && ( $args['show_tooltip'] ?? true );
?>
<figure class="case-chart">
	<svg viewBox="<?php echo esc_attr( $args['view_box'] ?? '0 0 554 467.774' ); ?>" role="<?php echo $interactive ? 'group' : 'img'; ?>" aria-label="<?php echo esc_attr( $args['label'] ?? ( $args['caption'] ?: 'Leading colour energies' ) ); ?>" data-case-wheel>
		<?php if ( 4 === count( $slices ) ) { vp_case_wheel_layer( 'shadow', $art['shadow'] ); }
		foreach ( array_intersect_key( $art, $slices ) as $key => $shape ) :
			$slice = $slices[ $key ];
			$traits = $slice['traits'] ?? array();
			$path = $uid . '-' . $key;
			if ( $traits ) {
				$summary = implode( ', ', $traits );
			} else {
				$people = absint( $slice['people'] );
				$percent = $total ? round( $people * 100 / $total ) : 0;
				$count = sprintf( '%d %s', $people, 1 === $people ? 'person' : 'people' );
				$summary = $percent . ' percent, ' . $count;
			}
			?>
			<g class="slice" <?php if ( $interactive ) : ?>tabindex="0" role="button" aria-label="<?php echo esc_attr( $slice['label'] . ', ' . $summary ); ?>"<?php endif; ?>
				data-name="<?php echo esc_attr( $slice['label'] ); ?>" data-colour="<?php echo esc_attr( $shape['colour'] ); ?>" data-text="<?php echo esc_attr( $slice['description'] ); ?>"
				<?php if ( ! $traits ) : ?>data-percent="<?php echo $percent; ?>" data-count="<?php echo $people; ?>"<?php endif; ?>>
				<path id="<?php echo esc_attr( $path ); ?>" class="hit" d="<?php echo esc_attr( $shape['path'] ); ?>"/>
				<g class="lift"><?php vp_case_wheel_layer( $key, $shape['image'] ); ?>
					<g class="stat" aria-hidden="true" transform="<?php echo esc_attr( $shape['stat'] ); ?>">
						<?php if ( $traits ) : ?>
							<text class="traits traits-<?php echo esc_attr( $key ); ?>">
								<?php foreach ( $traits as $i => $trait ) : ?>
									<tspan x="0" y="<?php echo 19 * $i - 29; ?>"><?php echo esc_html( $trait ); ?></tspan>
								<?php endforeach; ?>
							</text>
						<?php else : ?>
							<text class="number" y="4"><tspan class="value"><?php echo $percent; ?></tspan><tspan class="percent" dx="1">%</tspan></text>
							<text class="count" y="26"><?php echo esc_html( $count ); ?></text>
						<?php endif; ?>
					</g><use class="raised-hit" href="#<?php echo esc_attr( $path ); ?>" aria-hidden="true"/>
				</g>
			</g>
		<?php endforeach; ?>
	</svg>
	<?php if ( $args['caption'] || $show_tip ) : ?>
		<figcaption>
			<?php if ( $args['caption'] ) : ?><span><?php echo esc_html( $args['caption'] ); ?></span><?php endif; ?>
			<?php if ( $show_tip ) : ?><div class="case-wheel-tip" role="tooltip" id="<?php echo esc_attr( $uid . '-tip' ); ?>" hidden><strong></strong><p></p></div><?php endif; ?>
		</figcaption>
	<?php endif; ?>
</figure>
