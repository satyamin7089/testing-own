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
			<p class="label"><span class="label__dot" aria-hidden="true"></span>Enquiry received</p>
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
			<p class="label">What to expect</p>
			<div class="stat-strip"><div class="stat"><span class="stat__value">< 1 day</span><span class="stat__label">Reply to a written brief</span></div><div class="stat"><span class="stat__value">20 min</span><span class="stat__label">First call</span></div><div class="stat"><span class="stat__value">Mon–Sat</span><span class="stat__label">9:30 – 18:30 IST</span></div><div class="stat"><span class="stat__value">0</span><span class="stat__label">Sales sequences</span></div></div>
	</div>
</section>

<section class="section" aria-labelledby="next-title">
	<div class="container">

			<div class="sec-head">
				<div>
					<p class="sec-head__index"><span>05</span>Next</p>
					<h2 class="sec-head__title" id="next-title">What happens now.</h2>
					<p class="sec-head__lead">Three steps, in this order.</p>
				</div>
				
			</div>
			<div class="plate-grid">
				<article class="plate" data-reveal>
					<div class="plate__top"><span>01</span><span class="plate__icon"><?php echo b4u_icon( 'mail' ); ?></span></div>
					<h3 class="plate__title">1. We read it</h3>
					<p class="plate__body">The brief goes to the team that scopes work, not to a shared inbox nobody owns.</p>
					
				</article>
				<article class="plate" data-reveal data-reveal-delay="1">
					<div class="plate__top"><span>02</span><span class="plate__icon"><?php echo b4u_icon( 'clock' ); ?></span></div>
					<h3 class="plate__title">2. We reply</h3>
					<p class="plate__body">Within one business day: either specific questions, or a time for a 20-minute call.</p>
					
				</article>
				<article class="plate" data-reveal data-reveal-delay="2">
					<div class="plate__top"><span>03</span><span class="plate__icon"><?php echo b4u_icon( 'code' ); ?></span></div>
					<h3 class="plate__title">3. You get a read</h3>
					<p class="plate__body">After the call, a short written document: what we would fix first and what it costs.</p>
					
				</article>
			</div>
	</div>
</section>

<section class="section" aria-labelledby="wait-title">
	<div class="container">

			<div class="split split--7-5" data-sticky-split>
				<div class="split__col">
				<div class="split__body">
					<p class="sec-head__index"><span>06</span>While you wait</p>
					<h2 class="sec-head__title" id="wait-title">Two things worth reading.</h2>
					<p class="sec-head__lead">If your enquiry was about a slow site or about enquiries going missing, these pages cover the same ground in more detail.</p>
					<ul class="check-list"><li>The stack page explains why we remove plugins before adding them</li><li>The ecosystem page shows how the five services connect to one record</li></ul>
					<div class="split__link"><div class="btn-row"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'journal' ) ); ?>">Read the journal<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div></div>
				</div>
				</div>
				<div class="split__col">
				<div class="panel">
					<p class="panel__title">Direct contact</p>
					<ul class="panel-list"><li><strong>Phone</strong><span>+91 700 760 7191 — Mon to Sat, 9:30–18:30 IST</span></li><li><strong>Email</strong><span>support@build4u.in — answered within one business day</span></li><li><strong>WhatsApp</strong><span>Fastest during working hours</span></li><li><strong>Office</strong><span>MIG-49, Barra-6, Kanpur (UP) 208027 — IN</span></li></ul>
					
				</div>
				</div>
			</div>
	</div>
</section>

<section class="section section--paper" aria-labelledby="read-title">
	<div class="container">

			<div class="sec-head">
				<div>
					<p class="sec-head__index"><span>07</span>Not urgent?</p>
					<h2 class="sec-head__title" id="read-title">Read how we work.</h2>
					<p class="sec-head__lead">No pressure to reply today.</p>
				</div>
				
			</div>
			<div class="plate-grid">
				<article class="plate" data-reveal>
					<div class="plate__top"><span>01</span><span class="plate__icon"><?php echo b4u_icon( 'layout' ); ?></span></div>
					<h3 class="plate__title">Services</h3>
					<p class="plate__body">What each discipline delivers, in detail.</p>
					<div class="plate__foot"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'services' ) ); ?>">Open services<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div>
				</article>
				<article class="plate" data-reveal data-reveal-delay="1">
					<div class="plate__top"><span>02</span><span class="plate__icon"><?php echo b4u_icon( 'chart' ); ?></span></div>
					<h3 class="plate__title">Pricing</h3>
					<p class="plate__body">Published starting points and what is never marked up.</p>
					<div class="plate__foot"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'pricing' ) ); ?>">Open pricing<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div>
				</article>
				<article class="plate" data-reveal data-reveal-delay="2">
					<div class="plate__top"><span>03</span><span class="plate__icon"><?php echo b4u_icon( 'code' ); ?></span></div>
					<h3 class="plate__title">Technology</h3>
					<p class="plate__body">The stack we run and why it will still work in three years.</p>
					<div class="plate__foot"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'technology' ) ); ?>">Open technology<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div>
				</article>
			</div>
	</div>
