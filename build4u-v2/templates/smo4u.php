<?php

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main-content" class="smo4u-page">
<?php
b4v2_page_hero(
	'SMO4U · SOCIAL MEDIA',
	'Show up consistently,',
	'without the busywork.',
	'Build a thoughtful social media presence with a content rhythm your team can sustain—supported by planning, review and platform-aware publishing automation.',
	array(
		'label' => 'SMO4U · CONTENT WORKFLOW',
		'title' => 'Structure behind every post.',
		'copy'  => 'A clear calendar, a human approval step and consistent follow-through.',
		'steps' => array( 'Plan useful content', 'Review and approve', 'Schedule where supported' ),
	)
);
?>
	<section class="section smo-truth-section"><div class="container smo-truth-grid"><div data-reveal><?php b4v2_section_heading( 'SOCIAL MEDIA OPTIMISATION', 'More consistency. Less last-minute posting.', 'Social media should reflect how your business helps people—not just fill a feed.', 'left' ); ?><p>SMO4U helps shape channel priorities, content themes and a manageable calendar. Where platform tools, APIs and permissions allow, we can set up automatic scheduling or posting. A human review step keeps facts, tone and timing in your hands.</p><p>We do not recommend risky browser bots or spam-style automation. Platform rules change; the workflow needs to respect the current terms and account access.</p><a class="button button--primary" href="<?php echo esc_url( b4v2_page_url( 'contact' ) ); ?>">Plan your social workflow <span class="button__icon"><?php echo b4v2_icon( 'arrow' ); ?></span></a></div><div class="social-calendar" data-reveal><div class="social-calendar__head"><span>CONTENT WEEK</span><span>EXAMPLE PLAN</span></div><div class="social-calendar__row"><span class="social-calendar__day">MON</span><div><b>Answer a customer question</b><small>Helpful short-form post</small></div><span class="calendar-state">DRAFT</span></div><div class="social-calendar__row social-calendar__row--approved"><span class="social-calendar__day">WED</span><div><b>Show the work behind the service</b><small>Approved by your team</small></div><span class="calendar-state">READY</span></div><div class="social-calendar__row"><span class="social-calendar__day">FRI</span><div><b>Invite a useful conversation</b><small>Relevant next step</small></div><span class="calendar-state calendar-state--scheduled">SCHEDULED</span></div><button class="social-preview-toggle" type="button" data-social-preview aria-pressed="false">Preview the approval-first workflow <span aria-hidden="true">→</span></button><p class="social-preview-note" data-social-preview-note hidden>Draft content stays with your team for review before it is scheduled on a supported platform.</p><div class="social-calendar__foot"><span class="social-calendar__signal"></span>Posting options depend on each platform.</div></div></div></section>
	<section class="section smo-steps-section"><div class="container"><?php b4v2_section_heading( 'A HUMAN-LED AUTOMATION LOOP', 'Automate the repeatable. Keep the judgement.', 'Automation is most useful when roles and approvals are clear.', '' ); ?><div class="smo-loop"><article data-reveal><span>01</span><?php echo b4v2_icon( 'search' ); ?><h3>Listen</h3><p>Customer questions, business goals and channel fit.</p></article><i aria-hidden="true">→</i><article data-reveal><span>02</span><?php echo b4v2_icon( 'spark' ); ?><h3>Create</h3><p>Topics, formats and practical content prompts.</p></article><i aria-hidden="true">→</i><article data-reveal><span>03</span><?php echo b4v2_icon( 'check' ); ?><h3>Approve</h3><p>People review the message before publishing.</p></article><i aria-hidden="true">→</i><article data-reveal><span>04</span><?php echo b4v2_icon( 'globe' ); ?><h3>Schedule & learn</h3><p>Publish where allowed, then review the response.</p></article></div></div></section>
	<section class="section smo-benefits-section"><div class="container smo-benefits-grid"><div><p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>WHAT WE CAN HELP WITH</p><h2>A practical operating rhythm <span>for your brand.</span></h2><p>Social work is easier to sustain when content, customer support and marketing share a little context.</p></div><div class="smo-benefits"><article data-reveal><span><?php echo b4v2_icon( 'check' ); ?></span><div><h3>Channel and audience review</h3><p>Choose platforms based on the customers you serve and the resources you have.</p></div></article><article data-reveal><span><?php echo b4v2_icon( 'check' ); ?></span><div><h3>Content calendar and approval</h3><p>Keep owners, deadlines and review steps visible before a post is scheduled.</p></div></article><article data-reveal><span><?php echo b4v2_icon( 'check' ); ?></span><div><h3>Social media posting automation</h3><p>Use official tools or APIs where current access and platform rules support it.</p></div></article><article data-reveal><span><?php echo b4v2_icon( 'check' ); ?></span><div><h3>Campaign-to-CRM hand-off</h3><p>Connect enquiry sources and follow-up where the platforms and CRM permit it.</p></div></article></div></div></section>
	<section class="section smo-note-section"><div class="container smo-note" data-reveal><div><?php echo b4v2_icon( 'shield' ); ?></div><p><b>Automation is not a shortcut around platform rules.</b> Publishing access, rate limits, permissions and API capabilities vary by network and account. We confirm the supported method before setting up an automated workflow.</p></div></section>
	<?php b4v2_immersive_sections( 'smo4u' ); ?>
	<?php b4v2_cta_section( 'SMO THAT FITS THE TEAM', 'Let’s build a content rhythm you can keep.', 'Tell us which channels matter, what your team can create and where the manual work is piling up.', 'Talk about SMO4U' ); ?>
</main>
<?php
get_footer();
