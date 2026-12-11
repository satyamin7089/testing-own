<?php
/**
 * Shared editorial content: FAQ sets, problem statements, comparison rows and
 * the honest SEO process. Pages and JSON-LD both read from here so copy and
 * schema can never drift apart.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

/**
 * FAQ sets keyed by context.
 *
 * @param string $context Context key.
 * @return array<int,array<string,string>>
 */
function b4u_faqs( $context = 'home' ) {
	$sets = array(
		'home' => array(
			array(
				'q' => 'What exactly does “one partner” mean?',
				'a' => 'It means one team is accountable for the website, WhatsApp, search, social and email — instead of four vendors who each blame the last one. You get one roadmap, one reporting format and one place where enquiries land.',
			),
			array(
				'q' => 'Do you use a page builder or lots of plugins?',
				'a' => 'No. We build custom themes and our own plugins. Features load only on the pages that need them, which keeps the site fast and the attack surface small. If your current site runs 17 plugins to do three jobs, that is usually the real reason it feels slow.',
			),
			array(
				'q' => 'Will visitors see a CRM interface on our website?',
				'a' => 'Never. Forms, WhatsApp buttons and call links are built in the website’s own design. They post to our CRM API behind the scenes. There is no CRM login page, no embedded CRM form, no “powered by” badge.',
			),
			array(
				'q' => 'How long before SEO shows results?',
				'a' => 'Expect meaningful movement in 3–6 months and compounding results from 6–12 months. Anyone promising page one in fifteen days is guessing or buying traffic. We map queries, fix technical issues and publish consistently, then measure monthly.',
			),
			array(
				'q' => 'What does it cost?',
				'a' => 'Every engagement is quoted after we understand the scope, because page count, integrations, content and platform access vary widely. We separate one-time build costs from recurring work and identify third-party charges (hosting, WhatsApp conversation fees, gateway fees) separately.',
			),
			array(
				'q' => 'We already have a website. Do we have to start again?',
				'a' => 'Not always. We audit what exists first: speed, plugin load, lead capture, structure and analytics. Sometimes the right answer is a targeted rebuild of the pages that convert, keeping what works.',
			),
		),
		'services' => array(
			array(
				'q' => 'Can we start with just one service?',
				'a' => 'Yes. Most clients start with Website4U or SEO4U and add services when the first one is producing enquiries. The systems are designed to connect later without rebuilding.',
			),
			array(
				'q' => 'Who owns the website, content and accounts?',
				'a' => 'You do. Domains, hosting, analytics, WhatsApp Business accounts and content stay in your name or your organisation’s name. We work inside your accounts, not around them.',
			),
			array(
				'q' => 'How is work reported?',
				'a' => 'A monthly summary in plain language: what changed, what it produced, what is next. Website enquiries appear on the lead record with their source page and campaign so the numbers connect to actual conversations.',
			),
		),
		'website4u' => array(
			array(
				'q' => 'Will the site work on a cheap Android phone on 4G?',
				'a' => 'That is the design target, not an afterthought. We budget for a sub-2-second LCP on 4G, compress images to WebP/AVIF, reserve space for every element to avoid layout shift, and keep the JavaScript under 90 KB gzipped.',
			),
			array(
				'q' => 'Can our team edit content after launch?',
				'a' => 'Yes. Pages are built with native WordPress blocks and reusable patterns, so headings, text, images and FAQs are editable without touching code. Structure that affects layout stays protected.',
			),
			array(
				'q' => 'Do you build e-commerce?',
				'a' => 'Yes, including catalogues and payments. If you need a catalogue plus one payment link, we will not install a full cart engine for that. If you genuinely need inventory, variants, shipping and tax rules, we will tell you when WooCommerce is the honest choice.',
			),
			array(
				'q' => 'What happens to our old URLs?',
				'a' => 'We map them. Existing pages keep their addresses where possible, and anything that moves gets a 301 redirect, with the sitemap resubmitted after launch.',
			),
		),
		'whatsapp4u' => array(
			array(
				'q' => 'Do we need a new phone number?',
				'a' => 'No. Your existing business number can be onboarded to the WhatsApp Business Platform, or we can use a second number dedicated to enquiries. Verification is done in your business name.',
			),
			array(
				'q' => 'What are conversation charges?',
				'a' => 'Meta bills conversation-based charges directly, depending on category and volume. Those charges are billed separately by Meta — we quote setup and automation, not platform fees we do not control.',
			),
			array(
				'q' => 'Can we send bulk promotional messages?',
				'a' => 'Only to people who opted in, using approved templates, within Meta’s policy. We will not help build a list that was scraped or bought — the number gets restricted and your customers lose trust.',
			),
			array(
				'q' => 'Where do conversations live?',
				'a' => 'In a shared inbox connected to the CRM, so each conversation is attached to the lead record and visible to whoever follows up next. Nothing depends on one person’s phone.',
			),
		),
		'seo4u' => array(
			array(
				'q' => 'Do you guarantee first-page rankings?',
				'a' => 'No, and you should be cautious with anyone who does. Search results depend on competition, search-system changes and the usefulness of the page. We commit to research, sound implementation and honest monthly measurement.',
			),
			array(
				'q' => 'What does the first month look like?',
				'a' => 'Research and diagnosis: your current rankings, competitor visibility, technical blockers, and the queries your buyers actually use. Then a prioritised plan — usually technical fixes first, because content published onto a broken foundation rarely ranks.',
			),
			array(
				'q' => 'Do you write the content?',
				'a' => 'Yes, where research shows a page is needed. We plan it against a query, write it with your team’s actual expertise, and link it internally. We do not publish filler to hit a posting quota.',
			),
			array(
				'q' => 'Is local SEO included?',
				'a' => 'For businesses serving a city or region, yes: locality pages, consistent name-address-phone details, local business schema and Google Business Profile guidance.',
			),
		),
		'smo4u' => array(
			array(
				'q' => 'Do you use bots or buy followers?',
				'a' => 'No. Purchased followers and automated engagement damage reach and mislead you about demand. Automation here means assisted scheduling, approval flows and reporting — a human still decides what gets published.',
			),
			array(
				'q' => 'Which platforms do you cover?',
				'a' => 'Instagram, Facebook, LinkedIn, YouTube Shorts and Google Business posts, chosen by where your buyers actually are rather than by covering everything badly.',
			),
			array(
				'q' => 'Who approves content?',
				'a' => 'You do. Posts go into a review queue with a calendar view; you approve or edit, then the queue publishes on schedule. If you get busy, publishing continues.',
			),
		),
		'marketing4u' => array(
			array(
				'q' => 'Where does the email list come from?',
				'a' => 'From your own website, enquiries, events and customers — collected with explicit consent and a record of when and how consent was given. Imported or purchased lists are not something we will send to.',
			),
			array(
				'q' => 'Will emails land in the inbox or in spam?',
				'a' => 'Deliverability comes from domain authentication (SPF, DKIM, DMARC), a clean list and relevant content. We set the authentication up and monitor bounce and complaint rates. No tool can guarantee inbox placement, and we will not claim to.',
			),
			array(
				'q' => 'Can we see campaign activity on the lead record?',
				'a' => 'Yes. Opens, clicks and replies sync to the CRM, so a salesperson can see what a prospect read before the call instead of asking them to repeat themselves.',
			),
		),
		'crm' => array(
			array(
				'q' => 'Which CRM do you connect to?',
				'a' => 'We integrate with the CRM you already use when it has an API, and we can run a dedicated pipeline for you when it does not. The integration is a REST connection with token authentication — not an embedded vendor form.',
			),
			array(
				'q' => 'What happens if the CRM is down?',
				'a' => 'The lead is written to a local queue with exponential-backoff retry. The visitor still sees a normal success message, and the lead replays automatically. The admin screen shows connection status and any failed payloads, with a manual replay button.',
			),
			array(
				'q' => 'What data is sent?',
				'a' => 'Name, company, email, phone, website, service interest, requirement, preferred contact method, page URL, referrer, UTM parameters, click ID, timestamp and consent state. Nothing more, and nothing you have not agreed to in the privacy policy.',
			),
			array(
				'q' => 'Can we see which page produced a lead?',
				'a' => 'Yes. Every submission carries its source page, referrer and campaign parameters, so reporting can answer “which page earns enquiries?” instead of only “how many forms were submitted?”',
			),
		),
		'pricing' => array(
			array(
				'q' => 'Why are there no fixed prices on this page?',
				'a' => 'Because a number without scope hides the assumptions. Page count, integrations, content volume, automation complexity and platform access all change the work. We quote after a short call, and the proposal separates one-time and recurring costs.',
			),
			array(
				'q' => 'What is billed by third parties?',
				'a' => 'Domain and hosting, WhatsApp conversation charges from Meta, email-sending infrastructure, payment gateway fees and any paid ads. These are always identified separately so you can see what you are buying from whom.',
			),
			array(
				'q' => 'Is there a lock-in?',
				'a' => 'No long lock-in. Care plans and retainers run monthly and can be stopped with notice. You keep the site, the content, the accounts and the CRM data.',
			),
			array(
				'q' => 'Do you take on small projects?',
				'a' => 'Yes — a single landing page or a speed-and-lead-capture fix is a legitimate starting point. We will say so if the scope is too small to be worth your money.',
			),
		),
		'about' => array(
			array(
				'q' => 'Who is behind Build4U?',
				'a' => 'Build4U.in is owned and operated by ASRSBot Technology, based in Kanpur, Uttar Pradesh. We work with SMEs, manufacturers, exporters, professional firms and local businesses across India.',
			),
			array(
				'q' => 'Do you work with businesses outside Kanpur?',
				'a' => 'Yes. Most work happens remotely over calls, WhatsApp and screen shares. For local clients we are happy to meet in person.',
			),
			array(
				'q' => 'How big is the team?',
				'a' => 'Small on purpose. The people who scope your work are the people who build it, which is why we can commit to a fixed set of deliverables and a named contact.',
			),
		),
	);

	$sets = apply_filters( 'b4u_faq_sets', $sets );

	return $sets[ $context ] ?? $sets['home'];
}

