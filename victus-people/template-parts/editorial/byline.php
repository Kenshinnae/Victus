<?php
$link = rawurlencode( get_permalink() );
$share = array( 'Facebook' => 'https://www.facebook.com/sharer/sharer.php?u=', 'LINE' => 'https://social-plugins.line.me/lineit/share?url=', 'LinkedIn' => 'https://www.linkedin.com/sharing/share-offsite/?url=' );
$authors = get_the_terms( get_the_ID(), 'vp_contributor' );
$tags = get_the_tag_list( '', ', ' );
?>
<footer class="post-credits"><div class="post-share"><b>Share this article</b><div><?php foreach ( $share as $platform => $url ) : ?>
	<a href="<?php echo esc_url( $url . $link ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( 'Share on ' . $platform ); ?>"><img alt="" width="24" height="24" src="<?php echo vp_icon_url( 'share-' . strtolower( $platform ) . '.svg' ); ?>"></a>
<?php endforeach; ?></div></div>
<p class="post-terms">This entry was posted in <?php the_category( ', ' ); if ( $tags && ! is_wp_error( $tags ) ) { echo ' and tagged ' . wp_kses_post( $tags ); } ?>.</p>
<?php if ( $authors && ! is_wp_error( $authors ) ) :
	foreach ( $authors as $author ) : ?>
	<div class="author-card"><div><?php echo vp_photo( vp_field( 'portrait', $author ), 'thumbnail' ); ?><strong><a rel="author" href="<?php echo esc_url( get_term_link( $author ) ); ?>"><?php echo esc_html( $author->name ); ?></a></strong></div>
		<?php echo wp_kses_post( wpautop( $author->description ) ); ?></div>
	<?php endforeach;
else : ?><div class="author-card"><div><span class="author-initial" aria-hidden="true"><?php echo esc_html( wp_html_excerpt( get_the_author(), 1 ) ); ?></span><strong><?php the_author(); ?></strong></div><?php echo wp_kses_post( wpautop( get_the_author_meta( 'description' ) ) ); ?></div>
<?php endif; ?></footer>
