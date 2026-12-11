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
				<p class="label">Selected work</p>
				<h1 class="page-hero__title" id="page-title">Builds, integrations and campaigns — with the numbers that moved.</h1>
				<p class="page-hero__lead">A short list, described honestly. Names are withheld where clients asked; the numbers are the ones reported to them at the time.</p>
				<div class="btn-row"><a class="btn btn--primary" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>">Start a project<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a><a class="btn btn--secondary" href="<?php echo esc_url( b4u_page_url( 'services' ) ); ?>">See services</a></div>
				
			</div>
			<aside class="page-hero__aside"><p class="panel__title">At a glance</p><div class="facts"><div class="fact"><span class="fact__value">1.9s</span><span class="fact__label">Fastest launch LCP on 4G</span></div><div class="fact"><span class="fact__value">3.4×</span><span class="fact__label">Enquiry lift after WhatsApp setup</span></div><div class="fact"><span class="fact__value">4</span><span class="fact__label">Systems joined in one build</span></div></div></aside>
		</div>
	</div>
</section>

<section class="section section--tight" aria-label="Work in numbers">
	<div class="container">
			<p class="label">Work in numbers</p>
			<div class="stat-strip"><div class="stat"><span class="stat__value">11</span><span class="stat__label">Engagements in the last two years</span></div><div class="stat"><span class="stat__value">2</span><span class="stat__label">Rebuilds we advised against</span></div><div class="stat"><span class="stat__value">1.9s</span><span class="stat__label">Best launch LCP, 4G</span></div><div class="stat"><span class="stat__value">100%</span><span class="stat__label">Clients with a written handover</span></div></div>
	</div>
</section>

