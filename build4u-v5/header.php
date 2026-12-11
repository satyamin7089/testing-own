<?php
/**
 * Site header: utility strip, sticky header, mega menu, mobile drawer.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<script>document.documentElement.className += ' js';</script>
<?php wp_body_open(); ?>
<?php b4u_sprite(); ?>
<a class="skip-link" href="#main-content"><?php esc_html_e( 'Skip to content', 'build4u' ); ?></a>

<div class="utility-bar">
	<div class="container utility-bar__inner">
		<p class="utility-bar__note">
			<span class="status-dot" aria-hidden="true"></span>
			<?php esc_html_e( 'One digital partner. Everything connected.', 'build4u' ); ?>
			<span class="utility-bar__sep" aria-hidden="true">·</span>
			<?php esc_html_e( 'Kanpur, India — working with businesses across India.', 'build4u' ); ?>
		</p>
		<p class="utility-bar__links">
			<a href="tel:+917007607191"><?php echo b4u_icon( 'phone', 'icon--xs' ); ?>+91 700 760 7191</a>
			<a href="mailto:support@build4u.in"><?php echo b4u_icon( 'mail', 'icon--xs' ); ?>support@build4u.in</a>
			<a class="utility-bar__wa" href="<?php echo esc_url( b4u_whatsapp_url() ); ?>" target="_blank" rel="noopener noreferrer"><?php echo b4u_icon( 'message', 'icon--xs' ); ?><?php esc_html_e( 'WhatsApp', 'build4u' ); ?></a>
		</p>
	</div>
</div>

<header class="site-header<?php echo is_front_page() ? ' site-header--over-hero' : ''; ?>" data-header>
	<div class="container site-header__inner">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'Build4U — home', 'build4u' ); ?>">
			<?php echo b4u_logo(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- inline vector logo. ?>
		</a>

		<nav class="site-nav" id="primary-navigation" aria-label="<?php esc_attr_e( 'Primary', 'build4u' ); ?>">
			<ul class="site-nav__list">
				<?php foreach ( b4u_nav_items() as $item ) : ?>
					<?php $is_mega = ! empty( $item['mega'] ); ?>
					<li class="site-nav__item<?php echo $is_mega ? ' site-nav__item--mega' : ''; ?>">
						<?php if ( $is_mega ) : ?>
							<button type="button"
								class="site-nav__link site-nav__link--trigger"
								aria-expanded="false"
								aria-controls="mega-services"
								aria-haspopup="true"
								data-mega-trigger>
								<?php echo esc_html( $item['label'] ); ?>
								<?php echo b4u_icon( 'chevron-down', 'site-nav__chevron' ); ?>
							</button>
						<?php else : ?>
							<a class="site-nav__link<?php echo ( is_page() && get_permalink() === $item['url'] ) ? ' is-current' : ''; ?>" href="<?php echo esc_url( $item['url'] ); ?>"<?php echo ( is_page() && get_permalink() === $item['url'] ) ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $item['label'] ); ?></a>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
			<?php b4u_mega_menu(); ?>
		</nav>

		<div class="site-header__actions">
			<a class="header-phone" href="tel:+917007607191">
				<?php echo b4u_icon( 'phone', 'icon--sm' ); ?>
				<span><?php esc_html_e( 'Talk to us', 'build4u' ); ?><strong>+91 700 760 7191</strong></span>
			</a>
			<?php echo b4u_button( __( 'Get a Consultation', 'build4u' ), b4u_page_url( 'contact' ), 'primary', array( 'class' => 'header-cta', 'icon' => 'arrow-right' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<button class="menu-toggle" type="button" aria-expanded="false" aria-controls="mobile-drawer" aria-label="<?php esc_attr_e( 'Open menu', 'build4u' ); ?>" data-drawer-toggle>
				<span class="menu-toggle__bars" aria-hidden="true"><span></span><span></span></span>
			</button>
		</div>
	</div>
</header>

<div class="drawer" id="mobile-drawer" data-drawer aria-hidden="true">
	<div class="drawer__backdrop" data-drawer-close tabindex="-1"></div>
	<div class="drawer__panel" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Site menu', 'build4u' ); ?>">
		<div class="drawer__head">
			<a class="brand brand--drawer" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'Build4U — home', 'build4u' ); ?>"><?php echo b4u_logo(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			<button class="drawer__close" type="button" data-drawer-close aria-label="<?php esc_attr_e( 'Close menu', 'build4u' ); ?>"><?php echo b4u_icon( 'close' ); ?></button>
		</div>
		<nav class="drawer__nav" aria-label="<?php esc_attr_e( 'Mobile', 'build4u' ); ?>">
			<a class="drawer__link" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'build4u' ); ?><?php echo b4u_icon( 'chevron-right', 'icon--sm' ); ?></a>
			<p class="drawer__label"><?php esc_html_e( 'Services', 'build4u' ); ?></p>
			<div class="drawer__services">
				<?php b4u_mobile_services(); ?>
			</div>
			<?php
			$mobile_secondary = array(
				'crm-integrations'   => __( 'CRM & Integrations', 'build4u' ),
				'custom-development' => __( 'Custom Development', 'build4u' ),
				'ecosystem'          => __( 'Ecosystem', 'build4u' ),
				'technology'         => __( 'Technology', 'build4u' ),
				'work'               => __( 'Work', 'build4u' ),
				'pricing'            => __( 'Pricing', 'build4u' ),
				'about'              => __( 'About', 'build4u' ),
				'blog'               => __( 'Blog', 'build4u' ),
			);
			foreach ( $mobile_secondary as $key => $label ) :
				?>
				<a class="drawer__link" href="<?php echo esc_url( b4u_page_url( $key ) ); ?>"><?php echo esc_html( $label ); ?><?php echo b4u_icon( 'chevron-right', 'icon--sm' ); ?></a>
			<?php endforeach; ?>
		</nav>
		<div class="drawer__foot">
			<?php echo b4u_button( __( 'Get a Consultation', 'build4u' ), b4u_page_url( 'contact' ), 'primary', array( 'class' => 'btn--block', 'icon' => 'arrow-right' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<a class="drawer__wa" href="<?php echo esc_url( b4u_whatsapp_url() ); ?>" target="_blank" rel="noopener noreferrer"><?php echo b4u_icon( 'message', 'icon--sm' ); ?><?php esc_html_e( 'WhatsApp us', 'build4u' ); ?></a>
			<p class="drawer__nap"><?php echo esc_html( b4u_contact()['address'] ); ?></p>
		</div>
	</div>
</div>

<main id="main-content" class="site-main">
