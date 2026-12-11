<?php
/**
 * Template Name: Service — WhatsApp4U
 *
 * WhatsApp4U service page.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<div class="page">
<section class="page-hero" aria-labelledby="page-title">
	<div class="container">
		<nav class="breadcrumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a><span class="breadcrumbs__sep" aria-hidden="true">/</span><span aria-current="page">WhatsApp4U</span></nav>
		<div class="page-hero__grid page-hero__grid--split">
			<div class="page-hero__copy">
				<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>WhatsApp4U</p>
				<h1 class="page-hero__title" id="page-title">A WhatsApp channel your team can keep up with.</h1>
				<p class="page-hero__lead">Most businesses have WhatsApp and no system: five people on one number, no template, no record, no idea who replied. We set up the number, the flow and the handover so replies stay fast as volume grows.</p>
				<div class="btn-row"><a class="btn btn--primary" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>">Set up WhatsApp<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a><a class="btn btn--secondary" href="<?php echo esc_url( b4u_page_url( 'pricing' ) ); ?>">See pricing</a></div>
				<ul class="hero-meta"><li><?php echo b4u_icon( 'check', 'icon--xs' ); ?>Business profile and catalogue</li><li><?php echo b4u_icon( 'check', 'icon--xs' ); ?>Quick replies and templates</li><li><?php echo b4u_icon( 'check', 'icon--xs' ); ?>Handover from personal numbers</li></ul>
			</div>
			<aside class="page-hero__aside"><div class="hero-facts"><div class="hero-fact"><span class="hero-fact__value">5 min</span><span class="hero-fact__label">Target first-reply time</span></div><div class="hero-fact"><span class="hero-fact__value">1</span><span class="hero-fact__label">Number, one owner, one record</span></div><div class="hero-fact"><span class="hero-fact__value">0</span><span class="hero-fact__label">Messages lost in personal phones</span></div></div></aside>
		</div>
	</div>
</section>

<section class="section section--tight" aria-label="WhatsApp4U standards">
	<div class="container">
		<div class="metrics"><div class="metric"><span class="metric__value">5 min</span><span class="metric__label">First reply, business hours</span></div><div class="metric"><span class="metric__value">80%</span><span class="metric__label">Enquiries answered in-session</span></div><div class="metric"><span class="metric__value">3</span><span class="metric__label">Canned answers that cover most questions</span></div><div class="metric"><span class="metric__value">100%</span><span class="metric__label">Conversations logged</span></div></div>
	</div>
</section>

<section class="section" aria-labelledby="problem-title">
	<div class="container">

			<div class="split split--7-5" data-sticky-split>
				<div class="split__col">
				<div>
					<p class="eyebrow">The problem</p>
					<h2 class="section-head__title" id="problem-title">WhatsApp is your best channel and your biggest leak.</h2>
					<p class="section-head__lead">The number lives on one person's phone. When they are on leave, enquiries wait. When somebody leaves, the history leaves with them. Nobody can tell you how many enquiries arrived last month.</p>
					<ul class="check-list"><li>One person owns the number and becomes the bottleneck</li><li>No record of what was promised to whom</li><li>Slow replies to the leads you paid for</li></ul>
					<div class="btn-row"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'pricing' ) ); ?>">What it costs<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div>
				</div>
				</div>
				<div class="split__col">
				<div class="panel-stack">
					<h3 class="panel-stack__title">What changes</h3>
					<ul class="panel-list panel-list--check"><li><strong>One business number</strong><span>Verified profile, catalogue, away messages and hours.</span></li><li><strong>A reply system</strong><span>Quick replies keyed to your top questions, so nobody types the same paragraph twice.</span></li><li><strong>A shared record</strong><span>Conversations logged against the enquiry, not against a personal phone.</span></li></ul>
					<p class="note">Automation handles the first reply and the common questions; a human takes over from there.</p>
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
					<h2 class="section-head__title" id="deliver-title">What we set up, and hand over.</h2>
					<p class="section-head__lead">Setup is one thing; a team that uses it is another. Training is part of the scope.</p>
				</div>
				
			</div>
			<div class="card-grid card-grid--3">
			<article class="card card--lift" data-reveal>
				<span class="card__icon"><?php echo b4u_icon( 'message' ); ?></span>
				<h3 class="card__title">Business profile</h3>
				<p class="card__body">Verified number, hours, address, catalogue and a greeting that tells people what to do next.</p>
				<div class="card__footer"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>">Talk to us<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div>
			</article>
			<article class="card card--lift" data-reveal data-reveal-delay="1">
				<span class="card__icon"><?php echo b4u_icon( 'bolt' ); ?></span>
				<h3 class="card__title">Quick replies</h3>
				<p class="card__body">The eight questions that make up most of your inbox, answered in one tap, in your voice.</p>
				<div class="card__footer"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'seo4u' ) ); ?>">Search side<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div>
			</article>
			<article class="card card--lift" data-reveal data-reveal-delay="2">
				<span class="card__icon"><?php echo b4u_icon( 'database' ); ?></span>
				<h3 class="card__title">Handover rules</h3>
				<p class="card__body">Who answers what, when to escalate, what to log. Written down so it survives staff changes.</p>
				<div class="card__footer"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'crm-integrations' ) ); ?>">Connect the record<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div>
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
					<h2 id="pills-title">Built on the official API, not a grey-market auto-sender.</h2>
					<p>Unofficial tools get numbers banned. Everything here runs on the WhatsApp Business Platform with templates approved the proper way.</p>
				</div>
				<ul class="pill-row"><li>Business profile</li><li>Catalogue</li><li>Quick replies</li><li>Away messages</li><li>Labels</li><li>Team inbox</li><li>Template messages</li><li>Opt-in records</li><li>Handover SOP</li></ul>
			</div>
	</div>
</section>

<section class="section section--navy rail-band" aria-labelledby="process-title"><span class="band-mesh" aria-hidden="true"></span>
			<div class="container">
			<div class="section-head">
				<div>
					<p class="eyebrow">Process</p>
					<h2 class="section-head__title" id="process-title">Four steps to a channel that runs itself.</h2>
					<p class="section-head__lead">Setup takes days, not months. The habit change is what we spend the time on.</p>
				</div>
				
			</div>
			<div class="rail"><div class="rail__step"><span class="rail__num" aria-hidden="true">01</span><h3>Audit</h3><p>Read the last 200 conversations and list what people actually ask.</p></div><div class="rail__step"><span class="rail__num" aria-hidden="true">02</span><h3>Configure</h3><p>Profile, catalogue, quick replies, labels, away messages, hours.</p></div><div class="rail__step"><span class="rail__num" aria-hidden="true">03</span><h3>Train</h3><p>A one-hour session with whoever answers, plus a written SOP.</p></div><div class="rail__step"><span class="rail__num" aria-hidden="true">04</span><h3>Watch</h3><p>Two weeks of reply-time checks, then adjust templates and routing.</p></div>
			</div>
			</div>
</section>

<section class="section section--ice" aria-labelledby="timeline-title">
	<div class="container">

			<div class="section-head">
				<div>
					<p class="eyebrow">Timeline</p>
					<h2 class="section-head__title" id="timeline-title">Two weeks, start to steady.</h2>
					<p class="section-head__lead">A realistic sequence including the verification wait.</p>
				</div>
				
			</div>
			<ol class="timeline">
				<li class="timeline__item">
					<span class="timeline__marker" aria-hidden="true"></span>
					<div>
						<h3>Days 1–2 — Audit</h3>
						<p>Conversation review, question inventory, owner named.</p>
					</div>
				</li>
				<li class="timeline__item">
					<span class="timeline__marker" aria-hidden="true"></span>
					<div>
						<h3>Days 3–5 — Setup</h3>
						<p>Profile, catalogue, templates, quick replies configured.</p>
					</div>
				</li>
				<li class="timeline__item">
					<span class="timeline__marker" aria-hidden="true"></span>
					<div>
						<h3>Days 6–8 — Training</h3>
						<p>Team session, SOP written, test conversations run.</p>
					</div>
				</li>
				<li class="timeline__item">
					<span class="timeline__marker" aria-hidden="true"></span>
					<div>
						<h3>Week 2 — Live</h3>
						<p>Real enquiries, daily reply-time checks, adjustments.</p>
					</div>
				</li>
				<li class="timeline__item">
					<span class="timeline__marker" aria-hidden="true"></span>
					<div>
						<h3>Week 3+ — Steady</h3>
						<p>Weekly spot checks, monthly read of volume and response.</p>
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
					<h2 class="section-head__title" id="scope-title">Setup versus ongoing.</h2>
					<p class="section-head__lead">The build is one-time. The conversation charges belong to Meta and are never marked up.</p>
				</div>
				
			</div>
			<div class="table-wrap">
				<table class="table">
					<thead><tr><th scope="col">Item</th><th scope="col">In the scope</th><th scope="col">Quoted separately</th></tr></thead>
					<tbody><tr><td>Profile & catalogue</td><td>Included</td><td>Product photography</td></tr><tr><td>Quick replies</td><td>Up to 12</td><td>Additional flows</td></tr><tr><td>Team inbox</td><td>Configured</td><td>Per-seat software fees</td></tr><tr><td>Templates</td><td>3 approved</td><td>Bulk campaign templates</td></tr><tr><td>Training</td><td>One session + SOP</td><td>Quarterly refreshers</td></tr><tr><td>Conversation fees</td><td>Passed through at cost</td><td>—</td></tr></tbody>
				</table>
			</div>
			<p class="section-note">WhatsApp conversation charges are billed by Meta. We show you the rate card before you commit to a campaign.</p>
	</div>
</section>

<section class="section section--ice" aria-labelledby="fit-title">
	<div class="container">

			<div class="section-head">
				<div>
					<p class="eyebrow">Fit</p>
					<h2 class="section-head__title" id="fit-title">Who this is for.</h2>
					<p class="section-head__lead">Best for businesses already receiving enquiries on WhatsApp and losing some of them.</p>
				</div>
				
			</div>
			<div class="card-grid card-grid--3">
			<article class="card card--lift" data-reveal>
				<span class="card__icon"><?php echo b4u_icon( 'users' ); ?></span>
				<h3 class="card__title">Retail and clinic</h3>
				<p class="card__body">High message volume, repeat questions, appointments to confirm.</p>
				
			</article>
			<article class="card card--lift" data-reveal data-reveal-delay="1">
				<span class="card__icon"><?php echo b4u_icon( 'bolt' ); ?></span>
				<h3 class="card__title">Service businesses</h3>
				<p class="card__body">Quotes sent by message, follow-ups forgotten, no record of either.</p>
				
			</article>
			<article class="card card--lift" data-reveal data-reveal-delay="2">
				<span class="card__icon"><?php echo b4u_icon( 'filter' ); ?></span>
				<h3 class="card__title">Not for cold blasts</h3>
				<p class="card__body">If the plan is to message purchased lists, this is the wrong team.</p>
				
			</article>
			</div>
	</div>
</section>

<section class="section">
	<div class="container">
<div class="container--narrow">
<blockquote class="quote-block">
	<?php echo b4u_icon( 'quote', 'icon--lg' ); ?>
	<p>We were losing enquiries simply because nobody saw them until evening. The away message and the quick replies cut our first response from hours to minutes.</p>
	<footer><strong>Founder</strong><span>Clinic, Kanpur — live since 2024</span></footer>
</blockquote></div>
	</div>
</section>

<section class="section section--ice" aria-labelledby="faq-title">
	<div class="container">

			<div class="faq-block">
				<div class="faq-block__head">
					<p class="eyebrow">Questions</p>
					<h2 class="faq-block__title" id="faq-title">WhatsApp questions.</h2>
					<p class="section-head__lead">Including the ones about bans and bulk messaging.</p>
				</div>
				<div class="faq-list">
				<details class="faq-item">
					<summary>Will we lose our current number?</summary>
					<div class="faq-item__body"><p>Usually the number can be migrated to the Business Platform. We check eligibility first and plan the switch so customers see no gap.</p></div>
				</details>
				<details class="faq-item">
					<summary>Can we send bulk messages?</summary>
					<div class="faq-item__body"><p>You can send template messages to people who opted in. Cold lists get numbers restricted — we will not do it.</p></div>
				</details>
				<details class="faq-item">
					<summary>What does it cost?</summary>
					<div class="faq-item__body"><p>A one-time setup fee, plus Meta's conversation charges which you pay directly. There is no per-message markup from us.</p></div>
				</details>
				<details class="faq-item">
					<summary>Who answers the messages?</summary>
					<div class="faq-item__body"><p>Your team. We configure, train and monitor — we do not pretend to be your business.</p></div>
				</details>
				<details class="faq-item">
					<summary>Does it connect to our CRM?</summary>
					<div class="faq-item__body"><p>Yes, when there is one. Otherwise conversations are logged against the enquiry record in the site's own log.</p></div>
				</details>
				</div>
			</div>
	</div>
</section>

<section class="closing" aria-labelledby="closing-title">
	<div class="closing__media" aria-hidden="true"><span class="band-mesh" aria-hidden="true"></span></div>
	<div class="container">
		<h2 id="closing-title">Stop losing the enquiries you already paid for.</h2>
		<p>Send us a screenshot of your last ten conversations and we will tell you what the flow should be.</p>
		<div class="closing__actions"><a class="btn btn--light" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>">Set up WhatsApp<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a><a class="btn btn--outline-light" href="https://wa.me/917007607191?text=Hello%2C%20I%27d%20like%20to%20discuss%20digital%20services%20for%20my%20business." target="_blank" rel="noopener noreferrer"><?php echo b4u_icon( 'message', 'icon--xs' ); ?>WhatsApp us</a></div>
		<p class="closing__contact">support@build4u.in · +91 700 760 7191 · Kanpur, UP</p>
	</div>
</section>

</div>

<?php
get_footer();
