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

function vp_menu_locations() {
	return array_intersect_key( get_registered_nav_menus(), array_flip( array( 'primary', 'explore', 'services', 'legal' ) ) );
}

add_action( 'acf/render_field/key=field_vp_options_navigation', static function () {
	if ( ! current_user_can( 'edit_theme_options' ) ) { return; }
	$shortcuts = array();
	$pages = get_post_type_object( 'page' );
	if ( current_user_can( $pages->cap->edit_posts ) ) {
		if ( current_user_can( $pages->cap->create_posts ) ) {
			$shortcuts['Create page with Page Builder'] = admin_url( 'post-new.php?post_type=page&vp_builder=1' );
		}
		$shortcuts['All pages'] = admin_url( 'edit.php?post_type=page' );
		$home = (int) get_option( 'page_on_front' );
		if ( $home && current_user_can( 'edit_post', $home ) ) { $shortcuts['Edit homepage'] = get_edit_post_link( $home, 'raw' ); }
	}
	$shortcuts['View site'] = home_url( '/' );
	$menus = wp_get_nav_menus();
	$assigned = get_nav_menu_locations();
	$manage = admin_url( 'nav-menus.php' );
	wp_nonce_field( 'vp_assign_menus', 'vp_menu_nonce', false );
	?>
	<div class="vp-navigation">
		<?php foreach ( array( $shortcuts, vp_item_shortcuts() ) as $links ) : ?>
			<div class="vp-settings-links"><?php foreach ( $links as $label => $url ) : ?>
				<a class="button" href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $label ); ?></a>
			<?php endforeach; ?></div>
		<?php endforeach; ?>
		<h3>Navigation menus</h3>
		<p>Choose a menu for each location and click Save settings. Use Edit menu to change links, order or submenus.</p>
		<div class="vp-menu-grid">
			<?php foreach ( vp_menu_locations() as $name => $label ) :
				$current = (int) ( $assigned[ $name ] ?? 0 ); ?>
				<div class="vp-menu-location">
					<label for="vp-menu-<?php echo esc_attr( $name ); ?>"><?php echo esc_html( $label ); ?></label>
					<select id="vp-menu-<?php echo esc_attr( $name ); ?>" name="vp_menus[<?php echo esc_attr( $name ); ?>]">
						<option value="0">Select a menu</option>
						<?php foreach ( $menus as $menu ) : ?>
							<option value="<?php echo (int) $menu->term_id; ?>" <?php selected( $current, $menu->term_id ); ?>><?php echo esc_html( $menu->name ); ?></option>
						<?php endforeach; ?>
					</select>
					<a target="_blank" rel="noopener" href="<?php echo esc_url( add_query_arg( 'menu', $current, $manage ) ); ?>" <?php if ( ! $current ) { echo 'hidden'; } ?>>Edit menu ↗<span class="screen-reader-text"> for <?php echo esc_html( $label ); ?> (opens in a new tab)</span></a>
				</div>
			<?php endforeach; ?>
		</div>
		<div class="vp-settings-links">
			<a class="button" href="<?php echo esc_url( add_query_arg( array( 'menu' => 0, 'action' => 'edit' ), $manage ) ); ?>">Create menu</a>
			<a class="button" href="<?php echo esc_url( $manage ); ?>">Manage all menus</a>
		</div>
		<p>After publishing a page, add it to a menu in Appearance → Menus.</p>
	</div>
	<?php
} );

// Validate the complete selection before writing any native WordPress location.
function vp_menu_assignments() {
	$nonce = $_POST['vp_menu_nonce'] ?? '';
	if ( ! current_user_can( 'edit_theme_options' ) || ! is_string( $nonce ) || ! wp_verify_nonce( $nonce, 'vp_assign_menus' ) ) {
		return new WP_Error( 'vp_permissions', 'Reload Theme Settings and try again.' );
	}
	$values = $_POST['vp_menus'] ?? null;
	$locations = vp_menu_locations();
	if ( ! is_array( $values ) || array_diff_key( $values, $locations ) || array_diff_key( $locations, $values ) ) {
		return new WP_Error( 'vp_locations', 'Check the menu locations and try again.' );
	}
	$assigned = get_nav_menu_locations();
	$allowed = array_merge( array( '0' ), array_map( 'strval', wp_list_pluck( wp_get_nav_menus(), 'term_id' ) ) );
	foreach ( $values as $location => $value ) {
		if ( ! in_array( $value, $allowed, true ) ) {
			return new WP_Error( 'vp_menu', 'Choose an available menu for each location or select the empty option.' );
		}
		$assigned[ $location ] = (int) $value;
	}
	return $assigned;
}

add_action( 'acf/validate_save_post', static function () {
	if ( ! isset( $_POST['vp_menus'] ) && ! isset( $_POST['vp_menu_nonce'] ) ) { return; }
	$locations = vp_menu_assignments();
	if ( is_wp_error( $locations ) ) { acf_add_validation_error( '', $locations->get_error_message() ); }
} );

add_action( 'acf/options_page/save', static function ( $post_id, $slug ) {
	if ( 'vp-settings' !== $slug || ! isset( $_POST['vp_menus'] ) ) { return; }
	$locations = vp_menu_assignments();
	if ( ! is_wp_error( $locations ) && $locations !== get_nav_menu_locations() ) {
		set_theme_mod( 'nav_menu_locations', $locations );
	}
}, 10, 2 );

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
