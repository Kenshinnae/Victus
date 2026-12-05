<?php get_header(); ?>
<main class="editorial-page archive-articles" id="main"><section class="panel soft"><div class="inner">
	<h1 class="vp-enter"><?php the_archive_title(); ?></h1>
	<div class="blog-results"><?php while ( have_posts() ) : the_post(); get_template_part( 'template-parts/article-card', null, array( 'id' => get_the_ID() ) ); endwhile; ?></div>
	<?php the_posts_pagination(); ?>
</div></section></main>
<?php get_footer();
