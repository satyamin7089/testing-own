<?php
/**
 * Template Name: Technology
 * Template Post Type: page
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

get_header();

b4u_page_hero( array(
	'eyebrow' => __( 'Technology', 'build4u' ),
	'title'   => __( 'Boring stack. Deliberate engineering. Fast pages.', 'build4u' ),
	'lead'    => __( 'WordPress, custom themes, first-party plugins, self-hosted fonts and no third-party CDN. Every figure on this page is labelled illustrative because it shows the engineering model, not a client’s analytics.', 'build4u' ),
	'variant' => 'dark',
	'actions' => array(
		array( 'label' => __( 'Talk to an engineer', 'build4u' ), 'url' => b4u_page_url( 'contact' ), 'variant' => 'light', 'icon' => 'arrow-right' ),
		array( 'label' => __( 'Read the no-plugin argument', 'build4u' ), 'url' => b4u_page_url( 'custom-development' ), 'variant' => 'outline-light' ),
	),
	'meta'    => array(
		__( 'PHP 8.2+, WordPress 6.5+', 'build4u' ),
		__( 'No page builder, no jQuery, no icon CDN', 'build4u' ),
		__( 'Budgets measured, not estimated', 'build4u' ),
	),
) );

$contact = b4u_contact();
?>

<section class="section tech-analytics" aria-labelledby="analytics-title">
	<div class="container">
		<div class="tech-analytics__head">
			<div>
				<p class="eyebrow eyebrow--light"><span class="eyebrow__dot" aria-hidden="true"></span><?php esc_html_e( 'The model', 'build4u' ); ?></p>
				<h2 id="analytics-title"><?php esc_html_e( 'Everything is measured against the same budget.', 'build4u' ); ?></h2>
			</div>
			<?php echo b4u_illustrative( __( 'All figures on this page are illustrative', 'build4u' ) ); ?>
		</div>

		<div class="tech-kpis">
			<div class="tech-kpi">
				<span><?php esc_html_e( 'Initial JS', 'build4u' ); ?></span>
				<strong>&lt; 90 KB</strong>
				<small><?php esc_html_e( 'gzipped, budget', 'build4u' ); ?></small>
			</div>
			<div class="tech-kpi">
				<span><?php esc_html_e( 'Initial CSS', 'build4u' ); ?></span>
				<strong>&lt; 60 KB</strong>
				<small><?php esc_html_e( 'gzipped, budget', 'build4u' ); ?></small>
			</div>
			<div class="tech-kpi">
				<span><?php esc_html_e( 'LCP on 4G', 'build4u' ); ?></span>
				<strong>&lt; 2.0s</strong>
				<small><?php esc_html_e( 'target, mobile', 'build4u' ); ?></small>
			</div>
			<div class="tech-kpi">
				<span><?php esc_html_e( 'CLS', 'build4u' ); ?></span>
				<strong>&lt; 0.02</strong>
				<small><?php esc_html_e( 'no layout shift', 'build4u' ); ?></small>
			</div>
		</div>

		<div class="tech-chart" aria-hidden="true">
			<div class="tech-chart__head">
				<span><?php esc_html_e( 'Illustrative page weight by template', 'build4u' ); ?></span>
				<span><?php esc_html_e( 'KB, first load', 'build4u' ); ?></span>
			</div>
			<div class="tech-chart__body">
				<?php
				$templates = array(
					array( 'label' => 'Home', 'w' => 78, 'hint' => '210 KB' ),
					array( 'label' => 'Service', 'w' => 56, 'hint' => '148 KB' ),
					array( 'label' => 'Pricing', 'w' => 44, 'hint' => '116 KB' ),
					array( 'label' => 'Blog post', 'w' => 38, 'hint' => '98 KB' ),
					array( 'label' => 'Contact', 'w' => 24, 'hint' => '62 KB' ),
					array( 'label' => 'Legal', 'w' => 16, 'hint' => '41 KB' ),
				);
				foreach ( $templates as $template ) :
					?>
					<div class="tech-bar">
						<span class="tech-bar__label"><?php echo esc_html( $template['label'] ); ?></span>
						<div class="tech-bar__track"><i style="--w:<?php echo esc_attr( (string) $template['w'] ); ?>%"></i></div>
						<span class="tech-bar__hint"><?php echo esc_html( $template['hint'] ); ?></span>
					</div>
				<?php endforeach; ?>
			</div>
			<p class="tech-chart__foot"><?php esc_html_e( 'Representative weight for a custom build of this theme, measured with caching enabled. Your content will differ.', 'build4u' ); ?></p>
		</div>
	</div>
</section>

<section class="section" aria-labelledby="stack-title">
	<div class="container">
		<div class="section-head">
			<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span><?php esc_html_e( 'The stack', 'build4u' ); ?></p>
			<h2 id="stack-title"><?php esc_html_e( 'Chosen for longevity, not novelty.', 'build4u' ); ?></h2>
			<p class="section-head__lead"><?php esc_html_e( 'Every choice below has a maintenance cost. We only take it on when the benefit outlives the trend.', 'build4u' ); ?></p>
		</div>

		<div class="stack-table">
			<div class="stack-row stack-row--head">
				<span><?php esc_html_e( 'Layer', 'build4u' ); ?></span>
				<span><?php esc_html_e( 'What we use', 'build4u' ); ?></span>
				<span><?php esc_html_e( 'Why', 'build4u' ); ?></span>
			</div>
			<div class="stack-row"><span><?php esc_html_e( 'CMS', 'build4u' ); ?></span><span><?php esc_html_e( 'WordPress 6.5+', 'build4u' ); ?></span><span><?php esc_html_e( 'Your team already knows it; hiring is easy; no licence.', 'build4u' ); ?></span></div>
			<div class="stack-row"><span><?php esc_html_e( 'Theme', 'build4u' ); ?></span><span><?php esc_html_e( 'Custom, theme.json + PHP templates', 'build4u' ); ?></span><span><?php esc_html_e( 'Design tokens in one file, no builder markup to fight.', 'build4u' ); ?></span></div>
			<div class="stack-row"><span><?php esc_html_e( 'Features', 'build4u' ); ?></span><span><?php esc_html_e( 'First-party plugin (build4u-core)', 'build4u' ); ?></span><span><?php esc_html_e( 'Only the modules in scope; no third-party update roulette.', 'build4u' ); ?></span></div>
			<div class="stack-row"><span><?php esc_html_e( 'JavaScript', 'build4u' ); ?></span><span><?php esc_html_e( 'Vanilla ES modules', 'build4u' ); ?></span><span><?php esc_html_e( 'No jQuery, no framework runtime, no build step required.', 'build4u' ); ?></span></div>
			<div class="stack-row"><span><?php esc_html_e( 'Fonts', 'build4u' ); ?></span><span><?php esc_html_e( 'Self-hosted WOFF2 subsets', 'build4u' ); ?></span><span><?php esc_html_e( 'Two families, four weights, no Google Fonts request.', 'build4u' ); ?></span></div>
			<div class="stack-row"><span><?php esc_html_e( 'Images', 'build4u' ); ?></span><span><?php esc_html_e( 'WebP / AVIF with srcset', 'build4u' ); ?></span><span><?php esc_html_e( 'Right-sized per viewport, dimensions always declared.', 'build4u' ); ?></span></div>
			<div class="stack-row"><span><?php esc_html_e( 'Forms', 'build4u' ); ?></span><span><?php esc_html_e( 'Native + REST lead API', 'build4u' ); ?></span><span><?php esc_html_e( 'No third-party form script on your page.', 'build4u' ); ?></span></div>
			<div class="stack-row"><span><?php esc_html_e( 'Payments', 'build4u' ); ?></span><span><?php esc_html_e( 'Direct gateway modules', 'build4u' ); ?></span><span><?php esc_html_e( 'Razorpay, PayU, Stripe, Cashfree — no cart engine.', 'build4u' ); ?></span></div>
		</div>
	</div>
</section>

<section class="section section--navy" aria-labelledby="security-title">
	<div class="container">
		<div class="split split--6-6">
			<div class="split__col">
				<p class="eyebrow eyebrow--light"><span class="eyebrow__dot" aria-hidden="true"></span><?php esc_html_e( 'Security', 'build4u' ); ?></p>
				<h2 id="security-title"><?php esc_html_e( 'Fewer doors. Fewer keys.', 'build4u' ); ?></h2>
				<p><?php esc_html_e( 'Most compromised SME sites are not targeted — they are scanned. A site with twenty plugins has twenty update streams and twenty chances to be running something abandoned. Reducing that surface is the single highest-value security decision most businesses can make.', 'build4u' ); ?></p>
				<p><?php esc_html_e( 'We also do the unglamorous things: escaped output everywhere, nonce-checked forms, prepared queries, capability checks, rate limits and no secrets in the repository.', 'build4u' ); ?></p>
			</div>
			<div class="split__col">
				<ul class="check-list">
					<li><?php echo b4u_icon( 'check' ); ?><?php esc_html_e( 'Zero third-party plugin dependency for core features', 'build4u' ); ?></li>
					<li><?php echo b4u_icon( 'check' ); ?><?php esc_html_e( 'Nonce + honeypot + time trap on every form', 'build4u' ); ?></li>
					<li><?php echo b4u_icon( 'check' ); ?><?php esc_html_e( 'Rate-limited lead endpoint', 'build4u' ); ?></li>
					<li><?php echo b4u_icon( 'check' ); ?><?php esc_html_e( 'Sanitised input, escaped output, prepared SQL', 'build4u' ); ?></li>
					<li><?php echo b4u_icon( 'check' ); ?><?php esc_html_e( 'Consent recorded with a timestamp', 'build4u' ); ?></li>
					<li><?php echo b4u_icon( 'check' ); ?><?php esc_html_e( 'No external CDN or font request on any page', 'build4u' ); ?></li>
				</ul>
			</div>
		</div>
	</div>
</section>

<section class="section">
	<div class="container">
		<div class="tech-note" data-reveal>
			<?php echo b4u_icon( 'info' ); ?>
			<div>
				<h2><?php esc_html_e( 'What we do not claim.', 'build4u' ); ?></h2>
				<p><?php esc_html_e( 'We do not claim a Lighthouse score is guaranteed on your hosting, because third-party scripts, hosting configuration and content all affect it. We do commit to the budget, measure the templates we build, and tell you what changed the number. Performance reports are shared with the monthly summary.', 'build4u' ); ?></p>
			</div>
		</div>
	</div>
</section>

<?php
b4u_cta_band( array(
	'title' => __( 'Want the technical detail before you commit?', 'build4u' ),
	'lead'  => __( 'Ask us for the architecture, the budget and the security notes. We would rather answer hard questions now than during a rebuild.', 'build4u' ),
	'primary' => array( 'label' => __( 'Talk to an engineer', 'build4u' ), 'url' => b4u_page_url( 'contact' ) ),
) );

get_footer();
