<?php
/**
 * VibeMono block theme — setup, assets, block styles, and layout patterns.
 *
 * @package VibeMono
 */

defined( 'ABSPATH' ) || exit;

define( 'VIBEMONO_VERSION', '1.0.0' );
define( 'VIBEMONO_AUTH_LOGIN_ACTION', 'vibe_user_login' );
define( 'VIBEMONO_AUTH_REGISTER_ACTION', 'vibe_user_register' );
define( 'VIBEMONO_AUTH_NONCE_ACTION', 'vibe_auth_action' );
define( 'VIBEMONO_AUTH_NONCE_FIELD', 'vibe_auth_nonce' );
define( 'VIBEMONO_AUTH_LOGIN_PAGE_PATH', '/login/' );
define( 'VIBEMONO_AUTH_DASHBOARD_PATH', '/dashboard/' );
define( 'VIBEMONO_AUTH_FEEDBACK_TRANSIENT', 'vibemono_auth_feedback' );
define( 'VIBEMONO_AUTH_MIN_PASSWORD_LENGTH', 10 );

/**
 * Theme supports and editor configuration.
 */
function vibemono_theme_setup() {
	load_theme_textdomain( 'vibemono-theme', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'custom-line-height' );
	add_theme_support( 'custom-spacing' );
	add_theme_support( 'custom-units', array( 'px', 'em', 'rem', 'vh', 'vw', '%' ) );
	add_theme_support( 'border' );
	add_theme_support( 'link-color' );

	add_editor_style( 'styles-editor.css' );

	// Disable bundled core patterns; theme registers its own.
	remove_theme_support( 'core-block-patterns' );
	add_image_size( 'vibe-hero-banner', 1400, 550, true );
	add_image_size( 'vibe-post-card', 600, 400, true );
}
add_action( 'after_setup_theme', 'vibemono_theme_setup' );

/**
 * Make the custom image sizes available in the editor dropdown.
 *
 * @param array $sizes Registered sizes.
 * @return array Modified sizes list.
 */
function vibemono_image_size_names( $sizes ) {
	return array_merge(
		$sizes,
		array(
			'vibe-hero-banner' => __( 'Vibe Hero Banner', 'vibemono-theme' ),
			'vibe-post-card'   => __( 'Vibe Post Card', 'vibemono-theme' ),
		)
	);
}
add_filter( 'image_size_names_choose', 'vibemono_image_size_names' );

/**
 * Block editor and front-end assets.
 */
function vibemono_enqueue_google_fonts() {
	wp_enqueue_style(
		'vibemono-google-fonts',
		'https://fonts.googleapis.com/css2?family=Space+Mono:ital,wght@0,400;0,700;1,400;1,700&display=swap',
		array(),
		null
	);
}
add_action( 'wp_enqueue_scripts', 'vibemono_enqueue_google_fonts' );
add_action( 'enqueue_block_editor_assets', 'vibemono_enqueue_google_fonts' );

/**
 * Site-editor-only stylesheet so the canvas matches the frontend.
 */
function vibemono_enqueue_editor_styles() {
	$editor_css = get_template_directory() . '/styles-editor.css';
	if ( ! file_exists( $editor_css ) ) {
		return;
	}

	wp_enqueue_style(
		'vibemono-editor-styles',
		get_template_directory_uri() . '/styles-editor.css',
		array( 'vibemono-google-fonts' ),
		filemtime( $editor_css )
	);
}
add_action( 'enqueue_block_editor_assets', 'vibemono_enqueue_editor_styles' );

/**
 * Dual CTA button block styles (Phase 6 aesthetic).
 */
