<?php
get_header();
?>
<main id="main" class="article-page"><?php while ( have_posts() ) : the_post();
	$id = get_the_ID();
	$categories = get_the_category();
	$cover = vp_field( 'article_cover', $id ) ?: get_post_thumbnail_id();
?>
<article class="longform">
	<header class="longform-header vp-enter">
		<?php if ( $categories ) : ?><div class="post-categories"><?php foreach ( $categories as $term ) : ?><a href="<?php echo esc_url( get_category_link( $term ) ); ?>"><?php echo esc_html( $term->name ); ?></a><?php endforeach; ?></div><?php endif; ?>
		<h1><?php the_title(); ?></h1>
		<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><img alt="" width="18" height="18" src="<?php echo vp_icon_url( 'post-calendar.svg' ); ?>"><?php echo esc_html( get_the_date( 'd M Y' ) ); ?></time>
	</header>
	<?php echo vp_photo( $cover, 'full', array( 'class' => 'longform-cover', 'sizes' => '(min-width:1280px) 1140px, 92vw', 'loading' => 'eager', 'fetchpriority' => 'high' ) ); ?>
	<div class="longform-columns">
		<nav class="post-toc" aria-label="<?php echo esc_attr( vp_ui( 'Table of Contents' ) ); ?>" hidden><h2><?php echo esc_html( vp_ui( 'Table of Contents' ) ); ?></h2><ol></ol></nav>
		<div class="post-copy"><?php the_content(); wp_link_pages(); ?></div>
	</div>
	<?php if ( ! post_password_required() ) { get_template_part( 'template-parts/editorial/byline' ); } ?>
</article>
<?php get_template_part( 'template-parts/editorial/related' ); endwhile; ?></main>
<?php get_footer();
