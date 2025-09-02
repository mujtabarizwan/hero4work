<?php
require_once THEME_DIR_PATH . '/hero4work/jobs/model.php';
require_once THEME_DIR_PATH . '/hero4work/jobs/views.php';

add_action('template_redirect', 'im_jobs_on_redirect');

function im_jobs_on_redirect()
{
	$job_id = isset($_REQUEST['job_id']) ? $_REQUEST['job_id'] : '';

	if ((is_page('post-a-job')) && !is_user_logged_in()) {
		im_push_alert('You must be logged in to post a job.');
		im_redirect('login', ['next' => 'post-a-job']);
	}
	if ((is_page('post-a-job')) && is_user_logged_in()) {
		$user = pods('user', get_current_user_id());
		$completed_profile = $user->field('completed_profile');
		$stripe_user_id = $user->field('stripe_user_id');
		if (empty($completed_profile)) {
			im_push_alert('Please complete your profile in order to post a job.');
			im_redirect('edit-profile', ['next' => 'post-a-job']);
		}
		if (empty($stripe_user_id)) {
			im_push_alert('Please connect your Stripe account in order to post a job.');
			im_redirect('edit-profile', ['next' => 'post-a-job', 'tabname' => 'payment']);
		}
	}
	if (is_page('edit-job') && (!is_user_logged_in() || !im_owns_current_job($job_id))) {
		im_redirect('login');
	}
	if (check_form_submit_action('im_job_create')) {
		$pod = pods('job');
		$title = sanitize_text_field($_POST['title']);
		if (empty($title)) {
			im_push_alert('The job title cannot be empty.', 'error');
			im_redirect();
		}
		try {
			$job_id = $pod->add([
				'title' =>  $title,
				'description' => sanitize_text_field(stripslashes($_POST['description'])),
				'images' => !empty($_POST['images']) ? $_POST['images'] : [],
				'video_links' => !empty($_POST['video_links']) ? $_POST['video_links'] : [],
				'job_type' => !empty($_POST['job_type']) ? $_POST['job_type'] : 'fixed_price',
				'price' => !empty($_POST['price']) ? $_POST['price'] : 0,
				'job_status' => 'open',
			]);
			
			$new_url = get_permalink($job_id);
			im_push_alert('Your job has been posted successfully', 'success');
			wp_redirect($new_url);
			exit();
		} catch (err) {
			im_push_alert('An error occurred.', 'danger');
			im_redirect();
		}
	}
	if (check_form_submit_action('im_job_update')) {
		$job = pods('job', $job_id);
		$title = sanitize_text_field($_POST['title']);
		if (empty($title)) {
			im_push_alert('The job title cannot be empty.', 'error');
			im_redirect();
		}
		try {
			$job->save([
				'title' =>  $title,
				'description' => sanitize_text_field(stripslashes($_POST['description'])),
				'images' => !empty($_POST['images']) ? $_POST['images'] : [],
				'video_links' => !empty($_POST['video_links']) ? $_POST['video_links'] : [],
				'payment_rate' => $_POST['payment_rate'],
				'price' => $_POST['price'],
			]);
			$job_url = get_permalink($job_id);
			im_push_alert('Your job has been updated successfully', 'success');
			wp_redirect($job_url);
			exit();
		} catch (err) {
			im_push_alert('An error occurred.', 'danger');
			im_redirect();
		}
	}
	if (check_form_submit_action('im_apply_for_job')) {
		$job = pods('job', $job_id);
		$title = $job->field('title');
		$author = $job->field('post_author');
		$applicant_id = get_current_user_id();
		$user = pods('user', $applicant_id);
		$completed_profile = $user->field('completed_profile');
		$stripe_user_id = $user->field('stripe_user_id');
		if (empty($completed_profile)) {
			im_push_alert('Please complete your profile in order to apply for a job.');
			im_redirect('edit-profile', ['next' => 'post-a-job']);
		}
		if (empty($stripe_user_id)) {
			im_push_alert('Please connect your Stripe account in order to apply for a job.');
			im_redirect('edit-profile', ['next' => 'post-a-job', 'tabname' => 'payment']);
		}
		if ($author != $applicant_id) {
			$job->add_to('applicant_list', $applicant_id);
			im_push_alert('Your application for <b>' . $title  . '</b> has been sent.', 'success');
		}
		im_redirect();
	}
	if (check_form_submit_action('im_worker_remove_job_application')) {
		$job = pods('job', $job_id);
		$title = $job->field('title');
		$current_user_id = get_current_user_id();
		$applicant_id = !empty($_POST['applicant_id']) ? $_POST['applicant_id'] : '';

		if ($current_user_id != $applicant_id) {
			im_redirect();
		}
		$job->remove_from('applicant_list', $applicant_id);
		im_push_alert('Your application has been canceled.', 'success');
		im_redirect();
	}
	if (check_form_submit_action('im_customer_remove_job_application')) {
		im_customer_remove_job_application();
		im_redirect();
	}
	if (check_form_submit_action('im_customer_request_job_cancellation')) {
		$job = pods('job', $job_id);
		$current_worker_id = $job->field('current_worker.ID');
		$author_id = get_current_user_id();
		im_create_job_cancellation_request($job_id, $author_id, $current_worker_id);
		im_push_alert('Your cancellation request has been sent.', 'success');
		im_redirect();
	}
	if (check_form_submit_action('im_worker_request_job_cancellation')) {
		$job = pods('job', $job_id);
		$current_worker_id = $job->field('current_worker.ID');
		$job_ownwer = get_current_user_id();
		im_create_job_cancellation_request($job_id, $current_worker_id, $job_ownwer);
		im_push_alert('Your cancellation request has been sent.', 'success');
		im_redirect();
	}
	if (check_form_submit_action('im_worker_accept_job_offer')) {
		$job_offer_id = $_POST['job_offer_id'];
		im_worker_accept_job_offer($job_offer_id);
		im_redirect();
	}
	if (check_form_submit_action('im_worker_accept_job_cancellation_request') || check_form_submit_action('im_customer_accept_job_cancellation_request')) {
		$job = pods('job', $job_id);
		$title = $job->field('title');
		$current_worker_id = $job->field('current_worker.ID');
		$job_ownwer = $job->field('post_author');
		if (check_form_submit_action('im_customer_accept_job_cancellation_request')) {
			$author_id = $current_worker_id;
			$recipient_id = $job_ownwer;
		} else {
			$author_id = $job_ownwer;
			$recipient_id = $current_worker_id;
		}
		$request = im_get_job_cancellation_request($job_id, $author_id, $recipient_id);
		if ($request->total() > 0) {
			$request->fetch();
			$request->save([
				'request_status' => 'accepted',
			]);
			$job->remove_from('current_worker', $current_worker_id);
			$job->save([
				'job_status' => 'cancelled',
			]);
			im_push_alert('The job has been successfully canceled.', 'success');
		}
		im_redirect();
	}
	if (check_form_submit_action('im_hire_for_job')) {
		im_with_job_applicant(function ($job, $applicant) {
			$applicant_id = $applicant->id();
			$job_id = $job->id();

			$job->add_to('current_worker', $applicant_id);
			$job->save([
				'job_status' => 'in_progress',
			]);
			im_push_alert('The applicant was hired successfully', 'success');
			im_redirect();
		});
	}
	if (check_form_submit_action('im_create_job_offer')) {
		im_customer_create_job_offer();
		im_redirect();
	}
	if (check_form_submit_action('im_worker_request_job_completion')) {
		im_with_job(function ($job) {
			$job_status = $job->field('job_status');

			if ($job_status != 'in_progress') {
				return im_redirect();
			}
			$author_id = $job->field('current_worker.ID');
			$job_id = $job->id();
			$recipient_id = $job->field('post_author');
			$job_request_id = im_create_job_completion_request($job_id, $author_id, $recipient_id);
			$payment_amount = sanitize_text_field($_POST['payment_amount']);
			if (!empty($payment_amount)) {
				$job_request = pods('request', $job_request_id);

				$job_request->save([
					'title' => "Job Completion Request #$job_request_id",
					'payment_amount' => $payment_amount,
				]);
				im_push_alert('Your completion request has been sent.', 'success');
			}
			im_redirect();
		});
	}
	if (check_form_submit_action('im_customer_confirm_job_completion')) {
		$job_id = $_POST['job_id'];
		$should_pay_alternative_amount = !empty($_POST['pay_alternative_amount']);
		im_stripe_handle_customer_payment_intent($job_id, $should_pay_alternative_amount);
	}
	if (check_form_submit_action('im_customer_cancel_payment_request')) {
		im_cancel_payment_request('customer');
		im_redirect();
	}
}


