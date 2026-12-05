<section class="about-certifications wrap"><h2 class="eyebrow"><?php echo esc_html( $args['heading'] ); ?></h2>
	<ul><?php foreach ( $args['logos'] ?: array() as $id ) : ?><li><?php echo vp_photo( $id, 'medium', array( 'sizes' => '184px' ) ); ?></li><?php endforeach; ?></ul>
</section>