/**
 * The ten problem statements, in the customer's own voice.
 *
 * @return array<int,array<string,string>>
 */
function b4u_problem_statements() {
	return array(
		array( 'quote' => 'Your site is slow — but the problem isn’t your hosting. It’s 17 plugins, each loading 20 features you never use.', 'tag' => 'Speed' ),
		array( 'quote' => 'One vulnerability in one plugin can expose your customers’ data. Most SME sites run 10–25 plugins. That’s 10–25 doors.', 'tag' => 'Security' ),
		array( 'quote' => 'You wanted a payment gateway. You were told you need WooCommerce — a full e-commerce engine — just to take one payment.', 'tag' => 'Payments' ),
		array( 'quote' => 'You’re paying a page-builder licence forever, just to move a paragraph.', 'tag' => 'Lock-in' ),
		array( 'quote' => 'Your “all-in-one” plugin has 20 features. You use 3. The other 17 still load on every single page.', 'tag' => 'Bloat' ),
		array( 'quote' => 'Plugin updates break layouts and nobody is watching. You find out when a form silently stops sending leads.', 'tag' => 'Reliability' ),
		array( 'quote' => 'Your leads live in three places — inbox, WhatsApp, spreadsheet — so follow-up depends on someone remembering.', 'tag' => 'Follow-up' ),
		array( 'quote' => 'You were promised page one in 15 days. Three months later the traffic is the same and the invoice is paid.', 'tag' => 'SEO' ),
		array( 'quote' => 'You post on four platforms manually, so posting stops the week you get busy.', 'tag' => 'Consistency' ),
		array( 'quote' => 'Every vendor hands you off to another vendor, and nobody owns the result.', 'tag' => 'Accountability' ),
	);
}

