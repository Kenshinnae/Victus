<?php $tag = $args['primary_heading'] ? 'h1' : 'h2'; ?>
<section class="case-intro wrap"><div class="vp-enter">
	<?php if ( vp_field( 'context' ) ) : ?><p><?php echo vp_text( 'context' ); ?></p><?php endif; ?>
	<<?php echo $tag; ?>><?php echo vp_case_lines( $args['heading'] ?: get_the_title() ); ?></<?php echo $tag; ?>>
</div></section>
