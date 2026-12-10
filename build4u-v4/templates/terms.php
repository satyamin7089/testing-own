<?php

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main-content" class="legal-page">
<?php
b4v4_page_hero(
	'WEBSITE TERMS',
	'Use this website',
	'with clarity.',
	'These terms describe the basic conditions for using the Build4U website and requesting information about our services.',
	array(
		'label' => 'WEBSITE USE',
		'title' => 'Clear information. Fair use.',
		'copy'  => 'A website enquiry is a request to talk—not a signed project agreement.',
		'steps'        => array( 'Browse the information', 'Ask about a service', 'Agree scope separately' ),
		'action_label' => 'Ask about a service',
	)
);
?>
	<section class="section legal-content-section"><div class="container legal-container"><p class="legal-updated">Last updated: December 2026</p>
		<section class="legal-block"><h2>About these terms</h2><p>Build4U.in is owned by ASRSBot Technology. By using this website, you agree to use it lawfully and not to interfere with its operation, security or availability.</p></section>
		<section class="legal-block"><h2>Website information</h2><p>We take reasonable care to keep website information useful and current. Service descriptions are general information and do not guarantee a particular business, search or advertising result. The best scope, timeline and price depend on the project and will be agreed separately.</p></section>
		<section class="legal-block"><h2>Project proposals</h2><p>Submitting an enquiry, receiving a response or viewing a service page does not create a contract. A project begins only after the parties agree the scope, deliverables, fees, responsibilities, timeline and applicable terms in writing.</p></section>
		<section class="legal-block"><h2>Third-party platforms</h2><p>CRM, payment, messaging, social and hosting services are subject to their own terms, availability, APIs, fees and policies. Integrations depend on account access and provider requirements. Build4U cannot control changes or outages in a third-party service.</p></section>
		<section class="legal-block"><h2>Intellectual property</h2><p>Unless otherwise agreed in writing, the content, brand marks and original materials on this website belong to Build4U or their respective owners. You may not reproduce or present them as your own without permission.</p></section>
		<section class="legal-block"><h2>Availability and liability</h2><p>The website is provided for general information and may be updated, changed or temporarily unavailable. To the extent allowed by applicable law, Build4U is not responsible for indirect loss caused by reliance on general website information or interruptions outside reasonable control.</p></section>
		<section class="legal-block"><h2>Contact</h2><p>Questions about these terms can be sent to <a href="mailto:support@build4u.in">support@build4u.in</a>.</p></section>
		<p class="legal-note">Have these terms reviewed for the final business, services and jurisdiction before publishing them as a binding legal document.</p>
	</div></section>
	<?php b4v4_immersive_sections( 'terms' ); ?>
</main>
<?php
get_footer();
