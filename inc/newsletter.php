<?php
/** Footer newsletter subscription through MailPoet, with admin email fallback. */
defined( 'ABSPATH' ) || exit;
add_shortcode( 'stayora_newsletter_form', function () {
	$status = isset( $_GET['newsletter'] ) ? sanitize_key( wp_unslash( $_GET['newsletter'] ) ) : '';
	$messages = array(
		'received'  => __( 'Thank you for subscribing. Check your inbox if confirmation is required.', 'stayora-theme' ),
		'forwarded' => __( 'Thank you. Your email was sent to our team.', 'stayora-theme' ),
		'invalid'   => __( 'Enter a valid email address.', 'stayora-theme' ),
		'error'     => __( 'Subscription is unavailable right now. Please try again later.', 'stayora-theme' ),
	);
	$message = $messages[ $status ] ?? '';
	return ( $message ? '<p class="stayora-newsletter-status" role="status">' . esc_html( $message ) . '</p>' : '' ) .
		'<form class="stayora-footer-subscribe" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" method="post">' .
		'<label class="screen-reader-text" for="stayora-footer-email">' . esc_html__( 'Email address', 'stayora-theme' ) . '</label>' .
		'<input id="stayora-footer-email" name="email" type="email" placeholder="' . esc_attr__( 'Enter your email', 'stayora-theme' ) . '" required autocomplete="email">' .
		'<input name="action" type="hidden" value="stayora_newsletter">' .
		wp_nonce_field( 'stayora_newsletter', 'stayora_newsletter_nonce', true, false ) .
		'<button type="submit">' . esc_html__( 'Subscribe', 'stayora-theme' ) . '</button></form>';
} );
function stayora_newsletter_request() {
	if ( ! isset( $_POST['stayora_newsletter_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['stayora_newsletter_nonce'] ) ), 'stayora_newsletter' ) ) {
		wp_die( esc_html__( 'Invalid newsletter request.', 'stayora-theme' ), '', array( 'response' => 403 ) );
	}
	$email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	if ( ! is_email( $email ) ) {
		wp_safe_redirect( add_query_arg( 'newsletter', 'invalid', wp_get_referer() ?: home_url( '/' ) ) );
		exit;
	}
	$subscribed = false;
	if ( class_exists( \MailPoet\API\API::class ) ) {
		try {
			$api = \MailPoet\API\API::MP( 'v1' );
			$lists = array_filter( $api->getLists(), static function ( $list ) {
				return 'default' === ( $list['type'] ?? '' ) && empty( $list['deleted_at'] );
			} );
			$chosen = null;
			foreach ( $lists as $list ) {
				if ( false !== stripos( $list['name'] ?? '', 'newsletter' ) ) {
					$chosen = $list;
					break;
				}
			}
			$chosen = $chosen ?: reset( $lists );
			if ( $chosen ) {
				$list_ids = array( (int) $chosen['id'] );
				try {
					$api->addSubscriber( array( 'email' => $email ), $list_ids );
				} catch ( \MailPoet\API\MP\v1\APIException $e ) {
					if ( \MailPoet\API\MP\v1\APIException::SUBSCRIBER_EXISTS !== (int) $e->getCode() ) {
						throw $e;
					}
					$api->subscribeToLists( $email, $list_ids );
				}
				$subscribed = true;
			}
		} catch ( \Throwable $e ) {
			$subscribed = false;
		}
	}
	$status = $subscribed ? 'received' : 'error';
	if ( ! $subscribed && wp_mail( get_option( 'admin_email' ), __( 'Newsletter signup', 'stayora-theme' ), sprintf( __( 'Newsletter signup email: %s', 'stayora-theme' ), $email ) ) ) {
		$status = 'forwarded';
	}
	wp_safe_redirect( add_query_arg( 'newsletter', $status, wp_get_referer() ?: home_url( '/' ) ) );
	exit;
}
add_action( 'admin_post_nopriv_stayora_newsletter', 'stayora_newsletter_request' );
add_action( 'admin_post_stayora_newsletter', 'stayora_newsletter_request' );
