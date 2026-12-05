<?php
$key = 'case_set_' . absint( $args['index'] );
$page = max( 1, absint( isset( $_GET[ $key ] ) && is_scalar( $_GET[ $key ] ) ? wp_unslash( $_GET[ $key ] ) : 1 ) );
$query_args = array( 'post_type' => 'case_study', 'post_status' => 'publish', 'has_password' => false,
	'posts_per_page' => max( 1, min( 24, (int) ( $args['batch'] ?: 4 ) ) ), 'paged' => $page,
	'orderby' => array( 'menu_order' => 'ASC', 'ID' => 'ASC' ), 'vp_pinned_cases' => $args['pinned'] ?: array(),
);
$cases = new WP_Query( $query_args );
$base = get_permalink();
$anchor = 'case-list-' . (int) $args['index'];
?>
<section class="case-directory wrap" id="<?php echo esc_attr( $anchor ); ?>" data-directory>
	<header><?php vp_case_heading( $args ); ?></header>
	<div class="case-directory-body"><div class="case-card-list">
		<?php foreach ( $cases->posts as $case ) { get_template_part( 'template-parts/cases/card', null, array( 'id' => $case->ID ) ); } ?>
		<?php if ( ! $cases->posts ) : ?><p>No case studies to show.</p><?php endif; ?>
	</div>
	<nav class="case-pagination" aria-label="Case study pages">
		<?php if ( $page > 1 ) : ?><a class="button button-white" href="<?php echo esc_url( add_query_arg( $key, $page - 1, $base ) . '#' . $anchor ); ?>">Previous cases</a><?php endif; ?>
		<?php if ( $page < $cases->max_num_pages ) : ?><a class="button button-white" data-case-more href="<?php echo esc_url( add_query_arg( $key, $page + 1, $base ) . '#' . $anchor ); ?>"><?php echo esc_html( $args['more'] ?: 'Load more cases' ); ?></a><?php endif; ?>
	</nav>
	<span class="sr-only" role="status" data-case-status></span></div>
</section>
