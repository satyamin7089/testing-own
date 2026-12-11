<?php
/**
 * Template Name: Terms
 * Template Post Type: page
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

get_header();

$contact = b4u_contact();
$updated = get_the_modified_date();
?>

<section class="page-hero page-hero--legal">
	<div class="container">
		<?php b4u_breadcrumbs(); ?>
		<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span><?php esc_html_e( 'Legal', 'build4u' ); ?></p>
		<h1><?php esc_html_e( 'Terms of Use', 'build4u' ); ?></h1>
		<p class="page-hero__lead"><?php esc_html_e( 'The terms for using this website, and the basis on which we quote and deliver work. Plain language, with the boundaries stated up front.', 'build4u' ); ?></p>
		<p class="legal-meta">
			<span><?php echo b4u_icon( 'clock', 'icon--xs' ); ?><?php echo esc_html( sprintf( /* translators: %s: date. */ __( 'Last updated %s', 'build4u' ), $updated ) ); ?></span>
			<span><?php echo b4u_icon( 'shield', 'icon--xs' ); ?><?php esc_html_e( 'Governed by Indian law', 'build4u' ); ?></span>
		</p>
	</div>
</section>

<section class="section">
	<div class="container">
		<div class="legal-layout">
			<nav class="legal-nav" aria-label="<?php esc_attr_e( 'On this page', 'build4u' ); ?>">
				<p class="legal-nav__title"><?php esc_html_e( 'On this page', 'build4u' ); ?></p>
				<ol>
					<li><a href="#site"><?php esc_html_e( 'Using this site', 'build4u' ); ?></a></li>
					<li><a href="#content"><?php esc_html_e( 'Content and intellectual property', 'build4u' ); ?></a></li>
					<li><a href="#quotes"><?php esc_html_e( 'Quotes and proposals', 'build4u' ); ?></a></li>
					<li><a href="#delivery"><?php esc_html_e( 'Delivery and responsibilities', 'build4u' ); ?></a></li>
					<li><a href="#thirdparty"><?php esc_html_e( 'Third-party platforms', 'build4u' ); ?></a></li>
					<li><a href="#seo"><?php esc_html_e( 'No ranking guarantees', 'build4u' ); ?></a></li>
					<li><a href="#liability"><?php esc_html_e( 'Liability and termination', 'build4u' ); ?></a></li>
					<li><a href="#law"><?php esc_html_e( 'Governing law', 'build4u' ); ?></a></li>
				</ol>
			</nav>

			<div class="legal-content prose">
				<div class="legal-notice">
					<?php echo b4u_icon( 'info' ); ?>
					<p><?php esc_html_e( 'These terms are a working draft prepared for review by legal counsel. Signed project proposals and agreements take precedence over this page where they differ.', 'build4u' ); ?></p>
				</div>

				<h2 id="site"><?php esc_html_e( '1. Using this site', 'build4u' ); ?></h2>
				<p><?php esc_html_e( 'This website is operated by ASRSBot Technology, trading as Build4U. By using it you accept these terms. If you do not accept them, please do not use the site.', 'build4u' ); ?></p>
				<p><?php esc_html_e( 'You agree not to attempt to disrupt the site, submit false enquiries, scrape content at volume, or use the site to distribute unlawful material.', 'build4u' ); ?></p>

				<h2 id="content"><?php esc_html_e( '2. Content and intellectual property', 'build4u' ); ?></h2>
				<p><?php esc_html_e( 'The text, layout, code and graphics on this site are the property of ASRSBot Technology unless stated otherwise. You may read, quote briefly with attribution and link to pages. You may not republish substantial portions commercially without written permission.', 'build4u' ); ?></p>
				<p><?php esc_html_e( 'Client work is shown only with permission. Where a project is described without a client name, it is an illustrative pattern rather than a claim about a specific client.', 'build4u' ); ?></p>
				<p><?php esc_html_e( 'On payment in full for a project, ownership of the custom theme, custom plugin code and content we produced for you transfers to you, except for pre-existing tools, libraries and general techniques we reuse across projects, which remain ours and are licensed to you for use on the delivered site.', 'build4u' ); ?></p>

				<h2 id="quotes"><?php esc_html_e( '3. Quotes and proposals', 'build4u' ); ?></h2>
				<ul>
					<li><?php esc_html_e( 'Prices on this site are not published because scope varies. A written proposal states the scope, the deliverables, the timeline and the price.', 'build4u' ); ?></li>
					<li><?php esc_html_e( 'Proposals are valid for 30 days unless stated otherwise.', 'build4u' ); ?></li>
					<li><?php esc_html_e( 'Third-party charges — hosting, WhatsApp conversation fees, email sending, payment gateway fees and advertising — are billed by those providers and are not included unless the proposal says so.', 'build4u' ); ?></li>
					<li><?php esc_html_e( 'Work outside the agreed scope is quoted separately before it starts. We will not surprise you with an invoice for work you did not approve.', 'build4u' ); ?></li>
				</ul>

				<h2 id="delivery"><?php esc_html_e( '4. Delivery and responsibilities', 'build4u' ); ?></h2>
				<p><?php esc_html_e( 'We commit to the deliverables and dates in the proposal, provided you supply content, approvals and access when needed. Timelines assume feedback within five working days at each review stage.', 'build4u' ); ?></p>
				<ul>
					<li><?php esc_html_e( 'You are responsible for the accuracy of the content you supply and for holding the rights to images, logos and text you give us.', 'build4u' ); ?></li>
					<li><?php esc_html_e( 'You are responsible for keeping your hosting, domain and platform accounts active and paid.', 'build4u' ); ?></li>
					<li><?php esc_html_e( 'You are responsible for the legality of your own business claims, offers and disclaimers.', 'build4u' ); ?></li>
					<li><?php esc_html_e( 'Post-launch support covers defects in what we built. New features and content changes are quoted separately.', 'build4u' ); ?></li>
				</ul>

				<h2 id="thirdparty"><?php esc_html_e( '5. Third-party platforms', 'build4u' ); ?></h2>
				<p><?php esc_html_e( 'Some services depend on platforms we do not control — Meta for WhatsApp, hosting providers, payment gateways, search engines and email providers. Their policies, pricing, approval processes and outages are outside our control. We will tell you what is required and help you meet it, but we cannot guarantee a platform’s approval decision, uptime or pricing.', 'build4u' ); ?></p>

				<h2 id="seo"><?php esc_html_e( '6. No ranking guarantees', 'build4u' ); ?></h2>
				<p><?php esc_html_e( 'We do not guarantee search rankings, traffic volumes, conversion rates or revenue. Search results depend on competition, search-engine behaviour and factors outside any agency’s control. We commit to research, implementation quality and honest monthly reporting, and we will tell you when a target is unrealistic before you commit budget.', 'build4u' ); ?></p>
				<p><?php esc_html_e( 'Similarly, we do not guarantee specific performance scores on third-party testing tools. We build to a stated performance budget and report what we measure.', 'build4u' ); ?></p>

				<h2 id="liability"><?php esc_html_e( '7. Liability and termination', 'build4u' ); ?></h2>
				<p><?php esc_html_e( 'Services are provided with reasonable skill and care. To the extent permitted by law, our total liability for any claim arising from a project is limited to the fees paid for the specific service giving rise to the claim. We are not liable for indirect or consequential loss, including lost profit or lost data, except where the law does not allow that exclusion.', 'build4u' ); ?></p>
				<p><?php esc_html_e( 'Either party may end an engagement with 30 days’ written notice. Fees for work completed up to that date remain payable, and we will hand over credentials, files and documentation for what has been delivered.', 'build4u' ); ?></p>

				<h2 id="law"><?php esc_html_e( '8. Governing law and contact', 'build4u' ); ?></h2>
				<p><?php esc_html_e( 'These terms are governed by the laws of India, and disputes are subject to the jurisdiction of the courts at Kanpur, Uttar Pradesh.', 'build4u' ); ?></p>
				<p><?php echo wp_kses_post( sprintf( /* translators: 1: address, 2: email. */ __( 'Questions about these terms: %1$s, or email <a href="mailto:%2$s">%2$s</a>.', 'build4u' ), esc_html( $contact['address'] ), $contact['email'] ) ); ?></p>
			</div>
		</div>
	</div>
</section>

<?php get_footer(); ?>
