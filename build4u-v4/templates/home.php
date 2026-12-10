<?php

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main-content" class="home-page">
	<section class="home-hero home-hero--cinematic" id="top">
		<div class="home-hero__art" aria-hidden="true">
			<?php b4v4_image( 'home-hero.jpg', '', 'home-hero__img', true, 1672, 941 ); ?>
		</div>
		<div class="home-hero__ambient" aria-hidden="true"><span></span><span></span></div>
		<div class="container home-hero__layout">
			<div class="home-hero__copy" data-reveal>
				<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>BUILD4U · DIGITAL AGENCY · KANPUR, INDIA</p>
				<h1 class="home-hero__title">Websites and growth systems that <span>win you customers.</span></h1>
				<p class="home-hero__description">We help growing businesses get found, look credible and turn interest into enquiries — with Website4U, WhatsApp4U, SEO4U, SMO4U and Marketing4U built around how your business really works.</p>
				<div class="home-hero__actions"><a class="button button--primary" href="<?php echo esc_url( b4v4_page_url( 'contact' ) ); ?>">Start a conversation <span class="button__icon"><?php echo b4v4_icon( 'arrow' ); ?></span></a><a class="button button--quiet" href="<?php echo esc_url( b4v4_page_url( 'case-studies' ) ); ?>">View our work <span class="button__icon"><?php echo b4v4_icon( 'arrow' ); ?></span></a></div>
				<div class="home-hero__meta"><span>Kanpur · Uttar Pradesh</span><i aria-hidden="true"></i><span>Working across India</span><i aria-hidden="true"></i><span>Owned by ASRSBot Technology</span></div>
			</div>
			<div class="home-hero__panel" data-reveal aria-label="What Build4U helps you do">
				<div class="home-hero__panel-card">
					<p class="home-hero__panel-eyebrow">FROM FIRST CLICK TO FOLLOW-UP</p>
					<ul class="home-hero__panel-list">
						<li><span>01</span><div><strong>Get found</strong><small>Search and social that answer real questions</small></div></li>
						<li><span>02</span><div><strong>Look credible</strong><small>A website that makes the next step obvious</small></div></li>
						<li><span>03</span><div><strong>Start conversations</strong><small>WhatsApp and forms your team can act on</small></div></li>
						<li><span>04</span><div><strong>Follow through</strong><small>CRM-connected journeys with context</small></div></li>
					</ul>
					<a class="text-link" href="<?php echo esc_url( b4v4_page_url( 'services' ) ); ?>">Explore all services <span aria-hidden="true">→</span></a>
				</div>
			</div>
		</div>
		<a class="home-hero__scroll" href="#the-connection"><span>Scroll to explore</span><span aria-hidden="true">↓</span></a>
	</section>

	<?php b4v4_marquee(); ?>

	<section class="section home-thesis" id="the-connection">
		<div class="container">
			<div class="home-thesis__intro" data-reveal>
				<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>THE EXPERIENCE IS YOURS</p>
				<h2>One clear path from <span>first click to next step.</span></h2>
				<p>Your website is where the relationship begins. Thoughtful connections behind it help your team respond with context — without sending customers through a jumble of tools. We design the whole journey, then build only the parts that help.</p>
			</div>
		</div>
	</section>

	<section class="section home-services-section" id="services">
		<div class="container">
			<?php b4v4_section_heading( 'WHAT WE DO', 'Five services. One joined-up plan.', 'Start with the part of the customer journey that needs attention. Add another service only when it makes the whole experience work better.', '' ); ?>
			<div class="home-service-list">
				<?php foreach ( array_values( b4v4_services() ) as $index => $service ) : ?>
					<a class="home-service-line" href="<?php echo esc_url( b4v4_page_url( $service['slug'] ) ); ?>" data-reveal>
						<span class="home-service-line__index">0<?php echo esc_html( (string) ( $index + 1 ) ); ?></span>
						<span class="home-service-line__thumb"><?php b4v4_image( $service['image'], $service['image_alt'], 'home-service-line__img', false, 1536, 1024 ); ?></span>
						<span class="home-service-line__copy"><span class="home-service-line__category"><?php echo esc_html( $service['category'] ); ?></span><strong><?php echo esc_html( $service['name'] ); ?></strong><small><?php echo esc_html( $service['description'] ); ?></small></span>
						<span class="home-service-line__arrow" aria-hidden="true">↗</span>
					</a>
				<?php endforeach; ?>
			</div>
			<p class="home-services__note">A project can begin with one practical improvement. There is no required bundle.</p>
		</div>
	</section>

	<section class="section home-work-section">
		<div class="container">
			<div class="home-work-grid">
				<div data-reveal>
					<?php b4v4_section_heading( 'HOW WE PROVE OUR WORK', 'Evidence over hype.', 'We share client work only when the scope, evidence and permission are clear. No invented results, mystery metrics or guaranteed outcomes.', 'left' ); ?>
					<p class="home-work-copy">A useful project story explains what changed, why it changed and what evidence supports the outcome. Until a client approves publication, we show you our standard — and invite you to define yours.</p>
					<div class="home-work-actions"><a class="button button--primary" href="<?php echo esc_url( b4v4_page_url( 'case-studies' ) ); ?>">See our proof standard <span class="button__icon"><?php echo b4v4_icon( 'arrow' ); ?></span></a><a class="text-link" href="<?php echo esc_url( b4v4_page_url( 'about' ) ); ?>">Meet the studio <span aria-hidden="true">→</span></a></div>
				</div>
				<div class="home-work-panel" data-reveal>
					<div class="home-work-panel__head"><span>BUILD4U STORY STANDARD</span><span>01—04</span></div>
					<div class="home-work-row"><span>01</span><div><b>Challenge</b><small>What was getting in the way?</small></div></div>
					<div class="home-work-row"><span>02</span><div><b>Approach</b><small>What did we change, and why?</small></div></div>
					<div class="home-work-row"><span>03</span><div><b>Evidence</b><small>What can be measured and checked?</small></div></div>
					<div class="home-work-row"><span>04</span><div><b>Approval</b><small>Has the client approved the story?</small></div></div>
					<p class="home-work-panel__foot">NO FABRICATED CLAIMS. NO SURPRISES.</p>
				</div>
			</div>
		</div>
	</section>

	<section class="section home-process-section">
		<div class="container">
			<div class="home-process__intro" data-reveal>
				<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>GOOD WORK STARTS WITH GOOD QUESTIONS</p>
				<h2>A calm, considered way <span>to move from idea to handover.</span></h2>
				<p>We make the decisions visible, keep the scope grounded and leave your team with a system they can own.</p>
			</div>
			<ol class="home-process__track">
				<li data-reveal><span class="home-process__index">01 / LISTEN</span><h3>Understand the real work.</h3><p>Customers, team, tools and the point where things slow down.</p></li>
				<li data-reveal><span class="home-process__index">02 / SHAPE</span><h3>Choose only what helps.</h3><p>Map the simplest useful approach before choosing technology.</p></li>
				<li data-reveal><span class="home-process__index">03 / MAKE</span><h3>Build with care.</h3><p>Design, develop and test around the people who will use it.</p></li>
				<li data-reveal><span class="home-process__index">04 / HAND OVER</span><h3>Keep it yours.</h3><p>Clear access, practical guidance and a documented next step.</p></li>
			</ol>
		</div>
	</section>

	<section class="section image-story image-story--systems">
		<div class="container image-story__layout">
			<div class="image-story__copy" data-reveal>
				<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>CONNECTED SYSTEMS, MADE HUMAN</p>
				<h2>Behind a seamless moment, <span>the right things are connected.</span></h2>
				<p>A useful page, a thoughtful form and a well-owned CRM hand-off can feel like one natural experience to the customer — and one clear workflow to your team.</p>
				<div class="image-story__signals"><span>YOUR BRAND</span><span>YOUR DATA FLOW</span><span>YOUR TEAM IN CONTROL</span></div>
				<a class="text-link" href="<?php echo esc_url( b4v4_page_url( 'solutions' ) ); ?>">See how the pieces connect <span aria-hidden="true">→</span></a>
			</div>
			<figure class="image-story__visual" data-reveal data-tilt>
				<?php b4v4_image( 'home-systems.jpg', 'Conceptual artwork of softly rounded glass forms connected by luminous cyan lines on a deep navy background.', 'image-story__img', false, 1536, 1024 ); ?>
				<figcaption>Conceptual artwork · a connected digital journey</figcaption>
			</figure>
		</div>
	</section>

	<section class="section home-commerce-section">
		<div class="container home-commerce__layout">
			<div class="home-commerce__copy" data-reveal>
				<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>COMMERCE WITHOUT THE DEFAULTS</p>
				<h2>Choose the payment layer <span>your business actually needs.</span></h2>
				<p>A focused payment flow may only need a direct gateway integration. A catalogue, stock, shipping and order operations may call for a full store platform. We start from the requirements — not a favourite tool.</p>
				<a class="text-link" href="<?php echo esc_url( b4v4_page_url( 'services/website4u' ) ); ?>">Explore Website4U <span aria-hidden="true">→</span></a>
			</div>
			<div class="home-commerce__choices" data-reveal aria-label="Choosing between a payment integration and an online store">
				<div class="home-commerce__choice"><span class="home-commerce__choice-index">01</span><div><h3>A payment flow</h3><p>For a clear, focused way to take payment — when the provider and requirements allow it.</p></div><span class="home-commerce__choice-mark" aria-hidden="true">↗</span></div>
				<div class="home-commerce__choice"><span class="home-commerce__choice-index">02</span><div><h3>A full online store</h3><p>For catalogues, inventory, delivery rules and day-to-day order management.</p></div><span class="home-commerce__choice-mark" aria-hidden="true">↗</span></div>
				<p class="home-commerce__note">Provider fees, security requirements and operational ownership are scoped before implementation.</p>
			</div>
		</div>
	</section>

	<section class="section home-search-section">
		<div class="container home-search__layout">
			<div class="home-search__copy" data-reveal>
				<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>SEARCH IS A HUMAN QUESTION</p>
				<h2>Earn visibility by <span>being genuinely useful.</span></h2>
				<p>Search work starts with the words people use and what they need when they use them. We turn that research into pages worth finding, then improve them with evidence over time.</p>
				<a class="text-link" href="<?php echo esc_url( b4v4_page_url( 'services/seo4u' ) ); ?>">Explore research-led SEO <span aria-hidden="true">→</span></a>
			</div>
			<div class="home-search__signal" role="group" aria-label="Research-led path from a customer question to useful follow-up">
				<div class="home-search__query"><span>THE QUESTION</span><strong>“Can I trust this to work for my business?”</strong></div>
				<span class="home-search__beam" aria-hidden="true"><i></i></span>
				<div class="home-search__answer"><span>THE NEXT STEP</span><strong>A clear page. A useful answer. A way forward.</strong></div>
			</div>
		</div>
	</section>

	<section class="section image-story image-story--workflow">
		<div class="container image-story__layout image-story__layout--reverse">
			<figure class="image-story__visual image-story__visual--workspace" data-reveal data-tilt>
				<?php b4v4_image( 'home-workflow.jpg', 'Conceptual artwork of floating glass calendar cards and glowing cyan orbit rings on a deep navy background.', 'image-story__img', false, 1536, 1024 ); ?>
				<figcaption>Conceptual artwork · a considered content workflow</figcaption>
			</figure>
			<div class="image-story__copy" data-reveal>
				<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>HUMAN JUDGEMENT, LESS BUSYWORK</p>
				<h2>Make space for better work, <span>not more chasing.</span></h2>
				<p>Build a social and marketing rhythm your team can keep: plan with intent, approve before publishing and automate only where official platform tools allow it.</p>
				<div class="image-story__signals"><span>PLAN WITH INTENT</span><span>APPROVE BEFORE PUBLISHING</span><span>LEARN FROM REAL SIGNALS</span></div>
				<a class="text-link" href="<?php echo esc_url( b4v4_page_url( 'services/smo4u' ) ); ?>">Explore thoughtful automation <span aria-hidden="true">→</span></a>
			</div>
		</div>
	</section>

	<section class="section home-faq-section">
		<div class="container home-faq-grid">
			<div><?php b4v4_section_heading( 'STRAIGHT ANSWERS', 'Questions worth asking before you build.', 'Clear scope starts with clear expectations.', 'left' ); ?></div>
			<div class="faq-list" data-reveal>
				<details class="faq-item"><summary>Will my website form look like my brand?<span><?php echo b4v4_icon( 'plus' ); ?></span></summary><p>Yes. The form belongs to your website design. CRM delivery happens behind the scenes through a server-side connection configured for your CRM.</p></details>
				<details class="faq-item"><summary>Do you guarantee a first-page SEO ranking?<span><?php echo b4v4_icon( 'plus' ); ?></span></summary><p>No. Search depends on competition, search systems and useful work over time. We offer research, a roadmap and ongoing measurement — not a guaranteed position or date.</p></details>
				<details class="faq-item"><summary>Do I need WooCommerce to take payments?<span><?php echo b4v4_icon( 'plus' ); ?></span></summary><p>Not always. A focused gateway may suit a simple payment need; a store platform makes sense when your catalogue, stock, delivery or order workflow requires it.</p></details>
				<details class="faq-item"><summary>Are all third-party plugins unsafe?<span><?php echo b4v4_icon( 'plus' ); ?></span></summary><p>No. Quality and maintenance vary. We avoid unnecessary dependencies and develop only the features a project needs, with security and ownership considered.</p></details>
			</div>
		</div>
	</section>

	<?php b4v4_cta_band( 'Website enquiry' ); ?>
</main>
<?php
get_footer();
