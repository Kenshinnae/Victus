<section class="case-findings wrap"><div class="case-findings-copy"><header><?php vp_case_heading( $args ); ?></header>
	<div class="case-prose"><?php echo vp_case_copy( $args['body'] ); ?></div>
	<?php vp_case_quote( $args ); ?></div>
	<?php get_template_part( 'template-parts/cases/wheel', null, $args ); ?>
</section>
