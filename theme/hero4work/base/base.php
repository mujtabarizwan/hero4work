<?php

function im_get_login_url()
{
	return get_permalink(get_page_by_path('login'));
}
function im_get_signup_url()
{
	return get_permalink(get_page_by_path('sign-up'));
}
function im_get_profile_url()
{
	return get_permalink(get_page_by_path('profile'));
}
function im_get_edit_profile_url()
{
	return get_permalink(get_page_by_path('edit-profile'));
}
function im_get_post_job_url()
{
	return get_permalink(get_page_by_path('post-a-job'));
}
function im_get_forgot_password_url()
{
	return wp_lostpassword_url();
}
function im_is_admin()
{
	return current_user_can('manage_options');
}
function im_is_worker()
{
	$user = wp_get_current_user();
	$roles = (array) $user->roles;
	$is_worker = in_array('worker', $roles);
	return $is_worker;
}
function im_owns_current_job($job_id)
{
	if (empty($job_id)) {
		return false;
	}
	$job = pods('job', $job_id);
	$author = $job->field('author');
	$user_id = get_current_user_id();
	return $author == $user_id;
}
function im_is_customer()
{
	$user = wp_get_current_user();
	$roles = (array) $user->roles;
	$is_worker = in_array('customer', $roles);
	return $is_worker;
}

function check_form_submit_action($action)
{
	return $_SERVER['REQUEST_METHOD'] === 'POST'
		&& isset($_POST['_wpnonce'])
		&& wp_verify_nonce($_POST['_wpnonce'], $action);
}

function im_get_error_alerts()
{
	$alerts = isset($_SESSION['im_error_alerts']) ? $_SESSION['im_error_alerts'] : [];
	return $alerts;
}
function im_get_success_alerts()
{
	$alerts = isset($_SESSION['im_success_alerts']) ? $_SESSION['im_success_alerts'] : [];
	return $alerts;
}
function im_push_alert($alert, $type = 'error')
{
	$slot = $type === 'error'  ? 'im_error_alerts' : 'im_success_alerts';
	$alerts = isset($_SESSION[$slot]) ? $_SESSION[$slot] : [];
	$alerts[] = $alert;
	$alerts = array_unique($alerts);
	$_SESSION[$slot] = $alerts;
}
function im_clear_alerts()
{
	unset($_SESSION['im_error_alerts']);
	unset($_SESSION['im_success_alerts']);
}

function im_create_job_request($job_id, $author_id, $recipient_id, $status = 'on_review', $request_type = 'job_application')
{
	$user_request = pods('request');
	$id = $user_request->save([
		'request_type' => $request_type,
		'request_status' => $status,
		'request_job' => $job_id,
		'request_author' => $author_id,
		'request_recipient' => $recipient_id,
	]);
	return $id;
}
function im_create_job_completion_request($job_id, $author_id, $recipient_id, $status = 'on_review')
{
	return im_create_job_request($job_id, $author_id, $recipient_id, $status, 'job_completion');
}

function im_create_job_cancellation_request($job_id, $author_id, $recipient_id, $status = 'on_review')
{
	return im_create_job_request($job_id, $author_id, $recipient_id, $status, 'job_cancellation');
}
function im_create_job_offer($job_id, $author_id, $recipient_id, $status = 'on_review')
{
	return im_create_job_request($job_id, $author_id, $recipient_id, $status, 'job_offer');
}
function im_get_job_request($job_id, $author_id, $recipient_id, $status = 'on_review', $type = 'job_completion')
{
	$user_request = pods('request', [
		'where' => "request_type.meta_value = '$type' 
								AND request_author.id = $author_id 
								AND request_recipient.id = $recipient_id
								AND request_job.id = $job_id 
								AND request_status.meta_value = '$status'",
		'limit' => 1,
	]);
	return $user_request;
}
function im_get_job_completion_request($job_id, $author_id, $recipient_id, $status = 'on_review')
{
	return im_get_job_request($job_id, $author_id, $recipient_id, $status, 'job_completion');
}
function im_get_job_cancellation_request($job_id, $author_id, $recipient_id, $status = 'on_review')
{
	return im_get_job_request($job_id, $author_id, $recipient_id, $status, 'job_cancellation');
}
function im_get_job_offer($job_id, $author_id, $recipient_id, $status = 'on_review')
{
	return im_get_job_request($job_id, $author_id, $recipient_id, $status, 'job_offer');
}
function im_redirect($page_name = '', $params = [])
{
	$redirect_to = $_SERVER['REQUEST_URI'];
	if (!empty($page_name)) {
		if ($page_name == 'home') {
			$redirect_to = get_home_url();
		} else {
			$redirect_to = get_permalink(get_page_by_path($page_name));
		}
	}
	$query_string = http_build_query($params);
	$query_string = !empty($query_string) ? '?' . $query_string  : '';
	wp_safe_redirect($redirect_to . $query_string);
	exit();
}