/**
 * Problem → cost → solution → benefit table.
 *
 * @return array<int,array<string,string>>
 */
function b4u_comparison_rows() {
	return array(
		array(
			'problem'  => '17 plugins installed, 3 actually used',
			'cost'     => 'Slow pages, visitors leave before reading',
			'solution' => 'Custom lightweight modules with only those 3 features',
			'benefit'  => 'Faster load, more enquiries per visit',
		),
		array(
			'problem'  => 'One vulnerable plugin in the stack',
			'cost'     => 'Data breach risk, lost customer trust',
			'solution' => 'Audited first-party code and a minimal attack surface',
			'benefit'  => 'Lower risk, fewer emergency patches',
		),
		array(
			'problem'  => 'WooCommerce installed for one payment button',
			'cost'     => 'Heavy cart engine, plugin sprawl, slow checkout',
			'solution' => 'Direct gateway integration (Razorpay, PayU, Stripe, Cashfree)',
			'benefit'  => 'A light, fast checkout for exactly what you sell',
		),
		array(
			'problem'  => 'Leads scattered across inbox, WhatsApp and DMs',
			'cost'     => 'Lost enquiries and slow, uneven follow-up',
			'solution' => 'CRM-connected forms with source and campaign attribution',
			'benefit'  => 'Faster response and a higher close rate',
		),
		array(
			'problem'  => 'A CRM-branded form looks foreign on your site',
			'cost'     => 'Drop-off at the exact moment of conversion',
			'solution' => 'Site-styled forms posting to the CRM API, invisibly',
			'benefit'  => 'Brand consistency and better completion',
		),
		array(
			'problem'  => '“Page 1 in 15 days” promises',
			'cost'     => 'Wasted budget and churn when nothing changes',
			'solution' => 'Research-based SEO with honest, monthly timelines',
			'benefit'  => 'Compounding organic traffic you can attribute',
		),
		array(
			'problem'  => 'Manual daily posting across platforms',
			'cost'     => 'Inconsistent presence and lapsed profiles',
			'solution' => 'Assisted scheduling with human approval',
			'benefit'  => 'Consistency with less effort',
		),
		array(
			'problem'  => 'Plugin updates silently break forms',
			'cost'     => 'Leads lost without anyone noticing',
			'solution' => 'Maintained custom stack plus delivery monitoring',
			'benefit'  => 'Fewer surprises and a reliable pipeline',
		),
	);
}

