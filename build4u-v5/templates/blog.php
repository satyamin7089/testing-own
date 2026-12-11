<?php
/**
 * Template Name: Blog Index
 *
 * Journal index with the post loop and editorial standards.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<div class="page">
<section class="page-hero" aria-labelledby="page-title">
	<div class="container">
		<nav class="breadcrumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a><span class="breadcrumbs__sep" aria-hidden="true">/</span><span aria-current="page">Journal</span></nav>
		<div class="page-hero__grid page-hero__grid--split">
			<div class="page-hero__copy">
				<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>Journal</p>
				<h1 class="page-hero__title" id="page-title">Notes on speed, search and follow-up.</h1>
				<p class="page-hero__lead">Practical writing for business owners: why sites get slow, what a plugin really costs, how SEO timelines actually work, and where enquiries disappear. No filler, no posting quota.</p>
				<div class="btn-row"><a class="btn btn--primary" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>">Talk to us<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a><a class="btn btn--secondary" href="<?php echo esc_url( b4u_page_url( 'services' ) ); ?>">Read the services</a></div>
				
			</div>
			<aside class="page-hero__aside"><div class="hero-facts"><div class="hero-fact"><span class="hero-fact__value">2/mo</span><span class="hero-fact__label">Published, not 20</span></div><div class="hero-fact"><span class="hero-fact__value">0</span><span class="hero-fact__label">AI-generated filler</span></div><div class="hero-fact"><span class="hero-fact__value">1</span><span class="hero-fact__label">Topic per piece</span></div></div></aside>
		</div>
	</div>
</section>

<section class="section section--tight" aria-label="Editorial standards">
	<div class="container">
		<div class="metrics"><div class="metric"><span class="metric__value">2</span><span class="metric__label">Notes published a month</span></div><div class="metric"><span class="metric__value">900</span><span class="metric__label">Words typical length</span></div><div class="metric"><span class="metric__value">0</span><span class="metric__label">Sponsored posts</span></div><div class="metric"><span class="metric__value">100%</span><span class="metric__label">Written from real engagements</span></div></div>
	</div>
</section>

<section class="section" aria-labelledby="latest-title">
	<div class="container">
		<div class="section-head">
			<div>
				<p class="eyebrow">Latest</p>
				<h2 class="section-head__title" id="latest-title">The most recent notes.</h2>
				<p class="section-head__lead">Written after a real engagement, usually because a client asked the question twice.</p>
			</div>
		</div>
		<?php
		$b4u_query = new WP_Query(
			array(
				'post_type'           => 'post',
				'posts_per_page'      => 9,
				'ignore_sticky_posts' => true,
			)
		);

		if ( $b4u_query->have_posts() ) :
			?>
			<div class="post-grid">
				<?php
				while ( $b4u_query->have_posts() ) :
					$b4u_query->the_post();
					get_template_part( 'template-parts/card', 'post' );
				endwhile;
				wp_reset_postdata();
				?>
			</div>
			<?php
			the_posts_pagination(
				array(
					'mid_size' => 1,
					'class'    => 'pagination',
				)
			);
			?>
		<?php else : ?>
			<div class="empty-state">
				<h3>The first notes are being written.</h3>
				<p>In the meantime, the service pages explain how we work in detail — including what we will not do.</p>
				<div class="btn-row">
					<a class="btn btn--primary" href="<?php echo esc_url( b4u_page_url( 'services' ) ); ?>">Explore services</a>
					<a class="btn btn--secondary" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>">Talk to us</a>
				</div>
			</div>
		<?php endif; ?>
	</div>
</section>

<section class="section section--ice" aria-labelledby="topics-title">
	<div class="container">

			<div class="section-head">
				<div>
					<p class="eyebrow">Topics</p>
					<h2 class="section-head__title" id="topics-title">What the journal covers.</h2>
					<p class="section-head__lead">Four themes, all of them from work we were paid to do.</p>
				</div>
				
			</div>
			<div class="card-grid card-grid--2">
			<article class="card card--lift" data-reveal>
				<span class="card__icon"><?php echo b4u_icon( 'gauge' ); ?></span>
				<h3 class="card__title">Speed and weight</h3>
				<p class="card__body">Why a WordPress site reaches four seconds, and the specific changes that bring it back under two.</p>
				
			</article>
			<article class="card card--lift" data-reveal data-reveal-delay="1">
				<span class="card__icon"><?php echo b4u_icon( 'search' ); ?></span>
				<h3 class="card__title">Search, honestly</h3>
				<p class="card__body">What actually moves positions, what does not, and the timelines nobody puts in a proposal.</p>
				
			</article>
			<article class="card card--lift" data-reveal data-reveal-delay="2">
				<span class="card__icon"><?php echo b4u_icon( 'puzzle' ); ?></span>
				<h3 class="card__title">Plugin risk</h3>
				<p class="card__body">The real cost of eleven plugins, and how to decide which one to remove next.</p>
				
			</article>
			<article class="card card--lift" data-reveal data-reveal-delay="3">
				<span class="card__icon"><?php echo b4u_icon( 'message' ); ?></span>
				<h3 class="card__title">Follow-up</h3>
				<p class="card__body">Where enquiries go missing between WhatsApp, the inbox and the CRM.</p>
				
			</article>
			</div>
	</div>
</section>

<section class="section" aria-labelledby="rule-title">
	<div class="container">

			<div class="split split--7-5" data-sticky-split>
				<div class="split__col">
				<div>
					<p class="eyebrow">Editorial rule</p>
					<h2 class="section-head__title" id="rule-title">If we have not done it for a client, we do not write about it.</h2>
					<p class="section-head__lead">No listicles assembled from other blog posts, no AI-written filler, no “10 tips” that could have been written without ever opening a website. Each note starts from a real problem and ends with what we would do differently.</p>
					<ul class="check-list"><li>One topic per note, no padding</li><li>Numbers from real projects, labelled where they are illustrative</li><li>Updated when the advice changes, with a note at the top</li></ul>
					<div class="btn-row"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'work' ) ); ?>">See the work behind it<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div>
				</div>
				</div>
				<div class="split__col">
				<div class="panel-stack">
					<h3 class="panel-stack__title">What you will not find</h3>
					<ul class="panel-list panel-list--limit"><li><strong>Rank guarantees</strong><span>Nobody can promise a position, including us.</span></li><li><strong>Plugin affiliate lists</strong><span>We do not earn commission on what we recommend.</span></li><li><strong>Reposted news</strong><span>If it is not from our own engagements, it is not here.</span></li></ul>
					
				</div>
				</div>
			</div>
	</div>
</section>

<section class="section section--ice" aria-labelledby="rhythm-title">
	<div class="container">

			<div class="section-head">
				<div>
					<p class="eyebrow">Publishing rhythm</p>
					<h2 class="section-head__title" id="rhythm-title">Two notes a month, deliberately.</h2>
					<p class="section-head__lead">Enough to stay useful, not so much that quality drops.</p>
				</div>
				
			</div>
			<ol class="timeline">
				<li class="timeline__item">
					<span class="timeline__marker" aria-hidden="true"></span>
					<div>
						<h3>Week 1 — Draft</h3>
						<p>Written from a live engagement, reviewed internally for accuracy.</p>
					</div>
				</li>
				<li class="timeline__item">
					<span class="timeline__marker" aria-hidden="true"></span>
					<div>
						<h3>Week 2 — Publish</h3>
						<p>One note goes live, linked from the relevant service page.</p>
					</div>
				</li>
				<li class="timeline__item">
					<span class="timeline__marker" aria-hidden="true"></span>
					<div>
						<h3>Week 3 — Revisit</h3>
						<p>Old notes are checked for advice that no longer holds.</p>
					</div>
				</li>
				<li class="timeline__item">
					<span class="timeline__marker" aria-hidden="true"></span>
					<div>
						<h3>Week 4 — Plan</h3>
						<p>The next two topics, chosen from actual client questions.</p>
					</div>
				</li>
			</ol>
	</div>
</section>

<section class="section section--ice" aria-labelledby="faq-title">
	<div class="container">

			<div class="faq-block">
				<div class="faq-block__head">
					<p class="eyebrow">Questions</p>
					<h2 class="faq-block__title" id="faq-title">Journal questions.</h2>
					<p class="section-head__lead">Mostly about whether the advice applies to you.</p>
				</div>
				<div class="faq-list">
				<details class="faq-item">
					<summary>Can I republish a note?</summary>
					<div class="faq-item__body"><p>Yes, with a link back and the author line intact. Ask first if it is for a commercial site.</p></div>
				</details>
				<details class="faq-item">
					<summary>Do you accept guest posts?</summary>
					<div class="faq-item__body"><p>No. The journal exists to explain our work, not to sell links.</p></div>
				</details>
				<details class="faq-item">
					<summary>Will you write about our project?</summary>
					<div class="faq-item__body"><p>Only with written permission, and never with numbers we cannot source.</p></div>
				</details>
				<details class="faq-item">
					<summary>Is there a newsletter?</summary>
					<div class="faq-item__body"><p>Not yet. When there is, it will be one email a month with the two notes and nothing else.</p></div>
				</details>
				<details class="faq-item">
					<summary>Why so few posts?</summary>
					<div class="faq-item__body"><p>Because each one costs a day of a working week, and two good notes beat twenty thin ones.</p></div>
				</details>
				</div>
			</div>
	</div>
</section>


<section class="section section--navy pill-band-section" aria-labelledby="pills-title">
	<span class="band-mesh" aria-hidden="true"></span>
	<div class="container">
			<div class="pill-band">
				<div>
					<p class="eyebrow eyebrow--light"><span class="eyebrow__dot" aria-hidden="true"></span>What we publish</p>
					<h2 id="pills-title">Four kinds of note, and nothing else.</h2>
					<p>If a piece does not fit one of these, it does not get written.</p>
				</div>
				<ul class="pill-row"><li>Performance</li><li>Search</li><li>Integrations</li><li>Follow-up</li><li>Tooling</li><li>Case notes</li><li>Mistakes we made</li></ul>
			</div>
	</div>
</section>

<section class="section section--navy" aria-label="Client quote">
	<div class="container">
		
<blockquote class="quote-block">
	<?php echo b4u_icon( 'quote', 'icon--lg' ); ?>
	<p>The note on plugin counts is the reason we removed nine plugins ourselves before calling anyone.</p>
	<footer><strong>Operations manager</strong><span>Distribution business, Kanpur — 2024</span></footer>
</blockquote>
	</div>
</section>
<section class="closing" aria-labelledby="closing-title">
	<div class="closing__media" aria-hidden="true"><span class="band-mesh" aria-hidden="true"></span></div>
	<div class="container">
		<h2 id="closing-title">Have a question the journal has not answered?</h2>
		<p>Send it. If it is a good one, it becomes a note — and you get the answer first.</p>
		<div class="closing__actions"><a class="btn btn--light" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>">Ask the question<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div>
		<p class="closing__contact">support@build4u.in · +91 700 760 7191</p>
	</div>
</section>

</div>

<?php
get_footer();
