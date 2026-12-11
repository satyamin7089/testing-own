<?php
/**
 * Template Name: Contact
 *
 * Contact page: inline form, direct details and what happens next.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<div class="page">
<section class="page-hero" aria-labelledby="page-title">
	<div class="container">
		<nav class="breadcrumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a><span class="breadcrumbs__sep" aria-hidden="true">/</span><span aria-current="page">Contact</span></nav>
		<div class="page-hero__grid page-hero__grid--split">
			<div class="page-hero__copy">
				<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>Contact</p>
				<h1 class="page-hero__title" id="page-title">Talk to the people who will do the work.</h1>
				<p class="page-hero__lead">No form-to-nowhere, no “an account manager will be in touch”. A short brief here reaches the team that scopes and builds, and you get a reply within one business day.</p>
				<div class="btn-row"><a class="btn btn--primary btn--lg" href="#enquiry"><?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?>Send a brief</a><a class="btn btn--secondary btn--lg" href="https://wa.me/917007607191?text=Hello%2C%20I%27d%20like%20to%20discuss%20digital%20services%20for%20my%20business." target="_blank" rel="noopener noreferrer"><?php echo b4u_icon( 'message', 'icon--xs' ); ?>WhatsApp</a></div>
				
			</div>
			<aside class="page-hero__aside"><div class="hero-facts"><div class="hero-fact"><span class="hero-fact__value">< 1d</span><span class="hero-fact__label">Reply time, business days</span></div><div class="hero-fact"><span class="hero-fact__value">20 min</span><span class="hero-fact__label">Scoping call length</span></div><div class="hero-fact"><span class="hero-fact__value">0</span><span class="hero-fact__label">Obligation</span></div></div></aside>
		</div>
	</div>
</section>

<section class="section section--tight" aria-label="How to reach us">
	<div class="container">
		<div class="metrics"><div class="metric"><span class="metric__value">Mon–Sat</span><span class="metric__label">9:30am – 6:30pm IST</span></div><div class="metric"><span class="metric__value">1 day</span><span class="metric__label">Reply to a written brief</span></div><div class="metric"><span class="metric__value">20 min</span><span class="metric__label">First call, no deck</span></div><div class="metric"><span class="metric__value">0</span><span class="metric__label">Sales sequences</span></div></div>
	</div>
</section>

<section class="section" aria-label="Contact form" id="enquiry">
	<div class="container">
		<div class="split split--7-5" data-sticky-split>
			<div class="split__col">
				<?php
				b4u_lead_form(
					array(
						'context' => 'contact',
						'title'   => __( 'Send a brief', 'build4u' ),
						'lead'    => __( 'Five fields, one minute. Everything here reaches the team that scopes the work.', 'build4u' ),
						'id'      => 'enquiry-title',
					)
				);
				?>
			</div>
			<div class="split__col">
				<div class="panel-stack">
					<h3 class="panel-stack__title">Or reach us directly</h3>
					<ul class="contact-details">
						<li><a href="tel:+917007607191"><?php echo b4u_icon( 'phone' ); ?><span><strong>+91 700 760 7191</strong>Mon–Sat, 9:30–18:30 IST</span></a></li>
						<li><a href="mailto:support@build4u.in"><?php echo b4u_icon( 'mail' ); ?><span><strong>support@build4u.in</strong>Answered within one business day</span></a></li>
						<li><a href="https://wa.me/917007607191?text=Hello%2C%20I%27d%20like%20to%20discuss%20digital%20services%20for%20my%20business." target="_blank" rel="noopener noreferrer"><?php echo b4u_icon( 'message' ); ?><span><strong>WhatsApp</strong>Fastest route to a human</span></a></li>
						<li><span class="contact-details__icon"><?php echo b4u_icon( 'pin' ); ?><span><strong>MIG-49, Barra-6</strong>Kanpur (UP) 208027 — IN</span></span></li>
					</ul>
					<p class="note">We do not run sales sequences. If we are not the right fit, you will hear it on the first call.</p>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="section" aria-labelledby="next-title">
	<div class="container">

			<div class="section-head">
				<div>
					<p class="eyebrow">What happens next</p>
					<h2 class="section-head__title" id="next-title">Three steps, no mystery.</h2>
					<p class="section-head__lead">The same sequence whether you send a form or a WhatsApp message.</p>
				</div>
				
			</div>
			<div class="card-grid card-grid--3">
			<article class="card card--lift" data-reveal>
				<span class="card__icon"><?php echo b4u_icon( 'mail' ); ?></span>
				<h3 class="card__title">You send the brief</h3>
				<p class="card__body">One minute of typing. If you have a deck or an old site, link it and we will read it before the call.</p>
				
			</article>
			<article class="card card--lift" data-reveal data-reveal-delay="1">
				<span class="card__icon"><?php echo b4u_icon( 'clock' ); ?></span>
				<h3 class="card__title">We reply in a day</h3>
				<p class="card__body">A real reply with either three questions or an invitation to a 20-minute call.</p>
				
			</article>
			<article class="card card--lift" data-reveal data-reveal-delay="2">
				<span class="card__icon"><?php echo b4u_icon( 'code' ); ?></span>
				<h3 class="card__title">You get a written read</h3>
				<p class="card__body">After the call: what we would fix first, what it costs, and what we would leave alone.</p>
				
			</article>
			</div>
	</div>
</section>

<section class="section" aria-labelledby="prepare-title">
	<div class="container">

			<div class="split split--7-5" data-sticky-split>
				<div class="split__col">
				<div>
					<p class="eyebrow">Before the call</p>
					<h2 class="section-head__title" id="prepare-title">Three things that make the call twice as useful.</h2>
					<p class="section-head__lead">None of them are compulsory. They do shorten the path from conversation to a written scope.</p>
					<ul class="check-list"><li>The number of enquiries you get in a month, roughly</li><li>What you already pay for — site, ads, a CRM, a designer</li><li>The one thing that is most obviously not working</li></ul>
					<div class="btn-row"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'pricing' ) ); ?>">See published pricing<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div>
				</div>
				</div>
				<div class="split__col">
				<div class="panel-stack">
					<h3 class="panel-stack__title">What we will not do</h3>
					<ul class="panel-list panel-list--check"><li><strong>Send a deck</strong><span>No 60-slide capability presentation. Ask a question and get an answer.</span></li><li><strong>Pressure a decision</strong><span>One follow-up, then we leave it with you.</span></li><li><strong>Hide the price</strong><span>Starting points are published. The written quote is fixed.</span></li></ul>
					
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
					<h2 class="faq-block__title" id="faq-title">Contact questions.</h2>
					<p class="section-head__lead">Small ones, answered quickly.</p>
				</div>
				<div class="faq-list">
				<details class="faq-item">
					<summary>How fast do you reply?</summary>
					<div class="faq-item__body"><p>Within one business day, usually sooner. WhatsApp is fastest during working hours.</p></div>
				</details>
				<details class="faq-item">
					<summary>Do you take calls outside working hours?</summary>
					<div class="faq-item__body"><p>By arrangement for existing clients. New enquiries are scheduled into working hours.</p></div>
				</details>
				<details class="faq-item">
					<summary>Can we visit the office?</summary>
					<div class="faq-item__body"><p>Yes, in Kanpur. Send a message first so the right person is there.</p></div>
				</details>
				<details class="faq-item">
					<summary>Do you work with businesses outside India?</summary>
					<div class="faq-item__body"><p>Occasionally, when the timezone works. India-based clients take priority.</p></div>
				</details>
				<details class="faq-item">
					<summary>Is the form secure?</summary>
					<div class="faq-item__body"><p>It posts to your own WordPress install, is validated server-side, and nothing is sent to a third party.</p></div>
				</details>
				</div>
			</div>
	</div>
</section>


<section class="section section--ice" aria-labelledby="response-title">
	<div class="container">

			<div class="section-head">
				<div>
					<p class="eyebrow">Responsiveness</p>
					<h2 class="section-head__title" id="response-title">How fast we actually are.</h2>
					<p class="section-head__lead">Published so you can hold us to it.</p>
				</div>
				
			</div>
			<ol class="timeline">
				<li class="timeline__item">
					<span class="timeline__marker" aria-hidden="true"></span>
					<div>
						<h3>Written brief</h3>
						<p>Reply within one business day, usually within four working hours.</p>
					</div>
				</li>
				<li class="timeline__item">
					<span class="timeline__marker" aria-hidden="true"></span>
					<div>
						<h3>WhatsApp</h3>
						<p>Answered during working hours; the away message tells you when we are back.</p>
					</div>
				</li>
				<li class="timeline__item">
					<span class="timeline__marker" aria-hidden="true"></span>
					<div>
						<h3>After the call</h3>
						<p>A written read within two working days, with a fixed number if it is a fit.</p>
					</div>
				</li>
				<li class="timeline__item">
					<span class="timeline__marker" aria-hidden="true"></span>
					<div>
						<h3>Existing clients</h3>
						<p>Same-day for anything blocking a live site or a campaign.</p>
					</div>
				</li>
			</ol>
	</div>
</section>

<section class="section">
	<div class="container">
<div class="container--narrow">
<blockquote class="quote-block">
	<?php echo b4u_icon( 'quote', 'icon--lg' ); ?>
	<p>One reply, three specific questions, and a call the next morning. That is the whole reason we signed.</p>
	<footer><strong>Founder</strong><span>Retail brand, Lucknow — 2024</span></footer>
</blockquote></div>
	</div>
</section>

<section class="section section--navy pill-band-section" aria-labelledby="pills-title">
	<span class="band-mesh" aria-hidden="true"></span>
	<div class="container">
			<div class="pill-band">
				<div>
					<p class="eyebrow eyebrow--light"><span class="eyebrow__dot" aria-hidden="true"></span>How we work with you</p>
					<h2 id="pills-title">No account managers, no ticket queues.</h2>
					<p>You speak to the person doing the work, and the same person sees it through.</p>
				</div>
				<ul class="pill-row"><li>Direct access</li><li>Written scope</li><li>Fixed quotes</li><li>Weekly updates</li><li>Real-device QA</li><li>Documented handover</li></ul>
			</div>
	</div>
</section>
<section class="closing" aria-labelledby="closing-title">
	<div class="closing__media" aria-hidden="true"><span class="band-mesh" aria-hidden="true"></span></div>
	<div class="container">
		<h2 id="closing-title">Twenty minutes is usually enough.</h2>
		<p>Bring the problem, not a polished brief. If we are the wrong team, we will say so and point you at someone better.</p>
		<div class="closing__actions"><a class="btn btn--light btn--lg" href="tel:+917007607191"><?php echo b4u_icon( 'phone', 'icon--xs' ); ?>Call +91 700 760 7191</a><a class="btn btn--outline-light btn--lg" href="mailto:support@build4u.in"><?php echo b4u_icon( 'mail', 'icon--xs' ); ?>Email us</a></div>
		<p class="closing__contact">MIG-49, Barra-6, Kanpur (UP) 208027 — IN</p>
	</div>
</section>

</div>

<?php
get_footer();