/**
 * Five honest SEO stages.
 *
 * @return array<int,array<string,string>>
 */
function b4u_seo_stages() {
	return array(
		array(
			'number' => '01',
			'title'  => 'Research',
			'copy'   => 'Your audience, competitors, current rankings and how buyers actually search — including the words they use that are not your internal product names.',
			'output' => 'A findings document, not a slide deck of promises.',
		),
		array(
			'number' => '02',
			'title'  => 'Query mapping',
			'copy'   => 'The exact searches worth appearing for, grouped by intent: ready to buy, comparing, researching, or looking for a local provider.',
			'output' => 'A query map tied to one page per intent.',
		),
		array(
			'number' => '03',
			'title'  => 'Content & technical build',
			'copy'   => 'Pages, structure, internal links, page speed and schema. Fixing what blocks indexing before adding more pages.',
			'output' => 'Pages built to answer a specific search.',
		),
		array(
			'number' => '04',
			'title'  => 'Publishing cadence',
			'copy'   => 'A planned rhythm your team can sustain, with the expertise only you have — not filler produced to hit a quota.',
			'output' => 'A calendar with named owners.',
		),
		array(
			'number' => '05',
			'title'  => 'Measure & compound',
			'copy'   => 'Impressions, rankings, click-through and enquiries reviewed monthly, then the plan is refined. What worked gets more of the budget.',
			'output' => 'A monthly report in plain language.',
		),
	);
}

/**
 * Blog outlines shipped as editorial documentation + draft posts.
 *
 * @return array<int,array<string,mixed>>
 */
function b4u_blog_outlines() {
	return array(
		array(
			'title'    => 'Why is my WordPress site slow? A diagnostic order that saves money',
			'keyword'  => 'why is my WordPress site slow',
			'intent'   => 'Problem research',
			'words'    => 1100,
			'parent'   => 'website4u',
			'sections' => array( 'The five usual causes, ranked by frequency', 'How to measure before you change hosting', 'What plugin count actually tells you', 'A 30-minute diagnostic you can run today', 'When to rebuild instead of patch' ),
		),
		array(
			'title'    => 'How many plugins should a WordPress site have?',
			'keyword'  => 'how many plugins should a WordPress site have',
			'intent'   => 'Problem research',
			'words'    => 950,
			'parent'   => 'custom-development',
			'sections' => array( 'Plugin count is the wrong metric', 'What each plugin really costs per page', 'The three jobs most SME plugins do', 'Replacing plugins with theme modules', 'A decision checklist before installing anything' ),
		),
		array(
			'title'    => 'Payment gateway without WooCommerce: when it is the right call',
			'keyword'  => 'payment gateway without WooCommerce',
			'intent'   => 'Commercial investigation',
			'words'    => 1200,
			'parent'   => 'custom-development',
			'sections' => array( 'What you actually need to take one payment', 'Where WooCommerce earns its weight', 'Direct Razorpay / PayU / Stripe / Cashfree integration', 'PCI scope in plain language', 'Migration path if you outgrow it' ),
		),
		array(
			'title'    => 'Connect website forms to your CRM automatically (without embedding a vendor form)',
			'keyword'  => 'connect website forms to CRM automatically',
			'intent'   => 'Solution research',
			'words'    => 1000,
			'parent'   => 'crm',
			'sections' => array( 'Why embedded CRM forms lose conversions', 'A REST lead endpoint with attribution', 'Queue and retry so an outage loses nothing', 'The field map that makes reporting work', 'Testing it before launch' ),
		),
		array(
			'title'    => 'Why SEO takes months: an honest timeline for Indian SMEs',
			'keyword'  => 'why SEO takes time',
			'intent'   => 'Problem research',
			'words'    => 1100,
			'parent'   => 'seo4u',
			'sections' => array( 'What happens in month one', 'The three-to-six month reality', 'Why compounding beats spikes', 'What can move faster (and what cannot)', 'How to judge an SEO report' ),
		),
		array(
			'title'    => 'Local SEO for manufacturers and exporters in Uttar Pradesh',
			'keyword'  => 'local SEO for manufacturers',
			'intent'   => 'Local commercial',
			'words'    => 1200,
			'parent'   => 'seo4u',
			'sections' => array( 'Why product catalogues rank badly', 'Locality pages without doorway spam', 'Consistent NAP across directories', 'Google Business Profile for B2B', 'Measuring enquiries, not clicks' ),
		),
		array(
			'title'    => 'WhatsApp Business API for small businesses: what setup really involves',
			'keyword'  => 'WhatsApp Business API integration India',
			'intent'   => 'Commercial investigation',
			'words'    => 1150,
			'parent'   => 'whatsapp4u',
			'sections' => array( 'Business app vs Business Platform', 'Verification and template approval', 'Conversation pricing explained', 'Automation that does not annoy people', 'Where conversations live afterwards' ),
		),
		array(
			'title'    => 'Email marketing for SMEs: consent, segments and sequences that do not spam',
			'keyword'  => 'email marketing for SMEs',
			'intent'   => 'Commercial investigation',
			'words'    => 1000,
			'parent'   => 'marketing4u',
			'sections' => array( 'Building a list you are allowed to email', 'SPF, DKIM and DMARC without the jargon', 'Three sequences worth writing first', 'Measuring replies, not just opens', 'CRM sync and the single customer view' ),
		),
	);
}