function im_worker_accept_job_offer($job_offer_id)
{
	if (empty($job_offer_id)) {
		return false;
	}

	$current_user_id = get_current_user_id();
	$job_offer = pods('request', $job_offer_id);
	$job_id = $job_offer->raw('request_job.ID');
	$recipient_id = $job_offer->raw('request_recipient.ID');

	if ($recipient_id != $current_user_id) {
		return false;
	}

	$job = pods('job', $job_id);
	if (!$job->exists()) {
		return false;
	}
	if (!im_is_applicant($job_id, $current_user_id)) {
		im_push_alert('Invalid operation: You are an applicant for this job.');
		return false;
	}
	$job->save([
		'job_status' => 'in_progress',
		'current_worker' => $current_user_id,
	]);
	$job_offer->save([
		'request_status' => 'accepted',
	]);
	im_push_alert('You are now hire for <b>' . $job->display('title') . '</b>.', 'success');
}

add_action('wp_ajax_im_worker_accept_job_offer', 'im_worker_accept_job_offer_ajax');
add_action('wp_ajax_nopriv_im_worker_accept_job_offer', 'im_worker_accept_job_offer_ajax');
function im_worker_accept_job_offer_ajax()
{
	$job_offer_id = $_REQUEST['job_offer_id'];
	im_worker_accept_job_offer($job_offer_id);
	wp_die();
}