function im_init()
{
	if (!session_id()) {
		session_start();
	}
	if (!current_user_can('manage_options')) {
		add_filter('show_admin_bar', '__return_false');
	}
}

add_action('init', 'im_init');

add_filter('wp_nav_menu_items', 'in_auth_links', 10, 2);

// add in Logo in the middle of the menu
//
function in_auth_links($items, $args)
{
	if ($args->menu == 'header-menu') {
		$login_link = get_permalink(get_page_by_path('login'));
		$signup_link = get_permalink(get_page_by_path('sign-up'));
		$profile_link = get_permalink(get_page_by_path('profile'));
		$logout_link = wp_logout_url();
		$post_job_link = get_permalink(get_page_by_path('post-a-job'));
		$job_list_link = get_permalink(get_page_by_path('jobs'));
		ob_start();
		if (!is_user_logged_in()) {
?>
			<li class="nav-item login">
				<a class="nav-link" href="<?= $login_link ?>">Login</a>
			</li>
			<li class="nav-item singup me-3">
				<a class="nav-link" href="<?= im_get_signup_url() ?>">Sign Up</a>
			</li>
			<li class="nav-item post_a_job ms-5">
				<a class="btn btn-outline-primary" href="<?= $job_list_link ?>">View Jobs</a>
			</li>
			<li class="nav-item post_a_job ms-3">
				<a class="btn btn-primary" href="<?= $post_job_link ?>">Post a Job</a>
			</li>
		<?php

		} else {
		?>
			<li class="nav-item position-relative">
				<span class="nav-link dropwdown-toggle" data-bs-toggle="dropdown" role="button">Account</span>
				<ul class='dropdown-menu'>
					<li class="nav-item profile">
						<a class="nav-link" href="<?= $profile_link ?>">Profile</a>
					</li>
					<li class="nav-item logout">
						<a class="nav-link" href="<?= $logout_link ?>">Logout</a>
					</li>
				</ul>
			</li>
			<li class="nav-item post_a_job ms-5">
				<a class="btn btn-outline-primary" href="<?= $job_list_link ?>">View Jobs</a>
			</li>
			<li class="nav-item post_a_job ms-2">
				<a class="btn btn-primary" href="<?= $post_job_link ?>">Post a Job</a>
			</li>
<?php
		}
		$items .= ob_get_clean();
	}
	return $items;
}


add_action('after_setup_theme', 'im_add_roles');

function im_add_roles()
{
	$roles_set = get_option('is_im_roles_set');
	$caps =  [
		'read'  => true,
		'delete_posts'  => true,
		'delete_published_posts' => true,
		'edit_posts'   => true,
		'publish_posts' => true,
		'edit_published_posts'   => true,
		'upload_files'  => true,
	];
	if (!$roles_set) {
		add_role('im_worker', __('Worker'), $caps);
		add_role('im_customer', __('Customer'), $caps);
		update_option('is_im_roles_set', true);
	}
}


add_action('wp_logout', 'im_wp_logout');
function im_wp_logout()
{
	$login_link = get_permalink(get_page_by_path('login'));
	wp_safe_redirect($login_link);
	exit;
}

add_action('wp_enqueue_scripts', 'im_enqueue_scripts', 100);
function im_enqueue_scripts()
{
	wp_enqueue_script(
		'im-app',
		get_template_directory_uri() . '/assets/static/first_party/js/app.js',
		[],
		'1.0.0',
		[
			'in_footer' => true,
			'strategy'  => 'defer',
		]
	);
	wp_localize_script('im-app', 'IM', [
		'ajaxurl' => admin_url('admin-ajax.php'),
	]);
}

function im_time_elapsed_string($datetime, $full = false)
{
	$now = new DateTime;
	$ago = new DateTime($datetime);
	$diff = get_object_vars($now->diff($ago));

	$diff['w'] = floor($diff['d'] / 7);
	$diff['d'] -= $diff['w'] * 7;

	$string = array(
		'y' => 'year',
		'm' => 'month',
		'w' => 'week',
		'd' => 'day',
		'h' => 'hour',
		'i' => 'minute',
		's' => 'second',
	);
	foreach ($string as $k => &$v) {
		if ($diff[$k]) {
			$v = $diff[$k] . ' ' . $v . ($diff[$k] > 1 ? 's' : '');
		} else {
			unset($string[$k]);
		}
	}

	if (!$full) $string = array_slice($string, 0, 1);
	return $string ? implode(', ', $string) . ' ago' : 'just now';
}
