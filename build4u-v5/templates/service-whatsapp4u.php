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
				<p class="label">WhatsApp4U</p>
				<h1 class="page-hero__title" id="page-title">A WhatsApp channel your team can keep up with.</h1>
				<p class="page-hero__lead">Most businesses have WhatsApp and no system: five people on one number, no template, no record, no idea who replied. We set up the number, the flow and the handover so replies stay fast as volume grows.</p>
				<div class="btn-row"><a class="btn btn--primary" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>">Set up WhatsApp<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a><a class="btn btn--secondary" href="<?php echo esc_url( b4u_page_url( 'pricing' ) ); ?>">See pricing</a></div>
				<ul class="hero-meta"><li><?php echo b4u_icon( 'check', 'icon--xs' ); ?>Business profile and catalogue</li><li><?php echo b4u_icon( 'check', 'icon--xs' ); ?>Quick replies and templates</li><li><?php echo b4u_icon( 'check', 'icon--xs' ); ?>Handover from personal numbers</li></ul>
			</div>
			<aside class="page-hero__aside"><p class="panel__title">At a glance</p><div class="facts"><div class="fact"><span class="fact__value">5 min</span><span class="fact__label">Target first-reply time</span></div><div class="fact"><span class="fact__value">1</span><span class="fact__label">Number, one owner, one record</span></div><div class="fact"><span class="fact__value">0</span><span class="fact__label">Messages lost in personal phones</span></div></div></aside>
		</div>
	</div>
</section>

<section class="section section--tight" aria-label="WhatsApp4U standards">
	<div class="container">
			<p class="label">WhatsApp4U standards</p>
			<div class="stat-strip"><div class="stat"><span class="stat__value">5 min</span><span class="stat__label">First reply, business hours</span></div><div class="stat"><span class="stat__value">80%</span><span class="stat__label">Enquiries answered in-session</span></div><div class="stat"><span class="stat__value">3</span><span class="stat__label">Canned answers that cover most questions</span></div><div class="stat"><span class="stat__value">100%</span><span class="stat__label">Conversations logged</span></div></div>
	</div>
</section>

<section class="section" aria-labelledby="problem-title">
	<div class="container">

			<div class="split split--7-5" data-sticky-split>
				<div class="split__col">
				<div class="split__body">
					<p class="sec-head__index"><span>01</span>The problem</p>
					<h2 class="sec-head__title" id="problem-title">WhatsApp is your best channel and your biggest leak.</h2>
					<p class="sec-head__lead">The number lives on one person's phone. When they are on leave, enquiries wait. When somebody leaves, the history leaves with them. Nobody can tell you how many enquiries arrived last month.</p>
					<ul class="check-list"><li>One person owns the number and becomes the bottleneck</li><li>No record of what was promised to whom</li><li>Slow replies to the leads you paid for</li></ul>
					<div class="split__link"><div class="btn-row"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'pricing' ) ); ?>">What it costs<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div></div>
				</div>
				</div>
				<div class="split__col">
				<div class="panel">
					<p class="panel__title">What changes</p>
					<ul class="panel-list"><li><strong>One business number</strong><span>Verified profile, catalogue, away messages and hours.</span></li><li><strong>A reply system</strong><span>Quick replies keyed to your top questions, so nobody types the same paragraph twice.</span></li><li><strong>A shared record</strong><span>Conversations logged against the enquiry, not against a personal phone.</span></li></ul>
					<p class="note">Automation handles the first reply and the common questions; a human takes over from there.</p>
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
					<h2 class="sec-head__title" id="deliver-title">What we set up, and hand over.</h2>
					<p class="sec-head__lead">Setup is one thing; a team that uses it is another. Training is part of the scope.</p>
				</div>
				
			</div>
			<div class="plate-grid">
				<article class="plate" data-reveal>
					<div class="plate__top"><span>01</span><span class="plate__icon"><?php echo b4u_icon( 'message' ); ?></span></div>
					<h3 class="plate__title">Business profile</h3>
					<p class="plate__body">Verified number, hours, address, catalogue and a greeting that tells people what to do next.</p>
					<div class="plate__foot"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>">Talk to us<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div>
				</article>
				<article class="plate" data-reveal data-reveal-delay="1">
					<div class="plate__top"><span>02</span><span class="plate__icon"><?php echo b4u_icon( 'bolt' ); ?></span></div>
					<h3 class="plate__title">Quick replies</h3>
					<p class="plate__body">The eight questions that make up most of your inbox, answered in one tap, in your voice.</p>
					<div class="plate__foot"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'seo4u' ) ); ?>">Search side<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div>
				</article>
				<article class="plate" data-reveal data-reveal-delay="2">
					<div class="plate__top"><span>03</span><span class="plate__icon"><?php echo b4u_icon( 'database' ); ?></span></div>
					<h3 class="plate__title">Handover rules</h3>
					<p class="plate__body">Who answers what, when to escalate, what to log. Written down so it survives staff changes.</p>
					<div class="plate__foot"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'crm-integrations' ) ); ?>">Connect the record<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div>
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
					<h2 class="sec-head__title" id="pills-title">Built on the official API, not a grey-market auto-sender.</h2>
					<p class="sec-head__lead">Unofficial tools get numbers banned. Everything here runs on the WhatsApp Business Platform with templates approved the proper way.</p>
				</div>
				<div class="split__col">
					<ul class="pill-list"><li>Business profile</li><li>Catalogue</li><li>Quick replies</li><li>Away messages</li><li>Labels</li><li>Team inbox</li><li>Template messages</li><li>Opt-in records</li><li>Handover SOP</li></ul>
				</div>
			</div>
	</div>
