<?php
/**
 * Template Name: Privacy Policy
 *
 * Privacy Policy page with numbered sections and an on-page index.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<div class="page">
<section class="page-hero" aria-labelledby="page-title">
	<div class="container">
		<nav class="breadcrumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a><span class="breadcrumbs__sep" aria-hidden="true">/</span><span aria-current="page">Privacy Policy</span></nav>
		<div class="page-hero__grid page-hero__grid--split">
			<div class="page-hero__copy">
				<p class="label">Privacy Policy</p>
				<h1 class="page-hero__title" id="page-title">Privacy, in plain language.</h1>
				<p class="page-hero__lead">What we collect when you use this site, why we collect it, who can see it and how to have it removed. No tracking pixels, no data sold, no dark patterns.</p>
				<div class="btn-row"><a class="btn btn--secondary" href="mailto:support@build4u.in"><?php echo b4u_icon( 'mail', 'icon--xs' ); ?>Ask a question</a></div>
				
			</div>
			<aside class="page-hero__aside"><p class="panel__title">At a glance</p><div class="facts"><div class="fact"><span class="fact__value">Updated</span><span class="fact__label">11 December 2026</span></div><div class="fact"><span class="fact__value">Applies to</span><span class="fact__label">build4u.in</span></div><div class="fact"><span class="fact__value">Contact</span><span class="fact__label">support@build4u.in</span></div></div></aside>
		</div>
	</div>
</section>

<section class="section">
	<div class="container legal-layout">
		<nav class="legal-nav" aria-label="On this page">
			<p class="legal-nav__title">On this page</p>
			<ol><li><a href="#s1">Who we are</a></li><li><a href="#s2">What we collect</a></li><li><a href="#s3">Why we collect it</a></li><li><a href="#s4">Cookies</a></li><li><a href="#s5">Who can see it</a></li><li><a href="#s6">How long we keep it</a></li><li><a href="#s7">Where it is stored</a></li><li><a href="#s8">Your rights</a></li><li><a href="#s9">Security</a></li><li><a href="#s10">Changes and contact</a></li></ol>
		</nav>
		<div class="prose legal-prose">
				<h2 id="s1">1. Who we are</h2>
				<p>Build4U is a digital services studio based at MIG-49, Barra-6, Kanpur (UP) 208027, India. For anything to do with this policy or your data, write to support@build4u.in or call +91 700 760 7191.</p>
				<h2 id="s2">2. What we collect</h2>
				<p>When you submit a form we collect the name, company, email address, phone number, service interest and message you provide, plus the page you sent it from and the time. We also collect aggregate analytics such as page views and referral source. We do not collect payment details on this site.</p>
				<h2 id="s3">3. Why we collect it</h2>
				<p>To reply to your enquiry, to prepare a quote, to keep a record of what was discussed, and to understand which pages are useful. Nothing is collected for advertising profiles and nothing is sold.</p>
				<h2 id="s4">4. Cookies</h2>
				<p>The site sets strictly necessary cookies for form security and, if you accept analytics, a first-party analytics cookie. There are no advertising cookies, no third-party pixels and no cross-site tracking.</p>
				<h2 id="s5">5. Who can see it</h2>
				<p>The Build4U team, and the service providers needed to run the site: our hosting provider and our email provider. Each is bound by a data-processing agreement. We do not share enquiry data with marketing partners.</p>
				<h2 id="s6">6. How long we keep it</h2>
				<p>Enquiries are kept for 24 months so that a later conversation has context, then deleted. Analytics data is retained in aggregate for 14 months. Form submissions stored on the site are capped at the 200 most recent entries.</p>
				<h2 id="s7">7. Where it is stored</h2>
				<p>On servers in India where the host allows it, otherwise in the nearest available region. Data is encrypted in transit. Access to the WordPress admin is role-based, password-protected and limited to the team.</p>
				<h2 id="s8">8. Your rights</h2>
				<p>You can ask for a copy of what we hold about you, ask for it to be corrected, or ask for it to be deleted. Write to support@build4u.in and we will respond within 30 days. If you are in the EU or UK, your rights under GDPR apply; in India, the DPDP Act applies.</p>
				<h2 id="s9">9. Security</h2>
				<p>Forms are validated server-side, protected by nonces, rate-limited and monitored for abuse. We keep dependencies minimal precisely so there is less to break. If a breach ever affects your data, we will tell you directly.</p>
				<h2 id="s10">10. Changes and contact</h2>
				<p>If this policy changes materially we will note the date at the top and, for anyone with an open enquiry, send an email. Questions are welcome at support@build4u.in.</p>
		</div>
	</div>
</section>

<section class="section" aria-labelledby="plain-title">
	<div class="container">

			<div class="split split--7-5" data-sticky-split>
				<div class="split__col">
				<div class="split__body">
					<p class="sec-head__index"><span>01</span>Plain language</p>
					<h2 class="sec-head__title" id="plain-title">If any of this is unclear, ask.</h2>
					<p class="sec-head__lead">Legal pages are usually written to be defensible rather than readable. We would rather explain a clause than have you agree to something you do not understand.</p>
					<ul class="check-list"><li>One email is enough — no forms</li><li>We answer questions about these terms before you sign</li></ul>
					<div class="split__link"><div class="btn-row"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>">Contact the team<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div></div>
				</div>
				</div>
				<div class="split__col">
				<div class="panel">
					<p class="panel__title">Quick answers</p>
					<ul class="panel-list"><li><strong>Who owns the work?</strong><span>You do, on final payment, including code and content.</span></li><li><strong>Can I cancel a monthly plan?</strong><span>Yes, with 30 days' written notice.</span></li><li><strong>Do you mark up third parties?</strong><span>No. Hosting, ads and WhatsApp charges are passed through at cost.</span></li></ul>
					
				</div>
				</div>
			</div>
	</div>
</section>

<section class="section" aria-labelledby="faq-title">
	<div class="container">

			<div class="split split--5-7" data-sticky-split>
				<div class="split__col">
					<p class="sec-head__index"><span>02</span>Questions</p>
					<h2 class="sec-head__title" id="faq-title">Questions about this page.</h2>
					<p class="sec-head__lead">The three most common, answered in a sentence each.</p>
				</div>
				<div class="split__col">
					<div class="faq"><details class="faq__item"><summary>Do you sell my data?</summary><div class="faq__body"><p>No. Enquiry data is used to reply to you and nothing else.</p></div></details><details class="faq__item"><summary>Where is the site hosted?</summary><div class="faq__body"><p>With a managed WordPress host; the region depends on the plan. You own the account.</p></div></details><details class="faq__item"><summary>Can I get my data removed?</summary><div class="faq__body"><p>Yes — email support@build4u.in and it is deleted within 30 days.</p></div></details></div>
				</div>
			</div>
	</div>
</section>


<section class="section section--tight" aria-label="Data at a glance">
	<div class="container">
			<p class="label">Data at a glance</p>
			<div class="stat-strip"><div class="stat"><span class="stat__value">200</span><span class="stat__label">Stored form submissions, maximum</span></div><div class="stat"><span class="stat__value">24mo</span><span class="stat__label">Enquiry retention</span></div><div class="stat"><span class="stat__value">0</span><span class="stat__label">Advertising cookies</span></div><div class="stat"><span class="stat__value">30d</span><span class="stat__label">Response to a data request</span></div></div>
	</div>
</section>

<section class="section section--paper" aria-labelledby="rights-title">
	<div class="container">

			<div class="sec-head">
				<div>
					<p class="sec-head__index"><span>07</span>Your rights</p>
					<h2 class="sec-head__title" id="rights-title">What you can ask us to do.</h2>
					<p class="sec-head__lead">Four requests we handle routinely, at no cost.</p>
				</div>
				
			</div>
			<div class="plate-grid plate-grid--2">
				<article class="plate" data-reveal>
					<div class="plate__top"><span>01</span><span class="plate__icon"><?php echo b4u_icon( 'download' ); ?></span></div>
					<h3 class="plate__title">Get a copy</h3>
					<p class="plate__body">Ask for everything we hold about you — enquiry text, emails and notes — in a readable format.</p>
					
				</article>
				<article class="plate" data-reveal data-reveal-delay="1">
					<div class="plate__top"><span>02</span><span class="plate__icon"><?php echo b4u_icon( 'refresh' ); ?></span></div>
					<h3 class="plate__title">Correct it</h3>
					<p class="plate__body">If a detail is wrong, tell us and it is corrected in the record and in our email history.</p>
					
				</article>
				<article class="plate" data-reveal data-reveal-delay="2">
					<div class="plate__top"><span>03</span><span class="plate__icon"><?php echo b4u_icon( 'close' ); ?></span></div>
					<h3 class="plate__title">Delete it</h3>
					<p class="plate__body">Ask for deletion and the enquiry, its stored copy and any notes are removed within 30 days.</p>
					
				</article>
				<article class="plate" data-reveal data-reveal-delay="3">
					<div class="plate__top"><span>04</span><span class="plate__icon"><?php echo b4u_icon( 'shield' ); ?></span></div>
					<h3 class="plate__title">Object</h3>
					<p class="plate__body">You can refuse analytics, refuse marketing email and ask us not to contact you again. All three are honoured immediately.</p>
					
				</article>
			</div>
	</div>
</section>

<section class="section" aria-labelledby="changelog-title">
	<div class="container">

			<div class="sec-head">
				<div>
					<p class="sec-head__index"><span>08</span>Change log</p>
					<h2 class="sec-head__title" id="changelog-title">How this page has changed.</h2>
					<p class="sec-head__lead">Short, because the policy has not needed to change often.</p>
				</div>
				
			</div>
			<ol class="timeline"><li class="timeline__row"><span class="timeline__marker">December 2026</span><h3>December 2026 — rewritten</h3><p>Plain language, form storage capped at 200 entries, retention stated explicitly.</p></li><li class="timeline__row"><span class="timeline__marker">March 2024</span><h3>March 2024 — analytics</h3><p>Moved to a first-party implementation; third-party pixels removed.</p></li><li class="timeline__row"><span class="timeline__marker">January 2023</span><h3>January 2023 — first version</h3><p>Published alongside the rebuilt site.</p></li>
			</ol>
	</div>
</section>

<section class="section section--ink" aria-labelledby="pills-title">
	<span class="grid-veil" aria-hidden="true"></span>
	<div class="container">
			<div class="split split--5-7">
				<div class="split__col">
					<p class="sec-head__index"><span>09</span>Principles</p>
					<h2 class="sec-head__title" id="pills-title">Collected on purpose, kept briefly, never sold.</h2>
					<p class="sec-head__lead">Four rules that decide every data question on this site.</p>
				</div>
				<div class="split__col">
					<ul class="pill-list"><li>Data minimisation</li><li>No sale of data</li><li>No ad tracking</li><li>Deletion on request</li></ul>
				</div>
			</div>
	</div>
</section>

<section class="section section--ink" aria-label="Client quote">
	<span class="grid-veil" aria-hidden="true"></span>
	<div class="container">
			<figure class="quote-slab">
				<span class="quote-slab__mark"><?php echo b4u_icon( 'quote', 'icon--lg' ); ?></span>
				<blockquote class="quote-slab__text">Ask for your data and you will get it in a plain text file, not a legal letter.</blockquote>
				<figcaption class="quote-slab__meta"><strong>Data request commitment</strong><span>Build4U — applies to every enquiry</span></figcaption>
			</figure>
	</div>
</section>
<section class="cta-slab" aria-labelledby="closing-title">
	<div class="container">
		<div class="cta-slab__inner">
			<div>
				<p class="label">Next step</p>
				<h2 id="closing-title">Still unsure about something here?</h2>
				<p>Ask directly. A one-line email is enough, and you will get a straight answer.</p>
				<p class="cta-slab__contact">Build4U · MIG-49, Barra-6, Kanpur (UP) 208027 — IN</p>
			</div>
			<div class="cta-slab__actions"><a class="btn btn--light" href="mailto:support@build4u.in"><?php echo b4u_icon( 'mail', 'icon--xs' ); ?>Email support@build4u.in</a></div>
		</div>
	</div>
</section>

</div>

<?php
get_footer();
