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
				<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>Custom development</p>
				<h1 class="page-hero__title" id="page-title">When the problem needs code, not another plugin.</h1>
				<p class="page-hero__lead">Calculators, quoting engines, portals, migrations, performance surgery. Scoped, written by hand, documented and handed over — with no page builder and no plugin stack left behind.</p>
				<div class="btn-row"><a class="btn btn--primary" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>">Describe the problem<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a><a class="btn btn--secondary" href="<?php echo esc_url( b4u_page_url( 'pricing' ) ); ?>">See pricing</a></div>
				<ul class="hero-meta"><li><?php echo b4u_icon( 'check', 'icon--xs' ); ?>Fixed scope, fixed price</li><li><?php echo b4u_icon( 'check', 'icon--xs' ); ?>Staging site before live</li><li><?php echo b4u_icon( 'check', 'icon--xs' ); ?>Documentation and walkthrough included</li></ul>
			</div>
			<aside class="page-hero__aside"><div class="hero-facts"><div class="hero-fact"><span class="hero-fact__value">0</span><span class="hero-fact__label">Plugins added to solve it</span></div><div class="hero-fact"><span class="hero-fact__value">1</span><span class="hero-fact__label">Documented handover</span></div><div class="hero-fact"><span class="hero-fact__value">100%</span><span class="hero-fact__label">Code you own</span></div></div></aside>
		</div>
	</div>
</section>

<section class="section section--tight" aria-label="Custom Development standards">
	<div class="container">
		<div class="metrics"><div class="metric"><span class="metric__value">12KB</span><span class="metric__label">Typical JS added</span></div><div class="metric"><span class="metric__value">0</span><span class="metric__label">Page builders used</span></div><div class="metric"><span class="metric__value">30d</span><span class="metric__label">Post-launch fix window</span></div><div class="metric"><span class="metric__value">1</span><span class="metric__label">Handover document</span></div></div>
	</div>
</section>

<section class="section" aria-labelledby="problem-title">
	<div class="container">

			<div class="split split--7-5" data-sticky-split>
				<div class="split__col">
				<div>
					<p class="eyebrow">The problem</p>
					<h2 class="section-head__title" id="problem-title">Plugins solve the average case. You are not the average case.</h2>
					<p class="section-head__lead">Six plugins that each almost do the job will cost more in maintenance, security surface and page weight than one piece of purpose-written code — and they still will not match how your business actually quotes.</p>
					<ul class="check-list"><li>Stacked plugins fighting over the same hooks</li><li>A calculator that cannot express your pricing</li><li>A migration nobody wants to run twice</li></ul>
					<div class="btn-row"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'pricing' ) ); ?>">What it costs<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div>
				</div>
				</div>
				<div class="split__col">
				<div class="panel-stack">
					<h3 class="panel-stack__title">What we build instead</h3>
					<ul class="panel-list panel-list--check"><li><strong>One scoped feature</strong><span>Written to your rules, documented, with a test plan.</span></li><li><strong>No new dependencies</strong><span>PHP and vanilla JS in the theme, no framework, no jQuery.</span></li><li><strong>A migration path</strong><span>Data moved once, verified, with a rollback point.</span></li></ul>
					<p class="note">If a plugin is genuinely the right answer, we say so and explain the trade-off.</p>
				</div>
				</div>
			</div>
	</div>
</section>

<section class="section" aria-labelledby="deliver-title">
	<div class="container">

			<div class="section-head">
				<div>
					<p class="eyebrow">What you get</p>
					<h2 class="section-head__title" id="deliver-title">Typical engagements.</h2>
					<p class="section-head__lead">Each starts with a scoping call and a fixed price before any code is written.</p>
				</div>
				
			</div>
			<div class="card-grid card-grid--3">
			<article class="card card--lift" data-reveal>
				<span class="card__icon"><?php echo b4u_icon( 'code' ); ?></span>
				<h3 class="card__title">Quoting and calculators</h3>
				<p class="card__body">Multi-step configurators with your pricing rules, saved to the enquiry record.</p>
				<div class="card__footer"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'crm-integrations' ) ); ?>">Where it lands<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div>
			</article>
			<article class="card card--lift" data-reveal data-reveal-delay="1">
				<span class="card__icon"><?php echo b4u_icon( 'gauge' ); ?></span>
				<h3 class="card__title">Performance surgery</h3>
				<p class="card__body">Remove what is heavy, rebuild what matters, hold a budget on CSS and JS.</p>
				<div class="card__footer"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'technology' ) ); ?>">The stack<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div>
			</article>
			<article class="card card--lift" data-reveal data-reveal-delay="2">
				<span class="card__icon"><?php echo b4u_icon( 'refresh' ); ?></span>
				<h3 class="card__title">Migrations</h3>
				<p class="card__body">Platform moves with redirects, content mapping and a verified rollback point.</p>
				<div class="card__footer"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'work' ) ); ?>">Recent work<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div>
			</article>
			</div>
	</div>