function im_customer_create_job_offer()
{
	im_with_job_applicant(function ($job, $applicant) {
		$applicant_id = $applicant->id();
		$job_ownwer = $job->field('author');
		$job_id = $job->id();
		$job_offer_id = im_create_job_offer($job_id, $job_ownwer, $applicant_id);
		$message = isset($_POST['message']) ? sanitize_text_field($_POST['message']) : '';
		$job_offer = pods('request', $job_offer_id);

		$job_offer->save([
			'title' => "New Job Offer#$job_offer_id",
			'request_message' => $message,
		]);
		im_push_alert('The job offer has been sent', 'success');
	});
}

add_action('wp_ajax_im_jobs', 'im_jobs_ajax');
add_action('wp_ajax_nopriv_im_jobs', 'im_jobs_ajax');

function im_jobs_ajax()
{
	if (check_form_submit_action('im_create_job_offer')) {
		im_customer_create_job_offer();
	}
	if (check_form_submit_action('im_customer_remove_job_application')) {
		im_customer_remove_job_application();
	}
	if (check_form_submit_action('im_worker_accept_job_offer')) {
		$job_offer_id = $_POST['job_offer_id'];
		im_worker_accept_job_offer($job_offer_id);
	}
	if (check_form_submit_action('im_worker_cancel_payment_request')) {
		im_cancel_payment_request('worker');
	}
	if (check_form_submit_action('im_customer_cancel_payment_request')) {
		im_cancel_payment_request('customer');
	}
	wp_die();
}

