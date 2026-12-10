<?php

defined( 'ABSPATH' ) || exit;

function b4v4_immersive_section_data() {
	return array(
		'about' => array(
			array( 'eyebrow' => 'THE OPERATOR’S VIEW', 'title' => 'Build around the operator, not the tool.', 'copy' => 'Before choosing software, we look at the daily hand-offs, customer questions and decisions your team actually makes.', 'points' => array( 'What the team repeats', 'Where customers pause', 'Who owns the next action' ) ),
			array( 'eyebrow' => 'LEAN BY INTENTION', 'title' => 'Lean is a maintenance decision.', 'copy' => 'A smaller system can be easier to understand, but it still needs review, documentation and responsible ownership.', 'points' => array( 'Use native platform capability', 'Build only the missing feature', 'Document the hand-off' ) ),
			array( 'eyebrow' => 'HOW WE PARTNER', 'title' => 'Clear decisions make better partnerships.', 'copy' => 'We make assumptions, trade-offs and responsibilities visible early so the work is easier to scope and manage.', 'points' => array( 'One shared scope', 'Visible trade-offs', 'No mystery metrics' ) ),
			array( 'eyebrow' => 'AFTER LAUNCH', 'title' => 'The work should stay useful after launch.', 'copy' => 'A handover is part of the build: your team should know what changed, what to maintain and where to go next.', 'points' => array( 'Your team can update pages', 'Fallbacks are documented', 'Next steps are measurable' ) ),
		),
		'case-studies' => array(
			array( 'eyebrow' => 'START WITH A BASELINE', 'title' => 'Describe the starting point honestly.', 'copy' => 'A case study needs context: what was happening before the project and how the business defined the problem.', 'points' => array( 'Starting conditions', 'Customer or team friction', 'Agreed project goal' ) ),
			array( 'eyebrow' => 'MEASURE WHAT MATTERS', 'title' => 'Choose evidence that fits the work.', 'copy' => 'A website project, SEO programme and CRM workflow need different measures; one vanity metric cannot explain them all.', 'points' => array( 'Lead delivery and ownership', 'Relevant search activity', 'Workflow time and completion' ) ),
			array( 'eyebrow' => 'SHOW THE WORK', 'title' => 'Explain the decisions, not just the deliverable.', 'copy' => 'Useful stories tell readers what changed, why it changed and which constraints shaped the implementation.', 'points' => array( 'What stayed in place', 'What was newly connected', 'What the team now manages' ) ),
			array( 'eyebrow' => 'ATTRIBUTION WITH CARE', 'title' => 'Separate correlation from cause.', 'copy' => 'Business results have many influences. We describe the work and evidence without claiming control over every external factor.', 'points' => array( 'Define the measurement window', 'Note outside influences', 'Use verified comparisons' ) ),
			array( 'eyebrow' => 'CLIENT APPROVAL', 'title' => 'Protect the people behind the project.', 'copy' => 'Names, quotes, screenshots and private business information are included only with explicit approval.', 'points' => array( 'Review the draft', 'Remove sensitive details', 'Confirm permission to publish' ) ),
			array( 'eyebrow' => 'NO INVENTED PROOF', 'title' => 'If it cannot be checked, it is not a claim.', 'copy' => 'Until a project story is approved and supported by evidence, the page explains our reporting standard rather than inventing results.', 'points' => array( 'No fabricated numbers', 'No anonymous hype', 'No guaranteed outcomes' ) ),
		),
		'contact' => array(
			array( 'eyebrow' => 'START WITH THE STICKY BIT', 'title' => 'Bring the thing that is getting in the way.', 'copy' => 'You do not need a perfect brief. A current website, a rough goal or one awkward hand-off is enough to start the conversation.', 'points' => array( 'What feels slow or confusing?', 'Where does context get lost?', 'What would a better next step be?' ) ),
			array( 'eyebrow' => 'A LITTLE CONTEXT', 'title' => 'A few details help us make the first reply useful.', 'copy' => 'Share the business type, current tools and the result you are trying to support. Skip passwords, payment data and other secrets.', 'points' => array( 'Your customer and service', 'The systems already in use', 'The outcome you want to improve' ) ),
			array( 'eyebrow' => 'AFTER YOU SUBMIT', 'title' => 'Your enquiry has a clear path.', 'copy' => 'The site validates the submission and routes it to the configured CRM or the site administrator email fallback.', 'points' => array( 'Consent is required', 'The team receives the brief', 'A person reviews the next step' ) ),
			array( 'eyebrow' => 'NOT SURE WHICH SERVICE?', 'title' => 'You can describe the problem in your own words.', 'copy' => 'The service selector is only a starting point. We can help identify whether the gap is in the website, CRM, search, social or follow-up.', 'points' => array( 'Website experience', 'Lead or customer workflow', 'Visibility and marketing' ) ),
			array( 'eyebrow' => 'WHAT WE WILL CLARIFY', 'title' => 'The first discussion is about fit.', 'copy' => 'We will ask about goals, constraints and ownership before proposing a tool or a larger build.', 'points' => array( 'What needs to change?', 'Who will maintain it?', 'What is outside the scope?' ) ),
			array( 'eyebrow' => 'YOUR INFORMATION', 'title' => 'Share only what is needed for a reply.', 'copy' => 'Enquiry information is used to understand and respond to the request. It is not a marketing-list subscription by default.', 'points' => array( 'Purpose-led collection', 'CRM routing when configured', 'Privacy policy for more detail' ) ),
			array( 'eyebrow' => 'DIRECT CONTACT', 'title' => 'Prefer a person-to-person conversation?', 'copy' => 'Use the phone, email or WhatsApp details on this page if you would rather contact the team directly.', 'points' => array( 'Call the Build4U team', 'Send a short email', 'Use WhatsApp for a quick question' ) ),
		),
		'marketing4u' => array(
			array( 'eyebrow' => 'PERMISSION FIRST', 'title' => 'A useful message starts with a clear yes.', 'copy' => 'Automation should follow the permission and preferences people actually gave, with an easy way to change them.', 'points' => array( 'Record the source of consent', 'Respect unsubscribe requests', 'Avoid hidden subscriptions' ) ),
			array( 'eyebrow' => 'RELEVANCE OVER VOLUME', 'title' => 'Send the next helpful step, not another blast.', 'copy' => 'A sequence works best when it reflects the question, service or stage the person chose to engage with.', 'points' => array( 'Group by real needs', 'Use a clear message purpose', 'Keep frequency reasonable' ) ),
			array( 'eyebrow' => 'TIMING AND TRIGGERS', 'title' => 'Every automated step needs a reason to run.', 'copy' => 'We map the event, delay and stop conditions so follow-up does not continue after a customer has already replied.', 'points' => array( 'Trigger from a real event', 'Stop on reply or opt-out', 'Check for duplicate sends' ) ),
			array( 'eyebrow' => 'HUMAN REVIEW', 'title' => 'Keep judgement where it belongs.', 'copy' => 'Sensitive, unusual or high-value conversations can be routed to a person rather than forced through a rigid sequence.', 'points' => array( 'Escalate exceptions', 'Keep context with the lead', 'Let the team pause a journey' ) ),
			array( 'eyebrow' => 'MEASURE THE EXPERIENCE', 'title' => 'Healthy signals beat empty activity.', 'copy' => 'Review delivery, replies, meaningful next actions and opt-outs together; opens alone do not show whether a journey helped.', 'points' => array( 'Useful responses', 'Qualified next steps', 'Unsubscribe and complaint rates' ) ),
		),
		'pricing' => array(
			array( 'eyebrow' => 'DISCOVERY BEFORE ESTIMATE', 'title' => 'Scope the requirements before pricing the build.', 'copy' => 'Pages, content, access, integrations and review cycles change the effort. We make the assumptions visible before a quote.', 'points' => array( 'Goals and audiences', 'Technical dependencies', 'Content and approval owners' ) ),
			array( 'eyebrow' => 'WHAT THE PROPOSAL SAYS', 'title' => 'Know what is included and what is not.', 'copy' => 'A clear proposal separates deliverables, milestones, responsibilities, exclusions and acceptance steps.', 'points' => array( 'Agreed outputs', 'Timeline assumptions', 'Change-request process' ) ),
			array( 'eyebrow' => 'PROVIDER COSTS', 'title' => 'Keep subscriptions and transaction fees visible.', 'copy' => 'Hosting, domains, payment processing, CRM seats and messaging fees are set by their providers and listed separately from build work.', 'points' => array( 'One-time implementation', 'Ongoing service and support', 'Third-party provider charges' ) ),
			array( 'eyebrow' => 'AFTER HANDOVER', 'title' => 'Plan for updates before the first release.', 'copy' => 'Maintenance, content changes and provider updates need an owner. We can scope support separately instead of hiding it in the initial build.', 'points' => array( 'Who updates the content?', 'Who checks integrations?', 'What support is agreed?' ) ),
		),
		'resources' => array(
			array( 'eyebrow' => 'USE THE CHECKLIST WELL', 'title' => 'A score is a prompt, not a performance grade.', 'copy' => 'The browser-only checklist helps your team discuss gaps. It is not saved or sent, and one missing item does not diagnose a whole business.', 'points' => array( 'Talk through the customer journey', 'Prioritise one practical gap', 'Revisit after changes' ) ),
			array( 'eyebrow' => 'BEFORE ADDING A PLUGIN', 'title' => 'Write down the feature you actually need.', 'copy' => 'Compare existing platform capabilities, maintenance responsibilities and the cost of unused functionality before adding another dependency.', 'points' => array( 'Define the job to be done', 'Review quality and support', 'Remove unused features' ) ),
			array( 'eyebrow' => 'BEFORE CHANGING SEO', 'title' => 'Start with search behaviour and page purpose.', 'copy' => 'Research real queries, match each to a useful page and measure changes over time instead of chasing a short-term ranking promise.', 'points' => array( 'Group related queries', 'Check search intent', 'Build and refine useful pages' ) ),
			array( 'eyebrow' => 'DOCUMENT THE HAND-OFF', 'title' => 'A workflow is more than an API connection.', 'copy' => 'Record field mapping, consent, failure handling and lead ownership so the team can operate the connection after launch.', 'points' => array( 'Source and required fields', 'Delivery and fallback path', 'Owner for each next action' ) ),
			array( 'eyebrow' => 'TURN NOTES INTO ACTION', 'title' => 'Choose a small next step you can maintain.', 'copy' => 'The best improvement is one the team can implement, observe and keep healthy—not a long feature list with no owner.', 'points' => array( 'Name one bottleneck', 'Agree a useful measure', 'Assign a maintenance owner' ) ),
		),
		'seo4u' => array(
			array( 'eyebrow' => 'SEARCH INTENT MAP', 'title' => 'One query group should have one useful destination.', 'copy' => 'We group relevant searches by intent and map them to pages that can genuinely answer the question or help a person decide.', 'points' => array( 'Local and service intent', 'Comparison and decision intent', 'Existing pages worth improving' ) ),
			array( 'eyebrow' => 'TECHNICAL FOUNDATIONS', 'title' => 'Make it easier to discover and use the answer.', 'copy' => 'Site structure, mobile usability, crawlability and page performance support good content; technical work is prioritised against real issues.', 'points' => array( 'Clear indexable structure', 'Mobile-first page experience', 'Fixes tied to evidence' ) ),
			array( 'eyebrow' => 'REVIEW THE WORK', 'title' => 'Measure progress without promising a date.', 'copy' => 'Search changes take time and vary by competition, site history and implementation. We report the work, visibility and useful enquiries as they develop.', 'points' => array( 'Document a baseline', 'Review query groups', 'Adjust priorities over time' ) ),
		),
		'services' => array(
			array( 'eyebrow' => 'START WITH THE CUSTOMER', 'title' => 'Trace the journey before selecting a service.', 'copy' => 'Find the moment when a customer gets stuck, loses trust or waits too long for a useful response.', 'points' => array( 'First search or referral', 'Website or conversation', 'Enquiry and follow-up' ) ),
			array( 'eyebrow' => 'BUILD ONLY THE GAP', 'title' => 'Custom work should have a clear reason.', 'copy' => 'We compare built-in capabilities, maintained tools and custom development before recommending another layer.', 'points' => array( 'Required feature', 'Ongoing maintenance', 'Security and update ownership' ) ),
			array( 'eyebrow' => 'CONNECT WITH INTENTION', 'title' => 'A CRM integration needs a real operating plan.', 'copy' => 'Field mapping is only the start. The team needs agreed lead owners, error handling and a clear next action.', 'points' => array( 'Data fields and consent', 'Pipeline and ownership', 'Delivery monitoring and fallback' ) ),
			array( 'eyebrow' => 'RESPECT PLATFORM RULES', 'title' => 'Automation depends on access and permission.', 'copy' => 'Messaging, social and payment workflows are scoped to provider APIs, account eligibility, user consent and the business process.', 'points' => array( 'Official platform capability', 'Account permissions', 'Human review where needed' ) ),
			array( 'eyebrow' => 'JOIN SERVICES ONLY WHEN IT HELPS', 'title' => 'A connected plan should feel simpler to run.', 'copy' => 'Website, search, social and follow-up can reinforce each other, but we recommend a combination only when the shared goal is clear.', 'points' => array( 'One business objective', 'Clear owners across services', 'A measure the team can use' ) ),
		),
		'smo4u' => array(
			array( 'eyebrow' => 'A CONTENT JOB', 'title' => 'Give each post a reason to exist.', 'copy' => 'A useful calendar answers customer questions, shows how the business works or supports a specific campaign goal.', 'points' => array( 'Audience question', 'Channel fit', 'Useful next action' ) ),
			array( 'eyebrow' => 'A SUSTAINABLE RHYTHM', 'title' => 'Plan for the team you actually have.', 'copy' => 'A calendar should leave room for review and timely updates instead of creating a publishing quota no one can maintain.', 'points' => array( 'Realistic cadence', 'Reusable content themes', 'Space for timely posts' ) ),
			array( 'eyebrow' => 'APPROVAL BEFORE PUBLISHING', 'title' => 'Keep the brand owner in control.', 'copy' => 'Assign who drafts, who checks claims and who approves the final post before any scheduled publishing step.', 'points' => array( 'Draft and review roles', 'Fact and brand checks', 'A pause or correction route' ) ),
			array( 'eyebrow' => 'LEARN FROM THE RESPONSE', 'title' => 'Refine the work instead of chasing vanity metrics.', 'copy' => 'Review saves, useful conversations, clicks and qualified actions in context; a high view count alone is not a business outcome.', 'points' => array( 'Meaningful audience response', 'Relevant site visits', 'Campaign and CRM follow-through' ) ),
		),
		'solutions' => array(
			array( 'eyebrow' => 'WEBSITE TO PIPELINE', 'title' => 'Keep the enquiry in your brand, then route it clearly.', 'copy' => 'Use a website-native form, capture the necessary consent and map each field to the CRM workflow the team will maintain.', 'points' => array( 'Branded form experience', 'CRM field and source mapping', 'Lead owner and response path' ) ),
			array( 'eyebrow' => 'PAYMENT TO ORDER', 'title' => 'Choose the payment layer that fits the job.', 'copy' => 'A direct gateway can suit a focused payment flow; a commerce platform can suit catalogues, inventory and order operations.', 'points' => array( 'Provider requirements', 'Payment-only or full store', 'Security and reconciliation' ) ),
			array( 'eyebrow' => 'SEARCH TO SERVICE PAGE', 'title' => 'Make the search answer easy to find.', 'copy' => 'Connect query research to specific pages, accurate local details and a useful next action for the person searching.', 'points' => array( 'Relevant query group', 'Page with a clear purpose', 'Evidence-led refinement' ) ),
			array( 'eyebrow' => 'SOCIAL TO FOLLOW-THROUGH', 'title' => 'Connect publishing to the customer journey.', 'copy' => 'Content planning, approval, platform-compliant scheduling and campaign follow-up can work as one deliberate system.', 'points' => array( 'Plan and approve', 'Schedule where supported', 'Route responses to an owner' ) ),
			array( 'eyebrow' => 'SUPPORT AFTER GO-LIVE', 'title' => 'The system needs an owner after launch.', 'copy' => 'Document access, updates, error paths and support responsibility before the team depends on a new integration.', 'points' => array( 'Named administrator', 'Documented recovery steps', 'Agreed review cycle' ) ),
		),
		'terms' => array(
			array( 'eyebrow' => 'PROJECT AGREEMENTS', 'title' => 'A website enquiry is not a project contract.', 'copy' => 'The actual work begins only after both parties agree the scope, deliverables, fees, responsibilities, timeline and applicable terms in writing.', 'points' => array( 'Written scope and milestones', 'Provider terms still apply', 'Business-specific legal review' ) ),
		),
		'website4u' => array(
			array( 'eyebrow' => 'DISCOVERY BEFORE DESIGN', 'title' => 'Clarify the job before choosing the interface.', 'copy' => 'We map the audience, required content, calls to action, integrations and the people who will update the site.', 'points' => array( 'Audience and offer', 'Page purpose and content', 'Owners and integrations' ) ),
			array( 'eyebrow' => 'PERFORMANCE BY DESIGN', 'title' => 'Keep the experience purposeful and maintainable.', 'copy' => 'Lean pages, a considered asset load and only the features the project needs can reduce unnecessary overhead; the build still needs testing and care.', 'points' => array( 'Only required functionality', 'Optimised responsive assets', 'Review and update plan' ) ),
			array( 'eyebrow' => 'OWNERSHIP AT HANDOVER', 'title' => 'Leave the team able to run the site.', 'copy' => 'A useful handover covers editing, form routes, integrations, account access and the support responsibilities agreed for launch.', 'points' => array( 'Page editing basics', 'Integration and access notes', 'Next maintenance actions' ) ),
		),
		'whatsapp4u' => array(
			array( 'eyebrow' => 'USE CASE FIRST', 'title' => 'Automate a repeatable conversation, not every conversation.', 'copy' => 'Choose a clear use case such as an enquiry acknowledgement or service update, then keep exceptions available for human help.', 'points' => array( 'Customer-initiated need', 'Approved message purpose', 'Visible human escape route' ) ),
			array( 'eyebrow' => 'CONSENT AND TEMPLATES', 'title' => 'Respect the platform rules at every step.', 'copy' => 'Business verification, customer permission, approved templates and current provider policies shape what can be sent and when.', 'points' => array( 'Opt-in and opt-out', 'Template approval', 'Policy and account checks' ) ),
			array( 'eyebrow' => 'TEAM HAND-OFF', 'title' => 'Keep ownership clear when a person needs help.', 'copy' => 'Route context to the right team member and make it clear who has picked up the conversation.', 'points' => array( 'Queue or team assignment', 'Conversation context', 'Escalation and response owner' ) ),
			array( 'eyebrow' => 'REVIEW THE JOURNEY', 'title' => 'Refine the flow as customers use it.', 'copy' => 'Review unanswered questions, hand-off delays, opt-outs and resolution paths with the team before expanding automation.', 'points' => array( 'Common conversation gaps', 'Human resolution time', 'Appropriate automation scope' ) ),
		),
	);
}

