<?php
$groups = vp_resource_groups();
$order = array_map( 'absint', (array) ( $args['category_order'] ?? array() ) );
$groups = array_replace( array_intersect_key( array_fill_keys( $order, array() ), $groups ), $groups );
$anchor = 'resource-library-' . absint( $args['index'] );
$key = 'resource_category_' . absint( $args['index'] );
$initial = absint( $args['initial_category'] ?? 0 );
if ( ! isset( $groups[ $initial ] ) ) { $initial = (int) array_key_first( $groups ); }
$chosen = isset( $_GET[ $key ] ) && is_string( $_GET[ $key ] ) ? absint( wp_unslash( $_GET[ $key ] ) ) : 0;
$current = isset( $groups[ $chosen ] ) ? $chosen : $initial;
?>
<section class="resource-directory panel soft" id="<?php echo esc_attr( $anchor ); ?>" data-category-key="<?php echo esc_attr( $key ); ?>" data-initial="<?php echo absint( $initial ); ?>"><div class="inner">
	<h2><?php echo esc_html( $args['heading'] ?: vp_ui( 'Our Resources' ) ); ?></h2>
	<?php if ( $groups ) : ?>
	<nav class="resource-filters category-strip" aria-label="Filter resources by category">
		<?php foreach ( $groups as $id => $group ) : ?>
		<a href="<?php echo esc_url( add_query_arg( $key, $id ) . '#' . $anchor ); ?>" data-category="<?php echo absint( $id ); ?>"<?php echo $id === $current ? ' aria-current="true"' : ''; ?>><?php echo esc_html( $group['name'] ); ?></a>
		<?php endforeach; ?>
	</nav>
	<?php foreach ( $groups as $id => $group ) : ?>
	<div class="resource-grid" data-group="<?php echo absint( $id ); ?>"<?php echo $id === $current ? '' : ' hidden'; ?>>
		<?php foreach ( $group['items'] as $item ) { get_template_part( 'template-parts/resource-card', null, array( 'id' => $item->ID, 'category' => $group['name'] ) ); } ?>
	</div>
	<?php endforeach; ?>
	<p class="sr-only" role="status"></p>
	<?php else : ?><p class="resource-empty">New resources will appear here.</p><?php endif; ?>
</div></section>
