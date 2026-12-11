<?php
/**
 * Template Name: CRM & Integrations
 *
 * CRM & Integrations page — the service is sold here; no CRM is connected to this site.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<div class="page">
<section class="page-hero" aria-labelledby="page-title">
	<div class="container">
		<nav class="breadcrumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a><span class="breadcrumbs__sep" aria-hidden="true">/</span><span aria-current="page">CRM & Integrations</span></nav>
		<div class="page-hero__grid page-hero__grid--split">
			<div class="page-hero__copy">
				<p class="label">CRM & Integrations</p>
				<h1 class="page-hero__title" id="page-title">Make the tools you already pay for talk to each other.</h1>
				<p class="page-hero__lead">A website, a WhatsApp number, a spreadsheet and a CRM that each know half the story. We connect them so every enquiry has one record, one owner and one next step — without replacing software that already works.</p>
				<div class="btn-row"><a class="btn btn--primary" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>">Map the integration<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a><a class="btn btn--secondary" href="<?php echo esc_url( b4u_page_url( 'pricing' ) ); ?>">See pricing</a></div>
				<ul class="hero-meta"><li><?php echo b4u_icon( 'check', 'icon--xs' ); ?>We audit before we integrate</li><li><?php echo b4u_icon( 'check', 'icon--xs' ); ?>No rip-and-replace proposals</li><li><?php echo b4u_icon( 'check', 'icon--xs' ); ?>Every mapping documented and handed over</li></ul>
			</div>
			<aside class="page-hero__aside"><p class="panel__title">At a glance</p><div class="facts"><div class="fact"><span class="fact__value">1</span><span class="fact__label">Record per enquiry</span></div><div class="fact"><span class="fact__value">0</span><span class="fact__label">Tools replaced unnecessarily</span></div><div class="fact"><span class="fact__value">100%</span><span class="fact__label">Follow-ups with an owner</span></div></div></aside>
		</div>
	</div>
</section>

<section class="section section--tight" aria-label="CRM & Integrations standards">
	<div class="container">
			<p class="label">CRM & Integrations standards</p>
			<div class="stat-strip"><div class="stat"><span class="stat__value">1</span><span class="stat__label">Enquiry, one record</span></div><div class="stat"><span class="stat__value">4</span><span class="stat__label">Systems we routinely connect</span></div><div class="stat"><span class="stat__value">0</span><span class="stat__label">Data entered twice</span></div><div class="stat"><span class="stat__value">48h</span><span class="stat__label">To a first data map</span></div></div>
	</div>
</section>

<section class="section" aria-labelledby="problem-title">
	<div class="container">

			<div class="split split--7-5" data-sticky-split>
				<div class="split__col">
				<div class="split__body">
					<p class="sec-head__index"><span>01</span>The problem</p>
					<h2 class="sec-head__title" id="problem-title">The gap is not software. It is the space between software.</h2>
					<p class="sec-head__lead">The form emails a person. The WhatsApp thread lives on a phone. The CRM has three fields nobody fills in. The follow-up depends on somebody remembering — and when they are on leave, it does not happen.</p>
					<ul class="check-list"><li>The same enquiry typed into two places, or neither</li><li>No single answer to “who is following this up?”</li><li>Reporting assembled by hand at month end</li></ul>
					<div class="split__link"><div class="btn-row"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'pricing' ) ); ?>">What it costs<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div></div>
				</div>
				</div>
				<div class="split__col">
				<div class="panel">
					<p class="panel__title">What a connected setup gives you</p>
					<ul class="panel-list"><li><strong>One record</strong><span>Source, service interest, budget band, owner and next action in one place.</span></li><li><strong>One owner</strong><span>Every enquiry has a name against it and a date for the next contact.</span></li><li><strong>One report</strong><span>Enquiries by source, response time and conversion — without a spreadsheet.</span></li></ul>
					<p class="note">If the honest answer is “you do not need a CRM yet”, we say that instead of selling a migration.</p>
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
					<h2 class="sec-head__title" id="deliver-title">How the connection is built.</h2>
					<p class="sec-head__lead">Each mapping is written down, tested with real enquiries, and documented for whoever maintains it later.</p>
				</div>
				
			</div>
			<div class="plate-grid">
				<article class="plate" data-reveal>
					<div class="plate__top"><span>01</span><span class="plate__icon"><?php echo b4u_icon( 'database' ); ?></span></div>
					<h3 class="plate__title">Data map</h3>
					<p class="plate__body">Every field, where it is created, where it is copied and which system wins when they disagree.</p>
					<div class="plate__foot"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'technology' ) ); ?>">The stack<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div>
				</article>
				<article class="plate" data-reveal data-reveal-delay="1">
					<div class="plate__top"><span>02</span><span class="plate__icon"><?php echo b4u_icon( 'puzzle' ); ?></span></div>
					<h3 class="plate__title">Integration layer</h3>
					<p class="plate__body">First-party PHP endpoints and webhooks in the theme — no connector plugin with its own update risk.</p>
					<div class="plate__foot"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'custom-development' ) ); ?>">How we build<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div>
				</article>
				<article class="plate" data-reveal data-reveal-delay="2">
					<div class="plate__top"><span>03</span><span class="plate__icon"><?php echo b4u_icon( 'refresh' ); ?></span></div>
					<h3 class="plate__title">Follow-up rules</h3>
					<p class="plate__body">Response-time targets, escalation paths and a weekly review that takes ten minutes.</p>
					<div class="plate__foot"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'whatsapp4u' ) ); ?>">WhatsApp side<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div>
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
					<h2 class="sec-head__title" id="pills-title">The four systems most Indian SMEs already have.</h2>
					<p class="sec-head__lead">You rarely need new software. You need the four pieces below joined up, with one of them declared the source of truth.</p>
				</div>
				<div class="split__col">
					<ul class="pill-list"><li>Website forms</li><li>WhatsApp Business</li><li>Google Sheets</li><li>CRM (Zoho, HubSpot, custom)</li><li>Email inbox</li><li>Payment links</li><li>Analytics</li><li>Phone notes</li><li>Follow-up rules</li></ul>
				</div>
			</div>
	</div>
</section>

<section class="section section--ink" aria-labelledby="process-title"><span class="grid-veil" aria-hidden="true"></span>
		<div class="container">
			<div class="sec-head">
				<div>
					<p class="sec-head__index"><span>04</span>Process</p>
					<h2 class="sec-head__title" id="process-title">Four steps to one source of truth.</h2>
					<p class="sec-head__lead">The audit usually reveals that two of the four systems can be retired.</p>
				</div>
				
			</div>
			<div class="step-list"><div class="step"><span class="step__num">01</span><h3 class="step__title">Audit</h3><p class="step__body">What exists, what is used, what people actually trust — asked of the people who use it.</p></div><div class="step"><span class="step__num">02</span><h3 class="step__title">Design</h3><p class="step__body">Choose the source of truth, define the fields, agree who owns the follow-up.</p></div><div class="step"><span class="step__num">03</span><h3 class="step__title">Build</h3><p class="step__body">Endpoints, webhooks and mappings, tested with real enquiries, not a demo record.</p></div><div class="step"><span class="step__num">04</span><h3 class="step__title">Handover</h3><p class="step__body">Documentation, a walkthrough recording and two weeks of monitoring.</p></div>
			</div>
		</div>
</section>

<section class="section" aria-labelledby="timeline-title">
	<div class="container">

			<div class="sec-head">
				<div>
					<p class="sec-head__index"><span>05</span>Timeline</p>
					<h2 class="sec-head__title" id="timeline-title">A typical four-week integration.</h2>
					<p class="sec-head__lead">Deliberately slow at the start: a wrong data map is worse than no integration.</p>
				</div>
				
			</div>
			<ol class="timeline"><li class="timeline__row"><span class="timeline__marker">Week 1</span><h3>Week 1 — Audit</h3><p>Systems, fields, volumes and the actual follow-up process.</p></li><li class="timeline__row"><span class="timeline__marker">Week 2</span><h3>Week 2 — Design</h3><p>Source of truth, field map, ownership rules agreed in writing.</p></li><li class="timeline__row"><span class="timeline__marker">Week 3</span><h3>Week 3 — Build</h3><p>Endpoints and mappings, tested against live enquiries.</p></li><li class="timeline__row"><span class="timeline__marker">Week 4</span><h3>Week 4 — Handover</h3><p>Docs, recording, monitoring, and retirement of the duplicate sheet.</p></li>
			</ol>
	</div>
</section>

<section class="section" aria-labelledby="scope-title">
	<div class="container">

			<div class="sec-head">
				<div>
					<p class="sec-head__index"><span>06</span>Scope</p>
					<h2 class="sec-head__title" id="scope-title">What we connect, what we do not.</h2>
					<p class="sec-head__lead">Scope is explicit so nobody expects a migration in week five.</p>
				</div>
				
			</div>
			<div class="table-wrap">
				<table class="table">
					<thead><tr><th scope="col">Item</th><th scope="col">In the scope</th><th scope="col">Quoted separately</th></tr></thead>
					<tbody><tr><td>Form → CRM</td><td>Included</td><td>Custom scoring models</td></tr><tr><td>WhatsApp → record</td><td>Included</td><td>Full inbox replacement</td></tr><tr><td>Sheets → CRM</td><td>One-way sync</td><td>Bi-directional sync</td></tr><tr><td>Reporting</td><td>Enquiry and response report</td><td>Data warehouse</td></tr><tr><td>Legacy cleanup</td><td>Two systems retired</td><td>Full data migration</td></tr></tbody>
				</table>
			</div>
			<p class="section-note">We happily integrate a CRM we did not choose. What we will not do is bolt a connector plugin onto a site and call it an integration.</p>
	</div>
</section>

<section class="section section--paper" aria-labelledby="fit-title">
	<div class="container">

			<div class="sec-head">
				<div>
					<p class="sec-head__index"><span>07</span>Fit</p>
					<h2 class="sec-head__title" id="fit-title">Who this is for.</h2>
					<p class="sec-head__lead">Best for teams where enquiries arrive in more than one place.</p>
				</div>
				
			</div>
			<div class="plate-grid">
				<article class="plate" data-reveal>
					<div class="plate__top"><span>01</span><span class="plate__icon"><?php echo b4u_icon( 'users' ); ?></span></div>
					<h3 class="plate__title">Two or more channels</h3>
					<p class="plate__body">Phone, WhatsApp, form and walk-in — and no single place that sees all four.</p>
					
				</article>
				<article class="plate" data-reveal data-reveal-delay="1">
					<div class="plate__top"><span>02</span><span class="plate__icon"><?php echo b4u_icon( 'database' ); ?></span></div>
					<h3 class="plate__title">A CRM nobody trusts</h3>
					<p class="plate__body">It exists, it is half-filled, and the team keeps a parallel sheet.</p>
					
				</article>
				<article class="plate" data-reveal data-reveal-delay="2">
					<div class="plate__top"><span>03</span><span class="plate__icon"><?php echo b4u_icon( 'filter' ); ?></span></div>
					<h3 class="plate__title">Not for a replacement project</h3>
					<p class="plate__body">If the real need is a new CRM, that is a software decision before an integration one.</p>
					
				</article>
			</div>
	</div>
</section>

<section class="section section--paper" aria-label="Client quote">
	<div class="container">
			<figure class="quote-slab">
				<span class="quote-slab__mark"><?php echo b4u_icon( 'quote', 'icon--lg' ); ?></span>
				<blockquote class="quote-slab__text">We did not buy new software. We connected the four things we already had and the follow-up stopped being a memory test.</blockquote>
				<figcaption class="quote-slab__meta"><strong>Business head</strong><span>Equipment dealer, Kanpur — 2024</span></figcaption>
			</figure>
	</div>
</section>

<section class="section" aria-labelledby="faq-title">
	<div class="container">

			<div class="split split--5-7" data-sticky-split>
				<div class="split__col">
					<p class="sec-head__index"><span>08</span>Questions</p>
					<h2 class="sec-head__title" id="faq-title">Integration questions.</h2>
					<p class="sec-head__lead">Practical answers about data, ownership and lock-in.</p>
				</div>
				<div class="split__col">
					<div class="faq"><details class="faq__item"><summary>Do we need a CRM before we can integrate?</summary><div class="faq__body"><p>No. Many businesses start with the site plus WhatsApp and a shared inbox. The record can live in the theme until a CRM is justified.</p></div></details><details class="faq__item"><summary>Which CRMs do you work with?</summary><div class="faq__body"><p>Zoho, HubSpot, Pipedrive and custom systems with an API. If there is no API, we discuss exports and a nightly sync.</p></div></details><details class="faq__item"><summary>Who owns the integration code?</summary><div class="faq__body"><p>You do. It lives in your theme, documented, with no third-party connector subscription.</p></div></details><details class="faq__item"><summary>What happens when a field changes?</summary><div class="faq__body"><p>The data map is the contract. A change is a small, quoted piece of work, not a rebuild.</p></div></details><details class="faq__item"><summary>Is our data safe?</summary><div class="faq__body"><p>Enquiries are stored in your WordPress database, not ours. Access is role-based and logged.</p></div></details></div>
				</div>
			</div>
	</div>
</section>

<section class="cta-slab" aria-labelledby="closing-title">
	<div class="container">
		<div class="cta-slab__inner">
			<div>
				<p class="label">Next step</p>
				<h2 id="closing-title">Map your enquiry path in 20 minutes.</h2>
				<p>Tell us the four systems you use. We will draw the path and tell you where it breaks.</p>
				<p class="cta-slab__contact">support@build4u.in · +91 700 760 7191 · Kanpur, UP</p>
			</div>
			<div class="cta-slab__actions"><a class="btn btn--light" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>">Map the integration<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a><a class="btn btn--outline-light" href="https://wa.me/917007607191?text=Hello%2C%20I%27d%20like%20to%20discuss%20digital%20services%20for%20my%20business." target="_blank" rel="noopener noreferrer"><?php echo b4u_icon( 'message', 'icon--xs' ); ?>WhatsApp us</a></div>
		</div>
	</div>
</section>

</div>

<?php
get_footer();
