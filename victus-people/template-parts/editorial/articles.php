<?php
$index = absint( $args['index'] );
$anchor = 'articles-' . $index;
$page_key = 'article_page_' . $index;
$cat_key = 'article_category_' . $index;
$page = max( 1, vp_blog_query_number( $page_key ) );
$base = $args['page_id'] ? get_permalink( $args['page_id'] ) : vp_language_home();
$chosen = array_filter( array_map( 'absint', (array) ( $args['categories'] ?? array() ) ) );
$terms = get_categories( array( 'hide_empty' => ! $chosen, 'include' => $chosen, 'orderby' => $chosen ? 'include' : 'name' ) );
$current = vp_blog_query_number( $cat_key );
if ( ! in_array( $current, wp_list_pluck( $terms, 'term_id' ), true ) ) { $current = 0; }
$url = static function ( $cat, $number = 1 ) use ( $base, $cat_key, $page_key, $anchor ) {
	$query = array();
	if ( $cat ) { $query[ $cat_key ] = $cat; }
	if ( $number > 1 ) { $query[ $page_key ] = $number; }
	return add_query_arg( $query, $base ) . '#' . $anchor;
};
$query = new WP_Query( array(
	'post_type' => 'post', 'post_status' => 'publish', 'ignore_sticky_posts' => true, 'cat' => $current,
	'paged' => $page, 'posts_per_page' => min( 24, max( 1, (int) ( ( $args['per_page'] ?? 0 ) ?: 6 ) ) ),
	'orderby' => array( 'date' => 'DESC', 'ID' => 'DESC' ), 'vp_pinned_posts' => $args['pinned'] ?? array(),
) );
?>
<section class="blog-directory panel soft" id="<?php echo esc_attr( $anchor ); ?>" data-article-directory><div class="inner">
	<?php vp_case_heading( $args ); ?>
	<nav class="blog-filters category-strip" aria-label="Filter articles by category">
		<?php foreach ( array( 0 => vp_ui( 'All Articles' ) ) + wp_list_pluck( $terms, 'name', 'term_id' ) as $term => $name ) : ?>
		<a href="<?php echo esc_url( $url( $term ) ); ?>" data-filter="<?php echo absint( $term ); ?>"<?php echo (int) $term === $current ? ' aria-current="true"' : ''; ?>><?php echo esc_html( $name ); ?></a>
		<?php endforeach; ?>
	</nav>
	<div class="blog-results"><?php foreach ( $query->posts as $article ) {
		get_template_part( 'template-parts/article-card', null, array( 'id' => $article->ID ) );
	} if ( ! $query->posts ) : ?><p>No articles in this selection yet.</p><?php endif; ?></div>
	<nav class="blog-paging" aria-label="Article pages"><?php if ( $page > 1 ) : ?><a class="button button-white" href="<?php echo esc_url( $url( $current, $page - 1 ) ); ?>">Previous articles</a><?php endif; ?>
		<?php if ( $page < $query->max_num_pages ) : ?><a class="button button-white" data-more href="<?php echo esc_url( $url( $current, $page + 1 ) ); ?>"><?php echo esc_html( ( $args['button'] ?? '' ) ?: vp_ui( 'Load more articles' ) ); ?></a><?php endif; ?>
	</nav>
	<p class="sr-only" role="status"></p>
</div></section>
