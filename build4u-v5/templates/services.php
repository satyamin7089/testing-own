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
				<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>Services</p>
				<h1 class="page-hero__title" id="page-title">Five disciplines. One team accountable for all of them.</h1>
				<p class="page-hero__lead">Build4U builds the website, runs the WhatsApp channel, earns the search visibility, keeps the social presence honest and measures the campaigns — with one plan, one report and one person to call.</p>
				<div class="btn-row"><a class="btn btn--primary" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>">Book a 20-minute call<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a><a class="btn btn--secondary" href="<?php echo esc_url( b4u_page_url( 'pricing' ) ); ?>">See pricing</a></div>
				
			</div>
			<aside class="page-hero__aside"><div class="hero-facts"><div class="hero-fact"><span class="hero-fact__value">5</span><span class="hero-fact__label">Disciplines in one team</span></div><div class="hero-fact"><span class="hero-fact__value">1</span><span class="hero-fact__label">Plan and one invoice</span></div><div class="hero-fact"><span class="hero-fact__value">0</span><span class="hero-fact__label">Plugins in the build</span></div></div></aside>
		</div>
	</div>
</section>

<section class="section section--tight" aria-label="Service standards">
	<div class="container">
		<div class="metrics"><div class="metric"><span class="metric__value">2s</span><span class="metric__label">Page target on a real 4G profile</span></div><div class="metric"><span class="metric__value">44px</span><span class="metric__label">Minimum tap target, every breakpoint</span></div><div class="metric"><span class="metric__value">1</span><span class="metric__label">Team for site, search and follow-up</span></div><div class="metric"><span class="metric__value">90</span><span class="metric__label">Days to first honest search read</span></div></div>
	</div>
</section>

<section class="section" aria-labelledby="why-one-title">
	<div class="container">

			<div class="split split--7-5" data-sticky-split>
				<div class="split__col">
				<div>
					<p class="eyebrow">Why one partner</p>
					<h2 class="section-head__title" id="why-one-title">Four vendors is how good work gets lost.</h2>
					<p class="section-head__lead">Each specialist does a competent job, then hands over a gap: the site is beautiful but slow, the ads land on a page nobody optimised, the leads sit in an inbox nobody owns. Nothing is broken, and nothing works either.</p>
					<ul class="check-list"><li>One brief, one timeline, one accountable team</li><li>Website, search, social and WhatsApp share the same message</li><li>Every month ends with a written read of what changed</li></ul>
					<div class="btn-row"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'ecosystem' ) ); ?>">See how the five connect<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div>
				</div>
				</div>
				<div class="split__col">
				<div class="panel-stack">
					<h3 class="panel-stack__title">What that removes</h3>
					<ul class="panel-list panel-list--check"><li><strong>The handover gap</strong><span>No “that is the developer's part” between the site and the campaign.</span></li><li><strong>Duplicate spend</strong><span>One content plan feeding site, social and email — not three.</span></li><li><strong>Reporting theatre</strong><span>Numbers tied to enquiries, not impressions.</span></li></ul>
					
				</div>
				</div>
			</div>
	</div>
</section>

<section class="section" aria-labelledby="five-title">
	<div class="container">

			<div class="section-head">
				<div>
					<p class="eyebrow">The five</p>
					<h2 class="section-head__title" id="five-title">What each discipline actually delivers.</h2>
					<p class="section-head__lead">Every service below is run by the same team and reported in the same monthly document. Start with one, add the rest when the first is working.</p>
				</div>
				
			</div>
			<div class="card-grid card-grid--3">
			<article class="card card--lift" data-reveal>
				<span class="card__icon"><?php echo b4u_icon( 'layout' ); ?></span>
				<h3 class="card__title">Website4U</h3>
				<p class="card__body">Custom themes, sub-two-second targets, WhatsApp and form capture built in — no page builder to fight later.</p>
				
			</article>
			<article class="card card--lift" data-reveal data-reveal-delay="1">
				<span class="card__icon"><?php echo b4u_icon( 'message' ); ?></span>
				<h3 class="card__title">WhatsApp4U</h3>
				<p class="card__body">Business API setup, catalogues, quick replies and an inbox your team can actually keep up with.</p>
				
			</article>
			<article class="card card--lift" data-reveal data-reveal-delay="2">
				<span class="card__icon"><?php echo b4u_icon( 'search' ); ?></span>
				<h3 class="card__title">SEO4U</h3>
				<p class="card__body">Technical fixes first, then pages mapped to what your buyers search — with a monthly visibility read.</p>
				
			</article>
			<article class="card card--lift" data-reveal data-reveal-delay="3">
				<span class="card__icon"><?php echo b4u_icon( 'share' ); ?></span>
				<h3 class="card__title">SMO4U</h3>
				<p class="card__body">A calendar, a monthly approval loop and creative that looks like your business, not a stock library.</p>
				
			</article>
			<article class="card card--lift" data-reveal data-reveal-delay="4">
				<span class="card__icon"><?php echo b4u_icon( 'mail' ); ?></span>
				<h3 class="card__title">Marketing4U</h3>
				<p class="card__body">Email, remarketing and paid search measured against enquiries and cost per lead, not clicks.</p>
				
			</article>
			<article class="card card--lift" data-reveal data-reveal-delay="5">
				<span class="card__icon"><?php echo b4u_icon( 'puzzle' ); ?></span>
				<h3 class="card__title">CRM & Integrations</h3>
				<p class="card__body">The tools you already pay for, connected: one enquiry record, one follow-up owner, one source of truth.</p>
				
			</article>
			</div>
	</div>
