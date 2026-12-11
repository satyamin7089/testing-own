<?php
/**
 * Template Name: About Build4U
 *
 * About page with the team, standards and working method.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<div class="page">
<section class="page-hero" aria-labelledby="page-title">
	<div class="container">
		<nav class="breadcrumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a><span class="breadcrumbs__sep" aria-hidden="true">/</span><span aria-current="page">About</span></nav>
		<div class="page-hero__grid page-hero__grid--split">
			<div class="page-hero__copy">
				<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>About Build4U</p>
				<h1 class="page-hero__title" id="page-title">A small Kanpur team that keeps the whole stack in one place.</h1>
				<p class="page-hero__lead">We started because good businesses were paying four vendors to argue with each other. One team now owns the site, the search, the social presence, the WhatsApp channel and the reporting — and answers for all of it.</p>
				<div class="btn-row"><a class="btn btn--primary" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>">Talk to us<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a><a class="btn btn--secondary" href="<?php echo esc_url( b4u_page_url( 'work' ) ); ?>">See the work</a></div>
				
			</div>
			<aside class="page-hero__aside"><div class="hero-facts"><div class="hero-fact"><span class="hero-fact__value">2019</span><span class="hero-fact__label">Working together since</span></div><div class="hero-fact"><span class="hero-fact__value">5</span><span class="hero-fact__label">Disciplines in-house</span></div><div class="hero-fact"><span class="hero-fact__value">1</span><span class="hero-fact__label">Person to call</span></div></div></aside>
		</div>
	</div>
</section>

<section class="section section--tight" aria-label="How we work, in numbers">
	<div class="container">
		<div class="metrics"><div class="metric"><span class="metric__value">5</span><span class="metric__label">Disciplines, no subcontractors</span></div><div class="metric"><span class="metric__value">1</span><span class="metric__label">Monthly report, one format</span></div><div class="metric"><span class="metric__value">0</span><span class="metric__label">Page builders shipped</span></div><div class="metric"><span class="metric__value">30d</span><span class="metric__label">Fix window after launch</span></div></div>
	</div>
</section>

<section class="section" aria-labelledby="story-title">
	<div class="container">

			<div class="split split--7-5" data-sticky-split>
				<div class="split__col">
				<div>
					<p class="eyebrow">Why we exist</p>
					<h2 class="section-head__title" id="story-title">“The developer says ask the marketing guy” is not a business model.</h2>
					<p class="section-head__lead">Build4U began with a simple observation: the businesses that struggled were not short of effort. They were short of one accountable team. The site was one vendor, the ads another, the WhatsApp number lived on somebody's phone, and every month ended with three reports nobody could reconcile.</p>
					<ul class="check-list"><li>One team from first page to first enquiry</li><li>Written scope before a single invoice</li><li>Reporting in plain language, once a month</li></ul>
					<div class="btn-row"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'services' ) ); ?>">What we do<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div>
				</div>
				</div>
				<div class="split__col">
				<div class="panel-stack">
					<h3 class="panel-stack__title">What we believe</h3>
					<ul class="panel-list panel-list--check"><li><strong>Show the work</strong><span>Case studies with real numbers, including the ones that did not go to plan.</span></li><li><strong>Say no early</strong><span>If we are not the right fit, you hear it on the first call, not after a proposal.</span></li><li><strong>Own the outcome</strong><span>The report is measured against enquiries, not activity.</span></li><li><strong>Leave cleanly</strong><span>Everything is yours, documented, and portable to another team.</span></li></ul>
					
				</div>
				</div>
			</div>
	</div>
</section>

<section class="section section--ice" aria-labelledby="timeline-title">
	<div class="container">

			<div class="section-head">
				<div>
					<p class="eyebrow">How we got here</p>
					<h2 class="section-head__title" id="timeline-title">Six years, one direction.</h2>
					<p class="section-head__lead">No funding round, no rebrand every eighteen months. A team that grew by keeping clients.</p>
				</div>
				
			</div>
			<ol class="timeline">
				<li class="timeline__item">
					<span class="timeline__marker" aria-hidden="true"></span>
					<div>
						<h3>2019 — Two people and one client</h3>
						<p>A single website build in Kanpur, delivered in six weeks, still running today.</p>
					</div>
				</li>
				<li class="timeline__item">
					<span class="timeline__marker" aria-hidden="true"></span>
					<div>
						<h3>2021 — Search and social added</h3>
						<p>Clients kept asking who could handle visibility. We brought it in-house instead of referring it out.</p>
					</div>
				</li>
				<li class="timeline__item">
					<span class="timeline__marker" aria-hidden="true"></span>
					<div>
						<h3>2022 — The CRM problem</h3>
						<p>Every engagement hit the same wall: enquiries arriving in three places with no record. Integrations became a discipline.</p>
					</div>
				</li>
				<li class="timeline__item">
					<span class="timeline__marker" aria-hidden="true"></span>
					<div>
						<h3>2024 — Five disciplines, one plan</h3>
						<p>The current shape: website, WhatsApp, search, social, campaigns — measured on one report.</p>
					</div>
				</li>
				<li class="timeline__item">
					<span class="timeline__marker" aria-hidden="true"></span>
					<div>
						<h3>2026 — Still small on purpose</h3>
						<p>A team small enough that the person who scoped your work is the person who does it.</p>
					</div>
				</li>
			</ol>
	</div>
</section>

<section class="section" aria-labelledby="team-title">
	<div class="container">

			<div class="section-head">
				<div>
					<p class="eyebrow">The team</p>
					<h2 class="section-head__title" id="team-title">Who does what, and who you will actually speak to.</h2>
					<p class="section-head__lead">Four roles, no account manager layer. The person on the call is the person doing the work.</p>
				</div>
				
			</div>
			<div class="card-grid card-grid--3">
			<article class="card card--lift" data-reveal>
				<span class="card__icon"><?php echo b4u_icon( 'layout' ); ?></span>
				<h3 class="card__title">Design and build</h3>
				<p class="card__body">Templates, design system, performance budget and the accessibility pass. The same two people from first sketch to launch.</p>
				
			</article>
			<article class="card card--lift" data-reveal data-reveal-delay="1">
				<span class="card__icon"><?php echo b4u_icon( 'search' ); ?></span>
				<h3 class="card__title">Search and content</h3>
				<p class="card__body">Technical SEO, page plans, copy. Everything is written by someone who has spoken to your customers.</p>
				
			</article>
			<article class="card card--lift" data-reveal data-reveal-delay="2">
				<span class="card__icon"><?php echo b4u_icon( 'message' ); ?></span>
				<h3 class="card__title">WhatsApp and social</h3>
				<p class="card__body">Channel setup, calendars, replies and the SOP that keeps a team consistent after we leave.</p>
				
			</article>
			<article class="card card--lift" data-reveal data-reveal-delay="3">
				<span class="card__icon"><?php echo b4u_icon( 'database' ); ?></span>
				<h3 class="card__title">Integrations</h3>
				<p class="card__body">Data maps, endpoints and the follow-up rules that stop an enquiry from being forgotten.</p>
				
			</article>
			<article class="card card--lift" data-reveal data-reveal-delay="4">
				<span class="card__icon"><?php echo b4u_icon( 'chart' ); ?></span>
				<h3 class="card__title">Measurement</h3>
				<p class="card__body">Tracking, reporting and the monthly read that turns activity into three decisions.</p>
				
			</article>
			<article class="card card--lift" data-reveal data-reveal-delay="5">
				<span class="card__icon"><?php echo b4u_icon( 'shield' ); ?></span>
				<h3 class="card__title">Support</h3>
				<p class="card__body">Updates, monitoring and the 30-day fix window after every launch.</p>
				
			</article>
			</div>
	</div>
</section>

<section class="section section--navy pill-band-section" aria-labelledby="standards-title">
	<span class="band-mesh" aria-hidden="true"></span>
	<div class="container">
			<div class="pill-band">
				<div>
					<p class="eyebrow eyebrow--light"><span class="eyebrow__dot" aria-hidden="true"></span>How we work</p>
					<h2 id="standards-title">Small, deliberate, and uncomfortable with theatre.</h2>
					<p>These are the standards we hold ourselves to. They are also the reasons some projects do not start with us.</p>
				</div>
				<ul class="pill-row"><li>Written scope</li><li>Fixed quotes</li><li>Real-device QA</li><li>No rank promises</li><li>No cold lists</li><li>Documented handover</li><li>Monthly reporting</li><li>30-day fix window</li></ul>
			</div>
	</div>
</section>

<section class="section" aria-labelledby="expect-title">
	<div class="container">

			<div class="section-head">
				<div>
					<p class="eyebrow">Working with us</p>
					<h2 class="section-head__title" id="expect-title">What you should expect, and what we will not do.</h2>
					<p class="section-head__lead">The right-hand column is why clients stay.</p>
				</div>
				
			</div>
			<div class="table-wrap">
				<table class="table">
					<thead><tr><th scope="col">Area</th><th scope="col">What we do</th><th scope="col">What we will not do</th></tr></thead>
					<tbody><tr><td>Scope</td><td>Written, fixed price, change requests quoted</td><td>Hourly drift and surprise invoices</td></tr><tr><td>Reporting</td><td>One monthly document, three decisions</td><td>Dashboard theatre</td></tr><tr><td>SEO</td><td>Auditable work and honest timelines</td><td>Rank guarantees</td></tr><tr><td>Content</td><td>Written from interviews, approved by you</td><td>Bought lists or cold blasts</td></tr><tr><td>Handover</td><td>Docs, recording, repo access</td><td>Hostage code</td></tr></tbody>
				</table>
			</div>
			<p class="section-note">If any line here looks inconvenient for a vendor you are comparing us to, ask them about it.</p>
	</div>
</section>

<section class="section section--ice" aria-labelledby="steps-title">
	<div class="container">

			<div class="section-head">
				<div>
					<p class="eyebrow">Process</p>
					<h2 class="section-head__title" id="steps-title">From first call to launch.</h2>
					<p class="section-head__lead">The same sequence on every engagement — smaller projects simply spend less time in each step.</p>
				</div>
				
			</div>
			<div class="step-grid">
					<div class="step-card">
						<span class="step-card__num" aria-hidden="true">01</span>
						<h3>Discovery call</h3>
						<p>Twenty minutes, no deck. We ask what is leaking and what it costs.</p>
					</div>
					<div class="step-card">
						<span class="step-card__num" aria-hidden="true">02</span>
						<h3>Written read</h3>
						<p>A short document: what we would fix first, and what we would leave alone.</p>
					</div>
					<div class="step-card">
						<span class="step-card__num" aria-hidden="true">03</span>
						<h3>Scope and price</h3>
						<p>Fixed number split into one-time build and monthly work.</p>
					</div>
					<div class="step-card">
						<span class="step-card__num" aria-hidden="true">04</span>
						<h3>Delivery</h3>
						<p>Weekly visible progress, review on real devices, launch checklist signed off.</p>
					</div></div>
	</div>
</section>

<section class="section section--navy" aria-label="Client quote">
	<div class="container">
		
<blockquote class="quote-block">
	<?php echo b4u_icon( 'quote', 'icon--lg' ); ?>
	<p>They told us not to rebuild the site. That cost them money and earned them four years of our work.</p>
	<footer><strong>Director</strong><span>Manufacturing business, Kanpur — client since 2021</span></footer>
</blockquote>
	</div>
</section>

<section class="section section--ice" aria-labelledby="faq-title">
	<div class="container">

			<div class="faq-block">
				<div class="faq-block__head">
					<p class="eyebrow">Questions</p>
					<h2 class="faq-block__title" id="faq-title">About us, asked directly.</h2>
					<p class="section-head__lead">The questions that come up when a business is deciding whether to trust a small team.</p>
				</div>
				<div class="faq-list">
				<details class="faq-item">
					<summary>How big is the team?</summary>
					<div class="faq-item__body"><p>Small enough that everyone who touches your work has spoken to you. No layers, no account management handoff.</p></div>
				</details>
				<details class="faq-item">
					<summary>Do you work outside Kanpur?</summary>
					<div class="faq-item__body"><p>Yes. Most clients are across India, and the process is designed to run remotely with weekly check-ins.</p></div>
				</details>
				<details class="faq-item">
					<summary>Who owns the work?</summary>
					<div class="faq-item__body"><p>You do. Code, content, accounts and credentials, handed over with documentation.</p></div>
				</details>
				<details class="faq-item">
					<summary>Can we speak to a client?</summary>
					<div class="faq-item__body"><p>Yes, once the scope is agreed. We will not use a client's time to win a pitch before that.</p></div>
				</details>
				<details class="faq-item">
					<summary>What do you charge?</summary>
					<div class="faq-item__body"><p>Published starting points are on the pricing page. Everything is quoted in writing after a scoping call.</p></div>
				</details>
				</div>
			</div>
	</div>
</section>

<section class="closing" aria-labelledby="closing-title">
	<div class="closing__media" aria-hidden="true"><span class="band-mesh" aria-hidden="true"></span></div>
	<div class="container">
		<h2 id="closing-title">If this sounds like the team you have been looking for.</h2>
		<p>Twenty minutes on a call is enough for both sides to know. No deck, no pressure.</p>
		<div class="closing__actions"><a class="btn btn--light" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>">Book the call<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a><a class="btn btn--outline-light" href="https://wa.me/917007607191?text=Hello%2C%20I%27d%20like%20to%20discuss%20digital%20services%20for%20my%20business." target="_blank" rel="noopener noreferrer"><?php echo b4u_icon( 'message', 'icon--xs' ); ?>WhatsApp</a></div>
		<p class="closing__contact">support@build4u.in · +91 700 760 7191</p>
	</div>
</section>

</div>

<?php
get_footer();
