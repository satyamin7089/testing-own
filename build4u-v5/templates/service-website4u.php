<?php
/**
 * Template Name: Service — Website4U
 *
 * Website4U service page. Copy and structure are inline so the page can be edited directly.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<div class="page">
<section class="page-hero" aria-labelledby="page-title">
	<div class="container">
		<nav class="breadcrumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a><span class="breadcrumbs__sep" aria-hidden="true">/</span><span aria-current="page">Website4U</span></nav>
		<div class="page-hero__grid page-hero__grid--split">
			<div class="page-hero__copy">
				<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>Website4U</p>
				<h1 class="page-hero__title" id="page-title">A website that loads in two seconds and earns its keep.</h1>
				<p class="page-hero__lead">Custom theme, no page builder, no plugin stack. Built so a visitor on a mid-range Android phone on 4G sees the offer and the WhatsApp button before they lose patience.</p>
				<div class="btn-row"><a class="btn btn--primary" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>">Start a website<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a><a class="btn btn--secondary" href="<?php echo esc_url( b4u_page_url( 'pricing' ) ); ?>">See pricing</a></div>
				<ul class="hero-meta"><li><?php echo b4u_icon( 'check', 'icon--xs' ); ?>Designed and coded by the same team</li><li><?php echo b4u_icon( 'check', 'icon--xs' ); ?>Copy written with you, not for you</li><li><?php echo b4u_icon( 'check', 'icon--xs' ); ?>Launch checklist signed off on real devices</li></ul>
			</div>
			<aside class="page-hero__aside"><div class="hero-facts"><div class="hero-fact"><span class="hero-fact__value">1.9s</span><span class="hero-fact__label">Median load on 4G, mid-range Android</span></div><div class="hero-fact"><span class="hero-fact__value">0</span><span class="hero-fact__label">Page builders or jQuery</span></div><div class="hero-fact"><span class="hero-fact__value">44px</span><span class="hero-fact__label">Minimum tap target</span></div></div></aside>
		</div>
	</div>
</section>

<section class="section section--tight" aria-label="Website4U standards">
	<div class="container">
		<div class="metrics"><div class="metric"><span class="metric__value">1.9s</span><span class="metric__label">Largest contentful paint target</span></div><div class="metric"><span class="metric__value">< 120KB</span><span class="metric__label">CSS and JS budget</span></div><div class="metric"><span class="metric__value">100/100</span><span class="metric__label">Best-practice and SEO target</span></div><div class="metric"><span class="metric__value">30d</span><span class="metric__label">Post-launch fix window</span></div></div>
	</div>
</section>

<section class="section" aria-labelledby="problem-title">
	<div class="container">

			<div class="split split--7-5" data-sticky-split>
				<div class="split__col">
				<div>
					<p class="eyebrow">The problem</p>
					<h2 class="section-head__title" id="problem-title">Most small-business sites are a brochure with a form nobody answers.</h2>
					<p class="section-head__lead">The site looks fine on a designer's laptop, then fails on the device your customer actually holds: a carousel that eats the first screen, a form that silently fails, a phone number that is an image.</p>
					<ul class="check-list"><li>Visitors cannot tell what you do in five seconds</li><li>Mobile load time over four seconds</li><li>Enquiries land in an inbox with no owner</li></ul>
					<div class="btn-row"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'pricing' ) ); ?>">What it costs<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div>
				</div>
				</div>
				<div class="split__col">
				<div class="panel-stack">
					<h3 class="panel-stack__title">What we fix first</h3>
					<ul class="panel-list panel-list--check"><li><strong>The first screen</strong><span>Offer, proof and one action above the fold — no slider required.</span></li><li><strong>The mobile path</strong><span>Tested on a real mid-range Android, not a simulator.</span></li><li><strong>The handoff</strong><span>WhatsApp and form both deliver to a place somebody actually checks.</span></li></ul>
					<p class="note">Speed is a design decision, not a plugin. We remove before we optimise.</p>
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
					<h2 class="section-head__title" id="deliver-title">What is actually built.</h2>
					<p class="section-head__lead">Every item below is part of the theme you receive — not an add-on quoted later.</p>
				</div>
				
			</div>
			<div class="card-grid card-grid--3">
			<article class="card card--lift" data-reveal>
				<span class="card__icon"><?php echo b4u_icon( 'layout' ); ?></span>
				<h3 class="card__title">A custom theme</h3>
				<p class="card__body">Hand-written templates, a real design system and a page structure your team can edit without breaking layouts.</p>
				<div class="card__footer"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'custom-development' ) ); ?>">How we build<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div>
			</article>
			<article class="card card--lift" data-reveal data-reveal-delay="1">
				<span class="card__icon"><?php echo b4u_icon( 'gauge' ); ?></span>
				<h3 class="card__title">A speed budget</h3>
				<p class="card__body">110KB CSS, 12KB JS, self-hosted fonts, lazy media. Enforced during the build, measured before launch.</p>
				<div class="card__footer"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'technology' ) ); ?>">The stack<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div>
			</article>
			<article class="card card--lift" data-reveal data-reveal-delay="2">
				<span class="card__icon"><?php echo b4u_icon( 'message' ); ?></span>
				<h3 class="card__title">Two capture paths</h3>
				<p class="card__body">A validated form with a no-JavaScript fallback, plus WhatsApp with a pre-filled context line so replies start useful.</p>
				<div class="card__footer"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'whatsapp4u' ) ); ?>">WhatsApp setup<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div>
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
					<h2 id="pills-title">Nine sections, purpose-built, not a template with your logo dropped in.</h2>
					<p>The homepage pattern we ship is proven across service businesses: hero, proof, services, system, objection handling, process, plans, FAQ, closing. Each section has one job.</p>
				</div>
				<ul class="pill-row"><li>Sticky header</li><li>Mega menu</li><li>Bento services</li><li>Proof strip</li><li>Process rail</li><li>Plans</li><li>FAQ</li><li>Sticky splits</li><li>Mobile drawer</li></ul>
			</div>
	</div>
</section>

<section class="section section--navy rail-band" aria-labelledby="process-title"><span class="band-mesh" aria-hidden="true"></span>
			<div class="container">
			<div class="section-head">
				<div>
					<p class="eyebrow">Process</p>
					<h2 class="section-head__title" id="process-title">From brief to live in four to six weeks.</h2>
					<p class="section-head__lead">Copy is the long pole, so it starts in week one alongside the sitemap.</p>
				</div>
				
			</div>
			<div class="rail"><div class="rail__step"><span class="rail__num" aria-hidden="true">01</span><h3>Discovery</h3><p>Structured interview, competitor read, analytics audit and a written scope.</p></div><div class="rail__step"><span class="rail__num" aria-hidden="true">02</span><h3>Structure</h3><p>Sitemap, page-by-page action, copy drafted and approved before design.</p></div><div class="rail__step"><span class="rail__num" aria-hidden="true">03</span><h3>Design</h3><p>Two directions on the homepage only, then the full set once the direction is agreed.</p></div><div class="rail__step"><span class="rail__num" aria-hidden="true">04</span><h3>Build & launch</h3><p>Templates, QA on real devices, redirects, search console, then the switch.</p></div>
			</div>
			</div>
</section>

<section class="section section--ice" aria-labelledby="timeline-title">
	<div class="container">

			<div class="section-head">
				<div>
					<p class="eyebrow">Timeline</p>
					<h2 class="section-head__title" id="timeline-title">A typical four-week build.</h2>
					<p class="section-head__lead">Dates are agreed in writing. If we miss one, you hear it from us before you notice it.</p>
				</div>
				
			</div>
			<ol class="timeline">
				<li class="timeline__item">
					<span class="timeline__marker" aria-hidden="true"></span>
					<div>
						<h3>Week 1 — Brief and sitemap</h3>
						<p>Interview, analytics review, sitemap agreed, page owners named.</p>
					</div>
				</li>
				<li class="timeline__item">
					<span class="timeline__marker" aria-hidden="true"></span>
					<div>
						<h3>Week 2 — Copy and structure</h3>
						<p>Homepage copy approved and the remaining pages drafted.</p>
					</div>
				</li>
				<li class="timeline__item">
					<span class="timeline__marker" aria-hidden="true"></span>
					<div>
						<h3>Week 3 — Design and build</h3>
						<p>Homepage direction signed off, templates built in the open.</p>
					</div>
				</li>
				<li class="timeline__item">
					<span class="timeline__marker" aria-hidden="true"></span>
					<div>
						<h3>Week 4 — QA and launch</h3>
						<p>Real-device QA, redirects, schema, speed check, then go live.</p>
					</div>
				</li>
				<li class="timeline__item">
					<span class="timeline__marker" aria-hidden="true"></span>
					<div>
						<h3>Week 5–6 — Settle</h3>
						<p>Search console monitoring, small fixes, and a 30-day fix window.</p>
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
					<h2 class="section-head__title" id="scope-title">What is in the build, and what is not.</h2>
					<p class="section-head__lead">Written so there is no surprise line on the invoice.</p>
				</div>
				
			</div>
			<div class="table-wrap">
				<table class="table">
					<thead><tr><th scope="col">Item</th><th scope="col">In the scope</th><th scope="col">Quoted separately</th></tr></thead>
					<tbody><tr><td>Pages</td><td>Up to 10 designed pages</td><td>Additional pages, ₹4,500 each</td></tr><tr><td>Copy</td><td>Written with you, two rounds</td><td>Long-form sales pages</td></tr><tr><td>Forms</td><td>Validated + no-JS fallback</td><td>Multi-step quoting engines</td></tr><tr><td>WhatsApp</td><td>Click-to-chat, context line</td><td>Business API automation</td></tr><tr><td>SEO</td><td>Technical foundation + schema</td><td>Ongoing content</td></tr><tr><td>Hosting</td><td>Migration and setup</td><td>Hosting invoice</td></tr></tbody>
				</table>
			</div>
			<p class="section-note">Third-party costs are passed through at cost with the invoice attached. Nothing is marked up.</p>
	</div>
</section>

<section class="section section--ice" aria-labelledby="fit-title">
	<div class="container">

			<div class="section-head">
				<div>
					<p class="eyebrow">Fit</p>
					<h2 class="section-head__title" id="fit-title">Who this is for.</h2>
					<p class="section-head__lead">Best for owner-run businesses with a clear offer and a phone that gets answered.</p>
				</div>
				
			</div>
			<div class="card-grid card-grid--3">
			<article class="card card--lift" data-reveal>
				<span class="card__icon"><?php echo b4u_icon( 'users' ); ?></span>
				<h3 class="card__title">Replacing a brochure site</h3>
				<p class="card__body">You have a site that looks dated, has no enquiries, and nobody is proud of. Time to rebuild properly.</p>
				
			</article>
			<article class="card card--lift" data-reveal data-reveal-delay="1">
				<span class="card__icon"><?php echo b4u_icon( 'bolt' ); ?></span>
				<h3 class="card__title">Launching something new</h3>
				<p class="card__body">A new service line or location that needs a credible, fast, five-page presence in weeks.</p>
				
			</article>
			<article class="card card--lift" data-reveal data-reveal-delay="2">
				<span class="card__icon"><?php echo b4u_icon( 'filter' ); ?></span>
				<h3 class="card__title">Fixing a slow site</h3>
				<p class="card__body">The design is fine but the site fights the phone. Sometimes that is a rebuild, sometimes it is surgery.</p>
				
			</article>
			</div>
	</div>
</section>

<section class="section">
	<div class="container">
<div class="container--narrow">
<blockquote class="quote-block">
	<?php echo b4u_icon( 'quote', 'icon--lg' ); ?>
	<p>The new site loads before the old one finished showing the header. Enquiries come in on WhatsApp now, and the team actually replies because it is one screen.</p>
	<footer><strong>Owner</strong><span>Interiors business, Lucknow — delivered in 2024</span></footer>
</blockquote></div>
	</div>
</section>

<section class="section section--ice" aria-labelledby="faq-title">
	<div class="container">

			<div class="faq-block">
				<div class="faq-block__head">
					<p class="eyebrow">Questions</p>
					<h2 class="faq-block__title" id="faq-title">Website questions, answered plainly.</h2>
					<p class="section-head__lead">The five that come up on every first call.</p>
				</div>
				<div class="faq-list">
				<details class="faq-item">
					<summary>Can I edit the content myself?</summary>
					<div class="faq-item__body"><p>Yes. Copy lives in the templates and in the WordPress editor. You get a short walkthrough recording and a one-page guide.</p></div>
				</details>
				<details class="faq-item">
					<summary>Do you use Elementor or a page builder?</summary>
					<div class="faq-item__body"><p>No. A page builder adds weight and a maintenance dependency. Templates are hand-written so the site stays fast for years.</p></div>
				</details>
				<details class="faq-item">
					<summary>What about my existing URLs?</summary>
					<div class="faq-item__body"><p>Every old URL gets a 301 to its new equivalent. We crawl the old site before launch and check the map twice.</p></div>
				</details>
				<details class="faq-item">
					<summary>Who owns the theme?</summary>
					<div class="faq-item__body"><p>You do, on final payment. Code, access and documentation are handed over, including the deploy steps.</p></div>
				</details>
				<details class="faq-item">
					<summary>What if something breaks after launch?</summary>
					<div class="faq-item__body"><p>Thirty days of fixes are included. After that, monitoring and small changes sit in the monthly plan.</p></div>
				</details>
				</div>
			</div>
	</div>
</section>

<section class="closing" aria-labelledby="closing-title">
	<div class="closing__media" aria-hidden="true"><span class="band-mesh" aria-hidden="true"></span></div>
	<div class="container">
		<h2 id="closing-title">Ready for a site that behaves like an asset?</h2>
		<p>Send the brief or book the call. You will get a written scope with a fixed number, not a range.</p>
		<div class="closing__actions"><a class="btn btn--light" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>">Start a website<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a><a class="btn btn--outline-light" href="https://wa.me/917007607191?text=Hello%2C%20I%27d%20like%20to%20discuss%20digital%20services%20for%20my%20business." target="_blank" rel="noopener noreferrer"><?php echo b4u_icon( 'message', 'icon--xs' ); ?>WhatsApp us</a></div>
		<p class="closing__contact">support@build4u.in · +91 700 760 7191 · Kanpur, UP</p>
	</div>
</section>

</div>

<?php
get_footer();