<section class="section" aria-labelledby="cases-title">
	<div class="container">

			<div class="sec-head">
				<div>
					<p class="sec-head__index"><span>01</span>Case studies</p>
					<h2 class="sec-head__title" id="cases-title">Three engagements, start to finish.</h2>
					<p class="sec-head__lead">Each one began with the same question: where is the enquiry actually being lost?</p>
				</div>
				
			</div>
			<div class="case-list">
				<article class="case">
					<div class="case__art"><svg viewBox="0 0 520 380" role="img" aria-label="Enquiry growth over six months" focusable="false">
						<rect width="520" height="380" fill="#0e1411"/>
						<g stroke="#f4f1e9" stroke-opacity=".1">
							<path d="M60 300h400"/><path d="M60 240h400"/><path d="M60 180h400"/><path d="M60 120h400"/><path d="M60 60h400"/>
						</g>
							<rect x="96" y="230" width="34" height="70" fill="#b45f2b" opacity="0.35"/>
							<rect x="156" y="196" width="34" height="104" fill="#b45f2b" opacity="0.46"/>
							<rect x="216" y="160" width="34" height="140" fill="#b45f2b" opacity="0.57"/>
							<rect x="276" y="124" width="34" height="176" fill="#b45f2b" opacity="0.68"/>
							<rect x="336" y="92" width="34" height="208" fill="#b45f2b" opacity="0.79"/>
							<rect x="396" y="64" width="34" height="236" fill="#b45f2b" opacity="0.90"/>
						<path d="M113 210 173 176 233 148 293 122 353 100 413 78" fill="none" stroke="#f4f1e9" stroke-opacity=".55" stroke-width="1.2"/>
						<g fill="#f4f1e9">
							<circle cx="113" cy="210" r="2.6"/><circle cx="173" cy="176" r="2.6"/><circle cx="233" cy="148" r="2.6"/>
							<circle cx="293" cy="122" r="2.6"/><circle cx="353" cy="100" r="2.6"/><circle cx="413" cy="78" r="2.6"/>
						</g>
						<text x="60" y="344" fill="#8b938a" font-size="9" letter-spacing="1.8" font-family="inherit">FIG. 04 — ILLUSTRATIVE SHAPE, NOT A CLIENT RESULT</text>
					</svg></div>
					<div>
						<div class="case__tags"><span class="tag">Website4U</span><span class="tag">SEO4U</span></div>
						<h3 class="case__title">Interiors studio, Lucknow — rebuild plus search foundation</h3>
						<p class="case__body">A six-year-old site on a marketplace theme, 5.4s on 4G, no schema and 40 duplicate titles. We rebuilt it on a custom theme, consolidated 62 pages into 18, and rebuilt the title and internal link structure before writing anything new.</p>
						<ul class="case__results"><li><strong>1.9s</strong><span>LCP, mid-range Android</span></li><li><strong>18</strong><span>Pages from 62, no traffic loss</span></li><li><strong>+140%</strong><span>Organic clicks in seven months</span></li></ul>
					</div>
				</article>
				<article class="case">
					<div class="case__art"><svg viewBox="0 0 640 300" role="img" aria-label="Enquiry path from advert to follow-up" focusable="false">
						<rect width="640" height="300" fill="#0e1411"/>
						<text x="40" y="56" fill="#f4f1e9" font-size="9" letter-spacing="2.4" font-family="inherit">ONE ENQUIRY PATH</text>
						<text x="40" y="86" fill="#f4f1e9" font-size="16" font-family="inherit">Nothing falls between the steps</text>
							<g>
								<text x="40" y="120" fill="#d9a077" font-size="9" letter-spacing="1.4" font-family="inherit">01</text>
								<rect x="40" y="132" width="96" height="54" fill="none" stroke="#f4f1e9" stroke-opacity=".26"/>
								<text x="52" y="164" fill="#f4f1e9" font-size="11" font-family="inherit">Ad / post</text>
							</g>
							<path d="M136 159h20" stroke="#b45f2b" stroke-opacity=".7"/>
							<path d="M152 155l5 4-5 4" fill="none" stroke="#b45f2b" stroke-opacity=".7"/>
							<g>
								<text x="156" y="120" fill="#d9a077" font-size="9" letter-spacing="1.4" font-family="inherit">02</text>
								<rect x="156" y="132" width="96" height="54" fill="none" stroke="#f4f1e9" stroke-opacity=".26"/>
								<text x="168" y="164" fill="#f4f1e9" font-size="11" font-family="inherit">Landing page</text>
							</g>
							<path d="M252 159h20" stroke="#b45f2b" stroke-opacity=".7"/>
							<path d="M268 155l5 4-5 4" fill="none" stroke="#b45f2b" stroke-opacity=".7"/>
							<g>
								<text x="272" y="120" fill="#d9a077" font-size="9" letter-spacing="1.4" font-family="inherit">03</text>
								<rect x="272" y="132" width="96" height="54" fill="none" stroke="#f4f1e9" stroke-opacity=".26"/>
								<text x="284" y="164" fill="#f4f1e9" font-size="11" font-family="inherit">WhatsApp</text>
							</g>
							<path d="M368 159h20" stroke="#b45f2b" stroke-opacity=".7"/>
							<path d="M384 155l5 4-5 4" fill="none" stroke="#b45f2b" stroke-opacity=".7"/>
							<g>
								<text x="388" y="120" fill="#d9a077" font-size="9" letter-spacing="1.4" font-family="inherit">04</text>
								<rect x="388" y="132" width="96" height="54" fill="none" stroke="#f4f1e9" stroke-opacity=".26"/>
								<text x="400" y="164" fill="#f4f1e9" font-size="11" font-family="inherit">CRM record</text>
							</g>
							<path d="M484 159h20" stroke="#b45f2b" stroke-opacity=".7"/>
							<path d="M500 155l5 4-5 4" fill="none" stroke="#b45f2b" stroke-opacity=".7"/>
							<g>
								<text x="504" y="120" fill="#d9a077" font-size="9" letter-spacing="1.4" font-family="inherit">05</text>
								<rect x="504" y="132" width="96" height="54" fill="none" stroke="#f4f1e9" stroke-opacity=".26"/>
								<text x="516" y="164" fill="#f4f1e9" font-size="11" font-family="inherit">Follow-up</text>
							</g>
						<path d="M40 220h560" stroke="#f4f1e9" stroke-opacity=".16" stroke-dasharray="2 6"/>
						<text x="40" y="252" fill="#8b938a" font-size="10" letter-spacing="1.6" font-family="inherit">FIG. 03 — MEASURED END TO END</text>
					</svg></div>
					<div>
						<div class="case__tags"><span class="tag">WhatsApp4U</span><span class="tag">CRM & Integrations</span></div>
						<h3 class="case__title">Equipment dealer, Kanpur — one enquiry path across four systems</h3>
						<p class="case__body">Enquiries arrived by form, phone and three WhatsApp numbers. We consolidated to one business number, logged every conversation against a record, and gave each enquiry an owner and a next date. No new software was purchased.</p>
						<ul class="case__results"><li><strong>3.4×</strong><span>Enquiries answered in-session</span></li><li><strong><10m</strong><span>Median first response</span></li><li><strong>1</strong><span>Record per customer</span></li></ul>
					</div>
				</article>
				<article class="case">
					<div class="case__art"><svg viewBox="0 0 520 380" role="img" aria-label="Nine page modules in one system" focusable="false">
						<rect width="520" height="380" fill="#0e1411"/>
							<rect x="100" y="84" width="88" height="70" fill="#b45f2b" fill-opacity=".55" stroke="#f4f1e9" stroke-opacity=".22"/>
							<rect x="212" y="84" width="88" height="70" fill="none" fill-opacity=".2" stroke="#f4f1e9" stroke-opacity=".22"/>
							<rect x="324" y="84" width="88" height="70" fill="none" fill-opacity=".2" stroke="#f4f1e9" stroke-opacity=".22"/>
							<rect x="100" y="172" width="88" height="70" fill="none" fill-opacity=".2" stroke="#f4f1e9" stroke-opacity=".22"/>
							<rect x="212" y="172" width="88" height="70" fill="none" fill-opacity=".2" stroke="#f4f1e9" stroke-opacity=".22"/>
							<rect x="324" y="172" width="88" height="70" fill="none" fill-opacity=".2" stroke="#f4f1e9" stroke-opacity=".22"/>
							<rect x="100" y="260" width="88" height="70" fill="none" fill-opacity=".2" stroke="#f4f1e9" stroke-opacity=".22"/>
							<rect x="212" y="260" width="88" height="70" fill="none" fill-opacity=".2" stroke="#f4f1e9" stroke-opacity=".22"/>
							<rect x="324" y="260" width="88" height="70" fill="#b45f2b" fill-opacity=".55" stroke="#f4f1e9" stroke-opacity=".22"/>
						<text x="40" y="344" fill="#8b938a" font-size="9" letter-spacing="1.8" font-family="inherit">FIG. 05 — MODULES, NOT PAGES</text>
					</svg></div>
					<div>
						<div class="case__tags"><span class="tag">Custom development</span><span class="tag">Marketing4U</span></div>
						<h3 class="case__title">Industrial supplier, Kanpur — quoting engine and paid search</h3>
						<p class="case__body">Their quoting rules lived in a spreadsheet and a senior salesman's head. We built a configurator that produces a priced enquiry in four steps, then ran search ads against the same intent phrases the sales team hears on the phone.</p>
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
				<div class="split__body">
					<p class="sec-head__index"><span>02</span>What we publish</p>
					<h2 class="sec-head__title" id="publish-title">We only show work where the client can still be called.</h2>
					<p class="sec-head__lead">No logo walls of companies who never bought anything. Every engagement above can be referenced with permission, and two of the last eleven were projects we advised against starting.</p>
					<ul class="check-list"><li>Numbers as they were reported at the time</li><li>No invented percentages or stock case studies</li><li>Clients available as references after a scoping call</li></ul>
					<div class="split__link"><div class="btn-row"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>">Ask for a reference<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div></div>
				</div>
				</div>
				<div class="split__col">
				<div class="panel">
					<p class="panel__title">What the list does not show</p>
					<ul class="panel-list"><li><strong>The rebuild we talked a client out of</strong><span>Their site needed surgery, not a launch. It took two weeks and cost a fraction of a rebuild.</span></li><li><strong>The campaign we stopped</strong><span>Cost per lead crossed the agreed ceiling in week three. We paused and said so.</span></li><li><strong>The migration that slipped</strong><span>A four-week move took six because the old platform lied about its exports. The client heard it from us first.</span></li></ul>
					
				</div>
				</div>
			</div>
	</div>
