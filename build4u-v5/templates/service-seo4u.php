<?php
/**
 * Template Name: Service — SEO4U
 * Template Post Type: page
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

get_header();

b4u_page_hero( array(
	'eyebrow' => __( 'SEO4U · Search engine optimisation', 'build4u' ),
	'title'   => __( 'SEO is research, not a switch.', 'build4u' ),
	'lead'    => __( 'We do not promise page one in fifteen days. We study how your customers actually search, map the queries that matter, then build the pages, content and technical foundations that earn rankings — over months, not days.', 'build4u' ),
	'actions' => array(
		array( 'label' => __( 'Request a search review', 'build4u' ), 'url' => b4u_page_url( 'contact' ), 'variant' => 'primary', 'icon' => 'arrow-right' ),
		array( 'label' => __( 'Read the honest timeline', 'build4u' ), 'url' => '#timeline', 'variant' => 'secondary' ),
	),
	'meta'    => array(
		__( 'Query research before any content', 'build4u' ),
		__( 'Meaningful movement expected in 3–6 months', 'build4u' ),
		__( 'No guaranteed positions, ever', 'build4u' ),
	),
) );
?>

<section class="section">
	<div class="container">
		<div class="seo-stages-head">
			<?php
			b4u_section_head(
				__( 'The five stages', 'build4u' ),
				__( 'What we actually do, in order.', 'build4u' ),
				__( 'Each stage produces something you can read. If we cannot show the research, we should not be writing the page.', 'build4u' ),
				'h2',
				'left',
				'seo-stages-title'
			);
			?>
		</div>
		<ol class="seo-stages">
			<?php foreach ( b4u_seo_stages() as $stage ) : ?>
				<li class="seo-stage" data-reveal>
					<span class="seo-stage__num"><?php echo esc_html( $stage['number'] ); ?></span>
					<div class="seo-stage__body">
						<h3><?php echo esc_html( $stage['title'] ); ?></h3>
						<p><?php echo esc_html( $stage['copy'] ); ?></p>
						<p class="seo-stage__out"><?php echo b4u_icon( 'check', 'icon--xs' ); ?><?php echo esc_html( $stage['output'] ); ?></p>
					</div>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>

<section class="section section--ice" id="timeline" aria-labelledby="timeline-title">
	<div class="container">
		<div class="split split--5-7" data-sticky-split>
			<div class="split__col">
				<?php
				b4u_section_head(
					__( 'Timeline honesty', 'build4u' ),
					__( 'What a realistic first year looks like.', 'build4u' ),
					__( 'Anyone promising faster is guessing, or buying traffic and calling it SEO. Here is what we plan for, and what we report against.', 'build4u' ),
					'h2',
					'left',
					'timeline-title'
				);
				?>
				<p class="muted"><?php esc_html_e( 'Timelines vary with competition, site history, technical health and how quickly content can be approved. We agree a review cadence instead of a magic date.', 'build4u' ); ?></p>
				<?php echo b4u_button( __( 'Book a search review', 'build4u' ), b4u_page_url( 'contact' ), 'primary', array( 'icon' => 'arrow-right' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
			<div class="split__col">
				<div class="timeline" aria-label="<?php esc_attr_e( 'Illustrative SEO timeline by month', 'build4u' ); ?>">
					<?php
					$phases = array(
						array( 'range' => 'Month 1', 'title' => 'Diagnosis', 'copy' => 'Audit, query research, competitor visibility, technical blockers. Little visible change — this is the groundwork.', 'width' => '22' ),
						array( 'range' => 'Months 2–3', 'title' => 'Foundations', 'copy' => 'Technical fixes, schema, internal links, first priority pages published. Early impressions begin to move.', 'width' => '42' ),
						array( 'range' => 'Months 3–6', 'title' => 'Momentum', 'copy' => 'Meaningful movement on lower-competition queries. Enquiries start arriving from search.', 'width' => '66' ),
						array( 'range' => 'Months 6–12', 'title' => 'Compounding', 'copy' => 'Pages accumulate links and authority. Rankings and enquiries build on each other when the cadence holds.', 'width' => '90' ),
					);
					foreach ( $phases as $phase ) :
						?>
						<div class="timeline__row">
							<div class="timeline__meta"><strong><?php echo esc_html( $phase['range'] ); ?></strong><span><?php echo esc_html( $phase['title'] ); ?></span></div>
							<div class="timeline__bar"><i style="--w:<?php echo esc_attr( $phase['width'] ); ?>%"></i></div>
							<p class="timeline__copy"><?php echo esc_html( $phase['copy'] ); ?></p>
						</div>
					<?php endforeach; ?>
					<p class="timeline__note"><?php echo b4u_illustrative( __( 'Illustrative shape, not a promise of results', 'build4u' ) ); ?></p>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="section">
	<div class="container">
		<div class="section-head">
			<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span><?php esc_html_e( 'Query mapping', 'build4u' ); ?></p>
			<h2><?php esc_html_e( 'The searches that actually decide a purchase.', 'build4u' ); ?></h2>
			<p class="section-head__lead"><?php esc_html_e( 'An example of how we group intent for a manufacturer. Your map is built from your market — this shows the shape, not a template we paste onto every client.', 'build4u' ); ?></p>
		</div>

		<div class="table-wrap">
			<table class="table">
				<caption><?php echo wp_kses_post( b4u_illustrative( __( 'Illustrative query map', 'build4u' ) ) ); ?></caption>
				<thead>
					<tr>
						<th scope="col"><?php esc_html_e( 'Intent', 'build4u' ); ?></th>
						<th scope="col"><?php esc_html_e( 'Example query', 'build4u' ); ?></th>
						<th scope="col"><?php esc_html_e( 'Page that should answer it', 'build4u' ); ?></th>
						<th scope="col"><?php esc_html_e( 'Why it matters', 'build4u' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<tr>
						<td><span class="tag"><?php esc_html_e( 'Ready to buy', 'build4u' ); ?></span></td>
						<td><?php esc_html_e( 'industrial valve manufacturer kanpur', 'build4u' ); ?></td>
						<td><?php esc_html_e( 'Home + location page', 'build4u' ); ?></td>
						<td><?php esc_html_e( 'High intent, low volume — the enquiry is close.', 'build4u' ); ?></td>
					</tr>
					<tr>
						<td><span class="tag"><?php esc_html_e( 'Comparing', 'build4u' ); ?></span></td>
						<td><?php esc_html_e( 'butterfly valve vs gate valve for steam line', 'build4u' ); ?></td>
						<td><?php esc_html_e( 'Technical comparison article', 'build4u' ); ?></td>
						<td><?php esc_html_e( 'Builds credibility with the engineer who signs off.', 'build4u' ); ?></td>
					</tr>
					<tr>
						<td><span class="tag"><?php esc_html_e( 'Problem', 'build4u' ); ?></span></td>
						<td><?php esc_html_e( 'why is my steam valve leaking', 'build4u' ); ?></td>
						<td><?php esc_html_e( 'Troubleshooting guide', 'build4u' ); ?></td>
						<td><?php esc_html_e( 'Earns the visit that a competitor’s homepage cannot.', 'build4u' ); ?></td>
					</tr>
					<tr>
						<td><span class="tag"><?php esc_html_e( 'Local', 'build4u' ); ?></span></td>
						<td><?php esc_html_e( 'valve supplier near barra kanpur', 'build4u' ); ?></td>
						<td><?php esc_html_e( 'Local business page + Google profile', 'build4u' ); ?></td>
						<td><?php esc_html_e( 'Consistent name, address and phone build local trust.', 'build4u' ); ?></td>
					</tr>
				</tbody>
			</table>
		</div>
	</div>
</section>

<section class="section section--navy">
	<div class="container">
		<div class="split split--6-6">
			<div class="split__col">
				<p class="eyebrow eyebrow--light"><span class="eyebrow__dot" aria-hidden="true"></span><?php esc_html_e( 'Technical foundations', 'build4u' ); ?></p>
				<h2><?php esc_html_e( 'Content cannot outrun a broken site.', 'build4u' ); ?></h2>
				<p><?php esc_html_e( 'Before writing anything new, we check that search engines can crawl, render and understand what already exists. On plugin-heavy sites this is usually where the biggest gains are hiding.', 'build4u' ); ?></p>
				<?php echo b4u_button( __( 'See how we build', 'build4u' ), b4u_page_url( 'custom-development' ), 'outline-light', array( 'icon' => 'arrow-right' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
			<div class="split__col">
				<ul class="check-list">
					<li><?php echo b4u_icon( 'check' ); ?><?php esc_html_e( 'One H1 per page, logical heading order', 'build4u' ); ?></li>
					<li><?php echo b4u_icon( 'check' ); ?><?php esc_html_e( 'Clean, stable URLs with redirects for old ones', 'build4u' ); ?></li>
					<li><?php echo b4u_icon( 'check' ); ?><?php esc_html_e( 'Schema for Organization, Service, FAQ and LocalBusiness', 'build4u' ); ?></li>
					<li><?php echo b4u_icon( 'check' ); ?><?php esc_html_e( 'XML sitemap, robots rules and canonical URLs', 'build4u' ); ?></li>
					<li><?php echo b4u_icon( 'check' ); ?><?php esc_html_e( 'Core Web Vitals: LCP, CLS and INP budgets', 'build4u' ); ?></li>
					<li><?php echo b4u_icon( 'check' ); ?><?php esc_html_e( 'Internal linking planned per cluster', 'build4u' ); ?></li>
				</ul>
			</div>
		</div>
	</div>
</section>

<section class="section section--tight">
	<div class="container container--narrow">
		<?php b4u_faq( b4u_faqs( 'seo4u' ), __( 'SEO questions, answered plainly', 'build4u' ), 'seo-faq-title' ); ?>
	</div>
</section>

<?php b4u_related_services( 'seo4u' ); ?>
<?php
b4u_cta_band( array(
	'title' => __( 'Want to know why you are not ranking?', 'build4u' ),
	'lead'  => __( 'We will look at your actual queries, competitors and technical health, then tell you the first three things worth fixing.', 'build4u' ),
	'primary' => array( 'label' => __( 'Request a search review', 'build4u' ), 'url' => b4u_page_url( 'contact' ) ),
) );

get_footer();