function vibemono_register_block_styles() {
	register_block_style(
		'core/button',
		array(
			'name'         => 'vibemono-solid',
			'label'        => __( 'Vibe Solid', 'vibemono-theme' ),
			'inline_style' => '.wp-block-button.is-style-vibemono-solid .wp-block-button__link{background-color:#1d3557;color:#f1faee;border:3px solid #1d3557;border-radius:0}.wp-block-button.is-style-vibemono-solid .wp-block-button__link:hover{background-color:#457b9d;color:#f1faee}',
		)
	);

	register_block_style(
		'core/button',
		array(
			'name'         => 'vibemono-outline',
			'label'        => __( 'Vibe Outline', 'vibemono-theme' ),
			'inline_style' => '.wp-block-button.is-style-vibemono-outline .wp-block-button__link{background-color:transparent;color:#1d3557;border:3px solid #1d3557;border-radius:0}.wp-block-button.is-style-vibemono-outline .wp-block-button__link:hover{background-color:#457b9d;color:#f1faee}',
		)
	);
	register_block_style(
		'core/group',
		array(
			'name'         => 'vibe-dark-section',
			'label'        => __( 'Vibe Dark Section', 'vibemono-theme' ),
			'inline_style' => '.wp-block-group.is-style-vibe-dark-section{background-color:#1d3557;color:#f1faee;border:1px solid #a8dadc}.wp-block-group.is-style-vibe-dark-section :is(h1,h2,h3,h4,h5,h6,p,li,blockquote,figcaption,span){color:#f1faee}.wp-block-group.is-style-vibe-dark-section a{color:#a8dadc}.wp-block-group.is-style-vibe-dark-section .wp-block-button__link{border-color:#a8dadc}',
		)
	);
}
add_action( 'init', 'vibemono_register_block_styles' );

/**
 * Prevent remote pattern directory noise.
 */
add_filter( 'should_load_remote_block_patterns', '__return_false' );

/**
 * Unregister any remaining core-registered patterns.
 */
function vibemono_unregister_core_block_patterns() {
	if ( ! class_exists( 'WP_Block_Patterns_Registry' ) ) {
		return;
	}

	$registry = WP_Block_Patterns_Registry::get_instance();
	$patterns = $registry->get_all_registered();

	foreach ( $patterns as $pattern ) {
		if ( ! empty( $pattern['source'] ) && 'core' === $pattern['source'] ) {
			unregister_block_pattern( $pattern['name'] );
		}
	}
}
add_action( 'init', 'vibemono_unregister_core_block_patterns', 20 );

/**
 * Custom pattern category.
 */
function vibemono_register_pattern_category() {
	register_block_pattern_category(
		'vibemono',
		array(
			'label'       => __( 'VibeMono Layouts', 'vibemono-theme' ),
			'description' => __( 'Creative full-width sections and editorial layouts.', 'vibemono-theme' ),
		)
	);
}
add_action( 'init', 'vibemono_register_pattern_category' );

require_once get_template_directory() . '/inc/block-patterns.php';

/**
 * Handle custom login/register POST submissions.
 */
function vibemono_handle_auth_submissions() {
	if ( 'POST' !== strtoupper( $_SERVER['REQUEST_METHOD'] ?? '' ) ) {
		return;
	}

	$action = sanitize_text_field( wp_unslash( $_POST['vibe_action'] ?? '' ) );
	if ( '' === $action ) {
		return;
	}

	$nonce = wp_unslash( $_POST[ VIBEMONO_AUTH_NONCE_FIELD ] ?? '' );
	if ( ! wp_verify_nonce( $nonce, VIBEMONO_AUTH_NONCE_ACTION ) ) {
		vibemono_set_auth_feedback( 'Security check failed. Please try again.', 'error' );
		_vibemono_redirect_to_login();
	}

	if ( VIBEMONO_AUTH_LOGIN_ACTION === $action ) {
		vibemono_process_login();
	} elseif ( VIBEMONO_AUTH_REGISTER_ACTION === $action ) {
		vibemono_process_registration();
	}
}
add_action( 'template_redirect', 'vibemono_handle_auth_submissions' );

/**
 * Process login requests using wp_signon.
 */
