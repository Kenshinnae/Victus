<?php get_header(); ?>
<main class="editorial-page archive-articles" id="main">
	<section class="blog-banner panel"><div class="inner vp-enter">
		<h1>Leadership and Team Training in Thailand</h1>
		<p>Explore Insights Discovery®, team development, leadership training, executive coaching and cross-cultural programmes for organisations in Thailand and across APAC.</p>
	</div></section>
	<section class="services panel soft"><div class="inner">
		<h2><?php echo esc_html( vp_ui( 'Our services' ) ); ?></h2>
		<div class="service-grid" tabindex="0" aria-label="Services">
			<?php while ( have_posts() ) : the_post();
				get_template_part( 'template-parts/service-card', null, array( 'post' => get_post(), 'featured' => 0 === $GLOBALS['wp_query']->current_post ) );
			endwhile; ?>
		</div>
		<?php the_posts_pagination(); ?>
	</div></section>
</main>
<?php get_footer(); ?>