</section>

<section class="section section--ink" aria-labelledby="process-title"><span class="grid-veil" aria-hidden="true"></span>
		<div class="container">
			<div class="sec-head">
				<div>
					<p class="sec-head__index"><span>04</span>Process</p>
					<h2 class="sec-head__title" id="process-title">Four steps to a channel that runs itself.</h2>
					<p class="sec-head__lead">Setup takes days, not months. The habit change is what we spend the time on.</p>
				</div>
				
			</div>
			<div class="step-list"><div class="step"><span class="step__num">01</span><h3 class="step__title">Audit</h3><p class="step__body">Read the last 200 conversations and list what people actually ask.</p></div><div class="step"><span class="step__num">02</span><h3 class="step__title">Configure</h3><p class="step__body">Profile, catalogue, quick replies, labels, away messages, hours.</p></div><div class="step"><span class="step__num">03</span><h3 class="step__title">Train</h3><p class="step__body">A one-hour session with whoever answers, plus a written SOP.</p></div><div class="step"><span class="step__num">04</span><h3 class="step__title">Watch</h3><p class="step__body">Two weeks of reply-time checks, then adjust templates and routing.</p></div>
			</div>
		</div>
</section>

<section class="section" aria-labelledby="timeline-title">
	<div class="container">

			<div class="sec-head">
				<div>
					<p class="sec-head__index"><span>05</span>Timeline</p>
					<h2 class="sec-head__title" id="timeline-title">Two weeks, start to steady.</h2>
					<p class="sec-head__lead">A realistic sequence including the verification wait.</p>
				</div>
				
			</div>
			<ol class="timeline"><li class="timeline__row"><span class="timeline__marker">Days 1–2</span><h3>Days 1–2 — Audit</h3><p>Conversation review, question inventory, owner named.</p></li><li class="timeline__row"><span class="timeline__marker">Days 3–5</span><h3>Days 3–5 — Setup</h3><p>Profile, catalogue, templates, quick replies configured.</p></li><li class="timeline__row"><span class="timeline__marker">Days 6–8</span><h3>Days 6–8 — Training</h3><p>Team session, SOP written, test conversations run.</p></li><li class="timeline__row"><span class="timeline__marker">Week 2</span><h3>Week 2 — Live</h3><p>Real enquiries, daily reply-time checks, adjustments.</p></li><li class="timeline__row"><span class="timeline__marker">Week 3+</span><h3>Week 3+ — Steady</h3><p>Weekly spot checks, monthly read of volume and response.</p></li>
			</ol>
	</div>
</section>

<section class="section" aria-labelledby="scope-title">
	<div class="container">

			<div class="sec-head">
				<div>
					<p class="sec-head__index"><span>06</span>Scope</p>
					<h2 class="sec-head__title" id="scope-title">Setup versus ongoing.</h2>
					<p class="sec-head__lead">The build is one-time. The conversation charges belong to Meta and are never marked up.</p>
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

