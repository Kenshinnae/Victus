<?php
defined( 'ABSPATH' ) || exit;
$models = array( 'discovery', 'disc', 'strengths' );
$colours = array();
foreach ( $args['energies'] ?: array() as $energy ) {
	if ( ! empty( $energy['name'] ) ) { $colours[ $energy['colour'] ] = $energy; }
}
$traits = array( 'signs' => 'Non-verbal indicators', 'values' => 'Values', 'focus' => 'Focus', 'motivations' => 'Motivations', 'fears' => 'Fears' );
$bullets = static function ( $text ) {
	$lines = array_filter( array_map( 'trim', preg_split( '/\R/', (string) $text ) ), 'strlen' );
	if ( $lines ) { echo '<ul><li>' . implode( '</li><li>', array_map( 'esc_html', $lines ) ) . '</li></ul>'; }
};
?>
<section class="discovery-guide panel soft">
	<div class="inner">
		<?php if ( $args['models'] ) : ?>
			<header>
				<?php if ( $args['eyebrow'] ) : ?><p class="eyebrow"><?php echo esc_html( $args['eyebrow'] ); ?></p><?php endif; ?>
				<h2><?php echo esc_html( $args['heading'] ); ?></h2>
				<?php if ( $args['description'] ) : ?><p><?php echo nl2br( esc_html( $args['description'] ) ); ?></p><?php endif; ?>
			</header>
			<table class="discovery-models" role="table" aria-label="<?php echo esc_attr( $args['heading'] ); ?>">
				<thead role="rowgroup"><tr role="row"><td role="cell"></td>
					<?php foreach ( $models as $model ) : ?><th role="columnheader" scope="col"><?php echo esc_html( $args[ $model ] ); ?></th><?php endforeach; ?>
				</tr></thead>
				<tbody role="rowgroup">
					<?php foreach ( $args['models'] as $row ) : ?><tr role="row">
						<th role="rowheader" scope="row"><?php echo esc_html( $row['topic'] ); ?></th>
						<?php foreach ( $models as $model ) : ?>
							<td role="cell"><strong aria-hidden="true"><?php echo esc_html( $args[ $model ] ); ?></strong><?php echo esc_html( $row[ $model ] ); ?></td>
						<?php endforeach; ?>
					</tr><?php endforeach; ?>
				</tbody>
			</table>
		<?php endif; ?>
		<div class="discovery-summary">
			<?php
			echo vp_service_node( array(
				'kind' => 'image', 'wheel' => 'types', 'field' => 'photo_2', 'url' => 'image_link_2',
				'tag' => 'figure', 'class' => 'wp-block-image size-full sd-image sd-full sd-ratio-964',
			), $args );
			?>
			<div>
				<?php if ( $args['description_3'] ) : ?><p><?php echo esc_html( $args['description_3'] ); ?></p><?php endif; ?>
				<?php if ( $args['title_2'] ) : ?><h3><?php echo esc_html( $args['title_2'] ); ?></h3><?php endif; ?>
				<?php if ( $args['points'] ) : ?><ul><?php foreach ( $args['points'] as $point ) : ?>
					<li><?php echo esc_html( $point['subtitle'] ); ?></li>
				<?php endforeach; ?></ul><?php endif; ?>
			</div>
		</div>
		<?php if ( $colours ) : ?>
			<h2><?php echo esc_html( $args['heading_2'] ); ?></h2>
			<div class="energy-profiles">
				<?php foreach ( $colours as $colour => $energy ) : ?>
					<article data-colour="<?php echo esc_attr( $colour ); ?>">
						<h3><?php echo esc_html( $energy['name'] ); ?></h3>
						<dl><?php foreach ( $traits as $name => $label ) : ?>
							<div>
								<dt><?php echo esc_html( $label ); ?></dt>
								<dd><?php if ( in_array( $name, array( 'values', 'focus' ), true ) ) {
									echo esc_html( $energy[ $name ] );
								} else {
									$bullets( $energy[ $name ] );
								} ?></dd>
							</div>
						<?php endforeach; ?></dl>
					</article>
				<?php endforeach; ?>
			</div>
			<?php
			// Crop the four figures from the same 576 × 624 sprite as the Discovery wheel.
			$gestures = array_intersect_key( array(
				'blue'   => array( 'observer', '128 131 79 123' ),
				'red'    => array( 'director', '342 145 101 116' ),
				'green'  => array( 'supporter', '123 389 78 107' ),
				'yellow' => array( 'inspirer', '340 397 157 105' ),
			), $colours );
			$sprite = 'assets/service-icons/discovery-gestures.svg';
			$sprite_url = add_query_arg( 'ver', filemtime( get_theme_file_path( $sprite ) ), get_theme_file_uri( $sprite ) );
			?>
			<div id="<?php echo esc_attr( wp_unique_prefixed_id( 'colour-energy-map-' ) ); ?>" class="energy-map<?php echo count( $gestures ) < 4 ? ' is-partial' : ''; ?>">
				<?php foreach ( array( 'thinking', 'feeling' ) as $axis ) : ?>
					<span class="energy-axis axis-<?php echo esc_attr( $axis ); ?>"><?php echo esc_html( $args[ $axis ] ); ?></span>
				<?php endforeach; ?>
				<div class="energy-midline">
					<?php foreach ( array( 'introvert', 'perception', 'extrovert' ) as $axis ) : ?>
						<span class="energy-axis axis-<?php echo esc_attr( $axis ); ?>"><?php echo esc_html( $args[ $axis ] ); ?></span>
					<?php endforeach; ?>
				</div>
				<?php foreach ( $gestures as $colour => list( $symbol, $view_box ) ) :
					$energy = $colours[ $colour ];
					$x = in_array( $colour, array( 'blue', 'green' ), true ) ? 'introvert' : 'extrovert';
					$y = in_array( $colour, array( 'blue', 'red' ), true ) ? 'thinking' : 'feeling';
					$axes = $args[ $x ] . ' · ' . $args[ $y ];
					?>
					<article data-colour="<?php echo esc_attr( $colour ); ?>" data-x="<?php echo esc_attr( $x ); ?>" data-y="<?php echo esc_attr( $y ); ?>">
						<button hidden type="button" aria-pressed="false" aria-label="<?php echo esc_attr( $energy['name'] . ' · ' . $axes ); ?>"></button>
						<div class="energy-message">
							<p class="energy-label"><?php echo esc_html( $energy['name'] ); ?></p>
							<p class="energy-mobile-axis"><?php echo esc_html( $axes ); ?></p>
							<h3><?php echo esc_html( $args['phrase'] ); ?> <em><?php echo esc_html( $energy['accent'] ); ?></em></h3>
						</div>
						<?php if ( trim( (string) $energy['tips'] ) ) : ?>
							<div class="energy-tips">
								<strong><?php esc_html_e( 'Do', 'victus-people' ); ?>:</strong>
								<?php $bullets( $energy['tips'] ); ?>
							</div>
							<svg class="energy-gesture" viewBox="<?php echo esc_attr( $view_box ); ?>" aria-hidden="true" focusable="false">
								<use href="<?php echo esc_url( $sprite_url . '#' . $symbol ); ?>" width="576" height="624" />
							</svg>
						<?php endif; ?>
					</article>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
