<?php
/**
 * Template Name: Ecosystem
 *
 * Ecosystem page.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<div class="page">
<section class="page-hero" aria-labelledby="page-title">
	<div class="container">
		<nav class="breadcrumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a><span class="breadcrumbs__sep" aria-hidden="true">/</span><span aria-current="page">Ecosystem</span></nav>
		<div class="page-hero__grid page-hero__grid--split">
			<div class="page-hero__copy">
				<p class="label">The ecosystem</p>
				<h1 class="page-hero__title" id="page-title">Five services that behave like one system.</h1>
				<p class="page-hero__lead">A website that feeds WhatsApp, WhatsApp that feeds the record, search that sends the right people to both, and reporting that sees the whole path. This page shows how the pieces connect — and what breaks when they do not.</p>
				<div class="btn-row"><a class="btn btn--primary" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>">See it on your business<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a><a class="btn btn--secondary" href="<?php echo esc_url( b4u_page_url( 'pricing' ) ); ?>">See pricing</a></div>
				<ul class="hero-meta"><li><?php echo b4u_icon( 'check', 'icon--xs' ); ?>One plan, one monthly report</li><li><?php echo b4u_icon( 'check', 'icon--xs' ); ?>Add services without a rebuild</li><li><?php echo b4u_icon( 'check', 'icon--xs' ); ?>Every stage measured</li></ul>
			</div>
			<aside class="page-hero__aside"><p class="panel__title">At a glance</p><div class="facts"><div class="fact"><span class="fact__value">5</span><span class="fact__label">Disciplines, one loop</span></div><div class="fact"><span class="fact__value">1</span><span class="fact__label">Record per enquiry</span></div><div class="fact"><span class="fact__value">0</span><span class="fact__label">Handovers between vendors</span></div></div></aside>
		</div>
	</div>
</section>

<section class="section section--tight" aria-label="Ecosystem standards">
	<div class="container">
			<p class="label">Ecosystem standards</p>
			<div class="stat-strip"><div class="stat"><span class="stat__value">1</span><span class="stat__label">Enquiry path, end to end</span></div><div class="stat"><span class="stat__value">5</span><span class="stat__label">Services in one loop</span></div><div class="stat"><span class="stat__value">24h</span><span class="stat__label">Typical response target</span></div><div class="stat"><span class="stat__value">0</span><span class="stat__label">Vendor handovers</span></div></div>
	</div>
</section>

<section class="section" aria-labelledby="problem-title">
	<div class="container">

			<div class="split split--7-5" data-sticky-split>
				<div class="split__col">
				<div class="split__body">
					<p class="sec-head__index"><span>01</span>The problem</p>
					<h2 class="sec-head__title" id="problem-title">Where the loop breaks today.</h2>
					<p class="sec-head__lead">Four vendors, four reports, and a customer who falls between them. The site sends an email, the ad sends a click, WhatsApp gets a reply, and nobody can say what happened next.</p>
					<ul class="check-list"><li>Attribution lost between the ad and the inbox</li><li>Follow-up owned by nobody in particular</li><li>Monthly reports that cannot be reconciled</li></ul>
					<div class="split__link"><div class="btn-row"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'pricing' ) ); ?>">What it costs<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div></div>
				</div>
				</div>
				<div class="split__col">
				<div class="panel">
					<p class="panel__title">What one system looks like</p>
					<ul class="panel-list"><li><strong>Capture is consistent</strong><span>Site, WhatsApp, social and ads all write the same fields.</span></li><li><strong>Follow-up is owned</strong><span>One name, one next action, one due date.</span></li><li><strong>Measurement is shared</strong><span>Every report reads from the same record.</span></li></ul>
					<p class="note">The order of adoption matters more than the size of the first invoice.</p>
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
					<h2 class="sec-head__title" id="deliver-title">The five stages of the loop.</h2>
					<p class="sec-head__lead">Each stage is a service in its own right. Together they remove the gaps between them.</p>
				</div>
				
			</div>
			<div class="plate-grid">
				<article class="plate" data-reveal>
					<div class="plate__top"><span>01</span><span class="plate__icon"><?php echo b4u_icon( 'layout' ); ?></span></div>
					<h3 class="plate__title">Presence</h3>
					<p class="plate__body">Website4U gives the business a fast, credible place to land — and two ways to enquire.</p>
					<div class="plate__foot"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'website4u' ) ); ?>">Website4U<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div>
				</article>
				<article class="plate" data-reveal data-reveal-delay="1">
					<div class="plate__top"><span>02</span><span class="plate__icon"><?php echo b4u_icon( 'message' ); ?></span></div>
					<h3 class="plate__title">Conversation</h3>
					<p class="plate__body">WhatsApp4U turns the channel people prefer into one the team can actually run.</p>
					<div class="plate__foot"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'whatsapp4u' ) ); ?>">WhatsApp4U<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div>
				</article>
				<article class="plate" data-reveal data-reveal-delay="2">
					<div class="plate__top"><span>03</span><span class="plate__icon"><?php echo b4u_icon( 'search' ); ?></span></div>
					<h3 class="plate__title">Discovery</h3>
					<p class="plate__body">SEO4U and SMO4U put the business in front of people already looking, and keep it credible when they check.</p>
					<div class="plate__foot"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'seo4u' ) ); ?>">SEO4U<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div>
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
					<h2 class="sec-head__title" id="pills-title">What “connected” means at the data level.</h2>
					<p class="sec-head__lead">Not a slogan: the same fields, in the same order, from every entry point — and one place where the follow-up is recorded.</p>
				</div>
				<div class="split__col">
					<ul class="pill-list"><li>Source tag</li><li>Service interest</li><li>Budget band</li><li>Owner</li><li>Next action</li><li>Response time</li><li>Outcome</li><li>Reason lost</li><li>Monthly roll-up</li></ul>
				</div>
			</div>
	</div>
</section>

<section class="section section--ink" aria-labelledby="process-title"><span class="grid-veil" aria-hidden="true"></span>
		<div class="container">
			<div class="sec-head">
				<div>
					<p class="sec-head__index"><span>04</span>Process</p>
					<h2 class="sec-head__title" id="process-title">Adoption order that avoids waste.</h2>
					<p class="sec-head__lead">Doing all five at once is how programmes stall. This is the order that compounds.</p>
				</div>
				
			</div>
			<div class="step-list"><div class="step"><span class="step__num">01</span><h3 class="step__title">Stage 1 — Presence</h3><p class="step__body">A site that loads, explains and captures. Nothing else works without it.</p></div><div class="step"><span class="step__num">02</span><h3 class="step__title">Stage 2 — Conversation</h3><p class="step__body">WhatsApp set up and staffed, so enquiries get answered.</p></div><div class="step"><span class="step__num">03</span><h3 class="step__title">Stage 3 — Discovery</h3><p class="step__body">Search and social feeding the two stages above.</p></div><div class="step"><span class="step__num">04</span><h3 class="step__title">Stage 4 — Payback</h3><p class="step__body">Paid media and email only once the capture and follow-up hold.</p></div>
			</div>
		</div>
</section>

<section class="section" aria-labelledby="timeline-title">
	<div class="container">

			<div class="sec-head">
				<div>
					<p class="sec-head__index"><span>05</span>Timeline</p>
					<h2 class="sec-head__title" id="timeline-title">A year of building the loop.</h2>
					<p class="sec-head__lead">Each quarter adds a stage and compounds the previous ones.</p>
				</div>
				
			</div>
			<ol class="timeline"><li class="timeline__row"><span class="timeline__marker">Q1</span><h3>Q1 — Foundation</h3><p>Site, WhatsApp, tracking and the first honest report.</p></li><li class="timeline__row"><span class="timeline__marker">Q2</span><h3>Q2 — Discovery</h3><p>Search foundation and the first content cycle.</p></li><li class="timeline__row"><span class="timeline__marker">Q3</span><h3>Q3 — Conversation at scale</h3><p>Social cadence, follow-up rules, response-time discipline.</p></li><li class="timeline__row"><span class="timeline__marker">Q4</span><h3>Q4 — Payback</h3><p>Paid campaigns against measured cost per lead, plus email.</p></li>
			</ol>
	</div>
</section>

<section class="section" aria-labelledby="scope-title">
	<div class="container">

			<div class="sec-head">
				<div>
					<p class="sec-head__index"><span>06</span>Scope</p>
					<h2 class="sec-head__title" id="scope-title">What connects to what.</h2>
					<p class="sec-head__lead">A map you can hold us to.</p>
				</div>
				
			</div>
			<div class="table-wrap">
				<table class="table">
					<thead><tr><th scope="col">Item</th><th scope="col">In the scope</th><th scope="col">Quoted separately</th></tr></thead>
					<tbody><tr><td>Site → WhatsApp</td><td>Pre-filled context line</td><td>—</td></tr><tr><td>Site → record</td><td>Native form POST</td><td>—</td></tr><tr><td>WhatsApp → record</td><td>Logged conversation</td><td>Full API archive</td></tr><tr><td>Search → site</td><td>Landing pages per intent</td><td>—</td></tr><tr><td>Social → WhatsApp</td><td>Click-to-chat links</td><td>DM automation</td></tr></tbody>
				</table>
			</div>
			<p class="section-note">If a connection cannot be made cleanly, we say so before the build rather than inventing a bridge.</p>
	</div>
</section>

<section class="section section--paper" aria-labelledby="fit-title">
	<div class="container">

			<div class="sec-head">
				<div>
					<p class="sec-head__index"><span>07</span>Fit</p>
					<h2 class="sec-head__title" id="fit-title">Who this is for.</h2>
					<p class="sec-head__lead">Best for a business that has outgrown piecemeal vendors.</p>
				</div>
				
			</div>
			<div class="plate-grid">
				<article class="plate" data-reveal>
					<div class="plate__top"><span>01</span><span class="plate__icon"><?php echo b4u_icon( 'users' ); ?></span></div>
					<h3 class="plate__title">Multiple channels live</h3>
					<p class="plate__body">Site, social and WhatsApp all running, none of them talking.</p>
					
				</article>
				<article class="plate" data-reveal data-reveal-delay="1">
					<div class="plate__top"><span>02</span><span class="plate__icon"><?php echo b4u_icon( 'bolt' ); ?></span></div>
					<h3 class="plate__title">Growth with a plan</h3>
					<p class="plate__body">Ready to sequence the work instead of buying everything at once.</p>
					
				</article>
				<article class="plate" data-reveal data-reveal-delay="2">
					<div class="plate__top"><span>03</span><span class="plate__icon"><?php echo b4u_icon( 'filter' ); ?></span></div>
					<h3 class="plate__title">Not for a single fix</h3>
					<p class="plate__body">One page or one campaign is a small engagement, not an ecosystem.</p>
					
				</article>
			</div>
	</div>
</section>

<section class="section section--paper" aria-label="Client quote">
	<div class="container">
			<figure class="quote-slab">
				<span class="quote-slab__mark"><?php echo b4u_icon( 'quote', 'icon--lg' ); ?></span>
				<blockquote class="quote-slab__text">The value was not any one service. It was that the enquiry stopped disappearing between them.</blockquote>
				<figcaption class="quote-slab__meta"><strong>Owner</strong><span>Hospitality group, Kanpur — 2024</span></figcaption>
			</figure>
	</div>
</section>

<section class="section" aria-labelledby="faq-title">
	<div class="container">

			<div class="split split--5-7" data-sticky-split>
				<div class="split__col">
					<p class="sec-head__index"><span>08</span>Questions</p>
					<h2 class="sec-head__title" id="faq-title">Ecosystem questions.</h2>
					<p class="sec-head__lead">How the pieces fit, and what order to buy them in.</p>
				</div>
				<div class="split__col">
					<div class="faq"><details class="faq__item"><summary>Do we have to start with the website?</summary><div class="faq__body"><p>Usually yes. Without a fast, credible place to land, search and paid traffic is wasted spend.</p></div></details><details class="faq__item"><summary>Can we add services later?</summary><div class="faq__body"><p>That is the design. Each quarter adds a stage without a rebuild.</p></div></details><details class="faq__item"><summary>Who owns the data?</summary><div class="faq__body"><p>You do — database, analytics, ad accounts and WhatsApp number.</p></div></details><details class="faq__item"><summary>How is this reported?</summary><div class="faq__body"><p>One monthly document covering all live stages, with the enquiry path as the spine.</p></div></details><details class="faq__item"><summary>What if one stage underperforms?</summary><div class="faq__body"><p>We stop and fix it before scaling the next. Compounding only works when each stage holds.</p></div></details></div>
				</div>
			</div>
	</div>
</section>

<section class="cta-slab" aria-labelledby="closing-title">
	<div class="container">
		<div class="cta-slab__inner">
			<div>
				<p class="label">Next step</p>
				<h2 id="closing-title">See the loop on your own numbers.</h2>
				<p>Twenty minutes, your current setup, and a drawing of where the enquiries leak.</p>
				<p class="cta-slab__contact">support@build4u.in · +91 700 760 7191 · Kanpur, UP</p>
			</div>
			<div class="cta-slab__actions"><a class="btn btn--light" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>">See it on your business<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a><a class="btn btn--outline-light" href="https://wa.me/917007607191?text=Hello%2C%20I%27d%20like%20to%20discuss%20digital%20services%20for%20my%20business." target="_blank" rel="noopener noreferrer"><?php echo b4u_icon( 'message', 'icon--xs' ); ?>WhatsApp us</a></div>
		</div>
	</div>
</section>

</div>

<?php
get_footer();