function vibemono_process_login() {
	$identifier = sanitize_text_field( wp_unslash( $_POST['vibe_login_identifier'] ?? '' ) );
	$password   = wp_unslash( $_POST['vibe_login_password'] ?? '' );
	$remember   = ! empty( $_POST['vibe_login_remember'] );
	$errors     = array();

	if ( '' === $identifier ) {
		$errors[] = 'Username or email is required.';
	}

	if ( '' === $password ) {
		$errors[] = 'Password cannot be blank.';
	}

	$user = null;
	if ( is_email( $identifier ) ) {
		$user = get_user_by( 'email', $identifier );
	} elseif ( '' !== $identifier ) {
		$user = get_user_by( 'login', $identifier );
	}

	if ( ! $user && '' !== $identifier ) {
		$errors[] = 'No account matches those credentials.';
	}

	if ( ! empty( $errors ) ) {
		vibemono_set_auth_feedback( $errors, 'error' );
		_vibemono_redirect_to_login();
	}

	$credentials = array(
		'user_login'    => $user ? $user->user_login : $identifier,
		'user_password' => $password,
		'remember'      => $remember,
	);

	$signon = wp_signon( $credentials, is_ssl() );
	if ( is_wp_error( $signon ) ) {
		$errors = array();
		foreach ( $signon->get_error_codes() as $code ) {
			$errors[] = $signon->get_error_message( $code );
		}
		vibemono_set_auth_feedback( $errors, 'error' );
		_vibemono_redirect_to_login();
	}

	vibemono_set_auth_feedback( 'Welcome back. Redirecting you now.', 'success' );
	wp_safe_redirect( home_url( VIBEMONO_AUTH_DASHBOARD_PATH ) );
	exit;
}

/**
 * Process registration requests, create user, and sign them in.
 */
function vibemono_process_registration() {
	$username = sanitize_user( wp_unslash( $_POST['vibe_register_username'] ?? '' ), true );
	$email    = sanitize_email( wp_unslash( $_POST['vibe_register_email'] ?? '' ) );
	$pass     = wp_unslash( $_POST['vibe_register_password'] ?? '' );
	$confirm  = wp_unslash( $_POST['vibe_register_confirm'] ?? '' );
	$errors   = array();

	if ( '' === $username ) {
		$errors[] = 'Please choose a username.';
	} elseif ( username_exists( $username ) ) {
		$errors[] = 'That username is already taken.';
	}

	if ( '' === $email || ! is_email( $email ) ) {
		$errors[] = 'A valid email is required.';
	} elseif ( email_exists( $email ) ) {
		$errors[] = 'That email already has an account.';
	}

	if ( '' === $pass ) {
		$errors[] = 'Password cannot be blank.';
	} elseif ( strlen( $pass ) < VIBEMONO_AUTH_MIN_PASSWORD_LENGTH ) {
		$errors[] = sprintf( 'Password must be at least %d characters.', VIBEMONO_AUTH_MIN_PASSWORD_LENGTH );
	}

	if ( $pass !== $confirm ) {
		$errors[] = 'Password confirmation does not match.';
	}

	if ( ! empty( $errors ) ) {
		vibemono_set_auth_feedback( $errors, 'error' );
		_vibemono_redirect_to_login();
	}

	$user_id = wp_insert_user(
		array(
			'user_login' => $username,
			'user_email' => $email,
			'user_pass'  => $pass,
			'role'       => 'subscriber',
		)
	);

	if ( is_wp_error( $user_id ) ) {
		vibemono_set_auth_feedback( $user_id->get_error_messages(), 'error' );
		_vibemono_redirect_to_login();
	}

	$signon = wp_signon(
		array(
			'user_login'    => $username,
			'user_password' => $pass,
			'remember'      => true,
		),
		is_ssl()
	);

	if ( is_wp_error( $signon ) ) {
		vibemono_set_auth_feedback( $signon->get_error_messages(), 'error' );
		_vibemono_redirect_to_login();
	}

	vibemono_set_auth_feedback( 'Registration successful. Redirecting to your dashboard.', 'success' );
	wp_safe_redirect( home_url( VIBEMONO_AUTH_DASHBOARD_PATH ) );
	exit;
}

