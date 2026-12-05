<?php
get_header();
while ( have_posts() ) :
	the_post();
	?>
	<main id="main" class="service-detail">
		<?php if ( vp_field( 'detail_hide_hero' ) ) : ?>
			<h1 class="sr-only"><?php the_title(); ?></h1>
		<?php else : ?>
		<section class="detail-hero panel">
			<div class="detail-hero-inner vp-enter">
				<div class="detail-hero-copy">
					<p class="eyebrow"><?php echo esc_html( vp_field( 'detail_eyebrow' ) ?: 'Our Service' ); ?></p>
					<h1><?php echo esc_html( vp_field( 'detail_heading' ) ?: get_the_title() ); ?></h1>
					<?php $intro = trim( (string) vp_field( 'detail_intro' ) ); ?>
					<?php if ( '' !== $intro ) : ?>
						<div class="detail-introduction<?php echo vp_field( 'detail_spacious_intro' ) ? ' is-spacious' : ''; ?>">
							<?php foreach ( preg_split( '/\R\s*\R/', $intro ) as $paragraph ) : ?>
								<p><?php echo nl2br( esc_html( $paragraph ), false ); ?></p>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
					<?php vp_button( 'detail_cta' ); ?>
				</div>
				<?php echo vp_photo( vp_field( 'detail_image' ) ?: get_post_thumbnail_id(), 'large', array( 'class' => 'detail-hero-image', 'loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '(max-width: 760px) 90vw, (max-width: 1440px) 40vw, 560px' ) ); ?>
			</div>
		</section>
		<?php endif; ?>
		<div class="service-sections"><?php vp_service_body( get_the_ID() ); ?></div>
	</main>
	<?php
endwhile;
get_footer();
