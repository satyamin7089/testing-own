<?php

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main-content" class="solutions-page">
<?php
b4v2_page_hero(
	'BUILD4U SOLUTIONS',
	'Solve the bottleneck',
	'before adding more tools.',
	'We connect the part of your digital journey that is causing the most friction—website, CRM, payments, search or marketing follow-up.',
	array(
		'label' => 'SOLUTION DESIGN',
		'title' => 'Start from the constraint.',
		'copy'  => 'A useful solution fits your customers, systems and team—not the other way around.',
		'steps' => array( 'Name the customer problem', 'Choose the minimum useful system', 'Connect and measure the flow' ),
	)
);
?>
	<section class="section solutions-intro"><div class="container solutions-intro-grid"><div data-reveal><?php b4v2_section_heading( 'SOLUTIONS BUILT AROUND OUTCOMES', 'Make the journey easier to complete.', 'Different businesses have different constraints. These are starting points for a conversation, not fixed packages.', 'left' ); ?></div><p data-reveal>We review the customer journey, team capacity, current platforms and future plans. Then we recommend the simplest maintainable route, including its trade-offs.</p></div><div class="container solution-filters" role="group" aria-label="Filter solutions"><button type="button" class="is-active" data-solution-filter="all" aria-pressed="true">All solutions</button><button type="button" data-solution-filter="website" aria-pressed="false">Website</button><button type="button" data-solution-filter="growth" aria-pressed="false">Growth</button><button type="button" data-solution-filter="automation" aria-pressed="false">Automation</button></div><div class="container solution-grid">
		<article class="solution-card" data-solution-card="website" data-reveal><span class="solution-card__number">01</span><div class="solution-card__icon"><?php echo b4v2_icon( 'browser' ); ?></div><p>FOR SERVICE AND B2B BUSINESSES</p><h2>Website enquiries that reach the right person.</h2><p>Keep a branded form on your website, validate the details and send the lead into the CRM workflow your sales team already uses.</p><div class="solution-card__tags"><span>Website forms</span><span>CRM mapping</span><span>Lead ownership</span></div><a href="<?php echo esc_url( b4v2_page_url( 'services/website4u' ) ); ?>">Explore Website4U <span aria-hidden="true">→</span></a></article>
		<article class="solution-card" data-reveal data-solution-card="website"><span class="solution-card__number">02</span><div class="solution-card__icon"><?php echo b4v2_icon( 'lock' ); ?></div><p>FOR ECOMMERCE AND PAYMENT FLOWS</p><h2>Take payments without overbuilding.</h2><p>Assess a focused gateway integration when you need a payment flow, and use a commerce platform when catalogue, inventory, tax or order management calls for it.</p><div class="solution-card__tags"><span>Gateway API</span><span>Right-sized checkout</span><span>Provider requirements</span></div><a href="<?php echo esc_url( b4v2_page_url( 'services/website4u' ) ); ?>">Talk through the options <span aria-hidden="true">→</span></a></article>
		<article class="solution-card" data-reveal data-solution-card="growth"><span class="solution-card__number">03</span><div class="solution-card__icon"><?php echo b4v2_icon( 'search' ); ?></div><p>FOR LOCAL AND GROWING BUSINESSES</p><h2>Be useful where customers search.</h2><p>Research local and service intent, improve key pages and create accurate supporting content that gives a searcher a clear next step.</p><div class="solution-card__tags"><span>Local SEO</span><span>Search research</span><span>Useful content</span></div><a href="<?php echo esc_url( b4v2_page_url( 'services/seo4u' ) ); ?>">Explore SEO4U <span aria-hidden="true">→</span></a></article>
		<article class="solution-card" data-reveal data-solution-card="automation"><span class="solution-card__number">04</span><div class="solution-card__icon"><?php echo b4v2_icon( 'spark' ); ?></div><p>FOR LEAN MARKETING TEAMS</p><h2>Plan, approve and publish consistently.</h2><p>Build a sustainable social workflow with content planning, team review, platform-compliant scheduling and a clear way to measure performance.</p><div class="solution-card__tags"><span>Content calendar</span><span>Approval</span><span>Social automation</span></div><a href="<?php echo esc_url( b4v2_page_url( 'services/smo4u' ) ); ?>">Explore SMO4U <span aria-hidden="true">→</span></a></article>
	</div></section>
	<section class="section solutions-principle"><div class="container solutions-principle__inner" data-reveal><div class="solutions-principle__mark"><?php echo b4v2_icon( 'bolt' ); ?></div><div><p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>INDEPENDENT OF THE DEFAULT STACK</p><h2>Tools are options. <span>Your process is the brief.</span></h2><p>We do not require you to use a particular CRM, form page, page builder or ecommerce plugin. We do require a clear scope, access to the chosen platform and a plan to maintain the integration responsibly.</p></div></div></section>
	<section class="section solution-process"><div class="container"><?php b4v2_section_heading( 'HOW WE SCOPE A SOLUTION', 'A good recommendation answers four questions.', 'If any of these are still unclear, discovery is the right next step.', '' ); ?><div class="solution-question-grid"><article data-reveal><span>01</span><h3>Who is the customer?</h3><p>What are they trying to do, and where do they hesitate?</p></article><article data-reveal><span>02</span><h3>Where is the friction?</h3><p>Which step wastes time, loses context or creates avoidable effort?</p></article><article data-reveal><span>03</span><h3>What already exists?</h3><p>Which tools, data, accounts and skills should the solution work with?</p></article><article data-reveal><span>04</span><h3>Who maintains it?</h3><p>What needs to be documented, reviewed and supported after launch?</p></article></div></div></section>
	<?php b4v2_immersive_sections( 'solutions' ); ?>
	<?php b4v2_cta_section( 'YOUR PROCESS, YOUR WAY', 'Share the bottleneck. We’ll map the options.', 'We will talk through what is already working and which part is worth improving first.', 'Explore a solution' ); ?>
</main>
<?php
get_footer();
