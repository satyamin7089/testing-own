<?php
/**
 * Template Name: Thank You
 *
 * Post-submission page; the status line reflects sent, queued or invalid.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<div class="page">
<section class="page-hero page-hero--legal" aria-labelledby="page-title">
	<div class="container">
		<div class="page-hero__copy">
			<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>Enquiry received</p>
			<h1 class="page-hero__title" id="page-title">Thank you — your brief is with us.</h1>
			<p class="page-hero__lead">A real person reads this, usually within a few hours on a working day. You will get a reply within one business day, with either three questions or an invitation to a 20-minute call.</p>
			<div class="btn-row">
				<a class="btn btn--primary" href="https://wa.me/917007607191?text=Hello%2C%20I%27ve%20just%20sent%20an%20enquiry%20through%20the%20website." target="_blank" rel="noopener noreferrer"><?php echo b4u_icon( 'message', 'icon--xs' ); ?>Continue on WhatsApp</a>
				<a class="btn btn--secondary" href="<?php echo esc_url( home_url( '/' ) ); ?>">Back to the site</a>
			</div>
			<?php echo b4u_thank_you_status(); ?>
		</div>
	</div>
</section>

<section class="section section--tight" aria-label="What to expect">
	<div class="container">
		<div class="metrics"><div class="metric"><span class="metric__value">< 1 day</span><span class="metric__label">Reply to a written brief</span></div><div class="metric"><span class="metric__value">20 min</span><span class="metric__label">First call</span></div><div class="metric"><span class="metric__value">Mon–Sat</span><span class="metric__label">9:30 – 18:30 IST</span></div><div class="metric"><span class="metric__value">0</span><span class="metric__label">Sales sequences</span></div></div>
	</div>
</section>

<section class="section" aria-labelledby="next-title">
	<div class="container">

			<div class="section-head">
				<div>
					<p class="eyebrow">Next</p>
					<h2 class="section-head__title" id="next-title">What happens now.</h2>
					<p class="section-head__lead">Three steps, in this order.</p>
				</div>
				
			</div>
			<div class="card-grid card-grid--3">
			<article class="card card--lift" data-reveal>
				<span class="card__icon"><?php echo b4u_icon( 'mail' ); ?></span>
				<h3 class="card__title">1. We read it</h3>
				<p class="card__body">The brief goes to the team that scopes work, not to a shared inbox nobody owns.</p>
				
			</article>
			<article class="card card--lift" data-reveal data-reveal-delay="1">
				<span class="card__icon"><?php echo b4u_icon( 'clock' ); ?></span>
				<h3 class="card__title">2. We reply</h3>
				<p class="card__body">Within one business day: either specific questions, or a time for a 20-minute call.</p>
				
			</article>
			<article class="card card--lift" data-reveal data-reveal-delay="2">
				<span class="card__icon"><?php echo b4u_icon( 'code' ); ?></span>
				<h3 class="card__title">3. You get a read</h3>
				<p class="card__body">After the call, a short written document: what we would fix first and what it costs.</p>
				
			</article>
			</div>
	</div>
</section>

<section class="section" aria-labelledby="wait-title">
	<div class="container">

			<div class="split split--7-5" data-sticky-split>
				<div class="split__col">
				<div>
					<p class="eyebrow">While you wait</p>
					<h2 class="section-head__title" id="wait-title">Two things worth reading.</h2>
					<p class="section-head__lead">If your enquiry was about a slow site or about enquiries going missing, these pages cover the same ground in more detail.</p>
					<ul class="check-list"><li>The stack page explains why we remove plugins before adding them</li><li>The ecosystem page shows how the five services connect to one record</li></ul>
					<div class="btn-row"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'journal' ) ); ?>">Read the journal<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div>
				</div>
				</div>
				<div class="split__col">
				<div class="panel-stack">
					<h3 class="panel-stack__title">Direct contact</h3>
					<ul class="panel-list panel-list--check"><li><strong>Phone</strong><span>+91 700 760 7191 — Mon to Sat, 9:30–18:30 IST</span></li><li><strong>Email</strong><span>support@build4u.in — answered within one business day</span></li><li><strong>WhatsApp</strong><span>Fastest during working hours</span></li><li><strong>Office</strong><span>MIG-49, Barra-6, Kanpur (UP) 208027 — IN</span></li></ul>
					
				</div>
				</div>
			</div>
	</div>
</section>

<section class="section section--ice" aria-labelledby="read-title">
	<div class="container">

			<div class="section-head">
				<div>
					<p class="eyebrow">Not urgent?</p>
					<h2 class="section-head__title" id="read-title">Read how we work.</h2>
					<p class="section-head__lead">No pressure to reply today.</p>
				</div>
				
			</div>
			<div class="card-grid card-grid--3">
			<article class="card card--lift" data-reveal>
				<span class="card__icon"><?php echo b4u_icon( 'layout' ); ?></span>
				<h3 class="card__title">Services</h3>
				<p class="card__body">What each discipline delivers, in detail.</p>
				<div class="card__footer"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'services' ) ); ?>">Open services<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div>
			</article>
			<article class="card card--lift" data-reveal data-reveal-delay="1">
				<span class="card__icon"><?php echo b4u_icon( 'chart' ); ?></span>
				<h3 class="card__title">Pricing</h3>
				<p class="card__body">Published starting points and what is never marked up.</p>
				<div class="card__footer"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'pricing' ) ); ?>">Open pricing<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div>
			</article>
			<article class="card card--lift" data-reveal data-reveal-delay="2">
				<span class="card__icon"><?php echo b4u_icon( 'code' ); ?></span>
				<h3 class="card__title">Technology</h3>
				<p class="card__body">The stack we run and why it will still work in three years.</p>
				<div class="card__footer"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'technology' ) ); ?>">Open technology<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div>
			</article>
			</div>
	</div>
</section>

<section class="section section--ice" aria-labelledby="faq-title">
	<div class="container">

			<div class="faq-block">
				<div class="faq-block__head">
					<p class="eyebrow">Questions</p>
					<h2 class="faq-block__title" id="faq-title">Just a few notes.</h2>
					<p class="section-head__lead">Answered here so you do not need a second email.</p>
				</div>
				<div class="faq-list">
				<details class="faq-item">
					<summary>Did my form actually send?</summary>
					<div class="faq-item__body"><p>If you see this page, the submission reached the site. A confirmation email is sent to you as well.</p></div>
				</details>
				<details class="faq-item">
					<summary>Can I add something?</summary>
					<div class="faq-item__body"><p>Reply to the confirmation email or message us on WhatsApp with the same name — it is added to your enquiry.</p></div>
				</details>
				<details class="faq-item">
					<summary>Do you work with businesses outside Kanpur?</summary>
					<div class="faq-item__body"><p>Yes, most clients are across India and the process runs remotely.</p></div>
				</details>
				</div>
			</div>
	</div>
</section>


<section class="section section--ice" aria-labelledby="urgent-title">
	<div class="container">

			<div class="section-head">
				<div>
					<p class="eyebrow">If it is urgent</p>
					<h2 class="section-head__title" id="urgent-title">The fastest route to a human.</h2>
					<p class="section-head__lead">Nothing here is monitored overnight, and we would rather tell you that than pretend otherwise.</p>
				</div>
				
			</div>
			<ol class="timeline">
				<li class="timeline__item">
					<span class="timeline__marker" aria-hidden="true"></span>
					<div>
						<h3>WhatsApp</h3>
						<p>Fastest during 9:30–18:30 IST, Monday to Saturday.</p>
					</div>
				</li>
				<li class="timeline__item">
					<span class="timeline__marker" aria-hidden="true"></span>
					<div>
						<h3>Phone</h3>
						<p>+91 700 760 7191 — answered by the team, not a call centre.</p>
					</div>
				</li>
				<li class="timeline__item">
					<span class="timeline__marker" aria-hidden="true"></span>
					<div>
						<h3>Email</h3>
						<p>support@build4u.in — checked twice a day.</p>
					</div>
				</li>
				<li class="timeline__item">
					<span class="timeline__marker" aria-hidden="true"></span>
					<div>
						<h3>Office</h3>
						<p>MIG-49, Barra-6, Kanpur (UP) 208027 — visits by arrangement.</p>
					</div>
				</li>
			</ol>
	</div>
</section>

<section class="section section--navy pill-band-section" aria-labelledby="pills-title">
	<span class="band-mesh" aria-hidden="true"></span>
	<div class="container">
			<div class="pill-band">
				<div>
					<p class="eyebrow eyebrow--light"><span class="eyebrow__dot" aria-hidden="true"></span>What we will not do</p>
					<h2 id="pills-title">No sequence, no drip campaign, no follow-up machine.</h2>
					<p>One reply, one follow-up if it goes quiet, then we leave it with you.</p>
				</div>
				<ul class="pill-row"><li>No auto-diallers</li><li>No drip emails</li><li>No pressure calls</li><li>No data sharing</li></ul>
			</div>
	</div>
</section>

<section class="section section--navy" aria-label="Client quote">
	<div class="container">
		
<blockquote class="quote-block">
	<?php echo b4u_icon( 'quote', 'icon--lg' ); ?>
	<p>They replied the same afternoon and told us honestly that our budget was better spent on one page than a rebuild.</p>
	<footer><strong>Owner</strong><span>Boutique studio, Kanpur — 2024</span></footer>
</blockquote>
	</div>
</section>
<section class="closing" aria-labelledby="closing-title">
	<div class="closing__media" aria-hidden="true"><span class="band-mesh" aria-hidden="true"></span></div>
	<div class="container">
		<h2 id="closing-title">Nothing else needed from you right now.</h2>
		<p>We will be in touch within one business day. If it is urgent, WhatsApp is the fastest route.</p>
		<div class="closing__actions"><a class="btn btn--light" href="tel:+917007607191"><?php echo b4u_icon( 'phone', 'icon--xs' ); ?>Call us</a><a class="btn btn--outline-light" href="mailto:support@build4u.in"><?php echo b4u_icon( 'mail', 'icon--xs' ); ?>Email</a></div>
		<p class="closing__contact">support@build4u.in · +91 700 760 7191</p>
	</div>
</section>

</div>

<?php
get_footer();
