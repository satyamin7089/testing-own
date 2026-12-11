<?php
/**
 * Template Name: Pricing & Plans
 * Template Post Type: page
 *
 * All copy lives in this file. Nothing is pulled from an options array, so a
 * price sentence or a plan bullet is edited exactly where it renders.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

get_header();

$contact = b4u_contact();
?>

<section class="page-hero">
	<div class="page-hero__glow" aria-hidden="true"></div>
	<div class="container">
		<?php b4u_breadcrumbs(); ?>
		<div class="page-hero__grid">
			<div class="page-hero__copy">
				<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>Pricing</p>
				<h1 class="page-hero__title">Custom-quoted, and clear about what is one-time.</h1>
				<p class="page-hero__lead">
					We publish the shape of each plan instead of a number that hides assumptions. After a
					short call you get a proposal that separates one-time build costs, recurring work and
					third-party platform charges.
				</p>
				<div class="btn-row">
					<a class="btn btn--primary btn--lg" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>">
						Get a quote <?php echo b4u_icon( 'arrow-right', 'btn__icon' ); ?>
					</a>
					<a class="btn btn--secondary btn--lg" href="<?php echo esc_url( b4u_whatsapp_url() ); ?>" target="_blank" rel="noopener noreferrer">
						<?php echo b4u_icon( 'message', 'btn__icon' ); ?>Ask on WhatsApp
					</a>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="section">
	<div class="container">
		<div class="plan-grid plan-grid--page">

			<article class="plan-card">
				<span class="plan-card__icon"><?php echo b4u_icon( 'layout' ); ?></span>
				<h2 class="plan-card__name">Starter</h2>
				<p class="plan-card__for">A first serious website, or a focused fix.</p>
				<p class="plan-card__price">Custom quote</p>
				<p class="plan-card__summary">
					One clear digital job done properly — usually a conversion-led website with WhatsApp and
					form capture built in.
				</p>
				<div class="plan-card__split">
					<p><strong>One-time</strong><span>Design, build, content structure, integrations and launch.</span></p>
					<p><strong>Recurring (optional)</strong><span>Care plan: updates, backups, monitoring.</span></p>
				</div>
				<ul class="plan-card__list">
					<li><?php echo b4u_icon( 'check' ); ?>Up to six core pages</li>
					<li><?php echo b4u_icon( 'check' ); ?>WhatsApp click-to-chat and form capture</li>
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
				<h2 class="plan-card__name">Growth</h2>
				<p class="plan-card__for">A business ready to be found and followed up.</p>
				<p class="plan-card__price">Custom quote</p>
				<p class="plan-card__summary">
					Website plus the demand engine: SEO research, WhatsApp automation and email nurture,
					reported against enquiries rather than clicks.
				</p>
				<div class="plan-card__split">
					<p><strong>One-time</strong><span>Website, integrations, tracking and the first content sprint.</span></p>
					<p><strong>Recurring</strong><span>SEO and content cadence, campaign management, reporting.</span></p>
				</div>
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
				<h2 class="plan-card__name">Scale</h2>
				<p class="plan-card__for">Multi-service operations with real volume.</p>
				<p class="plan-card__price">Custom quote</p>
				<p class="plan-card__summary">
					Custom engineering, automation and integration work across the stack, with one
					accountable roadmap and a standing review.
				</p>
				<div class="plan-card__split">
					<p><strong>One-time</strong><span>Discovery, architecture, build and migration.</span></p>
					<p><strong>Recurring</strong><span>Retained engineering, automation and optimisation.</span></p>
				</div>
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
	</div>
</section>

<section class="section section--ice">
	<div class="container premium-split">
		<div>
			<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>Third parties</p>
			<h2 class="section-head__title">What we never mark up.</h2>
			<p class="section-head__lead">
				These are billed by the provider, in your name, at their price. We configure them and show
				you the invoice — we do not resell them.
			</p>
		</div>

		<ul class="cost-list">
			<li>
				<span><?php echo b4u_icon( 'globe' ); ?></span>
				<div>
					<strong>Domain and hosting</strong>
					<p>Your registrar and host, billed to you. We recommend a specification and set it up.</p>
				</div>
			</li>
			<li>
				<span><?php echo b4u_icon( 'message' ); ?></span>
				<div>
					<strong>WhatsApp conversation fees</strong>
					<p>Meta charges per template conversation once you are on the Business Platform.</p>
				</div>
			</li>
			<li>
				<span><?php echo b4u_icon( 'mail' ); ?></span>
				<div>
					<strong>Email sending</strong>
					<p>Any reputable sender you choose. We configure SPF, DKIM and DMARC on your domain.</p>
				</div>
			</li>
			<li>
				<span><?php echo b4u_icon( 'card' ); ?></span>
				<div>
					<strong>Payment gateway</strong>
					<p>Razorpay, PayU, Stripe or Cashfree — their transaction fee, their settlement cycle.</p>
				</div>
			</li>
			<li>
				<span><?php echo b4u_icon( 'search' ); ?></span>
				<div>
					<strong>Paid media</strong>
					<p>Ad spend goes to the platform directly. Management is the only line we invoice.</p>
				</div>
			</li>
		</ul>
	</div>
</section>

<section class="section">
	<div class="container premium-split">
		<div>
			<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>Questions</p>
			<h2 class="section-head__title">Before you ask.</h2>
			<p class="section-head__lead">
				Call <a href="tel:<?php echo esc_attr( $contact['phone_raw'] ); ?>"><?php echo esc_html( $contact['phone'] ); ?></a>
				if your question is not here — we answer plainly, even when the answer is “not us”.
			</p>
		</div>

		<div class="faq-list">
			<details class="faq-item">
				<summary>Why not publish prices?</summary>
				<div class="faq-item__body">
					<p>Because a six-page brochure site and a six-page portal with logins are not the same job.
						A number without scope is a guess that becomes an argument later.</p>
				</div>
			</details>
			<details class="faq-item">
				<summary>What is the smallest engagement?</summary>
				<div class="faq-item__body">
					<p>Starter, with a fixed scope. If your need is smaller than that, we will say so and point
						you at what to do yourself.</p>
				</div>
			</details>
			<details class="faq-item">
				<summary>Do you take a cut of ad spend?</summary>
				<div class="faq-item__body">
					<p>No. Ad spend goes to the platform. Management time is the only thing we invoice, listed
						separately from the build.</p>
				</div>
			</details>
			<details class="faq-item">
				<summary>How long is a contract?</summary>
				<div class="faq-item__body">
					<p>Build is project-based. Recurring work runs monthly with 30 days' notice — no annual
						lock-in, and no exit fee.</p>
				</div>
			</details>
			<details class="faq-item">
				<summary>Do you guarantee rankings or enquiries?</summary>
				<div class="faq-item__body">
					<p>No, and be careful with anyone who does. Search results depend on competition, search
						engine behaviour and factors outside our control. We commit to the process and to
						honest measurement.</p>
				</div>
			</details>
		</div>
	</div>
</section>

<section class="closing">
	<div class="closing__media" aria-hidden="true">
		<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/mesh-1600.webp' ); ?>" width="1600" height="686" alt="" loading="lazy" decoding="async">
	</div>
	<div class="container">
		<h2>Get a real quote, not a range.</h2>
		<p>Tell us the scope on a 20-minute call. You get a written proposal with the split made explicit.</p>
		<div class="closing__actions">
			<a class="btn btn--primary btn--lg" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>">
				Request a quote <?php echo b4u_icon( 'arrow-right', 'btn__icon' ); ?>
			</a>
			<a class="btn btn--outline-light btn--lg" href="tel:<?php echo esc_attr( $contact['phone_raw'] ); ?>">
				<?php echo b4u_icon( 'phone', 'btn__icon' ); ?><?php echo esc_html( $contact['phone'] ); ?>
			</a>
		</div>
	</div>
</section>

<?php
get_footer();
