<?php
/**
 * Document head and opening body tag. Used by every page.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

$build4u_key   = build4u_current_page();
$build4u_data  = $build4u_key ? build4u_page_data( $build4u_key ) : null;
$build4u_base  = $build4u_data ? $build4u_data : build4u_page_data( '_fallback' );
$build4u_base  = $build4u_base ? $build4u_base : array();
$build4u_title = build4u_seo_title( $build4u_data );
$build4u_desc  = build4u_seo_description( $build4u_data );
?>
<?php if ( $build4u_data ) : ?>
<!doctype html>
<html <?php echo $build4u_data['htmlAttrs']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
<?php else : ?>
<!doctype html>
<html <?php language_attributes(); ?>>
<?php endif; ?>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
<title><?php echo esc_html( $build4u_title ); ?></title>
<?php if ( '' !== $build4u_desc ) : ?>
<meta name="description" content="<?php echo esc_attr( $build4u_desc ); ?>">
<meta property="og:title" content="<?php echo esc_attr( $build4u_title ); ?>">
<meta property="og:description" content="<?php echo esc_attr( $build4u_desc ); ?>">
<meta name="twitter:title" content="<?php echo esc_attr( $build4u_title ); ?>">
<meta name="twitter:description" content="<?php echo esc_attr( $build4u_desc ); ?>">
<?php endif; ?>
<?php echo isset( $build4u_base['head_extra'] ) ? $build4u_base['head_extra'] : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
<?php build4u_seo_schema_output( $build4u_data ); ?>
<?php build4u_head_assets( $build4u_base ); ?>
<?php build4u_page_css( $build4u_key ); ?>
<?php if ( ! $build4u_data ) : ?>
<link rel="stylesheet" href="<?php echo esc_url( get_stylesheet_uri() ); ?>">
<?php endif; ?>
<?php if ( is_admin_bar_showing() ) : ?>
<style id="build4u-admin-bar">
body.admin-bar .site-header { top: 46px; }
@media (min-width: 783px) { body.admin-bar .site-header { top: 32px; } }
</style>
<?php endif; ?>
<?php wp_head(); ?>
</head>
<?php if ( $build4u_data ) : ?>
<body <?php echo $build4u_data['bodyAttrs']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo is_admin_bar_showing() ? ' class="admin-bar"' : ''; ?>>
<?php else : ?>
<body <?php body_class(); ?>>
<?php endif; ?>
<?php wp_body_open(); ?>
