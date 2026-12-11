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
 * Mega menu data: five services plus the solution and resource columns.
 *
 * The panel is a flat list of real links — no tab panes, no preview switching —
 * so every item is one click away and nothing scrolls inside the panel.
 *
 * @return array<string,mixed>
 */
function b4u_mega_menu_data() {
	$data = array(
		'services'  => array(),
		'solutions' => array(
			array( 'label' => 'CRM & integrations', 'url' => b4u_page_url( 'crm-integrations' ) ),
			array( 'label' => 'Custom development', 'url' => b4u_page_url( 'custom-development' ) ),
			array( 'label' => 'Ecosystem', 'url' => b4u_page_url( 'ecosystem' ) ),
			array( 'label' => 'Technology', 'url' => b4u_page_url( 'technology' ) ),
			array( 'label' => 'Work', 'url' => b4u_page_url( 'work' ) ),
			array( 'label' => 'Pricing', 'url' => b4u_page_url( 'pricing' ) ),
		),
		'resources' => array(
			array( 'label' => 'Journal', 'url' => b4u_page_url( 'blog' ) ),
			array( 'label' => 'About Build4U', 'url' => b4u_page_url( 'about' ) ),
			array( 'label' => 'Contact', 'url' => b4u_page_url( 'contact' ) ),
		),
	);

	foreach ( b4u_services() as $key => $service ) {
		$data['services'][ $key ] = array(
			'name'    => $service['name'],
			'benefit' => $service['benefit'],
			'icon'    => $service['icon'],
			'popular' => ! empty( $service['popular'] ),
			'url'     => b4u_service_url( $key ),
		);
	}

	return apply_filters( 'b4u_mega_menu_data', $data );
}

/**
 * Mega menu markup: half-width panel, two columns, bottom action bar.
 */
function b4u_mega_menu() {
	$data = b4u_mega_menu_data();
	?>
	<div class="mega" id="mega-services" data-mega aria-hidden="true">
		<div class="mega__inner">

			<div class="mega__col mega__col--services">
				<p class="mega__label"><?php esc_html_e( 'Services', 'build4u' ); ?></p>
				<ul class="mega__list">
					<?php foreach ( $data['services'] as $service ) : ?>
						<li>
							<a class="mega__link" href="<?php echo esc_url( $service['url'] ); ?>">
								<span class="mega__link-icon"><?php echo b4u_icon( $service['icon'] ); ?></span>
								<span class="mega__link-text">
									<strong>
										<?php echo esc_html( $service['name'] ); ?>
										<?php if ( $service['popular'] ) : ?>
											<span class="mega__badge"><?php esc_html_e( 'Popular', 'build4u' ); ?></span>
										<?php endif; ?>
									</strong>
									<small><?php echo esc_html( $service['benefit'] ); ?></small>
								</span>
								<?php echo b4u_icon( 'arrow-right' ); ?>
							</a>
						</li>
					<?php endforeach; ?>
					<li>
						<a class="mega__link mega__link--plain" href="<?php echo esc_url( b4u_page_url( 'services' ) ); ?>">
							<span><?php esc_html_e( 'All services', 'build4u' ); ?></span>
							<?php echo b4u_icon( 'arrow-right' ); ?>
						</a>
					</li>
				</ul>
			</div>

			<div class="mega__col mega__col--more">
				<p class="mega__label"><?php esc_html_e( 'Solutions', 'build4u' ); ?></p>
				<ul class="mega__list">
					<?php foreach ( $data['solutions'] as $item ) : ?>
						<li>
							<a class="mega__link mega__link--plain" href="<?php echo esc_url( $item['url'] ); ?>">
								<span><?php echo esc_html( $item['label'] ); ?></span>
								<?php echo b4u_icon( 'arrow-right' ); ?>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>

				<p class="mega__label"><?php esc_html_e( 'Resources', 'build4u' ); ?></p>
				<ul class="mega__list">
					<?php foreach ( $data['resources'] as $item ) : ?>
						<li>
							<a class="mega__link mega__link--plain" href="<?php echo esc_url( $item['url'] ); ?>">
								<span><?php echo esc_html( $item['label'] ); ?></span>
								<?php echo b4u_icon( 'arrow-right' ); ?>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>

			<div class="mega__foot">
				<?php echo b4u_button( __( 'Free presence review', 'build4u' ), b4u_page_url( 'contact' ), 'primary', array( 'class' => 'btn--sm' ) ); ?>
				<a class="mega__foot-wa" href="<?php echo esc_url( b4u_whatsapp_url() ); ?>" target="_blank" rel="noopener noreferrer">
					<?php echo b4u_icon( 'message', 'icon--xs' ); ?><?php esc_html_e( 'WhatsApp', 'build4u' ); ?>
				</a>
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