</section>

<section class="section" aria-labelledby="faq-title">
	<div class="container">

			<div class="split split--5-7" data-sticky-split>
				<div class="split__col">
					<p class="sec-head__index"><span>08</span>Questions</p>
					<h2 class="sec-head__title" id="faq-title">Just a few notes.</h2>
					<p class="sec-head__lead">Answered here so you do not need a second email.</p>
				</div>
				<div class="split__col">
					<div class="faq"><details class="faq__item"><summary>Did my form actually send?</summary><div class="faq__body"><p>If you see this page, the submission reached the site. A confirmation email is sent to you as well.</p></div></details><details class="faq__item"><summary>Can I add something?</summary><div class="faq__body"><p>Reply to the confirmation email or message us on WhatsApp with the same name — it is added to your enquiry.</p></div></details><details class="faq__item"><summary>Do you work with businesses outside Kanpur?</summary><div class="faq__body"><p>Yes, most clients are across India and the process runs remotely.</p></div></details></div>
				</div>
			</div>
	</div>
</section>


<section class="section" aria-labelledby="urgent-title">
	<div class="container">

			<div class="sec-head">
				<div>
					<p class="sec-head__index"><span>05</span>If it is urgent</p>
					<h2 class="sec-head__title" id="urgent-title">The fastest route to a human.</h2>
					<p class="sec-head__lead">Nothing here is monitored overnight, and we would rather tell you that than pretend otherwise.</p>
				</div>
				
			</div>
			<ol class="timeline"><li class="timeline__row"><span class="timeline__marker">WhatsApp</span><h3>WhatsApp — fastest</h3><p>9:30–18:30 IST, Monday to Saturday.</p></li><li class="timeline__row"><span class="timeline__marker">Phone</span><h3>Phone — answered by the team</h3><p>+91 700 760 7191, not a call centre.</p></li><li class="timeline__row"><span class="timeline__marker">Email</span><h3>Email — twice a day</h3><p>support@build4u.in, checked morning and evening.</p></li><li class="timeline__row"><span class="timeline__marker">Office</span><h3>Office — by arrangement</h3><p>MIG-49, Barra-6, Kanpur (UP) 208027.</p></li>
			</ol>
	</div>
</section>

<section class="section section--ink" aria-labelledby="pills-title">
	<span class="grid-veil" aria-hidden="true"></span>
	<div class="container">
			<div class="split split--5-7">
				<div class="split__col">
					<p class="sec-head__index"><span>06</span>What we will not do</p>
					<h2 class="sec-head__title" id="pills-title">No sequence, no drip campaign, no follow-up machine.</h2>
					<p class="sec-head__lead">One reply, one follow-up if it goes quiet, then we leave it with you.</p>
				</div>
				<div class="split__col">
					<ul class="pill-list"><li>No auto-diallers</li><li>No drip emails</li><li>No pressure calls</li><li>No data sharing</li></ul>
				</div>
			</div>
	</div>
</section>

<section class="section section--ink" aria-label="Client quote">
	<span class="grid-veil" aria-hidden="true"></span>
	<div class="container">
			<figure class="quote-slab">
				<span class="quote-slab__mark"><?php echo b4u_icon( 'quote', 'icon--lg' ); ?></span>
				<blockquote class="quote-slab__text">They replied the same afternoon and told us honestly that our budget was better spent on one page than a rebuild.</blockquote>
				<figcaption class="quote-slab__meta"><strong>Owner</strong><span>Boutique studio, Kanpur — 2024</span></figcaption>
			</figure>
	</div>
</section>
<section class="cta-slab" aria-labelledby="closing-title">
	<div class="container">
		<div class="cta-slab__inner">
			<div>
				<p class="label">Next step</p>
				<h2 id="closing-title">Nothing else needed from you right now.</h2>
				<p>We will be in touch within one business day. If it is urgent, WhatsApp is the fastest route.</p>
				<p class="cta-slab__contact">support@build4u.in · +91 700 760 7191</p>
			</div>
			<div class="cta-slab__actions"><a class="btn btn--light" href="tel:+917007607191"><?php echo b4u_icon( 'phone', 'icon--xs' ); ?>Call us</a><a class="btn btn--outline-light" href="mailto:support@build4u.in"><?php echo b4u_icon( 'mail', 'icon--xs' ); ?>Email</a></div>
		</div>
	</div>
</section>

</div>

<?php
get_footer();
