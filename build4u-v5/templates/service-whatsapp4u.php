<?php
/**
 * Template Name: Service — WhatsApp4U
 * Template Post Type: page
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

get_header();

b4u_page_hero( array(
	'eyebrow' => __( 'WhatsApp4U · WhatsApp Business Platform', 'build4u' ),
	'title'   => __( 'Meet customers where they already reply.', 'build4u' ),
	'lead'    => __( 'Official WhatsApp Business Platform setup with a verified number, approved template messages, automation and a shared inbox connected to your CRM. No personal phones, no screenshots, no “who replied to this?”', 'build4u' ),
	'actions' => array(
		array( 'label' => __( 'Set up WhatsApp properly', 'build4u' ), 'url' => b4u_page_url( 'contact' ), 'variant' => 'primary', 'icon' => 'arrow-right' ),
		array( 'label' => __( 'Message us now', 'build4u' ), 'url' => b4u_whatsapp_url(), 'variant' => 'secondary', 'icon' => 'message', 'external' => true ),
	),
	'meta'    => array(
		__( 'Official API — not a grey-market tool', 'build4u' ),
		__( 'Conversations attached to the lead record', 'build4u' ),
		__( 'Opt-in only, policy-compliant templates', 'build4u' ),
	),
) );
?>

<section class="section">
	<div class="container">
		<div class="wa-layout">
			<div class="wa-layout__copy">
				<?php
				b4u_section_head(
					__( 'What changes', 'build4u' ),
					__( 'Enquiries stop living on one person’s phone.', 'build4u' ),
					__( 'When WhatsApp runs on a personal handset, the business loses visibility: nobody knows what was promised, nothing is measured, and enquiries die when someone is on leave.', 'build4u' ),
					'h2',
					'left',
					'wa-title'
				);
				?>
				<ul class="benefit-list">
					<li><?php echo b4u_icon( 'users' ); ?><span><strong><?php esc_html_e( 'Shared inbox', 'build4u' ); ?></strong><?php esc_html_e( 'Two or three people can answer without stepping on each other. Assignment and status live in the CRM.', 'build4u' ); ?></span></li>
					<li><?php echo b4u_icon( 'layers' ); ?><span><strong><?php esc_html_e( 'Approved templates', 'build4u' ); ?></strong><?php esc_html_e( 'Order updates, appointment reminders and follow-ups sent in your business name, within policy.', 'build4u' ); ?></span></li>
					<li><?php echo b4u_icon( 'bolt' ); ?><span><strong><?php esc_html_e( 'Automation that helps', 'build4u' ); ?></strong><?php esc_html_e( 'Instant acknowledgement, qualification questions and routing — then a human takes over.', 'build4u' ); ?></span></li>
					<li><?php echo b4u_icon( 'chart' ); ?><span><strong><?php esc_html_e( 'Actual measurement', 'build4u' ); ?></strong><?php esc_html_e( 'Response time, resolution and conversion by source, because the conversation is on the record.', 'build4u' ); ?></span></li>
				</ul>
			</div>

			<div class="wa-demo" aria-label="<?php esc_attr_e( 'Example WhatsApp conversation, illustrative', 'build4u' ); ?>">
				<div class="wa-demo__head">
					<span class="wa-demo__avatar" aria-hidden="true">B4U</span>
					<span><strong><?php esc_html_e( 'Your business', 'build4u' ); ?></strong><small><?php esc_html_e( 'Official business account · verified', 'build4u' ); ?></small></span>
					<span class="tag tag--popular"><?php esc_html_e( 'Illustrative', 'build4u' ); ?></span>
				</div>
				<div class="wa-demo__body">
					<p class="wa-bubble wa-bubble--in"><?php esc_html_e( 'Hi, do you handle export catalogues with enquiry forms?', 'build4u' ); ?><time>10:42</time></p>
					<p class="wa-bubble wa-bubble--out"><?php esc_html_e( 'Yes. Catalogue pages, product-level enquiry capture, and every enquiry goes to your CRM with the product attached.', 'build4u' ); ?><time>10:42</time></p>
					<p class="wa-bubble wa-bubble--in"><?php esc_html_e( 'Rough timeline and what do you need from us?', 'build4u' ); ?><time>10:44</time></p>
					<p class="wa-bubble wa-bubble--out"><?php esc_html_e( 'Product list, photos and your brand details. First version in about three weeks. Shall I book a 20-minute call?', 'build4u' ); ?><time>10:45</time></p>
					<p class="wa-demo__system"><?php echo b4u_icon( 'check', 'icon--xs' ); ?><?php esc_html_e( 'Lead created · source: WhatsApp · assigned to Sales', 'build4u' ); ?></p>
				</div>
				<div class="wa-demo__foot"><?php echo b4u_icon( 'info', 'icon--xs' ); ?><?php esc_html_e( 'Sample conversation to show the flow — not a real customer.', 'build4u' ); ?></div>
			</div>
		</div>
	</div>
</section>

<section class="section section--ice">
	<div class="container">
		<?php
		b4u_section_head(
			__( 'What we set up', 'build4u' ),
			__( 'Five pieces, in order.', 'build4u' ),
			__( 'The platform work is unglamorous and specific. Here is exactly what happens between “yes” and your first automated follow-up.', 'build4u' ),
			'h2',
			'left',
			'wa-setup-title'
		);
		?>
		<div class="card-grid card-grid--3">
			<article class="card" data-reveal>
				<span class="card__icon"><?php echo b4u_icon( 'shield' ); ?></span>
				<h3 class="card__title"><?php esc_html_e( '1 · Verification', 'build4u' ); ?></h3>
				<p class="card__body"><?php esc_html_e( 'Business profile, number ownership and Meta business verification in your name — not ours.', 'build4u' ); ?></p>
			</article>
			<article class="card" data-reveal data-reveal-delay="1">
				<span class="card__icon"><?php echo b4u_icon( 'message' ); ?></span>
				<h3 class="card__title"><?php esc_html_e( '2 · Templates', 'build4u' ); ?></h3>
				<p class="card__body"><?php esc_html_e( 'Approved message templates written to policy: acknowledgement, follow-up, reminder, status update.', 'build4u' ); ?></p>
			</article>
			<article class="card" data-reveal data-reveal-delay="2">
				<span class="card__icon"><?php echo b4u_icon( 'refresh' ); ?></span>
				<h3 class="card__title"><?php esc_html_e( '3 · Flows', 'build4u' ); ?></h3>
				<p class="card__body"><?php esc_html_e( 'Qualification questions, routing rules and handover to a human — with a stop-anything escape.', 'build4u' ); ?></p>
			</article>
			<article class="card" data-reveal>
				<span class="card__icon"><?php echo b4u_icon( 'database' ); ?></span>
				<h3 class="card__title"><?php esc_html_e( '4 · CRM link', 'build4u' ); ?></h3>
				<p class="card__body"><?php esc_html_e( 'Every conversation attached to the lead, including the page the visitor was reading before they clicked.', 'build4u' ); ?></p>
			</article>
			<article class="card" data-reveal data-reveal-delay="1">
				<span class="card__icon"><?php echo b4u_icon( 'users' ); ?></span>
				<h3 class="card__title"><?php esc_html_e( '5 · Team training', 'build4u' ); ?></h3>
				<p class="card__body"><?php esc_html_e( 'Who answers what, response-time expectations and what never to send. Recorded for new joiners.', 'build4u' ); ?></p>
			</article>
			<article class="card" data-reveal data-reveal-delay="2">
				<span class="card__icon"><?php echo b4u_icon( 'info' ); ?></span>
				<h3 class="card__title"><?php esc_html_e( 'Platform costs', 'build4u' ); ?></h3>
				<p class="card__body"><?php esc_html_e( 'Meta charges per conversation category, billed by Meta. We quote setup and automation separately and never hide those fees.', 'build4u' ); ?></p>
			</article>
		</div>
	</div>
</section>

<section class="section">
	<div class="container">
		<div class="split split--6-6" data-sticky-split>
			<div class="split__col">
				<?php
				b4u_section_head(
					__( 'Boundaries', 'build4u' ),
					__( 'What we will not do with WhatsApp.', 'build4u' ),
					__( 'The platform is powerful precisely because people trust it. These limits protect your number and your reputation.', 'build4u' ),
					'h2',
					'left',
					'wa-boundaries-title'
				);
				?>
				<ul class="limit-list">
					<li><span class="limit-list__x"><?php echo b4u_icon( 'close' ); ?></span><?php esc_html_e( 'No purchased or scraped contact lists', 'build4u' ); ?></li>
					<li><span class="limit-list__x"><?php echo b4u_icon( 'close' ); ?></span><?php esc_html_e( 'No bulk blasts outside opt-in and template policy', 'build4u' ); ?></li>
					<li><span class="limit-list__x"><?php echo b4u_icon( 'close' ); ?></span><?php esc_html_e( 'No pretending a bot is a human', 'build4u' ); ?></li>
					<li><span class="limit-list__x"><?php echo b4u_icon( 'close' ); ?></span><?php esc_html_e( 'No unofficial tools that risk a ban', 'build4u' ); ?></li>
				</ul>
			</div>
			<div class="split__col">
				<div class="table-wrap">
					<table class="table">
						<caption><?php esc_html_e( 'Where WhatsApp fits your funnel', 'build4u' ); ?></caption>
						<thead><tr><th scope="col"><?php esc_html_e( 'Stage', 'build4u' ); ?></th><th scope="col"><?php esc_html_e( 'How it is used', 'build4u' ); ?></th></tr></thead>
						<tbody>
							<tr><td><?php esc_html_e( 'Enquiry', 'build4u' ); ?></td><td><?php esc_html_e( 'Click-to-chat from product and service pages, pre-filled with the page context.', 'build4u' ); ?></td></tr>
							<tr><td><?php esc_html_e( 'Qualification', 'build4u' ); ?></td><td><?php esc_html_e( 'Two or three questions, then routed to the right person.', 'build4u' ); ?></td></tr>
							<tr><td><?php esc_html_e( 'Follow-up', 'build4u' ); ?></td><td><?php esc_html_e( 'Reminder after a quote, with a clear opt-out.', 'build4u' ); ?></td></tr>
							<tr><td><?php esc_html_e( 'Support', 'build4u' ); ?></td><td><?php esc_html_e( 'Order status and appointment updates inside the 24-hour window or by template.', 'build4u' ); ?></td></tr>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="section section--tight">
	<div class="container container--narrow">
		<?php b4u_faq( b4u_faqs( 'whatsapp4u' ), __( 'WhatsApp questions', 'build4u' ), 'wa-faq-title' ); ?>
	</div>
</section>

<?php b4u_related_services( 'whatsapp4u' ); ?>
<?php
b4u_cta_band( array(
	'title' => __( 'Still answering enquiries from a personal phone?', 'build4u' ),
	'lead'  => __( 'We will map your current WhatsApp flow and show what the official platform would change — including the honest cost of conversation charges.', 'build4u' ),
	'primary' => array( 'label' => __( 'Review my WhatsApp setup', 'build4u' ), 'url' => b4u_page_url( 'contact' ) ),
	'secondary' => array( 'label' => __( 'WhatsApp us', 'build4u' ), 'url' => b4u_whatsapp_url() ),
) );

get_footer();
