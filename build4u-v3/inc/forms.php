<?php
defined( 'ABSPATH' ) || exit;
add_action( 'admin_post_nopriv_b4v3_lead', 'b4v3_handle_lead' );
add_action( 'admin_post_b4v3_lead', 'b4v3_handle_lead' );
function b4v3_lead_redirect( $status ) {
	$target = isset( $_POST['redirect_to'] ) && is_string( $_POST['redirect_to'] ) ? esc_url_raw( wp_unslash( $_POST['redirect_to'] ) ) : b4v3_url( 'contact' );
	$target = wp_validate_redirect( $target, b4v3_url( 'contact' ) ); wp_safe_redirect( add_query_arg( 'lead_status', $status, remove_query_arg( 'lead_status', $target ) ) ); exit;
}
function b4v3_lead_text( $key, $max = 250 ) { $value = isset( $_POST[ $key ] ) && is_string( $_POST[ $key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) : ''; return function_exists( 'mb_substr' ) ? mb_substr( $value, 0, $max, 'UTF-8' ) : substr( $value, 0, $max ); }
function b4v3_lead_form() {
	$id = function_exists( 'wp_unique_id' ) ? wp_unique_id( 'b4v3-form-' ) : 'b4v3-form'; $status = isset( $_GET['lead_status'] ) && is_string( $_GET['lead_status'] ) ? sanitize_key( wp_unslash( $_GET['lead_status'] ) ) : ''; $interest = isset( $_GET['interest'] ) && is_string( $_GET['interest'] ) ? sanitize_text_field( wp_unslash( $_GET['interest'] ) ) : ''; $redirect = is_singular() ? get_permalink() : b4v3_url( 'contact' ); ?>
	<?php if ( 'success' === $status ) : ?><p class="b4v3-form-notice b4v3-form-notice--success" role="status">Thank you. Your enquiry has been sent to our team.</p><?php elseif ( 'error' === $status ) : ?><p class="b4v3-form-notice b4v3-form-notice--error" role="alert">We couldn’t send this enquiry. Please try again or contact us directly by email or phone.</p><?php endif; ?>
	<form class="b4v3-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"><input type="hidden" name="action" value="b4v3_lead"><input type="hidden" name="redirect_to" value="<?php echo esc_url( $redirect ); ?>"><?php wp_nonce_field( 'b4v3_lead', 'b4v3_nonce' ); ?><div class="b4v3-form-trap" aria-hidden="true"><label>Leave empty<input name="website_confirm" tabindex="-1" autocomplete="off"></label></div>
	<div class="b4v3-form-grid"><label>Your name <span>*</span><input name="name" required maxlength="120" autocomplete="name"></label><label>Business name<input name="business" maxlength="160" autocomplete="organization"></label><label>Email <span>*</span><input name="email" type="email" required maxlength="190" autocomplete="email"></label><label>Phone / WhatsApp<input name="phone" type="tel" maxlength="40" autocomplete="tel"></label><label class="b4v3-form-wide">What would you like help with?<select name="service"><option>Not sure yet</option><?php foreach ( b4v3_services() as $s ) : ?><option<?php selected( $interest, $s[0] ); ?>><?php echo esc_html( $s[0] ); ?></option><?php endforeach; ?></select></label><label class="b4v3-form-wide">Preferred reply<select name="preference"><option>Email</option><option>Phone call</option><option>WhatsApp</option></select></label><label class="b4v3-form-wide">A little about your requirement<textarea name="message" rows="4" maxlength="2000" placeholder="What are you hoping to improve?"></textarea></label><label class="b4v3-consent b4v3-form-wide"><input type="checkbox" name="consent" value="1" required><span>I agree that Build4U may use these details to respond to this enquiry. See our <a href="<?php echo esc_url( b4v3_url( 'privacy-policy' ) ); ?>">Privacy Policy</a>.</span></label><div class="b4v3-form-wide"><button class="b4v3-button b4v3-button--ink" type="submit">Send enquiry <span aria-hidden="true">↗</span></button><p class="b4v3-form-small">When a CRM webhook is configured, your enquiry is delivered server-to-server; otherwise it is emailed to the site administrator. We do not subscribe you to a marketing list.</p></div></div></form><?php
}
function b4v3_lead_rate_limited() {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) && is_string( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
	$key = 'b4v3_rate_' . hash_hmac( 'sha256', $ip, wp_salt( 'auth' ) );
	$count = (int) get_transient( $key );
	if ( $count >= 5 ) { return true; }
	set_transient( $key, $count + 1, 10 * MINUTE_IN_SECONDS );
	return false;
}
function b4v3_handle_lead() {
	if ( 'POST' !== strtoupper( isset( $_SERVER['REQUEST_METHOD'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) : '' ) ) { b4v3_lead_redirect( 'error' ); }
	$nonce = isset( $_POST['b4v3_nonce'] ) && is_string( $_POST['b4v3_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['b4v3_nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'b4v3_lead' ) ) { b4v3_lead_redirect( 'error' ); }
	if ( '' !== b4v3_lead_text( 'website_confirm' ) ) { b4v3_lead_redirect( 'success' ); }
	if ( b4v3_lead_rate_limited() ) { b4v3_lead_redirect( 'error' ); }
	$name = b4v3_lead_text( 'name', 120 ); $business = b4v3_lead_text( 'business', 160 ); $email = sanitize_email( b4v3_lead_text( 'email', 190 ) ); $phone = preg_replace( '/[^0-9+().\-\s]/', '', b4v3_lead_text( 'phone', 40 ) ); $service = b4v3_lead_text( 'service', 120 ); $preference = b4v3_lead_text( 'preference', 30 ); if ( ! in_array( $preference, array( 'Email', 'Phone call', 'WhatsApp' ), true ) ) { $preference = 'Email'; } $message = isset( $_POST['message'] ) && is_string( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : ''; $message = function_exists( 'mb_substr' ) ? mb_substr( $message, 0, 2000, 'UTF-8' ) : substr( $message, 0, 2000 );
	$allowed = array( 'Not sure yet' ); foreach ( b4v3_services() as $s ) { $allowed[] = $s[0]; } if ( ! in_array( $service, $allowed, true ) ) { $service = 'Not sure yet'; }
	$consent = isset( $_POST['consent'] ) && is_string( $_POST['consent'] ) && '1' === sanitize_text_field( wp_unslash( $_POST['consent'] ) ); if ( '' === $name || ! is_email( $email ) || ! $consent ) { b4v3_lead_redirect( 'error' ); }
	$target = isset( $_POST['redirect_to'] ) && is_string( $_POST['redirect_to'] ) ? esc_url_raw( wp_unslash( $_POST['redirect_to'] ) ) : b4v3_url( 'contact' ); $target = wp_validate_redirect( $target, b4v3_url( 'contact' ) );
	$lead = array( 'name' => $name, 'business' => $business, 'email' => $email, 'phone' => $phone, 'service' => $service, 'preference' => $preference, 'message' => $message, 'page' => esc_url_raw( $target ), 'consent' => true, 'consent_at' => gmdate( 'c' ) );
	$delivered = b4v3_send_lead_to_crm( $lead );
	if ( ! $delivered ) { $recipient = sanitize_email( get_option( 'admin_email' ) ); if ( $recipient ) { $subject = 'New Build4U website enquiry'; $body = "Name: {$name}\nBusiness: {$business}\nEmail: {$email}\nPhone: {$phone}\nService: {$service}\nPreferred reply: {$preference}\nPage: {$target}\nMessage: {$message}"; $delivered = wp_mail( $recipient, $subject, $body, array( 'Reply-To: ' . $email ) ); } }
	b4v3_lead_redirect( $delivered ? 'success' : 'error' );
}
