<?php

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main-content" class="marketing4u-page">
<?php
b4v2_page_hero(
	'MARKETING4U · EMAIL AND AUTOMATION',
	'Keep the right follow-up',
	'moving at the right time.',
	'Build useful, permission-led marketing journeys that help your team respond with context—without turning customer communication into noise.',
	array(
		'label' => 'MARKETING4U · AUTOMATION',
		'title' => 'Relevant, timely follow-up.',
		'copy'  => 'A simple trigger, a helpful message and an easy way to opt out.',
		'steps' => array( 'Understand the customer signal', 'Send useful follow-up', 'Measure the response' ),
	)
);
?>
	<section class="section marketing-intro"><div class="container marketing-intro-grid"><div data-reveal><?php b4v2_section_heading( 'MARKETING AUTOMATION', 'Make every follow-up more considered.', 'Email and automation work when the message is relevant, the timing makes sense and people have agreed to hear from you.', 'left' ); ?><p>Marketing4U can help with newsletters, nurture sequences, customer updates and CRM-connected follow-up. We map the customer journey first, define consent and audience rules, then automate only the repeatable parts.</p><p>We do not support unsolicited bulk messaging or hidden subscriptions. Deliverability, list permission and unsubscribe handling are part of a responsible setup.</p><a class="button button--primary" href="<?php echo esc_url( b4v2_page_url( 'contact' ) ); ?>">Plan a marketing workflow <span class="button__icon"><?php echo b4v2_icon( 'arrow' ); ?></span></a></div><div class="journey-card" data-reveal><div class="journey-card__head"><span><?php echo b4v2_icon( 'workflow' ); ?></span><span><b>ENQUIRY FOLLOW-UP</b><small>ILLUSTRATIVE JOURNEY</small></span><i>01</i></div><div class="journey-line"><span class="journey-line__dot"></span><div><b>Website enquiry received</b><small>Consent and source recorded</small></div></div><div class="journey-line"><span class="journey-line__dot"></span><div><b>Team reviews the lead</b><small>CRM task or owner assigned</small></div></div><div class="journey-line journey-line--last"><span class="journey-line__dot"></span><div><b>Helpful follow-up sent</b><small>Only with the right permission</small></div></div><button class="journey-step-toggle" type="button" data-journey-step aria-pressed="false">Preview the next step <span aria-hidden="true">→</span></button><p class="journey-step-note" data-journey-note hidden>When a person replies, the CRM can assign the next action to a team member instead of sending another automated message.</p><div class="journey-card__footer"><span>Human review</span><span>Clear opt-out</span></div></div></div></section>
	<section class="section marketing-scenarios"><div class="container"><?php b4v2_section_heading( 'USEFUL AUTOMATION IDEAS', 'Small workflows that remove repetitive work.', 'Automation should make the process clearer to customers and easier for your team to manage.', '' ); ?><div class="scenario-grid"><article data-reveal><span><?php echo b4v2_icon( 'mail' ); ?></span><h3>Welcome and onboarding</h3><p>Send the next useful step after a customer subscribes or starts a service.</p><em>With consent</em></article><article data-reveal><span><?php echo b4v2_icon( 'workflow' ); ?></span><h3>Lead follow-up</h3><p>Assign an owner or reminder when a new website lead reaches the CRM.</p><em>CRM dependent</em></article><article data-reveal><span><?php echo b4v2_icon( 'search' ); ?></span><h3>Content nurture</h3><p>Share a relevant guide based on the question someone asked or service they explored.</p><em>Audience-led</em></article><article data-reveal><span><?php echo b4v2_icon( 'check' ); ?></span><h3>Campaign reporting</h3><p>Connect the activity to a useful measurement instead of chasing vanity numbers.</p><em>Scoped to tools</em></article></div></div></section>
	<section class="section marketing-principles"><div class="container marketing-principles-grid"><div><p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>RESPONSIBLE BY DEFAULT</p><h2>Automation should respect <span>the person on the other end.</span></h2><p>We treat permission, unsubscribe, data minimisation and clear ownership as requirements—not polish to add later.</p></div><div class="marketing-principle-list"><div><span>01</span><b>Collect only the details needed</b></div><div><span>02</span><b>Use audiences and triggers people understand</b></div><div><span>03</span><b>Make subscription and opt-out clear</b></div><div><span>04</span><b>Review messages before they are automated</b></div></div></div></section>
	<?php b4v2_immersive_sections( 'marketing4u' ); ?>
	<?php b4v2_cta_section( 'EMAIL MARKETING AND CRM WORKFLOWS', 'Let’s design follow-up that feels human.', 'Tell us where conversations slow down and what a more useful customer journey would look like.', 'Discuss Marketing4U' ); ?>
</main>
<?php
get_footer();
