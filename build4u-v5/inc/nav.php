<?php
/**
 * Primary navigation and the mega menu.
 *
 * The primary nav is generated from the canonical page map rather than a
 * database menu so a link can never point at a missing page. Footer menus use
 * normal WordPress menus. Labels are translatable; structure is filterable via
 * `b4u_nav_items` and `b4u_mega_menu_data`.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

/**
 * Top-level navigation items.
 *
 * @return array<int,array<string,string>>
 */
function b4u_nav_items() {
	$items = array(
		array( 'key' => 'home', 'label' => __( 'Home', 'build4u' ), 'url' => home_url( '/' ) ),
		array( 'key' => 'services', 'label' => __( 'Services', 'build4u' ), 'url' => b4u_page_url( 'services' ), 'mega' => 'services' ),
		array( 'key' => 'crm-integrations', 'label' => __( 'CRM & Integrations', 'build4u' ), 'url' => b4u_page_url( 'crm-integrations' ) ),
		array( 'key' => 'ecosystem', 'label' => __( 'Ecosystem', 'build4u' ), 'url' => b4u_page_url( 'ecosystem' ) ),
		array( 'key' => 'technology', 'label' => __( 'Technology', 'build4u' ), 'url' => b4u_page_url( 'technology' ) ),
		array( 'key' => 'work', 'label' => __( 'Work', 'build4u' ), 'url' => b4u_page_url( 'work' ) ),
		array( 'key' => 'about', 'label' => __( 'About', 'build4u' ), 'url' => b4u_page_url( 'about' ) ),
		array( 'key' => 'contact', 'label' => __( 'Contact', 'build4u' ), 'url' => b4u_page_url( 'contact' ) ),
	);

	return apply_filters( 'b4u_nav_items', $items );
}

/**
 * Small abstract SVG visual per service for the mega menu preview pane.
 * Authored geometry only — no stock photography, no external requests.
 *
 * @param string $key Service key.
 * @return string
 */
function b4u_mega_visual( $key ) {
	$visuals = array(
		'website4u'   => '<rect x="10" y="16" width="140" height="88" rx="10"/><path d="M10 34h140"/><path d="M24 25h8M38 25h8"/><rect x="24" y="46" width="52" height="44" rx="6"/><path d="M88 50h48M88 62h38M88 74h44"/>',
		'whatsapp4u'  => '<path d="M24 20h112a10 10 0 0 1 10 10v42a10 10 0 0 1-10 10H64l-20 16v-16H24a10 10 0 0 1-10-10V30a10 10 0 0 1 10-10Z"/><path d="M34 42h76M34 56h52"/>',
		'seo4u'       => '<circle cx="68" cy="58" r="30"/><path d="m90 80 26 26"/><path d="M54 58h28M68 44v28"/>',
		'smo4u'       => '<circle cx="38" cy="58" r="13"/><circle cx="118" cy="32" r="13"/><circle cx="118" cy="84" r="13"/><path d="m50 51 56-14M50 65l56 14"/>',
		'marketing4u' => '<rect x="14" y="26" width="96" height="64" rx="8"/><path d="m14 34 48 34 48-34"/><path d="M124 46h26M124 62h18"/>',
	);
	$paths = $visuals[ $key ] ?? $visuals['website4u'];

	return '<svg class="mega__svg" viewBox="0 0 160 120" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths . '</svg>';
}

/**
 * Mega menu content model: rail, preview, utilities.
 *
 * @return array<string,mixed>
 */
