<section class="case-timeline wrap"><header><?php vp_case_heading( $args ); ?></header>
	<ol><?php foreach ( $args['steps'] ?: array() as $i => $step ) : ?><li><span class="case-step-number" aria-hidden="true"><?php echo $i + 1; ?></span><div><h3><?php echo esc_html( $step['title'] ); ?></h3><p><?php echo vp_case_lines( $step['body'] ); ?></p></div></li><?php endforeach; ?></ol>
</section>
