<?php

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main-content" class="case-studies-page">
<?php
b4v2_page_hero(
	'CASE STUDIES · EVIDENCE OVER HYPE',
	'Good work deserves',
	'evidence, not hype.',
	'We share client work only when the scope, evidence and permission are clear. No invented results, mystery metrics or guaranteed outcomes.',
	array(
		'label' => 'OUR PROOF STANDARD',
		'title' => 'Show the whole picture.',
		'copy'  => 'A useful story explains what changed, why it changed and what evidence supports the outcome.',
		'steps' => array( 'The original challenge', 'The work and its scope', 'Verified results with permission' ),
	)
);
?>
	<section class="section case-standard-section"><div class="container case-standard-grid"><div data-reveal><?php b4v2_section_heading( 'HOW WE REPORT THE WORK', 'A number without context is not a case study.', 'We want a project story to help another business make a better decision—not merely look impressive.', 'left' ); ?><p>When a client agrees to share a project, we explain the starting point, goals, approach, timeline, scope and relevant measurement. Any business-sensitive information stays private unless the client has approved publication.</p><p>We do not publish a client name, quote or result without permission. If a metric cannot be verified, it does not appear as a fact.</p></div><div class="case-proof-panel" data-reveal><div class="case-proof-panel__header"><span>BUILD4U STORY STANDARD</span><span>01—04</span></div><div class="case-proof-row"><span>01</span><div><b>Challenge</b><small>What was getting in the way?</small></div></div><div class="case-proof-row"><span>02</span><div><b>Approach</b><small>What did we change, and why?</small></div></div><div class="case-proof-row"><span>03</span><div><b>Evidence</b><small>What can be measured and checked?</small></div></div><div class="case-proof-row"><span>04</span><div><b>Approval</b><small>Has the client approved the story?</small></div></div><div class="case-proof-panel__foot">NO FABRICATED CLAIMS. NO SURPRISES.</div></div></div></section>
	<section class="section case-directions"><div class="container"><?php b4v2_section_heading( 'THE KIND OF WORK WE DOCUMENT', 'Different problems. Clear outcomes.', 'The right measures depend on the project; not every business needs the same definition of success.', '' ); ?><div class="case-direction-grid"><article data-reveal><span class="case-direction-grid__tag">WEBSITE + CRM</span><h3>From enquiry to follow-up</h3><p>We would document form experience, source attribution, delivery reliability and the time it takes a team to respond—when client data allows.</p></article><article data-reveal><span class="case-direction-grid__tag">ORGANIC SEARCH</span><h3>From search research to useful pages</h3><p>We would compare the baseline, priority query groups, implementation and qualified search activity over an agreed period.</p></article><article data-reveal><span class="case-direction-grid__tag">AUTOMATION</span><h3>From manual steps to a clear workflow</h3><p>We would show which tasks were automated, which approvals stayed human and how the process changed for the team.</p></article></div><p class="case-disclaimer">These are example reporting frameworks, not claims about completed client projects or guaranteed results.</p></div></section>
	<section class="section case-invite-section"><div class="container case-invite" data-reveal><div><p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>HAVE A PROJECT IN MIND?</p><h2>Let's define what success means <span>before we begin.</span></h2><p>A clear baseline makes future reporting more useful. We can agree measures that match the real business goal.</p></div><a class="button button--primary" href="<?php echo esc_url( b4v2_page_url( 'contact' ) ); ?>">Discuss your project <span class="button__icon"><?php echo b4v2_icon( 'arrow' ); ?></span></a></div></section>
	<?php b4v2_immersive_sections( 'case-studies' ); ?>
</main>
<?php
get_footer();
