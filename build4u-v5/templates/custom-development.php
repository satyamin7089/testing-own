<?php
/**
 * Template Name: Custom Development (No-Plugin Engineering)
 * Template Post Type: page
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

get_header();

b4u_page_hero( array(
	'eyebrow' => __( 'Custom development', 'build4u' ),
	'title'   => __( 'No page builder. No plugin bloat. No WooCommerce for one payment button.', 'build4u' ),
	'lead'    => __( 'We build our own plugins, purpose-built and minimal, so pages stay fast and the attack surface stays small. This page is the engineering argument — including when a big plugin is genuinely the right answer.', 'build4u' ),
	'actions' => array(
		array( 'label' => __( 'Discuss a custom build', 'build4u' ), 'url' => b4u_page_url( 'contact' ), 'variant' => 'primary', 'icon' => 'arrow-right' ),
		array( 'label' => __( 'Payments without WooCommerce', 'build4u' ), 'url' => '#payments', 'variant' => 'secondary' ),
	),
	'meta'    => array(
		__( 'First-party modules, audited code', 'build4u' ),
		__( 'Standard WordPress — no ecosystem lock-in', 'build4u' ),
		__( 'Performance budget written into scope', 'build4u' ),
	),
) );
?>

<section class="section" aria-labelledby="problems-title">
	<div class="container">
		<div class="section-head">
			<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span><?php esc_html_e( 'Ten things we hear weekly', 'build4u' ); ?></p>
			<h2 id="problems-title"><?php esc_html_e( 'In the customer’s own words.', 'build4u' ); ?></h2>
			<p class="section-head__lead"><?php esc_html_e( 'These are recurring patterns from Indian SME sites, not quotations from named clients. If three or more sound familiar, the stack is the problem — not your hosting.', 'build4u' ); ?></p>
		</div>

		<ul class="problem-wall">
			<?php foreach ( b4u_problem_statements() as $index => $problem ) : ?>
				<li data-reveal data-reveal-delay="<?php echo esc_attr( (string) ( $index % 4 ) ); ?>">
					<span class="tag"><?php echo esc_html( $problem['tag'] ); ?></span>
					<p><?php echo esc_html( $problem['quote'] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<section class="section section--ice" aria-labelledby="compare-title">
	<div class="container">
		<div class="section-head">
			<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span><?php esc_html_e( 'Two ways to run a site', 'build4u' ); ?></p>
			<h2 id="compare-title"><?php esc_html_e( 'Typical setup vs Build4U setup.', 'build4u' ); ?></h2>
		</div>

		<div class="compare">
			<div class="compare__col compare__col--typical" data-reveal>
				<h3><?php echo b4u_icon( 'puzzle' ); ?><?php esc_html_e( 'Typical setup', 'build4u' ); ?></h3>
				<ul>
					<li><span><?php esc_html_e( '17 plugins', 'build4u' ); ?></span><small><?php esc_html_e( '3 features actually used', 'build4u' ); ?></small></li>
					<li><span><?php esc_html_e( 'Page builder licence', 'build4u' ); ?></span><small><?php esc_html_e( 'Renewed forever', 'build4u' ); ?></small></li>
					<li><span><?php esc_html_e( 'WooCommerce for one payment', 'build4u' ); ?></span><small><?php esc_html_e( 'A cart engine you never use', 'build4u' ); ?></small></li>
					<li><span><?php esc_html_e( 'Third-party CRM form', 'build4u' ); ?></span><small><?php esc_html_e( 'Brand breaks at conversion', 'build4u' ); ?></small></li>
					<li><span><?php esc_html_e( 'Unwatched updates', 'build4u' ); ?></span><small><?php esc_html_e( 'Forms fail silently', 'build4u' ); ?></small></li>
					<li><span><?php esc_html_e( 'Leads in three inboxes', 'build4u' ); ?></span><small><?php esc_html_e( 'Follow-up by memory', 'build4u' ); ?></small></li>
				</ul>
			</div>

			<div class="compare__col compare__col--b4u" data-reveal data-reveal-delay="1">
				<h3><?php echo b4u_icon( 'bolt' ); ?><?php esc_html_e( 'Build4U setup', 'build4u' ); ?></h3>
				<ul>
					<li><span><?php esc_html_e( 'One lean module', 'build4u' ); ?></span><small><?php esc_html_e( 'Only the features in scope', 'build4u' ); ?></small></li>
					<li><span><?php esc_html_e( 'Custom theme', 'build4u' ); ?></span><small><?php esc_html_e( 'No builder, no licence', 'build4u' ); ?></small></li>
					<li><span><?php esc_html_e( 'Direct gateway integration', 'build4u' ); ?></span><small><?php esc_html_e( 'Razorpay, PayU, Stripe, Cashfree', 'build4u' ); ?></small></li>
					<li><span><?php esc_html_e( 'Site-styled lead forms', 'build4u' ); ?></span><small><?php esc_html_e( 'Post to the CRM API invisibly', 'build4u' ); ?></small></li>
					<li><span><?php esc_html_e( 'Maintained stack + monitoring', 'build4u' ); ?></span><small><?php esc_html_e( 'Delivery failures surface fast', 'build4u' ); ?></small></li>
					<li><span><?php esc_html_e( 'One attributed record', 'build4u' ); ?></span><small><?php esc_html_e( 'Follow-up is a queue, not a memory', 'build4u' ); ?></small></li>
				</ul>
			</div>
		</div>
	</div>
</section>

<section class="section" aria-labelledby="table-title">
	<div class="container">
		<div class="section-head">
			<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span><?php esc_html_e( 'The trade-offs, itemised', 'build4u' ); ?></p>
			<h2 id="table-title"><?php esc_html_e( 'Problem → cost → solution → benefit.', 'build4u' ); ?></h2>
			<p class="section-head__lead"><?php esc_html_e( 'No claims about specific clients. These are the predictable consequences of each stack decision.', 'build4u' ); ?></p>
		</div>

		<div class="table-wrap">
			<table class="table table--compare">
				<thead>
					<tr>
						<th scope="col"><?php esc_html_e( 'Problem', 'build4u' ); ?></th>
						<th scope="col"><?php esc_html_e( 'What it costs the business', 'build4u' ); ?></th>
						<th scope="col"><?php esc_html_e( 'Build4U solution', 'build4u' ); ?></th>
						<th scope="col"><?php esc_html_e( 'Business benefit', 'build4u' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( b4u_comparison_rows() as $row ) : ?>
						<tr>
							<td><?php echo esc_html( $row['problem'] ); ?></td>
							<td><?php echo esc_html( $row['cost'] ); ?></td>
							<td><?php echo esc_html( $row['solution'] ); ?></td>
							<td><?php echo esc_html( $row['benefit'] ); ?></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>
</section>

<section class="section section--navy" aria-labelledby="weight-title">
	<div class="container">
		<div class="weight-demo" data-weight-demo>
			<div class="weight-demo__copy">
				<p class="eyebrow eyebrow--light"><span class="eyebrow__dot" aria-hidden="true"></span><?php esc_html_e( 'Interactive demo', 'build4u' ); ?></p>
				<h2 id="weight-title"><?php esc_html_e( 'What loads on your page?', 'build4u' ); ?></h2>
				<p><?php esc_html_e( 'Tick the features your business actually uses. Watch the page-weight meter fall as a monolith is replaced by right-sized modules.', 'build4u' ); ?></p>
				<p class="weight-demo__note"><?php echo b4u_icon( 'info', 'icon--xs' ); ?><?php esc_html_e( 'Illustrative model, not a measurement of your site.', 'build4u' ); ?></p>
			</div>

			<div class="weight-demo__panel">
				<fieldset class="weight-demo__features">
					<legend><?php esc_html_e( 'Features you actually need', 'build4u' ); ?></legend>
					<label class="weight-toggle"><input type="checkbox" checked> <span><?php esc_html_e( 'Lead forms → CRM', 'build4u' ); ?></span><small><?php esc_html_e( 'was a form plugin + CRM script', 'build4u' ); ?></small></label>
					<label class="weight-toggle"><input type="checkbox" checked> <span><?php esc_html_e( 'WhatsApp click-to-chat', 'build4u' ); ?></span><small><?php esc_html_e( 'was a chat widget', 'build4u' ); ?></small></label>
					<label class="weight-toggle"><input type="checkbox"> <span><?php esc_html_e( 'Payment button', 'build4u' ); ?></span><small><?php esc_html_e( 'was WooCommerce', 'build4u' ); ?></small></label>
					<label class="weight-toggle"><input type="checkbox"> <span><?php esc_html_e( 'Content sliders', 'build4u' ); ?></span><small><?php esc_html_e( 'was a slider plugin', 'build4u' ); ?></small></label>
					<label class="weight-toggle"><input type="checkbox"> <span><?php esc_html_e( 'Popup campaigns', 'build4u' ); ?></span><small><?php esc_html_e( 'was a popup plugin', 'build4u' ); ?></small></label>
				</fieldset>

				<div class="weight-meter" role="img" aria-label="<?php esc_attr_e( 'Illustrative page weight meter', 'build4u' ); ?>">
					<div class="weight-meter__head">
						<span><?php esc_html_e( 'Page weight', 'build4u' ); ?></span>
						<strong data-meter-value>940 KB</strong>
					</div>
					<div class="weight-meter__track"><i data-meter-fill style="width:100%"></i></div>
					<p class="weight-meter__foot"><span data-meter-count>2</span> <?php esc_html_e( 'features selected · modules load only on pages that need them', 'build4u' ); ?></p>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="section" id="payments" aria-labelledby="payments-title">
	<div class="container">
		<div class="split split--6-6" data-sticky-split>
			<div class="split__col">
				<?php
				b4u_section_head(
					__( 'Payments', 'build4u' ),
					__( 'One payment button should not require an e-commerce engine.', 'build4u' ),
					__( 'WooCommerce is excellent when you need catalogues, variants, shipping rules, tax and order management. It is heavy when you need to take a deposit or sell one product.', 'build4u' ),
					'h2',
					'left',
					'payments-title'
				);
				?>
				<ul class="benefit-list">
					<li><?php echo b4u_icon( 'check' ); ?><span><strong><?php esc_html_e( 'Direct gateway integration', 'build4u' ); ?></strong><?php esc_html_e( 'Razorpay, PayU, Stripe or Cashfree wired into our own checkout module.', 'build4u' ); ?></span></li>
					<li><?php echo b4u_icon( 'check' ); ?><span><strong><?php esc_html_e( 'Server-side verification', 'build4u' ); ?></strong><?php esc_html_e( 'Signatures validated on the server; the browser is never trusted with payment state.', 'build4u' ); ?></span></li>
					<li><?php echo b4u_icon( 'check' ); ?><span><strong><?php esc_html_e( 'Nothing sensitive stored', 'build4u' ); ?></strong><?php esc_html_e( 'No card numbers touch your server. The gateway hosts the payment fields.', 'build4u' ); ?></span></li>
					<li><?php echo b4u_icon( 'check' ); ?><span><strong><?php esc_html_e( 'Honest boundary', 'build4u' ); ?></strong><?php esc_html_e( 'If you need inventory, coupons, shipping zones and partial refunds, we will recommend WooCommerce instead.', 'build4u' ); ?></span></li>
				</ul>
			</div>
			<div class="split__col">
				<div class="pay-panel">
					<div class="pay-panel__head">
						<strong><?php esc_html_e( 'Checkout weight', 'build4u' ); ?></strong>
						<?php echo b4u_illustrative( __( 'Illustrative', 'build4u' ) ); ?>
					</div>
					<div class="pay-panel__row"><span><?php esc_html_e( 'Cart engine', 'build4u' ); ?></span><b class="is-off"><?php esc_html_e( 'not loaded', 'build4u' ); ?></b></div>
					<div class="pay-panel__row"><span><?php esc_html_e( 'Product, coupon and tax modules', 'build4u' ); ?></span><b class="is-off"><?php esc_html_e( 'not loaded', 'build4u' ); ?></b></div>
					<div class="pay-panel__row"><span><?php esc_html_e( 'Checkout module', 'build4u' ); ?></span><b><?php esc_html_e( '~12 KB', 'build4u' ); ?></b></div>
					<div class="pay-panel__row"><span><?php esc_html_e( 'Gateway script', 'build4u' ); ?></span><b><?php esc_html_e( 'loaded on checkout only', 'build4u' ); ?></b></div>
					<div class="pay-panel__foot">
						<?php echo b4u_icon( 'lock' ); ?>
						<span><?php esc_html_e( 'Gateway fees are billed by the gateway, disclosed separately in the proposal.', 'build4u' ); ?></span>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="section section--ice">
	<div class="container">
		<div class="section-head">
			<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span><?php esc_html_e( 'Principles', 'build4u' ); ?></p>
			<h2><?php esc_html_e( 'The rules we build by.', 'build4u' ); ?></h2>
		</div>
		<div class="card-grid card-grid--3">
			<article class="card" data-reveal>
				<span class="card__icon"><?php echo b4u_icon( 'shield' ); ?></span>
				<h3 class="card__title"><?php esc_html_e( 'Security by design', 'build4u' ); ?></h3>
				<p class="card__body"><?php esc_html_e( 'Escaped output, sanitised input, nonces, capability checks, rate limits and prepared queries. No abandoned third-party code in the critical path.', 'build4u' ); ?></p>
			</article>
			<article class="card" data-reveal data-reveal-delay="1">
				<span class="card__icon"><?php echo b4u_icon( 'gauge' ); ?></span>
				<h3 class="card__title"><?php esc_html_e( 'Performance as scope', 'build4u' ); ?></h3>
				<p class="card__body"><?php esc_html_e( 'Budgets for JS, CSS, LCP and CLS are agreed before build. A feature that breaks the budget gets discussed, not quietly shipped.', 'build4u' ); ?></p>
			</article>
			<article class="card" data-reveal data-reveal-delay="2">
				<span class="card__icon"><?php echo b4u_icon( 'code' ); ?></span>
				<h3 class="card__title"><?php esc_html_e( 'Yours to keep', 'build4u' ); ?></h3>
				<p class="card__body"><?php esc_html_e( 'Standard WordPress, your hosting, your code and content. Nothing forces you to stay for a licence renewal.', 'build4u' ); ?></p>
			</article>
		</div>
	</div>
</section>

<?php
b4u_cta_band( array(
	'title' => __( 'Want a second opinion on your stack?', 'build4u' ),
	'lead'  => __( 'Send the plugin list and the URL. We will tell you what is costing you speed, what is a real risk, and what is fine as it is.', 'build4u' ),
	'primary' => array( 'label' => __( 'Request a stack review', 'build4u' ), 'url' => b4u_page_url( 'contact' ) ),
) );

get_footer();