function b4v4_immersive_sections( $page_key ) {
	$all_sections = b4v4_immersive_section_data();
	if ( ! isset( $all_sections[ $page_key ] ) ) {
		return;
	}

	$layout_plans = array(
		'about'        => array( 'manifesto', 'timeline', 'columns', 'orbit' ),
		'case-studies' => array( 'evidence', 'timeline', 'manifesto', 'comparison', 'ledger', 'orbit' ),
		'contact'      => array( 'contact', 'columns', 'journey', 'statement', 'ledger', 'orbit', 'process' ),
		'marketing4u'  => array( 'journey', 'statement', 'timeline', 'columns', 'ledger' ),
		'pricing'      => array( 'comparison', 'ledger', 'columns', 'statement' ),
		'resources'    => array( 'toolkit', 'statement', 'ledger', 'orbit', 'timeline' ),
		'seo4u'        => array( 'search', 'ledger', 'timeline' ),
		'services'     => array( 'constellation', 'columns', 'statement', 'timeline', 'ledger' ),
		'smo4u'        => array( 'calendar', 'statement', 'timeline', 'ledger' ),
		'solutions'    => array( 'system', 'comparison', 'ledger', 'orbit', 'timeline' ),
		'terms'        => array( 'legal' ),
		'website4u'    => array( 'website', 'statement', 'timeline' ),
		'whatsapp4u'   => array( 'conversation', 'statement', 'timeline', 'ledger' ),
	);
	$layout_families = array(
		'manifesto'     => 'statement',
		'statement'     => 'statement',
		'contact'       => 'statement',
		'legal'         => 'statement',
		'evidence'      => 'ledger',
		'ledger'        => 'ledger',
		'toolkit'       => 'ledger',
		'conversation'  => 'ledger',
		'timeline'      => 'timeline',
		'journey'       => 'timeline',
		'calendar'      => 'timeline',
		'process'       => 'timeline',
		'columns'       => 'columns',
		'comparison'    => 'columns',
		'website'       => 'columns',
		'orbit'         => 'orbit',
		'search'        => 'orbit',
		'constellation' => 'orbit',
		'system'        => 'orbit',
	);
	$plans = isset( $layout_plans[ $page_key ] ) ? $layout_plans[ $page_key ] : array();

	foreach ( $all_sections[ $page_key ] as $index => $section ) {
		$layout = isset( $plans[ $index ] ) ? $plans[ $index ] : 'statement';
		$family = isset( $layout_families[ $layout ] ) ? $layout_families[ $layout ] : 'statement';
		?>
		<section class="section depth-section depth-section--page-<?php echo esc_attr( $page_key ); ?> depth-section--tone-<?php echo esc_attr( (string) ( $index % 2 ) ); ?> depth-section--<?php echo esc_attr( $layout ); ?> depth-story--<?php echo esc_attr( $family ); ?>">
			<div class="container depth-story__container">
				<?php if ( 'statement' === $family ) : ?>
					<div class="depth-story__statement" data-reveal>
						<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span><?php echo esc_html( $section['eyebrow'] ); ?></p>
						<h2><?php echo esc_html( $section['title'] ); ?></h2>
						<p class="depth-story__copy"><?php echo esc_html( $section['copy'] ); ?></p>
					</div>
					<ul class="depth-story__phrases" aria-label="<?php echo esc_attr( $section['eyebrow'] . ' principles' ); ?>">
						<?php foreach ( $section['points'] as $point ) : ?>
							<li data-reveal><?php echo esc_html( $point ); ?></li>
						<?php endforeach; ?>
					</ul>
				<?php elseif ( 'timeline' === $family ) : ?>
					<header class="depth-story__lead" data-reveal>
						<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span><?php echo esc_html( $section['eyebrow'] ); ?></p>
						<h2><?php echo esc_html( $section['title'] ); ?></h2>
						<p><?php echo esc_html( $section['copy'] ); ?></p>
					</header>
					<ol class="depth-story__timeline">
						<?php foreach ( $section['points'] as $point_index => $point ) : ?>
							<li data-reveal><span class="depth-story__timeline-number">0<?php echo esc_html( (string) ( $point_index + 1 ) ); ?></span><span class="depth-story__timeline-dot" aria-hidden="true"></span><strong><?php echo esc_html( $point ); ?></strong></li>
						<?php endforeach; ?>
					</ol>
				<?php elseif ( 'columns' === $family ) : ?>
					<div class="depth-story__columns-head" data-reveal>
						<div><p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span><?php echo esc_html( $section['eyebrow'] ); ?></p><h2><?php echo esc_html( $section['title'] ); ?></h2></div>
						<p><?php echo esc_html( $section['copy'] ); ?></p>
					</div>
					<ol class="depth-story__columns-list">
						<?php foreach ( $section['points'] as $point_index => $point ) : ?>
							<li data-reveal><span>0<?php echo esc_html( (string) ( $point_index + 1 ) ); ?></span><strong><?php echo esc_html( $point ); ?></strong></li>
						<?php endforeach; ?>
					</ol>
				<?php elseif ( 'ledger' === $family ) : ?>
					<div class="depth-story__ledger-layout">
						<header class="depth-story__ledger-head" data-reveal>
							<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span><?php echo esc_html( $section['eyebrow'] ); ?></p>
							<h2><?php echo esc_html( $section['title'] ); ?></h2>
							<p><?php echo esc_html( $section['copy'] ); ?></p>
						</header>
						<ol class="depth-story__ledger">
							<?php foreach ( $section['points'] as $point_index => $point ) : ?>
								<li data-reveal><span class="depth-story__ledger-number">0<?php echo esc_html( (string) ( $point_index + 1 ) ); ?></span><strong><?php echo esc_html( $point ); ?></strong><span class="depth-story__ledger-mark" aria-hidden="true">↗</span></li>
							<?php endforeach; ?>
						</ol>
					</div>
				<?php else : ?>
					<div class="depth-story__orbit-layout">
						<div class="depth-story__orbit-copy" data-reveal>
							<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span><?php echo esc_html( $section['eyebrow'] ); ?></p>
							<h2><?php echo esc_html( $section['title'] ); ?></h2>
							<p><?php echo esc_html( $section['copy'] ); ?></p>
						</div>
						<div class="depth-story__orbit-visual" role="group" aria-label="<?php echo esc_attr( $section['eyebrow'] . ' key elements' ); ?>">
							<span class="depth-story__orbit-ring depth-story__orbit-ring--one" aria-hidden="true"></span><span class="depth-story__orbit-ring depth-story__orbit-ring--two" aria-hidden="true"></span>
							<ol>
								<?php foreach ( $section['points'] as $point_index => $point ) : ?>
									<li data-reveal><span>0<?php echo esc_html( (string) ( $point_index + 1 ) ); ?></span><strong><?php echo esc_html( $point ); ?></strong></li>
								<?php endforeach; ?>
							</ol>
						</div>
					</div>
				<?php endif; ?>
			</div>
		</section>
		<?php
	}
}
