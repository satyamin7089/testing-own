<?php
/**
 * Asset loading: self-hosted fonts, one design system, per-template layers.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

/**
 * Cache-busting version for a theme file (falls back to the theme version).
 *
 * @param string $relative Path relative to the theme root.
 * @return string
 */
function b4u_asset_version( $relative ) {
	$file = BUILD4U_DIR . '/' . ltrim( $relative, '/' );
	if ( file_exists( $file ) ) {
		return (string) filemtime( $file );
	}
	return BUILD4U_VERSION;
}

/**
 * Enqueue the shared design system plus the current template layer.
 */
function b4u_enqueue_assets() {
	$shared = array(
		'tokens'     => array( 'assets/css/tokens.css', array() ),
		'base'       => array( 'assets/css/base.css', array( 'tokens' ) ),
		'components' => array( 'assets/css/components.css', array( 'tokens' ) ),
		'graphics'   => array( 'assets/css/graphics.css', array( 'tokens' ) ),
		'nav'        => array( 'assets/css/mega-menu.css', array( 'tokens' ) ),
	);

	foreach ( $shared as $handle => $data ) {
		$path = $data[0];
		if ( ! file_exists( BUILD4U_DIR . '/' . $path ) ) {
			continue;
		}
		wp_enqueue_style(
			'b4u-' . $handle,
			BUILD4U_URI . '/' . $path,
			array_map( static fn( $dep ) => 'b4u-' . $dep, $data[1] ),
			b4u_asset_version( $path )
		);
	}

	$key = function_exists( 'b4u_template_key' ) ? b4u_template_key() : 'default';
	$map = array(
		'home'                => 'home',
		'services'            => 'services',
		'service-website4u'   => 'service',
		'service-whatsapp4u'  => 'service',
		'service-seo4u'       => 'service',
		'service-smo4u'       => 'service',
		'service-marketing4u' => 'service',
		'crm-integrations'    => 'crm',
		'custom-development'  => 'custom-development',
		'ecosystem'           => 'ecosystem',
		'technology'          => 'technology',
		'pricing'             => 'pricing',
		'about'               => 'about',
		'contact'             => 'contact',
		'work'                => 'work',
		'blog'                => 'blog',
		'archive'             => 'blog',
		'single'              => 'utility',
		'search'              => 'utility',
		'404'                 => 'utility',
		'thank-you'           => 'utility',
		'privacy-policy'      => 'utility',
		'terms'               => 'utility',
	);

	$layer = $map[ $key ] ?? 'default';
	$page_css = 'assets/css/pages/' . $layer . '.css';
	if ( $layer && file_exists( BUILD4U_DIR . '/' . $page_css ) ) {
		wp_enqueue_style( 'b4u-page-' . $layer, BUILD4U_URI . '/' . $page_css, array( 'b4u-components' ), b4u_asset_version( $page_css ) );
	}

	wp_enqueue_script(
		'b4u-main',
		BUILD4U_URI . '/assets/js/main.js',
		array(),
		b4u_asset_version( 'assets/js/main.js' ),
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);
	wp_localize_script( 'b4u-main', 'b4uSettings', array(
		'homeUrl'   => esc_url_raw( home_url( '/' ) ),
		'thankYou'  => esc_url_raw( b4u_page_url( 'thank-you' ) ),
		'whatsapp'  => esc_url_raw( b4u_whatsapp_url() ),
		'i18n'      => array(
			'sending'   => __( 'Sending…', 'build4u' ),
			'sent'      => __( 'Thank you — your message is in. We reply within one business day.', 'build4u' ),
			'queued'    => __( 'Saved. We could not reach our CRM just now, so your enquiry is queued and will be delivered automatically.', 'build4u' ),
			'error'     => __( 'Something went wrong. Please try again, or WhatsApp us on +91 700 760 7191.', 'build4u' ),
			'required'  => __( 'Please complete this field.', 'build4u' ),
			'email'     => __( 'Enter a valid email address.', 'build4u' ),
			'phone'     => __( 'Enter a phone number we can reach you on.', 'build4u' ),
			'consent'   => __( 'Please accept the privacy terms so we can contact you.', 'build4u' ),
			'pause'     => __( 'Pause live updates', 'build4u' ),
			'resume'    => __( 'Resume live updates', 'build4u' ),
		),
	) );

	if ( comments_open() && is_singular() ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'b4u_enqueue_assets' );

/**
 * Preload the two fonts that paint the first screen (never all of them).
 */
function b4u_preload_fonts() {
	// IBM Plex Sans is the only typeface. Two weights paint the first screen.
	$fonts = array(
		'assets/fonts/ibm-plex-sans-latin-600-normal.woff2',
		'assets/fonts/ibm-plex-sans-latin-400-normal.woff2',
		'assets/fonts/ibm-plex-mono-latin-400-normal.woff2',
	);
	foreach ( $fonts as $font ) {
		if ( ! file_exists( BUILD4U_DIR . '/' . $font ) ) {
			continue;
		}
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( BUILD4U_URI . '/' . $font )
		);
	}
}
add_action( 'wp_head', 'b4u_preload_fonts', 1 );

/**
 * Load the entry script as an ES module without blocking rendering.
 *
 * @param string $tag    Script tag.
 * @param string $handle Script handle.
 * @return string
 */
function b4u_module_script( $tag, $handle ) {
	if ( 'b4u-main' === $handle ) {
		$tag = str_replace( '<script ', '<script type="module" ', $tag );
	}
	return $tag;
}
add_filter( 'script_loader_tag', 'b4u_module_script', 10, 2 );

/**
 * A tiny inline theme-colour declaration so the browser chrome matches the
 * light-first palette before any CSS is parsed.
 */
function b4u_theme_color() {
	echo '<meta name="theme-color" content="#f5f9ff">' . "\n";
	echo '<meta name="color-scheme" content="light">' . "\n";
}
add_action( 'wp_head', 'b4u_theme_color', 2 );