</section>

<section class="section section--navy pill-band-section" aria-labelledby="pills-title">
	<span class="band-mesh" aria-hidden="true"></span>
	<div class="container">
			<div class="pill-band">
				<div>
					<p class="eyebrow eyebrow--light"><span class="eyebrow__dot" aria-hidden="true"></span>In the build</p>
					<h2 id="pills-title">What “no-plugin” actually means in practice.</h2>
					<p>Not an ideology — a maintenance position. Fewer moving parts, smaller attack surface, faster pages.</p>
				</div>
				<ul class="pill-row"><li>Vanilla JS</li><li>PHP templates</li><li>Native forms</li><li>Hand-written schema</li><li>Self-hosted fonts</li><li>No page builder</li><li>No jQuery</li><li>No CDN dependency</li><li>Documented code</li></ul>
			</div>
	</div>
</section>

<section class="section section--navy rail-band" aria-labelledby="process-title"><span class="band-mesh" aria-hidden="true"></span>
			<div class="container">
			<div class="section-head">
				<div>
					<p class="eyebrow">Process</p>
					<h2 class="section-head__title" id="process-title">How a build runs.</h2>
					<p class="section-head__lead">Scope is closed before code starts, so the estimate holds.</p>
				</div>
				
			</div>
			<div class="rail"><div class="rail__step"><span class="rail__num" aria-hidden="true">01</span><h3>Scope</h3><p>Written requirements, edge cases, acceptance criteria, fixed price.</p></div><div class="rail__step"><span class="rail__num" aria-hidden="true">02</span><h3>Prototype</h3><p>The hard part built first, on staging, so risk is found early.</p></div><div class="rail__step"><span class="rail__num" aria-hidden="true">03</span><h3>Build</h3><p>Feature complete, reviewed on real devices, tested against the criteria.</p></div><div class="rail__step"><span class="rail__num" aria-hidden="true">04</span><h3>Hand over</h3><p>Docs, walkthrough recording, 30-day fix window, code push access.</p></div>
			</div>
			</div>
</section>

<section class="section section--ice" aria-labelledby="timeline-title">
	<div class="container">

			<div class="section-head">
				<div>
					<p class="eyebrow">Timeline</p>
					<h2 class="section-head__title" id="timeline-title">A four-week feature build.</h2>
					<p class="section-head__lead">Smaller than a site, sharper than a retainer.</p>
				</div>
				
			</div>
			<ol class="timeline">
				<li class="timeline__item">
					<span class="timeline__marker" aria-hidden="true"></span>
					<div>
						<h3>Week 1 — Scope</h3>
						<p>Requirements, edge cases, data model, price agreed.</p>
					</div>
				</li>
				<li class="timeline__item">
					<span class="timeline__marker" aria-hidden="true"></span>
					<div>
						<h3>Week 2 — Prototype</h3>
						<p>The riskiest piece working on staging for your review.</p>
					</div>
				</li>
				<li class="timeline__item">
					<span class="timeline__marker" aria-hidden="true"></span>
					<div>
						<h3>Week 3 — Build</h3>
						<p>Full feature, admin screens, validation, empty states.</p>
					</div>
				</li>
				<li class="timeline__item">
					<span class="timeline__marker" aria-hidden="true"></span>
					<div>
						<h3>Week 4 — Test</h3>
						<p>Acceptance criteria, real-device checks, handover.</p>
					</div>
				</li>
			</ol>
	</div>
</section>

<section class="section" aria-labelledby="scope-title">
	<div class="container">

			<div class="section-head">
				<div>
					<p class="eyebrow">Scope</p>
					<h2 class="section-head__title" id="scope-title">What is in a custom build.</h2>
					<p class="section-head__lead">Everything is either in scope or explicitly quoted — no hourly drift.</p>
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

