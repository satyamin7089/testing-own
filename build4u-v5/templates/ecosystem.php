<?php
/**
 * Template Name: Ecosystem
 * Template Post Type: page
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

get_header();

$services = b4u_services();

b4u_page_hero( array(
	'eyebrow' => __( 'Ecosystem', 'build4u' ),
	'title'   => __( 'One digital partner. Everything connected.', 'build4u' ),
	'lead'    => __( 'This is a service ecosystem, not one software product. Five disciplines, run by one team, writing to one lead record — so you stop managing vendors and start following up on enquiries.', 'build4u' ),
	'actions' => array(
		array( 'label' => __( 'Book a walkthrough', 'build4u' ), 'url' => b4u_page_url( 'contact' ), 'variant' => 'primary', 'icon' => 'arrow-right' ),
		array( 'label' => __( 'See the CRM model', 'build4u' ), 'url' => b4u_page_url( 'crm-integrations' ), 'variant' => 'secondary' ),
	),
	'meta'    => array(
		__( 'Not a SaaS licence — a service relationship', 'build4u' ),
		__( 'Every part works on its own too', 'build4u' ),
		__( 'One report, one accountable contact', 'build4u' ),
	),
) );
?>

<section class="section">
	<div class="container">
		<div class="clarify" data-reveal>
			<?php echo b4u_icon( 'info' ); ?>
			<p><strong><?php esc_html_e( 'A clarification:', 'build4u' ); ?></strong> <?php esc_html_e( 'you do not log into a Build4U platform. There is no dashboard licence to renew. What connects here is the work and the data — your website, your messaging, your search presence, your campaigns and your CRM — under one accountable team.', 'build4u' ); ?></p>
		</div>
	</div>
</section>

<section class="section section--flush" aria-labelledby="node-map-title">
	<div class="container">
		<h2 id="node-map-title" class="visually-hidden"><?php esc_html_e( 'Interactive ecosystem map', 'build4u' ); ?></h2>
		<div class="ecosystem" data-ecosystem>
			<div class="ecosystem__map" role="tablist" aria-label="<?php esc_attr_e( 'Ecosystem services', 'build4u' ); ?>" aria-orientation="horizontal">
				<div class="ecosystem__core" aria-hidden="true">
					<span class="ecosystem__core-pulse"></span>
					<?php echo b4u_icon( 'database' ); ?>
					<strong><?php esc_html_e( 'One lead record', 'build4u' ); ?></strong>
					<small><?php esc_html_e( 'CRM', 'build4u' ); ?></small>
				</div>

				<?php $index = 0; foreach ( $services as $key => $service ) : ?>
					<button type="button"
						class="ecosystem__node ecosystem__node--<?php echo esc_attr( $key ); ?><?php echo 0 === $index ? ' is-active' : ''; ?>"
						id="node-<?php echo esc_attr( $key ); ?>"
						role="tab"
						aria-selected="<?php echo 0 === $index ? 'true' : 'false'; ?>"
						aria-controls="node-panel-<?php echo esc_attr( $key ); ?>"
						tabindex="<?php echo 0 === $index ? '0' : '-1'; ?>"
						data-node="<?php echo esc_attr( $key ); ?>">
						<span class="ecosystem__node-icon"><?php echo b4u_icon( $service['icon'] ); ?></span>
						<span class="ecosystem__node-name"><?php echo esc_html( $service['name'] ); ?></span>
						<span class="ecosystem__node-meta"><?php echo esc_html( $service['discipline'] ); ?></span>
					</button>
					<?php $index++; ?>
				<?php endforeach; ?>

				<svg class="ecosystem__lines" viewBox="0 0 900 520" aria-hidden="true" preserveAspectRatio="none">
					<path d="M450 260 L150 120" />
					<path d="M450 260 L150 400" />
					<path d="M450 260 L750 120" />
					<path d="M450 260 L750 400" />
					<path d="M450 260 L450 40" />
				</svg>
			</div>

			<div class="ecosystem__panel">
				<?php $index = 0; foreach ( $services as $key => $service ) : ?>
					<div class="ecosystem__detail<?php echo 0 === $index ? ' is-active' : ''; ?>"
						id="node-panel-<?php echo esc_attr( $key ); ?>"
						role="tabpanel"
						aria-labelledby="node-<?php echo esc_attr( $key ); ?>"
						data-node-panel="<?php echo esc_attr( $key ); ?>"
						<?php echo 0 === $index ? '' : 'hidden'; ?>>
						<p class="ecosystem__detail-label"><?php echo esc_html( $service['discipline'] ); ?></p>
						<h3><?php echo esc_html( $service['name'] ); ?></h3>
						<p><?php echo esc_html( $service['preview'] ); ?></p>
						<ul class="ecosystem__caps">
							<?php foreach ( $service['capabilities'] as $capability ) : ?>
								<li><?php echo b4u_icon( 'check', 'icon--xs' ); ?><?php echo esc_html( $capability ); ?></li>
							<?php endforeach; ?>
						</ul>
						<div class="ecosystem__detail-foot">
							<a class="text-link" href="<?php echo esc_url( b4u_service_url( $key ) ); ?>"><?php echo esc_html( sprintf( /* translators: %s: service name. */ __( 'Explore %s', 'build4u' ), $service['name'] ) ); ?><?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a>
						</div>
					</div>
					<?php $index++; ?>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>

