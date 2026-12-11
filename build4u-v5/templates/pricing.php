<?php
/**
 * Template Name: Pricing & Plans
 *
 * Pricing page with inline plans, scope table and payment schedule.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<div class="page">
<section class="page-hero" aria-labelledby="page-title">
	<div class="container">
		<nav class="breadcrumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a><span class="breadcrumbs__sep" aria-hidden="true">/</span><span aria-current="page">Pricing</span></nav>
		<div class="page-hero__grid page-hero__grid--split">
			<div class="page-hero__copy">
				<p class="label">Pricing</p>
				<h1 class="page-hero__title" id="page-title">Published starting points. Written quotes.</h1>
				<p class="page-hero__lead">Every engagement is quoted after a scoping call, and the quote is fixed. The numbers below are what a standard scope costs — not a teaser range designed to start a negotiation.</p>
				<div class="btn-row"><a class="btn btn--primary" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>">Get a written quote<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a><a class="btn btn--secondary" href="<?php echo esc_url( b4u_page_url( 'services' ) ); ?>">See what is included</a></div>
				
			</div>
			<aside class="page-hero__aside"><p class="panel__title">At a glance</p><div class="facts"><div class="fact"><span class="fact__value">₹29k</span><span class="fact__label">Website starting point</span></div><div class="fact"><span class="fact__value">₹18k</span><span class="fact__label">Monthly from</span></div><div class="fact"><span class="fact__value">0</span><span class="fact__label">Markup on third parties</span></div></div></aside>
		</div>
	</div>
</section>

<section class="section section--tight" aria-label="How pricing works">
	<div class="container">
			<p class="label">How pricing works</p>
			<div class="stat-strip"><div class="stat"><span class="stat__value">Fixed</span><span class="stat__label">Quotes, not ranges</span></div><div class="stat"><span class="stat__value">50/50</span><span class="stat__label">Payment on start and launch</span></div><div class="stat"><span class="stat__value">0%</span><span class="stat__label">Markup on ad spend</span></div><div class="stat"><span class="stat__value">30d</span><span class="stat__label">Fix window included</span></div></div>
	</div>
</section>

<section class="section" aria-labelledby="plans-title">
	<div class="container">

			<div class="sec-head">
				<div>
					<p class="sec-head__index"><span>01</span>Plans</p>
					<h2 class="sec-head__title" id="plans-title">Three starting points. Every quote is written.</h2>
					<p class="sec-head__lead">Published floors for a standard scope. The real number comes from a 20-minute call and is fixed in writing.</p>
				</div>
				
			</div>
			<div class="price-grid">
				<article class="price">
					
					<h3 class="price__name">Launch</h3>
					<p class="price__for">For a first credible presence.</p>
					<p class="price__amount"><strong>₹29,000</strong><span>one-time</span></p>
					<ul class="price__list"><li>5-page custom theme</li><li>Mobile-first build</li><li>WhatsApp + form capture</li><li>Basic on-page SEO</li><li>30-day fix window</li></ul>
					<div class="price__foot"><a class="btn btn--secondary btn--block" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>">Start with Launch</a></div>
				</article>
				<article class="price price--featured">
					<span class="price__tag">Most chosen</span>
					<h3 class="price__name">Growth</h3>
					<p class="price__for">For a site that has to earn its keep.</p>
					<p class="price__amount"><strong>₹74,000</strong><span>one-time + ₹18,000/mo</span></p>
					<ul class="price__list"><li>10–14 pages, designed</li><li>Technical SEO foundation</li><li>WhatsApp automation</li><li>Speed budget enforced</li><li>Monthly reporting</li></ul>
					<div class="price__foot"><a class="btn btn--light btn--block" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>">Start with Growth</a></div>
				</article>
				<article class="price">
					
					<h3 class="price__name">Partner</h3>
					<p class="price__for">For a full connected programme.</p>
					<p class="price__amount"><strong>From ₹1.2L</strong><span>custom</span></p>
					<ul class="price__list"><li>Everything in Growth</li><li>CRM & integrations</li><li>Content production</li><li>Paid + organic campaigns</li><li>Quarterly roadmap</li></ul>
					<div class="price__foot"><a class="btn btn--secondary btn--block" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>">Start with Partner</a></div>
				</article>
			</div>
			<p class="section-note">Prices exclude GST. Third-party costs — hosting, WhatsApp conversation charges, ad spend — are billed at cost with the invoice attached.</p>
	</div>
</section>

<section class="section" aria-labelledby="split-title">
	<div class="container">

			<div class="split split--7-5" data-sticky-split>
				<div class="split__col">
				<div class="split__body">
					<p class="sec-head__index"><span>02</span>One-time vs monthly</p>
					<h2 class="sec-head__title" id="split-title">Build work ends. Growth work does not.</h2>
					<p class="sec-head__lead">A website is a one-time build with a defined finish line. Search, social, WhatsApp and campaigns are monthly work, because they are a rhythm rather than a delivery. Mixing the two in one number is how retainers become unaccountable.</p>
					<ul class="check-list"><li>Build: fixed scope, fixed price, fixed date</li><li>Monthly: a defined set of work, reported every month</li><li>Cancel the monthly plan with 30 days' notice, keep the build</li></ul>
					<div class="split__link"><div class="btn-row"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>">Talk through your scope<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div></div>
				</div>
				</div>
				<div class="split__col">
				<div class="panel">
					<p class="panel__title">What is never marked up</p>
					<ul class="panel-list"><li><strong>Hosting</strong><span>Paid directly by you, at the host's price.</span></li><li><strong>WhatsApp charges</strong><span>Meta's rate card, invoiced to you.</span></li><li><strong>Ad spend</strong><span>Paid to Google or Meta from your account.</span></li><li><strong>Licences</strong><span>Any stock or font licence at cost.</span></li></ul>
					<p class="note">We will show you the invoice. There is no 15% “management” line hiding in a media budget.</p>
				</div>
				</div>
			</div>
	</div>
</section>

<section class="section" aria-labelledby="compare-title">
	<div class="container">

			<div class="sec-head">
				<div>
					<p class="sec-head__index"><span>03</span>Scope by plan</p>
					<h2 class="sec-head__title" id="compare-title">What changes between Launch, Growth and Partner.</h2>
					<p class="sec-head__lead">Read down the columns, not across the marketing.</p>
				</div>
				
			</div>
			<div class="table-wrap">
				<table class="table">
					<thead><tr><th scope="col">Item</th><th scope="col">Launch</th><th scope="col">Growth</th><th scope="col">Partner</th></tr></thead>
					<tbody><tr><td>Pages</td><td>5</td><td>10–14</td><td>Custom</td></tr><tr><td>Design</td><td>Template system</td><td>Full custom set</td><td>Full custom + system</td></tr><tr><td>Copy</td><td>Written with you</td><td>Written with you</td><td>Interview-led, long-form</td></tr><tr><td>WhatsApp</td><td>Click-to-chat</td><td>Business setup + training</td><td>Automation</td></tr><tr><td>SEO</td><td>On-page basics</td><td>Technical foundation</td><td>Content programme</td></tr><tr><td>Social</td><td>—</td><td>Templates + calendar</td><td>Full management</td></tr><tr><td>Reporting</td><td>Launch report</td><td>Monthly</td><td>Monthly + quarterly roadmap</td></tr><tr><td>Support</td><td>30 days</td><td>30 days + monitoring</td><td>Priority</td></tr></tbody>
				</table>
			</div>
			<p class="section-note">Anything not in the column is quoted separately, in writing, before work starts.</p>
	</div>
</section>

<section class="section" aria-labelledby="steps-title">
	<div class="container">

			<div class="sec-head">
				<div>
					<p class="sec-head__index"><span>04</span>Process</p>
					<h2 class="sec-head__title" id="steps-title">How a quote becomes a project.</h2>
					<p class="sec-head__lead">Four steps, each with a written artefact attached.</p>
				</div>
				
			</div>
			<div class="row-list"><div class="row"><span class="row__index">01</span><div><h3 class="row__title">Scoping call</h3><p class="row__body">Twenty minutes. We hear the problem and the budget band.</p></div><div class="row__meta"><span>Step 01</span></div></div><div class="row"><span class="row__index">02</span><div><h3 class="row__title">Written quote</h3><p class="row__body">Fixed number, split into one-time and monthly, with the scope attached.</p></div><div class="row__meta"><span>Step 02</span></div></div><div class="row"><span class="row__index">03</span><div><h3 class="row__title">50% to start</h3><p class="row__body">The balance on launch. Monthly plans bill on the first.</p></div><div class="row__meta"><span>Step 03</span></div></div><div class="row"><span class="row__index">04</span><div><h3 class="row__title">Change requests</h3><p class="row__body">Quoted and approved in writing before work starts.</p></div><div class="row__meta"><span>Step 04</span></div></div>
			</div>
	</div>
</section>

<section class="section section--paper" aria-labelledby="addons-title">
	<div class="container">

			<div class="sec-head">
				<div>
					<p class="sec-head__index"><span>05</span>Add-ons</p>
					<h2 class="sec-head__title" id="addons-title">Common extras, priced up front.</h2>
					<p class="sec-head__lead">So a later conversation is about scope, not about trust.</p>
				</div>
				
			</div>
			<div class="plate-grid">
				<article class="plate" data-reveal>
					<div class="plate__top"><span>01</span><span class="plate__icon"><?php echo b4u_icon( 'layout' ); ?></span></div>
					<h3 class="plate__title">Extra pages</h3>
					<p class="plate__body">₹4,500 per additional designed page, written and built to the same standard.</p>
					
				</article>
				<article class="plate" data-reveal data-reveal-delay="1">
					<div class="plate__top"><span>02</span><span class="plate__icon"><?php echo b4u_icon( 'message' ); ?></span></div>
					<h3 class="plate__title">WhatsApp campaign setup</h3>
					<p class="plate__body">Template approval, audience rules and a test send before anything goes live.</p>
					
				</article>
				<article class="plate" data-reveal data-reveal-delay="2">
					<div class="plate__top"><span>03</span><span class="plate__icon"><?php echo b4u_icon( 'search' ); ?></span></div>
					<h3 class="plate__title">Content block</h3>
					<p class="plate__body">Four long-form pages a month, outlined and approved before drafting.</p>
					
				</article>
				<article class="plate" data-reveal data-reveal-delay="3">
					<div class="plate__top"><span>04</span><span class="plate__icon"><?php echo b4u_icon( 'puzzle' ); ?></span></div>
					<h3 class="plate__title">Integrations</h3>
					<p class="plate__body">Quoted per system pair after the data map is agreed.</p>
					
				</article>
				<article class="plate" data-reveal data-reveal-delay="4">
					<div class="plate__top"><span>05</span><span class="plate__icon"><?php echo b4u_icon( 'sparkles' ); ?></span></div>
					<h3 class="plate__title">Photography</h3>
					<p class="plate__body">A half-day shoot on site, edited for web, social and WhatsApp.</p>
					
				</article>
				<article class="plate" data-reveal data-reveal-delay="5">
					<div class="plate__top"><span>06</span><span class="plate__icon"><?php echo b4u_icon( 'gauge' ); ?></span></div>
					<h3 class="plate__title">Performance audit</h3>
					<p class="plate__body">Fixed-fee audit with a prioritised fix list, yours whether you continue or not.</p>
					
				</article>
			</div>
	</div>
</section>

<section class="section" aria-labelledby="payment-title">
	<div class="container">

			<div class="sec-head">
				<div>
					<p class="sec-head__index"><span>06</span>Payment schedule</p>
					<h2 class="sec-head__title" id="payment-title">When money changes hands.</h2>
					<p class="sec-head__lead">No invoices that appear without a matching line in the scope.</p>
				</div>
				
			</div>
			<ol class="timeline"><li class="timeline__row"><span class="timeline__marker"></span><h3>On signature</h3><p>50% of the build, and the first monthly invoice if a plan starts immediately.</p></li><li class="timeline__row"><span class="timeline__marker"></span><h3>At design sign-off</h3><p>Nothing. Design approval does not trigger a payment.</p></li><li class="timeline__row"><span class="timeline__marker"></span><h3>On launch</h3><p>The remaining 50%, once the launch checklist is signed.</p></li><li class="timeline__row"><span class="timeline__marker"></span><h3>Monthly plans</h3><p>Billed on the first, in advance, with the report on the last working day.</p></li>
			</ol>
	</div>
</section>

<section class="section" aria-labelledby="faq-title">
	<div class="container">

			<div class="split split--5-7" data-sticky-split>
				<div class="split__col">
					<p class="sec-head__index"><span>07</span>Questions</p>
					<h2 class="sec-head__title" id="faq-title">Pricing questions.</h2>
					<p class="sec-head__lead">The ones that decide whether a quote is trustworthy.</p>
				</div>
				<div class="split__col">
					<div class="faq"><details class="faq__item"><summary>Why not hourly?</summary><div class="faq__body"><p>Because hourly rewards slow work and punishes clarity. We scope, price and hold the number.</p></div></details><details class="faq__item"><summary>What if the scope grows?</summary><div class="faq__body"><p>It is quoted before it starts, in writing. No silent expansion.</p></div></details><details class="faq__item"><summary>Do you take equity or revenue share?</summary><div class="faq__body"><p>No. We are a service business, and the incentives get strange.</p></div></details><details class="faq__item"><summary>Is there a minimum monthly?</summary><div class="faq__body"><p>₹18,000 for ongoing work. Below that there is not enough time to produce something worth reporting.</p></div></details><details class="faq__item"><summary>What if we cancel?</summary><div class="faq__body"><p>Thirty days' notice on monthly work. The build, code and content stay yours.</p></div></details></div>
				</div>
			</div>
	</div>
</section>


<section class="section section--ink" aria-labelledby="pills-title">
	<span class="grid-veil" aria-hidden="true"></span>
	<div class="container">
			<div class="split split--5-7">
				<div class="split__col">
					<p class="sec-head__index"><span>01</span>Included as standard</p>
					<h2 class="sec-head__title" id="pills-title">Everything below is in every quote, including the smallest one.</h2>
					<p class="sec-head__lead">No tier gates these items — they are the baseline of a build that will still be standing in three years.</p>
				</div>
				<div class="split__col">
					<ul class="pill-list"><li>Schema markup</li><li>Sitemap + robots</li><li>GA4 events</li><li>Search Console</li><li>No-JS form fallback</li><li>401/404 pages</li><li>Speed budget</li><li>Accessibility pass</li><li>30-day fixes</li></ul>
				</div>
			</div>
	</div>
</section>

<section class="section section--ink" aria-label="Client quote">
	<span class="grid-veil" aria-hidden="true"></span>
	<div class="container">
			<figure class="quote-slab">
				<span class="quote-slab__mark"><?php echo b4u_icon( 'quote', 'icon--lg' ); ?></span>
				<blockquote class="quote-slab__text">We asked for a number, not a range. They sent a scope, a price and a date. It landed on the date.</blockquote>
				<figcaption class="quote-slab__meta"><strong>Owner</strong><span>Logistics business, Kanpur — 2024</span></figcaption>
			</figure>
	</div>
</section>
<section class="cta-slab" aria-labelledby="closing-title">
	<div class="container">
		<div class="cta-slab__inner">
			<div>
				<p class="label">Next step</p>
				<h2 id="closing-title">Get a real quote, not a range.</h2>
				<p>Tell us the scope on a 20-minute call. You get a written proposal with the split made explicit.</p>
				<p class="cta-slab__contact">support@build4u.in · GST extra · Kanpur, UP</p>
			</div>
			<div class="cta-slab__actions"><a class="btn btn--light" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>">Request the quote<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a><a class="btn btn--outline-light" href="tel:+917007607191"><?php echo b4u_icon( 'phone', 'icon--xs' ); ?>+91 700 760 7191</a></div>
		</div>
	</div>
</section>

</div>

<?php
get_footer();
