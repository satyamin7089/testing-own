<?php
/**
 * Template Name: Work & Case Studies
 * Template Post Type: page
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

get_header();

b4u_page_hero( array(
	'eyebrow' => __( 'Work', 'build4u' ),
	'title'   => __( 'We will not invent a case study. Here is our standard instead.', 'build4u' ),
	'lead'    => __( 'Client names, quotations and results appear here only with written permission, with the starting point and the method explained. Until then this page documents how we report work — and the engagement patterns we are built for.', 'build4u' ),
	'actions' => array(
		array( 'label' => __( 'Discuss your project', 'build4u' ), 'url' => b4u_page_url( 'contact' ), 'variant' => 'primary', 'icon' => 'arrow-right' ),
		array( 'label' => __( 'See our services', 'build4u' ), 'url' => b4u_page_url( 'services' ), 'variant' => 'secondary' ),
	),
) );
?>

<section class="section">
	<div class="container">
		<div class="standard" aria-labelledby="standard-title">
			<div class="standard__copy">
				<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span><?php esc_html_e( 'The story standard', 'build4u' ); ?></p>
				<h2 id="standard-title"><?php esc_html_e( 'Four things every published story must contain.', 'build4u' ); ?></h2>
				<p><?php esc_html_e( 'If we cannot fill these in honestly, the story does not go on the site. A number without its starting point is marketing, not evidence.', 'build4u' ); ?></p>
			</div>
			<ol class="standard__list">
				<li><span>01</span><div><strong><?php esc_html_e( 'Challenge', 'build4u' ); ?></strong><p><?php esc_html_e( 'What was actually getting in the way, in the client’s words.', 'build4u' ); ?></p></div></li>
				<li><span>02</span><div><strong><?php esc_html_e( 'Approach', 'build4u' ); ?></strong><p><?php esc_html_e( 'What we changed and why — including what we deliberately did not do.', 'build4u' ); ?></p></div></li>
				<li><span>03</span><div><strong><?php esc_html_e( 'Evidence', 'build4u' ); ?></strong><p><?php esc_html_e( 'What can be measured, over what period, from which tool.', 'build4u' ); ?></p></div></li>
				<li><span>04</span><div><strong><?php esc_html_e( 'Approval', 'build4u' ); ?></strong><p><?php esc_html_e( 'Written permission for the name, the quote and any figure published.', 'build4u' ); ?></p></div></li>
			</ol>
		</div>
	</div>
</section>

<section class="section section--ice" aria-labelledby="patterns-title">
	<div class="container">
		<div class="section-head">
			<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span><?php esc_html_e( 'Engagement patterns', 'build4u' ); ?></p>
			<h2 id="patterns-title"><?php esc_html_e( 'The situations we are usually called into.', 'build4u' ); ?></h2>
			<p class="section-head__lead"><?php esc_html_e( 'These are illustrative patterns based on the kinds of businesses we work with — not client case studies, and not results. When approved stories exist, they will sit above this section with the client’s name.', 'build4u' ); ?></p>
		</div>

		<div class="pattern-grid">
			<article class="pattern-card" data-reveal>
				<p class="pattern-card__tag"><?php esc_html_e( 'Manufacturer', 'build4u' ); ?></p>
				<h3><?php esc_html_e( 'A catalogue site that stopped converting', 'build4u' ); ?></h3>
				<dl>
					<dt><?php esc_html_e( 'Typical starting point', 'build4u' ); ?></dt>
					<dd><?php esc_html_e( 'Product pages that look like a PDF, no enquiry capture per product, forms going to a shared inbox.', 'build4u' ); ?></dd>
					<dt><?php esc_html_e( 'What we would build', 'build4u' ); ?></dt>
					<dd><?php esc_html_e( 'Catalogue templates with per-product enquiry, spec tables, WhatsApp click and a lead record that names the product.', 'build4u' ); ?></dd>
					<dt><?php esc_html_e( 'How it is judged', 'build4u' ); ?></dt>
					<dd><?php esc_html_e( 'Product-level enquiries per month and first-response time — not page views.', 'build4u' ); ?></dd>
				</dl>
			</article>

			<article class="pattern-card" data-reveal data-reveal-delay="1">
				<p class="pattern-card__tag"><?php esc_html_e( 'Professional firm', 'build4u' ); ?></p>
				<h3><?php esc_html_e( 'Expertise nobody can find', 'build4u' ); ?></h3>
				<dl>
					<dt><?php esc_html_e( 'Typical starting point', 'build4u' ); ?></dt>
					<dd><?php esc_html_e( 'A five-page site, no writing, rankings only for the firm’s own name.', 'build4u' ); ?></dd>
					<dt><?php esc_html_e( 'What we would build', 'build4u' ); ?></dt>
					<dd><?php esc_html_e( 'Query research, service pages per intent, and a content cadence the partners can sustain.', 'build4u' ); ?></dd>
					<dt><?php esc_html_e( 'How it is judged', 'build4u' ); ?></dt>
					<dd><?php esc_html_e( 'Impressions and enquiries on non-brand queries over 6–12 months.', 'build4u' ); ?></dd>
				</dl>
			</article>

			<article class="pattern-card" data-reveal data-reveal-delay="2">
				<p class="pattern-card__tag"><?php esc_html_e( 'Trader / e-commerce', 'build4u' ); ?></p>
				<h3><?php esc_html_e( 'A heavy store for a simple catalogue', 'build4u' ); ?></h3>
				<dl>
					<dt><?php esc_html_e( 'Typical starting point', 'build4u' ); ?></dt>
					<dd><?php esc_html_e( 'WooCommerce installed for a catalogue with a handful of orders a week.', 'build4u' ); ?></dd>
					<dt><?php esc_html_e( 'What we would build', 'build4u' ); ?></dt>
					<dd><?php esc_html_e( 'A catalogue with WhatsApp ordering where card checkout is not essential — or a lean store if it is.', 'build4u' ); ?></dd>
					<dt><?php esc_html_e( 'How it is judged', 'build4u' ); ?></dt>
					<dd><?php esc_html_e( 'Completed orders and time-to-first-response on WhatsApp.', 'build4u' ); ?></dd>
				</dl>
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
					__( 'What we will not publish', 'build4u' ),
					__( 'Short list. Non-negotiable.', 'build4u' ),
					__( 'It is easy to look impressive with borrowed proof. It is harder — and more useful — to be trusted.', 'build4u' ),
					'h2',
					'left',
					'no-publish-title'
				);
				?>
				<ul class="limit-list">
					<li><span class="limit-list__x"><?php echo b4u_icon( 'close' ); ?></span><?php esc_html_e( 'Client logos without written permission', 'build4u' ); ?></li>
					<li><span class="limit-list__x"><?php echo b4u_icon( 'close' ); ?></span><?php esc_html_e( 'Metrics without a starting point or period', 'build4u' ); ?></li>
					<li><span class="limit-list__x"><?php echo b4u_icon( 'close' ); ?></span><?php esc_html_e( '“Up by 300%” claims with no measurement basis', 'build4u' ); ?></li>
					<li><span class="limit-list__x"><?php echo b4u_icon( 'close' ); ?></span><?php esc_html_e( 'Testimonials written by us and attributed to a client', 'build4u' ); ?></li>
					<li><span class="limit-list__x"><?php echo b4u_icon( 'close' ); ?></span><?php esc_html_e( 'Awards or certifications we have not received', 'build4u' ); ?></li>
				</ul>
			</div>
			<div class="split__col">
				<div class="quote-panel">
					<?php echo b4u_icon( 'quote', 'icon--lg' ); ?>
					<p><?php esc_html_e( '“Ask any agency for the starting number. If they only show the ending one, the story is decoration.”', 'build4u' ); ?></p>
					<p class="quote-panel__by"><?php esc_html_e( 'Our internal rule for publishing work', 'build4u' ); ?></p>
				</div>
			</div>
		</div>
	</div>
</section>

<?php
b4u_cta_band( array(
	'title' => __( 'Want a project assessed the same way?', 'build4u' ),
	'lead'  => __( 'Tell us the starting point — traffic, enquiries, response times. We will tell you what we would measure before promising anything.', 'build4u' ),
	'primary' => array( 'label' => __( 'Discuss your project', 'build4u' ), 'url' => b4u_page_url( 'contact' ) ),
) );

get_footer();