</section>

<section class="section section--navy" aria-labelledby="hub-title">
	<span class="band-mesh" aria-hidden="true"></span>
	<div class="container">
			<div class="diagram-band">
				<div class="diagram-band__copy">
					<p class="eyebrow eyebrow--light"><span class="eyebrow__dot" aria-hidden="true"></span>One system</p>
					<h2 id="hub-title">Nothing is bolted on afterwards.</h2>
					<p>Each service writes into the same record. A WhatsApp reply, a form, a call note and a campaign source end up on one timeline — which is the only way follow-up stops depending on somebody's memory.</p>
					<ul class="diagram-legend"><li><span class="diagram__dot" aria-hidden="true"></span><strong>Capture</strong><span>Site, WhatsApp and campaigns write one enquiry record.</span></li><li><span class="diagram__dot" aria-hidden="true"></span><strong>Qualify</strong><span>Service interest, budget band and source travel with it.</span></li><li><span class="diagram__dot" aria-hidden="true"></span><strong>Follow up</strong><span>One owner, one next action, visible to the team.</span></li><li><span class="diagram__dot" aria-hidden="true"></span><strong>Measure</strong><span>Monthly numbers trace back to the same record.</span></li></ul>
				</div>
				<div class="diagram-band__art"><svg viewBox="0 0 640 540" role="img" aria-label="Five services connected to one core" focusable="false">
						<defs>
							<radialGradient id="b4u-hub-core" cx="50%" cy="45%" r="55%">
								<stop offset="0" stop-color="#93c5fd"/>
								<stop offset=".55" stop-color="#2563eb"/>
								<stop offset="1" stop-color="#0f1b2d"/>
							</radialGradient>
							<radialGradient id="b4u-hub-halo" cx="50%" cy="50%" r="50%">
								<stop offset="0" stop-color="#2563eb" stop-opacity=".55"/>
								<stop offset="1" stop-color="#2563eb" stop-opacity="0"/>
							</radialGradient>
						</defs>
						<circle cx="320" cy="262" r="250" fill="url(#b4u-hub-halo)"/>
						<g fill="none" stroke="#a8b8cd" stroke-opacity=".28">
							<circle cx="320" cy="262" r="190"/>
							<circle cx="320" cy="262" r="128" stroke-dasharray="4 8"/>
							<circle cx="320" cy="262" r="252" stroke-opacity=".14"/>
						</g>
						<g stroke="#3b82f6" stroke-opacity=".5" stroke-width="1.5">
							<line x1="320" y1="262" x2="320" y2="78"/>
							<line x1="320" y1="262" x2="513" y2="214"/>
							<line x1="320" y1="262" x2="440" y2="438"/>
							<line x1="320" y1="262" x2="200" y2="438"/>
							<line x1="320" y1="262" x2="127" y2="214"/>
						</g>
						<circle cx="320" cy="262" r="86" fill="url(#b4u-hub-core)"/>
						<circle cx="320" cy="262" r="86" fill="none" stroke="#fff" stroke-opacity=".35"/>
						<text x="320" y="258" text-anchor="middle" fill="#fff" font-size="15" font-weight="600" font-family="inherit">One</text>
						<text x="320" y="278" text-anchor="middle" fill="#dbe7fb" font-size="15" font-weight="600" font-family="inherit">system</text>
							<g class="orbit-node">
								<circle cx="320" cy="78" r="34" fill="rgba(37,99,235,.18)" stroke="#3b82f6" stroke-opacity=".45"/>
								<circle cx="320" cy="78" r="6" fill="#67e8f9"/>
								<text x="320" y="132" text-anchor="middle" fill="#a8b8cd" font-size="13" font-family="inherit">Website</text>
							</g>
							<g class="orbit-node">
								<circle cx="513" cy="214" r="34" fill="rgba(37,99,235,.18)" stroke="#3b82f6" stroke-opacity=".45"/>
								<circle cx="513" cy="214" r="6" fill="#67e8f9"/>
								<text x="513" y="268" text-anchor="middle" fill="#a8b8cd" font-size="13" font-family="inherit">WhatsApp</text>
							</g>
							<g class="orbit-node">
								<circle cx="440" cy="438" r="34" fill="rgba(37,99,235,.18)" stroke="#3b82f6" stroke-opacity=".45"/>
								<circle cx="440" cy="438" r="6" fill="#67e8f9"/>
								<text x="440" y="492" text-anchor="middle" fill="#a8b8cd" font-size="13" font-family="inherit">Search</text>
							</g>
							<g class="orbit-node">
								<circle cx="200" cy="438" r="34" fill="rgba(37,99,235,.18)" stroke="#3b82f6" stroke-opacity=".45"/>
								<circle cx="200" cy="438" r="6" fill="#67e8f9"/>
								<text x="200" y="492" text-anchor="middle" fill="#a8b8cd" font-size="13" font-family="inherit">Social</text>
							</g>
							<g class="orbit-node">
								<circle cx="127" cy="214" r="34" fill="rgba(37,99,235,.18)" stroke="#3b82f6" stroke-opacity=".45"/>
								<circle cx="127" cy="214" r="6" fill="#67e8f9"/>
								<text x="127" y="268" text-anchor="middle" fill="#a8b8cd" font-size="13" font-family="inherit">Email</text>
							</g>
					</svg></div>
			</div>
	</div>
