<?php
/**
 * Template Name: Service — SMO4U
 *
 * SMO4U service page.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<div class="page">
<section class="page-hero" aria-labelledby="page-title">
	<div class="container">
		<nav class="breadcrumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a><span class="breadcrumbs__sep" aria-hidden="true">/</span><span aria-current="page">SMO4U</span></nav>
		<div class="page-hero__grid page-hero__grid--split">
			<div class="page-hero__copy">
				<p class="label">SMO4U</p>
				<h1 class="page-hero__title" id="page-title">A social presence that looks like your business.</h1>
				<p class="page-hero__lead">A calendar you approve once a month, creative built from your actual work, and replies handled by someone who knows the answer. Volume is not the goal — being believable is.</p>
				<div class="btn-row"><a class="btn btn--primary" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>">Plan the calendar<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a><a class="btn btn--secondary" href="<?php echo esc_url( b4u_page_url( 'pricing' ) ); ?>">See pricing</a></div>
				<ul class="hero-meta"><li><?php echo b4u_icon( 'check', 'icon--xs' ); ?>Calendar approved before anything is scheduled</li><li><?php echo b4u_icon( 'check', 'icon--xs' ); ?>Creative from your own work</li><li><?php echo b4u_icon( 'check', 'icon--xs' ); ?>Comment and DM handling included</li></ul>
			</div>
			<aside class="page-hero__aside"><p class="panel__title">At a glance</p><div class="facts"><div class="fact"><span class="fact__value">1</span><span class="fact__label">Monthly approval round</span></div><div class="fact"><span class="fact__value">5</span><span class="fact__label">Post formats per cycle</span></div><div class="fact"><span class="fact__value">0</span><span class="fact__label">Stock-photo filler</span></div></div></aside>
		</div>
	</div>
</section>

<section class="section section--tight" aria-label="SMO4U standards">
	<div class="container">
			<p class="label">SMO4U standards</p>
			<div class="stat-strip"><div class="stat"><span class="stat__value">12</span><span class="stat__label">Posts a month, planned</span></div><div class="stat"><span class="stat__value">48h</span><span class="stat__label">Approval turnaround</span></div><div class="stat"><span class="stat__value">0</span><span class="stat__label">Unapproved publishing</span></div><div class="stat"><span class="stat__value">5</span><span class="stat__label">Formats per cycle</span></div></div>
	</div>
</section>

<section class="section" aria-labelledby="problem-title">
	<div class="container">

			<div class="split split--7-5" data-sticky-split>
				<div class="split__col">
				<div class="split__body">
					<p class="sec-head__index"><span>01</span>The problem</p>
					<h2 class="sec-head__title" id="problem-title">Posting daily is not the same as being present.</h2>
					<p class="sec-head__lead">Generic quotes, festival greetings and a stock photo of a handshake do not make anyone trust you. What works is specific: the work, the process, the face behind it, and a reply when somebody comments.</p>
					<ul class="check-list"><li>Content nobody remembers two minutes later</li><li>No reply to genuine comments and DMs</li><li>No link between social effort and enquiries</li></ul>
					<div class="split__link"><div class="btn-row"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'pricing' ) ); ?>">What it costs<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div></div>
				</div>
				</div>
				<div class="split__col">
				<div class="panel">
					<p class="panel__title">What we change</p>
					<ul class="panel-list"><li><strong>Specific over generic</strong><span>Real projects, real process, real people — no stock library.</span></li><li><strong>One approval, one month</strong><span>You approve a calendar, we schedule and reply, you get a monthly read.</span></li><li><strong>A path to the enquiry</strong><span>Every post has somewhere to go: WhatsApp, a page, a booking.</span></li></ul>
					<p class="note">We would rather post eight good things than thirty forgettable ones.</p>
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
					<h2 class="sec-head__title" id="deliver-title">What a month contains.</h2>
					<p class="sec-head__lead">The same structure every month, so you always know what is coming.</p>
				</div>
				
			</div>
			<div class="plate-grid">
				<article class="plate" data-reveal>
					<div class="plate__top"><span>01</span><span class="plate__icon"><?php echo b4u_icon( 'calendar' ); ?></span></div>
					<h3 class="plate__title">A calendar</h3>
					<p class="plate__body">Twelve posts with copy, format and purpose, sent for approval on the 25th.</p>
					<div class="plate__foot"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>">Approve the next one<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div>
				</article>
				<article class="plate" data-reveal data-reveal-delay="1">
					<div class="plate__top"><span>02</span><span class="plate__icon"><?php echo b4u_icon( 'sparkles' ); ?></span></div>
					<h3 class="plate__title">Creative</h3>
					<p class="plate__body">Carousels, short video edits, before/after sets and quote cards built from your photographs.</p>
					<div class="plate__foot"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'work' ) ); ?>">See the work<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div>
				</article>
				<article class="plate" data-reveal data-reveal-delay="2">
					<div class="plate__top"><span>03</span><span class="plate__icon"><?php echo b4u_icon( 'message' ); ?></span></div>
					<h3 class="plate__title">Community</h3>
					<p class="plate__body">Comments and DMs answered within a working day using approved answers, escalated when needed.</p>
					<div class="plate__foot"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'whatsapp4u' ) ); ?>">WhatsApp side<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div>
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
					<h2 class="sec-head__title" id="pills-title">Five formats, rotated so the feed does not look repetitive.</h2>
					<p class="sec-head__lead">Formats are chosen to suit an Indian SME audience on a phone, where most of this is seen.</p>
				</div>
				<div class="split__col">
					<ul class="pill-list"><li>Project carousel</li><li>Process reel</li><li>Before / after</li><li>Team portrait</li><li>Customer answer</li><li>Offer post</li><li>Festival, done properly</li><li>Behind the scenes</li><li>Testimonial</li></ul>
				</div>
			</div>
	</div>
</section>

<section class="section section--ink" aria-labelledby="process-title"><span class="grid-veil" aria-hidden="true"></span>
		<div class="container">
			<div class="sec-head">
				<div>
					<p class="sec-head__index"><span>04</span>Process</p>
					<h2 class="sec-head__title" id="process-title">The monthly loop.</h2>
					<p class="sec-head__lead">Approval is the only step that needs you, and it takes about ten minutes.</p>
				</div>
				
			</div>
			<div class="step-list"><div class="step"><span class="step__num">01</span><h3 class="step__title">Plan</h3><p class="step__body">Review what worked, choose the angles, brief the creative.</p></div><div class="step"><span class="step__num">02</span><h3 class="step__title">Approve</h3><p class="step__body">Calendar and copy sent on the 25th, approved by the 28th.</p></div><div class="step"><span class="step__num">03</span><h3 class="step__title">Publish</h3><p class="step__body">Scheduled, with first-hour engagement checks and replies.</p></div><div class="step"><span class="step__num">04</span><h3 class="step__title">Read</h3><p class="step__body">Saves, shares, DMs and profile actions in one short monthly note.</p></div>
			</div>
		</div>
</section>

<section class="section" aria-labelledby="timeline-title">
	<div class="container">

			<div class="sec-head">
				<div>
					<p class="sec-head__index"><span>05</span>Timeline</p>
					<h2 class="sec-head__title" id="timeline-title">What the first three months look like.</h2>
					<p class="sec-head__lead">A realistic ramp for an account starting from near-zero.</p>
				</div>
				
			</div>
			<ol class="timeline"><li class="timeline__row"><span class="timeline__marker">Month 1</span><h3>Month 1 — Reset</h3><p>Profile cleanup, highlight covers, tone guide, first calendar.</p></li><li class="timeline__row"><span class="timeline__marker">Month 2</span><h3>Month 2 — Rhythm</h3><p>Full month published, replies handled, first performance read.</p></li><li class="timeline__row"><span class="timeline__marker">Month 3</span><h3>Month 3 — What works</h3><p>Double down on the two formats that earn saves and DMs.</p></li><li class="timeline__row"><span class="timeline__marker">Month 4+</span><h3>Month 4+ — Compound</h3><p>Consistent cadence, seasonal planning, and a link to WhatsApp and the site.</p></li>
			</ol>
	</div>
</section>

<section class="section" aria-labelledby="scope-title">
	<div class="container">

			<div class="sec-head">
				<div>
					<p class="sec-head__index"><span>06</span>Scope</p>
					<h2 class="sec-head__title" id="scope-title">Scope and extras.</h2>
					<p class="sec-head__lead">Creative volume is the variable, so it is priced explicitly.</p>
				</div>
				
			</div>
			<div class="table-wrap">
				<table class="table">
					<thead><tr><th scope="col">Item</th><th scope="col">In the scope</th><th scope="col">Quoted separately</th></tr></thead>
					<tbody><tr><td>Posts</td><td>12 per month</td><td>Additional 8-post block</td></tr><tr><td>Video</td><td>2 short edits</td><td>On-site shoots</td></tr><tr><td>Replies</td><td>Comments and DMs</td><td>Full inbox management</td></tr><tr><td>Paid</td><td>Not included</td><td>Boosted posts via Marketing4U</td></tr><tr><td>Photography</td><td>Your photos, edited</td><td>Photographer day rate</td></tr></tbody>
				</table>
			</div>
			<p class="section-note">If you have no photographs, we plan a half-day shoot once rather than filling the feed with stock.</p>
	</div>
</section>

<section class="section section--paper" aria-labelledby="fit-title">
	<div class="container">

			<div class="sec-head">
				<div>
					<p class="sec-head__index"><span>07</span>Fit</p>
					<h2 class="sec-head__title" id="fit-title">Who this is for.</h2>
					<p class="sec-head__lead">Best for businesses that want to be found credible, not loud.</p>
				</div>
				
			</div>
			<div class="plate-grid">
				<article class="plate" data-reveal>
					<div class="plate__top"><span>01</span><span class="plate__icon"><?php echo b4u_icon( 'users' ); ?></span></div>
					<h3 class="plate__title">Local credibility</h3>
					<p class="plate__body">Customers check your profile before they call. It should look alive and specific.</p>
					
				</article>
				<article class="plate" data-reveal data-reveal-delay="1">
					<div class="plate__top"><span>02</span><span class="plate__icon"><?php echo b4u_icon( 'bolt' ); ?></span></div>
					<h3 class="plate__title">Founder-led brands</h3>
					<p class="plate__body">The face of the business is the differentiator, and the feed should show it.</p>
					
				</article>
				<article class="plate" data-reveal data-reveal-delay="2">
					<div class="plate__top"><span>03</span><span class="plate__icon"><?php echo b4u_icon( 'filter' ); ?></span></div>
					<h3 class="plate__title">Not for vanity volume</h3>
					<p class="plate__body">If the goal is followers for their own sake, we are the wrong team.</p>
					
				</article>
			</div>
	</div>
</section>

<section class="section section--paper" aria-label="Client quote">
	<div class="container">
			<figure class="quote-slab">
				<span class="quote-slab__mark"><?php echo b4u_icon( 'quote', 'icon--lg' ); ?></span>
				<blockquote class="quote-slab__text">The calendar takes me ten minutes to approve and the posts finally look like our workshop instead of a stock library.</blockquote>
				<figcaption class="quote-slab__meta"><strong>Co-founder</strong><span>Furniture studio, Kanpur — 2024</span></figcaption>
			</figure>
	</div>
</section>

<section class="section" aria-labelledby="faq-title">
	<div class="container">

			<div class="split split--5-7" data-sticky-split>
				<div class="split__col">
					<p class="sec-head__index"><span>08</span>Questions</p>
					<h2 class="sec-head__title" id="faq-title">Social questions.</h2>
					<p class="sec-head__lead">Answered before you have to ask them on a call.</p>
				</div>
				<div class="split__col">
					<div class="faq"><details class="faq__item"><summary>Do I have to appear on camera?</summary><div class="faq__body"><p>No. Product, process and workshop content performs well without a face. If you are comfortable on camera, we use it.</p></div></details><details class="faq__item"><summary>Which platforms?</summary><div class="faq__body"><p>Instagram and Facebook are the default for this audience. LinkedIn is added when the buyers are businesses.</p></div></details><details class="faq__item"><summary>Who replies to messages?</summary><div class="faq__body"><p>We do, using approved answers, and we escalate anything that needs pricing or a commitment.</p></div></details><details class="faq__item"><summary>Can we reuse the content elsewhere?</summary><div class="faq__body"><p>Yes. Everything is delivered in editable form for WhatsApp status, email and the website.</p></div></details><details class="faq__item"><summary>What if we do not like a post?</summary><div class="faq__body"><p>You approve the calendar before scheduling. If a post underperforms later, we retire the format.</p></div></details></div>
				</div>
			</div>
	</div>
</section>

<section class="cta-slab" aria-labelledby="closing-title">
	<div class="container">
		<div class="cta-slab__inner">
			<div>
				<p class="label">Next step</p>
				<h2 id="closing-title">Show the work, not the stock photos.</h2>
				<p>Send a link to your profile and we will tell you the three things to change this month.</p>
				<p class="cta-slab__contact">support@build4u.in · +91 700 760 7191 · Kanpur, UP</p>
			</div>
			<div class="cta-slab__actions"><a class="btn btn--light" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>">Plan the calendar<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a><a class="btn btn--outline-light" href="https://wa.me/917007607191?text=Hello%2C%20I%27d%20like%20to%20discuss%20digital%20services%20for%20my%20business." target="_blank" rel="noopener noreferrer"><?php echo b4u_icon( 'message', 'icon--xs' ); ?>WhatsApp us</a></div>
		</div>
	</div>
</section>

</div>

<?php
get_footer();
