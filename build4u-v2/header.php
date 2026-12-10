<?php

defined( 'ABSPATH' ) || exit;
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<script>try{document.documentElement.dataset.theme=localStorage.getItem('build4u-theme')==='light'?'light':'dark'}catch(e){document.documentElement.dataset.theme='dark'}</script>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main-content">Skip to content</a>
<div class="announcement-bar">
	<div class="container announcement-bar__inner"><span class="status-pip" aria-hidden="true"></span><p><strong>Your brand stays front and centre.</strong> We connect the systems behind it.</p><a href="<?php echo esc_url( b4v2_page_url( 'contact' ) ); ?>">Plan your setup <span aria-hidden="true">→</span></a></div>
</div>
<header class="site-header" data-site-header>
	<div class="container site-header__inner">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Build4U home">
			<span class="brand__mark" aria-hidden="true"><svg viewBox="0 0 48 48"><rect width="48" height="48" rx="14" fill="currentColor" opacity=".12"/><rect x="10" y="27" width="5" height="11" rx="2.5" fill="currentColor" opacity=".4"/><rect x="18" y="21" width="5" height="17" rx="2.5" fill="currentColor" opacity=".62"/><rect x="26" y="15" width="5" height="23" rx="2.5" fill="currentColor" opacity=".82"/><rect x="34" y="9" width="5" height="29" rx="2.5" fill="currentColor"/></svg></span>
			<span class="brand__word">Build<span>4U</span></span>
		</a>
		<nav class="site-nav" id="primary-navigation" aria-label="Primary navigation">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'primary-menu',
					'menu_id'        => 'build4u-primary-menu',
					'fallback_cb'    => 'b4v2_nav_fallback',
					'depth'          => 2,
				)
			);
			?>
		</nav>
		<div class="site-header__actions">
			<button class="theme-switch" type="button" aria-label="Switch to light theme" aria-pressed="false" data-theme-switch><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32 1.41 1.41M2 12h2m16 0h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"/></svg><span>Light</span></button>
			<a class="button button--primary button--small header-cta" href="<?php echo esc_url( b4v2_page_url( 'contact' ) ); ?>">Free assessment <span class="button__icon"><?php echo b4v2_icon( 'arrow' ); ?></span></a>
			<button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-navigation" aria-label="Open menu" data-menu-toggle><span></span><span></span></button>
		</div>
	</div>
</header>
