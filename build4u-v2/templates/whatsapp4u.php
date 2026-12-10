<?php

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main-content" class="whatsapp4u-page">
<?php
b4v2_page_hero(
	'WHATSAPP4U · BUSINESS COMMUNICATION',
	'Keep every customer',
	'conversation moving.',
	'Plan a WhatsApp Business Platform setup that gives customers a useful way to reach your team and gives your team a clear, compliant way to respond.',
	array(
		'label' => 'WHATSAPP4U',
		'title' => 'A conversation, not a queue.',
		'copy'  => 'Route support, sales and updates with the right context and clear ownership.',
		'steps' => array( 'Customer opts in', 'Workflow routes the message', 'A person or approved automation replies' ),
	)
);
?>
	<section class="section whatsapp-intro"><div class="container whatsapp-intro-grid"><div data-reveal><?php b4v2_section_heading( 'WHATSAPP BUSINESS PLATFORM', 'Make WhatsApp useful for the whole team.', 'Move beyond one shared phone when your customer volume and support process need more structure.', 'left' ); ?><p>WhatsApp4U helps plan official platform onboarding, team workflows and message journeys. We design around the customer’s consent and the rules of the WhatsApp Business Platform—not bulk messaging shortcuts.</p><a class="button button--primary" href="<?php echo esc_url( b4v2_page_url( 'contact' ) ); ?>">Discuss WhatsApp for your business <span class="button__icon"><?php echo b4v2_icon( 'arrow' ); ?></span></a></div><div class="wa-message-card" data-reveal><div class="wa-message-card__top"><span class="wa-avatar">B</span><span><b>Build4U business</b><small>Illustrative customer flow</small></span><span class="wa-official">PLATFORM FLOW</span></div><div class="wa-bubble wa-bubble--customer">Hi, I’d like to know more about your service.<small>10:42</small></div><div class="wa-bubble wa-bubble--business">Thanks for reaching out. What would you like help with?<small>10:43</small></div><div class="wa-quick-replies"><button type="button" data-wa-reply="Website enquiry">Website enquiry</button><button type="button" data-wa-reply="Talk to a person">Talk to a person</button></div><p class="wa-demo-reply" data-wa-reply-status aria-live="polite">Choose a sample reply to see where the conversation can go.</p><div class="wa-message-card__foot"><span class="wa-message-card__dot"></span>Opt-in and message rules matter.</div></div></div></section>
	<section class="section whatsapp-usecases"><div class="container"><?php b4v2_section_heading( 'USE CASES', 'The right message at the right point.', 'WhatsApp can support customer service and operations when the flow is helpful, permitted and well managed.', '' ); ?><div class="wa-usecase-grid"><article data-reveal><span><?php echo b4v2_icon( 'message' ); ?></span><h3>New enquiries</h3><p>Welcome incoming questions, route them to the right team and preserve the context your staff need.</p></article><article data-reveal><span><?php echo b4v2_icon( 'workflow' ); ?></span><h3>Service updates</h3><p>Share useful, expected updates such as an appointment reminder or an order notification when the use case is approved.</p></article><article data-reveal><span><?php echo b4v2_icon( 'shield' ); ?></span><h3>Support follow-up</h3><p>Give a team member ownership of an unresolved question and connect outcomes to the customer record.</p></article><article data-reveal><span><?php echo b4v2_icon( 'spark' ); ?></span><h3>Human hand-off</h3><p>Use automation for repetitive routing while keeping a clear way for a person to step in.</p></article></div></div></section>
	<section class="section whatsapp-compliance"><div class="container compliance-card"><div class="compliance-card__icon"><?php echo b4v2_icon( 'shield' ); ?></div><div><p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>BUILT AROUND PERMISSION</p><h2>Useful automation is <span>responsible automation.</span></h2><p>WhatsApp Business Platform onboarding and messaging depend on Meta’s current requirements, business verification, approved templates, opt-in and the conversation window. We explain the prerequisites and build within the current platform rules. Third-party platform access and messaging fees are set by the provider.</p></div><a class="text-link" href="<?php echo esc_url( b4v2_page_url( 'contact' ) ); ?>">Ask about eligibility <span aria-hidden="true">→</span></a></div></section>
	<section class="section whatsapp-process"><div class="container"><?php b4v2_section_heading( 'A CLEAR IMPLEMENTATION', 'From use case to working inbox.', 'We start with the experience and operating rules—not a promise to automate everything.', '' ); ?><div class="wa-process-grid"><article data-reveal><span>01</span><h3>Map the conversations</h3><p>Identify who writes first, what customers need and where a human should take over.</p></article><article data-reveal><span>02</span><h3>Check platform readiness</h3><p>Review business verification, number, account access, templates and the current provider setup.</p></article><article data-reveal><span>03</span><h3>Build the workflow</h3><p>Configure routing, approved automation, team ownership and agreed CRM connections.</p></article><article data-reveal><span>04</span><h3>Test and refine</h3><p>Run the customer journey, check hand-offs and update the workflow as the team learns.</p></article></div></div></section>
	<?php b4v2_immersive_sections( 'whatsapp4u' ); ?>
	<?php b4v2_cta_section( 'WHATSAPP BUSINESS API', 'Let’s make customer conversations easier to manage.', 'Share your use case and we’ll help you understand the right WhatsApp Business Platform setup.', 'Talk about WhatsApp4U' ); ?>
</main>
<?php
get_footer();
