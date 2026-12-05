<?php $tag = $args['primary_heading'] ? 'h1' : 'h2'; ?>
<section class="case-banner panel"><div class="inner vp-enter">
	<?php if ( $args['rating'] !== '' ) : ?><div class="rating liquid-glass"><b><?php echo esc_html( $args['rating'] ); ?></b><img width="12" height="12" alt="" src="<?php echo vp_icon_url( 'star.svg' ); ?>"><span><?php echo esc_html( $args['rating_label'] ); ?></span></div><?php endif; ?>
	<<?php echo $tag; ?>><?php echo vp_case_lines( $args['heading'] ); ?> <em><?php echo vp_case_lines( $args['accent'] ); ?></em></<?php echo $tag; ?>>
	<?php if ( $args['body'] ) : ?><p><?php echo vp_case_lines( $args['body'] ); ?></p><?php endif; ?>
</div></section>
