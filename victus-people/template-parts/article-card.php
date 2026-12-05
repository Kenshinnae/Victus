<?php
$id = $args['id'];
$categories = get_the_category( $id );
$thumbnail = get_post_thumbnail_id( $id );
$image_args = array( 'sizes' => '(max-width: 699px) 92vw, (max-width: 1100px) 45vw, 412px' );
$position = $thumbnail ? get_post_meta( $thumbnail, '_vp_card_focus', true ) : '';
if ( is_numeric( $position ) ) { $image_args['style'] = sprintf( 'object-position:%.2f%% center', min( 100, max( 0, $position ) ) ); }
?>
<article class="article-card">
	<a href="<?php echo esc_url( get_permalink( $id ) ); ?>">
		<?php echo vp_photo( $thumbnail, 'large', $image_args ); ?>
		<?php if ( $categories ) : ?><span class="category"><?php echo esc_html( $categories[0]->name ); ?></span><?php endif; ?>
		<h3><?php echo esc_html( get_the_title( $id ) ); ?></h3>
	</a><time datetime="<?php echo esc_attr( get_the_date( DATE_W3C, $id ) ); ?>"><?php echo esc_html( get_the_date( 'd M Y', $id ) ); ?></time>
</article>
