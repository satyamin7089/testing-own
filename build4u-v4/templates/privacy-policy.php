<?php

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main-content" class="legal-page">
<?php
b4v4_page_hero(
	'PRIVACY AT BUILD4U',
	'Clear about what we',
	'collect and why.',
	'This page explains the information collected through the Build4U website, how enquiry details are used and how to contact us with a privacy request.',
	array(
		'label' => 'YOUR INFORMATION',
		'title' => 'Only what the enquiry needs.',
		'copy'  => 'We ask for contact and project details so the team can respond to your request.',
		'steps'        => array( 'You choose what to share', 'We use it to respond', 'You can ask us about it' ),
		'action_label' => 'Ask a privacy question',
		'action_url'   => 'mailto:support@build4u.in',
	)
);
?>
	<section class="section legal-content-section"><div class="container legal-container"><p class="legal-updated">Last updated: December 2026</p>
		<section class="legal-block"><h2>Who is responsible</h2><p>Build4U.in is owned by ASRSBot Technology, based in Kanpur, Uttar Pradesh, India. For privacy questions, contact <a href="mailto:support@build4u.in">support@build4u.in</a>.</p></section>
		<section class="legal-block"><h2>Information you choose to provide</h2><p>When you submit an enquiry, the site may collect your name, business name, email address, phone number, preferred contact method, selected service and message. The form includes a consent step so we can use the details to respond to the request.</p></section>
		<section class="legal-block"><h2>How enquiry details are used</h2><p>We use the information to understand your request, contact you, prepare a relevant response and maintain the business record needed to follow up. We do not use an enquiry to subscribe you to a marketing list without a separate, clear permission.</p></section>
		<section class="legal-block"><h2>CRM and service providers</h2><p>Website forms are styled and served by this website. When a CRM connection has been configured, submitted enquiry details are sent from the website server to the selected CRM endpoint so our team can manage the request. If the CRM is not configured or cannot accept the submission, the website may send a notification to the WordPress site administrator email as a fallback.</p><p>The CRM, hosting, email and payment providers used for a particular project may process information under their own terms. We aim to share only the details needed for the stated purpose and to configure access appropriately.</p></section>
		<section class="legal-block"><h2>Technical information and cookies</h2><p>The hosting environment and WordPress may process basic technical information needed to deliver and protect the website, such as request data and security logs. This theme does not include advertising trackers or a third-party form embed. The on-page quick-chat demo uses preset replies in your browser; the theme does not send or save chat text. The site loads its typography from Google Fonts, so the browser makes a font request to Google; the font files can be self-hosted if that is not appropriate for your privacy requirements. Your browser may store the theme appearance preference if you use the light/dark switch.</p></section>
		<section class="legal-block"><h2>Retention and security</h2><p>We keep enquiry information only for as long as it is reasonably needed to respond, provide agreed services, maintain business records or meet legal obligations. We use reasonable safeguards for the website and configured integrations, but no online transmission or storage method can be described as risk-free.</p></section>
		<section class="legal-block"><h2>Your choices</h2><p>You can ask what personal information we hold, request correction or deletion where applicable, or withdraw permission for further contact. Some records may need to be retained where required by law or to complete a service. Email <a href="mailto:support@build4u.in">support@build4u.in</a> to make a request.</p></section>
		<section class="legal-block"><h2>Updates to this policy</h2><p>We may update this page when the website or our practices change. The revision date above identifies the latest published version.</p></section>
		<p class="legal-note">This template should be reviewed against the actual data flows, providers and legal requirements that apply to your business before publication.</p>
	</div></section>
</main>
<?php
get_footer();
