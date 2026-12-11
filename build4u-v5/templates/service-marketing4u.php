<?php
/**
 * Template Name: Service — Marketing4U
 *
 * Marketing4U service page.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<div class="page">
<section class="page-hero" aria-labelledby="page-title">
	<div class="container">
		<nav class="breadcrumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a><span class="breadcrumbs__sep" aria-hidden="true">/</span><span aria-current="page">Marketing4U</span></nav>
		<div class="page-hero__grid page-hero__grid--split">
			<div class="page-hero__copy">
				<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>Marketing4U</p>
				<h1 class="page-hero__title" id="page-title">Campaigns measured against enquiries, not impressions.</h1>
				<p class="page-hero__lead">Email, remarketing and paid search, wired to the same enquiry record as the site and WhatsApp. You see cost per lead by source, and so do we.</p>
				<div class="btn-row"><a class="btn btn--primary" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>">Plan a campaign<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a><a class="btn btn--secondary" href="<?php echo esc_url( b4u_page_url( 'pricing' ) ); ?>">See pricing</a></div>
				<ul class="hero-meta"><li><?php echo b4u_icon( 'check', 'icon--xs' ); ?>Tracking verified before spend starts</li><li><?php echo b4u_icon( 'check', 'icon--xs' ); ?>Budget caps agreed in writing</li><li><?php echo b4u_icon( 'check', 'icon--xs' ); ?>Weekly spend check, monthly read</li></ul>
			</div>
			<aside class="page-hero__aside"><div class="hero-facts"><div class="hero-fact"><span class="hero-fact__value">1</span><span class="hero-fact__label">Source of truth for every lead</span></div><div class="hero-fact"><span class="hero-fact__value">7d</span><span class="hero-fact__label">First cost-per-lead read</span></div><div class="hero-fact"><span class="hero-fact__value">0</span><span class="hero-fact__label">Spend without an owner</span></div></div></aside>
		</div>
	</div>
</section>

<section class="section section--tight" aria-label="Marketing4U standards">
	<div class="container">
		<div class="metrics"><div class="metric"><span class="metric__value">1</span><span class="metric__label">Lead record, every source</span></div><div class="metric"><span class="metric__value">7d</span><span class="metric__label">To first cost-per-lead read</span></div><div class="metric"><span class="metric__value">100%</span><span class="metric__label">Spend attributable</span></div><div class="metric"><span class="metric__value">0</span><span class="metric__label">Unattributed black boxes</span></div></div>
	</div>
</section>

<section class="section" aria-labelledby="problem-title">
	<div class="container">

			<div class="split split--7-5" data-sticky-split>
				<div class="split__col">
				<div>
					<p class="eyebrow">The problem</p>
					<h2 class="section-head__title" id="problem-title">Most ad spend is unaccounted for within a month.</h2>
					<p class="section-head__lead">The agency reports clicks and reach. Nobody can say which campaign produced the enquiry that closed. Budgets move to whatever looked busiest, not what worked.</p>
					<ul class="check-list"><li>No link between a click and a customer</li><li>Budget decisions made on vanity metrics</li><li>Retargeting that follows people who already bought</li></ul>
					<div class="btn-row"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'pricing' ) ); ?>">What it costs<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div>
				</div>
				</div>
				<div class="split__col">
				<div class="panel-stack">
					<h3 class="panel-stack__title">What we insist on first</h3>
					<ul class="panel-list panel-list--check"><li><strong>Tracking that matches reality</strong><span>GA4, Search Console, WhatsApp source tags and server-side form events verified before a rupee is spent.</span></li><li><strong>One cost-per-lead number</strong><span>By campaign, by ad, by keyword — on the same record the sales conversation uses.</span></li><li><strong>A stop rule</strong><span>If cost per lead crosses the agreed ceiling for two weeks, spend pauses and we talk.</span></li></ul>
					<p class="note">We would rather run a small honest test than a big optimistic one.</p>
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
					<h2 class="section-head__title" id="deliver-title">What the engagement includes.</h2>
					<p class="section-head__lead">Media management, creative and measurement in one scope.</p>
				</div>
				
			</div>
			<div class="card-grid card-grid--3">
			<article class="card card--lift" data-reveal>
				<span class="card__icon"><?php echo b4u_icon( 'chart' ); ?></span>
				<h3 class="card__title">Paid search</h3>
				<p class="card__body">Intent keywords, negative lists, ad copy tested in pairs, landing pages matched to the query.</p>
				<div class="card__footer"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'seo4u' ) ); ?>">Organic side<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div>
			</article>
			<article class="card card--lift" data-reveal data-reveal-delay="1">
				<span class="card__icon"><?php echo b4u_icon( 'mail' ); ?></span>
				<h3 class="card__title">Email and remarketing</h3>
				<p class="card__body">A three-step sequence for people who almost enquired, with frequency caps that respect the audience.</p>
				<div class="card__footer"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'crm-integrations' ) ); ?>">The record<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div>
			</article>
			<article class="card card--lift" data-reveal data-reveal-delay="2">
				<span class="card__icon"><?php echo b4u_icon( 'gauge' ); ?></span>
				<h3 class="card__title">Measurement</h3>
				<p class="card__body">Events, UTM discipline and a monthly report that reconciles spend against enquiries.</p>
				<div class="card__footer"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'technology' ) ); ?>">The stack<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div>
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
					<h2 id="pills-title">Campaign types we run, and the ones we refuse.</h2>
					<p>Refusals protect your brand and your budget more than any optimisation does.</p>
				</div>
				<ul class="pill-row"><li>Search ads</li><li>Remarketing</li><li>Email sequences</li><li>Landing pages</li><li>WhatsApp click ads</li><li>Budget caps</li><li>A/B tests</li><li>No cold blasts</li><li>No bought lists</li></ul>
			</div>
	</div>
</section>

<section class="section section--navy rail-band" aria-labelledby="process-title"><span class="band-mesh" aria-hidden="true"></span>
			<div class="container">
			<div class="section-head">
				<div>
					<p class="eyebrow">Process</p>
					<h2 class="section-head__title" id="process-title">A month of Marketing4U.</h2>
					<p class="section-head__lead">Weekly checks, monthly decisions, no surprises at the end of the quarter.</p>
				</div>
				
			</div>
			<div class="rail"><div class="rail__step"><span class="rail__num" aria-hidden="true">01</span><h3>Verify</h3><p>Tracking, tags and landing pages checked before anything goes live.</p></div><div class="rail__step"><span class="rail__num" aria-hidden="true">02</span><h3>Launch</h3><p>Small budget, two ad variants, one landing page per intent.</p></div><div class="rail__step"><span class="rail__num" aria-hidden="true">03</span><h3>Optimise</h3><p>Weekly: pause what fails, shift budget to what produces enquiries.</p></div><div class="rail__step"><span class="rail__num" aria-hidden="true">04</span><h3>Report</h3><p>Spend, leads, cost per lead and the next month's plan.</p></div>
			</div>
			</div>
</section>

<section class="section section--ice" aria-labelledby="timeline-title">
	<div class="container">

			<div class="section-head">
				<div>
					<p class="eyebrow">Timeline</p>
					<h2 class="section-head__title" id="timeline-title">The first six weeks.</h2>
					<p class="section-head__lead">A realistic ramp that protects the budget while the data is thin.</p>
				</div>
				
			</div>
			<ol class="timeline">
				<li class="timeline__item">
					<span class="timeline__marker" aria-hidden="true"></span>
					<div>
						<h3>Week 1 — Setup</h3>
						<p>Tracking verified, audiences built, landing pages checked.</p>
					</div>
				</li>
				<li class="timeline__item">
					<span class="timeline__marker" aria-hidden="true"></span>
					<div>
						<h3>Week 2 — Small test</h3>
						<p>Limited spend, two variants, daily checks.</p>
					</div>
				</li>
				<li class="timeline__item">
					<span class="timeline__marker" aria-hidden="true"></span>
					<div>
						<h3>Weeks 3–4 — Read</h3>
						<p>Cost per lead, quality of lead, and a decision on scaling.</p>
					</div>
				</li>
				<li class="timeline__item">
					<span class="timeline__marker" aria-hidden="true"></span>
					<div>
						<h3>Week 5 — Scale</h3>
						<p>Budget increases only where cost per lead holds.</p>
					</div>
				</li>
				<li class="timeline__item">
					<span class="timeline__marker" aria-hidden="true"></span>
					<div>
						<h3>Week 6 — Systemise</h3>
						<p>Email and remarketing switched on for the audience that did not convert.</p>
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
					<h2 class="section-head__title" id="scope-title">Media, fees and what you pay for.</h2>
					<p class="section-head__lead">Ad spend is billed by the platforms. Our fee is separate and published.</p>
				</div>
				
			</div>
			<div class="table-wrap">
				<table class="table">
					<thead><tr><th scope="col">Item</th><th scope="col">In the scope</th><th scope="col">Quoted separately</th></tr></thead>
					<tbody><tr><td>Ad spend</td><td>Paid to Google / Meta</td><td>Never marked up</td></tr><tr><td>Management</td><td>Monthly fee</td><td>Percentage of spend</td></tr><tr><td>Landing pages</td><td>One per campaign</td><td>Extra pages</td></tr><tr><td>Email</td><td>Three-step sequence</td><td>Full lifecycle programme</td></tr><tr><td>Creative</td><td>Static + short video</td><td>Production shoots</td></tr></tbody>
				</table>
			</div>
			<p class="section-note">You keep the ad accounts. If we part ways, history, audiences and pixels stay yours.</p>
	</div>
</section>

<section class="section section--ice" aria-labelledby="fit-title">
	<div class="container">

			<div class="section-head">
				<div>
					<p class="eyebrow">Fit</p>
					<h2 class="section-head__title" id="fit-title">Who this is for.</h2>
					<p class="section-head__lead">Best for businesses with a proven offer and a way to answer the phone.</p>
				</div>
				
			</div>
			<div class="card-grid card-grid--3">
			<article class="card card--lift" data-reveal>
				<span class="card__icon"><?php echo b4u_icon( 'users' ); ?></span>
				<h3 class="card__title">Demand exists</h3>
				<p class="card__body">People already search for what you sell; the site just is not capturing them.</p>
				
			</article>
			<article class="card card--lift" data-reveal data-reveal-delay="1">
				<span class="card__icon"><?php echo b4u_icon( 'bolt' ); ?></span>
				<h3 class="card__title">A clear offer</h3>
				<p class="card__body">One service, one price band, one promise — campaigns work best when the offer is unambiguous.</p>
				
			</article>
			<article class="card card--lift" data-reveal data-reveal-delay="2">
				<span class="card__icon"><?php echo b4u_icon( 'filter' ); ?></span>
				<h3 class="card__title">Not for cold lists</h3>
				<p class="card__body">If the plan needs purchased contact lists, we will decline the work.</p>
				
			</article>
			</div>
	</div>
</section>

<section class="section">
	<div class="container">
<div class="container--narrow">
<blockquote class="quote-block">
	<?php echo b4u_icon( 'quote', 'icon--lg' ); ?>
	<p>For the first time we could say which campaign paid for itself. Two we thought were working were quietly losing money.</p>
	<footer><strong>Managing partner</strong><span>Education consultancy, Lucknow — 2024</span></footer>
</blockquote></div>
	</div>
</section>

<section class="section section--ice" aria-labelledby="faq-title">
	<div class="container">

			<div class="faq-block">
				<div class="faq-block__head">
					<p class="eyebrow">Questions</p>
					<h2 class="faq-block__title" id="faq-title">Campaign questions.</h2>
					<p class="section-head__lead">Straight answers about budgets, tracking and ownership.</p>
				</div>
				<div class="faq-list">
				<details class="faq-item">
					<summary>What budget do we need?</summary>
					<div class="faq-item__body"><p>Enough to gather data: usually ₹30,000–₹50,000 a month in media for a local service business. Below that, results take too long to read.</p></div>
				</details>
				<details class="faq-item">
					<summary>Do you mark up ad spend?</summary>
					<div class="faq-item__body"><p>Never. You pay the platform directly and we show the invoice.</p></div>
				</details>
				<details class="faq-item">
					<summary>Who owns the accounts?</summary>
					<div class="faq-item__body"><p>You do. We work inside your Google and Meta accounts and hand back full access at any point.</p></div>
				</details>
				<details class="faq-item">
					<summary>How fast do leads arrive?</summary>
					<div class="faq-item__body"><p>With verified tracking, the first read is inside a week. Reliable cost per lead usually takes three to four weeks.</p></div>
				</details>
				<details class="faq-item">
					<summary>What if it does not work?</summary>
					<div class="faq-item__body"><p>We stop the spend and say so. A campaign that cannot beat its ceiling is a bad campaign, not a reason for another month's fee.</p></div>
				</details>
				</div>
			</div>
	</div>
</section>

<section class="closing" aria-labelledby="closing-title">
	<div class="closing__media" aria-hidden="true"><span class="band-mesh" aria-hidden="true"></span></div>
	<div class="container">
		<h2 id="closing-title">Find out what a lead actually costs you.</h2>
		<p>Bring your last three months of spend and we will show you where the money went — free, in 20 minutes.</p>
		<div class="closing__actions"><a class="btn btn--light" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>">Plan a campaign<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a><a class="btn btn--outline-light" href="https://wa.me/917007607191?text=Hello%2C%20I%27d%20like%20to%20discuss%20digital%20services%20for%20my%20business." target="_blank" rel="noopener noreferrer"><?php echo b4u_icon( 'message', 'icon--xs' ); ?>WhatsApp us</a></div>
		<p class="closing__contact">support@build4u.in · +91 700 760 7191 · Kanpur, UP</p>
	</div>
</section>

</div>

<?php
get_footer();
