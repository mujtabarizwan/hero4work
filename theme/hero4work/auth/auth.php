<?php 


add_action( 'template_redirect', 'im_auth_on_redirect');
function im_auth_on_redirect() {
	if ((is_page('login') || is_page('sign-up')) && is_user_logged_in()) {
		im_redirect('home');
	}
	if (check_form_submit_action('im_signup')) {
		$user_id = username_exists( $user_name );
		$user_email = trim(isset($_POST['user_email']) ? $_POST['user_email']: '');
		$user_password = trim($_POST['user_password'] ? $_POST['user_password']: '');
		$user_password_confirm = trim($_POST['user_password_confirm'] ? $_POST['user_password_confirm'] : '');

		if($user_password !== $user_password_confirm) {
			$message = 'Password and confirmation must be the same.';
			im_push_alert($message);
			im_redirect();
		} else {
			$response = wp_create_user( $user_email, $user_password, $user_email);
			if (is_wp_error( $response )) {
				$message = $response->get_error_message();
				im_push_alert($message);
				im_redirect();
			} else {
				im_push_alert('Your account have been created successfully. You can log in now.', 'success');
				$redirect_to = im_get_login_url();
				$user = new WP_User($response);
				$user->add_role( 'worker' );
				$user->add_role( 'customer' );
				im_redirect('login')	;
			}
		}

	}
	if (check_form_submit_action('im_login')) {
		$user_login = @$_POST['user_login'];
		$user_password = @$_POST['user_password'];
		$rememberme = @$_POST['rememberme'];
		$redirect_to = @$_POST['redirect_to'];
		$response = wp_signon( [
			'user_login' => $user_login,
			'user_password' => $user_password,
			'remember' => $rememberme,
		]);
		if (is_wp_error( $response )) {
		 		$message = $response->get_error_message();
		 		im_push_alert($message);
		} else {
			wp_set_current_user($response);
			if (isset($_GET['next'])) {
				im_redirect($_GET['next']);
			} else {
				im_redirect('home');
			}
		}
		im_redirect();
	}


}

add_action('init', function () {
	add_action( 'wp_login', 'im_on_login', 10, 2 );
});
function im_on_login($user_login, $user) {
	$user_model = pods('user',$user->ID);
	$last_login = $user_model->field('last_login');
	$completed_profile = $user_model->field('completed_profile');
	$should_redirect_to_profile = empty($completed_profile) && (empty($last_login) || $last_login == "0000-00-00 00:00:00");
	$date = wp_date( 'Y-m-d H:i:s',  time());
	$user_model->save([
		'last_login' => $date,
	]);
	if ($should_redirect_to_profile) {
		im_push_alert('Please complete your profile in order to post or apply for jobs.', 'success');
		im_redirect('edit-profile');
		wp_redirect(im_get_edit_profile_url());
		exit();
	}
}