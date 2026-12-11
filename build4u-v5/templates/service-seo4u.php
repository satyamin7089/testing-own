<?php
/**
 * Template Name: Service — SEO4U
 *
 * SEO4U service page.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<div class="page">
<section class="page-hero" aria-labelledby="page-title">
	<div class="container">
		<nav class="breadcrumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a><span class="breadcrumbs__sep" aria-hidden="true">/</span><span aria-current="page">SEO4U</span></nav>
		<div class="page-hero__grid page-hero__grid--split">
			<div class="page-hero__copy">
				<p class="label">SEO4U</p>
				<h1 class="page-hero__title" id="page-title">Search visibility you can audit, not guess at.</h1>
				<p class="page-hero__lead">Technical fixes first, then pages mapped to the phrases your buyers actually use. Every month you get the same document: what changed, what moved, and what we are doing next.</p>
				<div class="btn-row"><a class="btn btn--primary" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>">Start with an audit<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a><a class="btn btn--secondary" href="<?php echo esc_url( b4u_page_url( 'pricing' ) ); ?>">See pricing</a></div>
				<ul class="hero-meta"><li><?php echo b4u_icon( 'check', 'icon--xs' ); ?>Technical foundation before content</li><li><?php echo b4u_icon( 'check', 'icon--xs' ); ?>Intent-mapped page plan</li><li><?php echo b4u_icon( 'check', 'icon--xs' ); ?>Search Console access stays yours</li></ul>
			</div>
			<aside class="page-hero__aside"><p class="panel__title">At a glance</p><div class="facts"><div class="fact"><span class="fact__value">90 days</span><span class="fact__label">First honest read</span></div><div class="fact"><span class="fact__value">0</span><span class="fact__label">Rank guarantees</span></div><div class="fact"><span class="fact__value">1</span><span class="fact__label">Monthly report, same format</span></div></div></aside>
		</div>
	</div>
</section>

<section class="section section--tight" aria-label="SEO4U standards">
	<div class="container">
			<p class="label">SEO4U standards</p>
			<div class="stat-strip"><div class="stat"><span class="stat__value">90d</span><span class="stat__label">To a meaningful first read</span></div><div class="stat"><span class="stat__value">12mo</span><span class="stat__label">Compounding curve</span></div><div class="stat"><span class="stat__value">0</span><span class="stat__label">Rank promises made</span></div><div class="stat"><span class="stat__value">1</span><span class="stat__label">Report format, every month</span></div></div>
	</div>
</section>

<section class="section" aria-labelledby="problem-title">
	<div class="container">

			<div class="split split--7-5" data-sticky-split>
				<div class="split__col">
				<div class="split__body">
					<p class="sec-head__index"><span>01</span>The problem</p>
					<h2 class="sec-head__title" id="problem-title">Most “SEO” invoices buy activity, not visibility.</h2>
					<p class="sec-head__lead">Forty blog posts, a keyword list from a tool, and a dashboard full of impressions. Meanwhile the site is slow, the titles are duplicated and the pages people search for do not exist.</p>
					<ul class="check-list"><li>Content published for a tool, not for a buyer</li><li>Technical problems never fixed because they are invisible</li><li>No link between rankings and enquiries</li></ul>
					<div class="split__link"><div class="btn-row"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'pricing' ) ); ?>">What it costs<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div></div>
				</div>
				</div>
				<div class="split__col">
				<div class="panel">
					<p class="panel__title">The order we work in</p>
					<ul class="panel-list"><li><strong>Fix the foundation</strong><span>Speed, crawlability, duplicates, schema, internal links.</span></li><li><strong>Map intent to pages</strong><span>One page per job-to-be-done, written to answer the query completely.</span></li><li><strong>Earn the links</strong><span>Local listings, directories, partners and genuinely useful assets.</span></li></ul>
					<p class="note">If the foundation is broken, content spend is wasted. That is why we start there.</p>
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
					<h2 class="sec-head__title" id="deliver-title">What the engagement includes.</h2>
					<p class="sec-head__lead">Everything below is in scope from month one, not unlocked at month six.</p>
				</div>
				
			</div>
			<div class="plate-grid">
				<article class="plate" data-reveal>
					<div class="plate__top"><span>01</span><span class="plate__icon"><?php echo b4u_icon( 'gauge' ); ?></span></div>
					<h3 class="plate__title">Technical audit</h3>
					<p class="plate__body">A prioritised list with effort and impact, plus the fixes we can make ourselves in the theme.</p>
					<div class="plate__foot"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'technology' ) ); ?>">The stack<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div>
				</article>
				<article class="plate" data-reveal data-reveal-delay="1">
					<div class="plate__top"><span>02</span><span class="plate__icon"><?php echo b4u_icon( 'search' ); ?></span></div>
					<h3 class="plate__title">Page plan</h3>
					<p class="plate__body">Queries grouped by intent, mapped to pages, with a title and outline for each one before writing starts.</p>
					<div class="plate__foot"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'services' ) ); ?>">All services<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div>
				</article>
				<article class="plate" data-reveal data-reveal-delay="2">
					<div class="plate__top"><span>03</span><span class="plate__icon"><?php echo b4u_icon( 'chart' ); ?></span></div>
					<h3 class="plate__title">Monthly read</h3>
					<p class="plate__body">Positions, clicks, enquiries and the three decisions for next month — in five minutes of reading.</p>
					<div class="plate__foot"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'pricing' ) ); ?>">Plans<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div>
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
					<h2 class="sec-head__title" id="pills-title">Earned visibility, not purchased traffic.</h2>
					<p class="sec-head__lead">Paid is a tap you can turn off; search is an asset that keeps compounding. The work below is what actually moves positions in a competitive Indian market.</p>
				</div>
				<div class="split__col">
					<ul class="pill-list"><li>Technical audit</li><li>Schema markup</li><li>Internal linking</li><li>Title and meta rewrites</li><li>Local listings</li><li>Content outlines</li><li>Search Console</li><li>Core Web Vitals</li><li>Monthly reporting</li></ul>
				</div>
			</div>
	</div>
</section>

<section class="section section--ink" aria-labelledby="process-title"><span class="grid-veil" aria-hidden="true"></span>
		<div class="container">
			<div class="sec-head">
				<div>
					<p class="sec-head__index"><span>04</span>Process</p>
					<h2 class="sec-head__title" id="process-title">How a month of SEO4U runs.</h2>
					<p class="sec-head__lead">Same rhythm every month, so progress is comparable instead of anecdotal.</p>
				</div>
				
			</div>
			<div class="step-list"><div class="step"><span class="step__num">01</span><h3 class="step__title">Measure</h3><p class="step__body">Search Console, analytics and a manual check of the ten target queries.</p></div><div class="step"><span class="step__num">02</span><h3 class="step__title">Fix</h3><p class="step__body">Technical items from the backlog, shipped in the theme rather than patched with plugins.</p></div><div class="step"><span class="step__num">03</span><h3 class="step__title">Publish</h3><p class="step__body">One or two pages written to the approved outline, then internally linked.</p></div><div class="step"><span class="step__num">04</span><h3 class="step__title">Report</h3><p class="step__body">What moved, what did not, and the three decisions for next month.</p></div>
			</div>
		</div>
</section>

<section class="section" aria-labelledby="timeline-title">
	<div class="container">

			<div class="sec-head">
				<div>
					<p class="sec-head__index"><span>05</span>Timeline</p>
					<h2 class="sec-head__title" id="timeline-title">What the first year looks like.</h2>
					<p class="sec-head__lead">Search curves are slow at the start and steep later. Anyone showing you a straight line is selling.</p>
				</div>
				
			</div>
			<ol class="timeline"><li class="timeline__row"><span class="timeline__marker">Month 1</span><h3>Month 1 — Audit</h3><p>Technical findings, keyword map, page plan agreed.</p></li><li class="timeline__row"><span class="timeline__marker">Months 2–3</span><h3>Months 2–3 — Foundation</h3><p>Fixes shipped, schema in place, titles and internal links rewritten.</p></li><li class="timeline__row"><span class="timeline__marker">Months 4–6</span><h3>Months 4–6 — Content</h3><p>Priority pages published against real intent, local listings cleaned up.</p></li><li class="timeline__row"><span class="timeline__marker">Months 7–9</span><h3>Months 7–9 — Expansion</h3><p>Secondary clusters, link outreach, conversion work on the pages that already rank.</p></li><li class="timeline__row"><span class="timeline__marker">Months 10–12</span><h3>Months 10–12 — Compound</h3><p>Consolidation, pruning, and a decision on paid to accelerate the winners.</p></li>
			</ol>
	</div>
</section>

<section class="section" aria-labelledby="scope-title">
	<div class="container">

			<div class="sec-head">
				<div>
					<p class="sec-head__index"><span>06</span>Scope</p>
					<h2 class="sec-head__title" id="scope-title">What is included and what is not.</h2>
					<p class="sec-head__lead">SEO attracts a lot of upsells. Here is the line.</p>
				</div>
				
			</div>
			<div class="table-wrap">
				<table class="table">
					<thead><tr><th scope="col">Item</th><th scope="col">In the scope</th><th scope="col">Quoted separately</th></tr></thead>
					<tbody><tr><td>Technical fixes</td><td>Included, shipped in the theme</td><td>Server-level work (coordinated)</td></tr><tr><td>Content</td><td>2 pages a month</td><td>Long-form pillars, video</td></tr><tr><td>Links</td><td>Local and partner listings</td><td>Paid link schemes — never</td></tr><tr><td>Reporting</td><td>Monthly document + call</td><td>Custom BI dashboards</td></tr><tr><td>Ads</td><td>Not included</td><td>Quoted under Marketing4U</td></tr></tbody>
				</table>
			</div>
			<p class="section-note">We do not buy links. If a proposal promises 50 backlinks for ₹20,000, it is selling you a liability.</p>
	</div>
</section>

<section class="section section--paper" aria-labelledby="fit-title">
	<div class="container">

			<div class="sec-head">
				<div>
					<p class="sec-head__index"><span>07</span>Fit</p>
					<h2 class="sec-head__title" id="fit-title">Who this is for.</h2>
					<p class="sec-head__lead">Best for businesses with a real offer and a six-month horizon.</p>
				</div>
				
			</div>
			<div class="plate-grid">
				<article class="plate" data-reveal>
					<div class="plate__top"><span>01</span><span class="plate__icon"><?php echo b4u_icon( 'users' ); ?></span></div>
					<h3 class="plate__title">Local service demand</h3>
					<p class="plate__body">People search for what you do in your city every day and find a competitor.</p>
					
				</article>
				<article class="plate" data-reveal data-reveal-delay="1">
					<div class="plate__top"><span>02</span><span class="plate__icon"><?php echo b4u_icon( 'bolt' ); ?></span></div>
					<h3 class="plate__title">A site ready to grow</h3>
					<p class="plate__body">The build is solid, the offer is clear, and the bottleneck is visibility.</p>
					
				</article>
				<article class="plate" data-reveal data-reveal-delay="2">
					<div class="plate__top"><span>03</span><span class="plate__icon"><?php echo b4u_icon( 'filter' ); ?></span></div>
					<h3 class="plate__title">Not for quick wins</h3>
					<p class="plate__body">If the business needs leads next week, paid media is the honest answer, not SEO.</p>
					
				</article>
			</div>
	</div>
</section>

<section class="section section--paper" aria-label="Client quote">
	<div class="container">
			<figure class="quote-slab">
				<span class="quote-slab__mark"><?php echo b4u_icon( 'quote', 'icon--lg' ); ?></span>
				<blockquote class="quote-slab__text">The monthly document is the first SEO report I have read end to end. Three decisions, clearly marked, and the numbers that support them.</blockquote>
				<figcaption class="quote-slab__meta"><strong>Director</strong><span>B2B supplier, Delhi NCR — 2024</span></figcaption>
			</figure>
	</div>
</section>

<section class="section" aria-labelledby="faq-title">
	<div class="container">

			<div class="split split--5-7" data-sticky-split>
				<div class="split__col">
					<p class="sec-head__index"><span>08</span>Questions</p>
					<h2 class="sec-head__title" id="faq-title">SEO questions, without the mystique.</h2>
					<p class="sec-head__lead">Including the one about guarantees.</p>
				</div>
				<div class="split__col">
					<div class="faq"><details class="faq__item"><summary>Can you guarantee page one?</summary><div class="faq__body"><p>No, and neither can anyone else. We commit to the work, the reporting and the honesty — not a position.</p></div></details><details class="faq__item"><summary>How long until we see results?</summary><div class="faq__body"><p>Technical wins show in weeks. Meaningful keyword movement usually takes three to six months, compounding after that.</p></div></details><details class="faq__item"><summary>Do you write the content?</summary><div class="faq__body"><p>Yes, from a structured interview, and you approve the outline before the draft is written.</p></div></details><details class="faq__item"><summary>Who owns Search Console?</summary><div class="faq__body"><p>You do. We work inside your property and never move the data to an agency account.</p></div></details><details class="faq__item"><summary>What happens if we pause?</summary><div class="faq__body"><p>The work stops, the assets stay. Titles, content and fixes are live on your site and remain yours.</p></div></details></div>
				</div>
			</div>
	</div>
</section>

<section class="cta-slab" aria-labelledby="closing-title">
	<div class="container">
		<div class="cta-slab__inner">
			<div>
				<p class="label">Next step</p>
				<h2 id="closing-title">Find out what is actually holding the site back.</h2>
				<p>The audit is a fixed-fee piece of work with a written read — and the fixes are yours whether you continue with us or not.</p>
				<p class="cta-slab__contact">support@build4u.in · +91 700 760 7191 · Kanpur, UP</p>
			</div>
			<div class="cta-slab__actions"><a class="btn btn--light" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>">Start with an audit<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a><a class="btn btn--outline-light" href="https://wa.me/917007607191?text=Hello%2C%20I%27d%20like%20to%20discuss%20digital%20services%20for%20my%20business." target="_blank" rel="noopener noreferrer"><?php echo b4u_icon( 'message', 'icon--xs' ); ?>WhatsApp us</a></div>
		</div>
	</div>
</section>

</div>

<?php
get_footer();
