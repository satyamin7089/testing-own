<?php
/**
 * Template Name: Terms
 *
 * Terms page with numbered sections and an on-page index.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<div class="page">
<section class="page-hero" aria-labelledby="page-title">
	<div class="container">
		<nav class="breadcrumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a><span class="breadcrumbs__sep" aria-hidden="true">/</span><span aria-current="page">Terms</span></nav>
		<div class="page-hero__grid page-hero__grid--split">
			<div class="page-hero__copy">
				<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>Terms</p>
				<h1 class="page-hero__title" id="page-title">Terms of working together.</h1>
				<p class="page-hero__lead">Scope, payment, ownership, timelines and exit. Written to be read before a project starts rather than after a disagreement.</p>
				<div class="btn-row"><a class="btn btn--secondary" href="mailto:support@build4u.in"><?php echo b4u_icon( 'mail', 'icon--xs' ); ?>Ask a question</a></div>
				
			</div>
			<aside class="page-hero__aside"><div class="hero-facts"><div class="hero-fact"><span class="hero-fact__value">Updated</span><span class="hero-fact__label">11 December 2026</span></div><div class="hero-fact"><span class="hero-fact__value">Applies to</span><span class="hero-fact__label">build4u.in</span></div><div class="hero-fact"><span class="hero-fact__value">Contact</span><span class="hero-fact__label">support@build4u.in</span></div></div></aside>
		</div>
	</div>
</section>

<section class="section">
	<div class="container legal-layout">
		<nav class="legal-nav" aria-label="On this page">
			<p class="legal-nav__title">On this page</p>
			<ol><li><a href="#s1">These terms</a></li><li><a href="#s2">Scope</a></li><li><a href="#s3">Quotes and payment</a></li><li><a href="#s4">Timelines</a></li><li><a href="#s5">Client responsibilities</a></li><li><a href="#s6">Revisions</a></li><li><a href="#s7">Ownership</a></li><li><a href="#s8">Third-party costs</a></li><li><a href="#s9">Support and warranty</a></li><li><a href="#s10">Suspension and termination</a></li><li><a href="#s11">Confidentiality</a></li><li><a href="#s12">Liability</a></li></ol>
		</nav>
		<div class="prose legal-prose">
				<h2 id="s1">1. These terms</h2>
				<p>These terms govern work carried out by Build4U for a client. A signed proposal or a written email acceptance forms the contract; where the two differ, the signed proposal wins. Indian law applies and the courts of Kanpur have jurisdiction.</p>
				<h2 id="s2">2. Scope</h2>
				<p>Every engagement starts with a written scope listing deliverables, pages, integrations and acceptance criteria. Anything not listed is out of scope and will be quoted separately before work begins. Verbal requests are not scope.</p>
				<h2 id="s3">3. Quotes and payment</h2>
				<p>Quotes are fixed for 30 days. Build work is invoiced 50% on signature and 50% on launch; monthly work is invoiced in advance on the first of the month. Invoices are payable within seven days. GST is charged where applicable.</p>
				<h2 id="s4">4. Timelines</h2>
				<p>Dates assume timely feedback and content from the client. Where a delay is caused by outstanding approvals, the schedule moves by the same number of working days. We will tell you as soon as a date is at risk.</p>
				<h2 id="s5">5. Client responsibilities</h2>
				<p>You provide access, content, approvals and a single decision-maker. You confirm that material you supply — text, images, logos — is yours to use and does not infringe anyone's rights.</p>
				<h2 id="s6">6. Revisions</h2>
				<p>Design includes two rounds of revision at the agreed stage. Copy includes two rounds. Further rounds are quoted at an hourly rate agreed in advance.</p>
				<h2 id="s7">7. Ownership</h2>
				<p>On final payment, you own the theme, the custom code, the content and the design produced for you. We retain the right to describe the work in our portfolio unless you ask us not to in writing.</p>
				<h2 id="s8">8. Third-party costs</h2>
				<p>Hosting, domains, WhatsApp conversation charges, advertising spend and licences are third-party costs. They are passed through at cost with the invoice attached and are never marked up. They are your responsibility to keep funded.</p>
				<h2 id="s9">9. Support and warranty</h2>
				<p>Every launch includes 30 days of fixes for defects against the agreed scope. After that, updates and changes are covered by a monthly plan or quoted individually. We do not warrant that third-party platforms will not change.</p>
				<h2 id="s10">10. Suspension and termination</h2>
				<p>Either side may end a monthly engagement with 30 days' written notice. Work completed to that date is payable. If an invoice is 30 days overdue we may suspend work and hosting access until it is settled.</p>
				<h2 id="s11">11. Confidentiality</h2>
				<p>Both sides keep commercial information confidential. We will not publish your numbers without written permission, and we ask the same of you regarding our methods and pricing.</p>
				<h2 id="s12">12. Liability</h2>
				<p>Our liability for any claim is limited to the fees paid for the engagement in the previous three months. We are not liable for indirect or consequential loss, including lost profit or lost data, where backups were the client's responsibility.</p>
		</div>
	</div>
</section>

<section class="section" aria-labelledby="plain-title">
	<div class="container">

			<div class="split split--7-5" data-sticky-split>
				<div class="split__col">
				<div>
					<p class="eyebrow">Plain language</p>
					<h2 class="section-head__title" id="plain-title">If any of this is unclear, ask.</h2>
					<p class="section-head__lead">Legal pages are usually written to be defensible rather than readable. We would rather explain a clause than have you agree to something you do not understand.</p>
					<ul class="check-list"><li>One email is enough — no forms</li><li>We answer questions about these terms before you sign</li></ul>
					<div class="btn-row"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>">Contact the team<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div>
				</div>
				</div>
				<div class="split__col">
				<div class="panel-stack">
					<h3 class="panel-stack__title">Quick answers</h3>
					<ul class="panel-list panel-list--check"><li><strong>Who owns the work?</strong><span>You do, on final payment, including code and content.</span></li><li><strong>Can I cancel a monthly plan?</strong><span>Yes, with 30 days' written notice.</span></li><li><strong>Do you mark up third parties?</strong><span>No. Hosting, ads and WhatsApp charges are passed through at cost.</span></li></ul>
					
				</div>
				</div>
			</div>
	</div>
</section>

<section class="section section--ice" aria-labelledby="faq-title">
	<div class="container">

			<div class="faq-block">
				<div class="faq-block__head">
					<p class="eyebrow">Questions</p>
					<h2 class="faq-block__title" id="faq-title">Questions about this page.</h2>
					<p class="section-head__lead">The three most common, answered in a sentence each.</p>
				</div>
				<div class="faq-list">
				<details class="faq-item">
					<summary>Do you sell my data?</summary>
					<div class="faq-item__body"><p>No. Enquiry data is used to reply to you and nothing else.</p></div>
				</details>
				<details class="faq-item">
					<summary>Where is the site hosted?</summary>
					<div class="faq-item__body"><p>With a managed WordPress host; the region depends on the plan. You own the account.</p></div>
				</details>
				<details class="faq-item">
					<summary>Can I get my data removed?</summary>
					<div class="faq-item__body"><p>Yes — email support@build4u.in and it is deleted within 30 days.</p></div>
				</details>
				</div>
			</div>
	</div>
</section>


<section class="section section--tight" aria-label="Commercial terms at a glance">
	<div class="container">
		<div class="metrics"><div class="metric"><span class="metric__value">50/50</span><span class="metric__label">Payment split on builds</span></div><div class="metric"><span class="metric__value">30d</span><span class="metric__label">Fix window after launch</span></div><div class="metric"><span class="metric__value">7d</span><span class="metric__label">Invoice terms</span></div><div class="metric"><span class="metric__value">30d</span><span class="metric__label">Notice to cancel</span></div></div>
	</div>
</section>

<section class="section section--ice" aria-labelledby="clauses-title">
	<div class="container">

			<div class="section-head">
				<div>
					<p class="eyebrow">Working terms</p>
					<h2 class="section-head__title" id="clauses-title">The four clauses that matter most.</h2>
					<p class="section-head__lead">Everything else on this page exists to support these.</p>
				</div>
				
			</div>
			<div class="card-grid card-grid--2">
			<article class="card card--lift" data-reveal>
				<span class="card__icon"><?php echo b4u_icon( 'puzzle' ); ?></span>
				<h3 class="card__title">Scope is written</h3>
				<p class="card__body">Deliverables, pages, integrations and acceptance criteria are listed before work begins. Nothing verbal counts.</p>
				
			</article>
			<article class="card card--lift" data-reveal data-reveal-delay="1">
				<span class="card__icon"><?php echo b4u_icon( 'card' ); ?></span>
				<h3 class="card__title">Price is fixed</h3>
				<p class="card__body">A quoted number holds for 30 days and does not move unless the scope does, in writing.</p>
				
			</article>
			<article class="card card--lift" data-reveal data-reveal-delay="2">
				<span class="card__icon"><?php echo b4u_icon( 'lock' ); ?></span>
				<h3 class="card__title">You own the work</h3>
				<p class="card__body">Code, content and design transfer to you on final payment, with repository access.</p>
				
			</article>
			<article class="card card--lift" data-reveal data-reveal-delay="3">
				<span class="card__icon"><?php echo b4u_icon( 'refresh' ); ?></span>
				<h3 class="card__title">Exit is clean</h3>
				<p class="card__body">Thirty days' notice on monthly work. Everything is handed over documented, not held back.</p>
				
			</article>
			</div>
	</div>
</section>

<section class="section section--ice" aria-labelledby="versions-title">
	<div class="container">

			<div class="section-head">
				<div>
					<p class="eyebrow">Version history</p>
					<h2 class="section-head__title" id="versions-title">When these terms changed.</h2>
					<p class="section-head__lead">Material changes are noted here and in the proposal for new engagements.</p>
				</div>
				
			</div>
			<ol class="timeline">
				<li class="timeline__item">
					<span class="timeline__marker" aria-hidden="true"></span>
					<div>
						<h3>December 2026</h3>
						<p>Clarified third-party costs, added the liability cap and stated the 30-day fix window.</p>
					</div>
				</li>
				<li class="timeline__item">
					<span class="timeline__marker" aria-hidden="true"></span>
					<div>
						<h3>June 2025</h3>
						<p>Payment split changed from 70/30 to 50/50.</p>
					</div>
				</li>
				<li class="timeline__item">
					<span class="timeline__marker" aria-hidden="true"></span>
					<div>
						<h3>January 2023</h3>
						<p>First version, alongside the rebuilt site.</p>
					</div>
				</li>
			</ol>
	</div>
</section>

<section class="section" aria-labelledby="mutual-title">
	<div class="container">

			<div class="section-head">
				<div>
					<p class="eyebrow">Mutual expectations</p>
					<h2 class="section-head__title" id="mutual-title">What we ask, and what you can ask of us.</h2>
					<p class="section-head__lead">A contract should read both ways.</p>
				</div>
				
			</div>
			<div class="table-wrap">
				<table class="table">
					<thead><tr><th scope="col">Area</th><th scope="col">You can expect from us</th><th scope="col">We ask of you</th></tr></thead>
					<tbody><tr><td>Response</td><td>Reply within one business day</td><td>A named decision-maker</td></tr><tr><td>Dates</td><td>Early warning when a date is at risk</td><td>Feedback inside three working days</td></tr><tr><td>Quality</td><td>Work reviewed on real devices</td><td>Reporting of defects when you see them</td></tr><tr><td>Money</td><td>No markup on third parties</td><td>Invoices settled in seven days</td></tr></tbody>
				</table>
			</div>
			<p class="section-note">If any of this is unclear, ask before signing. It is cheaper than a disagreement later.</p>
	</div>
</section>

<section class="section section--navy pill-band-section" aria-labelledby="pills-title">
	<span class="band-mesh" aria-hidden="true"></span>
	<div class="container">
			<div class="pill-band">
				<div>
					<p class="eyebrow eyebrow--light"><span class="eyebrow__dot" aria-hidden="true"></span>Plain language</p>
					<h2 id="pills-title">Nothing hidden in a clause.</h2>
					<p>These are the concessions that make the rest of the terms bearable for both sides.</p>
				</div>
				<ul class="pill-row"><li>30-day fix window</li><li>No markup</li><li>Repo access</li><li>30-day notice</li><li>No auto-renewal</li><li>Written changes</li></ul>
			</div>
	</div>
</section>
<section class="closing" aria-labelledby="closing-title">
	<div class="closing__media" aria-hidden="true"><span class="band-mesh" aria-hidden="true"></span></div>
	<div class="container">
		<h2 id="closing-title">Still unsure about something here?</h2>
		<p>Ask directly. A one-line email is enough, and you will get a straight answer.</p>
		<div class="closing__actions"><a class="btn btn--light" href="mailto:support@build4u.in"><?php echo b4u_icon( 'mail', 'icon--xs' ); ?>Email support@build4u.in</a></div>
		<p class="closing__contact">Build4U · MIG-49, Barra-6, Kanpur (UP) 208027 — IN</p>
	</div>
</section>

</div>

<?php
get_footer();
