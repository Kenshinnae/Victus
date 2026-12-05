<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main">Skip to content</a>
<header class="site-header">
	<div class="utility"><div class="wrap utility-inner"><?php vp_socials( true ); ?><div class="languages"><span lang="en" aria-current="true">English</span><span aria-disabled="true">Thai</span></div></div></div>
	<div class="mast"><div class="wrap mast-inner">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Victus People home"<?php if ( is_front_page() ) { echo ' aria-current="page"'; } ?>>
			<?php foreach ( array( 'on-hero' => vp_field( 'header_logo', 'option' ), 'on-white' => vp_field( 'header_scrolled_logo', 'option' ) ?: vp_field( 'footer_logo', 'option' ) ) as $state => $logo ) : ?>
				<span class="brand-<?php echo esc_attr( $state ); ?>"><?php echo vp_photo( $logo, 'full', array( 'alt' => '', 'loading' => 'eager', 'sizes' => '(max-width: 699px) 160px, 211px' ) ) ?: esc_html( get_bloginfo( 'name' ) ); ?></span>
			<?php endforeach; ?>
		</a>
		<button type="button" class="menu-toggle" aria-expanded="false" aria-controls="main-nav" aria-label="Open navigation"><span></span><span></span><span></span></button>
		<nav id="main-nav" aria-label="Main navigation"><?php vp_menu( 'primary' ); ?><div class="mobile-cta"><?php vp_button( 'header_cta', 'orange', 'option' ); ?></div></nav>
		<div class="desktop-cta"><?php vp_button( 'header_cta', 'orange', 'option' ); ?></div>
	</div></div>
</header>
