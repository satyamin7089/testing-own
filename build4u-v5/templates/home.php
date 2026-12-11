<?php
/**
 * Template Name: Home
 *
 * The homepage. Copy is written directly in this file — no content arrays, no
 * component calls — so anything on this page can be edited in one place.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

get_header();

$contact = b4u_contact();
$theme   = get_template_directory_uri();
?>

<div class="home">

	<!-- =====================================================================
	     1. Hero
	     ================================================================== -->
	<section class="hero" aria-labelledby="hero-title">
		<div class="hero__bg" aria-hidden="true">
			<span class="hero__orb hero__orb--a"></span>
			<span class="hero__orb hero__orb--b"></span>
			<span class="hero__orb hero__orb--c"></span>
		</div>

		<div class="container hero__inner">
			<div class="hero__copy">
				<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>Build4U · Kanpur, India</p>

				<h1 class="hero__title" id="hero-title">
					<span>Build. Connect.</span>
					<span>Get Found. Engage.</span>
					<span class="hero__accent">Grow.</span>
				</h1>

				<p class="hero__lead">
					Everything your business needs to build a stronger digital presence, connect with
					customers and accelerate growth — all under one roof.
				</p>

				<div class="hero__actions">
					<a class="btn btn--primary btn--lg" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>">
						Let&rsquo;s Build Something
						<?php echo b4u_icon( 'arrow-right', 'btn__icon' ); ?>
					</a>
					<a class="btn btn--secondary btn--lg" href="<?php echo esc_url( b4u_page_url( 'services' ) ); ?>">
						Explore Our Services
					</a>
				</div>

				<ul class="hero__trust">
					<li><?php echo b4u_icon( 'check' ); ?>Five disciplines, one team</li>
					<li><?php echo b4u_icon( 'clock' ); ?>SEO measured in months, not days</li>
					<li><?php echo b4u_icon( 'shield' ); ?>No page builder, no jQuery</li>
				</ul>
			</div>

			<div class="hero__art">
				<span class="art-ring" aria-hidden="true"></span>
				<span class="art-ring art-ring--two" aria-hidden="true"></span>

				<figure class="art-frame">
					<img
						src="<?php echo esc_url( $theme . '/assets/img/hero-glass-1180.webp' ); ?>"
						srcset="<?php echo esc_url( $theme . '/assets/img/hero-glass-860.webp' ); ?> 860w,
							<?php echo esc_url( $theme . '/assets/img/hero-glass-1180.webp' ); ?> 1180w"
						sizes="(max-width: 1080px) 88vw, 560px"
						width="1180" height="1180"
						alt="Abstract glass ribbons in electric blue and cyan"
						fetchpriority="high"
						decoding="async">
				</figure>

				<div class="art-card art-card--system">
					<p class="art-card__label"><?php echo b4u_icon( 'layers' ); ?>One system</p>
					<ul class="art-stack">
						<li><span><?php echo b4u_icon( 'layout' ); ?>Website</span><b>Found</b></li>
						<li><span><?php echo b4u_icon( 'message' ); ?>WhatsApp</span><b>Answered</b></li>
						<li><span><?php echo b4u_icon( 'search' ); ?>Search</span><b>Compounding</b></li>
					</ul>
				</div>

				<div class="art-card art-card--build">
					<strong><em>0</em> plugins</strong>
					<small>Custom theme, first-party code, self-hosted fonts.</small>
				</div>

				<span class="art-pill"><span class="status-dot" aria-hidden="true"></span>Made in Kanpur · working across India</span>
			</div>
		</div>
	</section>

	<!-- =====================================================================
	     2. Discipline strip
	     ================================================================== -->
	<section class="strip" aria-label="Our five disciplines">
		<div class="container strip__inner">
			<p class="strip__label">What we do</p>
			<ul class="strip__items">
				<li><?php echo b4u_icon( 'layout' ); ?>Website4U</li>
				<li><?php echo b4u_icon( 'message' ); ?>WhatsApp4U</li>
				<li><?php echo b4u_icon( 'search' ); ?>SEO4U</li>
				<li><?php echo b4u_icon( 'share' ); ?>SMO4U</li>
				<li><?php echo b4u_icon( 'mail' ); ?>Marketing4U</li>
			</ul>
		</div>
	</section>

	<!-- =====================================================================
	     3. Services — bento
	     ================================================================== -->
	<section class="section" aria-labelledby="services-title">
		<div class="container">
			<div class="section-head">
				<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>Services</p>
				<h2 class="section-head__title" id="services-title">Five disciplines. One accountable team.</h2>
				<p class="section-head__lead">
					Start with the problem that costs you the most. The rest connects later without a rebuild.
				</p>
			</div>

			<div class="bento">
				<a class="bento__card bento__card--feature" href="<?php echo esc_url( b4u_page_url( 'website4u' ) ); ?>">
					<div class="bento__head">
						<span class="bento__icon"><?php echo b4u_icon( 'layout' ); ?></span>
						<span class="bento__index">01 / Website4U</span>
					</div>
					<div>
						<h3 class="bento__title">Websites that earn the enquiry.</h3>
						<p class="bento__copy">
							Conversion-led design, sub-two-second targets on a real 4G profile, WhatsApp and
							form capture built in. No page builder, no plugin stack to maintain.
						</p>
					</div>
					<div class="bento__art">
						<img
							src="<?php echo esc_url( $theme . '/assets/img/orbs-760.webp' ); ?>"
							srcset="<?php echo esc_url( $theme . '/assets/img/orbs-520.webp' ); ?> 520w,
								<?php echo esc_url( $theme . '/assets/img/orbs-760.webp' ); ?> 760w"
							sizes="(max-width: 900px) 90vw, 420px"
							width="760" height="507"
							alt="Abstract glass spheres in ice blue and navy"
							loading="lazy" decoding="async">
					</div>
					<span class="bento__link">Explore Website4U <?php echo b4u_icon( 'arrow-right' ); ?></span>
				</a>

				<a class="bento__card" href="<?php echo esc_url( b4u_page_url( 'whatsapp4u' ) ); ?>">
					<div class="bento__head">
						<span class="bento__icon"><?php echo b4u_icon( 'message' ); ?></span>
						<span class="bento__index">02 / WhatsApp4U</span>
					</div>
					<h3 class="bento__title">Enquiries answered where they already are.</h3>
					<p class="bento__copy">
						Official WhatsApp Business Platform setup, approved templates and follow-ups that do
						not depend on somebody remembering.
					</p>
					<span class="bento__link">Explore WhatsApp4U <?php echo b4u_icon( 'arrow-right' ); ?></span>
				</a>

				<a class="bento__card" href="<?php echo esc_url( b4u_page_url( 'seo4u' ) ); ?>">
					<div class="bento__head">
						<span class="bento__icon"><?php echo b4u_icon( 'search' ); ?></span>
						<span class="bento__index">03 / SEO4U</span>
					</div>
					<h3 class="bento__title">Research first. Rankings later.</h3>
					<p class="bento__copy">
						Query mapping, technical fixes and planned content that compound. Meaningful movement
						in three to six months, compounding from six to twelve.
					</p>
					<span class="bento__link">Explore SEO4U <?php echo b4u_icon( 'arrow-right' ); ?></span>
				</a>

				<a class="bento__card" href="<?php echo esc_url( b4u_page_url( 'smo4u' ) ); ?>">
					<div class="bento__head">
						<span class="bento__icon"><?php echo b4u_icon( 'share' ); ?></span>
						<span class="bento__index">04 / SMO4U</span>
					</div>
					<h3 class="bento__title">A social presence that looks maintained.</h3>
					<p class="bento__copy">
						Planned content, human approval, assisted scheduling. No bots, no purchased
						followers, no engagement that has to be explained.
					</p>
					<span class="bento__link">Explore SMO4U <?php echo b4u_icon( 'arrow-right' ); ?></span>
				</a>

				<a class="bento__card" href="<?php echo esc_url( b4u_page_url( 'marketing4u' ) ); ?>">
					<div class="bento__head">
						<span class="bento__icon"><?php echo b4u_icon( 'mail' ); ?></span>
						<span class="bento__index">05 / Marketing4U</span>
					</div>
					<h3 class="bento__title">Email that people are allowed to receive.</h3>
					<p class="bento__copy">
						Consent-based lists, segments that mean something, and nurture sequences written to
						get a reply — not a purchase.
					</p>
					<span class="bento__link">Explore Marketing4U <?php echo b4u_icon( 'arrow-right' ); ?></span>
				</a>
			</div>
		</div>
	</section>

	<!-- =====================================================================
	     4. Connected system
	     ================================================================== -->
	<section class="system" aria-labelledby="system-title">
		<div class="system__media" aria-hidden="true">
			<img
				src="<?php echo esc_url( $theme . '/assets/img/mesh-1600.webp' ); ?>"
				width="1600" height="686"
				alt="" loading="lazy" decoding="async">
		</div>

		<div class="container system__inner">
			<div>
				<p class="eyebrow eyebrow--light"><span class="eyebrow__dot" aria-hidden="true"></span>One digital partner</p>
				<h2 id="system-title">Everything connected, nothing bolted on.</h2>
				<p class="system__lead">
					Most businesses do not have a marketing problem. They have five disconnected tools,
					three agencies and one spreadsheet. We replace that with a single system.
				</p>

				<ul class="system__list">
					<li>
						<span><?php echo b4u_icon( 'layers' ); ?></span>
						<div>
							<strong>One architecture</strong>
							The same design system, codebase and content model across every channel.
						</div>
					</li>
					<li>
						<span><?php echo b4u_icon( 'users' ); ?></span>
						<div>
							<strong>One team</strong>
							The people who build the site also run the search, social and email work.
						</div>
					</li>
					<li>
						<span><?php echo b4u_icon( 'gauge' ); ?></span>
						<div>
							<strong>One standard</strong>
							Speed, accessibility and honesty are release criteria, not optional extras.
						</div>
					</li>
				</ul>
			</div>

			<div class="system__visual">
				<svg class="system__rings" viewBox="0 0 400 400" aria-hidden="true" focusable="false">
					<circle cx="200" cy="200" r="186"></circle>
					<circle cx="200" cy="200" r="132"></circle>
					<circle cx="200" cy="200" r="78"></circle>
				</svg>

				<div class="system__core">
					<?php echo b4u_icon( 'sparkles' ); ?>
					<strong>Your business</strong>
					<small>One record · one voice</small>
				</div>

				<span class="system__node system__node--1"><?php echo b4u_icon( 'layout' ); ?>Website4U</span>
				<span class="system__node system__node--2"><?php echo b4u_icon( 'search' ); ?>SEO4U</span>
				<span class="system__node system__node--3"><?php echo b4u_icon( 'message' ); ?>WhatsApp4U</span>
				<span class="system__node system__node--4"><?php echo b4u_icon( 'mail' ); ?>Marketing4U</span>
				<span class="system__node system__node--5"><?php echo b4u_icon( 'share' ); ?>SMO4U</span>
			</div>
		</div>
	</section>

	<!-- =====================================================================
	     5. Problem → answer
	     ================================================================== -->
	<section class="section section--ice" aria-labelledby="problem-title">
		<div class="container premium-split">
			<div>
				<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>The problem</p>
				<h2 id="problem-title" class="section-head__title">“My site is slow — but the problem isn’t my hosting.”</h2>
				<div class="quote-block" style="margin-top: var(--s-5)">
					<?php echo b4u_icon( 'quote' ); ?>
					<p>
						Seventeen plugins, each loading features nobody uses, is the usual cause. Hosting gets
						blamed because it is the easiest thing to change.
					</p>
					<cite>A pattern we see on almost every audit</cite>
				</div>
			</div>

			<div>
				<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>The answer</p>
				<h2 class="section-head__title">Measure first, rebuild only what earns it.</h2>
				<ul class="answer-list">
					<li>
						<span><?php echo b4u_icon( 'gauge' ); ?></span>
						<div>
							<strong>Audit what actually loads</strong>
							<p>A real page-weight and request list per template, on a throttled 4G profile — not a desktop score.</p>
						</div>
					</li>
					<li>
						<span><?php echo b4u_icon( 'puzzle' ); ?></span>
						<div>
							<strong>Replace overlap with first-party code</strong>
							<p>One purpose-built module for the jobs three plugins were fighting over.</p>
						</div>
					</li>
					<li>
						<span><?php echo b4u_icon( 'chart' ); ?></span>
						<div>
							<strong>Measure again, report honestly</strong>
							<p>Before and after numbers for speed and enquiries, including what did not improve.</p>
						</div>
					</li>
					<li>
						<span><?php echo b4u_icon( 'shield' ); ?></span>
						<div>
							<strong>Keep it maintainable</strong>
							<p>Documented, update-safe and handed over with a walkthrough for your team.</p>
						</div>
					</li>
				</ul>
			</div>
		</div>
	</section>

	<!-- =====================================================================
	     6. Process
	     ================================================================== -->
	<section class="section" aria-labelledby="process-title">
		<div class="container">
			<div class="section-head">
				<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>How we work</p>
				<h2 class="section-head__title" id="process-title">Four steps, no mystery.</h2>
				<p class="section-head__lead">
					Every engagement runs in the same order, so you always know what happens next and what
					is expected of you.
				</p>
			</div>

			<div class="rail">
				<div class="rail__step">
					<h3>Understand</h3>
					<p>A 20-minute call, then a written read of what is working, what is not, and what it costs you.</p>
				</div>
				<div class="rail__step">
					<h3>Plan</h3>
					<p>A scoped plan with one primary action per page, an honest timeline and a fixed quote.</p>
				</div>
				<div class="rail__step">
					<h3>Build</h3>
					<p>Design and code in the open, reviewed on real devices at every breakpoint, never a surprise at the end.</p>
				</div>
				<div class="rail__step">
					<h3>Grow</h3>
					<p>Launch, measure, then monthly work against enquiries — with reporting you can actually read.</p>
				</div>
			</div>
		</div>
	</section>

	<!-- =====================================================================
	     7. Plans
	     ================================================================== -->
	<section class="section section--tight" aria-labelledby="plans-title">
		<div class="container">
			<div class="section-head">
				<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>Plans</p>
				<h2 class="section-head__title" id="plans-title">Custom-quoted, because scope differs.</h2>
				<p class="section-head__lead">
					No invented price list. You get a fixed quote after the first call, split clearly into
					one-time build and recurring work.
				</p>
			</div>

			<div class="plan-grid">
				<article class="plan-card">
					<span class="plan-card__icon"><?php echo b4u_icon( 'layout' ); ?></span>
					<h3 class="plan-card__name">Starter</h3>
					<p class="plan-card__for">A first serious website, or a focused fix.</p>
					<p class="plan-card__price">Custom quote</p>
					<ul class="plan-card__list">
						<li><?php echo b4u_icon( 'check' ); ?>Up to six core pages</li>
						<li><?php echo b4u_icon( 'check' ); ?>WhatsApp and form capture built in</li>
						<li><?php echo b4u_icon( 'check' ); ?>Mobile-first build, sub-2s target</li>
						<li><?php echo b4u_icon( 'check' ); ?>On-page SEO and schema</li>
						<li><?php echo b4u_icon( 'check' ); ?>30-day post-launch support</li>
					</ul>
					<div class="plan-card__foot">
						<a class="btn btn--secondary btn--block" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>">Discuss Starter</a>
					</div>
				</article>

				<article class="plan-card plan-card--popular">
					<span class="plan-card__badge">Most chosen</span>
					<span class="plan-card__icon"><?php echo b4u_icon( 'bolt' ); ?></span>
					<h3 class="plan-card__name">Growth</h3>
					<p class="plan-card__for">A business ready to be found and followed up.</p>
					<p class="plan-card__price">Custom quote</p>
					<ul class="plan-card__list">
						<li><?php echo b4u_icon( 'check' ); ?>Everything in Starter</li>
						<li><?php echo b4u_icon( 'check' ); ?>SEO research sprint and query map</li>
						<li><?php echo b4u_icon( 'check' ); ?>WhatsApp Business Platform setup</li>
						<li><?php echo b4u_icon( 'check' ); ?>Email nurture and consent capture</li>
						<li><?php echo b4u_icon( 'check' ); ?>Monthly reporting on enquiries</li>
					</ul>
					<div class="plan-card__foot">
						<a class="btn btn--primary btn--block" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>">Discuss Growth</a>
					</div>
				</article>

				<article class="plan-card">
					<span class="plan-card__icon"><?php echo b4u_icon( 'layers' ); ?></span>
					<h3 class="plan-card__name">Scale</h3>
					<p class="plan-card__for">Multi-service operations with real volume.</p>
					<p class="plan-card__price">Custom quote</p>
					<ul class="plan-card__list">
						<li><?php echo b4u_icon( 'check' ); ?>Everything in Growth</li>
						<li><?php echo b4u_icon( 'check' ); ?>Custom modules and integrations</li>
						<li><?php echo b4u_icon( 'check' ); ?>Payments without WooCommerce</li>
						<li><?php echo b4u_icon( 'check' ); ?>Automation queue and scheduling</li>
						<li><?php echo b4u_icon( 'check' ); ?>Quarterly roadmap and review</li>
					</ul>
					<div class="plan-card__foot">
						<a class="btn btn--secondary btn--block" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>">Discuss Scale</a>
					</div>
				</article>
			</div>

			<p class="center" style="margin-top: var(--s-5); font-size: .875rem; color: var(--c-muted);">
				Platform charges — domain, hosting, WhatsApp conversation fees, email sending — are billed by
				those providers, never marked up by us.
				<a href="<?php echo esc_url( b4u_page_url( 'pricing' ) ); ?>">See how pricing works</a>
			</p>
		</div>
	</section>

	<!-- =====================================================================
	     8. FAQ
	     ================================================================== -->
	<section class="section section--ice" aria-labelledby="faq-title">
		<div class="container premium-split">
			<div>
				<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>Questions</p>
				<h2 class="section-head__title" id="faq-title">Answered before you have to ask.</h2>
				<p class="section-head__lead">
					Still unsure? Call <a href="tel:<?php echo esc_attr( $contact['phone_raw'] ); ?>"><?php echo esc_html( $contact['phone'] ); ?></a>
					or send the brief — we reply within one business day.
				</p>
			</div>

			<div class="faq-list">
				<details class="faq-item">
					<summary>What does “one digital partner” actually mean?</summary>
					<div class="faq-item__body">
						<p>One team is accountable for the website, WhatsApp, search, social and email — instead
							of four vendors who each blame the last one.</p>
					</div>
				</details>
				<details class="faq-item">
					<summary>Do you use a page builder or a plugin stack?</summary>
					<div class="faq-item__body">
						<p>No. Custom themes and first-party modules, so pages stay fast and the attack surface
							stays small. If a plugin is genuinely the right tool, we say so and explain why.</p>
					</div>
				</details>
				<details class="faq-item">
					<summary>How long before SEO shows results?</summary>
					<div class="faq-item__body">
						<p>Meaningful movement in three to six months, compounding from six to twelve. Anyone
							promising page one in fifteen days is guessing.</p>
					</div>
				</details>
				<details class="faq-item">
					<summary>What does it cost?</summary>
					<div class="faq-item__body">
						<p>Scope decides it. After a 20-minute call you get a fixed quote split into one-time
							build and recurring work — with third-party charges listed separately.</p>
					</div>
				</details>
				<details class="faq-item">
					<summary>Can you work with our existing site?</summary>
					<div class="faq-item__body">
						<p>Often, yes. If the foundation is sound we improve it. If it would cost more to repair
							than rebuild, we say that plainly and show the numbers.</p>
					</div>
				</details>
			</div>
		</div>
	</section>

	<!-- =====================================================================
	     9. Closing band
	     ================================================================== -->
	<section class="closing" aria-labelledby="closing-title">
		<div class="closing__media" aria-hidden="true">
			<img
				src="<?php echo esc_url( $theme . '/assets/img/mesh-1600.webp' ); ?>"
				width="1600" height="686"
				alt="" loading="lazy" decoding="async">
		</div>

		<div class="container">
			<h2 id="closing-title">Tell us what is not working.</h2>
			<p>
				A 20-minute call is usually enough to say whether we are the right partner — and what we
				would fix first.
			</p>

			<div class="closing__actions">
				<a class="btn btn--primary btn--lg" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>">
					Get a free presence review
					<?php echo b4u_icon( 'arrow-right', 'btn__icon' ); ?>
				</a>
				<a class="btn btn--outline-light btn--lg" href="<?php echo esc_url( b4u_whatsapp_url() ); ?>" target="_blank" rel="noopener noreferrer">
					<?php echo b4u_icon( 'message', 'btn__icon' ); ?>WhatsApp us
				</a>
			</div>

			<p class="closing__contact">
				<a href="tel:<?php echo esc_attr( $contact['phone_raw'] ); ?>"><?php echo esc_html( $contact['phone'] ); ?></a>
				<span aria-hidden="true">·</span>
				<a href="mailto:<?php echo esc_attr( $contact['email'] ); ?>"><?php echo esc_html( $contact['email'] ); ?></a>
			</p>
		</div>
	</section>

</div>

<?php
get_footer();
