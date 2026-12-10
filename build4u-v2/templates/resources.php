<?php

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main-content" class="resources-page">
<?php
b4v2_page_hero(
	'BUILD4U RESOURCES',
	'Practical ideas for',
	'your next digital move.',
	'Use these prompts to review your website, CRM connection, search strategy and marketing workflows—before you add another tool.',
	array(
		'label' => 'FIELD NOTES',
		'title' => 'Useful before you buy.',
		'copy'  => 'Start with the customer journey and business question. Choose technology after.',
		'steps' => array( 'Review the experience', 'Find the workflow gap', 'Choose a measurable next step' ),
	)
);
?>
	<section class="section resource-checklist-section"><div class="container resource-checklist-grid"><div data-reveal><p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>FREE DIGITAL PRESENCE CHECK</p><h2>How many of the basics are <span>already working?</span></h2><p>Mark the items that are in place. Your score is calculated in your browser and is not sent to Build4U.</p><div class="checklist-score" aria-live="polite"><span class="checklist-score__number" data-checklist-count>0</span><span>of 10 in place</span><div class="checklist-score__bar"><span data-checklist-progress></span></div></div><a class="button button--primary" href="<?php echo esc_url( b4v2_page_url( 'contact' ) ); ?>">Talk through the gaps <span class="button__icon"><?php echo b4v2_icon( 'arrow' ); ?></span></a></div><div class="resource-checklist" data-reveal>
			<?php
			$checklist = array(
				'Your homepage clearly says what you do and who you help.',
				'Your main service pages answer real customer questions.',
				'Your website is easy to use on a phone.',
				'Your phone, email or enquiry action is easy to find.',
				'Website enquiries reach a monitored inbox or CRM owner.',
				'Your forms explain why personal details are requested.',
				'Your business details are consistent across local listings.',
				'Your organic content is based on customer search intent.',
				'Your team reviews social content before it is published.',
				'Your analytics measure useful actions, not only visits.',
			);
			foreach ( $checklist as $index => $item ) :
				?>
				<label class="checklist-item"><input type="checkbox" data-checklist-item><span class="checklist-item__check"><?php echo b4v2_icon( 'check' ); ?></span><span><?php echo esc_html( $item ); ?></span><small><?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?></small></label>
			<?php endforeach; ?>
		</div></div></section>
	<section class="section resource-guides-section"><div class="container"><?php b4v2_section_heading( 'GUIDES FROM THE BUILD4U TEAM', 'Useful answers, built around real search intent.', 'New articles can be added from WordPress Posts. The theme will display them here as they are published.', '' ); ?>
		<?php
		$resource_query = new WP_Query(
			array(
				'post_type'           => 'post',
				'post_status'         => 'publish',
				'posts_per_page'      => 3,
				'ignore_sticky_posts' => true,
			)
		);
		?>
		<?php if ( $resource_query->have_posts() ) : ?><div class="resource-post-grid"><?php while ( $resource_query->have_posts() ) : $resource_query->the_post(); ?><?php get_template_part( 'template-parts/content' ); ?><?php endwhile; ?></div><?php wp_reset_postdata(); ?><?php else : ?><div class="guide-topic-grid"><article data-reveal><span>01 / WEBSITE DEVELOPMENT</span><h3>When does a custom WordPress plugin make sense?</h3><p>Compare maintenance, scope and dependencies before adding a feature bundle you will barely use.</p></article><article data-reveal><span>02 / SEARCH STRATEGY</span><h3>How do you turn search queries into useful pages?</h3><p>Start with intent, check the business fit and write the answer a prospective customer needs.</p></article><article data-reveal><span>03 / CRM INTEGRATION</span><h3>What should happen after a website enquiry?</h3><p>Map the hand-off from consent and source capture to CRM ownership and timely follow-up.</p></article></div><p class="resource-empty-note">These are editorial directions, not published articles or search-volume claims. We will add full guides as they are ready.</p><?php endif; ?>
	</div></section>
	<section class="section resource-note-section"><div class="container resource-note" data-reveal><span><?php echo b4v2_icon( 'search' ); ?></span><div><p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>A NOTE ON SEO</p><h2>Organic visibility takes patient, useful work.</h2><p>Research queries, plan pages and content, fix technical issues and learn from results. There is no one-day SEO trick and no honest guarantee of top rankings in 15 days.</p></div><a class="text-link" href="<?php echo esc_url( b4v2_page_url( 'services/seo4u' ) ); ?>">Read about SEO4U <span aria-hidden="true">→</span></a></div></section>
	<?php b4v2_immersive_sections( 'resources' ); ?>
	<?php b4v2_cta_section( 'FROM CHECKLIST TO CLARITY', 'Want a second set of eyes on your setup?', 'Share what is working and what is not. We will suggest the next question worth answering.', 'Request an assessment' ); ?>
</main>
<?php
get_footer();