</section>

<section class="section section--ink" aria-labelledby="process-title"><span class="grid-veil" aria-hidden="true"></span>
		<div class="container">
			<div class="sec-head">
				<div>
					<p class="sec-head__index"><span>03</span>How an engagement runs</p>
					<h2 class="sec-head__title" id="process-title">The same four steps, every time.</h2>
					<p class="sec-head__lead">Small projects simply spend less time in each step.</p>
				</div>
				
			</div>
			<div class="step-list"><div class="step"><span class="step__num">01</span><h3 class="step__title">Understand</h3><p class="step__body">A call and a written read of where enquiries are being lost.</p></div><div class="step"><span class="step__num">02</span><h3 class="step__title">Plan</h3><p class="step__body">Fixed scope, timeline, one primary action per page or campaign.</p></div><div class="step"><span class="step__num">03</span><h3 class="step__title">Build</h3><p class="step__body">Visible progress weekly, reviewed on real devices.</p></div><div class="step"><span class="step__num">04</span><h3 class="step__title">Measure</h3><p class="step__body">Launch, then a monthly read tied to enquiries.</p></div>
			</div>
		</div>
</section>

<section class="section" aria-labelledby="results-title">
	<div class="container">

			<div class="sec-head">
				<div>
					<p class="sec-head__index"><span>04</span>Results</p>
					<h2 class="sec-head__title" id="results-title">What we measure, and what we do not claim.</h2>
					<p class="sec-head__lead">The honest version of a results table.</p>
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

