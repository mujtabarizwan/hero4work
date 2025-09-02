<?php

add_action('template_redirect', 'im_users_on_redirect');
function im_users_on_redirect()
{
	if ((is_page('profile') || is_page('edit-profile')) && !is_user_logged_in()) {
		im_redirect('home');
	}
	if (check_form_submit_action('im_profile')) {
		$user_id = get_current_user_id();
		$user = pods('user', $user_id);
		$stripe_user_id = $user->field('stripe_user_id');
		$completed_profile = $user->field('completed_profile');

		// Check if user_name is empty
		if (empty($_POST['user_name'])) {
			im_push_alert('User name cannot be empty.', 'error');
			im_redirect();
			return;
		}

		$user->save([
			'user_name' => sanitize_text_field($_POST['user_name']),
			'job_title' => sanitize_text_field($_POST['job_title']),
			'user_description' => sanitize_text_field(stripslashes($_POST['user_description'])),
			'city' =>   sanitize_text_field($_POST['city']),
			'profile_image' =>   isset($_POST['profile_image']) ? $_POST['profile_image'] : [],
			'images' =>   isset($_POST['images']) ? $_POST['images'] : [],
			'video_links' => !empty($_POST['video_links']) ? $_POST['video_links'] : [],
			'portfolio' => isset($_POST['portfolio']) ? $_POST['portfolio'] : [],
			'x_link' => sanitize_text_field($_POST['x_link']),
			'youtube_link' => sanitize_text_field($_POST['youtube_link']),
			'instamgram_link' => sanitize_text_field($_POST['instagram_link']),
			'facebook_link' => sanitize_text_field($_POST['facebook_link']),
			'completed_profile' => true,
		]);
		im_push_alert('Your profile has been saved.', 'success');
		//If is the first time user save their profile.

		if (empty($completed_profile) && empty($stripe_user_id)) {
			im_redirect('edit-profile', ['tabname' => 'payment', 'next' => @$_GET['next']]);
		}
		// If user has already completed their profile and has a stripe account and just saved new edits, reoute to profile page.
		if (!empty($stripe_user_id) && is_page('edit-profile')) {
			im_redirect('profile');
		}
		if (isset($_GET['next'])) {
			im_redirect($_GET['next']);
		} else {
			im_redirect();
		}
	}
}