/**
 * Twelve-week editorial calendar.
 *
 * @return array<int,array<string,string>>
 */
function b4u_editorial_calendar() {
	return array(
		array( 'week' => '1', 'topic' => 'Why is my WordPress site slow?', 'intent' => 'Problem', 'format' => 'Long guide', 'words' => '1,100', 'links' => 'Website4U + plugin security post' ),
		array( 'week' => '2', 'topic' => 'How many plugins should a WordPress site have?', 'intent' => 'Problem', 'format' => 'Guide + checklist', 'words' => '950', 'links' => 'Custom Development + week 1' ),
		array( 'week' => '3', 'topic' => 'Payment gateway without WooCommerce', 'intent' => 'Commercial', 'format' => 'Comparison', 'words' => '1,200', 'links' => 'Custom Development + week 2' ),
		array( 'week' => '4', 'topic' => 'Connect website forms to your CRM', 'intent' => 'Solution', 'format' => 'Explainer + diagram', 'words' => '1,000', 'links' => 'CRM & Integrations + week 3' ),
		array( 'week' => '5', 'topic' => 'Why SEO takes months', 'intent' => 'Problem', 'format' => 'Essay', 'words' => '1,100', 'links' => 'SEO4U + week 1' ),
		array( 'week' => '6', 'topic' => 'Local SEO for manufacturers', 'intent' => 'Local', 'format' => 'Long guide', 'words' => '1,200', 'links' => 'SEO4U + case studies' ),
		array( 'week' => '7', 'topic' => 'WhatsApp Business API setup', 'intent' => 'Commercial', 'format' => 'Explainer', 'words' => '1,150', 'links' => 'WhatsApp4U + week 4' ),
		array( 'week' => '8', 'topic' => 'Email marketing for SMEs', 'intent' => 'Commercial', 'format' => 'Guide', 'words' => '1,000', 'links' => 'Marketing4U + week 7' ),
		array( 'week' => '9', 'topic' => 'Website development cost in India: what changes the price', 'intent' => 'Commercial', 'format' => 'Breakdown', 'words' => '1,100', 'links' => 'Pricing + Website4U' ),
		array( 'week' => '10', 'topic' => 'B2B lead generation website structure', 'intent' => 'Solution', 'format' => 'Framework', 'words' => '1,200', 'links' => 'Website4U + CRM page' ),
		array( 'week' => '11', 'topic' => 'Social media automation without bots', 'intent' => 'Solution', 'format' => 'Guide', 'words' => '950', 'links' => 'SMO4U + week 8' ),
		array( 'week' => '12', 'topic' => 'SEO report: the five numbers that matter', 'intent' => 'Trust', 'format' => 'Checklist', 'words' => '900', 'links' => 'SEO4U + week 5' ),
	);
}
