<?php

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main-content" class="not-found">
	<div class="container not-found__inner">
		<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>Error 404</p>
		<h1>This page went <span>off the map.</span></h1>
		<p>The page may have moved or the address may be incomplete. Let’s get you back to the right place.</p>
		<div class="not-found__actions"><a class="button button--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">Return home <span class="button__icon"><?php echo b4v2_icon( 'arrow' ); ?></span></a><a class="button button--quiet" href="<?php echo esc_url( b4v2_page_url( 'services' ) ); ?>">Explore services</a></div>
	</div>
</main>
<?php
get_footer();