<section class="section section--ice" id="automation" aria-labelledby="automation-title">
	<div class="container">
		<div class="split split--5-7" data-sticky-split>
			<div class="split__col">
				<?php
				b4u_section_head(
					__( 'Automation', 'build4u' ),
					__( 'Automate the repetitive. Keep the judgement human.', 'build4u' ),
					__( 'Our own queue and scheduler handle the boring parts: publishing, reminders, routing and sequences. Decisions about what to say, who to prioritise and how to price stay with people.', 'build4u' ),
					'h2',
					'left',
					'automation-title'
				);
				?>
				<p class="muted"><?php esc_html_e( 'Automation is not a growth hack. It is what keeps follow-up consistent on the week everyone is busy.', 'build4u' ); ?></p>
			</div>
			<div class="split__col">
				<div class="auto-grid">
					<div class="auto-card"><span><?php echo b4u_icon( 'calendar' ); ?></span><strong><?php esc_html_e( 'Publishing queue', 'build4u' ); ?></strong><p><?php esc_html_e( 'Approved posts and pages go out on schedule.', 'build4u' ); ?></p></div>
					<div class="auto-card"><span><?php echo b4u_icon( 'message' ); ?></span><strong><?php esc_html_e( 'WhatsApp templates', 'build4u' ); ?></strong><p><?php esc_html_e( 'Acknowledgements, reminders and status updates.', 'build4u' ); ?></p></div>
					<div class="auto-card"><span><?php echo b4u_icon( 'mail' ); ?></span><strong><?php esc_html_e( 'Email sequences', 'build4u' ); ?></strong><p><?php esc_html_e( 'Nurture stops when a human replies.', 'build4u' ); ?></p></div>
					<div class="auto-card"><span><?php echo b4u_icon( 'users' ); ?></span><strong><?php esc_html_e( 'Lead routing', 'build4u' ); ?></strong><p><?php esc_html_e( 'By service, location or availability.', 'build4u' ); ?></p></div>
					<div class="auto-card"><span><?php echo b4u_icon( 'clock' ); ?></span><strong><?php esc_html_e( 'Reminders', 'build4u' ); ?></strong><p><?php esc_html_e( 'Tasks appear before a lead goes cold.', 'build4u' ); ?></p></div>
					<div class="auto-card"><span><?php echo b4u_icon( 'refresh' ); ?></span><strong><?php esc_html_e( 'Retry queue', 'build4u' ); ?></strong><p><?php esc_html_e( 'Delivery survives an outage.', 'build4u' ); ?></p></div>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="section" aria-labelledby="versus-title">
	<div class="container">
		<div class="section-head">
			<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span><?php esc_html_e( 'Why not five specialists', 'build4u' ); ?></p>
			<h2 id="versus-title"><?php esc_html_e( 'The hidden cost is coordination.', 'build4u' ); ?></h2>
		</div>
		<div class="table-wrap">
			<table class="table">
				<thead>
					<tr>
						<th scope="col"><?php esc_html_e( 'Situation', 'build4u' ); ?></th>
						<th scope="col"><?php esc_html_e( 'Five vendors', 'build4u' ); ?></th>
						<th scope="col"><?php esc_html_e( 'Build4U ecosystem', 'build4u' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<tr><td><?php esc_html_e( 'A form stops sending leads', 'build4u' ); ?></td><td><?php esc_html_e( 'Four people say it is not their part', 'build4u' ); ?></td><td><?php esc_html_e( 'One team fixes it and reports back', 'build4u' ); ?></td></tr>
					<tr><td><?php esc_html_e( 'WhatsApp enquiries are missed', 'build4u' ); ?></td><td><?php esc_html_e( 'Nobody owns the handset', 'build4u' ); ?></td><td><?php esc_html_e( 'Shared inbox with assignment and reminders', 'build4u' ); ?></td></tr>
					<tr><td><?php esc_html_e( 'SEO and site work conflict', 'build4u' ); ?></td><td><?php esc_html_e( 'Two agencies blame each other', 'build4u' ); ?></td><td><?php esc_html_e( 'One roadmap, one set of priorities', 'build4u' ); ?></td></tr>
					<tr><td><?php esc_html_e( 'Reporting', 'build4u' ); ?></td><td><?php esc_html_e( 'Four dashboards, no joined-up number', 'build4u' ); ?></td><td><?php esc_html_e( 'Enquiries attributed across every channel', 'build4u' ); ?></td></tr>
					<tr><td><?php esc_html_e( 'Cost of switching', 'build4u' ); ?></td><td><?php esc_html_e( 'Rebuild the stack every time', 'build4u' ); ?></td><td><?php esc_html_e( 'Add or pause a discipline without rebuilding', 'build4u' ); ?></td></tr>
				</tbody>
			</table>
		</div>
	</div>
</section>

<?php
b4u_cta_band( array(
	'title' => __( 'See how it would fit your business.', 'build4u' ),
	'lead'  => __( 'A 20-minute walkthrough of the ecosystem, mapped to what you already run — including what to keep and what to retire.', 'build4u' ),
	'primary' => array( 'label' => __( 'Book a walkthrough', 'build4u' ), 'url' => b4u_page_url( 'contact' ) ),
) );

get_footer();
