<?php
/**
 * Template Name: Service — Website4U
 * Template Post Type: page
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

get_header();

$service = b4u_service( 'website4u' );

b4u_page_hero( array(
	'eyebrow' => __( 'Website4U · Website development', 'build4u' ),
	'title'   => __( 'A website that earns enquiries, not just compliments.', 'build4u' ),
	'lead'    => __( 'Fast, mobile-first websites for Indian SMEs: clear about what you do, easy to trust and impossible to misunderstand. Lead capture, WhatsApp and CRM are part of the build — not a plugin you add later.', 'build4u' ),
	'actions' => array(
		array( 'label' => __( 'Discuss your site', 'build4u' ), 'url' => b4u_page_url( 'contact' ), 'variant' => 'primary', 'icon' => 'arrow-right' ),
		array( 'label' => __( 'See our engineering', 'build4u' ), 'url' => b4u_page_url( 'custom-development' ), 'variant' => 'secondary' ),
	),
	'meta'    => array(
		__( 'Sub-2s LCP target on 4G', 'build4u' ),
		__( 'Under 90 KB initial JS (gzipped)', 'build4u' ),
		__( 'Your accounts, your content, your code', 'build4u' ),
	),
	'aside'   => '<div class="svc-aside">
		<p class="svc-aside__label">' . esc_html__( 'Build budget, agreed before design', 'build4u' ) . '</p>
		<ul class="svc-aside__list">
			<li><span>' . esc_html__( 'Initial JS', 'build4u' ) . '</span><b>&lt; 90 KB</b></li>
			<li><span>' . esc_html__( 'Initial CSS', 'build4u' ) . '</span><b>&lt; 60 KB</b></li>
			<li><span>' . esc_html__( 'LCP on 4G', 'build4u' ) . '</span><b>&lt; 2.0 s</b></li>
			<li><span>' . esc_html__( 'Layout shift', 'build4u' ) . '</span><b>&lt; 0.02</b></li>
			<li><span>' . esc_html__( 'Plugins required', 'build4u' ) . '</span><b>' . esc_html__( 'none', 'build4u' ) . '</b></li>
		</ul>
		<p class="svc-aside__note">' . esc_html__( 'These are engineering targets we build to and measure. They are not a guarantee of a third-party lab score.', 'build4u' ) . '</p>
	</div>',
) );
?>

<section class="section">
	<div class="container">
		<div class="split split--5-7" data-sticky-split>
			<div class="split__col">
				<?php
				b4u_section_head(
					__( 'The problem', 'build4u' ),
					__( 'Visitors do not leave because your business is wrong. They leave because the page is slow, vague or hard to act on.', 'build4u' ),
					__( 'Almost every slow SME site we audit has the same profile: a page builder, sixteen plugins, uncompressed images and no clear next step above the fold.', 'build4u' ),
					'h2',
					'left',
					'svc-problem-title'
				);
				?>
				<ul class="symptom-list">
					<li><?php echo b4u_icon( 'gauge', 'icon--sm' ); ?><span><strong><?php esc_html_e( 'Slow first paint', 'build4u' ); ?></strong><?php esc_html_e( 'A phone on 4G waits four or five seconds. Half of those visitors never come back.', 'build4u' ); ?></span></li>
					<li><?php echo b4u_icon( 'puzzle', 'icon--sm' ); ?><span><strong><?php esc_html_e( 'Nobody can tell what you sell', 'build4u' ); ?></strong><?php esc_html_e( 'The first screen talks about “solutions”. The buyer wanted to know if you make the thing they need.', 'build4u' ); ?></span></li>
					<li><?php echo b4u_icon( 'filter', 'icon--sm' ); ?><span><strong><?php esc_html_e( 'Contact is buried', 'build4u' ); ?></strong><?php esc_html_e( 'One email link in the footer, no WhatsApp, no form that actually reaches a person.', 'build4u' ); ?></span></li>
				</ul>
			</div>
			<div class="split__col">
				<div class="deliverables">
					<h3 class="deliverables__title"><?php esc_html_e( 'What you receive', 'build4u' ); ?></h3>
					<ol class="deliverables__list">
						<li><span>01</span><div><strong><?php esc_html_e( 'Page architecture', 'build4u' ); ?></strong><p><?php esc_html_e( 'A sitemap and page-by-page purpose: what each page must answer, and the one action it asks for.', 'build4u' ); ?></p></div></li>
						<li><span>02</span><div><strong><?php esc_html_e( 'Custom theme build', 'build4u' ); ?></strong><p><?php esc_html_e( 'A hand-built theme with reusable block patterns. Editable in WordPress, no builder licence, no lock-in.', 'build4u' ); ?></p></div></li>
						<li><span>03</span><div><strong><?php esc_html_e( 'Mobile-first implementation', 'build4u' ); ?></strong><p><?php esc_html_e( 'Designed at 360px first, then expanded. Tap targets at least 44px, forms that do not fight the keyboard.', 'build4u' ); ?></p></div></li>
						<li><span>04</span><div><strong><?php esc_html_e( 'Lead capture and CRM wire-up', 'build4u' ); ?></strong><p><?php esc_html_e( 'Native form, WhatsApp click tracking and call tracking, all posting to the CRM with source attribution.', 'build4u' ); ?></p></div></li>
						<li><span>05</span><div><strong><?php esc_html_e( 'SEO-ready foundations', 'build4u' ); ?></strong><p><?php esc_html_e( 'One H1 per page, clean URLs, schema, sitemap, redirects and a title/description pass on every template.', 'build4u' ); ?></p></div></li>
						<li><span>06</span><div><strong><?php esc_html_e( 'Handover and training', 'build4u' ); ?></strong><p><?php esc_html_e( 'A walkthrough recording for your team, plus 30 days of post-launch support for real bugs.', 'build4u' ); ?></p></div></li>
					</ol>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="section section--navy budget-band" aria-labelledby="budget-title">
	<div class="container">
		<div class="budget-band__inner">
			<div>
				<p class="eyebrow eyebrow--light"><span class="eyebrow__dot" aria-hidden="true"></span><?php esc_html_e( 'Performance as a feature', 'build4u' ); ?></p>
				<h2 id="budget-title"><?php esc_html_e( 'Speed is a conversion decision, not a vanity score.', 'build4u' ); ?></h2>
				<p><?php esc_html_e( 'Every page is built against a budget and measured on a throttled 4G profile, not a developer laptop on fibre. Images are WebP or AVIF with srcset, fonts are self-hosted WOFF2 subsets, and nothing third-party blocks the first paint.', 'build4u' ); ?></p>
			</div>
			<div class="budget-meter" aria-hidden="true">
				<div class="budget-meter__row"><span><?php esc_html_e( 'Third-party scripts', 'build4u' ); ?></span><div class="budget-meter__bar"><i style="--w:2%"></i></div><b>0</b></div>
				<div class="budget-meter__row"><span><?php esc_html_e( 'jQuery', 'build4u' ); ?></span><div class="budget-meter__bar"><i style="--w:2%"></i></div><b>0</b></div>
				<div class="budget-meter__row"><span><?php esc_html_e( 'Font requests', 'build4u' ); ?></span><div class="budget-meter__bar"><i style="--w:18%"></i></div><b>2</b></div>
				<div class="budget-meter__row"><span><?php esc_html_e( 'Hero image weight', 'build4u' ); ?></span><div class="budget-meter__bar"><i style="--w:34%"></i></div><b>110 KB</b></div>
				<div class="budget-meter__row"><span><?php esc_html_e( 'Initial JS', 'build4u' ); ?></span><div class="budget-meter__bar"><i style="--w:42%"></i></div><b>&lt; 90 KB</b></div>
			</div>
		</div>
	</div>
</section>

<section class="section">
	<div class="container">
		<div class="crm-note" data-reveal>
			<div class="crm-note__badge"><?php echo b4u_icon( 'database' ); ?></div>
			<div class="crm-note__copy">
				<h2><?php esc_html_e( 'Capture is built in, and it does not look like a CRM.', 'build4u' ); ?></h2>
				<p><?php esc_html_e( 'Forms, the WhatsApp button and the call link are part of your design. They post to our lead API behind the scenes, so an enquiry arrives with the page, campaign and device attached — and the visitor never sees a vendor interface.', 'build4u' ); ?></p>
			</div>
			<?php echo b4u_button( __( 'How the connection works', 'build4u' ), b4u_page_url( 'crm-integrations' ), 'secondary', array( 'icon' => 'arrow-right' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>
	</div>
</section>

<section class="section section--ice">
	<div class="container">
		<?php
		b4u_section_head(
			__( 'How the build runs', 'build4u' ),
			__( 'Four stages, each with something you can review.', 'build4u' ),
			__( 'You are never waiting three weeks to see progress. Each stage ends with a document or a link you approve before the next begins.', 'build4u' ),
			'h2',
			'left',
			'website-process-title'
		);
		?>
		<ol class="stage-list">
			<li data-reveal><span class="stage-list__num">01</span><div><h3><?php esc_html_e( 'Diagnose and scope', 'build4u' ); ?></h3><p><?php esc_html_e( 'Audit of the current site (if any), a short call about customers and competitors, and a written scope with page list and timeline.', 'build4u' ); ?></p></div></li>
			<li data-reveal><span class="stage-list__num">02</span><div><h3><?php esc_html_e( 'Structure and design', 'build4u' ); ?></h3><p><?php esc_html_e( 'Wireframe-level page structure for approval, then visual design for two or three key templates before the rest are built.', 'build4u' ); ?></p></div></li>
			<li data-reveal><span class="stage-list__num">03</span><div><h3><?php esc_html_e( 'Build and integrate', 'build4u' ); ?></h3><p><?php esc_html_e( 'Theme, patterns, content load, CRM wiring, WhatsApp and analytics. Tested on real Android and iOS devices.', 'build4u' ); ?></p></div></li>
			<li data-reveal><span class="stage-list__num">04</span><div><h3><?php esc_html_e( 'Launch and verify', 'build4u' ); ?></h3><p><?php esc_html_e( 'Redirects, sitemap, schema, form delivery and CRM sync all checked live. Then a handover walkthrough for your team.', 'build4u' ); ?></p></div></li>
		</ol>
	</div>
</section>

<section class="section">
	<div class="container container--narrow">
		<?php b4u_faq( b4u_faqs( 'website4u' ), __( 'Website questions', 'build4u' ), 'website-faq-title' ); ?>
	</div>
</section>

<?php b4u_related_services( 'website4u' ); ?>
<?php
b4u_cta_band( array(
	'title' => __( 'Send us your current site.', 'build4u' ),
	'lead'  => __( 'We will tell you what we would change first — speed, structure or capture — and whether a rebuild is actually necessary.', 'build4u' ),
	'primary' => array( 'label' => __( 'Request a site review', 'build4u' ), 'url' => b4u_page_url( 'contact' ) ),
) );

get_footer();