function b4u_mega_menu_data() {
	$services = b4u_services();

	$data = array(
		'services' => array(),
		'solutions' => array(
			array( 'label' => 'CRM integration', 'url' => b4u_page_url( 'crm-integrations' ), 'note' => 'Website ↔ CRM, invisible to visitors' ),
			array( 'label' => 'Custom development', 'url' => b4u_page_url( 'custom-development' ), 'note' => 'No-plugin engineering' ),
			array( 'label' => 'E-commerce without WooCommerce', 'url' => b4u_page_url( 'custom-development' ) . '#payments', 'note' => 'One gateway, no cart engine' ),
			array( 'label' => 'SEO research sprint', 'url' => b4u_page_url( 'seo4u' ) . '#process', 'note' => 'Queries before content' ),
			array( 'label' => 'Automation', 'url' => b4u_page_url( 'ecosystem' ) . '#automation', 'note' => 'Queue, schedule, follow up' ),
		),
		'resources' => array(
			array( 'label' => 'Blog', 'url' => b4u_page_url( 'blog' ), 'note' => 'Notes on speed, SEO and CRM' ),
			array( 'label' => 'Case studies', 'url' => b4u_page_url( 'work' ), 'note' => 'Our reporting standard' ),
			array( 'label' => '12-point presence checklist', 'url' => b4u_page_url( 'contact' ) . '#checklist', 'note' => 'Free, no email wall' ),
			array( 'label' => 'Pricing & plans', 'url' => b4u_page_url( 'pricing' ), 'note' => 'What is one-time vs recurring' ),
		),
	);

	foreach ( $services as $key => $service ) {
		$data['services'][ $key ] = array(
			'name'         => $service['name'],
			'discipline'   => $service['discipline'],
			'benefit'      => $service['benefit'],
			'preview'      => $service['preview'],
			'capabilities' => $service['capabilities'],
			'icon'         => $service['icon'],
			'popular'      => ! empty( $service['popular'] ),
			'url'          => b4u_service_url( $key ),
			'visual'       => b4u_mega_visual( $key ),
		);
	}

	return apply_filters( 'b4u_mega_menu_data', $data );
}

/**
 * The mega menu panel. Rendered once; toggled with class + aria state.
 */