function im_customer_remove_job_application()
{
	$job_id = !empty($_REQUEST['job_id']) ? $_REQUEST['job_id'] : '';
	$job = pods('job', $job_id);
	$title = $job->field('title');
	$current_user_id = get_current_user_id();
	$job_owner = $job->raw('post_author');
	$applicant_id = !empty($_REQUEST['applicant_id']) ? $_REQUEST['applicant_id'] : '';

	if ($job_owner != $current_user_id) {
		return false;
	}
	$job->remove_from('applicant_list', $applicant_id);
	$user = pods('user', $applicant_id);
	$name = $user->field('user_name');
	im_push_alert('<b>' . $name . '</b> is no longer an applicant for <b>' . $title . '</b>.', 'success');
}
function im_cancel_payment_request($action_type = 'customer')
{
	$job_id = !empty($_REQUEST['job_id']) ? $_REQUEST['job_id'] : '';
	$job = pods('job', $job_id);
	if (!$job->exists()) {
		return false;
	}
	$job_owner_id = $job->raw('post_author');
	$job_worker_id = $job->raw('current_worker.ID');

	if ($action_type === 'worker') {
		$request = im_get_job_completion_request($job_id, $job_owner_id, $job_worker_id);
	} else {
		$request = im_get_job_completion_request($job_id, $job_worker_id, $job_owner_id);
	}
	if ($request->total() > 0) {
		$request->fetch();
		$request->save([
			'request_status' => 'rejected',
		]);
		$job->save([
			'job_status' => 'incompleted',
		]);
		im_push_alert("Payment request has been cancelled. This job listing has been flagged as <b>\"Incompleted\"</b>.", 'success');
	}
}

add_action('wp_ajax_im_fetch_prospective_job_list', 'im_fetch_prospective_job_list');
add_action('wp_ajax_nopriv_im_fetch_prospective_job_list', 'im_fetch_prospective_job_list');

function im_fetch_prospective_job_list()
{
	global $wpdb;
	$user_id = get_current_user_id();
	$where_sql = $wpdb->prepare("request_recipient.id = %d AND request_type.meta_value = 'job_offer'", [$user_id]);
	$job_offers = pods('request', [
		'where' => $where_sql,
		'page' => 1,
		'limit' => 10,
	]);
	$offer_authors_ids = [];

	if ($job_offers->total() > 0) {
		while ($job_offers->fetch()) {
			$offer_authors_ids[] = $job_offers->raw('request_author.ID');
		}
	}
	$job_offers->reset();
	$offer_authors_ids = empty($offer_authors_ids) ? '-1' : implode(',', $offer_authors_ids);
	$offer_authors = pods('user', [
		'where' => "t.ID in ($offer_authors_ids)",
	]);
	$offer_authors_map = [];
	if ($offer_authors->total() > 0) {
		while ($offer_authors->fetch()) {
			$id = $offer_authors->id();
			$offer_authors_map[$id] = [
				'id' => $offer_authors->id(),
				'name' => $offer_authors->display('name'),
			];
		}
	}
	echo get_template_part('template-parts/job_offer/list', null, [
		'job_offers' => $job_offers,
		'offer_authors' => $offer_authors_map
	]);
	wp_die();
}


add_action('wp_ajax_im_fetch_applicant_list', 'im_fetch_applicant_list');
add_action('wp_ajax_nopriv_im_fetch_applicant_list', 'im_fetch_applicant_list');

function im_fetch_applicant_list()
{
	im_with_job(function ($job) {
		$applicant_list = !empty($job->field('applicant_list')) ? $job->field('applicant_list') : [];
		$applicant_id_list = array_map(function ($user) {
			return $user['ID'];
		}, $applicant_list);
		$applicant_id_list_sql = !empty($applicant_id_list) ?  "(" . implode(",", $applicant_id_list) . ")" : "(-1)";
		$applicant_list = pods('user', [
			'where' => 't.ID IN ' . $applicant_id_list_sql,
		]);
		echo get_template_part('template-parts/user/list', null, [
			'users' => $applicant_list,
			'job' => $job,
		]);
	});
	wp_die();
}

function im_with_job($cb)
{
	$job_id = isset($_REQUEST['job_id']) ? $_REQUEST['job_id'] : '';
	$job = pods('job', $job_id);
	if (!$job->exists()) {
		return;
	}
	$cb($job);
}

function im_with_job_applicant($cb)
{
	im_with_job(function ($job) use ($cb) {
		$applicant_id = !empty($_POST['applicant_id']) ? $_POST['applicant_id'] : '';
		$applicant = pods('user', $applicant_id);
		if (!$applicant->exists()) {
			return;
		}
		$cb($job, $applicant);
	});
}
