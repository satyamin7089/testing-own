<?php
/**
 * Template Name: Service — SMO4U
 * Template Post Type: page
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

get_header();

b4u_page_hero( array(
	'eyebrow' => __( 'SMO4U · Social media optimisation', 'build4u' ),
	'title'   => __( 'Consistent presence, without hiring a content team.', 'build4u' ),
	'lead'    => __( 'Profiles that look active, content planned around what your buyers ask, and assisted scheduling so posting does not stop the week you get busy. Automation here means publishing and reporting — never purchased followers or fake engagement.', 'build4u' ),
	'actions' => array(
		array( 'label' => __( 'Plan my content', 'build4u' ), 'url' => b4u_page_url( 'contact' ), 'variant' => 'primary', 'icon' => 'arrow-right' ),
		array( 'label' => __( 'See the ecosystem', 'build4u' ), 'url' => b4u_page_url( 'ecosystem' ), 'variant' => 'secondary' ),
	),
	'meta'    => array(
		__( 'Human approval before anything publishes', 'build4u' ),
		__( 'No bots, no follower purchases', 'build4u' ),
		__( 'Leads from social land in the same CRM', 'build4u' ),
	),
) );
?>

<section class="section">
	<div class="container">
		<div class="split split--7-5" data-sticky-split>
			<div class="split__col">
				<?php
				b4u_section_head(
					__( 'The real problem', 'build4u' ),
					__( 'Most SME profiles are not bad. They are abandoned.', 'build4u' ),
					__( 'Posting starts with energy, then a busy month ends it. Three months later the profile looks closed, and a prospect quietly assumes the business is too. Consistency beats brilliance here — and consistency needs a system, not willpower.', 'build4u' ),
					'h2',
					'left',
					'smo-problem-title'
				);
				?>
				<ul class="symptom-list">
					<li><?php echo b4u_icon( 'calendar', 'icon--sm' ); ?><span><strong><?php esc_html_e( 'No plan, so every post is a decision', 'build4u' ); ?></strong><?php esc_html_e( 'Deciding daily what to post is why posting stops.', 'build4u' ); ?></span></li>
					<li><?php echo b4u_icon( 'users', 'icon--sm' ); ?><span><strong><?php esc_html_e( 'One person owns it informally', 'build4u' ); ?></strong><?php esc_html_e( 'When they are on leave, the brand goes quiet.', 'build4u' ); ?></span></li>
					<li><?php echo b4u_icon( 'chart', 'icon--sm' ); ?><span><strong><?php esc_html_e( 'No link to business outcomes', 'build4u' ); ?></strong><?php esc_html_e( 'Likes are reported, enquiries are not — because nothing is tracked.', 'build4u' ); ?></span></li>
				</ul>
			</div>
			<div class="split__col">
				<div class="calendar-card" aria-label="<?php esc_attr_e( 'Example content calendar', 'build4u' ); ?>">
					<div class="calendar-card__head">
						<strong><?php esc_html_e( 'A planned week', 'build4u' ); ?></strong>
						<?php echo b4u_illustrative( __( 'Sample', 'build4u' ) ); ?>
					</div>
					<ul class="calendar-card__list">
						<li><span class="calendar-card__day"><?php esc_html_e( 'Mon', 'build4u' ); ?></span><span class="calendar-card__type calendar-card__type--teach"><?php esc_html_e( 'Teach', 'build4u' ); ?></span><p><?php esc_html_e( 'One technical question customers always ask.', 'build4u' ); ?></p><span class="calendar-card__status"><?php esc_html_e( 'approved', 'build4u' ); ?></span></li>
						<li><span class="calendar-card__day"><?php esc_html_e( 'Tue', 'build4u' ); ?></span><span class="calendar-card__type calendar-card__type--show"><?php esc_html_e( 'Show', 'build4u' ); ?></span><p><?php esc_html_e( 'A process photo from the workshop floor.', 'build4u' ); ?></p><span class="calendar-card__status"><?php esc_html_e( 'approved', 'build4u' ); ?></span></li>
						<li><span class="calendar-card__day"><?php esc_html_e( 'Thu', 'build4u' ); ?></span><span class="calendar-card__type calendar-card__type--prove"><?php esc_html_e( 'Prove', 'build4u' ); ?></span><p><?php esc_html_e( 'A delivery note with the client name removed.', 'build4u' ); ?></p><span class="calendar-card__status"><?php esc_html_e( 'queued', 'build4u' ); ?></span></li>
						<li><span class="calendar-card__day"><?php esc_html_e( 'Fri', 'build4u' ); ?></span><span class="calendar-card__type calendar-card__type--ask"><?php esc_html_e( 'Ask', 'build4u' ); ?></span><p><?php esc_html_e( 'A direct question with a WhatsApp link.', 'build4u' ); ?></p><span class="calendar-card__status"><?php esc_html_e( 'needs approval', 'build4u' ); ?></span></li>
					</ul>
					<p class="calendar-card__foot"><?php echo b4u_icon( 'info', 'icon--xs' ); ?><?php esc_html_e( 'Illustrative schedule showing the approval flow.', 'build4u' ); ?></p>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="section section--ice">
	<div class="container">
		<?php
		b4u_section_head(
			__( 'What is included', 'build4u' ),
			__( 'A system, not a content dump.', 'build4u' ),
			__( 'We set the profile foundations, agree the themes, then run a calendar you approve. Everything is scheduled through our own queue.', 'build4u' ),
			'h2',
			'left',
			'smo-included-title'
		);
		?>
		<div class="card-grid card-grid--3">
			<article class="card" data-reveal>
				<span class="card__icon"><?php echo b4u_icon( 'grid' ); ?></span>
				<h3 class="card__title"><?php esc_html_e( 'Profile foundations', 'build4u' ); ?></h3>
				<p class="card__body"><?php esc_html_e( 'Bio, categories, links, cover assets and contact buttons consistent across platforms — and consistent with your website.', 'build4u' ); ?></p>
			</article>
			<article class="card" data-reveal data-reveal-delay="1">
				<span class="card__icon"><?php echo b4u_icon( 'calendar' ); ?></span>
				<h3 class="card__title"><?php esc_html_e( 'Monthly content plan', 'build4u' ); ?></h3>
				<p class="card__body"><?php esc_html_e( 'Teach, show, prove, ask — a balance that builds trust rather than a feed of offers.', 'build4u' ); ?></p>
			</article>
			<article class="card" data-reveal data-reveal-delay="2">
				<span class="card__icon"><?php echo b4u_icon( 'clock' ); ?></span>
				<h3 class="card__title"><?php esc_html_e( 'Assisted scheduling', 'build4u' ); ?></h3>
				<p class="card__body"><?php esc_html_e( 'You approve in a review queue; the queue publishes. If you are travelling, the calendar still runs.', 'build4u' ); ?></p>
			</article>
			<article class="card" data-reveal>
				<span class="card__icon"><?php echo b4u_icon( 'message' ); ?></span>
				<h3 class="card__title"><?php esc_html_e( 'Reply guidance', 'build4u' ); ?></h3>
				<p class="card__body"><?php esc_html_e( 'Saved responses and routing so a DM or comment becomes a CRM lead instead of a forgotten notification.', 'build4u' ); ?></p>
			</article>
			<article class="card" data-reveal data-reveal-delay="1">
				<span class="card__icon"><?php echo b4u_icon( 'chart' ); ?></span>
				<h3 class="card__title"><?php esc_html_e( 'Reporting that connects', 'build4u' ); ?></h3>
				<p class="card__body"><?php esc_html_e( 'Reach and engagement beside website enquiries from social, so you can see whether the work produced conversations.', 'build4u' ); ?></p>
			</article>
			<article class="card" data-reveal data-reveal-delay="2">
				<span class="card__icon"><?php echo b4u_icon( 'shield' ); ?></span>
				<h3 class="card__title"><?php esc_html_e( 'Clear anti-practice', 'build4u' ); ?></h3>
				<p class="card__body"><?php esc_html_e( 'No bought followers, no engagement pods, no automated DMs pretending to be a person. Ever.', 'build4u' ); ?></p>
			</article>
		</div>
	</div>
</section>

<section class="section">
	<div class="container">
		<div class="approval-flow">
			<div class="approval-flow__copy">
				<h2><?php esc_html_e( 'How approval actually works', 'build4u' ); ?></h2>
				<p class="muted"><?php esc_html_e( 'Automation is only useful when a human stays in charge of what gets said. This is the loop we run every month.', 'build4u' ); ?></p>
			</div>
			<ol class="approval-flow__steps">
				<li><span>01</span><div><strong><?php esc_html_e( 'Plan', 'build4u' ); ?></strong><p><?php esc_html_e( 'Content themes and dates proposed against what customers ask.', 'build4u' ); ?></p></div></li>
				<li><span>02</span><div><strong><?php esc_html_e( 'Draft', 'build4u' ); ?></strong><p><?php esc_html_e( 'Copy, visuals and links prepared for your review.', 'build4u' ); ?></p></div></li>
				<li><span>03</span><div><strong><?php esc_html_e( 'Approve', 'build4u' ); ?></strong><p><?php esc_html_e( 'You edit or approve; nothing publishes without that step.', 'build4u' ); ?></p></div></li>
				<li><span>04</span><div><strong><?php esc_html_e( 'Publish & measure', 'build4u' ); ?></strong><p><?php esc_html_e( 'The queue posts on schedule and the report ties back to enquiries.', 'build4u' ); ?></p></div></li>
			</ol>
		</div>
	</div>
</section>

<section class="section section--tight">
	<div class="container container--narrow">
		<?php b4u_faq( b4u_faqs( 'smo4u' ), __( 'Social media questions', 'build4u' ), 'smo-faq-title' ); ?>
	</div>
</section>

<?php b4u_related_services( 'smo4u' ); ?>
<?php
b4u_cta_band( array(
	'title' => __( 'Is your last post older than your last invoice?', 'build4u' ),
	'lead'  => __( 'We will build a four-week calendar around questions your customers already ask, and set up an approval flow that survives a busy month.', 'build4u' ),
	'primary' => array( 'label' => __( 'Plan my content', 'build4u' ), 'url' => b4u_page_url( 'contact' ) ),
) );

get_footer();
