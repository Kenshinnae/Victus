<?php
defined( 'ABSPATH' ) || exit;

add_action( 'acf/init', function () {
	if ( ! function_exists( 'acf_add_options_page' ) ) { return; }
	acf_add_options_page( array(
		'page_title'      => 'Victus People Theme Settings',
		'menu_title'      => 'Theme Settings',
		'menu_slug'       => 'vp-settings',
		'icon_url'        => 'dashicons-admin-generic',
		'capability'      => 'edit_theme_options',
		'redirect'        => false,
		'update_button'   => 'Save settings',
		'updated_message' => 'Theme settings saved.',
	) );
} );

add_action( 'admin_enqueue_scripts', function ( $screen ) {
	if ( 'toplevel_page_vp-settings' !== $screen ) { return; }
	$file = 'assets/css/settings.css';
	wp_enqueue_style( 'vp-admin-settings', get_theme_file_uri( $file ), array(), filemtime( get_theme_file_path( $file ) ) );
} );

add_filter( 'acf/validate_value/key=field_vp_options_socials_url', function ( $valid, $value ) {
	$value = trim( (string) $value );
	if ( true !== $valid || '' === $value || '#' === $value || vp_social_destination( $value ) ) { return $valid; }
	return 'Enter a profile link (for example, https://www.instagram.com/youraccount/), an email address or a phone number.';
}, 10, 2 );

add_action( 'acf/options_page/submitbox_before_major_actions', function ( $page ) {
	if ( 'vp-settings' !== $page['menu_slug'] ) { return; }
	$home = (int) get_option( 'page_on_front' );
	$links = array( 'Edit menus and submenus' => admin_url( 'nav-menus.php' ) );
	if ( $home && current_user_can( 'edit_post', $home ) ) {
		$links['Edit homepage content'] = get_edit_post_link( $home, 'raw' );
	}
	if ( current_user_can( 'manage_options' ) ) {
		$links['Change the site title and site icon'] = admin_url( 'options-general.php' );
	}
	?>
	<div class="vp-settings-help">
		<p>Choose a tab, edit the fields and select <strong>Save settings</strong> to apply your changes across the site.</p>
		<p><a href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" rel="noopener">View site in a new tab</a></p>
		<h3>Related settings</h3>
		<ul><?php foreach ( $links as $label => $url ) : ?>
			<li><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $label ); ?></a></li>
		<?php endforeach; ?></ul>
	</div>
	<?php
} );
