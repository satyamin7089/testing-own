<?php
/**
 * Template Name: Build4U Services
 * Template Post Type: page
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

get_header();

$services = b4u_services();

b4u_page_hero( array(
	'eyebrow' => __( 'Services', 'build4u' ),
	'title'   => __( 'Five disciplines. One accountable team.', 'build4u' ),
	'lead'    => __( 'Website, WhatsApp, search, social and email — built as one system rather than five disconnected projects. Start where the problem hurts most; the rest connects later without a rebuild.', 'build4u' ),
	'actions' => array(
		array( 'label' => __( 'Get a free presence review', 'build4u' ), 'url' => b4u_page_url( 'contact' ), 'variant' => 'primary', 'icon' => 'arrow-right' ),
		array( 'label' => __( 'See how it connects', 'build4u' ), 'url' => b4u_page_url( 'ecosystem' ), 'variant' => 'secondary' ),
	),
	'meta'    => array(
		__( 'Custom-quoted after a diagnosis, never a template price', 'build4u' ),
		__( 'No page builder, no jQuery, no plugin bloat', 'build4u' ),
		__( 'Every enquiry attributed to its source page', 'build4u' ),
	),
) );
?>

<section class="section">
	<div class="container">
		<div class="section-head">
			<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span><?php esc_html_e( 'What we do', 'build4u' ); ?></p>
			<h2><?php esc_html_e( 'Pick the problem, not the package.', 'build4u' ); ?></h2>
			<p class="section-head__lead"><?php esc_html_e( 'Each service page explains the problem it solves, what you actually receive, how it runs and how to start. No jargon, no invented proof.', 'build4u' ); ?></p>
		</div>

		<div class="service-list">
			<?php $index = 0; foreach ( $services as $key => $service ) : ?>
				<article class="service-row" data-reveal>
					<div class="service-row__head">
						<span class="service-row__num"><?php echo esc_html( str_pad( (string) ( $index + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
						<span class="service-row__icon"><?php echo b4u_icon( $service['icon'] ); ?></span>
						<div>
							<p class="service-row__discipline"><?php echo esc_html( $service['discipline'] ); ?></p>
							<h3 class="service-row__name">
								<a href="<?php echo esc_url( b4u_service_url( $key ) ); ?>"><?php echo esc_html( $service['name'] ); ?></a>
							</h3>
						</div>
						<?php if ( ! empty( $service['popular'] ) ) : ?>
							<span class="tag tag--popular"><?php esc_html_e( 'Most requested', 'build4u' ); ?></span>
						<?php endif; ?>
					</div>
					<p class="service-row__benefit"><?php echo esc_html( $service['benefit'] ); ?></p>
					<p class="service-row__copy"><?php echo esc_html( $service['short'] ); ?></p>
					<ul class="service-row__caps">
						<?php foreach ( $service['capabilities'] as $capability ) : ?>
							<li><?php echo b4u_icon( 'check', 'icon--xs' ); ?><?php echo esc_html( $capability ); ?></li>
						<?php endforeach; ?>
					</ul>
					<a class="text-link service-row__link" href="<?php echo esc_url( b4u_service_url( $key ) ); ?>">
						<?php echo esc_html( sprintf( /* translators: %s: service name. */ __( 'Explore %s', 'build4u' ), $service['name'] ) ); ?>
						<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?>
					</a>
				</article>
				<?php $index++; ?>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="section section--ice" aria-labelledby="connect-title">
	<div class="container">
		<div class="split split--6-6" data-sticky-split>
			<div class="split__col">
				<?php
				b4u_section_head(
					__( 'Why together', 'build4u' ),
					__( 'The difference is the hand-offs.', 'build4u' ),
					__( 'Buy five services separately and you own five hand-offs. Buy them together and the hand-offs disappear: the same enquiry, the same attribution and the same monthly number.', 'build4u' ),
					'h2',
					'left',
					'connect-title'
				);
				?>
				<ul class="benefit-list">
					<li><?php echo b4u_icon( 'check' ); ?><span><strong><?php esc_html_e( 'One lead record', 'build4u' ); ?></strong><?php esc_html_e( 'A WhatsApp reply, a form and a call click all attach to the same person, with the page they came from.', 'build4u' ); ?></span></li>
					<li><?php echo b4u_icon( 'check' ); ?><span><strong><?php esc_html_e( 'One measurement model', 'build4u' ); ?></strong><?php esc_html_e( 'Search impressions, social engagement and email activity reported beside enquiries — not in four disconnected dashboards.', 'build4u' ); ?></span></li>
					<li><?php echo b4u_icon( 'check' ); ?><span><strong><?php esc_html_e( 'One person accountable', 'build4u' ); ?></strong><?php esc_html_e( 'If something breaks, there is no vendor chain to negotiate. You call us.', 'build4u' ); ?></span></li>
					<li><?php echo b4u_icon( 'check' ); ?><span><strong><?php esc_html_e( 'Add later without rebuilding', 'build4u' ); ?></strong><?php esc_html_e( 'The architecture is the same whether you start with a site or with search work.', 'build4u' ); ?></span></li>
				</ul>
			</div>
			<div class="split__col">
				<div class="connect-panel" aria-label="<?php esc_attr_e( 'How the services share one lead record', 'build4u' ); ?>">
					<p class="connect-panel__label"><?php esc_html_e( 'Shared lead record', 'build4u' ); ?></p>
					<ul class="connect-panel__list">
						<li><span><?php echo b4u_icon( 'layout' ); ?>Website4U</span><small><?php esc_html_e( 'Page, form, source URL', 'build4u' ); ?></small></li>
						<li><span><?php echo b4u_icon( 'message' ); ?>WhatsApp4U</span><small><?php esc_html_e( 'Conversation history', 'build4u' ); ?></small></li>
						<li><span><?php echo b4u_icon( 'search' ); ?>SEO4U</span><small><?php esc_html_e( 'Query and landing page', 'build4u' ); ?></small></li>
						<li><span><?php echo b4u_icon( 'share' ); ?>SMO4U</span><small><?php esc_html_e( 'Campaign and creative', 'build4u' ); ?></small></li>
						<li><span><?php echo b4u_icon( 'mail' ); ?>Marketing4U</span><small><?php esc_html_e( 'Opens, clicks, replies', 'build4u' ); ?></small></li>
					</ul>
					<div class="connect-panel__foot">
						<?php echo b4u_icon( 'database' ); ?>
						<span><?php esc_html_e( 'CRM — attributed, assigned, followed up', 'build4u' ); ?></span>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="section" aria-labelledby="engagement-title">
	<div class="container">
		<div class="section-head">
			<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span><?php esc_html_e( 'How engagements start', 'build4u' ); ?></p>
			<h2 id="engagement-title"><?php esc_html_e( 'Three honest ways in.', 'build4u' ); ?></h2>
		</div>
		<div class="card-grid card-grid--3">
			<article class="card card--lift" data-reveal>
				<span class="card__icon"><?php echo b4u_icon( 'search' ); ?></span>
				<h3 class="card__title"><?php esc_html_e( 'A review', 'build4u' ); ?></h3>
				<p class="card__body"><?php esc_html_e( 'We look at speed, plugin load, search visibility and where enquiries are being lost, then tell you what we would fix first — even if that is nothing we sell.', 'build4u' ); ?></p>
				<div class="card__footer"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>"><?php esc_html_e( 'Book a review', 'build4u' ); ?><?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div>
			</article>
			<article class="card card--lift" data-reveal data-reveal-delay="1">
				<span class="card__icon"><?php echo b4u_icon( 'bolt' ); ?></span>
				<h3 class="card__title"><?php esc_html_e( 'A single fix', 'build4u' ); ?></h3>
				<p class="card__body"><?php esc_html_e( 'One landing page, one integration, one speed problem. Fixed-scope work with a fixed price, so you can judge us on a small job first.', 'build4u' ); ?></p>
				<div class="card__footer"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'custom-development' ) ); ?>"><?php esc_html_e( 'See custom work', 'build4u' ); ?><?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div>
			</article>
			<article class="card card--lift" data-reveal data-reveal-delay="2">
				<span class="card__icon"><?php echo b4u_icon( 'layers' ); ?></span>
				<h3 class="card__title"><?php esc_html_e( 'A connected programme', 'build4u' ); ?></h3>
				<p class="card__body"><?php esc_html_e( 'Site, messaging, search and nurture running together with monthly reporting. A roadmap you approve, not a retainer you forget.', 'build4u' ); ?></p>
				<div class="card__footer"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'pricing' ) ); ?>"><?php esc_html_e( 'See plan shapes', 'build4u' ); ?><?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div>
			</article>
		</div>
	</div>
</section>

<section class="section section--tight">
	<div class="container">
		<?php b4u_faq( b4u_faqs( 'services' ), __( 'Questions about working with us', 'build4u' ), 'services-faq-title' ); ?>
	</div>
</section>

<?php
b4u_cta_band( array(
	'title' => __( 'Not sure which service you need?', 'build4u' ),
	'lead'  => __( 'Describe the symptom — slow pages, leads going cold, invisible on search. We will name the cause and the cheapest honest fix.', 'build4u' ),
) );

get_footer();
