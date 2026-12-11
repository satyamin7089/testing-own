<?php
/**
 * Template Name: Service — Marketing4U
 * Template Post Type: page
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

get_header();

b4u_page_hero( array(
	'eyebrow' => __( 'Marketing4U · Email marketing', 'build4u' ),
	'title'   => __( 'Follow-up that keeps working after hours.', 'build4u' ),
	'lead'    => __( 'Consent-based lists, segmented newsletters and automated nurture sequences — with every open, click and reply written back to the lead record in your CRM. No purchased lists, no daily blasts.', 'build4u' ),
	'actions' => array(
		array( 'label' => __( 'Plan a nurture sequence', 'build4u' ), 'url' => b4u_page_url( 'contact' ), 'variant' => 'primary', 'icon' => 'arrow-right' ),
		array( 'label' => __( 'See CRM sync', 'build4u' ), 'url' => b4u_page_url( 'crm-integrations' ), 'variant' => 'secondary' ),
	),
	'meta'    => array(
		__( 'Explicit consent recorded per contact', 'build4u' ),
		__( 'SPF, DKIM and DMARC configured', 'build4u' ),
		__( 'Campaign activity on the CRM record', 'build4u' ),
	),
) );
?>

<section class="section">
	<div class="container">
		<div class="split split--5-7" data-sticky-split>
			<div class="split__col">
				<?php
				b4u_section_head(
					__( 'Where enquiries leak', 'build4u' ),
					__( 'Most leads are not lost. They are simply never followed up.', 'build4u' ),
					__( 'A visitor reads three pages, downloads a checklist and disappears. Two weeks later they buy from whoever remembered to stay in touch. That is not a marketing budget problem — it is a follow-up system problem.', 'build4u' ),
					'h2',
					'left',
					'marketing-leak-title'
				);
				?>
				<ul class="benefit-list">
					<li><?php echo b4u_icon( 'check' ); ?><span><strong><?php esc_html_e( 'Consent captured properly', 'build4u' ); ?></strong><?php esc_html_e( 'A checkbox with a timestamp, on a form you control, stored with the contact.', 'build4u' ); ?></span></li>
					<li><?php echo b4u_icon( 'check' ); ?><span><strong><?php esc_html_e( 'Segments that mean something', 'build4u' ); ?></strong><?php esc_html_e( 'By service interest and stage, not one giant list that gets the same email.', 'build4u' ); ?></span></li>
					<li><?php echo b4u_icon( 'check' ); ?><span><strong><?php esc_html_e( 'Sequences, not one-offs', 'build4u' ); ?></strong><?php esc_html_e( 'Three to five relevant emails, then stop. Nobody enjoys a forever drip.', 'build4u' ); ?></span></li>
					<li><?php echo b4u_icon( 'check' ); ?><span><strong><?php esc_html_e( 'Replies go to a human', 'build4u' ); ?></strong><?php esc_html_e( 'A real reply address that creates a CRM task instead of an unread inbox.', 'build4u' ); ?></span></li>
				</ul>
			</div>

			<div class="split__col">
				<div class="sequence" aria-label="<?php esc_attr_e( 'Example nurture sequence', 'build4u' ); ?>">
					<div class="sequence__head">
						<strong><?php esc_html_e( 'Welcome sequence', 'build4u' ); ?></strong>
						<?php echo b4u_illustrative( __( 'Illustrative', 'build4u' ) ); ?>
					</div>
					<ol class="sequence__list">
						<li>
							<span class="sequence__when"><?php esc_html_e( 'Immediately', 'build4u' ); ?></span>
							<div><strong><?php esc_html_e( 'Confirm and set expectations', 'build4u' ); ?></strong><p><?php esc_html_e( 'What you will send, how often, and how to stop it.', 'build4u' ); ?></p></div>
						</li>
						<li>
							<span class="sequence__when"><?php esc_html_e( 'Day 2', 'build4u' ); ?></span>
							<div><strong><?php esc_html_e( 'The most useful thing you know', 'build4u' ); ?></strong><p><?php esc_html_e( 'A practical answer to the question behind their enquiry.', 'build4u' ); ?></p></div>
						</li>
						<li>
							<span class="sequence__when"><?php esc_html_e( 'Day 5', 'build4u' ); ?></span>
							<div><strong><?php esc_html_e( 'How the work runs', 'build4u' ); ?></strong><p><?php esc_html_e( 'Timeline, responsibilities and what you need from them.', 'build4u' ); ?></p></div>
						</li>
						<li>
							<span class="sequence__when"><?php esc_html_e( 'Day 9', 'build4u' ); ?></span>
							<div><strong><?php esc_html_e( 'A direct question', 'build4u' ); ?></strong><p><?php esc_html_e( 'Reply-based, routed to the lead owner. Then the sequence ends.', 'build4u' ); ?></p></div>
						</li>
					</ol>
					<div class="sequence__foot">
						<?php echo b4u_icon( 'refresh' ); ?>
						<span><?php esc_html_e( 'Opens, clicks and replies sync to the CRM record automatically.', 'build4u' ); ?></span>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="section section--navy">
	<div class="container">
		<div class="deliver-band">
			<div>
				<p class="eyebrow eyebrow--light"><span class="eyebrow__dot" aria-hidden="true"></span><?php esc_html_e( 'Deliverability', 'build4u' ); ?></p>
				<h2><?php esc_html_e( 'Landing in the inbox is engineering, not luck.', 'build4u' ); ?></h2>
				<p><?php esc_html_e( 'We authenticate your sending domain, warm it up carefully, clean bounces and watch complaints. No tool can guarantee inbox placement — anyone who says otherwise is selling you something.', 'build4u' ); ?></p>
			</div>
			<ul class="check-list">
				<li><?php echo b4u_icon( 'check' ); ?><?php esc_html_e( 'SPF, DKIM and DMARC configured on your domain', 'build4u' ); ?></li>
				<li><?php echo b4u_icon( 'check' ); ?><?php esc_html_e( 'Double opt-in where appropriate, with records', 'build4u' ); ?></li>
				<li><?php echo b4u_icon( 'check' ); ?><?php esc_html_e( 'Bounce and complaint monitoring', 'build4u' ); ?></li>
				<li><?php echo b4u_icon( 'check' ); ?><?php esc_html_e( 'Plain-text alternative and accessible HTML templates', 'build4u' ); ?></li>
			</ul>
		</div>
	</div>
</section>

<section class="section">
	<div class="container">
		<div class="card-grid card-grid--3">
			<article class="card" data-reveal>
				<span class="card__icon"><?php echo b4u_icon( 'mail' ); ?></span>
				<h3 class="card__title"><?php esc_html_e( 'Newsletters', 'build4u' ); ?></h3>
				<p class="card__body"><?php esc_html_e( 'A monthly note with one useful idea, one proof point and one clear action — not a catalogue of offers.', 'build4u' ); ?></p>
			</article>
			<article class="card" data-reveal data-reveal-delay="1">
				<span class="card__icon"><?php echo b4u_icon( 'layers' ); ?></span>
				<h3 class="card__title"><?php esc_html_e( 'Nurture sequences', 'build4u' ); ?></h3>
				<p class="card__body"><?php esc_html_e( 'Built per service interest, written for people who are not ready to buy today.', 'build4u' ); ?></p>
			</article>
			<article class="card" data-reveal data-reveal-delay="2">
				<span class="card__icon"><?php echo b4u_icon( 'database' ); ?></span>
				<h3 class="card__title"><?php esc_html_e( 'CRM sync', 'build4u' ); ?></h3>
				<p class="card__body"><?php esc_html_e( 'Every open, click and reply visible to sales before the call — no “remind me what we sent you?”', 'build4u' ); ?></p>
			</article>
		</div>
	</div>
</section>

<section class="section section--tight">
	<div class="container container--narrow">
		<?php b4u_faq( b4u_faqs( 'marketing4u' ), __( 'Email questions', 'build4u' ), 'marketing-faq-title' ); ?>
	</div>
</section>

<?php b4u_related_services( 'marketing4u' ); ?>
<?php
b4u_cta_band( array(
	'title' => __( 'Have a list you are not emailing?', 'build4u' ),
	'lead'  => __( 'We will check how it was collected, set up authentication properly and write the first three emails worth sending.', 'build4u' ),
	'primary' => array( 'label' => __( 'Review my email setup', 'build4u' ), 'url' => b4u_page_url( 'contact' ) ),
) );

get_footer();
