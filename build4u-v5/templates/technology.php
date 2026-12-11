<?php
/**
 * Template Name: Technology
 *
 * Technology page.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<div class="page">
<section class="page-hero" aria-labelledby="page-title">
	<div class="container">
		<nav class="breadcrumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a><span class="breadcrumbs__sep" aria-hidden="true">/</span><span aria-current="page">Technology</span></nav>
		<div class="page-hero__grid page-hero__grid--split">
			<div class="page-hero__copy">
				<p class="label">Technology</p>
				<h1 class="page-hero__title" id="page-title">A stack chosen to still work in three years.</h1>
				<p class="page-hero__lead">WordPress, hand-written PHP templates, vanilla JavaScript, self-hosted fonts, no page builder and no jQuery. Boring on purpose — because the businesses running this stack need it to keep working when nobody is watching.</p>
				<div class="btn-row"><a class="btn btn--primary" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>">Ask about the stack<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a><a class="btn btn--secondary" href="<?php echo esc_url( b4u_page_url( 'pricing' ) ); ?>">See pricing</a></div>
				<ul class="hero-meta"><li><?php echo b4u_icon( 'check', 'icon--xs' ); ?>Core Web Vitals enforced in the build</li><li><?php echo b4u_icon( 'check', 'icon--xs' ); ?>Self-hosted fonts and assets</li><li><?php echo b4u_icon( 'check', 'icon--xs' ); ?>No dependency on a page builder's roadmap</li></ul>
			</div>
			<aside class="page-hero__aside"><p class="panel__title">At a glance</p><div class="facts"><div class="fact"><span class="fact__value"><120KB</span><span class="fact__label">CSS and JS budget</span></div><div class="fact"><span class="fact__value">0</span><span class="fact__label">Page builders</span></div><div class="fact"><span class="fact__value">0</span><span class="fact__label">Third-party CDNs</span></div></div></aside>
		</div>
	</div>
</section>

<section class="section section--tight" aria-label="Technology standards">
	<div class="container">
			<p class="label">Technology standards</p>
			<div class="stat-strip"><div class="stat"><span class="stat__value">1.9s</span><span class="stat__label">LCP target on 4G</span></div><div class="stat"><span class="stat__value">120KB</span><span class="stat__label">CSS + JS ceiling</span></div><div class="stat"><span class="stat__value">4</span><span class="stat__label">Font files, self-hosted</span></div><div class="stat"><span class="stat__value">0</span><span class="stat__label">Runtime third parties</span></div></div>
	</div>
</section>

<section class="section" aria-labelledby="problem-title">
	<div class="container">

			<div class="split split--7-5" data-sticky-split>
				<div class="split__col">
				<div class="split__body">
					<p class="sec-head__index"><span>01</span>The problem</p>
					<h2 class="sec-head__title" id="problem-title">Most WordPress sites are a stack of decisions nobody can explain.</h2>
					<p class="sec-head__lead">A theme from a marketplace, eleven plugins, a page builder, three tracking scripts and a CDN. Each was reasonable alone. Together they are slow, fragile and impossible to hand over.</p>
					<ul class="check-list"><li>Nobody can say what each plugin does</li><li>Every update is a small gamble</li><li>The site is slow in a way no single tool explains</li></ul>
					<div class="split__link"><div class="btn-row"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'pricing' ) ); ?>">What it costs<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div></div>
				</div>
				</div>
				<div class="split__col">
				<div class="panel">
					<p class="panel__title">Our position</p>
					<ul class="panel-list"><li><strong>Fewer parts</strong><span>A theme and core WordPress. Modules we write and can explain.</span></li><li><strong>Fixed budget</strong><span>CSS and JS are budgeted like money, and enforced before launch.</span></li><li><strong>Real handover</strong><span>Documentation, repo access, and a deploy note anybody can follow.</span></li></ul>
					<p class="note">We are not anti-plugin. We are against plugins nobody can justify.</p>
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
					<h2 class="sec-head__title" id="deliver-title">How the build is structured.</h2>
					<p class="sec-head__lead">Four layers, each with an owner and a limit.</p>
				</div>
				
			</div>
			<div class="plate-grid">
				<article class="plate" data-reveal>
					<div class="plate__top"><span>01</span><span class="plate__icon"><?php echo b4u_icon( 'code' ); ?></span></div>
					<h3 class="plate__title">Theme layer</h3>
					<p class="plate__body">Templates, design tokens and per-page CSS. Nothing generated, nothing minified into an unreadable blob.</p>
					<div class="plate__foot"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'custom-development' ) ); ?>">Custom builds<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div>
				</article>
				<article class="plate" data-reveal data-reveal-delay="1">
					<div class="plate__top"><span>02</span><span class="plate__icon"><?php echo b4u_icon( 'gauge' ); ?></span></div>
					<h3 class="plate__title">Performance layer</h3>
					<p class="plate__body">Font subsetting, preloads, lazy media, cache headers and a measured budget per template.</p>
					<div class="plate__foot"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'website4u' ) ); ?>">Website4U<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div>
				</article>
				<article class="plate" data-reveal data-reveal-delay="2">
					<div class="plate__top"><span>03</span><span class="plate__icon"><?php echo b4u_icon( 'shield' ); ?></span></div>
					<h3 class="plate__title">Security layer</h3>
					<p class="plate__body">Nonces, sanitisation, honeypots, rate limits, minimal surface area, no abandoned dependencies.</p>
					<div class="plate__foot"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>">Ask a question<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div>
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
					<h2 class="sec-head__title" id="pills-title">The actual list.</h2>
					<p class="sec-head__lead">Nothing exotic. The point is that every line has a reason and a maintenance owner.</p>
				</div>
				<div class="split__col">
					<ul class="pill-list"><li>WordPress 6.x</li><li>PHP 8.x</li><li>Vanilla ES modules</li><li>CSS custom properties</li><li>IBM Plex Sans, self-hosted</li><li>Native forms</li><li>JSON-LD schema</li><li>GA4</li><li>No jQuery</li></ul>
				</div>
			</div>
	</div>
</section>

<section class="section section--ink" aria-labelledby="process-title"><span class="grid-veil" aria-hidden="true"></span>
		<div class="container">
			<div class="sec-head">
				<div>
					<p class="sec-head__index"><span>04</span>Process</p>
					<h2 class="sec-head__title" id="process-title">How technical decisions get made.</h2>
					<p class="sec-head__lead">Each one has to survive a question from a non-technical owner.</p>
				</div>
				
			</div>
			<div class="step-list"><div class="step"><span class="step__num">01</span><h3 class="step__title">Constraint first</h3><p class="step__body">Budget, team skill, hosting and update appetite are agreed before tooling.</p></div><div class="step"><span class="step__num">02</span><h3 class="step__title">Prove it</h3><p class="step__body">Anything that claims to be faster is measured on the target device, not assumed.</p></div><div class="step"><span class="step__num">03</span><h3 class="step__title">Document it</h3><p class="step__body">A one-page rationale per decision, kept with the code.</p></div><div class="step"><span class="step__num">04</span><h3 class="step__title">Revisit yearly</h3><p class="step__body">Reassess what has become a liability — including things we chose.</p></div>
			</div>
		</div>
</section>

<section class="section" aria-labelledby="timeline-title">
	<div class="container">

			<div class="sec-head">
				<div>
					<p class="sec-head__index"><span>05</span>Timeline</p>
					<h2 class="sec-head__title" id="timeline-title">Technology decisions over a year.</h2>
					<p class="sec-head__lead">A maintenance calendar, not just a launch.</p>
				</div>
				
			</div>
			<ol class="timeline"><li class="timeline__row"><span class="timeline__marker">Month 1</span><h3>Month 1 — Baseline</h3><p>Core Web Vitals, security headers, update policy in place.</p></li><li class="timeline__row"><span class="timeline__marker">Month 3</span><h3>Month 3 — Review</h3><p>Plugin audit: what is still earning its place.</p></li><li class="timeline__row"><span class="timeline__marker">Month 6</span><h3>Month 6 — Budget check</h3><p>Real-device performance re-measured, regressions fixed.</p></li><li class="timeline__row"><span class="timeline__marker">Month 12</span><h3>Month 12 — Reassess</h3><p>Stack review, including any dependency now past end of life.</p></li>
			</ol>
	</div>
</section>

<section class="section" aria-labelledby="scope-title">
	<div class="container">

			<div class="sec-head">
				<div>
					<p class="sec-head__index"><span>06</span>Scope</p>
					<h2 class="sec-head__title" id="scope-title">What we use, and what we deliberately do not.</h2>
					<p class="sec-head__lead">The second column is the useful one.</p>
				</div>
				
			</div>
			<div class="table-wrap">
				<table class="table">
					<thead><tr><th scope="col">Item</th><th scope="col">In the scope</th><th scope="col">Quoted separately</th></tr></thead>
					<tbody><tr><td>Templating</td><td>Hand-written PHP</td><td>Page builders</td></tr><tr><td>JavaScript</td><td>Vanilla ES modules</td><td>jQuery, framework runtime</td></tr><tr><td>Fonts</td><td>Self-hosted WOFF2</td><td>Google Fonts CDN</td></tr><tr><td>Forms</td><td>Native POST + server validation</td><td>Form plugins</td></tr><tr><td>SEO</td><td>Theme-level meta and schema</td><td>SEO plugins by default</td></tr><tr><td>Images</td><td>Hand-made responsive sizes</td><td>Bulk optimiser plugins</td></tr></tbody>
				</table>
			</div>
			<p class="section-note">Where a plugin is genuinely the better answer — payments, for instance — we say so and isolate it properly.</p>
	</div>
</section>

<section class="section section--paper" aria-labelledby="fit-title">
	<div class="container">

			<div class="sec-head">
				<div>
					<p class="sec-head__index"><span>07</span>Fit</p>
					<h2 class="sec-head__title" id="fit-title">Who this is for.</h2>
					<p class="sec-head__lead">Best for owners who intend to keep the site for years.</p>
				</div>
				
			</div>
			<div class="plate-grid">
				<article class="plate" data-reveal>
					<div class="plate__top"><span>01</span><span class="plate__icon"><?php echo b4u_icon( 'shield' ); ?></span></div>
					<h3 class="plate__title">Long-lived site</h3>
					<p class="plate__body">The site is infrastructure, not a campaign microsite.</p>
					
				</article>
				<article class="plate" data-reveal data-reveal-delay="1">
					<div class="plate__top"><span>02</span><span class="plate__icon"><?php echo b4u_icon( 'users' ); ?></span></div>
					<h3 class="plate__title">Someone will edit it</h3>
					<p class="plate__body">Your team needs to change copy without learning a builder.</p>
					
				</article>
				<article class="plate" data-reveal data-reveal-delay="2">
					<div class="plate__top"><span>03</span><span class="plate__icon"><?php echo b4u_icon( 'filter' ); ?></span></div>
					<h3 class="plate__title">Not for gadget lists</h3>
					<p class="plate__body">If the brief requires a specific page builder, we are the wrong team.</p>
					
				</article>
			</div>
	</div>
</section>

<section class="section section--paper" aria-label="Client quote">
	<div class="container">
			<figure class="quote-slab">
				<span class="quote-slab__mark"><?php echo b4u_icon( 'quote', 'icon--lg' ); ?></span>
				<blockquote class="quote-slab__text">They removed four plugins and the site got faster. That is the whole review, and it is the reason we stayed.</blockquote>
				<figcaption class="quote-slab__meta"><strong>IT coordinator</strong><span>Education group, Lucknow — 2024</span></figcaption>
			</figure>
	</div>
</section>

<section class="section" aria-labelledby="faq-title">
	<div class="container">

			<div class="split split--5-7" data-sticky-split>
				<div class="split__col">
					<p class="sec-head__index"><span>08</span>Questions</p>
					<h2 class="sec-head__title" id="faq-title">Technical questions.</h2>
					<p class="sec-head__lead">Asked by owners, not by developers — which is the right way round.</p>
				</div>
				<div class="split__col">
					<div class="faq"><details class="faq__item"><summary>Will we be locked in?</summary><div class="faq__body"><p>No. Standard WordPress, standard PHP, your repo, your hosting. Any competent developer can pick it up.</p></div></details><details class="faq__item"><summary>Why not a page builder?</summary><div class="faq__body"><p>Weight, maintenance and lock-in. Editors get structured templates instead of infinite layout freedom.</p></div></details><details class="faq__item"><summary>Do you use a CDN?</summary><div class="faq__body"><p>Only for delivery if the host requires it. Fonts and assets are first-party by default.</p></div></details><details class="faq__item"><summary>How do updates work?</summary><div class="faq__body"><p>Monthly core and plugin updates on staging, then live. We do not auto-update production.</p></div></details><details class="faq__item"><summary>What about accessibility?</summary><div class="faq__body"><p>Semantic HTML, visible focus, contrast checked against WCAG AA, keyboard paths tested.</p></div></details></div>
				</div>
			</div>
	</div>
</section>

<section class="cta-slab" aria-labelledby="closing-title">
	<div class="container">
		<div class="cta-slab__inner">
			<div>
				<p class="label">Next step</p>
				<h2 id="closing-title">Ask the awkward technical question.</h2>
				<p>If you have been told a site cannot be fast on your budget, bring the number and the page.</p>
				<p class="cta-slab__contact">support@build4u.in · +91 700 760 7191 · Kanpur, UP</p>
			</div>
			<div class="cta-slab__actions"><a class="btn btn--light" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>">Ask about the stack<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a><a class="btn btn--outline-light" href="https://wa.me/917007607191?text=Hello%2C%20I%27d%20like%20to%20discuss%20digital%20services%20for%20my%20business." target="_blank" rel="noopener noreferrer"><?php echo b4u_icon( 'message', 'icon--xs' ); ?>WhatsApp us</a></div>
		</div>
	</div>
</section>

</div>

<?php
get_footer();
