	<?php $cases = array_values( array_filter( $args['stories'], static function ( $id ) { return 'testimonial' === get_post_type( $id ) && 'publish' === get_post_status( $id ) && '' === get_post_field( 'post_password', $id ) && '' !== trim( (string) vp_field( 'quote', $id ) ); } ) ); if ( $cases ) : ?>
	<div class="reviews" data-reviews role="region" aria-label="<?php echo esc_attr( $args['heading'] ); ?>" aria-roledescription="carousel">
	<div class="review-stage"><?php foreach ( $cases as $i => $id ) : ?>
		<article class="review" aria-roledescription="slide" aria-label="<?php echo (int) $i + 1; ?> of <?php echo count( $cases ); ?>" <?php echo $i ? 'hidden' : ''; ?>>
			<div class="portrait"><?php echo vp_gallery_photo( get_post_thumbnail_id( $id ), array( 'sizes' => '(max-width: 760px) 90vw, 464px' ) ); ?></div>
			<div class="review-copy"><div><h3 class="eyebrow"><?php echo esc_html( $args['heading'] ); ?></h3><span class="quote-mark" aria-hidden="true">“</span>
				<blockquote><?php echo nl2br( vp_text( 'quote', $id ) ); ?></blockquote></div>
				<div class="review-author"><div><strong><?php echo esc_html( vp_field( 'person', $id ) ?: get_the_title( $id ) ); ?></strong><p><?php echo vp_text( 'position', $id ); ?></p>
				<?php if ( $logo = vp_field( 'logo', $id ) ) : ?><div class="case-brand"><?php echo vp_photo( $logo, 'medium' ); ?></div><?php endif; ?></div>
				<?php get_template_part( 'template-parts/cta', null, array( 'label' => vp_field( 'case_cta_label', $id ), 'url' => vp_field( 'case_cta_url', $id ) ?: get_permalink( get_post_meta( $id, '_vp_source_case', true ) ?: $id ), 'style' => 'navy' ) ); ?></div>
			</div>
		</article>
	<?php endforeach; ?></div>
	<?php get_template_part( 'template-parts/slider-controls', null, array( 'count' => count( $cases ), 'label' => 'client story', 'counter' => true ) ); ?>
	</div><?php endif; ?>
