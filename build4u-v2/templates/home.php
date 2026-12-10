<?php

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main-content" class="home-page">
	<section class="home-hero">
		<div class="home-hero__grid" aria-hidden="true"></div>
		<div class="home-hero__glow home-hero__glow--a" aria-hidden="true"></div>
		<div class="home-hero__glow home-hero__glow--b" aria-hidden="true"></div>
		<div class="container home-hero__layout">
			<div class="home-hero__copy" data-reveal>
				<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>Websites · CRM · Search · Social · Automation</p>
				<h1 class="home-hero__title">Your website.<br><span>Your brand.</span><em>Connected to your CRM.</em></h1>
				<p class="home-hero__description">A fast, custom website that looks like your business—not a CRM form page. We connect enquiries to your CRM behind the scenes, then build the digital systems your team actually needs.</p>
				<div class="home-hero__actions"><a class="button button--primary" href="<?php echo esc_url( b4v2_page_url( 'contact' ) ); ?>">Get a free consultation <span class="button__icon"><?php echo b4v2_icon( 'arrow' ); ?></span></a><a class="button button--quiet" href="#services">Explore what we do <span aria-hidden="true">↓</span></a></div>
				<div class="home-hero__proof"><span><?php echo b4v2_icon( 'check' ); ?> Website-native forms</span><span><?php echo b4v2_icon( 'check' ); ?> Purpose-built features</span><span><?php echo b4v2_icon( 'check' ); ?> Search-led strategy</span></div>
			</div>
			<div class="home-hero__visual" data-reveal>
				<div class="hero-orbit hero-orbit--one" aria-hidden="true"></div><div class="hero-orbit hero-orbit--two" aria-hidden="true"></div>
				<div class="experience-window">
					<div class="experience-window__top"><div class="window-controls" aria-hidden="true"><i></i><i></i><i></i></div><span>BUILD4U · CONNECTED JOURNEY</span><span class="window-live"><i></i> EXAMPLE</span></div>
					<div class="experience-window__intro"><div><p class="dashboard-kicker">A CLEARER CUSTOMER JOURNEY</p><h2>Good experience.<br><span>Useful hand-off.</span></h2></div><span class="window-mark" aria-hidden="true"><?php echo b4v2_icon( 'workflow' ); ?></span></div>
					<div class="lead-route" role="group" aria-label="Illustrative route from branded website to CRM follow-up">
						<div class="lead-route__step"><span class="lead-route__icon"><?php echo b4v2_icon( 'browser' ); ?></span><span><b>Your website</b><small>Branded enquiry form</small></span><i class="lead-route__check"><?php echo b4v2_icon( 'check' ); ?></i></div>
						<div class="lead-route__connector"><span></span><small>Server-side hand-off</small><span></span></div>
						<div class="lead-route__step lead-route__step--crm"><span class="lead-route__icon"><?php echo b4v2_icon( 'workflow' ); ?></span><span><b>Your CRM</b><small>Lead enters your workflow</small></span><i class="lead-route__check"><?php echo b4v2_icon( 'check' ); ?></i></div>
					</div>
					<div class="experience-window__bottom"><span class="secure-label"><?php echo b4v2_icon( 'lock' ); ?> Visitor stays on your site</span><span>ILLUSTRATIVE WORKFLOW</span></div>
				</div>
				<div class="hero-float hero-float--top"><span class="hero-float__icon"><?php echo b4v2_icon( 'spark' ); ?></span><span><b>Brand-first</b><small>from first click</small></span></div>
				<div class="hero-float hero-float--bottom"><span class="hero-float__signal"></span><span><b>One useful next step</b><small>not another tool to manage</small></span></div>
			</div>
		</div>
		<div class="container home-hero__footnote"><span>Built for Indian SMEs, MSMEs and growing teams</span><span>Kanpur · Uttar Pradesh · Working across India</span></div>
	</section>

	<section class="section problem-section">
		<div class="container">
			<?php b4v2_section_heading( 'THE REAL FRICTION', 'More tools should not mean more friction.', 'Growing businesses often do not need another dashboard. They need the pieces they already use to work together.', '' ); ?>
			<div class="problem-grid">
				<article class="problem-card" data-reveal><span class="problem-card__number">01</span><div class="problem-card__icon"><?php echo b4v2_icon( 'browser' ); ?></div><p class="problem-card__label">THE EXPERIENCE BREAKS</p><h3>Enquiries leave your brand.</h3><p>A CRM-hosted form can send a visitor somewhere that feels unfamiliar. Keep the form on your website and connect the lead to your CRM in the background.</p><span class="problem-card__answer">Your design. Your domain. Your lead flow.</span></article>
				<article class="problem-card" data-reveal><span class="problem-card__number">02</span><div class="problem-card__icon"><?php echo b4v2_icon( 'bolt' ); ?></div><p class="problem-card__label">THE STACK GETS HEAVY</p><h3>You pay for features you never use.</h3><p>A feature-rich plugin can bring far more than a small business needs. We scope the function first and build only the necessary pieces when custom development is the right fit.</p><span class="problem-card__answer">A leaner feature set to maintain.</span></article>
				<article class="problem-card" data-reveal><span class="problem-card__number">03</span><div class="problem-card__icon"><?php echo b4v2_icon( 'search' ); ?></div><p class="problem-card__label">THE PLAN IS MISSING</p><h3>SEO gets sold like a quick fix.</h3><p>Rankings depend on search intent, competition, your site and useful content over time. We research first, prioritise the work, then measure and refine.</p><span class="problem-card__answer">A clear process. No magic-date promise.</span></article>
			</div>
		</div>
	</section>

	<section class="section crm-story-section">
		<div class="container crm-story">
			<div class="crm-story__copy" data-reveal>
				<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>THE WEBSITE IS YOURS</p>
				<h2>Your website is the experience. <span>Your CRM is the engine.</span></h2>
				<p>We build the form in your website’s design, then connect the submitted details to your CRM through a server-side integration. We also shape CRM solutions around pipeline stages, lead ownership and follow-up, so the visitor experience and the team’s workflow support each other.</p>
				<ul class="check-list"><li><?php echo b4v2_icon( 'check' ); ?> Leads arrive in the workflow your team already uses</li><li><?php echo b4v2_icon( 'check' ); ?> Your fields, consent and source can be mapped to the CRM</li><li><?php echo b4v2_icon( 'check' ); ?> The connection is tested against your actual CRM setup</li></ul>
				<p class="fine-print">CRM APIs and account permissions differ. We confirm the connection method and required fields before implementation.</p>
				<a class="text-link" href="<?php echo esc_url( b4v2_page_url( 'solutions' ) ); ?>">Explore connected solutions <span aria-hidden="true">→</span></a>
			</div>
			<div class="crm-story__diagram" data-reveal>
				<div class="diagram-label"><span class="status-pip" aria-hidden="true"></span>YOUR LEAD ROUTE</div>
				<div class="diagram-node"><span class="diagram-node__icon"><?php echo b4v2_icon( 'browser' ); ?></span><span><b>Build4U website</b><small>On-brand form and consent</small></span><span class="diagram-node__state">LIVE ON SITE</span></div>
				<div class="diagram-link"><span></span><div><b>Protected server-side request</b><small>No webhook secret in page code</small></div><span></span></div>
				<div class="diagram-node diagram-node--crm"><span class="diagram-node__icon"><?php echo b4v2_icon( 'workflow' ); ?></span><span><b>Your CRM</b><small>Mapped to your chosen pipeline</small></span><span class="diagram-node__state">YOUR SYSTEM</span></div>
				<div class="diagram-note"><?php echo b4v2_icon( 'shield' ); ?><span><b>Designed with care</b><small>Consent, validation and a fallback path matter.</small></span></div>
			</div>
		</div>
	</section>

	<section class="section image-story image-story--systems">
		<div class="container image-story__layout">
			<div class="image-story__copy" data-reveal>
				<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>CONNECTED SYSTEMS, MADE HUMAN</p>
				<h2>Good technology should feel <span>like one clear experience.</span></h2>
				<p>Behind a calm customer journey is careful coordination: a useful page, a thoughtful form, clear consent and a CRM hand-off that your team can actually own.</p>
				<div class="image-story__signals"><span>01 / CUSTOMER FIRST</span><span>02 / SYSTEMS CONNECTED</span><span>03 / OWNERSHIP CLEAR</span></div>
				<a class="text-link" href="<?php echo esc_url( b4v2_page_url( 'solutions' ) ); ?>">See how the pieces connect <span aria-hidden="true">→</span></a>
			</div>
			<figure class="image-story__visual" data-reveal data-tilt>
				<div class="image-story__halo" aria-hidden="true"></div>
				<img src="<?php echo esc_url( BUILD4U_V2_URI . '/assets/images/connected-systems.jpg' ); ?>" alt="Illustrative 3D network of softly rounded glass tiles connected by luminous cyan lines." width="1376" height="768" loading="lazy" decoding="async">
				<figcaption>Illustrative 3D artwork · a connected digital journey</figcaption>
			</figure>
		</div>
	</section>

	<section class="section service-shelf" id="services">
		<div class="container">
			<?php b4v2_section_heading( 'BUILD4U SERVICES', 'One partner. The right pieces.', 'Start with the problem you need to solve. Add another service only when it supports the same business goal.', '' ); ?>
			<div class="service-grid">
				<?php foreach ( b4v2_services() as $key => $service ) : ?>
					<article class="service-card service-card--<?php echo esc_attr( $key ); ?>" data-reveal>
						<div class="service-card__top"><span class="service-card__icon"><?php echo b4v2_icon( $service['icon'] ); ?></span><span class="service-card__index">0<?php echo esc_html( (string) ( array_search( $key, array_keys( b4v2_services() ), true ) + 1 ) ); ?></span></div>
						<p class="service-card__category"><?php echo esc_html( $service['category'] ); ?></p><h3><?php echo esc_html( $service['name'] ); ?></h3><p class="service-card__tagline"><?php echo esc_html( $service['tagline'] ); ?></p><p class="service-card__description"><?php echo esc_html( $service['description'] ); ?></p>
						<a class="service-card__link" href="<?php echo esc_url( b4v2_page_url( $service['slug'] ) ); ?>">Explore <?php echo esc_html( $service['name'] ); ?><span aria-hidden="true">↗</span></a>
					</article>
				<?php endforeach; ?>
			</div>
			<div class="service-shelf__footer"><p>Not sure where to start? Begin with a free digital presence assessment.</p><a class="button button--quiet" href="<?php echo esc_url( b4v2_page_url( 'contact' ) ); ?>">Ask us to review it <span class="button__icon"><?php echo b4v2_icon( 'arrow' ); ?></span></a></div>
		</div>
	</section>

	<section class="section commerce-section">
		<div class="container commerce-grid">
			<div class="commerce-copy" data-reveal>
				<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>ECOMMERCE, WITHOUT THE DEFAULTS</p>
				<h2>Need a payment gateway? <span>Start with the payment need.</span></h2>
				<p>If all you need is a focused way to take a payment, you may not need a full WooCommerce installation just to add that one capability. Where the provider and your business requirements allow it, we can build a direct gateway integration into your website.</p>
				<p>Need a product catalogue, stock, shipping, tax rules, subscriptions or a mature order workflow? WooCommerce may be the sensible choice. We are independent of the platform; the requirements decide.</p>
				<a class="text-link" href="<?php echo esc_url( b4v2_page_url( 'services/website4u' ) ); ?>">See our custom website approach <span aria-hidden="true">→</span></a>
			</div>
			<div class="commerce-card" data-reveal>
				<div class="commerce-card__top"><span class="commerce-card__dots" aria-hidden="true"><i></i><i></i><i></i></span><span>CHOOSE THE RIGHT LAYER</span></div>
				<div class="commerce-option commerce-option--selected"><span class="commerce-option__radio"></span><span><b>One payment flow</b><small>Focused gateway integration, where suitable</small></span><span class="commerce-option__tag">LEAN</span></div>
				<div class="commerce-option"><span class="commerce-option__radio"></span><span><b>Full online store</b><small>Catalogue, stock and order operations</small></span><span class="commerce-option__tag">WHEN NEEDED</span></div>
				<div class="commerce-card__note"><?php echo b4v2_icon( 'check' ); ?><span>We scope the order, security and provider requirements before recommending a build.</span></div>
			</div>
		</div>
	</section>

	<section class="section organic-section">
		<div class="container organic-grid">
			<div class="organic-copy" data-reveal>
				<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>SEO IS RESEARCH, THEN CONSISTENT WORK</p>
				<h2>Search visibility is earned. <span>Not switched on.</span></h2>
				<p>Our SEO services begin by learning how your customers search: the language they use, the intent behind a query and the pages that can genuinely answer it. Then we shape your site structure, useful content and ongoing improvements around that evidence.</p>
				<div class="timeline" aria-label="Research-led organic SEO process"><div class="timeline__item"><span>01</span><div><b>Understand search intent</b><small>Research queries, locations and competitors.</small></div></div><div class="timeline__item"><span>02</span><div><b>Build the right pages</b><small>Map keywords to useful, specific content.</small></div></div><div class="timeline__item"><span>03</span><div><b>Measure and improve</b><small>Review visibility, visits and qualified enquiries.</small></div></div></div>
				<p class="fine-print">SEO is not a one-day fix or a guaranteed 15-day result. Competition, site history and the work completed all affect timing.</p>
				<a class="text-link" href="<?php echo esc_url( b4v2_page_url( 'services/seo4u' ) ); ?>">Explore research-led SEO <span aria-hidden="true">→</span></a>
			</div>
			<div class="search-intent-card" data-reveal>
				<div class="search-intent-card__top"><span><?php echo b4v2_icon( 'search' ); ?></span><b>Search intent map</b><small>RESEARCH FIRST</small></div>
				<div class="search-query"><span>local intent</span><b>website development in Kanpur</b><span class="query-line"></span></div>
				<div class="search-query"><span>service intent</span><b>CRM integration for website forms</b><span class="query-line query-line--mid"></span></div>
				<div class="search-query"><span>decision intent</span><b>custom WordPress plugin development</b><span class="query-line query-line--short"></span></div>
				<p class="search-intent-card__note">Example topic directions only. Final keyword research depends on your business, audience and search data.</p>
			</div>
		</div>
	</section>

	<section class="section automation-section">
		<div class="container automation-grid">
			<div class="automation-panel" data-reveal>
				<div class="automation-panel__head"><span class="automation-status"><i></i> WORKFLOW EXAMPLE</span><span class="automation-panel__menu">•••</span></div>
				<div class="automation-flow"><div class="automation-flow__node"><span><?php echo b4v2_icon( 'spark' ); ?></span><b>Plan content</b><small>Topics + calendar</small></div><i class="automation-flow__arrow" aria-hidden="true">→</i><div class="automation-flow__node"><span><?php echo b4v2_icon( 'check' ); ?></span><b>Review & approve</b><small>Human sign-off</small></div><i class="automation-flow__arrow" aria-hidden="true">→</i><div class="automation-flow__node"><span><?php echo b4v2_icon( 'globe' ); ?></span><b>Schedule</b><small>Where APIs allow</small></div></div>
				<div class="automation-panel__foot"><span>Content workflow</span><span>Platform rules respected</span></div>
			</div>
			<div class="automation-copy" data-reveal>
				<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>SMO AND MARKETING AUTOMATION</p>
				<h2>Less manual chasing. <span>More consistent follow-through.</span></h2>
				<p>We can help build social media workflows for planning, approval, scheduling and automatic posting where a platform’s official tools, APIs and account permissions support it. We can also connect campaign leads and follow-up steps to your CRM.</p>
				<p>Automation should remove repetitive work—not remove judgement. We keep people in control of approval, consent and customer context.</p>
				<a class="text-link" href="<?php echo esc_url( b4v2_page_url( 'services/smo4u' ) ); ?>">Explore social media automation <span aria-hidden="true">→</span></a>
			</div>
		</div>
	</section>

	<section class="section image-story image-story--workflow">
		<div class="container image-story__layout image-story__layout--reverse">
			<figure class="image-story__visual image-story__visual--workspace" data-reveal data-tilt>
				<div class="image-story__halo" aria-hidden="true"></div>
				<img src="<?php echo esc_url( BUILD4U_V2_URI . '/assets/images/creative-workflow.jpg' ); ?>" alt="Illustrative 3D creative workspace with a softly rounded content calendar and a luminous cyan workflow orbit." width="1376" height="768" loading="lazy" decoding="async">
				<figcaption>Illustrative 3D artwork · an approval-first content workflow</figcaption>
			</figure>
			<div class="image-story__copy" data-reveal>
				<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>HUMAN JUDGEMENT, AUTOMATED ROUTINE</p>
				<h2>Make room for better work, <span>not more busywork.</span></h2>
				<p>Schedule social posts and marketing steps where the official platform tools and account permissions support it. Keep approval, consent and customer context in human hands.</p>
				<div class="image-story__signals"><span>PLAN WITH INTENT</span><span>APPROVE BEFORE PUBLISHING</span><span>LEARN FROM REAL SIGNALS</span></div>
				<a class="text-link" href="<?php echo esc_url( b4v2_page_url( 'services/smo4u' ) ); ?>">Explore thoughtful automation <span aria-hidden="true">→</span></a>
			</div>
		</div>
	</section>

	<section class="section home-faq-section">
		<div class="container home-faq-grid">
			<div><?php b4v2_section_heading( 'STRAIGHT ANSWERS', 'Good questions before you build.', 'A few things worth knowing before you choose a tool or commit to a plan.', 'left' ); ?><a class="text-link" href="<?php echo esc_url( b4v2_page_url( 'contact' ) ); ?>">Ask us something else <span aria-hidden="true">→</span></a></div>
			<div class="faq-list" data-reveal>
				<details class="faq-item"><summary>Will my website form look like my brand?<span><?php echo b4v2_icon( 'plus' ); ?></span></summary><p>Yes. The form is part of your website design. CRM delivery happens in the background through a server-side connection configured for your CRM.</p></details>
				<details class="faq-item"><summary>Do you guarantee a first-page SEO ranking?<span><?php echo b4v2_icon( 'plus' ); ?></span></summary><p>No. Search results depend on competition, search systems and the quality and consistency of work. We offer research, a clear roadmap and ongoing measurement—not a guaranteed position or 15-day promise.</p></details>
				<details class="faq-item"><summary>Do I have to use WooCommerce to accept payments?<span><?php echo b4v2_icon( 'plus' ); ?></span></summary><p>Not always. A focused gateway connection may be suitable for a simple payment flow. A full store platform is useful when your catalogue, stock, tax, delivery or order requirements call for it.</p></details>
				<details class="faq-item"><summary>Are all third-party plugins unsafe?<span><?php echo b4v2_icon( 'plus' ); ?></span></summary><p>No. Quality and maintenance vary. Our approach is to avoid unnecessary dependencies and develop only the features the project needs, with proper security review and ongoing maintenance.</p></details>
			</div>
		</div>
	</section>

	<section class="home-last-cta">
		<div class="container home-last-cta__inner" data-reveal><div><p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>START WITH THE REAL PROBLEM</p><h2>Tell us what is getting in the way.</h2><p>We’ll help you work out what to keep, what to connect and what not to build.</p></div><a class="button button--primary" href="<?php echo esc_url( b4v2_page_url( 'contact' ) ); ?>">Request your assessment <span class="button__icon"><?php echo b4v2_icon( 'arrow' ); ?></span></a></div>
	</section>
</main>
<?php
get_footer();