<section class="section section--paper" aria-label="Client quote">
	<div class="container">
			<figure class="quote-slab">
				<span class="quote-slab__mark"><?php echo b4u_icon( 'quote', 'icon--lg' ); ?></span>
				<blockquote class="quote-slab__text">They showed us the numbers before the pretty pictures. That is when we decided to work with them.</blockquote>
				<figcaption class="quote-slab__meta"><strong>Managing director</strong><span>Engineering firm, Unnao — 2023</span></figcaption>
			</figure>
	</div>
</section>

<section class="section section--paper" aria-labelledby="shapes-title">
	<div class="container">

			<div class="sec-head">
				<div>
					<p class="sec-head__index"><span>05</span>Engagement shapes</p>
					<h2 class="sec-head__title" id="shapes-title">Three ways clients start.</h2>
					<p class="sec-head__lead">Most begin small and expand once the first stage holds.</p>
				</div>
				
			</div>
			<div class="plate-grid">
				<article class="plate" data-reveal>
					<div class="plate__top"><span>01</span><span class="plate__icon"><?php echo b4u_icon( 'bolt' ); ?></span></div>
					<h3 class="plate__title">A single fix</h3>
					<p class="plate__body">One page, one integration, one speed problem. Fixed scope, fixed price, judge us on something small.</p>
					<div class="plate__foot"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'pricing' ) ); ?>">See pricing<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div>
				</article>
				<article class="plate" data-reveal data-reveal-delay="1">
					<div class="plate__top"><span>02</span><span class="plate__icon"><?php echo b4u_icon( 'layout' ); ?></span></div>
					<h3 class="plate__title">A build</h3>
					<p class="plate__body">A new site with WhatsApp and the SEO foundation, delivered in four to six weeks.</p>
					<div class="plate__foot"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'website4u' ) ); ?>">Website4U<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div>
				</article>
				<article class="plate" data-reveal data-reveal-delay="2">
					<div class="plate__top"><span>03</span><span class="plate__icon"><?php echo b4u_icon( 'layers' ); ?></span></div>
					<h3 class="plate__title">A programme</h3>
					<p class="plate__body">Site, search, social and campaigns on one monthly plan with one report.</p>
					<div class="plate__foot"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'ecosystem' ) ); ?>">The ecosystem<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div>
				</article>
			</div>
	</div>
</section>

<section class="section" aria-labelledby="faq-title">
	<div class="container">

			<div class="split split--5-7" data-sticky-split>
				<div class="split__col">
					<p class="sec-head__index"><span>06</span>Questions</p>
					<h2 class="sec-head__title" id="faq-title">Work questions.</h2>
					<p class="sec-head__lead">Usually asked before a reference call.</p>
				</div>
				<div class="split__col">
					<div class="faq"><details class="faq__item"><summary>Can we see the live sites?</summary><div class="faq__body"><p>Yes, for the builds where the client is happy to be named. Ask on the call and we will send the links.</p></div></details><details class="faq__item"><summary>Are the numbers audited?</summary><div class="faq__body"><p>They are the figures reported to the client at the time, from Search Console or their own records. We do not publish estimates.</p></div></details><details class="faq__item"><summary>Do you sign NDAs?</summary><div class="faq__body"><p>Yes. Several engagements here are described without names for that reason.</p></div></details><details class="faq__item"><summary>How recent is the work?</summary><div class="faq__body"><p>Everything on this page is from the last two years. Older work is available on request.</p></div></details><details class="faq__item"><summary>Will you show our project here?</summary><div class="faq__body"><p>Only with written permission, and never with numbers we cannot source.</p></div></details></div>
				</div>
			</div>
	</div>
</section>

<section class="cta-slab" aria-labelledby="closing-title">
	<div class="container">
		<div class="cta-slab__inner">
			<div>
				<p class="label">Next step</p>
				<h2 id="closing-title">Your project could be the next one on this page.</h2>
				<p>Tell us what is not working. If we are not the right team, we will say so and point you somewhere better.</p>
				<p class="cta-slab__contact">support@build4u.in · +91 700 760 7191</p>
			</div>
			<div class="cta-slab__actions"><a class="btn btn--light" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>">Start the conversation<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div>
		</div>
	</div>
</section>

</div>

<?php
get_footer();
