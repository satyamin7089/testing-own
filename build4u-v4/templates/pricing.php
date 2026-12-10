<?php

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main-content" class="pricing-page">
<?php
b4v4_page_hero(
	'PRICING · TRANSPARENT BY DESIGN',
	'A clear scope. A',
	'fair, tailored quote.',
	'Every business starts from a different place. We scope the work, explain what is included and separate implementation from ongoing services and provider fees.',
	array(
		'label' => 'SCOPE BEFORE SPEND',
		'title' => 'No mystery line items.',
		'copy'  => 'One-time work, recurring support and third-party costs are shown separately.',
		'steps'        => array( 'Understand your goals', 'Agree deliverables and milestones', 'Quote the actual scope' ),
		'action_label' => 'Discuss your scope',
	)
);
?>
	<section class="section pricing-intro"><div class="container pricing-intro-grid"><div data-reveal><?php b4v4_section_heading( 'HOW WE PRICE WORK', 'Right-sized work, not one-size-fits-all pricing.', 'We do not invent a fixed price before we know the pages, content, integrations and ongoing support you need.', 'left' ); ?></div><div class="pricing-promise" data-reveal><span><?php echo b4v4_icon( 'check' ); ?></span><p><b>Every proposal explains</b><small>Deliverables, assumptions, milestones, exclusions and next steps.</small></p></div></div></section>
	<section class="section pricing-levels-section"><div class="container"><div class="pricing-level-grid"><article class="pricing-level" data-reveal><div class="pricing-level__head"><span>01 / FOUNDATION</span><span class="pricing-level__icon"><?php echo b4v4_icon( 'browser' ); ?></span></div><h2>Start clearly.</h2><p>For a business establishing or refreshing its digital presence.</p><ul><li><?php echo b4v4_icon( 'check' ); ?> Website or focused landing page</li><li><?php echo b4v4_icon( 'check' ); ?> Clear service and contact journeys</li><li><?php echo b4v4_icon( 'check' ); ?> Mobile-first and SEO-ready structure</li><li><?php echo b4v4_icon( 'check' ); ?> Basic measurement plan</li></ul><a class="text-link" href="<?php echo esc_url( b4v4_page_url( 'services/website4u' ) ); ?>">Explore Website4U <span aria-hidden="true">→</span></a></article><article class="pricing-level pricing-level--featured" data-reveal><div class="pricing-level__head"><span>02 / GROWTH</span><span class="pricing-level__badge">MOST FLEXIBLE</span></div><h2>Connect the journey.</h2><p>For teams generating enquiries and improving how leads move through the business.</p><ul><li><?php echo b4v4_icon( 'check' ); ?> Everything in Foundation, as scoped</li><li><?php echo b4v4_icon( 'check' ); ?> CRM-connected website forms</li><li><?php echo b4v4_icon( 'check' ); ?> Search and content priorities</li><li><?php echo b4v4_icon( 'check' ); ?> Social or email workflow planning</li></ul><a class="text-link" href="<?php echo esc_url( b4v4_page_url( 'solutions' ) ); ?>">Explore connected solutions <span aria-hidden="true">→</span></a></article><article class="pricing-level" data-reveal><div class="pricing-level__head"><span>03 / SCALE</span><span class="pricing-level__icon"><?php echo b4v4_icon( 'workflow' ); ?></span></div><h2>Automate with intent.</h2><p>For businesses with multiple workflows, integrations or ongoing optimisation needs.</p><ul><li><?php echo b4v4_icon( 'check' ); ?> CRM and system integrations</li><li><?php echo b4v4_icon( 'check' ); ?> Custom feature development</li><li><?php echo b4v4_icon( 'check' ); ?> Automation and reporting</li><li><?php echo b4v4_icon( 'check' ); ?> Agreed support and optimisation</li></ul><a class="text-link" href="<?php echo esc_url( b4v4_page_url( 'services' ) ); ?>">Explore service options <span aria-hidden="true">→</span></a></article></div><p class="pricing-note">These are scope guides, not fixed-price packages. Your proposal may include one service or combine several.</p></div></section>
	<section class="section pricing-breakdown-section"><div class="container pricing-breakdown-grid"><div><p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>WHAT GOES INTO A QUOTE</p><h2>Separate the work from <span>the tools you choose.</span></h2><p>We make third-party costs visible so there are no surprises later.</p></div><div class="pricing-breakdown"><div><span>ONE-TIME IMPLEMENTATION</span><p>Discovery, design, development, setup and agreed integrations.</p></div><div><span>RECURRING SERVICE</span><p>SEO, content, social, email campaigns, maintenance or support.</p></div><div><span>PLATFORM / PROVIDER FEES</span><p>Hosting, domain, payment processing, messaging and sending services, billed by their providers.</p></div><div><span>OPTIONAL SCOPE</span><p>Content writing, photography, advanced reporting, paid media or additional integrations.</p></div></div></div></section>
	<section class="section pricing-faq-section"><div class="container pricing-faq-grid"><div><?php b4v4_section_heading( 'PRICING QUESTIONS', 'Know what you are agreeing to.', 'A quote should make the responsibility and the boundaries clear.', 'left' ); ?></div><div class="faq-list" data-reveal><details class="faq-item"><summary>Why are there no public fixed prices?<span><?php echo b4v4_icon( 'plus' ); ?></span></summary><p>Pages, integrations, content, platform access and ongoing work vary. We quote after understanding the scope so a number does not hide missing assumptions.</p></details><details class="faq-item"><summary>Are CRM, payment or messaging fees included?<span><?php echo b4v4_icon( 'plus' ); ?></span></summary><p>Provider charges are identified separately and usually billed by the provider. The proposal explains any implementation fee and the services you will need to keep.</p></details><details class="faq-item"><summary>Do you guarantee SEO results?<span><?php echo b4v4_icon( 'plus' ); ?></span></summary><p>No. We commit to a clear research and implementation process, not a specific ranking or date outside our control.</p></details></div></div></section>
	<?php b4v4_cta_band( 'Pricing' ); ?>
	<?php b4v4_immersive_sections( 'pricing' ); ?>
</main>
<?php
get_footer();
