<?php
/**
 * Template Name: Home
 *
 * The homepage. Every section, every word and every diagram is written in this
 * file — no content arrays, no component calls, nothing to hunt for.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<div class="home">
<!-- 01 · Hero ------------------------------------------------------------- -->
<section class="hero" aria-labelledby="hero-title">
	<div class="container">
		<div class="hero__top">
			<p class="label">Digital services studio · Kanpur, India</p>
			<p class="hero__stamp mono">Est. 2019 — 5 disciplines, 1 team</p>
		</div>

		<h1 class="hero__title" id="hero-title">
			Build. Connect.<br>
			Get found.<br>
			<span class="hero__accent">Grow.</span>
		</h1>

		<div class="hero__body">
			<div class="hero__copy">
				<p class="hero__lead">
					Website, WhatsApp, search, social and campaigns — run by one team, measured on one
					report, and wired into a single enquiry record. No plugin stack, no page builder,
					no vendor standing in the gap.
				</p>
				<div class="btn-row">
					<a class="btn btn--primary" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>">Book a 20-minute call<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a>
					<a class="btn btn--secondary" href="<?php echo esc_url( b4u_page_url( 'work' ) ); ?>">See the work<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a>
				</div>
				<ul class="hero__proof">
					<li><span>01</span>Custom themes, no plugins</li>
					<li><span>02</span>One record per enquiry</li>
					<li><span>03</span>Reporting you can read in five minutes</li>
				</ul>
			</div>

			<figure class="board" aria-label="CRM pipeline: four stages, nine live enquiries">
				<div class="board__head">
					<span class="board__live"><i aria-hidden="true"></i>Pipeline · live</span>
					<span class="mono">09 open</span>
				</div>
				<div class="board__art"><svg viewBox="0 0 640 480" role="img" aria-label="CRM pipeline with four stages and nine open enquiries" focusable="false">
						<rect width="640" height="480" fill="#0e1411"/>
						<g stroke="#f4f1e9" stroke-opacity=".06">
							<path d="M0 60h640M0 180h640M0 300h640M0 420h640"/>
						</g>
						<text x="44" y="34" fill="#d9a077" font-size="9" letter-spacing="2.2" font-family="inherit">CRM PIPELINE</text>
						<text x="556" y="34" fill="#8b938a" font-size="9" letter-spacing="1.4" font-family="inherit">LIVE</text>
						<circle cx="546" cy="30" r="3" fill="#b45f2b"/>
							<g>
								<text x="44" y="76" fill="#8b938a" font-size="9" letter-spacing="1.8" font-family="inherit">NEW</text>
								<text x="44" y="102" fill="#f4f1e9" font-size="20" font-family="inherit">04</text>
								<path d="M44 116h124" stroke="#f4f1e9" stroke-opacity=".16"/>
								<rect x="44" y="132" width="124" height="46" fill="none" fill-opacity=".05" stroke="#f4f1e9" stroke-opacity=".18"/>
								<rect x="54" y="144" width="52" height="4" fill="#f4f1e9" fill-opacity=".5"/>
								<rect x="54" y="154" width="76" height="4" fill="#f4f1e9" fill-opacity=".22"/>
								<rect x="54" y="164" width="34" height="4" fill="#d9a077" fill-opacity=".8"/>
								<rect x="44" y="194" width="124" height="46" fill="none" fill-opacity=".05" stroke="#f4f1e9" stroke-opacity=".18"/>
								<rect x="54" y="206" width="52" height="4" fill="#f4f1e9" fill-opacity=".5"/>
								<rect x="54" y="216" width="76" height="4" fill="#f4f1e9" fill-opacity=".22"/>
								<rect x="54" y="226" width="34" height="4" fill="#d9a077" fill-opacity=".8"/>
								<rect x="44" y="256" width="124" height="46" fill="none" fill-opacity=".05" stroke="#f4f1e9" stroke-opacity=".18"/>
								<rect x="54" y="268" width="52" height="4" fill="#f4f1e9" fill-opacity=".5"/>
								<rect x="54" y="278" width="76" height="4" fill="#f4f1e9" fill-opacity=".22"/>
								<rect x="54" y="288" width="34" height="4" fill="#d9a077" fill-opacity=".8"/>
								<rect x="44" y="318" width="124" height="46" fill="none" fill-opacity=".05" stroke="#f4f1e9" stroke-opacity=".18"/>
								<rect x="54" y="330" width="52" height="4" fill="#f4f1e9" fill-opacity=".5"/>
								<rect x="54" y="340" width="76" height="4" fill="#f4f1e9" fill-opacity=".22"/>
								<rect x="54" y="350" width="34" height="4" fill="#d9a077" fill-opacity=".8"/>
							</g>
							<g>
								<text x="192" y="76" fill="#8b938a" font-size="9" letter-spacing="1.8" font-family="inherit">CONTACTED</text>
								<text x="192" y="102" fill="#f4f1e9" font-size="20" font-family="inherit">03</text>
								<path d="M192 116h124" stroke="#f4f1e9" stroke-opacity=".16"/>
								<rect x="192" y="132" width="124" height="46" fill="none" fill-opacity=".05" stroke="#f4f1e9" stroke-opacity=".18"/>
								<rect x="202" y="144" width="52" height="4" fill="#f4f1e9" fill-opacity=".5"/>
								<rect x="202" y="154" width="76" height="4" fill="#f4f1e9" fill-opacity=".22"/>
								<rect x="202" y="164" width="34" height="4" fill="#d9a077" fill-opacity=".8"/>
								<rect x="192" y="194" width="124" height="46" fill="none" fill-opacity=".05" stroke="#f4f1e9" stroke-opacity=".18"/>
								<rect x="202" y="206" width="52" height="4" fill="#f4f1e9" fill-opacity=".5"/>
								<rect x="202" y="216" width="76" height="4" fill="#f4f1e9" fill-opacity=".22"/>
								<rect x="202" y="226" width="34" height="4" fill="#d9a077" fill-opacity=".8"/>
								<rect x="192" y="256" width="124" height="46" fill="none" fill-opacity=".05" stroke="#f4f1e9" stroke-opacity=".18"/>
								<rect x="202" y="268" width="52" height="4" fill="#f4f1e9" fill-opacity=".5"/>
								<rect x="202" y="278" width="76" height="4" fill="#f4f1e9" fill-opacity=".22"/>
								<rect x="202" y="288" width="34" height="4" fill="#d9a077" fill-opacity=".8"/>
							</g>
							<g>
								<text x="340" y="76" fill="#8b938a" font-size="9" letter-spacing="1.8" font-family="inherit">QUOTED</text>
								<text x="340" y="102" fill="#f4f1e9" font-size="20" font-family="inherit">02</text>
								<path d="M340 116h124" stroke="#f4f1e9" stroke-opacity=".16"/>
								<rect x="340" y="132" width="124" height="46" fill="none" fill-opacity=".05" stroke="#f4f1e9" stroke-opacity=".18"/>
								<rect x="350" y="144" width="52" height="4" fill="#f4f1e9" fill-opacity=".5"/>
								<rect x="350" y="154" width="76" height="4" fill="#f4f1e9" fill-opacity=".22"/>
								<rect x="350" y="164" width="34" height="4" fill="#d9a077" fill-opacity=".8"/>
								<rect x="340" y="194" width="124" height="46" fill="none" fill-opacity=".05" stroke="#f4f1e9" stroke-opacity=".18"/>
								<rect x="350" y="206" width="52" height="4" fill="#f4f1e9" fill-opacity=".5"/>
								<rect x="350" y="216" width="76" height="4" fill="#f4f1e9" fill-opacity=".22"/>
								<rect x="350" y="226" width="34" height="4" fill="#d9a077" fill-opacity=".8"/>
							</g>
							<g>
								<text x="488" y="76" fill="#8b938a" font-size="9" letter-spacing="1.8" font-family="inherit">WON</text>
								<text x="488" y="102" fill="#f4f1e9" font-size="20" font-family="inherit">01</text>
								<path d="M488 116h124" stroke="#f4f1e9" stroke-opacity=".16"/>
								<rect x="488" y="132" width="124" height="46" fill="#b45f2b" fill-opacity=".22" stroke="#f4f1e9" stroke-opacity=".18"/>
								<rect x="498" y="144" width="52" height="4" fill="#f4f1e9" fill-opacity=".5"/>
								<rect x="498" y="154" width="76" height="4" fill="#f4f1e9" fill-opacity=".22"/>
								<rect x="498" y="164" width="34" height="4" fill="#d9a077" fill-opacity=".8"/>
							</g>
						<path d="M44 424h552" stroke="#f4f1e9" stroke-opacity=".14"/>
						<text x="44" y="452" fill="#8b938a" font-size="9" letter-spacing="1.6" font-family="inherit">AVG FIRST REPLY 09 MIN · 0 ENQUIRIES LOST</text>
					</svg></div>
				<figcaption class="board__foot">
					<span>Every enquiry, one record</span>
					<span class="mono">Avg reply 09 min</span>
				</figcaption>
				<span class="board__chip board__chip--a" aria-hidden="true">New enquiry · WhatsApp</span>
				<span class="board__chip board__chip--b" aria-hidden="true">Quote sent · ₹74,000</span>
			</figure>
		</div>

		<div class="hero__ticker" aria-hidden="true">
			<span>Website4U</span><span>WhatsApp4U</span><span>SEO4U</span><span>SMO4U</span><span>Marketing4U</span><span>CRM &amp; Integrations</span>
		</div>
	</div>
</section>



<!-- 02 · Services ledger -------------------------------------------------- -->
<section class="section" aria-labelledby="services-title">
	<div class="container">
		<div class="sec-head sec-head--split">
			<div>
				<p class="sec-head__index"><span>01</span>What we run</p>
				<h2 class="sec-head__title" id="services-title">Five disciplines, one accountable team.</h2>
			</div>
			<div class="sec-head__aside">
				<p>Start with one. Add the rest when the first is working. Every service writes into the same record, so nothing is handed between vendors.</p>
				<a class="text-link" href="<?php echo esc_url( b4u_page_url( 'services' ) ); ?>">All services<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a>
			</div>
		</div>

		<div class="row-list">
			<a class="row" href="<?php echo esc_url( b4u_page_url( 'website4u' ) ); ?>">
				<span class="row__index">01</span>
				<div><h3 class="row__title">Website4U</h3><p class="row__body">Custom themes that load in under two seconds on a mid-range Android, with WhatsApp and form capture built in — never bolted on afterwards.</p></div>
				<div class="row__meta"><span>Build</span><span>4–6 weeks</span></div>
				<span class="row__arrow"><?php echo b4u_icon( 'arrow-right', 'icon--sm' ); ?></span>
			</a>
			<a class="row" href="<?php echo esc_url( b4u_page_url( 'whatsapp4u' ) ); ?>">
				<span class="row__index">02</span>
				<div><h3 class="row__title">WhatsApp4U</h3><p class="row__body">One business number, a catalogue, quick replies your team will actually use, and a first-response time you can hold us to.</p></div>
				<div class="row__meta"><span>Channel</span><span>2 weeks</span></div>
				<span class="row__arrow"><?php echo b4u_icon( 'arrow-right', 'icon--sm' ); ?></span>
			</a>
			<a class="row" href="<?php echo esc_url( b4u_page_url( 'seo4u' ) ); ?>">
				<span class="row__index">03</span>
				<div><h3 class="row__title">SEO4U</h3><p class="row__body">Technical fixes first, then pages mapped to the phrases your buyers use. One monthly document: what moved, why, and what is next.</p></div>
				<div class="row__meta"><span>Search</span><span>Monthly</span></div>
				<span class="row__arrow"><?php echo b4u_icon( 'arrow-right', 'icon--sm' ); ?></span>
			</a>
			<a class="row" href="<?php echo esc_url( b4u_page_url( 'smo4u' ) ); ?>">
				<span class="row__index">04</span>
				<div><h3 class="row__title">SMO4U</h3><p class="row__body">A calendar approved once a month, creative built from your own work, and replies handled by someone who knows the answer.</p></div>
				<div class="row__meta"><span>Social</span><span>Monthly</span></div>
				<span class="row__arrow"><?php echo b4u_icon( 'arrow-right', 'icon--sm' ); ?></span>
			</a>
			<a class="row" href="<?php echo esc_url( b4u_page_url( 'marketing4u' ) ); ?>">
				<span class="row__index">05</span>
				<div><h3 class="row__title">Marketing4U</h3><p class="row__body">Email, remarketing and paid search measured against cost per qualified enquiry — with a stop rule agreed before the first rupee.</p></div>
				<div class="row__meta"><span>Demand</span><span>Monthly</span></div>
				<span class="row__arrow"><?php echo b4u_icon( 'arrow-right', 'icon--sm' ); ?></span>
			</a>
			<a class="row" href="<?php echo esc_url( b4u_page_url( 'crm-integrations' ) ); ?>">
				<span class="row__index">06</span>
				<div><h3 class="row__title">CRM &amp; Integrations</h3><p class="row__body">The four systems you already pay for, connected: one enquiry record, one owner, one next action. No new software unless it earns its place.</p></div>
				<div class="row__meta"><span>Systems</span><span>4 weeks</span></div>
				<span class="row__arrow"><?php echo b4u_icon( 'arrow-right', 'icon--sm' ); ?></span>
			</a>
		</div>
	</div>
</section>



<!-- 03 · Position --------------------------------------------------------- -->
<section class="section section--paper" aria-labelledby="position-title">
	<div class="container">
		<div class="split split--7-5" data-sticky-split>
			<div class="split__col">
				<div class="split__body">
					<p class="sec-head__index"><span>02</span>Why us</p>
					<h2 class="sec-head__title" id="position-title">Four vendors is how good work gets lost.</h2>
					<p class="sec-head__lead">
						Each specialist does a competent job, then hands over a gap: the site is beautiful
						but slow, the ads land on a page nobody optimised, the enquiries sit in an inbox
						nobody owns. Nothing is broken and nothing works either.
					</p>
					<p class="sec-head__lead">
						We are the opposite arrangement. One team writes the scope, builds the site, runs the
						channel and reports on the same numbers — so there is nobody to point at but us.
					</p>
					<div class="split__link"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'about' ) ); ?>">How we work<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div>
				</div>
			</div>
			<div class="split__col">
				<div class="panel">
					<p class="panel__title">Standards, written down</p>
					<ul class="panel-list">
						<li><strong>Fixed scope, fixed price</strong><span>Change requests are quoted before anyone starts.</span></li>
						<li><strong>No rank guarantees</strong><span>Auditable work and honest timelines instead.</span></li>
						<li><strong>Real-device QA</strong><span>Reviewed on a mid-range Android on 4G, not a simulator.</span></li>
						<li><strong>No markup</strong><span>Hosting, ad spend and WhatsApp charges at cost.</span></li>
						<li><strong>Clean handover</strong><span>Code, docs and accounts are yours, always.</span></li>
					</ul>
					<p class="note">If any of that is inconvenient for a vendor you are comparing us to, ask them about it.</p>
				</div>
			</div>
		</div>
	</div>
</section>



<section class="section section--ink" aria-labelledby="system-title">
	<span class="grid-veil" aria-hidden="true"></span>
	<div class="container">
			<div class="diagram">
				<div class="diagram__copy">
					<p class="sec-head__index"><span>01</span>One system</p>
					<h2 class="sec-head__title" id="system-title">Everything connected, nothing bolted on.</h2>
					<p class="sec-head__lead">A WhatsApp reply, a form, a call note and a campaign source all end up on the same timeline. That is the whole trick: follow-up stops depending on somebody's memory.</p>
					<ul class="diagram__legend"><li><strong>Capture</strong><span>Site, WhatsApp and campaigns write one enquiry record.</span></li><li><strong>Qualify</strong><span>Service interest, budget band and source travel with it.</span></li><li><strong>Follow up</strong><span>One owner, one next action, visible to the whole team.</span></li><li><strong>Measure</strong><span>Monthly numbers trace back to the same record.</span></li></ul>
				</div>
				<div class="diagram__art"><svg viewBox="0 0 640 540" role="img" aria-label="Five services connected to one lead record" focusable="false">
						<rect width="640" height="540" fill="#0e1411"/>
						<g stroke="#f4f1e9" stroke-opacity=".07">
							<path d="M0 90h640M0 180h640M0 270h640M0 360h640M0 450h640"/>
							<path d="M80 0v540M160 0v540M240 0v540M320 0v540M400 0v540M480 0v540M560 0v540"/>
						</g>
						<g fill="none" stroke="#f4f1e9" stroke-opacity=".2">
							<ellipse cx="320" cy="262" rx="238" ry="206"/>
							<ellipse cx="320" cy="262" rx="170" ry="148" stroke-dasharray="2 7"/>
						</g>
						<g stroke="#b45f2b" stroke-opacity=".55">
							<path d="M320 262 320 70"/><path d="M320 262 538 214"/><path d="M320 262 455 452"/>
							<path d="M320 262 185 452"/><path d="M320 262 102 214"/>
						</g>
						<circle cx="320" cy="262" r="18" fill="none" stroke="#b45f2b" stroke-opacity=".5"/>
						<rect x="290" y="232" width="60" height="60" fill="none" stroke="#d9a077" stroke-opacity=".8"/>
						<text x="320" y="258" text-anchor="middle" fill="#f4f1e9" font-size="11" letter-spacing="2" font-family="inherit">ONE</text>
						<text x="320" y="274" text-anchor="middle" fill="#f4f1e9" font-size="11" letter-spacing="2" font-family="inherit">RECORD</text>
							<g>
								<rect x="316" y="66" width="8" height="8" fill="#b45f2b"/>
								<circle cx="320" cy="70" r="19" fill="none" stroke="#f4f1e9" stroke-opacity=".22"/>
								<text x="320" y="114" text-anchor="middle" fill="#8b938a" font-size="11" letter-spacing="1.4" font-family="inherit">WEBSITE</text>
								<text x="320" y="128" text-anchor="middle" fill="#d9a077" font-size="9" font-family="inherit">01</text>
							</g>
							<g>
								<rect x="534" y="210" width="8" height="8" fill="#b45f2b"/>
								<circle cx="538" cy="214" r="19" fill="none" stroke="#f4f1e9" stroke-opacity=".22"/>
								<text x="538" y="258" text-anchor="middle" fill="#8b938a" font-size="11" letter-spacing="1.4" font-family="inherit">WHATSAPP</text>
								<text x="538" y="272" text-anchor="middle" fill="#d9a077" font-size="9" font-family="inherit">02</text>
							</g>
							<g>
								<rect x="451" y="448" width="8" height="8" fill="#b45f2b"/>
								<circle cx="455" cy="452" r="19" fill="none" stroke="#f4f1e9" stroke-opacity=".22"/>
								<text x="455" y="496" text-anchor="middle" fill="#8b938a" font-size="11" letter-spacing="1.4" font-family="inherit">SEARCH</text>
								<text x="455" y="510" text-anchor="middle" fill="#d9a077" font-size="9" font-family="inherit">03</text>
							</g>
							<g>
								<rect x="181" y="448" width="8" height="8" fill="#b45f2b"/>
								<circle cx="185" cy="452" r="19" fill="none" stroke="#f4f1e9" stroke-opacity=".22"/>
								<text x="185" y="496" text-anchor="middle" fill="#8b938a" font-size="11" letter-spacing="1.4" font-family="inherit">SOCIAL</text>
								<text x="185" y="510" text-anchor="middle" fill="#d9a077" font-size="9" font-family="inherit">04</text>
							</g>
							<g>
								<rect x="98" y="210" width="8" height="8" fill="#b45f2b"/>
								<circle cx="102" cy="214" r="19" fill="none" stroke="#f4f1e9" stroke-opacity=".22"/>
								<text x="102" y="258" text-anchor="middle" fill="#8b938a" font-size="11" letter-spacing="1.4" font-family="inherit">EMAIL</text>
								<text x="102" y="272" text-anchor="middle" fill="#d9a077" font-size="9" font-family="inherit">05</text>
							</g>
						<text x="24" y="516" fill="#8b938a" font-size="9" letter-spacing="2" font-family="inherit">FIG. 01 — THE LOOP</text>
					</svg></div>
			</div>
	</div>
</section>



<section class="section section--tight" aria-label="Build4U in numbers">
	<div class="container">
			<p class="label">Build4U in numbers</p>
			<div class="stat-strip"><div class="stat"><span class="stat__value">1.9s</span><span class="stat__label">Median load, mid-range Android on 4G</span></div><div class="stat"><span class="stat__value">5</span><span class="stat__label">Disciplines in one accountable team</span></div><div class="stat"><span class="stat__value">0</span><span class="stat__label">Page builders or plugin stacks</span></div><div class="stat"><span class="stat__value">2/mo</span><span class="stat__label">Search movement read, with decisions</span></div></div>
	</div>
</section>



<section class="section" aria-labelledby="work-title">
	<div class="container">

			<div class="sec-head">
				<div>
					<p class="sec-head__index"><span>02</span>Selected work</p>
					<h2 class="sec-head__title" id="work-title">Three engagements, described honestly.</h2>
					<p class="sec-head__lead">Enquiry paths rebuilt, sites made fast, quoting rules turned into code — with the numbers the clients were given at the time.</p>
				</div>
				
			</div>
			<div class="case-list">
				<article class="case">
					<div class="case__art"><svg viewBox="0 0 520 380" role="img" aria-label="Enquiry growth over six months" focusable="false">
						<rect width="520" height="380" fill="#0e1411"/>
						<g stroke="#f4f1e9" stroke-opacity=".1">
							<path d="M60 300h400"/><path d="M60 240h400"/><path d="M60 180h400"/><path d="M60 120h400"/><path d="M60 60h400"/>
						</g>
							<rect x="96" y="230" width="34" height="70" fill="#b45f2b" opacity="0.35"/>
							<rect x="156" y="196" width="34" height="104" fill="#b45f2b" opacity="0.46"/>
							<rect x="216" y="160" width="34" height="140" fill="#b45f2b" opacity="0.57"/>
							<rect x="276" y="124" width="34" height="176" fill="#b45f2b" opacity="0.68"/>
							<rect x="336" y="92" width="34" height="208" fill="#b45f2b" opacity="0.79"/>
							<rect x="396" y="64" width="34" height="236" fill="#b45f2b" opacity="0.90"/>
						<path d="M113 210 173 176 233 148 293 122 353 100 413 78" fill="none" stroke="#f4f1e9" stroke-opacity=".55" stroke-width="1.2"/>
						<g fill="#f4f1e9">
							<circle cx="113" cy="210" r="2.6"/><circle cx="173" cy="176" r="2.6"/><circle cx="233" cy="148" r="2.6"/>
							<circle cx="293" cy="122" r="2.6"/><circle cx="353" cy="100" r="2.6"/><circle cx="413" cy="78" r="2.6"/>
						</g>
						<text x="60" y="344" fill="#8b938a" font-size="9" letter-spacing="1.8" font-family="inherit">FIG. 04 — ILLUSTRATIVE SHAPE, NOT A CLIENT RESULT</text>
					</svg></div>
					<div>
						<div class="case__tags"><span class="tag">Website4U</span><span class="tag">SEO4U</span></div>
						<h3 class="case__title">Interiors studio, Lucknow — rebuild plus search foundation</h3>
						<p class="case__body">5.4s on 4G, forty duplicate titles, sixty-two pages nobody maintained. Rebuilt on a custom theme, consolidated to eighteen pages, and the title and internal-link structure rebuilt before writing anything new.</p>
						<ul class="case__results"><li><strong>1.9s</strong><span>LCP, 4G</span></li><li><strong>18</strong><span>Pages from 62</span></li><li><strong>+140%</strong><span>Organic clicks</span></li></ul>
					</div>
				</article>
				<article class="case">
					<div class="case__art"><svg viewBox="0 0 640 300" role="img" aria-label="Enquiry path from advert to follow-up" focusable="false">
						<rect width="640" height="300" fill="#0e1411"/>
						<text x="40" y="56" fill="#f4f1e9" font-size="9" letter-spacing="2.4" font-family="inherit">ONE ENQUIRY PATH</text>
						<text x="40" y="86" fill="#f4f1e9" font-size="16" font-family="inherit">Nothing falls between the steps</text>
							<g>
								<text x="40" y="120" fill="#d9a077" font-size="9" letter-spacing="1.4" font-family="inherit">01</text>
								<rect x="40" y="132" width="96" height="54" fill="none" stroke="#f4f1e9" stroke-opacity=".26"/>
								<text x="52" y="164" fill="#f4f1e9" font-size="11" font-family="inherit">Ad / post</text>
							</g>
							<path d="M136 159h20" stroke="#b45f2b" stroke-opacity=".7"/>
							<path d="M152 155l5 4-5 4" fill="none" stroke="#b45f2b" stroke-opacity=".7"/>
							<g>
								<text x="156" y="120" fill="#d9a077" font-size="9" letter-spacing="1.4" font-family="inherit">02</text>
								<rect x="156" y="132" width="96" height="54" fill="none" stroke="#f4f1e9" stroke-opacity=".26"/>
								<text x="168" y="164" fill="#f4f1e9" font-size="11" font-family="inherit">Landing page</text>
							</g>
							<path d="M252 159h20" stroke="#b45f2b" stroke-opacity=".7"/>
							<path d="M268 155l5 4-5 4" fill="none" stroke="#b45f2b" stroke-opacity=".7"/>
							<g>
								<text x="272" y="120" fill="#d9a077" font-size="9" letter-spacing="1.4" font-family="inherit">03</text>
								<rect x="272" y="132" width="96" height="54" fill="none" stroke="#f4f1e9" stroke-opacity=".26"/>
								<text x="284" y="164" fill="#f4f1e9" font-size="11" font-family="inherit">WhatsApp</text>
							</g>
							<path d="M368 159h20" stroke="#b45f2b" stroke-opacity=".7"/>
							<path d="M384 155l5 4-5 4" fill="none" stroke="#b45f2b" stroke-opacity=".7"/>
							<g>
								<text x="388" y="120" fill="#d9a077" font-size="9" letter-spacing="1.4" font-family="inherit">04</text>
								<rect x="388" y="132" width="96" height="54" fill="none" stroke="#f4f1e9" stroke-opacity=".26"/>
								<text x="400" y="164" fill="#f4f1e9" font-size="11" font-family="inherit">CRM record</text>
							</g>
							<path d="M484 159h20" stroke="#b45f2b" stroke-opacity=".7"/>
							<path d="M500 155l5 4-5 4" fill="none" stroke="#b45f2b" stroke-opacity=".7"/>
							<g>
								<text x="504" y="120" fill="#d9a077" font-size="9" letter-spacing="1.4" font-family="inherit">05</text>
								<rect x="504" y="132" width="96" height="54" fill="none" stroke="#f4f1e9" stroke-opacity=".26"/>
								<text x="516" y="164" fill="#f4f1e9" font-size="11" font-family="inherit">Follow-up</text>
							</g>
						<path d="M40 220h560" stroke="#f4f1e9" stroke-opacity=".16" stroke-dasharray="2 6"/>
						<text x="40" y="252" fill="#8b938a" font-size="10" letter-spacing="1.6" font-family="inherit">FIG. 03 — MEASURED END TO END</text>
					</svg></div>
					<div>
						<div class="case__tags"><span class="tag">WhatsApp4U</span><span class="tag">CRM & Integrations</span></div>
						<h3 class="case__title">Equipment dealer, Kanpur — one enquiry path across four systems</h3>
						<p class="case__body">Enquiries arrived by form, phone and three WhatsApp numbers. One business number now, every conversation logged against a record, every enquiry with an owner and a next date. No new software purchased.</p>
						<ul class="case__results"><li><strong>3.4×</strong><span>Answered in-session</span></li><li><strong><10m</strong><span>Median first reply</span></li><li><strong>1</strong><span>Record per customer</span></li></ul>
					</div>
				</article>
			</div>
	</div>
</section>



<section class="section section--ink" aria-labelledby="process-title"><span class="grid-veil" aria-hidden="true"></span>
		<div class="container">
			<div class="sec-head">
				<div>
					<p class="sec-head__index"><span>03</span>Process</p>
					<h2 class="sec-head__title" id="process-title">Four steps. No mystery.</h2>
					<p class="sec-head__lead">The same sequence on a five-page site and on a full programme — the depth changes, the process does not.</p>
				</div>
				
			</div>
			<div class="step-list"><div class="step"><span class="step__num">01</span><h3 class="step__title">Understand</h3><p class="step__body">A 20-minute call, then a written read of what is working, what is leaking, and what it costs you.</p></div><div class="step"><span class="step__num">02</span><h3 class="step__title">Plan</h3><p class="step__body">Scope, timeline, one primary action per page, and a fixed quote split into one-time and monthly.</p></div><div class="step"><span class="step__num">03</span><h3 class="step__title">Build</h3><p class="step__body">Design and code reviewed in the open on real devices at every breakpoint — never a surprise at the end.</p></div><div class="step"><span class="step__num">04</span><h3 class="step__title">Grow</h3><p class="step__body">Launch, measure, then monthly work against enquiries with a report you can read in five minutes.</p></div>
			</div>
		</div>
</section>



<section class="section" aria-labelledby="plans-title">
	<div class="container">

			<div class="sec-head">
				<div>
					<p class="sec-head__index"><span>04</span>Plans</p>
					<h2 class="sec-head__title" id="plans-title">Three starting points. Every quote is written.</h2>
					<p class="sec-head__lead">Published floors for a standard scope. The real number comes from a 20-minute call and is fixed in writing.</p>
				</div>
				
			</div>
			<div class="price-grid">
				<article class="price">
					
					<h3 class="price__name">Launch</h3>
					<p class="price__for">For a first credible presence.</p>
					<p class="price__amount"><strong>₹29,000</strong><span>one-time</span></p>
					<ul class="price__list"><li>5-page custom theme</li><li>Mobile-first build</li><li>WhatsApp + form capture</li><li>Basic on-page SEO</li><li>30-day fix window</li></ul>
					<div class="price__foot"><a class="btn btn--secondary btn--block" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>">Start with Launch</a></div>
				</article>
				<article class="price price--featured">
					<span class="price__tag">Most chosen</span>
					<h3 class="price__name">Growth</h3>
					<p class="price__for">For a site that has to earn its keep.</p>
					<p class="price__amount"><strong>₹74,000</strong><span>one-time + ₹18,000/mo</span></p>
					<ul class="price__list"><li>10–14 pages, designed</li><li>Technical SEO foundation</li><li>WhatsApp automation</li><li>Speed budget enforced</li><li>Monthly reporting</li></ul>
					<div class="price__foot"><a class="btn btn--light btn--block" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>">Start with Growth</a></div>
				</article>
				<article class="price">
					
					<h3 class="price__name">Partner</h3>
					<p class="price__for">For a full connected programme.</p>
					<p class="price__amount"><strong>From ₹1.2L</strong><span>custom</span></p>
					<ul class="price__list"><li>Everything in Growth</li><li>CRM & integrations</li><li>Content production</li><li>Paid + organic campaigns</li><li>Quarterly roadmap</li></ul>
					<div class="price__foot"><a class="btn btn--secondary btn--block" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>">Start with Partner</a></div>
				</article>
			</div>
			<p class="section-note">Prices exclude GST. Hosting, WhatsApp conversation charges and ad spend are passed through at cost with the invoice attached.</p>
	</div>
</section>



<section class="section section--ink" aria-label="Client quote">
	<span class="grid-veil" aria-hidden="true"></span>
	<div class="container">
			<figure class="quote-slab">
				<span class="quote-slab__mark"><?php echo b4u_icon( 'quote', 'icon--lg' ); ?></span>
				<blockquote class="quote-slab__text">We changed vendors three times before this. The difference was not the design — it was that one team now owns the site, the follow-up and the reporting, so nobody can point at the other guy.</blockquote>
				<figcaption class="quote-slab__meta"><strong>Operations head</strong><span>Manufacturing business, Kanpur — engagement in progress</span></figcaption>
			</figure>
	</div>
</section>



<!-- 10 · Journal ---------------------------------------------------------- -->
<section class="section" aria-labelledby="journal-title">
	<div class="container">
		<div class="sec-head sec-head--split">
			<div>
				<p class="sec-head__index"><span>08</span>Journal</p>
				<h2 class="sec-head__title" id="journal-title">Notes we wrote because a client asked twice.</h2>
			</div>
			<div class="sec-head__aside">
				<p>Two notes a month, from live engagements. No listicles, no plugin affiliate lists, no AI filler.</p>
				<a class="text-link" href="<?php echo esc_url( b4u_page_url( 'blog' ) ); ?>">Read the journal<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a>
			</div>
		</div>

		<div class="plate-grid">
			<article class="plate">
				<div class="plate__top"><span>Performance</span><span class="plate__icon"><?php echo b4u_icon( 'gauge' ); ?></span></div>
				<h3 class="plate__title">Why your WordPress site reaches four seconds</h3>
				<p class="plate__body">The nine things that actually cost you load time, in the order they are worth fixing — and the two that are usually a waste of money.</p>
				<div class="plate__foot"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'blog' ) ); ?>">Read<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div>
			</article>
			<article class="plate">
				<div class="plate__top"><span>Search</span><span class="plate__icon"><?php echo b4u_icon( 'search' ); ?></span></div>
				<h3 class="plate__title">What a realistic SEO timeline looks like</h3>
				<p class="plate__body">Month one to month twelve, described honestly — including the two months where nothing appears to happen.</p>
				<div class="plate__foot"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'blog' ) ); ?>">Read<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div>
			</article>
			<article class="plate">
				<div class="plate__top"><span>Follow-up</span><span class="plate__icon"><?php echo b4u_icon( 'message' ); ?></span></div>
				<h3 class="plate__title">Where enquiries disappear between WhatsApp and the CRM</h3>
				<p class="plate__body">Four failure points we find in almost every audit, and the one rule that fixes three of them.</p>
				<div class="plate__foot"><a class="text-link" href="<?php echo esc_url( b4u_page_url( 'blog' ) ); ?>">Read<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a></div>
			</article>
		</div>
	</div>
</section>



<section class="section" aria-labelledby="faq-title">
	<div class="container">

			<div class="split split--5-7" data-sticky-split>
				<div class="split__col">
					<p class="sec-head__index"><span>05</span>Questions</p>
					<h2 class="sec-head__title" id="faq-title">Answered before you have to ask.</h2>
					<p class="sec-head__lead">The five questions that decide whether a first call is worth it.</p>
				</div>
				<div class="split__col">
					<div class="faq"><details class="faq__item"><summary>What does “one digital partner” actually mean?</summary><div class="faq__body"><p>One team is accountable for the website, WhatsApp, search, social and email — instead of four vendors who each blame the last one.</p></div></details><details class="faq__item"><summary>Do you use a page builder or a plugin stack?</summary><div class="faq__body"><p>No. Hand-written templates and first-party modules, so pages stay fast and the attack surface stays small. Where a plugin is genuinely the right tool, we say so and isolate it.</p></div></details><details class="faq__item"><summary>How long before SEO shows results?</summary><div class="faq__body"><p>Meaningful movement in three to six months, compounding from six to twelve. Anyone promising page one in fifteen days is guessing.</p></div></details><details class="faq__item"><summary>What does it cost?</summary><div class="faq__body"><p>Scope decides it. After a 20-minute call you get a fixed quote split into one-time build and recurring work, with third-party charges listed separately.</p></div></details><details class="faq__item"><summary>Can you work with our existing site?</summary><div class="faq__body"><p>Often, yes. If the foundation is sound we do surgery; if it is not, we say so with the evidence rather than selling a rebuild you do not need.</p></div></details></div>
				</div>
			</div>
	</div>
</section>



<section class="cta-slab" aria-labelledby="closing-title">
	<div class="container">
		<div class="cta-slab__inner">
			<div>
				<p class="label">Next step</p>
				<h2 id="closing-title">Tell us what is not working.</h2>
				<p>A 20-minute call is usually enough to say whether we are the right partner — and what we would fix first.</p>
				<p class="cta-slab__contact">support@build4u.in · Mon–Sat, 9:30–18:30 IST · MIG-49, Barra-6, Kanpur</p>
			</div>
			<div class="cta-slab__actions"><a class="btn btn--light" href="<?php echo esc_url( b4u_page_url( 'contact' ) ); ?>">Book the call<?php echo b4u_icon( 'arrow-right', 'icon--xs' ); ?></a><a class="btn btn--outline-light" href="tel:+917007607191"><?php echo b4u_icon( 'phone', 'icon--xs' ); ?>+91 700 760 7191</a></div>
		</div>
	</div>
</section>

</div>

<?php
get_footer();