</section>

<section class="section section--navy rail-band" aria-labelledby="process-title"><span class="band-mesh" aria-hidden="true"></span>
			<div class="container">
			<div class="section-head">
				<div>
					<p class="eyebrow">How we work</p>
					<h2 class="section-head__title" id="process-title">Four steps, no mystery.</h2>
					<p class="section-head__lead">The same sequence on a five-page site and on a full programme. What changes is the depth, not the process.</p>
				</div>
				
			</div>
			<div class="rail"><div class="rail__step"><span class="rail__num" aria-hidden="true">01</span><h3>Understand</h3><p>A 20-minute call and a written read of what is working, what is leaking and what it costs.</p></div><div class="rail__step"><span class="rail__num" aria-hidden="true">02</span><h3>Plan</h3><p>Scope, timeline, one primary action per page and a fixed quote split into build and monthly.</p></div><div class="rail__step"><span class="rail__num" aria-hidden="true">03</span><h3>Build</h3><p>Design and code reviewed on real devices at every breakpoint, with the copy approved before launch.</p></div><div class="rail__step"><span class="rail__num" aria-hidden="true">04</span><h3>Grow</h3><p>Launch, measure, then monthly work against enquiries with a report you can read in five minutes.</p></div>
			</div>
			</div>
</section>

<section class="section" aria-labelledby="scope-title">
	<div class="container">

			<div class="section-head">
				<div>
					<p class="eyebrow">Scope</p>
					<h2 class="section-head__title" id="scope-title">What is included, what is quoted separately.</h2>
					<p class="section-head__lead">No line item appears on an invoice without being on this table first.</p>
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

<section class="section section--ice" aria-labelledby="fit-title">
	<div class="container">

			<div class="section-head">
				<div>
					<p class="eyebrow">Fit</p>
					<h2 class="section-head__title" id="fit-title">Who this works for — and who it does not.</h2>
					<p class="section-head__lead">Being honest about fit saves both sides a month.</p>
				</div>
				
			</div>
			<div class="card-grid card-grid--3">
			<article class="card card--lift" data-reveal>
				<span class="card__icon"><?php echo b4u_icon( 'users' ); ?></span>
				<h3 class="card__title">Good fit</h3>
				<p class="card__body">Owner-run businesses with a real offer, a phone that gets answered, and patience for a six-month search curve.</p>
				
			</article>
			<article class="card card--lift" data-reveal data-reveal-delay="1">
				<span class="card__icon"><?php echo b4u_icon( 'bolt' ); ?></span>
				<h3 class="card__title">Also a good fit</h3>
				<p class="card__body">Teams replacing four vendors who want one plan and one report, even if the scope grows in stages.</p>
				
			</article>
			<article class="card card--lift" data-reveal data-reveal-delay="2">
				<span class="card__icon"><?php echo b4u_icon( 'filter' ); ?></span>
				<h3 class="card__title">Not a good fit</h3>
				<p class="card__body">Anyone who needs page one in fifteen days, a ₹9,999 “complete package”, or a site nobody will update.</p>
				
			</article>
			</div>
	</div>
</section>

