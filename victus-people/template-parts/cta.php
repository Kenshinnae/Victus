<?php
defined( 'ABSPATH' ) || exit;
if ( empty( $args['label'] ) ) { return; }
$url = vp_url( $args['url'], ! empty( $args['local_anchor'] ) );
$style = $args['style'];
$target = ! empty( $args['new_tab'] ) ? ' target="_blank" rel="noopener noreferrer"' : '';
$class = 'button button-' . esc_attr( $style );
echo $url ? '<a class="' . $class . '" href="' . $url . '"' . $target . '>' : '<span class="' . $class . '">';
echo esc_html( $args['label'] );
if ( $url && $target ) { echo '<span class="sr-only"> (opens in a new tab)</span>'; }
if ( 'white' !== $style ) : ?>
	<img alt="" width="18" height="18" loading="<?php echo esc_attr( $args['loading'] ?? 'lazy' ); ?>" src="<?php echo vp_icon_url( 'navy' === $style ? 'arrow-light.svg' : 'arrow.svg' ); ?>">
<?php endif;
echo $url ? '</a>' : '</span>';
