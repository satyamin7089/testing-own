<?php
/**
 * Template Name: Build4U Services
 *
 * The services hub. Copy is inline; each card links to the service page.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<div class="page">
<section class="page-hero" aria-labelledby="page-title">
	<div class="container">
		<nav class="breadcrumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a><span class="breadcrumbs__sep" aria-hidden="true">/</span><span aria-current="page">Services</span></nav>
		<div class="page-hero__grid page-hero__grid--split">
			<div class="page-hero__copy">
				<p class="label">Services</p>
				<h1 class="page-hero__title" id="page-title">Five disciplines. One team accountable for all of them.</h1>
				<p class="page-hero__lead">Build4U builds the website, runs the WhatsApp channel, earns the search visibility, keeps the social presence honest and measures the campaigns — with one plan, one report and one person to call.</p>
				<div class="btn-row"><a class="btn btn--primary" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>">Book a 20-minute call<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a><a class="btn btn--secondary" href="<?php echo esc_url( b4u_page_url( 'pricing' ) ); ?>">See pricing</a></div>
				
			</div>
			<aside class="page-hero__aside"><p class="panel__title">At a glance</p><div class="facts"><div class="fact"><span class="fact__value">5</span><span class="fact__label">Disciplines in one team</span></div><div class="fact"><span class="fact__value">1</span><span class="fact__label">Plan and one invoice</span></div><div class="fact"><span class="fact__value">0</span><span class="fact__label">Plugins in the build</span></div></div></aside>
		</div>
	</div>
</section>

<section class="section section--tight" aria-label="Service standards">
	<div class="container">
			<p class="label">Service standards</p>
			<div class="stat-strip"><div class="stat"><span class="stat__value">2s</span><span class="stat__label">Page target on a real 4G profile</span></div><div class="stat"><span class="stat__value">44px</span><span class="stat__label">Minimum tap target, every breakpoint</span></div><div class="stat"><span class="stat__value">1</span><span class="stat__label">Team for site, search and follow-up</span></div><div class="stat"><span class="stat__value">90</span><span class="stat__label">Days to first honest search read</span></div></div>
	</div>
</section>

<section class="section" aria-labelledby="why-one-title">
	<div class="container">

			<div class="split split--7-5" data-sticky-split>
				<div class="split__col">
				<div class="split__body">
					<p class="sec-head__index"><span>01</span>Why one partner</p>
					<h2 class="sec-head__title" id="why-one-title">Four vendors is how good work gets lost.</h2>
					<p class="sec-head__lead">Each specialist does a competent job, then hands over a gap: the site is beautiful but slow, the ads land on a page nobody optimised, the leads sit in an inbox nobody owns. Nothing is broken, and nothing works either.</p>
					<ul class="check-list"><li>One brief, one timeline, one accountable team</li><li>Website, search, social and WhatsApp share the same message</li><li>Every month ends with a written read of what changed</li></ul>
					<div class="split__link"><div class="btn-row"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'ecosystem' ) ); ?>">See how the five connect<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div></div>
				</div>
				</div>
				<div class="split__col">
				<div class="panel">
					<p class="panel__title">What that removes</p>
					<ul class="panel-list"><li><strong>The handover gap</strong><span>No “that is the developer's part” between the site and the campaign.</span></li><li><strong>Duplicate spend</strong><span>One content plan feeding site, social and email — not three.</span></li><li><strong>Reporting theatre</strong><span>Numbers tied to enquiries, not impressions.</span></li></ul>
					
				</div>
				</div>
			</div>
	</div>
</section>

<section class="section" aria-labelledby="five-title">
	<div class="container">

			<div class="sec-head">
				<div>
					<p class="sec-head__index"><span>02</span>The five</p>
					<h2 class="sec-head__title" id="five-title">What each discipline actually delivers.</h2>
					<p class="sec-head__lead">Every service below is run by the same team and reported in the same monthly document. Start with one, add the rest when the first is working.</p>
				</div>
				
			</div>
			<div class="plate-grid">
				<article class="plate" data-reveal>
					<div class="plate__top"><span>01</span><span class="plate__icon"><?php echo b4u_icon( 'layout' ); ?></span></div>
					<h3 class="plate__title">Website4U</h3>
					<p class="plate__body">Custom themes, sub-two-second targets, WhatsApp and form capture built in — no page builder to fight later.</p>
					
				</article>
				<article class="plate" data-reveal data-reveal-delay="1">
					<div class="plate__top"><span>02</span><span class="plate__icon"><?php echo b4u_icon( 'message' ); ?></span></div>
					<h3 class="plate__title">WhatsApp4U</h3>
					<p class="plate__body">Business API setup, catalogues, quick replies and an inbox your team can actually keep up with.</p>
					
				</article>
				<article class="plate" data-reveal data-reveal-delay="2">
					<div class="plate__top"><span>03</span><span class="plate__icon"><?php echo b4u_icon( 'search' ); ?></span></div>
					<h3 class="plate__title">SEO4U</h3>
					<p class="plate__body">Technical fixes first, then pages mapped to what your buyers search — with a monthly visibility read.</p>
					
				</article>
				<article class="plate" data-reveal data-reveal-delay="3">
					<div class="plate__top"><span>04</span><span class="plate__icon"><?php echo b4u_icon( 'share' ); ?></span></div>
					<h3 class="plate__title">SMO4U</h3>
					<p class="plate__body">A calendar, a monthly approval loop and creative that looks like your business, not a stock library.</p>
					
				</article>
				<article class="plate" data-reveal data-reveal-delay="4">
					<div class="plate__top"><span>05</span><span class="plate__icon"><?php echo b4u_icon( 'mail' ); ?></span></div>
					<h3 class="plate__title">Marketing4U</h3>
					<p class="plate__body">Email, remarketing and paid search measured against enquiries and cost per lead, not clicks.</p>
					
				</article>
				<article class="plate" data-reveal data-reveal-delay="5">
					<div class="plate__top"><span>06</span><span class="plate__icon"><?php echo b4u_icon( 'puzzle' ); ?></span></div>
					<h3 class="plate__title">CRM & Integrations</h3>
					<p class="plate__body">The tools you already pay for, connected: one enquiry record, one follow-up owner, one source of truth.</p>
					
				</article>
			</div>
	</div>
</section>

<section class="section section--ink" aria-labelledby="hub-title">
	<span class="grid-veil" aria-hidden="true"></span>
	<div class="container">
			<div class="diagram">
				<div class="diagram__copy">
					<p class="sec-head__index"><span>03</span>One system</p>
					<h2 class="sec-head__title" id="hub-title">Nothing is bolted on afterwards.</h2>
					<p class="sec-head__lead">Each service writes into the same record. A WhatsApp reply, a form, a call note and a campaign source end up on one timeline — which is the only way follow-up stops depending on somebody's memory.</p>
					<ul class="diagram__legend"><li><strong>Capture</strong><span>Site, WhatsApp and campaigns write one enquiry record.</span></li><li><strong>Qualify</strong><span>Service interest, budget band and source travel with it.</span></li><li><strong>Follow up</strong><span>One owner, one next action, visible to the team.</span></li><li><strong>Measure</strong><span>Monthly numbers trace back to the same record.</span></li></ul>
				</div>
				<div class="diagram__art"><svg viewBox="0 0 640 540" role="img" aria-label="Five services connected to one lead record" focusable="false">
						<rect width="640" height="540" fill="#0e1411"/>
						<g stroke="#f4f1e9" stroke-opacity=".07">
							<path d="M0 90h640M0 180h640M0 270h640M0 360h640M0 450h640"/>
							<path d="M80 0v540M160 0v540M240 0v540M320 0v540M400 0v540M480 0v540M560 0v540"/>
						</g>
						<g fill="none" stroke="#f4f1e9" stroke-opacity=".2">
							<ellipse cx="320" cy="262" rx="238" ry="206"/>
							<ellipse cx="320" cy="262" rx="170" ry="148" stroke-dasharray="2 7"/>
						</g>
						<g stroke="#b45f2b" stroke-opacity=".55">
							<path d="M320 262 320 70"/><path d="M320 262 538 214"/><path d="M320 262 455 452"/>
							<path d="M320 262 185 452"/><path d="M320 262 102 214"/>
						</g>
						<circle cx="320" cy="262" r="18" fill="none" stroke="#b45f2b" stroke-opacity=".5"/>
						<rect x="290" y="232" width="60" height="60" fill="none" stroke="#d9a077" stroke-opacity=".8"/>
						<text x="320" y="258" text-anchor="middle" fill="#f4f1e9" font-size="11" letter-spacing="2" font-family="inherit">ONE</text>
						<text x="320" y="274" text-anchor="middle" fill="#f4f1e9" font-size="11" letter-spacing="2" font-family="inherit">RECORD</text>
							<g>
								<rect x="316" y="66" width="8" height="8" fill="#b45f2b"/>
								<circle cx="320" cy="70" r="19" fill="none" stroke="#f4f1e9" stroke-opacity=".22"/>
								<text x="320" y="114" text-anchor="middle" fill="#8b938a" font-size="11" letter-spacing="1.4" font-family="inherit">WEBSITE</text>
								<text x="320" y="128" text-anchor="middle" fill="#d9a077" font-size="9" font-family="inherit">01</text>
							</g>
							<g>
								<rect x="534" y="210" width="8" height="8" fill="#b45f2b"/>
								<circle cx="538" cy="214" r="19" fill="none" stroke="#f4f1e9" stroke-opacity=".22"/>
								<text x="538" y="258" text-anchor="middle" fill="#8b938a" font-size="11" letter-spacing="1.4" font-family="inherit">WHATSAPP</text>
								<text x="538" y="272" text-anchor="middle" fill="#d9a077" font-size="9" font-family="inherit">02</text>
							</g>
							<g>
								<rect x="451" y="448" width="8" height="8" fill="#b45f2b"/>
								<circle cx="455" cy="452" r="19" fill="none" stroke="#f4f1e9" stroke-opacity=".22"/>
								<text x="455" y="496" text-anchor="middle" fill="#8b938a" font-size="11" letter-spacing="1.4" font-family="inherit">SEARCH</text>
								<text x="455" y="510" text-anchor="middle" fill="#d9a077" font-size="9" font-family="inherit">03</text>
							</g>
							<g>
								<rect x="181" y="448" width="8" height="8" fill="#b45f2b"/>
								<circle cx="185" cy="452" r="19" fill="none" stroke="#f4f1e9" stroke-opacity=".22"/>
								<text x="185" y="496" text-anchor="middle" fill="#8b938a" font-size="11" letter-spacing="1.4" font-family="inherit">SOCIAL</text>
								<text x="185" y="510" text-anchor="middle" fill="#d9a077" font-size="9" font-family="inherit">04</text>
							</g>
							<g>
								<rect x="98" y="210" width="8" height="8" fill="#b45f2b"/>
								<circle cx="102" cy="214" r="19" fill="none" stroke="#f4f1e9" stroke-opacity=".22"/>
								<text x="102" y="258" text-anchor="middle" fill="#8b938a" font-size="11" letter-spacing="1.4" font-family="inherit">EMAIL</text>
								<text x="102" y="272" text-anchor="middle" fill="#d9a077" font-size="9" font-family="inherit">05</text>
							</g>
						<text x="24" y="516" fill="#8b938a" font-size="9" letter-spacing="2" font-family="inherit">FIG. 01 — THE LOOP</text>
					</svg></div>
			</div>
	</div>
</section>

<section class="section section--ink" aria-labelledby="process-title"><span class="grid-veil" aria-hidden="true"></span>
		<div class="container">
			<div class="sec-head">
				<div>
					<p class="sec-head__index"><span>04</span>How we work</p>
					<h2 class="sec-head__title" id="process-title">Four steps, no mystery.</h2>
					<p class="sec-head__lead">The same sequence on a five-page site and on a full programme. What changes is the depth, not the process.</p>
				</div>
				
			</div>
			<div class="step-list"><div class="step"><span class="step__num">01</span><h3 class="step__title">Understand</h3><p class="step__body">A 20-minute call and a written read of what is working, what is leaking and what it costs.</p></div><div class="step"><span class="step__num">02</span><h3 class="step__title">Plan</h3><p class="step__body">Scope, timeline, one primary action per page and a fixed quote split into build and monthly.</p></div><div class="step"><span class="step__num">03</span><h3 class="step__title">Build</h3><p class="step__body">Design and code reviewed on real devices at every breakpoint, with the copy approved before launch.</p></div><div class="step"><span class="step__num">04</span><h3 class="step__title">Grow</h3><p class="step__body">Launch, measure, then monthly work against enquiries with a report you can read in five minutes.</p></div>
			</div>
		</div>
</section>

<section class="section" aria-labelledby="scope-title">
	<div class="container">

			<div class="sec-head">
				<div>
					<p class="sec-head__index"><span>05</span>Scope</p>
					<h2 class="sec-head__title" id="scope-title">What is included, what is quoted separately.</h2>
					<p class="sec-head__lead">No line item appears on an invoice without being on this table first.</p>
				</div>
				
			</div>
			<div class="table-wrap">
				<table class="table">
					<thead><tr><th scope="col">Work</th><th scope="col">Included</th><th scope="col">Quoted separately</th></tr></thead>
					<tbody><tr><td>Custom theme build</td><td>Yes — design, code, QA</td><td>Extra language versions</td></tr><tr><td>SEO foundation</td><td>Technical, schema, sitemap</td><td>Ongoing content production</td></tr><tr><td>WhatsApp setup</td><td>API, templates, handover</td><td>Message volume charges</td></tr><tr><td>Social templates</td><td>Five post formats</td><td>Monthly creative volume</td></tr><tr><td>Analytics</td><td>GA4, Search Console, events</td><td>Paid media spend</td></tr><tr><td>Hosting & domains</td><td>Recommendations, migration</td><td>Third-party invoices</td></tr></tbody>
				</table>
			</div>
			<p class="section-note">Third-party costs — hosting, WhatsApp conversation charges, ad spend, stock licences — are always passed through at cost with the invoice attached.</p>
	</div>
</section>

<section class="section section--paper" aria-labelledby="fit-title">
	<div class="container">

			<div class="sec-head">
				<div>
					<p class="sec-head__index"><span>06</span>Fit</p>
					<h2 class="sec-head__title" id="fit-title">Who this works for — and who it does not.</h2>
					<p class="sec-head__lead">Being honest about fit saves both sides a month.</p>
				</div>
				
			</div>
			<div class="plate-grid">
				<article class="plate" data-reveal>
					<div class="plate__top"><span>01</span><span class="plate__icon"><?php echo b4u_icon( 'users' ); ?></span></div>
					<h3 class="plate__title">Good fit</h3>
					<p class="plate__body">Owner-run businesses with a real offer, a phone that gets answered, and patience for a six-month search curve.</p>
					
				</article>
				<article class="plate" data-reveal data-reveal-delay="1">
					<div class="plate__top"><span>02</span><span class="plate__icon"><?php echo b4u_icon( 'bolt' ); ?></span></div>
					<h3 class="plate__title">Also a good fit</h3>
					<p class="plate__body">Teams replacing four vendors who want one plan and one report, even if the scope grows in stages.</p>
					
				</article>
				<article class="plate" data-reveal data-reveal-delay="2">
					<div class="plate__top"><span>03</span><span class="plate__icon"><?php echo b4u_icon( 'filter' ); ?></span></div>
					<h3 class="plate__title">Not a good fit</h3>
					<p class="plate__body">Anyone who needs page one in fifteen days, a ₹9,999 “complete package”, or a site nobody will update.</p>
					
				</article>
			</div>
	</div>
</section>

<section class="section" aria-labelledby="ninety-title">
	<div class="container">

			<div class="sec-head">
				<div>
					<p class="sec-head__index"><span>07</span>First 90 days</p>
					<h2 class="sec-head__title" id="ninety-title">What a first quarter looks like.</h2>
					<p class="sec-head__lead">A realistic order of events for a Growth-scope engagement. SEO work starts on day one because it takes the longest to mature.</p>
				</div>
				
			</div>
			<ol class="timeline"><li class="timeline__row"><span class="timeline__marker">Week 1</span><h3>Week 1 — Discovery</h3><p>Call, access, analytics audit, written read with the three things we would fix first.</p></li><li class="timeline__row"><span class="timeline__marker">Week 2</span><h3>Week 2 — Plan</h3><p>Sitemap, page-by-page actions, copy owners, fixed quote and a launch date.</p></li><li class="timeline__row"><span class="timeline__marker">Weeks 3–6</span><h3>Weeks 3–6 — Build</h3><p>Design and build in the open, reviewed on real devices, WhatsApp and forms wired and tested.</p></li><li class="timeline__row"><span class="timeline__marker">Week 7</span><h3>Week 7 — Launch</h3><p>Redirects, search console, schema, speed budget checked on 4G before the switch.</p></li><li class="timeline__row"><span class="timeline__marker">Weeks 8–12</span><h3>Weeks 8–12 — First read</h3><p>Search movement, enquiry sources, WhatsApp response times — and a decision on month four.</p></li>
			</ol>
	</div>
</section>

<section class="section" aria-labelledby="faq-title">
	<div class="container">

			<div class="split split--5-7" data-sticky-split>
				<div class="split__col">
					<p class="sec-head__index"><span>08</span>Questions</p>
					<h2 class="sec-head__title" id="faq-title">Questions we get before the first call.</h2>
					<p class="sec-head__lead">If the answer you need is not here, ask it on the call — we would rather say no early.</p>
				</div>
				<div class="split__col">
					<div class="faq"><details class="faq__item"><summary>Do we have to take all five services?</summary><div class="faq__body"><p>No. Most clients start with a website and add search or WhatsApp once the site is live. The plan is written so services can be added without a rebuild.</p></div></details><details class="faq__item"><summary>Who writes the copy?</summary><div class="faq__body"><p>We do, from a structured interview, and you approve it. If you have a writer, we work with their draft and edit for the web.</p></div></details><details class="faq__item"><summary>How do you report?</summary><div class="faq__body"><p>One monthly document: what changed, what it produced, what is next, and the one number that matters for your business.</p></div></details><details class="faq__item"><summary>Can you work with our current site?</summary><div class="faq__body"><p>Yes, if the foundation is sound. If it is not, we say so with the evidence rather than selling a rebuild you do not need.</p></div></details><details class="faq__item"><summary>What happens if we stop?</summary><div class="faq__body"><p>Everything is yours — theme, code, hosting access, analytics, content. The last invoice includes a handover call.</p></div></details></div>
				</div>
			</div>
	</div>
</section>

<section class="section section--ink" aria-label="Client quote">
	<span class="grid-veil" aria-hidden="true"></span>
	<div class="container">
			<figure class="quote-slab">
				<span class="quote-slab__mark"><?php echo b4u_icon( 'quote', 'icon--lg' ); ?></span>
				<blockquote class="quote-slab__text">We changed vendors three times before this. The difference was not the design — it was that one team now owns the site, the follow-up and the reporting, so nobody can point at the other guy.</blockquote>
				<figcaption class="quote-slab__meta"><strong>Operations head</strong><span>Manufacturing business, Kanpur — engagement in progress</span></figcaption>
			</figure>
	</div>
</section>

<section class="cta-slab" aria-labelledby="closing-title">
	<div class="container">
		<div class="cta-slab__inner">
			<div>
				<p class="label">Next step</p>
				<h2 id="closing-title">Tell us what is not working.</h2>
				<p>A 20-minute call is usually enough to say whether we are the right partner — and what we would fix first.</p>
				<p class="cta-slab__contact">Prefer to write? support@build4u.in — answered within one business day.</p>
			</div>
			<div class="cta-slab__actions"><a class="btn btn--light" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>">Book the call<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a><a class="btn btn--outline-light" href="tel:+917007607191"><?php echo b4u_icon( 'phone', 'icon--xs' ); ?>+91 700 760 7191</a></div>
		</div>
	</div>
</section>

</div>

<?php
get_footer();
