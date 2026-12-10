<?php

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main-content" class="contact-page">
<?php
b4v4_page_hero(
	'CONTACT BUILD4U',
	'Tell us what needs',
	'to work better.',
	'Share a little about your business and what is getting in the way. We will review the request and reply using your preferred contact method.',
	array(
		'label'        => 'START A CONVERSATION',
		'title'        => 'Clear questions. Useful next steps.',
		'copy'         => 'No pressure to buy a package. Let’s understand the requirement first.',
		'steps'        => array( 'Tell us what is happening', 'We review the requirement', 'We respond with a next step' ),
		'action_label' => 'Go to the enquiry form',
		'action_url'   => '#contact-form',
	)
);
?>
	<section class="section contact-content-section" id="contact-form"><div class="container contact-content-grid">
		<div class="contact-sidebar" data-reveal><p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>REACH THE TEAM</p><h2>Choose how you’d like to <span>talk it through.</span></h2><p>Tell us your goals, timeline and current tools. We will help you identify the right starting point.</p><div class="contact-channel"><span><?php echo b4v4_icon( 'message' ); ?></span><div><small>WHATSAPP</small><a href="https://wa.me/917007607191" target="_blank" rel="noopener noreferrer">Chat with Build4U</a></div><span class="contact-channel__arrow">↗</span></div><div class="contact-channel"><span><?php echo b4v4_icon( 'phone' ); ?></span><div><small>CALL</small><a href="tel:+917007607191">+91 700 760 7191</a></div><span class="contact-channel__arrow">↗</span></div><div class="contact-channel"><span><?php echo b4v4_icon( 'mail' ); ?></span><div><small>EMAIL</small><a href="mailto:support@build4u.in">support@build4u.in</a></div><span class="contact-channel__arrow">↗</span></div><div class="contact-address"><span><?php echo b4v4_icon( 'globe' ); ?></span><p>MIG-49, Barra-6<br>Kanpur, Uttar Pradesh 208027, India</p></div><p class="contact-response">We reply during working hours, Monday to Saturday.</p></div>
		<div class="contact-form-card" data-reveal><div class="contact-form-card__head"><span class="contact-form-card__icon"><?php echo b4v4_icon( 'arrow-up' ); ?></span><div><p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>ENQUIRY FORM</p><h2>Start with the details.</h2></div></div><p class="contact-form-card__intro">The form is part of this website. Your details can be sent securely to our CRM after the site connection is configured.</p><?php b4v4_lead_form( 'Contact page' ); ?></div>
	</div></section>
	<section class="section contact-expectations"><div class="container contact-expectations-grid"><article data-reveal><span>01</span><h3>We read your brief</h3><p>Share the business problem, not just the tools you think you need.</p></article><article data-reveal><span>02</span><h3>We ask the right questions</h3><p>We clarify your customers, scope, constraints and existing systems.</p></article><article data-reveal><span>03</span><h3>You get a useful next step</h3><p>We explain options, dependencies and what a realistic plan could include.</p></article></div></section>
	<?php b4v4_cta_band( 'Contact' ); ?>
	<?php b4v4_immersive_sections( 'contact' ); ?>
</main>
<?php
get_footer();
