<?php
/**
 * Template Name: Work & Case Studies
 *
 * Work page with three engagements and honest reporting standards.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<div class="page">
<section class="page-hero" aria-labelledby="page-title">
	<div class="container">
		<nav class="breadcrumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a><span class="breadcrumbs__sep" aria-hidden="true">/</span><span aria-current="page">Work</span></nav>
		<div class="page-hero__grid page-hero__grid--split">
			<div class="page-hero__copy">
				<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>Selected work</p>
				<h1 class="page-hero__title" id="page-title">Builds, integrations and campaigns — with the numbers that moved.</h1>
				<p class="page-hero__lead">A short list, described honestly. Names are withheld where clients asked; the numbers are the ones reported to them at the time.</p>
				<div class="btn-row"><a class="btn btn--primary" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>">Start a project<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a><a class="btn btn--secondary" href="<?php echo esc_url( b4u_page_url( 'services' ) ); ?>">See services</a></div>
				
			</div>
			<aside class="page-hero__aside"><div class="hero-facts"><div class="hero-fact"><span class="hero-fact__value">1.9s</span><span class="hero-fact__label">Fastest launch LCP on 4G</span></div><div class="hero-fact"><span class="hero-fact__value">3.4×</span><span class="hero-fact__label">Enquiry lift after WhatsApp setup</span></div><div class="hero-fact"><span class="hero-fact__value">4</span><span class="hero-fact__label">Systems joined in one build</span></div></div></aside>
		</div>
	</div>
</section>

<section class="section section--tight" aria-label="Work in numbers">
	<div class="container">
		<div class="metrics"><div class="metric"><span class="metric__value">11</span><span class="metric__label">Engagements in the last two years</span></div><div class="metric"><span class="metric__value">2</span><span class="metric__label">Rebuilds we advised against</span></div><div class="metric"><span class="metric__value">1.9s</span><span class="metric__label">Best launch LCP, 4G</span></div><div class="metric"><span class="metric__value">100%</span><span class="metric__label">Clients with a written handover</span></div></div>
	</div>
</section>

<section class="section" aria-labelledby="cases-title">
	<div class="container">

			<div class="section-head">
				<div>
					<p class="eyebrow">Case studies</p>
					<h2 class="section-head__title" id="cases-title">Three engagements, start to finish.</h2>
					<p class="section-head__lead">Each one began with the same question: where is the enquiry actually being lost?</p>
				</div>
				
			</div>
			<div class="case-grid">
				<article class="case">
					<div class="case__art"><svg viewBox="0 0 520 400" role="img" aria-label="Growth in enquiries over six months" focusable="false">
						<defs>
							<linearGradient id="b4u-case-1-bar" x1="0" y1="1" x2="0" y2="0">
								<stop offset="0" stop-color="#1d4ed8"/>
								<stop offset="1" stop-color="#67e8f9"/>
							</linearGradient>
						</defs>
						<g stroke="#a8b8cd" stroke-opacity=".14">
							<path d="M60 330h400"/><path d="M60 250h400"/><path d="M60 170h400"/><path d="M60 90h400"/>
						</g>
							<rect x="96" y="234" width="38" height="96" rx="8" fill="url(#b4u-case-1-bar)" opacity="0.45"/>
							<rect x="156" y="198" width="38" height="132" rx="8" fill="url(#b4u-case-1-bar)" opacity="0.54"/>
							<rect x="216" y="154" width="38" height="176" rx="8" fill="url(#b4u-case-1-bar)" opacity="0.63"/>
							<rect x="276" y="116" width="38" height="214" rx="8" fill="url(#b4u-case-1-bar)" opacity="0.72"/>
							<rect x="336" y="68" width="38" height="262" rx="8" fill="url(#b4u-case-1-bar)" opacity="0.81"/>
							<rect x="396" y="30" width="38" height="300" rx="8" fill="url(#b4u-case-1-bar)" opacity="0.90"/>
						<path d="M96 214 156 178 216 154 276 128 336 102 396 78" fill="none" stroke="#67e8f9" stroke-width="2" stroke-linecap="round"/>
						<text x="60" y="368" fill="#a8b8cd" font-size="11" letter-spacing="1.5" font-family="inherit">ILLUSTRATIVE SHAPE, NOT A CLIENT RESULT</text>
					</svg></div>
					<div class="case__body">
						<div class="case__tags"><span class="tag">Website4U</span><span class="tag">SEO4U</span></div>
						<h3>Interiors studio, Lucknow — rebuild plus search foundation</h3>
						<p>A six-year-old site on a marketplace theme, 5.4s on 4G, no schema and 40 duplicate titles. We rebuilt it on a custom theme, consolidated 62 pages into 18, and rebuilt the title and internal link structure before writing anything new.</p>
						<ul class="case__results"><li><strong>1.9s</strong><span>LCP, mid-range Android</span></li><li><strong>18</strong><span>Pages from 62, no traffic loss</span></li><li><strong>+140%</strong><span>Organic clicks in seven months</span></li></ul>
					</div>
				</article>
				<article class="case">
					<div class="case__art"><svg viewBox="0 0 650 300" role="img" aria-label="Enquiry path from advert to follow-up" focusable="false">
						<rect width="650" height="300" fill="none"/>
						<text x="0" y="60" fill="#a8b8cd" font-size="12" letter-spacing="2" font-family="inherit">ONE ENQUIRY PATH</text>
						<text x="0" y="100" fill="#eaf2fe" font-size="22" font-weight="600" font-family="inherit">Nothing falls between the steps</text>
							<g>
								<rect x="60" y="150" width="98" height="64" rx="14" fill="rgba(255,255,255,.06)" stroke="#3b82f6" stroke-opacity=".4"/>
								<text x="109" y="186" text-anchor="middle" fill="#eaf2fe" font-size="11.5" font-weight="600" font-family="inherit">Ad / Post</text>
							</g>
							<g stroke="#67e8f9" stroke-width="1.6" fill="none" stroke-linecap="round">
								<path d="M168 182h42"/>
								<path d="m204 177 6 5-6 5"/>
							</g>
							<g>
								<rect x="168" y="150" width="98" height="64" rx="14" fill="rgba(255,255,255,.06)" stroke="#3b82f6" stroke-opacity=".4"/>
								<text x="217" y="186" text-anchor="middle" fill="#eaf2fe" font-size="11.5" font-weight="600" font-family="inherit">Landing page</text>
							</g>
							<g stroke="#67e8f9" stroke-width="1.6" fill="none" stroke-linecap="round">
								<path d="M276 182h42"/>
								<path d="m312 177 6 5-6 5"/>
							</g>
							<g>
								<rect x="276" y="150" width="98" height="64" rx="14" fill="rgba(255,255,255,.06)" stroke="#3b82f6" stroke-opacity=".4"/>
								<text x="325" y="186" text-anchor="middle" fill="#eaf2fe" font-size="11.5" font-weight="600" font-family="inherit">WhatsApp</text>
							</g>
							<g stroke="#67e8f9" stroke-width="1.6" fill="none" stroke-linecap="round">
								<path d="M384 182h42"/>
								<path d="m420 177 6 5-6 5"/>
							</g>
							<g>
								<rect x="384" y="150" width="98" height="64" rx="14" fill="rgba(255,255,255,.06)" stroke="#3b82f6" stroke-opacity=".4"/>
								<text x="433" y="186" text-anchor="middle" fill="#eaf2fe" font-size="11.5" font-weight="600" font-family="inherit">CRM record</text>
							</g>
							<g stroke="#67e8f9" stroke-width="1.6" fill="none" stroke-linecap="round">
								<path d="M492 182h42"/>
								<path d="m528 177 6 5-6 5"/>
							</g>
							<g>
								<rect x="492" y="150" width="98" height="64" rx="14" fill="rgba(255,255,255,.06)" stroke="#3b82f6" stroke-opacity=".4"/>
								<text x="541" y="186" text-anchor="middle" fill="#eaf2fe" font-size="11.5" font-weight="600" font-family="inherit">Follow-up</text>
							</g>
						<path d="M60 240h520" stroke="#3b82f6" stroke-opacity=".3" stroke-dasharray="4 8"/>
						<text x="60" y="272" fill="#67e8f9" font-size="11" letter-spacing="1.5" font-family="inherit">MEASURED END TO END</text>
					</svg></div>
					<div class="case__body">
						<div class="case__tags"><span class="tag">WhatsApp4U</span><span class="tag">CRM & Integrations</span></div>
						<h3>Equipment dealer, Kanpur — one enquiry path across four systems</h3>
						<p>Enquiries arrived by form, phone and three WhatsApp numbers. We consolidated to one business number, logged every conversation against a record, and gave each enquiry an owner and a next date. No new software was purchased.</p>
						<ul class="case__results"><li><strong>3.4×</strong><span>Enquiries answered in-session</span></li><li><strong><10m</strong><span>Median first response</span></li><li><strong>1</strong><span>Record per customer</span></li></ul>
					</div>
				</article>
				<article class="case">
					<div class="case__art"><svg viewBox="0 0 520 400" role="img" aria-label="Nine page modules in one system" focusable="false">
						<g stroke="#a8b8cd" stroke-opacity=".12">
							<path d="M40 60h440"/><path d="M40 340h440"/>
						</g>
							<rect x="96" y="100" width="96" height="76" rx="12" fill="rgba(37,99,235,0.30)" stroke="#3b82f6" stroke-opacity=".35"/>
							<rect x="212" y="100" width="96" height="76" rx="12" fill="rgba(37,99,235,0.52)" stroke="#3b82f6" stroke-opacity=".35"/>
							<rect x="328" y="100" width="96" height="76" rx="12" fill="rgba(37,99,235,0.74)" stroke="#3b82f6" stroke-opacity=".35"/>
							<rect x="96" y="196" width="96" height="76" rx="12" fill="rgba(37,99,235,0.52)" stroke="#3b82f6" stroke-opacity=".35"/>
							<rect x="212" y="196" width="96" height="76" rx="12" fill="rgba(37,99,235,0.74)" stroke="#3b82f6" stroke-opacity=".35"/>
							<rect x="328" y="196" width="96" height="76" rx="12" fill="rgba(37,99,235,0.30)" stroke="#3b82f6" stroke-opacity=".35"/>
							<rect x="96" y="292" width="96" height="76" rx="12" fill="rgba(37,99,235,0.74)" stroke="#3b82f6" stroke-opacity=".35"/>
							<rect x="212" y="292" width="96" height="76" rx="12" fill="rgba(37,99,235,0.30)" stroke="#3b82f6" stroke-opacity=".35"/>
							<rect x="328" y="292" width="96" height="76" rx="12" fill="rgba(37,99,235,0.52)" stroke="#3b82f6" stroke-opacity=".35"/>
						<text x="96" y="368" fill="#67e8f9" font-size="11" letter-spacing="1.5" font-family="inherit">MODULES, NOT PAGES</text>
					</svg></div>
					<div class="case__body">
						<div class="case__tags"><span class="tag">Custom development</span><span class="tag">Marketing4U</span></div>
						<h3>Industrial supplier, Kanpur — quoting engine and paid search</h3>
						<p>Their quoting rules lived in a spreadsheet and a senior salesman's head. We built a configurator that produces a priced enquiry in four steps, then ran search ads against the same intent phrases the sales team hears on the phone.</p>
						<ul class="case__results"><li><strong>₹0</strong><span>Plugins added</span></li><li><strong>-38%</strong><span>Cost per qualified enquiry</span></li><li><strong>4 min</strong><span>Average quote prep, from 25</span></li></ul>
					</div>
				</article>
			</div>
	</div>
</section>

<section class="section" aria-labelledby="publish-title">
	<div class="container">

			<div class="split split--7-5" data-sticky-split>
				<div class="split__col">
				<div>
					<p class="eyebrow">What we publish</p>
					<h2 class="section-head__title" id="publish-title">We only show work where the client can still be called.</h2>
					<p class="section-head__lead">No logo walls of companies who never bought anything. Every engagement above can be referenced with permission, and two of the last eleven were projects we advised against starting.</p>
					<ul class="check-list"><li>Numbers as they were reported at the time</li><li>No invented percentages or stock case studies</li><li>Clients available as references after a scoping call</li></ul>
					<div class="btn-row"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>">Ask for a reference<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div>
				</div>
				</div>
				<div class="split__col">
				<div class="panel-stack">
					<h3 class="panel-stack__title">What the list does not show</h3>
					<ul class="panel-list panel-list--limit"><li><strong>The rebuild we talked a client out of</strong><span>Their site needed surgery, not a launch. It took two weeks and cost a fraction of a rebuild.</span></li><li><strong>The campaign we stopped</strong><span>Cost per lead crossed the agreed ceiling in week three. We paused and said so.</span></li><li><strong>The migration that slipped</strong><span>A four-week move took six because the old platform lied about its exports. The client heard it from us first.</span></li></ul>
					
				</div>
				</div>
			</div>
	</div>
</section>

<section class="section section--navy rail-band" aria-labelledby="process-title"><span class="band-mesh" aria-hidden="true"></span>
			<div class="container">
			<div class="section-head">
				<div>
					<p class="eyebrow">How an engagement runs</p>
					<h2 class="section-head__title" id="process-title">The same four steps, every time.</h2>
					<p class="section-head__lead">Small projects simply spend less time in each step.</p>
				</div>
				
			</div>
			<div class="rail"><div class="rail__step"><span class="rail__num" aria-hidden="true">01</span><h3>Understand</h3><p>A call and a written read of where enquiries are being lost.</p></div><div class="rail__step"><span class="rail__num" aria-hidden="true">02</span><h3>Plan</h3><p>Fixed scope, timeline, one primary action per page or campaign.</p></div><div class="rail__step"><span class="rail__num" aria-hidden="true">03</span><h3>Build</h3><p>Visible progress weekly, reviewed on real devices.</p></div><div class="rail__step"><span class="rail__num" aria-hidden="true">04</span><h3>Measure</h3><p>Launch, then a monthly read tied to enquiries.</p></div>
			</div>
			</div>
</section>

<section class="section" aria-labelledby="results-title">
	<div class="container">

			<div class="section-head">
				<div>
					<p class="eyebrow">Results</p>
					<h2 class="section-head__title" id="results-title">What we measure, and what we do not claim.</h2>
					<p class="section-head__lead">The honest version of a results table.</p>
				</div>
				
			</div>
			<div class="table-wrap">
				<table class="table">
					<thead><tr><th scope="col">Metric</th><th scope="col">What we report</th><th scope="col">What we do not claim</th></tr></thead>
					<tbody><tr><td>Speed</td><td>Real-device LCP and CLS</td><td>Lab-only scores</td></tr><tr><td>Search</td><td>Clicks, positions, enquiries</td><td>Rank guarantees</td></tr><tr><td>WhatsApp</td><td>Response time, answered rate</td><td>Message volume for its own sake</td></tr><tr><td>Paid</td><td>Cost per qualified lead</td><td>Impressions</td></tr><tr><td>Design</td><td>Task completion on real devices</td><td>Awards</td></tr></tbody>
				</table>
			</div>
			<p class="section-note">Where a number is illustrative — like the growth shape on this site — it is labelled as such.</p>
	</div>
</section>

<section class="section">
	<div class="container">
<div class="container--narrow">
<blockquote class="quote-block">
	<?php echo b4u_icon( 'quote', 'icon--lg' ); ?>
	<p>They showed us the numbers before the pretty pictures. That is when we decided to work with them.</p>
	<footer><strong>Managing director</strong><span>Engineering firm, Unnao — 2023</span></footer>
</blockquote></div>
	</div>
</section>

<section class="section section--ice" aria-labelledby="shapes-title">
	<div class="container">

			<div class="section-head">
				<div>
					<p class="eyebrow">Engagement shapes</p>
					<h2 class="section-head__title" id="shapes-title">Three ways clients start.</h2>
					<p class="section-head__lead">Most begin small and expand once the first stage holds.</p>
				</div>
				
			</div>
			<div class="card-grid card-grid--3">
			<article class="card card--lift" data-reveal>
				<span class="card__icon"><?php echo b4u_icon( 'bolt' ); ?></span>
				<h3 class="card__title">A single fix</h3>
				<p class="card__body">One page, one integration, one speed problem. Fixed scope, fixed price, judge us on something small.</p>
				<div class="card__footer"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'pricing' ) ); ?>">See pricing<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div>
			</article>
			<article class="card card--lift" data-reveal data-reveal-delay="1">
				<span class="card__icon"><?php echo b4u_icon( 'layout' ); ?></span>
				<h3 class="card__title">A build</h3>
				<p class="card__body">A new site with WhatsApp and the SEO foundation, delivered in four to six weeks.</p>
				<div class="card__footer"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'website4u' ) ); ?>">Website4U<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div>
			</article>
			<article class="card card--lift" data-reveal data-reveal-delay="2">
				<span class="card__icon"><?php echo b4u_icon( 'layers' ); ?></span>
				<h3 class="card__title">A programme</h3>
				<p class="card__body">Site, search, social and campaigns on one monthly plan with one report.</p>
				<div class="card__footer"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'ecosystem' ) ); ?>">The ecosystem<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div>
			</article>
			</div>
	</div>
</section>

<section class="section section--ice" aria-labelledby="faq-title">
	<div class="container">

			<div class="faq-block">
				<div class="faq-block__head">
					<p class="eyebrow">Questions</p>
					<h2 class="faq-block__title" id="faq-title">Work questions.</h2>
					<p class="section-head__lead">Usually asked before a reference call.</p>
				</div>
				<div class="faq-list">
				<details class="faq-item">
					<summary>Can we see the live sites?</summary>
					<div class="faq-item__body"><p>Yes, for the builds where the client is happy to be named. Ask on the call and we will send the links.</p></div>
				</details>
				<details class="faq-item">
					<summary>Are the numbers audited?</summary>
					<div class="faq-item__body"><p>They are the figures reported to the client at the time, from Search Console or their own records. We do not publish estimates.</p></div>
				</details>
				<details class="faq-item">
					<summary>Do you sign NDAs?</summary>
					<div class="faq-item__body"><p>Yes. Several engagements here are described without names for that reason.</p></div>
				</details>
				<details class="faq-item">
					<summary>How recent is the work?</summary>
					<div class="faq-item__body"><p>Everything on this page is from the last two years. Older work is available on request.</p></div>
				</details>
				<details class="faq-item">
					<summary>Will you show our project here?</summary>
					<div class="faq-item__body"><p>Only with written permission, and never with numbers we cannot source.</p></div>
				</details>
				</div>
			</div>
	</div>
</section>

<section class="closing" aria-labelledby="closing-title">
	<div class="closing__media" aria-hidden="true"><span class="band-mesh" aria-hidden="true"></span></div>
	<div class="container">
		<h2 id="closing-title">Your project could be the next one on this page.</h2>
		<p>Tell us what is not working. If we are not the right team, we will say so and point you somewhere better.</p>
		<div class="closing__actions"><a class="btn btn--light" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>">Start the conversation<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div>
		<p class="closing__contact">support@build4u.in · +91 700 760 7191</p>
	</div>
</section>

</div>

<?php
get_footer();