/**
 * Store auth messages in a transient for template rendering.
 */
function vibemono_set_auth_feedback( $messages, $type = 'error' ) {
	if ( ! is_array( $messages ) ) {
		$messages = array( (string) $messages );
	}

	set_transient(
		VIBEMONO_AUTH_FEEDBACK_TRANSIENT,
		array(
			'type'     => $type,
			'messages' => array_map( 'esc_html', $messages ),
			'updated'  => time(),
		),
		MINUTE_IN_SECONDS
	);
}

/**
 * Retrieve and clear the last auth feedback.
 */
function vibemono_get_auth_feedback() {
	$feedback = get_transient( VIBEMONO_AUTH_FEEDBACK_TRANSIENT );
	if ( $feedback ) {
		delete_transient( VIBEMONO_AUTH_FEEDBACK_TRANSIENT );
	}

	return $feedback ?: array( 'type' => 'info', 'messages' => array() );
}

/**
 * Redirect guests back to the custom auth screen.
 */
function vibemono_protect_template( $redirect_path = '' ) {
	if ( is_user_logged_in() ) {
		return;
	}

	$redirect = $redirect_path ? home_url( $redirect_path ) : home_url( VIBEMONO_AUTH_LOGIN_PAGE_PATH );
	wp_safe_redirect( $redirect );
	exit;
}

/**
 * Helper to print the auth nonce field for templates.
 */
function vibemono_auth_nonce_field() {
	wp_nonce_field( VIBEMONO_AUTH_NONCE_ACTION, VIBEMONO_AUTH_NONCE_FIELD, true, true );
}

/**
 * Provide the auth nonce value when needed.
 */
function vibemono_auth_nonce_value() {
	return wp_create_nonce( VIBEMONO_AUTH_NONCE_ACTION );
}

/**
 * Redirect helper for consistency.
 */
function _vibemono_redirect_to_login() {
	wp_safe_redirect( wp_get_referer() ?: home_url( VIBEMONO_AUTH_LOGIN_PAGE_PATH ) );
	exit;
}

/**
 * Cache the last auth feedback so we only read the transient once per request.
 *
 * @return array{
 *     type: string,
 *     messages: string[],
 *     updated?: int
 * }
 */
function vibemono_get_cached_auth_feedback() {
	static $feedback = null;

	if ( null === $feedback ) {
		$feedback = vibemono_get_auth_feedback();
	}

	return $feedback;
}

/**
 * Render the shared notice block for login/register feedback.
 *
 * @return string
 */
function vibemono_render_auth_feedback_block() {
	static $rendered = false;

	if ( $rendered ) {
		return '';
	}

	$feedback = vibemono_get_cached_auth_feedback();

	if ( empty( $feedback['messages'] ) ) {
		return '';
	}

	$rendered = true;
	$type     = in_array( $feedback['type'], array( 'error', 'success', 'info' ), true ) ? $feedback['type'] : 'info';

	ob_start();
	?>
	<div class="vibemono-auth-notice vibemono-auth-notice--<?php echo esc_attr( $type ); ?>">
		<?php foreach ( $feedback['messages'] as $message ) : ?>
			<p class="vibemono-auth-notice__message"><?php echo esc_html( $message ); ?></p>
		<?php endforeach; ?>
	</div>
	<?php

	return ob_get_clean();
}

/**
 * Determine the redirect URL that should accompany an auth form.
 *
 * @return string
 */
function vibemono_get_form_redirect_target() {
	$fallback = wp_get_referer() ?: home_url();
	$requested = wp_unslash( $_REQUEST['redirect_to'] ?? '' );
	$validated = wp_validate_redirect( $requested, $fallback );

	return $validated ?: $fallback;
}

