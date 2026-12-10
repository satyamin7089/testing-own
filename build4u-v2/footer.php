<?php

defined( 'ABSPATH' ) || exit;
?>
<section class="footer-invitation">
	<div class="container footer-invitation__inner">
		<div class="footer-invitation__mark" aria-hidden="true"><span></span><span></span><span></span><span></span></div>
		<div class="footer-invitation__copy"><p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>One clear next step</p><h2>Let’s make your digital setup work <span>together.</span></h2><p>Tell us what is slowing your business down. We’ll help you map the right next move.</p></div>
		<a class="button button--primary" href="<?php echo esc_url( b4v2_page_url( 'contact' ) ); ?>">Start a conversation <span class="button__icon"><?php echo b4v2_icon( 'arrow' ); ?></span></a>
	</div>
</section>
<footer class="site-footer">
	<div class="container site-footer__main">
		<div class="site-footer__brand-block">
			<a class="brand brand--footer" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Build4U home"><span class="brand__mark" aria-hidden="true"><svg viewBox="0 0 48 48"><rect width="48" height="48" rx="14" fill="currentColor" opacity=".12"/><rect x="10" y="27" width="5" height="11" rx="2.5" fill="currentColor" opacity=".4"/><rect x="18" y="21" width="5" height="17" rx="2.5" fill="currentColor" opacity=".62"/><rect x="26" y="15" width="5" height="23" rx="2.5" fill="currentColor" opacity=".82"/><rect x="34" y="9" width="5" height="29" rx="2.5" fill="currentColor"/></svg></span><span class="brand__word">Build<span>4U</span></span></a>
			<p>Websites, CRM connection and digital growth—built around the way your business works.</p>
			<p class="footer-owner">Build4U.in is owned by ASRSBot Technology.</p>
		</div>
		<div class="site-footer__column"><h2>Services</h2><ul><?php foreach ( b4v2_services() as $service ) : ?><li><a href="<?php echo esc_url( b4v2_page_url( $service['slug'] ) ); ?>"><?php echo esc_html( $service['name'] ); ?></a></li><?php endforeach; ?></ul></div>
		<div class="site-footer__column"><h2>Explore</h2><ul><li><a href="<?php echo esc_url( b4v2_page_url( 'solutions' ) ); ?>">Solutions</a></li><li><a href="<?php echo esc_url( b4v2_page_url( 'case-studies' ) ); ?>">Case Studies</a></li><li><a href="<?php echo esc_url( b4v2_page_url( 'pricing' ) ); ?>">Pricing</a></li><li><a href="<?php echo esc_url( b4v2_page_url( 'resources' ) ); ?>">Resources</a></li><li><a href="<?php echo esc_url( b4v2_page_url( 'about' ) ); ?>">About Build4U</a></li></ul></div>
		<div class="site-footer__column site-footer__contact"><h2>Talk to our team</h2><a href="mailto:support@build4u.in"><?php echo b4v2_icon( 'mail' ); ?> support@build4u.in</a><a href="tel:+917007607191"><?php echo b4v2_icon( 'phone' ); ?> +91 700 760 7191</a><a href="https://wa.me/917007607191" target="_blank" rel="noopener noreferrer"><?php echo b4v2_icon( 'message' ); ?> WhatsApp us</a><p>MIG-49, Barra-6<br>Kanpur, Uttar Pradesh 208027, India</p></div>
	</div>
	<div class="container site-footer__bottom"><p>© <?php echo esc_html( wp_date( 'Y' ) ); ?> Build4U.in. All rights reserved.</p><div><a href="<?php echo esc_url( b4v2_page_url( 'privacy-policy' ) ); ?>">Privacy Policy</a><a href="<?php echo esc_url( b4v2_page_url( 'terms' ) ); ?>">Terms</a></div><span class="footer-credit">Designed to connect. Built to stay yours.</span></div>
</footer>
<aside class="chat-widget" data-chat-widget data-chat-root="<?php echo esc_url( home_url( '/' ) ); ?>">
	<section class="chat-panel" id="build4u-chat-panel" role="dialog" aria-modal="false" aria-labelledby="build4u-chat-title" aria-hidden="true" hidden>
		<div class="chat-panel__head">
			<span class="chat-avatar" aria-hidden="true"><?php echo b4v2_icon( 'spark' ); ?></span>
			<div><h2 id="build4u-chat-title">Build4U quick chat</h2><p><span class="chat-online-dot" aria-hidden="true"></span>Automated topic guide</p></div>
			<button class="chat-close" type="button" data-chat-close aria-label="Close quick chat"><?php echo b4v2_icon( 'plus' ); ?></button>
		</div>
		<div class="chat-panel__content">
			<div class="chat-messages" data-chat-messages role="log" aria-live="polite" aria-relevant="additions text">
				<div class="chat-message chat-message--bot"><p>Hi! I can point you to a useful starting place. What are you working on?</p><span>Build4U guide · now</span></div>
			</div>
			<div class="chat-prompts" data-chat-prompts aria-label="Choose a topic">
				<button type="button" data-chat-topic="website crm">Website + CRM</button>
				<button type="button" data-chat-topic="payments">Payments</button>
				<button type="button" data-chat-topic="seo">SEO</button>
				<button type="button" data-chat-topic="social automation">Social + automation</button>
			</div>
			<div class="chat-compose" data-chat-form>
				<label class="screen-reader-text" for="build4u-chat-question">Ask the Build4U quick guide</label>
				<input id="build4u-chat-question" name="question" type="text" maxlength="200" autocomplete="off" placeholder="Ask a quick question…">
				<button type="button" data-chat-send aria-label="Send question"><?php echo b4v2_icon( 'arrow-up' ); ?></button>
			</div>
			<p class="chat-disclaimer">Demo helper with preset replies. Nothing is sent or saved here. For a person, <a href="<?php echo esc_url( b4v2_page_url( 'contact' ) ); ?>">contact our team</a>.</p>
		</div>
	</section>
	<button class="chat-launcher" type="button" data-chat-launcher aria-expanded="false" aria-controls="build4u-chat-panel" aria-haspopup="dialog">
		<span class="chat-launcher__icon"><?php echo b4v2_icon( 'message' ); ?></span><span class="chat-launcher__copy"><strong>Quick chat</strong><small>Instant topic guide</small></span><span class="chat-launcher__pulse" aria-hidden="true"></span>
	</button>
</aside>
<nav class="mobile-action-bar" aria-label="Quick contact">
	<a href="tel:+917007607191" aria-label="Call Build4U"><?php echo b4v2_icon( 'phone' ); ?><span>Call</span></a>
	<a href="https://wa.me/917007607191" target="_blank" rel="noopener noreferrer" aria-label="Chat with Build4U on WhatsApp"><?php echo b4v2_icon( 'message' ); ?><span>WhatsApp</span></a>
	<a href="<?php echo esc_url( b4v2_page_url( 'contact' ) ); ?>" aria-label="Request a consultation"><?php echo b4v2_icon( 'arrow-up' ); ?><span>Enquire</span></a>
</nav>
<?php wp_footer(); ?>
</body>
</html>
