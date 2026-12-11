<?php
/**
 * Template Name: Custom Development (No-Plugin Engineering)
 *
 * Custom development page.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<div class="page">
<section class="page-hero" aria-labelledby="page-title">
	<div class="container">
		<nav class="breadcrumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a><span class="breadcrumbs__sep" aria-hidden="true">/</span><span aria-current="page">Custom Development</span></nav>
		<div class="page-hero__grid page-hero__grid--split">
			<div class="page-hero__copy">
				<p class="label">Custom development</p>
				<h1 class="page-hero__title" id="page-title">When the problem needs code, not another plugin.</h1>
				<p class="page-hero__lead">Calculators, quoting engines, portals, migrations, performance surgery. Scoped, written by hand, documented and handed over — with no page builder and no plugin stack left behind.</p>
				<div class="btn-row"><a class="btn btn--primary" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>">Describe the problem<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a><a class="btn btn--secondary" href="<?php echo esc_url( b4u_page_url( 'pricing' ) ); ?>">See pricing</a></div>
				<ul class="hero-meta"><li><?php echo b4u_icon( 'check', 'icon--xs' ); ?>Fixed scope, fixed price</li><li><?php echo b4u_icon( 'check', 'icon--xs' ); ?>Staging site before live</li><li><?php echo b4u_icon( 'check', 'icon--xs' ); ?>Documentation and walkthrough included</li></ul>
			</div>
			<aside class="page-hero__aside"><p class="panel__title">At a glance</p><div class="facts"><div class="fact"><span class="fact__value">0</span><span class="fact__label">Plugins added to solve it</span></div><div class="fact"><span class="fact__value">1</span><span class="fact__label">Documented handover</span></div><div class="fact"><span class="fact__value">100%</span><span class="fact__label">Code you own</span></div></div></aside>
		</div>
	</div>
</section>

<section class="section section--tight" aria-label="Custom Development standards">
	<div class="container">
			<p class="label">Custom Development standards</p>
			<div class="stat-strip"><div class="stat"><span class="stat__value">12KB</span><span class="stat__label">Typical JS added</span></div><div class="stat"><span class="stat__value">0</span><span class="stat__label">Page builders used</span></div><div class="stat"><span class="stat__value">30d</span><span class="stat__label">Post-launch fix window</span></div><div class="stat"><span class="stat__value">1</span><span class="stat__label">Handover document</span></div></div>
	</div>
</section>

<section class="section" aria-labelledby="problem-title">
	<div class="container">

			<div class="split split--7-5" data-sticky-split>
				<div class="split__col">
				<div class="split__body">
					<p class="sec-head__index"><span>01</span>The problem</p>
					<h2 class="sec-head__title" id="problem-title">Plugins solve the average case. You are not the average case.</h2>
					<p class="sec-head__lead">Six plugins that each almost do the job will cost more in maintenance, security surface and page weight than one piece of purpose-written code — and they still will not match how your business actually quotes.</p>
					<ul class="check-list"><li>Stacked plugins fighting over the same hooks</li><li>A calculator that cannot express your pricing</li><li>A migration nobody wants to run twice</li></ul>
					<div class="split__link"><div class="btn-row"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'pricing' ) ); ?>">What it costs<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div></div>
				</div>
				</div>
				<div class="split__col">
				<div class="panel">
					<p class="panel__title">What we build instead</p>
					<ul class="panel-list"><li><strong>One scoped feature</strong><span>Written to your rules, documented, with a test plan.</span></li><li><strong>No new dependencies</strong><span>PHP and vanilla JS in the theme, no framework, no jQuery.</span></li><li><strong>A migration path</strong><span>Data moved once, verified, with a rollback point.</span></li></ul>
					<p class="note">If a plugin is genuinely the right answer, we say so and explain the trade-off.</p>
				</div>
				</div>
			</div>
	</div>
</section>

<section class="section" aria-labelledby="deliver-title">
	<div class="container">

			<div class="sec-head">
				<div>
					<p class="sec-head__index"><span>02</span>What you get</p>
					<h2 class="sec-head__title" id="deliver-title">Typical engagements.</h2>
					<p class="sec-head__lead">Each starts with a scoping call and a fixed price before any code is written.</p>
				</div>
				
			</div>
			<div class="plate-grid">
				<article class="plate" data-reveal>
					<div class="plate__top"><span>01</span><span class="plate__icon"><?php echo b4u_icon( 'code' ); ?></span></div>
					<h3 class="plate__title">Quoting and calculators</h3>
					<p class="plate__body">Multi-step configurators with your pricing rules, saved to the enquiry record.</p>
					<div class="plate__foot"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'crm-integrations' ) ); ?>">Where it lands<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div>
				</article>
				<article class="plate" data-reveal data-reveal-delay="1">
					<div class="plate__top"><span>02</span><span class="plate__icon"><?php echo b4u_icon( 'gauge' ); ?></span></div>
					<h3 class="plate__title">Performance surgery</h3>
					<p class="plate__body">Remove what is heavy, rebuild what matters, hold a budget on CSS and JS.</p>
					<div class="plate__foot"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'technology' ) ); ?>">The stack<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div>
				</article>
				<article class="plate" data-reveal data-reveal-delay="2">
					<div class="plate__top"><span>03</span><span class="plate__icon"><?php echo b4u_icon( 'refresh' ); ?></span></div>
					<h3 class="plate__title">Migrations</h3>
					<p class="plate__body">Platform moves with redirects, content mapping and a verified rollback point.</p>
					<div class="plate__foot"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'work' ) ); ?>">Recent work<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div>
				</article>
			</div>
	</div>
</section>

<section class="section section--ink" aria-labelledby="pills-title">
	<span class="grid-veil" aria-hidden="true"></span>
	<div class="container">
			<div class="split split--5-7">
				<div class="split__col">
					<p class="sec-head__index"><span>03</span>In the build</p>
					<h2 class="sec-head__title" id="pills-title">What “no-plugin” actually means in practice.</h2>
					<p class="sec-head__lead">Not an ideology — a maintenance position. Fewer moving parts, smaller attack surface, faster pages.</p>
				</div>
				<div class="split__col">
					<ul class="pill-list"><li>Vanilla JS</li><li>PHP templates</li><li>Native forms</li><li>Hand-written schema</li><li>Self-hosted fonts</li><li>No page builder</li><li>No jQuery</li><li>No CDN dependency</li><li>Documented code</li></ul>
				</div>
			</div>
	</div>
</section>

<section class="section section--ink" aria-labelledby="process-title"><span class="grid-veil" aria-hidden="true"></span>
		<div class="container">
			<div class="sec-head">
				<div>
					<p class="sec-head__index"><span>04</span>Process</p>
					<h2 class="sec-head__title" id="process-title">How a build runs.</h2>
					<p class="sec-head__lead">Scope is closed before code starts, so the estimate holds.</p>
				</div>
				
			</div>
			<div class="step-list"><div class="step"><span class="step__num">01</span><h3 class="step__title">Scope</h3><p class="step__body">Written requirements, edge cases, acceptance criteria, fixed price.</p></div><div class="step"><span class="step__num">02</span><h3 class="step__title">Prototype</h3><p class="step__body">The hard part built first, on staging, so risk is found early.</p></div><div class="step"><span class="step__num">03</span><h3 class="step__title">Build</h3><p class="step__body">Feature complete, reviewed on real devices, tested against the criteria.</p></div><div class="step"><span class="step__num">04</span><h3 class="step__title">Hand over</h3><p class="step__body">Docs, walkthrough recording, 30-day fix window, code push access.</p></div>
			</div>
		</div>
</section>

<section class="section" aria-labelledby="timeline-title">
	<div class="container">

			<div class="sec-head">
				<div>
					<p class="sec-head__index"><span>05</span>Timeline</p>
					<h2 class="sec-head__title" id="timeline-title">A four-week feature build.</h2>
					<p class="sec-head__lead">Smaller than a site, sharper than a retainer.</p>
				</div>
				
			</div>
			<ol class="timeline"><li class="timeline__row"><span class="timeline__marker">Week 1</span><h3>Week 1 — Scope</h3><p>Requirements, edge cases, data model, price agreed.</p></li><li class="timeline__row"><span class="timeline__marker">Week 2</span><h3>Week 2 — Prototype</h3><p>The riskiest piece working on staging for your review.</p></li><li class="timeline__row"><span class="timeline__marker">Week 3</span><h3>Week 3 — Build</h3><p>Full feature, admin screens, validation, empty states.</p></li><li class="timeline__row"><span class="timeline__marker">Week 4</span><h3>Week 4 — Test</h3><p>Acceptance criteria, real-device checks, handover.</p></li>
			</ol>
	</div>
</section>

<section class="section" aria-labelledby="scope-title">
	<div class="container">

			<div class="sec-head">
				<div>
					<p class="sec-head__index"><span>06</span>Scope</p>
					<h2 class="sec-head__title" id="scope-title">What is in a custom build.</h2>
					<p class="sec-head__lead">Everything is either in scope or explicitly quoted — no hourly drift.</p>
				</div>
				
			</div>
			<div class="table-wrap">
				<table class="table">
					<thead><tr><th scope="col">Item</th><th scope="col">In the scope</th><th scope="col">Quoted separately</th></tr></thead>
					<tbody><tr><td>Requirements</td><td>Written and signed</td><td>Ongoing discovery retainers</td></tr><tr><td>Build</td><td>Feature complete</td><td>New features after sign-off</td></tr><tr><td>Testing</td><td>Acceptance criteria</td><td>Full QA team contracts</td></tr><tr><td>Documentation</td><td>Yes, plus recording</td><td>Formal training sessions</td></tr><tr><td>Support</td><td>30 days of fixes</td><td>Ongoing maintenance plan</td></tr></tbody>
				</table>
			</div>
			<p class="section-note">Change requests after sign-off are quoted separately and always approved in writing before work starts.</p>
	</div>
</section>

<section class="section section--paper" aria-labelledby="fit-title">
	<div class="container">

			<div class="sec-head">
				<div>
					<p class="sec-head__index"><span>07</span>Fit</p>
					<h2 class="sec-head__title" id="fit-title">Who this is for.</h2>
					<p class="sec-head__lead">Best for a specific problem with a clear business cost.</p>
				</div>
				
			</div>
			<div class="plate-grid">
				<article class="plate" data-reveal>
					<div class="plate__top"><span>01</span><span class="plate__icon"><?php echo b4u_icon( 'code' ); ?></span></div>
					<h3 class="plate__title">Rules that do not fit</h3>
					<p class="plate__body">Your pricing, quoting or approval flow is genuinely different from the template.</p>
					
				</article>
				<article class="plate" data-reveal data-reveal-delay="1">
					<div class="plate__top"><span>02</span><span class="plate__icon"><?php echo b4u_icon( 'gauge' ); ?></span></div>
					<h3 class="plate__title">A performance wall</h3>
					<p class="plate__body">The site cannot be fixed without removing something structural.</p>
					
				</article>
				<article class="plate" data-reveal data-reveal-delay="2">
					<div class="plate__top"><span>03</span><span class="plate__icon"><?php echo b4u_icon( 'filter' ); ?></span></div>
					<h3 class="plate__title">Not for a quick page</h3>
					<p class="plate__body">A landing page does not need custom code, and we will say so.</p>
					
				</article>
			</div>
	</div>
</section>

<section class="section section--paper" aria-label="Client quote">
	<div class="container">
			<figure class="quote-slab">
				<span class="quote-slab__mark"><?php echo b4u_icon( 'quote', 'icon--lg' ); ?></span>
				<blockquote class="quote-slab__text">The configurator took their quoting rules and turned them into something a customer can use at 11pm. Quotes come in pre-filled now.</blockquote>
				<figcaption class="quote-slab__meta"><strong>Sales lead</strong><span>Industrial supplier, Kanpur — 2024</span></figcaption>
			</figure>
	</div>
</section>

<section class="section" aria-labelledby="faq-title">
	<div class="container">

			<div class="split split--5-7" data-sticky-split>
				<div class="split__col">
					<p class="sec-head__index"><span>08</span>Questions</p>
					<h2 class="sec-head__title" id="faq-title">Custom build questions.</h2>
					<p class="sec-head__lead">Scope, ownership and what happens after launch.</p>
				</div>
				<div class="split__col">
					<div class="faq"><details class="faq__item"><summary>How is a custom build priced?</summary><div class="faq__body"><p>Fixed price after scoping, based on the acceptance criteria. Not hourly, so the estimate cannot drift.</p></div></details><details class="faq__item"><summary>Who owns the code?</summary><div class="faq__body"><p>You do, on final payment, with documentation and repository access.</p></div></details><details class="faq__item"><summary>Can you work with our developer?</summary><div class="faq__body"><p>Yes. We hand over documented code and can review theirs.</p></div></details><details class="faq__item"><summary>What if requirements change mid-build?</summary><div class="faq__body"><p>We stop, quote the change, and continue only when it is approved in writing.</p></div></details><details class="faq__item"><summary>Do you maintain it afterwards?</summary><div class="faq__body"><p>Thirty days of fixes are included. Ongoing maintenance is a small monthly plan, optional.</p></div></details></div>
				</div>
			</div>
	</div>
</section>

<section class="cta-slab" aria-labelledby="closing-title">
	<div class="container">
		<div class="cta-slab__inner">
			<div>
				<p class="label">Next step</p>
				<h2 id="closing-title">Describe the problem in plain language.</h2>
				<p>Send the workflow, the spreadsheet or the messy process. You will get a scope and a fixed number.</p>
				<p class="cta-slab__contact">support@build4u.in · +91 700 760 7191 · Kanpur, UP</p>
			</div>
			<div class="cta-slab__actions"><a class="btn btn--light" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>">Describe the problem<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a><a class="btn btn--outline-light" href="https://wa.me/917007607191?text=Hello%2C%20I%27d%20like%20to%20discuss%20digital%20services%20for%20my%20business." target="_blank" rel="noopener noreferrer"><?php echo b4u_icon( 'message', 'icon--xs' ); ?>WhatsApp us</a></div>
		</div>
	</div>
</section>

</div>

<?php
get_footer();
