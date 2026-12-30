<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound

//echo '<div class="cbx-chota"><div class="container"><div class="row"><div class="col-12">';

?>
<!--	<div class="cbxpt-authnotice" role="status">
		<div class="cbxpt-authnotice__icon">
			<svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
				<circle cx="12" cy="8.2" r="3.4"></circle>
				<path d="M5 19.5c1.2-3.6 4-5.4 7-5.4s5.8 1.8 7 5.4"></path>
				<path d="M17.5 8.5 19 10l2.2-2.5"></path>
			</svg>
		</div>

		<span class="cbxpt-authnotice__eyebrow">Sign in required</span>

		<h2 class="cbxpt-authnotice__title">Already have an account?</h2>

		<p class="cbxpt-authnotice__desc">
			Log in to sign this petition, track updates, and manage your submissions.
			New here? Creating an account only takes a minute.
		</p>

		<div class="cbxpt-authnotice__actions">
			<a href="#" class="cbxpt-authnotice__btn cbxpt-authnotice__btn&#45;&#45;primary">
				<svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
					<path d="M15 3.5h3.5A1.5 1.5 0 0 1 20 5v14a1.5 1.5 0 0 1-1.5 1.5H15"></path>
					<path d="M10 8l4 4-4 4"></path>
					<path d="M14 12H4"></path>
				</svg>
				Log in
			</a>
			<a href="#" class="cbxpt-authnotice__btn cbxpt-authnotice__btn&#45;&#45;ghost">
				<svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
					<circle cx="9" cy="8.2" r="3"></circle>
					<path d="M3.5 19c1-3.1 3.4-4.6 5.5-4.6"></path>
					<path d="M17.5 9v6"></path>
					<path d="M14.5 12h6"></path>
				</svg>
				Create account
			</a>
		</div>

		<div class="cbxpt-authnotice__meta">
			<svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
				<circle cx="12" cy="12" r="9"></circle>
				<path d="M12 11v5.5"></path>
				<circle cx="12" cy="7.7" r="0.9" fill="currentColor" stroke="none"></circle>
			</svg>
			<span>Forgot your password? <code>Reset it here</code></span>
		</div>
	</div>-->
<?php

/* translators: %1$s: Login Link */
echo '<div class="guest_login_url_wrap"><p class="mb-0">' . wp_kses( sprintf( __( 'Please <a href="%1$s">login</a> to access.', 'cbxpetition' ), esc_url( cbxpetition_login_url_with_redirect() ) ), [
		'a' => [
			'href' => [],
			'class' => []
		]
	] ) . '</p></div>';
//echo '</div></div></div></div>';


// phpcs:enable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound