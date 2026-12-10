<?php

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main-content" class="services-page">
<?php
b4v2_page_hero(
	'BUILD4U SERVICES',
	'Better digital systems',
	'start with your customer.',
	'Choose the service that solves today’s constraint. We shape websites, CRM connections and marketing workflows to support one consistent customer experience.',
	array(
		'label' => 'THE BUILD4U ECOSYSTEM',
		'title' => 'One joined-up plan.',
		'copy'  => 'Each service stands on its own, and can connect with the others when that makes sense for your business.',
		'steps' => array( 'Your website and content', 'Customer conversations', 'Search and follow-up' ),
	)
);
?>
	<section class="section services-overview"><div class="container"><div class="services-overview__intro" data-reveal><div><?php b4v2_section_heading( 'FIVE WAYS TO MAKE PROGRESS', 'A focused service, or a connected system.', 'Our services cover the customer journey from first search to enquiry, conversation and ongoing follow-up—including CRM solutions that help teams manage the lead after it arrives.', 'left' ); ?></div><p>We do not bundle every service by default. We start with your goals, current setup and team capacity, then make a recommendation that you can maintain.</p></div><div class="services-filter-bar"><label for="service-search">Find a service<?php echo b4v2_icon( 'search' ); ?><input id="service-search" type="search" placeholder="Search services" data-service-search></label><span data-service-count>5 services</span></div><div class="services-page-grid">
			<?php foreach ( b4v2_services() as $key => $service ) : ?>
				<article class="service-page-card" data-reveal data-service-card><div class="service-page-card__top"><span class="service-page-card__icon"><?php echo b4v2_icon( $service['icon'] ); ?></span><span class="service-page-card__index">0<?php echo esc_html( (string) ( array_search( $key, array_keys( b4v2_services() ), true ) + 1 ) ); ?></span></div><p class="service-page-card__category"><?php echo esc_html( $service['category'] ); ?></p><h2><?php echo esc_html( $service['name'] ); ?></h2><h3><?php echo esc_html( $service['tagline'] ); ?></h3><p><?php echo esc_html( $service['description'] ); ?></p><a class="text-link" href="<?php echo esc_url( b4v2_page_url( $service['slug'] ) ); ?>">See what is included <span aria-hidden="true">→</span></a></article>
			<?php endforeach; ?>
		</div><p class="service-filter-empty" data-service-empty hidden>No services match that search. Try a different word.</p></div></section>
	<section class="section service-connection-section"><div class="container service-connection"><div class="service-connection__copy" data-reveal><p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>CONNECTED, NOT COMPLICATED</p><h2>Your tools should help each other. <span>Not compete for attention.</span></h2><p>We connect your website forms to your CRM, coordinate content with search intent and link marketing activity to useful follow-up. The goal is not the biggest stack; it is a clear path from a customer's first question to your team's response.</p><a class="button button--primary" href="<?php echo esc_url( b4v2_page_url( 'solutions' ) ); ?>">See practical solutions <span class="button__icon"><?php echo b4v2_icon( 'arrow' ); ?></span></a></div><div class="service-connection__visual" data-reveal><div class="connection-node"><span><?php echo b4v2_icon( 'globe' ); ?></span><b>Get found</b><small>Search + social</small></div><i></i><div class="connection-node connection-node--main"><span><?php echo b4v2_icon( 'browser' ); ?></span><b>Give a clear experience</b><small>Your branded website</small></div><i></i><div class="connection-node"><span><?php echo b4v2_icon( 'workflow' ); ?></span><b>Follow through</b><small>CRM + automation</small></div><p>Illustrative customer journey</p></div></div></section>
	<section class="section services-commitments"><div class="container"><div class="commitment-grid"><article data-reveal><span><?php echo b4v2_icon( 'search' ); ?></span><h3>Research before recommendation</h3><p>We understand customers, tools and constraints before selecting an approach.</p></article><article data-reveal><span><?php echo b4v2_icon( 'bolt' ); ?></span><h3>Only the feature you need</h3><p>Custom development can reduce unused code and dependency overhead when it is the right fit.</p></article><article data-reveal><span><?php echo b4v2_icon( 'shield' ); ?></span><h3>Honest scope and trade-offs</h3><p>Third-party services, account access and platform rules are made clear before implementation.</p></article></div></div></section>
	<?php b4v2_immersive_sections( 'services' ); ?>
	<?php b4v2_cta_section( 'NO PRESSURE, NO TOOL CHECKLIST', 'Let’s find the smallest useful next step.', 'Tell us where customers, content or follow-up are getting stuck. We will help you map a plan around the business.', 'Request a free assessment' ); ?>
</main>
<?php
get_footer();
