<?php
/**
 * Template Name: CRM & Integrations
 * Template Post Type: page
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

get_header();

b4u_page_hero( array(
	'eyebrow' => __( 'CRM & Integrations', 'build4u' ),
	'title'   => __( 'Your website stays your website. The CRM works quietly behind it.', 'build4u' ),
	'lead'    => __( 'Every enquiry from your website — form, WhatsApp, call, chat — lands in one place, attributed and ready to follow up. Your design stays yours; the plumbing is invisible.', 'build4u' ),
	'actions' => array(
		array( 'label' => __( 'Map my lead flow', 'build4u' ), 'url' => b4u_page_url( 'contact' ), 'variant' => 'primary', 'icon' => 'arrow-right' ),
		array( 'label' => __( 'See the field map', 'build4u' ), 'url' => '#field-map', 'variant' => 'secondary' ),
	),
	'meta'    => array(
		__( 'REST endpoint with token authentication', 'build4u' ),
		__( 'Queue and exponential-backoff retry', 'build4u' ),
		__( 'No CRM iframe, no vendor badge, no redirect', 'build4u' ),
	),
) );
?>

<section class="section">
	<div class="container">
		<div class="rule-pair">
			<div class="rule-pair__col rule-pair__col--yes">
				<h2><?php echo b4u_icon( 'check' ); ?><?php esc_html_e( 'What it is', 'build4u' ); ?></h2>
				<ul>
					<li><?php esc_html_e( 'Native, theme-styled forms that post to a REST lead API', 'build4u' ); ?></li>
					<li><?php esc_html_e( 'WhatsApp, call and download clicks tracked as lead events', 'build4u' ); ?></li>
					<li><?php esc_html_e( 'Each lead carries page, referrer, campaign, device and consent', 'build4u' ); ?></li>
					<li><?php esc_html_e( 'Automatic assignment, reminders and follow-up inside the CRM', 'build4u' ); ?></li>
					<li><?php esc_html_e( 'An admin screen showing connection status and failed payloads', 'build4u' ); ?></li>
				</ul>
			</div>
			<div class="rule-pair__col rule-pair__col--no">
				<h2><?php echo b4u_icon( 'close' ); ?><?php esc_html_e( 'What it is not', 'build4u' ); ?></h2>
				<ul>
					<li><?php esc_html_e( 'A CRM login portal for your customers', 'build4u' ); ?></li>
					<li><?php esc_html_e( 'A third-party CRM form embedded in your page', 'build4u' ); ?></li>
					<li><?php esc_html_e( 'A redirect to a vendor-hosted form', 'build4u' ); ?></li>
					<li><?php esc_html_e( 'An iframe with someone else’s typography and colours', 'build4u' ); ?></li>
					<li><?php esc_html_e( 'A “powered by” badge anywhere on your site', 'build4u' ); ?></li>
				</ul>
			</div>
		</div>
	</div>
</section>

<section class="section section--ice" aria-labelledby="flow-title">
	<div class="container">
		<div class="section-head">
			<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span><?php esc_html_e( 'The lead flow', 'build4u' ); ?></p>
			<h2 id="flow-title"><?php esc_html_e( 'From a click to a follow-up task.', 'build4u' ); ?></h2>
			<p class="section-head__lead"><?php esc_html_e( 'Five steps, all invisible to the visitor except the first one. The whole path is designed so a CRM outage cannot lose an enquiry.', 'build4u' ); ?></p>
		</div>

		<ol class="lead-flow" aria-label="<?php esc_attr_e( 'Lead flow diagram', 'build4u' ); ?>">
			<li class="lead-flow__step">
				<span class="lead-flow__num">01</span>
				<div class="lead-flow__icon"><?php echo b4u_icon( 'users' ); ?></div>
				<h3><?php esc_html_e( 'Visitor acts', 'build4u' ); ?></h3>
				<p><?php esc_html_e( 'Submits the form, taps WhatsApp, taps call, or downloads a checklist.', 'build4u' ); ?></p>
				<span class="lead-flow__tag"><?php esc_html_e( 'your design', 'build4u' ); ?></span>
			</li>
			<li class="lead-flow__step">
				<span class="lead-flow__num">02</span>
				<div class="lead-flow__icon"><?php echo b4u_icon( 'filter' ); ?></div>
				<h3><?php esc_html_e( 'Checked in the page', 'build4u' ); ?></h3>
				<p><?php esc_html_e( 'Nonce, honeypot field, time trap and per-IP rate limit run before anything is sent.', 'build4u' ); ?></p>
				<span class="lead-flow__tag"><?php esc_html_e( 'client + server', 'build4u' ); ?></span>
			</li>
			<li class="lead-flow__step">
				<span class="lead-flow__num">03</span>
				<div class="lead-flow__icon"><?php echo b4u_icon( 'code' ); ?></div>
				<h3><?php esc_html_e( 'Posts to the lead API', 'build4u' ); ?></h3>
				<p><?php esc_html_e( 'JSON over REST with a token. No cookies, no third-party script, no cross-site form.', 'build4u' ); ?></p>
				<span class="lead-flow__tag"><?php esc_html_e( 'POST /wp-json/b4u/v1/lead', 'build4u' ); ?></span>
			</li>
			<li class="lead-flow__step">
				<span class="lead-flow__num">04</span>
				<div class="lead-flow__icon"><?php echo b4u_icon( 'database' ); ?></div>
				<h3><?php esc_html_e( 'Lands in the CRM', 'build4u' ); ?></h3>
				<p><?php esc_html_e( 'Source page, campaign, UTM, device, message and consent state attach to the record.', 'build4u' ); ?></p>
				<span class="lead-flow__tag"><?php esc_html_e( 'attributed', 'build4u' ); ?></span>
			</li>
			<li class="lead-flow__step">
				<span class="lead-flow__num">05</span>
				<div class="lead-flow__icon"><?php echo b4u_icon( 'refresh' ); ?></div>
				<h3><?php esc_html_e( 'Follow-up runs', 'build4u' ); ?></h3>
				<p><?php esc_html_e( 'Assignment, first response task, WhatsApp or email sequence, reminders and reporting.', 'build4u' ); ?></p>
				<span class="lead-flow__tag"><?php esc_html_e( 'owned', 'build4u' ); ?></span>
			</li>
		</ol>
	</div>
</section>

<section class="section" id="field-map" aria-labelledby="field-map-title">
	<div class="container">
		<div class="split split--5-7" data-sticky-split>
			<div class="split__col">
				<?php
				b4u_section_head(
					__( 'Field map', 'build4u' ),
					__( 'What travels with every enquiry.', 'build4u' ),
					__( 'Enough context for sales to open a conversation properly — and nothing beyond what the privacy policy covers.', 'build4u' ),
					'h2',
					'left',
					'field-map-title'
				);
				?>
				<p class="muted"><?php esc_html_e( 'The mapping is editable in the plugin admin screen, so your CRM’s fieldnames do not force a website redesign.', 'build4u' ); ?></p>
				<?php echo b4u_button( __( 'Talk about your CRM', 'build4u' ), b4u_page_url( 'contact' ), 'secondary', array( 'icon' => 'arrow-right' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
			<div class="split__col">
				<div class="table-wrap">
					<table class="table">
						<thead>
							<tr>
								<th scope="col"><?php esc_html_e( 'Field', 'build4u' ); ?></th>
								<th scope="col"><?php esc_html_e( 'Source', 'build4u' ); ?></th>
								<th scope="col"><?php esc_html_e( 'Used for', 'build4u' ); ?></th>
							</tr>
						</thead>
						<tbody>
							<tr><td><code>name</code></td><td><?php esc_html_e( 'Form field', 'build4u' ); ?></td><td><?php esc_html_e( 'Contact identity and salutation', 'build4u' ); ?></td></tr>
							<tr><td><code>company</code></td><td><?php esc_html_e( 'Form field', 'build4u' ); ?></td><td><?php esc_html_e( 'Account matching for B2B', 'build4u' ); ?></td></tr>
							<tr><td><code>email</code></td><td><?php esc_html_e( 'Form field', 'build4u' ); ?></td><td><?php esc_html_e( 'Primary contact and follow-up', 'build4u' ); ?></td></tr>
							<tr><td><code>phone</code></td><td><?php esc_html_e( 'Form field', 'build4u' ); ?></td><td><?php esc_html_e( 'Call and WhatsApp routing', 'build4u' ); ?></td></tr>
							<tr><td><code>website</code></td><td><?php esc_html_e( 'Form field', 'build4u' ); ?></td><td><?php esc_html_e( 'Pre-call research', 'build4u' ); ?></td></tr>
							<tr><td><code>service_interest</code></td><td><?php esc_html_e( 'Select / page context', 'build4u' ); ?></td><td><?php esc_html_e( 'Assignment and sequencing', 'build4u' ); ?></td></tr>
							<tr><td><code>requirement</code></td><td><?php esc_html_e( 'Message field', 'build4u' ); ?></td><td><?php esc_html_e( 'Qualification', 'build4u' ); ?></td></tr>
							<tr><td><code>preferred_contact</code></td><td><?php esc_html_e( 'Radio group', 'build4u' ); ?></td><td><?php esc_html_e( 'First-response channel', 'build4u' ); ?></td></tr>
							<tr><td><code>page_url</code></td><td><?php esc_html_e( 'Automatic', 'build4u' ); ?></td><td><?php esc_html_e( 'Attribution: which page earns leads', 'build4u' ); ?></td></tr>
							<tr><td><code>referrer</code></td><td><?php esc_html_e( 'Automatic', 'build4u' ); ?></td><td><?php esc_html_e( 'Channel reporting', 'build4u' ); ?></td></tr>
							<tr><td><code>utm_*</code></td><td><?php esc_html_e( 'URL parameters', 'build4u' ); ?></td><td><?php esc_html_e( 'Campaign and creative performance', 'build4u' ); ?></td></tr>
							<tr><td><code>gclid</code></td><td><?php esc_html_e( 'URL parameter', 'build4u' ); ?></td><td><?php esc_html_e( 'Paid search reconciliation', 'build4u' ); ?></td></tr>
							<tr><td><code>submitted_at</code></td><td><?php esc_html_e( 'Automatic (UTC)', 'build4u' ); ?></td><td><?php esc_html_e( 'Response-time measurement', 'build4u' ); ?></td></tr>
							<tr><td><code>consent</code> + <code>consent_at</code></td><td><?php esc_html_e( 'Checkbox + timestamp', 'build4u' ); ?></td><td><?php esc_html_e( 'Proof of consent for contact', 'build4u' ); ?></td></tr>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="section section--navy" aria-labelledby="resilience-title">
	<div class="container">
		<div class="split split--6-6">
			<div class="split__col">
				<p class="eyebrow eyebrow--light"><span class="eyebrow__dot" aria-hidden="true"></span><?php esc_html_e( 'Resilience', 'build4u' ); ?></p>
				<h2 id="resilience-title"><?php esc_html_e( 'A CRM outage should cost you nothing.', 'build4u' ); ?></h2>
				<p><?php esc_html_e( 'If the CRM is unreachable, the lead is written to a local queue with exponential-backoff retry. The visitor still sees a normal confirmation, and the enquiry replays automatically when the connection returns.', 'build4u' ); ?></p>
				<p><?php esc_html_e( 'The admin screen shows connection status, the last successful sync, failed payloads and a manual replay button. A simulated outage in testing must lose zero leads.', 'build4u' ); ?></p>
			</div>
			<div class="split__col">
				<div class="retry-visual" aria-hidden="true">
					<div class="retry-visual__row"><span><?php esc_html_e( 'Attempt 1', 'build4u' ); ?></span><i style="--w:100%"></i><b><?php esc_html_e( 'failed', 'build4u' ); ?></b></div>
					<div class="retry-visual__row"><span><?php esc_html_e( 'Retry in 30s', 'build4u' ); ?></span><i style="--w:82%"></i><b><?php esc_html_e( 'queued', 'build4u' ); ?></b></div>
					<div class="retry-visual__row"><span><?php esc_html_e( 'Retry in 2m', 'build4u' ); ?></span><i style="--w:58%"></i><b><?php esc_html_e( 'queued', 'build4u' ); ?></b></div>
					<div class="retry-visual__row"><span><?php esc_html_e( 'Retry in 8m', 'build4u' ); ?></span><i style="--w:34%"></i><b><?php esc_html_e( 'queued', 'build4u' ); ?></b></div>
					<div class="retry-visual__row retry-visual__row--ok"><span><?php esc_html_e( 'Delivered', 'build4u' ); ?></span><i style="--w:12%"></i><b><?php esc_html_e( 'sent', 'build4u' ); ?></b></div>
				</div>
				<p class="retry-visual__note"><?php echo b4u_icon( 'info', 'icon--xs' ); ?><?php esc_html_e( 'Illustrative retry schedule. Intervals increase until the payload is accepted.', 'build4u' ); ?></p>
			</div>
		</div>
	</div>
</section>

<section class="section">
	<div class="container">
		<div class="card-grid card-grid--3">
			<article class="card" data-reveal>
				<span class="card__icon"><?php echo b4u_icon( 'lock' ); ?></span>
				<h3 class="card__title"><?php esc_html_e( 'Security', 'build4u' ); ?></h3>
				<p class="card__body"><?php esc_html_e( 'Nonce-verified requests, sanitised input, escaped output, per-IP rate limiting and prepared database queries throughout.', 'build4u' ); ?></p>
			</article>
			<article class="card" data-reveal data-reveal-delay="1">
				<span class="card__icon"><?php echo b4u_icon( 'grid' ); ?></span>
				<h3 class="card__title"><?php esc_html_e( 'Admin visibility', 'build4u' ); ?></h3>
				<p class="card__body"><?php esc_html_e( 'Connection state, last sync, failed payloads, manual replay and a field-mapping editor — inside your WordPress dashboard.', 'build4u' ); ?></p>
			</article>
			<article class="card" data-reveal data-reveal-delay="2">
				<span class="card__icon"><?php echo b4u_icon( 'users' ); ?></span>
				<h3 class="card__title"><?php esc_html_e( 'Any CRM with an API', 'build4u' ); ?></h3>
				<p class="card__body"><?php esc_html_e( 'We integrate with the CRM you already run when it exposes an API — or set up a dedicated pipeline if it does not.', 'build4u' ); ?></p>
			</article>
		</div>
	</div>
</section>

<section class="section section--tight">
	<div class="container container--narrow">
		<?php b4u_faq( b4u_faqs( 'crm' ), __( 'CRM integration questions', 'build4u' ), 'crm-faq-title' ); ?>
	</div>
</section>

<?php
b4u_cta_band( array(
	'title' => __( 'Where do your enquiries live right now?', 'build4u' ),
	'lead'  => __( 'Inbox, WhatsApp and a spreadsheet is a common answer. We will show what a single attributed record would change — and what it takes to connect yours.', 'build4u' ),
	'primary' => array( 'label' => __( 'Map my lead flow', 'build4u' ), 'url' => b4u_page_url( 'contact' ) ),
) );

get_footer();
