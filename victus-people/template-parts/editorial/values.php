<section class="about-values wrap">
	<header><?php vp_case_heading( $args ); ?></header>
	<div class="value-grid"><?php foreach ( $args['cards'] ?: array() as $card ) : ?>
		<article class="value-card"><span class="value-icon"><img alt="" width="24" height="24" loading="lazy" src="<?php echo vp_icon_url( 'value-' . sanitize_key( $card['icon'] ?: 'empathy' ) . '.svg' ); ?>"></span>
			<h3><?php echo esc_html( $card['title'] ); ?></h3><p class="value-question"><?php echo esc_html( $card['question'] ); ?></p><p><?php echo esc_html( $card['body'] ); ?></p>
		</article><?php endforeach; ?></div>
</section>
