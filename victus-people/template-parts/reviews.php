<?php
$ids = vp_home_carousel_posts( 'testimonial', $args['selected_testimonials'] ?? array() );
$ids = array_filter( $ids, static function ( $id ) { return '' !== trim( (string) vp_field( 'quote', $id ) ); } );
if ( ! $ids ) { return; }
$eyebrow = $args['review_eyebrow'] ?? 'Testimonials';
$title = ( $args['review_title'] ?? '' ) ?: 'Client Experiences  That Speak for Victus People';
$section_id = $args['section_id'] ?? 'testimonials';
?>
<section class="home-testimonials wrap <?php echo esc_attr( $args['section_class'] ?? '' ); ?>" id="<?php echo esc_attr( $section_id ); ?>" data-home-carousel aria-roledescription="carousel" aria-labelledby="<?php echo esc_attr( $section_id . '-title' ); ?>">
	<header class="testimonial-heading">
		<?php if ( $eyebrow ) : ?><p class="eyebrow"><?php echo esc_html( $eyebrow ); ?></p><?php endif; ?>
		<h2 id="<?php echo esc_attr( $section_id . '-title' ); ?>"><?php echo esc_html( $title ); ?></h2>
	</header>
	<div class="home-card-navigation testimonial-stage">
		<div class="home-carousel-track testimonial-track" <?php if ( ! empty( $args['stories_anchor'] ) ) : ?>id="client-stories" <?php endif; ?>data-home-track tabindex="0" role="group" aria-label="<?php echo esc_attr( ( $args['review_heading'] ?? '' ) ?: 'Client testimonials' ); ?>">
			<?php foreach ( $ids as $id ) :
				$author = vp_field( 'person', $id ) ?: get_the_title( $id );
				$link_label = ! empty( $args['link_stories'] ) ? vp_field( 'case_cta_label', $id ) : '';
				$story_url = $link_label ? vp_url( vp_field( 'case_cta_url', $id ) ?: get_permalink( get_post_meta( $id, '_vp_source_case', true ) ?: $id ) ) : '';
				?>
				<article class="testimonial-card">
					<div class="testimonial-quote">
						<blockquote tabindex="0"><?php echo vp_case_lines( vp_field( 'quote', $id ) ); ?></blockquote>
						<input type="range" min="0" value="0" step="1" aria-label="<?php echo esc_attr( 'Scroll quotation by ' . $author ); ?>" hidden>
					</div>
					<footer class="testimonial-author">
						<?php echo vp_photo( get_post_thumbnail_id( $id ), 'thumbnail', array( 'class' => 'testimonial-portrait', 'alt' => '', 'sizes' => '60px' ) ); ?>
						<div class="testimonial-byline">
							<strong><?php if ( $story_url ) : ?>
								<a href="<?php echo $story_url; ?>" aria-label="<?php echo esc_attr( $author . ' — ' . $link_label ); ?>"><?php echo esc_html( $author ); ?></a>
							<?php else : ?>
								<?php echo esc_html( $author ); ?>
							<?php endif; ?></strong>
							<?php if ( $position = vp_field( 'position', $id ) ) : ?><p><?php echo esc_html( $position ); ?></p><?php endif; ?></div>
						<?php echo vp_photo( vp_field( 'logo', $id ), 'medium', array( 'class' => 'testimonial-logo', 'sizes' => '85px' ) ); ?>
					</footer>
				</article>
			<?php endforeach; ?>
		</div>
		<?php get_template_part( 'template-parts/slider-controls', null, array( 'count' => count( $ids ), 'label' => 'testimonial', 'hidden' => true ) ); ?>
	</div>
	<div class="carousel-dots testimonial-dots" data-home-dots role="group" aria-label="Testimonial slides" hidden></div>
</section>