function b4u_mega_menu() {
	$data = b4u_mega_menu_data();
	$keys = array_keys( $data['services'] );
	$first = $keys[0];
	?>
	<div class="mega" id="mega-services" data-mega aria-hidden="true">
		<div class="mega__inner">
			<div class="mega__rail" role="tablist" aria-label="<?php esc_attr_e( 'Services', 'build4u' ); ?>" aria-orientation="vertical" data-mega-rail>
				<?php $index = 0; foreach ( $data['services'] as $key => $service ) : ?>
					<button type="button"
						class="mega__rail-item<?php echo 0 === $index ? ' is-active' : ''; ?>"
						id="mega-tab-<?php echo esc_attr( $key ); ?>"
						role="tab"
						aria-selected="<?php echo 0 === $index ? 'true' : 'false'; ?>"
						aria-controls="mega-pane-<?php echo esc_attr( $key ); ?>"
						tabindex="<?php echo 0 === $index ? '0' : '-1'; ?>"
						data-mega-tab="<?php echo esc_attr( $key ); ?>">
						<span class="mega__rail-icon"><?php echo b4u_icon( $service['icon'] ); ?></span>
						<span class="mega__rail-text">
							<span class="mega__rail-name"><?php echo esc_html( $service['name'] ); ?></span>
							<span class="mega__rail-benefit"><?php echo esc_html( $service['benefit'] ); ?></span>
						</span>
						<?php echo b4u_icon( 'chevron-right', 'mega__rail-chevron' ); ?>
					</button>
					<?php $index++; ?>
				<?php endforeach; ?>
			</div>

			<div class="mega__panes" data-mega-panes>
				<?php $index = 0; foreach ( $data['services'] as $key => $service ) : ?>
					<div class="mega__pane<?php echo 0 === $index ? ' is-active' : ''; ?>"
						id="mega-pane-<?php echo esc_attr( $key ); ?>"
						role="tabpanel"
						aria-labelledby="mega-tab-<?php echo esc_attr( $key ); ?>"
						data-mega-pane="<?php echo esc_attr( $key ); ?>"
						<?php echo 0 === $index ? '' : 'hidden'; ?>>
						<div class="mega__visual"><?php echo $service['visual']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- authored SVG. ?></div>
						<p class="mega__pane-discipline"><?php echo esc_html( $service['discipline'] ); ?></p>
						<h3 class="mega__pane-title"><?php echo esc_html( $service['name'] ); ?></h3>
						<p class="mega__pane-copy"><?php echo esc_html( $service['preview'] ); ?></p>
						<ul class="mega__caps">
							<?php foreach ( $service['capabilities'] as $capability ) : ?>
								<li><?php echo b4u_icon( 'check', 'icon--xs' ); ?><?php echo esc_html( $capability ); ?></li>
							<?php endforeach; ?>
						</ul>
						<div class="mega__pane-foot">
							<a class="mega__pane-link" href="<?php echo esc_url( $service['url'] ); ?>"><?php echo esc_html( sprintf( /* translators: %s: service name. */ __( 'Explore %s', 'build4u' ), $service['name'] ) ); ?><?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a>
							<?php if ( $service['popular'] ) : ?>
								<span class="tag tag--popular"><?php esc_html_e( 'Popular: WhatsApp Business API setup', 'build4u' ); ?></span>
							<?php endif; ?>
						</div>
					</div>
					<?php $index++; ?>
				<?php endforeach; ?>
			</div>

			<div class="mega__utility">
				<div class="mega__utility-block">
					<p class="mega__utility-title"><?php esc_html_e( 'Solutions', 'build4u' ); ?></p>
					<ul>
						<?php foreach ( $data['solutions'] as $item ) : ?>
							<li><a href="<?php echo esc_url( $item['url'] ); ?>"><span><?php echo esc_html( $item['label'] ); ?></span><small><?php echo esc_html( $item['note'] ); ?></small></a></li>
						<?php endforeach; ?>
					</ul>
				</div>
				<div class="mega__utility-block">
					<p class="mega__utility-title"><?php esc_html_e( 'Resources', 'build4u' ); ?></p>
					<ul>
						<?php foreach ( $data['resources'] as $item ) : ?>
							<li><a href="<?php echo esc_url( $item['url'] ); ?>"><span><?php echo esc_html( $item['label'] ); ?></span><small><?php echo esc_html( $item['note'] ); ?></small></a></li>
						<?php endforeach; ?>
					</ul>
				</div>
			</div>

			<div class="mega__foot">
				<p><span class="mega__foot-lead"><?php esc_html_e( 'Not sure where to start?', 'build4u' ); ?></span> <?php esc_html_e( 'Get a free digital presence review — we will tell you what we would fix first.', 'build4u' ); ?></p>
				<div class="mega__foot-actions">
					<a class="mega__foot-cta" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>"><?php esc_html_e( 'Book the review', 'build4u' ); ?><?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a>
					<a class="mega__foot-wa" href="<?php echo esc_url( b4u_whatsapp_url() ); ?>" target="_blank" rel="noopener noreferrer"><?php echo b4u_icon( 'message', 'icon--xs' ); ?><?php esc_html_e( 'WhatsApp quick question', 'build4u' ); ?></a>
				</div>
			</div>
		</div>
	</div>
	<?php
}

/**
 * Mobile drawer service accordion content (reuses the same data).
 */
function b4u_mobile_services() {
	$data = b4u_mega_menu_data();
	foreach ( $data['services'] as $key => $service ) :
		?>
		<details class="drawer__service">
			<summary>
				<span class="drawer__service-icon"><?php echo b4u_icon( $service['icon'] ); ?></span>
				<span class="drawer__service-text">
					<span class="drawer__service-name"><?php echo esc_html( $service['name'] ); ?></span>
					<span class="drawer__service-benefit"><?php echo esc_html( $service['benefit'] ); ?></span>
				</span>
				<?php echo b4u_icon( 'chevron-down', 'drawer__chevron' ); ?>
			</summary>
			<div class="drawer__service-body">
				<p><?php echo esc_html( $service['preview'] ); ?></p>
				<ul class="mega__caps">
					<?php foreach ( $service['capabilities'] as $capability ) : ?>
						<li><?php echo b4u_icon( 'check', 'icon--xs' ); ?><?php echo esc_html( $capability ); ?></li>
					<?php endforeach; ?>
				</ul>
				<a class="drawer__service-link" href="<?php echo esc_url( $service['url'] ); ?>"><?php echo esc_html( sprintf( /* translators: %s: service name. */ __( 'Explore %s', 'build4u' ), $service['name'] ) ); ?><?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a>
			</div>
		</details>
		<?php
	endforeach;
}