<section class="section section--ice" aria-labelledby="fit-title">
	<div class="container">

			<div class="section-head">
				<div>
					<p class="eyebrow">Fit</p>
					<h2 class="section-head__title" id="fit-title">Who this is for.</h2>
					<p class="section-head__lead">Best for a specific problem with a clear business cost.</p>
				</div>
				
			</div>
			<div class="card-grid card-grid--3">
			<article class="card card--lift" data-reveal>
				<span class="card__icon"><?php echo b4u_icon( 'code' ); ?></span>
				<h3 class="card__title">Rules that do not fit</h3>
				<p class="card__body">Your pricing, quoting or approval flow is genuinely different from the template.</p>
				
			</article>
			<article class="card card--lift" data-reveal data-reveal-delay="1">
				<span class="card__icon"><?php echo b4u_icon( 'gauge' ); ?></span>
				<h3 class="card__title">A performance wall</h3>
				<p class="card__body">The site cannot be fixed without removing something structural.</p>
				
			</article>
			<article class="card card--lift" data-reveal data-reveal-delay="2">
				<span class="card__icon"><?php echo b4u_icon( 'filter' ); ?></span>
				<h3 class="card__title">Not for a quick page</h3>
				<p class="card__body">A landing page does not need custom code, and we will say so.</p>
				
			</article>
			</div>
	</div>
</section>

<section class="section">
	<div class="container">
<div class="container--narrow">
<blockquote class="quote-block">
	<?php echo b4u_icon( 'quote', 'icon--lg' ); ?>
	<p>The configurator took their quoting rules and turned them into something a customer can use at 11pm. Quotes come in pre-filled now.</p>
	<footer><strong>Sales lead</strong><span>Industrial supplier, Kanpur — 2024</span></footer>
</blockquote></div>
	</div>
</section>

<section class="section section--ice" aria-labelledby="faq-title">
	<div class="container">

			<div class="faq-block">
				<div class="faq-block__head">
					<p class="eyebrow">Questions</p>
					<h2 class="faq-block__title" id="faq-title">Custom build questions.</h2>
					<p class="section-head__lead">Scope, ownership and what happens after launch.</p>
				</div>
				<div class="faq-list">
				<details class="faq-item">
					<summary>How is a custom build priced?</summary>
					<div class="faq-item__body"><p>Fixed price after scoping, based on the acceptance criteria. Not hourly, so the estimate cannot drift.</p></div>
				</details>
				<details class="faq-item">
					<summary>Who owns the code?</summary>
					<div class="faq-item__body"><p>You do, on final payment, with documentation and repository access.</p></div>
				</details>
				<details class="faq-item">
					<summary>Can you work with our developer?</summary>
					<div class="faq-item__body"><p>Yes. We hand over documented code and can review theirs.</p></div>
				</details>
				<details class="faq-item">
					<summary>What if requirements change mid-build?</summary>
					<div class="faq-item__body"><p>We stop, quote the change, and continue only when it is approved in writing.</p></div>
				</details>
				<details class="faq-item">
					<summary>Do you maintain it afterwards?</summary>
					<div class="faq-item__body"><p>Thirty days of fixes are included. Ongoing maintenance is a small monthly plan, optional.</p></div>
				</details>
				</div>
			</div>
	</div>
</section>

<section class="closing" aria-labelledby="closing-title">
	<div class="closing__media" aria-hidden="true"><span class="band-mesh" aria-hidden="true"></span></div>
	<div class="container">
		<h2 id="closing-title">Describe the problem in plain language.</h2>
		<p>Send the workflow, the spreadsheet or the messy process. You will get a scope and a fixed number.</p>
		<div class="closing__actions"><a class="btn btn--light" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>">Describe the problem<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a><a class="btn btn--outline-light" href="https://wa.me/917007607191?text=Hello%2C%20I%27d%20like%20to%20discuss%20digital%20services%20for%20my%20business." target="_blank" rel="noopener noreferrer"><?php echo b4u_icon( 'message', 'icon--xs' ); ?>WhatsApp us</a></div>
		<p class="closing__contact">support@build4u.in · +91 700 760 7191 · Kanpur, UP</p>
	</div>
</section>

</div>

<?php
get_footer();