<section class="section section--ice" aria-labelledby="ninety-title">
	<div class="container">

			<div class="section-head">
				<div>
					<p class="eyebrow">First 90 days</p>
					<h2 class="section-head__title" id="ninety-title">What a first quarter looks like.</h2>
					<p class="section-head__lead">A realistic order of events for a Growth-scope engagement. SEO work starts on day one because it takes the longest to mature.</p>
				</div>
				
			</div>
			<ol class="timeline">
				<li class="timeline__item">
					<span class="timeline__marker" aria-hidden="true"></span>
					<div>
						<h3>Week 1 — Discovery</h3>
						<p>Call, access, analytics audit, written read with the three things we would fix first.</p>
					</div>
				</li>
				<li class="timeline__item">
					<span class="timeline__marker" aria-hidden="true"></span>
					<div>
						<h3>Week 2 — Plan</h3>
						<p>Sitemap, page-by-page actions, copy owners, fixed quote and a launch date.</p>
					</div>
				</li>
				<li class="timeline__item">
					<span class="timeline__marker" aria-hidden="true"></span>
					<div>
						<h3>Weeks 3–6 — Build</h3>
						<p>Design and build in the open, reviewed on real devices, WhatsApp and forms wired and tested.</p>
					</div>
				</li>
				<li class="timeline__item">
					<span class="timeline__marker" aria-hidden="true"></span>
					<div>
						<h3>Week 7 — Launch</h3>
						<p>Redirects, search console, schema, speed budget checked on 4G before the switch.</p>
					</div>
				</li>
				<li class="timeline__item">
					<span class="timeline__marker" aria-hidden="true"></span>
					<div>
						<h3>Weeks 8–12 — First read</h3>
						<p>Search movement, enquiry sources, WhatsApp response times — and a decision on month four.</p>
					</div>
				</li>
			</ol>
	</div>
</section>

<section class="section section--ice" aria-labelledby="faq-title">
	<div class="container">

			<div class="faq-block">
				<div class="faq-block__head">
					<p class="eyebrow">Questions</p>
					<h2 class="faq-block__title" id="faq-title">Questions we get before the first call.</h2>
					<p class="section-head__lead">If the answer you need is not here, ask it on the call — we would rather say no early.</p>
				</div>
				<div class="faq-list">
				<details class="faq-item">
					<summary>Do we have to take all five services?</summary>
					<div class="faq-item__body"><p>No. Most clients start with a website and add search or WhatsApp once the site is live. The plan is written so services can be added without a rebuild.</p></div>
				</details>
				<details class="faq-item">
					<summary>Who writes the copy?</summary>
					<div class="faq-item__body"><p>We do, from a structured interview, and you approve it. If you have a writer, we work with their draft and edit for the web.</p></div>
				</details>
				<details class="faq-item">
					<summary>How do you report?</summary>
					<div class="faq-item__body"><p>One monthly document: what changed, what it produced, what is next, and the one number that matters for your business.</p></div>
				</details>
				<details class="faq-item">
					<summary>Can you work with our current site?</summary>
					<div class="faq-item__body"><p>Yes, if the foundation is sound. If it is not, we say so with the evidence rather than selling a rebuild you do not need.</p></div>
				</details>
				<details class="faq-item">
					<summary>What happens if we stop?</summary>
					<div class="faq-item__body"><p>Everything is yours — theme, code, hosting access, analytics, content. The last invoice includes a handover call.</p></div>
				</details>
				</div>
			</div>
	</div>
</section>

<section class="section section--navy" aria-label="Client quote">
	<div class="container">
		
<blockquote class="quote-block">
	<?php echo b4u_icon( 'quote', 'icon--lg' ); ?>
	<p>We changed vendors three times before this. The difference was not the design — it was that one team now owns the site, the follow-up and the reporting, so nobody can point at the other guy.</p>
	<footer><strong>Operations head</strong><span>Manufacturing business, Kanpur — engagement in progress</span></footer>
</blockquote>
	</div>
</section>

<section class="closing" aria-labelledby="closing-title">
	<div class="closing__media" aria-hidden="true"><span class="band-mesh" aria-hidden="true"></span></div>
	<div class="container">
		<h2 id="closing-title">Tell us what is not working.</h2>
		<p>A 20-minute call is usually enough to say whether we are the right partner — and what we would fix first.</p>
		<div class="closing__actions"><a class="btn btn--light" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>">Book the call<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a><a class="btn btn--outline-light" href="tel:+917007607191"><?php echo b4u_icon( 'phone', 'icon--xs' ); ?>+91 700 760 7191</a></div>
		<p class="closing__contact">Prefer to write? support@build4u.in — answered within one business day.</p>
	</div>
</section>

</div>

<?php
get_footer();
