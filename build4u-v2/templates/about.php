<?php

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main-content" class="about-page">
<?php
b4v2_page_hero(
	'ABOUT BUILD4U',
	'Technology and marketing',
	'under one roof.',
	'Build4U.in is owned by ASRSBot Technology. We help growing businesses build a useful digital foundation, connect the systems they rely on and communicate with customers more clearly.',
	array(
		'label' => 'HOW WE WORK',
		'title' => 'Purpose before platform.',
		'copy'  => 'We learn what your customers need and what your team can maintain before recommending a tool or feature.',
		'steps' => array( 'Listen to the real requirement', 'Plan a right-sized solution', 'Build, connect and improve' ),
	)
);
?>
	<section class="section about-story-section">
		<div class="container about-story-grid">
			<div class="about-story-copy" data-reveal><?php b4v2_section_heading( 'WHO WE ARE', 'Digital work should make business feel simpler.', 'Build4U brings technology and marketing together so a website, search strategy and customer follow-up can support the same business goal.', 'left' ); ?><p>We work with Indian SMEs, MSMEs, startups, manufacturers, traders, professional firms and growing ecommerce businesses. The work may begin with one landing page or a complex CRM connection; the right scope depends on what the business actually needs.</p><p>Build4U.in is owned by ASRSBot Technology and based in Kanpur, Uttar Pradesh. We work with clear milestones, explain technical decisions in plain language and keep the customer experience at the centre.</p></div>
			<div class="about-principles" data-reveal><div class="about-principle"><span>01</span><div><h3>Clarity over cleverness</h3><p>Explain the trade-offs. Choose a solution the team can understand and maintain.</p></div></div><div class="about-principle"><span>02</span><div><h3>Useful over bloated</h3><p>Build only what matters. Avoid paying the performance and maintenance cost of features no one needs.</p></div></div><div class="about-principle"><span>03</span><div><h3>Evidence over promises</h3><p>Research search behaviour, measure the work and never guarantee rankings or instant growth.</p></div></div><div class="about-principle"><span>04</span><div><h3>People stay in control</h3><p>Automate repetitive steps while keeping consent, approval and customer context visible.</p></div></div></div>
		</div>
	</section>
	<section class="section about-method-section">
		<div class="container">
			<?php b4v2_section_heading( 'OUR APPROACH', 'A dependable process, from first question to launch.', 'The work is planned in visible steps. Scope, owners and dependencies are agreed before development begins.', '' ); ?>
			<div class="method-grid"><article class="method-card" data-reveal><span>01 / DISCOVER</span><div><?php echo b4v2_icon( 'search' ); ?></div><h3>Understand the business</h3><p>Goals, customers, current tools, content, risks and the things the team wants to change.</p></article><article class="method-card" data-reveal><span>02 / PLAN</span><div><?php echo b4v2_icon( 'workflow' ); ?></div><h3>Choose the right scope</h3><p>Define pages, features, integrations, responsibilities, dependencies and success measures.</p></article><article class="method-card" data-reveal><span>03 / BUILD</span><div><?php echo b4v2_icon( 'browser' ); ?></div><h3>Develop and connect</h3><p>Build the experience, test forms and integrations, and check the site across common screen sizes.</p></article><article class="method-card" data-reveal><span>04 / IMPROVE</span><div><?php echo b4v2_icon( 'bolt' ); ?></div><h3>Support the next step</h3><p>Review what is working, keep the site maintained and prioritise improvements with evidence.</p></article></div>
		</div>
	</section>
	<section class="section about-stack-section">
		<div class="container about-stack-grid"><div data-reveal><p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>OUR TECHNOLOGY PRINCIPLE</p><h2>Independent by design. <span>Responsible in practice.</span></h2><p>We do not depend on a bundle of third-party plugins or hosted tools for the core experience. Where a small custom component is the better fit, we develop only the necessary function and keep it reviewable.</p><p>That is not a claim that every commercial plugin is unsafe. Good software can be used well. We assess maintenance, security, performance and fit—then recommend the lightest dependable option for the job.</p></div><div class="stack-card" data-reveal><div class="stack-card__row"><span class="stack-card__icon"><?php echo b4v2_icon( 'browser' ); ?></span><span><b>Brand-led website</b><small>Built for the visitor</small></span><span class="stack-card__badge">YOUR DESIGN</span></div><div class="stack-card__row"><span class="stack-card__icon"><?php echo b4v2_icon( 'workflow' ); ?></span><span><b>Custom connection</b><small>Only required data moves</small></span><span class="stack-card__badge">SCOPED</span></div><div class="stack-card__row"><span class="stack-card__icon"><?php echo b4v2_icon( 'shield' ); ?></span><span><b>Maintainable code</b><small>Reviewed and documented</small></span><span class="stack-card__badge">PURPOSEFUL</span></div><p class="stack-card__footnote">No platform is “set and forget”. Maintenance and security review remain part of responsible ownership.</p></div></div>
	</section>
	<section class="section about-location-section"><div class="container about-location-card" data-reveal><div><p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>BASED IN KANPUR, INDIA</p><h2>Local understanding. <span>Work that travels.</span></h2><p>Our team is based in Kanpur, Uttar Pradesh, and works with businesses across India. Whether the need is a local service website, a CRM-connected lead funnel or a broader digital growth plan, start with a conversation about the customer and the business.</p></div><div class="location-contact"><span class="location-contact__pin"><?php echo b4v2_icon( 'globe' ); ?></span><p>MIG-49, Barra-6<br>Kanpur, Uttar Pradesh 208027</p><a href="tel:+917007607191">+91 700 760 7191</a><a href="mailto:support@build4u.in">support@build4u.in</a></div></div></section>
	<?php b4v2_immersive_sections( 'about' ); ?>
	<?php b4v2_cta_section( 'READY WHEN YOU ARE', 'Bring us the problem—not a list of tools.', 'We will help you identify the right first move and explain the trade-offs before any build begins.', 'Talk to Build4U' ); ?>
</main>
<?php
get_footer();