/**
 * Output the VibeMono login form via shortcode.
 *
 * @param array $atts Shortcode attributes (unused).
 * @return string
 */
function vibemono_login_form_shortcode( $atts = array() ) {
	$redirect_to      = vibemono_get_form_redirect_target();
	$identifier_value = wp_unslash( $_POST['vibe_login_identifier'] ?? '' );
	$remember_checked = ! empty( $_POST['vibe_login_remember'] );

	ob_start();
	?>
	<div class="vibemono-auth-form vibemono-auth-form--login">
		<?php echo vibemono_render_auth_feedback_block(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<form method="post" class="vibemono-auth-form__form" novalidate>
			<input type="hidden" name="vibe_action" value="<?php echo esc_attr( VIBEMONO_AUTH_LOGIN_ACTION ); ?>" />
			<input type="hidden" name="redirect_to" value="<?php echo esc_attr( $redirect_to ); ?>" />
			<?php vibemono_auth_nonce_field(); ?>

			<div class="vibemono-auth-form__section">
				<label class="vibemono-auth-form__label" for="vibemono-login-identifier">Username or email</label>
				<input
					class="vibemono-auth-form__input"
					id="vibemono-login-identifier"
					type="text"
					name="vibe_login_identifier"
					autocomplete="username"
					required
					value="<?php echo esc_attr( $identifier_value ); ?>"
				/>
			</div>

			<div class="vibemono-auth-form__section">
				<label class="vibemono-auth-form__label" for="vibemono-login-password">Password</label>
				<input
					class="vibemono-auth-form__input"
					id="vibemono-login-password"
					type="password"
					name="vibe_login_password"
					autocomplete="current-password"
					required
				/>
			</div>

			<div class="vibemono-auth-form__section vibemono-auth-form__section--toggle">
				<label class="vibemono-auth-form__checkbox" for="vibemono-login-remember">
					<input
						type="checkbox"
						id="vibemono-login-remember"
						name="vibe_login_remember"
						value="1"
						<?php checked( $remember_checked ); ?>
					/>
					<span>Remember this device</span>
				</label>
			</div>

			<div class="vibemono-auth-form__section vibemono-auth-form__section--cta">
				<button type="submit" class="vibemono-auth-form__submit"><?php esc_html_e( 'Sign in', 'vibemono-theme' ); ?></button>
			</div>
		</form>
	</div>
	<?php

	return ob_get_clean();
}

/**
 * Output the VibeMono registration form via shortcode.
 *
 * @param array $atts Shortcode attributes (unused).
 * @return string
 */
function vibemono_registration_form_shortcode( $atts = array() ) {
	$redirect_to    = vibemono_get_form_redirect_target();
	$username_value = wp_unslash( $_POST['vibe_register_username'] ?? '' );
	$email_value    = wp_unslash( $_POST['vibe_register_email'] ?? '' );

	ob_start();
	?>
	<div class="vibemono-auth-form vibemono-auth-form--register">
		<?php echo vibemono_render_auth_feedback_block(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<form method="post" class="vibemono-auth-form__form" novalidate>
			<input type="hidden" name="vibe_action" value="<?php echo esc_attr( VIBEMONO_AUTH_REGISTER_ACTION ); ?>" />
			<input type="hidden" name="redirect_to" value="<?php echo esc_attr( $redirect_to ); ?>" />
			<?php vibemono_auth_nonce_field(); ?>

			<div class="vibemono-auth-form__section">
				<label class="vibemono-auth-form__label" for="vibemono-register-username">Choose a username</label>
				<input
					class="vibemono-auth-form__input"
					id="vibemono-register-username"
					type="text"
					name="vibe_register_username"
					autocomplete="username"
					required
					value="<?php echo esc_attr( $username_value ); ?>"
				/>
			</div>

			<div class="vibemono-auth-form__section">
				<label class="vibemono-auth-form__label" for="vibemono-register-email">Email address</label>
				<input
					class="vibemono-auth-form__input"
					id="vibemono-register-email"
					type="email"
					name="vibe_register_email"
					autocomplete="email"
					required
					value="<?php echo esc_attr( $email_value ); ?>"
				/>
			</div>

			<div class="vibemono-auth-form__section">
				<label class="vibemono-auth-form__label" for="vibemono-register-password">Password</label>
				<input
					class="vibemono-auth-form__input"
					id="vibemono-register-password"
					type="password"
					name="vibe_register_password"
					autocomplete="new-password"
					required
				/>
			</div>

			<div class="vibemono-auth-form__section">
				<label class="vibemono-auth-form__label" for="vibemono-register-confirm">Confirm password</label>
				<input
					class="vibemono-auth-form__input"
					id="vibemono-register-confirm"
					type="password"
					name="vibe_register_confirm"
					autocomplete="new-password"
					required
				/>
			</div>

			<div class="vibemono-auth-form__section vibemono-auth-form__section--cta">
				<button type="submit" class="vibemono-auth-form__submit"><?php esc_html_e( 'Create account', 'vibemono-theme' ); ?></button>
			</div>
		</form>
	</div>
	<?php

	return ob_get_clean();
}

/**
 * Register the login and registration shortcodes.
 */
function vibemono_register_auth_shortcodes() {
	add_shortcode( 'vibe_login_form', 'vibemono_login_form_shortcode' );
	add_shortcode( 'vibe_registration_form', 'vibemono_registration_form_shortcode' );
}
add_action( 'init', 'vibemono_register_auth_shortcodes' );

/**
 * Estimate and format the reading time for the current post.
 *
 * @return string
 */
function vibe_get_reading_time() {
	global $post;

	if ( empty( $post->post_content ) ) {
		return '';
	}

	$content    = strip_shortcodes( $post->post_content );
	$content    = wp_strip_all_tags( $content );
	$word_count = str_word_count( $content );

	if ( 0 === $word_count ) {
		return '';
	}

	$minutes = (int) ceil( $word_count / 200 );
	$minutes = max( 1, $minutes );

	return sprintf( '%s %s', $minutes, _n( 'min read', 'mins read', $minutes, 'vibemono-theme' ) );
}

/**
 * Provide a shortcode so the reading time can be rendered inside post templates.
 *
 * @return string
 */
function vibe_reading_time_shortcode() {
	$reading_time = vibe_get_reading_time();

	if ( '' === $reading_time ) {
		return '';
	}

	return sprintf(
		'<span class="vibe-reading-time" style="font-family:\'Space Mono\',monospace;font-weight:700;color:#1d3557;">%s</span>',
		esc_html( $reading_time )
	);
}
add_shortcode( 'vibe_reading_time', 'vibe_reading_time_shortcode' );

/**
 * Replace the default category list with stylized badge buttons.
 *
 * @param string $output  Original category output (unused).
 * @param string $separator Separator text (unused).
 * @param string $parents  Parent output (unused).
 * @param int    $post_id  Post ID.
 * @return string
 */
function vibe_category_badge_links( $output, $separator, $parents, $post_id ) {
	$categories = get_the_category( $post_id );

	if ( empty( $categories ) ) {
		return '';
	}

	$badges = array();
	foreach ( $categories as $category ) {
		$badges[] = sprintf(
			'<a class="vibe-category-badge" href="%s" style="background:#a8dadc;border:2px solid #1d3557;border-radius:999px;color:#1d3557;display:inline-flex;align-items:center;justify-content:center;padding:0.25rem 0.75rem;margin-right:0.35rem;font-family:\'Space Mono\',monospace;font-weight:700;text-transform:uppercase;font-size:0.75rem;letter-spacing:0.1em;">%s</a>',
			esc_url( get_category_link( $category ) ),
			esc_html( mb_strtoupper( $category->name ) )
		);
	}

	return implode( '', $badges );
}
add_filter( 'the_category', 'vibe_category_badge_links', 10, 4 );