<section class="section section--paper" aria-labelledby="fit-title">
	<div class="container">

			<div class="sec-head">
				<div>
					<p class="sec-head__index"><span>07</span>Fit</p>
					<h2 class="sec-head__title" id="fit-title">Who this is for.</h2>
					<p class="sec-head__lead">Best for businesses already receiving enquiries on WhatsApp and losing some of them.</p>
				</div>
				
			</div>
			<div class="plate-grid">
				<article class="plate" data-reveal>
					<div class="plate__top"><span>01</span><span class="plate__icon"><?php echo b4u_icon( 'users' ); ?></span></div>
					<h3 class="plate__title">Retail and clinic</h3>
					<p class="plate__body">High message volume, repeat questions, appointments to confirm.</p>
					
				</article>
				<article class="plate" data-reveal data-reveal-delay="1">
					<div class="plate__top"><span>02</span><span class="plate__icon"><?php echo b4u_icon( 'bolt' ); ?></span></div>
					<h3 class="plate__title">Service businesses</h3>
					<p class="plate__body">Quotes sent by message, follow-ups forgotten, no record of either.</p>
					
				</article>
				<article class="plate" data-reveal data-reveal-delay="2">
					<div class="plate__top"><span>03</span><span class="plate__icon"><?php echo b4u_icon( 'filter' ); ?></span></div>
					<h3 class="plate__title">Not for cold blasts</h3>
					<p class="plate__body">If the plan is to message purchased lists, this is the wrong team.</p>
					
				</article>
			</div>
	</div>
</section>

<section class="section section--paper" aria-label="Client quote">
	<div class="container">
			<figure class="quote-slab">
				<span class="quote-slab__mark"><?php echo b4u_icon( 'quote', 'icon--lg' ); ?></span>
				<blockquote class="quote-slab__text">We were losing enquiries simply because nobody saw them until evening. The away message and the quick replies cut our first response from hours to minutes.</blockquote>
				<figcaption class="quote-slab__meta"><strong>Founder</strong><span>Clinic, Kanpur — live since 2024</span></figcaption>
			</figure>
	</div>
</section>

<section class="section" aria-labelledby="faq-title">
	<div class="container">

			<div class="split split--5-7" data-sticky-split>
				<div class="split__col">
					<p class="sec-head__index"><span>08</span>Questions</p>
					<h2 class="sec-head__title" id="faq-title">WhatsApp questions.</h2>
					<p class="sec-head__lead">Including the ones about bans and bulk messaging.</p>
				</div>
				<div class="split__col">
					<div class="faq"><details class="faq__item"><summary>Will we lose our current number?</summary><div class="faq__body"><p>Usually the number can be migrated to the Business Platform. We check eligibility first and plan the switch so customers see no gap.</p></div></details><details class="faq__item"><summary>Can we send bulk messages?</summary><div class="faq__body"><p>You can send template messages to people who opted in. Cold lists get numbers restricted — we will not do it.</p></div></details><details class="faq__item"><summary>What does it cost?</summary><div class="faq__body"><p>A one-time setup fee, plus Meta's conversation charges which you pay directly. There is no per-message markup from us.</p></div></details><details class="faq__item"><summary>Who answers the messages?</summary><div class="faq__body"><p>Your team. We configure, train and monitor — we do not pretend to be your business.</p></div></details><details class="faq__item"><summary>Does it connect to our CRM?</summary><div class="faq__body"><p>Yes, when there is one. Otherwise conversations are logged against the enquiry record in the site's own log.</p></div></details></div>
				</div>
			</div>
	</div>
</section>

<section class="cta-slab" aria-labelledby="closing-title">
	<div class="container">
		<div class="cta-slab__inner">
			<div>
				<p class="label">Next step</p>
				<h2 id="closing-title">Stop losing the enquiries you already paid for.</h2>
				<p>Send us a screenshot of your last ten conversations and we will tell you what the flow should be.</p>
				<p class="cta-slab__contact">support@build4u.in · +91 700 760 7191 · Kanpur, UP</p>
			</div>
			<div class="cta-slab__actions"><a class="btn btn--light" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>">Set up WhatsApp<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a><a class="btn btn--outline-light" href="https://wa.me/917007607191?text=Hello%2C%20I%27d%20like%20to%20discuss%20digital%20services%20for%20my%20business." target="_blank" rel="noopener noreferrer"><?php echo b4u_icon( 'message', 'icon--xs' ); ?>WhatsApp us</a></div>
		</div>
	</div>
</section>

</div>

<?php
get_footer();
