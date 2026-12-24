<?php get_header(); ?>
<main id="main" class="information-page"><section class="info-hero panel"><div class="inner vp-enter"><p class="eyebrow">Search results</p><h1><?php echo esc_html( get_search_query() ); ?></h1></div></section>
	<div class="info-content wrap"><?php if ( have_posts() ) : ?><ul class="site-results"><?php while ( have_posts() ) : the_post(); ?><li><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><?php the_excerpt(); ?></li><?php endwhile; ?></ul><?php the_posts_pagination(); else : ?><p>No pages matched your search. <a href="<?php echo esc_url( vp_language_home() ); ?>">Return to the homepage</a>.</p><?php endif; ?></div>
</main><?php get_footer();
