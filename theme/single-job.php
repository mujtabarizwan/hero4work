<?php

/**
 * Template Name: Job
 * Template Post Type: job 
 *
 * @package    WPLite
 * @subpackage Templates
 * @author     Idea Maker
 * @since      1.0.0
 */
$job = pods();
$title = $job->field('title');
$description = $job->field('description');
$images = $job->field('images.guid');
$video_links = $job->field('video_links');
$job_type = $job->field('job_type');
$price = $job->field('price');
$city = $job->field('city');
$job_status = $job->field('job_status');
$job_owner_id = $job->field('post_author');
$current_user_id = get_current_user_id();
$is_worker = im_is_worker();
$is_customer = im_is_customer();
$job_id = $job->id();
$edit_job_link = get_permalink(get_page_by_path('edit-job')) . '?job_id=' . $job_id;
$user = pods('user', $job_owner_id);
$edit_profile_link = get_permalink(get_page_by_path('edit-profile'));
$applicant_list = !empty($job->field('applicant_list')) ? $job->field('applicant_list') : [];
$applicant_id_list = array_map(function ($user) {
  return $user['ID'];
}, $applicant_list);
$applicant_id_list_sql = !empty($applicant_id_list) ?  "(" . implode(",", $applicant_id_list) . ")" : "(-1)";
$applicant_list = pods('user', [
  'where' => 't.ID IN ' . $applicant_id_list_sql,
]);
$is_applicant = in_array($current_user_id, $applicant_id_list);
$is_job_owner = $job_owner_id == $current_user_id;
$current_worker_id = $job->field('current_worker.ID');
$current_worker = pods('user', $current_worker_id);
$is_user_logged_in = is_user_logged_in();
$job_link = get_permalink($job_id);
$is_current_worker = $current_worker_id == $current_user_id;

$worker_pending_job_cancellation_requests = NULL;
$worker_pending_job_completion_requests = NULL;
$customer_pending_job_cancellation_requests = NULL;
$customer_pending_job_completion_requests = NULL;

$worker_has_cancellations  = false;
$worker_has_completions = false;
$customer_has_completions = false;
$customer_has_cancellations  = false;

if (!empty($job_status) && $job_status != 'open' && is_user_logged_in() && !empty($current_worker_id)) {
  $worker_pending_job_cancellation_requests = im_get_job_cancellation_request($job_id, $current_worker_id, $job_owner_id);
  $worker_pending_job_completion_requests = im_get_job_completion_request($job_id, $current_worker_id, $job_owner_id);
  $customer_pending_job_cancellation_requests = im_get_job_cancellation_request($job_id, $job_owner_id, $current_worker_id);
  $customer_pending_job_completion_requests = im_get_job_completion_request($job_id, $job_owner_id, $current_worker_id);


  $worker_has_cancellations  = $worker_pending_job_cancellation_requests->total() > 0;
  $worker_has_completions = $worker_pending_job_completion_requests->total() > 0;
  $customer_has_cancellations  = $customer_pending_job_cancellation_requests->total() > 0;
  $customer_has_completions = $customer_pending_job_completion_requests->total() > 0;
}

$job_type_price_suffix = $job_type == 'hourly_rate' ? '/hr' : '';

?>
<?php get_template_part('template-parts/base/head'); ?>

<?php if ($worker_has_completions && $is_job_owner) { ?>
  <div class="alert alert-info" role="alert">
    You have a pending completion request from <b><?= $current_worker->field('user_name') ?></b> waiting for your confirmation.
  </div>
<?php } ?>

<?php if ($worker_has_completions && $is_current_worker) { ?>
  <div class="alert alert-info" role="alert">
    This job is currently waiting for <b><?= $user->field('user_name') ?></b> to confirm your payment request.
  </div>
<?php } ?>

<?php if ($job_status == 'completed') { ?>
  <div class="alert alert-info" role="alert">
    <b>Job Completed:</b> The job has been flagged as completed and is now closed.
  </div>
<?php } ?>

<div class="col-lg-8 col-4">
  <?php if ($is_job_owner) { ?>
    <ul class="nav nav-tabs" id="tab-nav" role="tablist">
      <li class="nav-item" role="presentation">
        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#details" type="button" role="tab" aria-controls="details" aria-selected="true">Details</button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#applicants" type="button" role="tab" aria-controls="applicants">Applicants</button>
      </li>
    </ul>
  <?php } ?>
  <div class="<?= $is_job_owner ? 'tab-content' : '' ?>" id="tab-content">
    <div class="<?= $is_job_owner ? 'tab-pane fade show active pt-4' : '' ?>" id="details" role="tabpanel" aria-labelledby="details-tab">
      <header>
        <div class="d-flex align-items-center mb-3">
          <h2 class="fw-bold pe-2 mb-0">
            <?php if (!empty($title)) { ?>
              <?= $title ?>
            <?php } ?>
          </h2>
          <?php if ($job_status) { ?>
            <span class="badge bg-success ms-1"><?= $job->display('job_status') ?></span>
          <?php } ?>
          <?php if ($is_job_owner) { ?>
            <a class="text-decoration-none ms-1" class="instagram_link" href="<?= $edit_job_link ?>">(Edit)</a>
          <?php } ?>
        </div>
      </header>

      <?php if (!empty($city)) { ?>
        <b>City: </b><span><?= $city ?></span>
      <?php } ?>
      <?php if ($description) { ?>
        <p class="my-4"><?= $description ?></p>
      <?php } ?>
      <?php if (!empty($images)) { ?>
        <div class="d-flex w-100 flex-wrap gap-3 mb-4">
          <?php foreach ($images as $i => $image) { ?>
            <img src="<?= $image ?>" style="aspect-ratio: 4/3; object-fit: contain; object-position: 50% 50%;" alt="Profile" class="img-thumbnail rounded w-25">
          <?php } ?>
        </div>
      <?php } ?>
      <?php if ($is_job_owner) {
        if ($current_worker->exists()) {
          $name = $current_worker->field('user_name');
          $bio = $current_worker->field('user_description');
          $registered_date = $current_worker->field('user_registered');
          $formatted_registered_date = im_time_elapsed_string($registered_date);
          $user_id = $current_worker->id();
          $profile_url = get_permalink(get_page_by_path('profile')) . '?user_id=' . $user_id;
      ?>
          <div class="my-5">
            <h4 class="mb-3">Hired Worker</h4>
            <?php
            echo get_template_part('template-parts/user/item', null, [
              'name' => $name,
              'bio' => $bio,
              'registered_date' => $formatted_registered_date,
              'user_id' => $user_id,
              'job' => $job,
              'profile_url' => $profile_url,
            ]);
            ?>
          </div>
      <?php }
      } ?>
    </div>
  </div>
  <?php if ($is_job_owner) { ?>
    <div class="tab-content" id="tab-content">
      <div class="tab-pane fade" id="applicants" role="tabpanel" aria-labelledby="applicants-tab">
        <h2 class="fw-bold py-4">Applicants</h2>
        <?php get_template_part('template-parts/base/card/async-content', null, [
          'id' => 'applicant_list',
        ]); ?>
      </div>
    </div>
  <?php } ?>
</div>
<div class="col-lg-4 col-12">
  <?php if (!$is_job_owner &&  $is_user_logged_in && $job_status == 'open' && !$is_applicant) { ?>
    <button class="btn btn-primary btn-lg w-100 mb-4" data-bs-toggle="modal" data-bs-target="#im_apply_for_job_modal">Apply for Job</button>
  <?php } ?>
  <?php if (!$is_job_owner &&  !$is_user_logged_in && $job_status == 'open') { ?>
    <a href="<?= im_get_login_url() . '?next=job&job_id=' . $job_id ?>" class="btn btn-primary btn-lg w-100 mb-4" title="Login to apply for this job">Apply for Job</a>
  <?php } ?>

  <?php if ($is_current_worker && $job_status == 'in_progress' && !$worker_has_completions) { ?>
    <button class="btn btn-success btn-lg w-100 mb-3" data-bs-toggle="modal" data-bs-target="#im_request_job_completion_modal" data-job-id="<?= $job_id ?>" data-user-id="<?= $current_user_id ?>">Complete Job</button>
  <?php } ?>

  <?php if ($is_current_worker && $job_status == 'in_progress' && $worker_has_completions) { ?>
    <button class="btn btn-outline-danger btn-lg w-100 mb-3" data-bs-toggle="modal" data-bs-target="#im_cancel_payment_request_modal">Cancel Payment Request</button>
  <?php } ?>
  <?php if (!$is_current_worker && $is_applicant && $job_status == 'open') { ?>
    <button class="btn btn-danger btn-lg w-100 mb-4" data-bs-toggle="modal" data-bs-target="#im_worker_remove_job_application_modal">Cancel Job Application</button>
  <?php } ?>

  <?php if ($is_job_owner && $worker_has_completions) { ?>
    <div class="card bg-white shadow-none mb-4">
      <header class="card-header d-flex justify-content-between">
        <b>Payment Request</b>
        <button class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#im_cancel_payment_request_modal">Cancel Payment</button>
      </header>
      <div class="card-body">
        <?php $alternative_payment_amount = $worker_pending_job_completion_requests->field('payment_amount');
        ?>
        <p><b><?= $current_worker->field('user_name') ?></b> has notified that this job is completed.</p>
        <?php if (!empty($alternative_payment_amount)) { ?>
          <p>They also requested a change to their payment amount. If accepted, the new amount will be paid moving forward.</p>
          <p>Please review and confirm the payment request.</p>
        <?php } ?>
        <ul class="nav flex-column p-3 bg-light rounded">
          <?php if (!empty($alternative_payment_amount)) { ?>
            <li class="mb-2"><b>Payment</b></li>
            <li>Original Price: <b><?= $job->display('price') ?><?= $job_type_price_suffix ?></b></li>
            <li>Requested Price: <b><?= $worker_pending_job_completion_requests->display('payment_amount') ?><?= $job_type_price_suffix ?></b></li>
          <?php } else { ?>
            <li>Price: <b><?= $job->display('price') ?><?= $job_type_price_suffix ?></b></li>
          <?php } ?>
        </ul>
        <form action="" method="post" class="mt-3">
          <?php wp_nonce_field('im_customer_confirm_job_completion'); ?>
          <input type="hidden" name="job_id" value="<?= $job_id ?>">
          <div class="d-flex gap-3 justify-content-center">
            <?php if (!empty($alternative_payment_amount)) { ?>
              <button class="btn btn-outline-secondary" name="pay_original_amount" type="submit" value="Accept and Pay Orignal Price">Pay Original Price</button>
              <button class="btn btn-primary" type="submit" name="pay_alternative_amount" value="Accept and Pay Requested Price">Pay Requested Price</button>
            <?php } else { ?>
              <button class="btn btn-outline-secondary" name="pay_original_amount" type="submit" value="Accept and Pay">Pay</button>
            <?php } ?>
          </div>
        </form>
      </div>
    </div>
  <?php } ?>

  <div class="article-card card">
    <a class="card-img-top">
      <img
        src="<?= !empty($user->field('profile_image.guid')) ? $user->field('profile_image.guid') : 'https://placehold.co/420x300?text=Profile Image' ?>"
        width="420"
        height="320"
        sizes="(min-width: 420px) 420px, 100vw"
        alt="Profile"
        loading="lazy"
        decoding="async"
        class="img-fluid" />
    </a>
    <div
      class="card-body"
      itemprop="text">
      <?php if ($user->field('user_name')) { ?>
        <h3 class="card-title" itemprop="headline"><?= $user->field('user_name') ?></h3>
      <?php } ?>

      <?php if ($job_owner_id == $current_user_id) { ?>
        <a class="text-decoration-none" href="<?= $edit_profile_link ?>">Edit</a>
      <?php } ?>
      <hr>
      <b>Social Links</b>

      <ul class="nav flex-column mt-3">
        <?php if ($user->field('x_link')) { ?>
          <li><a href="<?= $user->field('x_link') ?>">X Link</a></li>
        <?php } ?>
        <?php if ($user->field('facebook_link')) { ?>
          <li><a href="<?= $user->field('facebook_link') ?>">Facebook Link</a></li>
        <?php } ?>
        <?php if ($user->field('instagram_link')) { ?>
          <li><a href="<?= $user->field('instagram_link') ?>">Instagram Link</a></li>
        <?php } ?>
        <?php if ($user->field('youtube_link')) { ?>
          <li><a href="<?= $user->field('youtube_link') ?>">YouTube Link</a></li>
        <?php } ?>
      </ul>
    </div>
  </div>
</div>
<?php if (!$is_job_owner) { ?>
  <?php get_template_part('template-parts/base/modal/form_head', null, [
    'id' => 'im_apply_for_job_modal',
    'title' => 'Request Job Completion'
  ]); ?>

  <div class="modal-body">
    <?php wp_nonce_field('im_apply_for_job'); ?>
    <input type="hidden" name="job_id" value="<?= $job_id ?>">
    <?php get_template_part('template-parts/job/details_card', null, [
      'title' => $title,
      'user_name' => $user->display('user_name'),
      'city' => $job->display('city'),
      'job_type' => $job->display('job_type'),
      'price' => $job->display('price'),
    ]); ?>
    <?php if (false) { ?>
      <label for="message" class="form-label">Send a message to <?= $user->display('user_name') ?></label>
      <textarea class="form-control" name="message" id="" cols="30" rows="10" placeholder="Enter message"></textarea>
    <?php } ?>
  </div>

  <?php get_template_part('template-parts/base/modal/form_foot'); ?>
  </div>

  <!-- Remove Job Application Modal -->
  <?php if (!$is_current_worker && $is_applicant && $job_status == 'open') { ?>
    <?php get_template_part('template-parts/job/modal/remove_job_application_modal', null, [
      'user_id' => $current_user_id,
      'job_id' => $job_id,
      'id' => 'im_worker_remove_job_application_modal',
      'post_action_name' => 'im_worker_remove_job_application',
    ]); ?>
  <?php } ?>
  <!-- /Remove Job Application Modal -->

  <?php if ($is_current_worker) { ?>
    <!-- Worker Request Job Completion Modal -->
    <?php get_template_part('template-parts/base/modal/form_head', null, [
      'id' => 'im_request_job_completion_modal',
      'title' => 'Request Job Completion'
    ]); ?>
    <div class="modal-body">
      <?php wp_nonce_field('im_worker_request_job_completion'); ?>
      <input type="hidden" name="job_id" value="<?= $job_id ?>">
      <input type="hidden" name="applicant_id" value="">

      <?php get_template_part('template-parts/job/details_card', null, [
        'title' => $title,
        'user_name' => $user->display('user_name'),
        'city' => $job->display('city'),
        'job_type' => $job->display('job_type'),
        'price' => $job->display('price'),
      ]); ?>
      <p class="mt-3">We will send a completion request to <b><?= $user->display('user_name') ?></b>.<br>
        After your request is accepted, you will receive the agreed payment.</p>
      </p>
      <p>You can enter alternative price if work exceeded original estimates.</p>
      <div class="d-flex align-items-center gap-3">
        <div class="input-group mb-3">
          <span class="input-group-text">$</span>
          <input type="number" min="1" class="form-control" name="payment_amount" placeholder="<?= $price ?>">
        </div>
        <?php if ($job_type == 'hourly_rate') { ?>
          <div class="input-group mb-3">
            <input type="number" min="1" class="form-control" name="hours" required placeholder="Worked hours">
            <span class="input-group-text">hr</span>
          </div>
        <?php } ?>

      </div>
    </div>
    <?php get_template_part('template-parts/base/modal/form_foot'); ?>
    <!--/Worker Request Job Completion Modal -->
  <?php } ?>

  <!-- /Remove Job Application Modal -->
  <?php if ($worker_has_completions) { ?>
    <?php get_template_part('template-parts/base/modal/form_head', null, [
      'id' => 'im_cancel_payment_request_modal',
      'title' => 'Cancel Payment Request'
    ]); ?>

    <div class="modal-body">
      <?php wp_nonce_field('im_customer_cancel_payment_request'); ?>
      <input type="hidden" name="job_id" value="<?= $job_id ?>">
      <p>
        Are you sure you want to cancel the payment request?<br>
        Once this action is done, the job listing will be marked as <b>"Incompleted"</b>.
      </p>
    </div>
    <?php get_template_part('template-parts/base/modal/form_foot', ['button_text' => 'Cancel Payment Request']); ?>
  <?php } ?>

<?php } else { ?>

  <?php get_template_part('template-parts/job/modal/job_action_modal', null, [
    'id' => 'im_hire_for_job_modal',
    'title' => 'Hire for Job',
    'job_id' => $job_id,
    'post_action_name' => 'im_hire_for_job',
    'body_text' => '<p>You are about to hire <b data-im-user-name></b> to work with you for <b>' . $title . '</b>.<br>
                    After this action, the job listing status will be set 
                    to \'In Progress\' and no new applicants can apply to it nor be hire</p>',

  ]); ?>

  <?php get_template_part('template-parts/job/modal/job_action_modal', null, [
    'id' => 'im_request_job_cancellation_modal',
    'title' => 'Request Job Cancellation',
    'job_id' => $job_id,
    'post_action_name' => 'im_hire_for_job',
    'body_text' => '<p>Are you sure you want to cancel <b>' . $title . '</b>?<br>
                    A cancellation request will be sent to <span data-user-text></span>. 
                    After the request is accepted, this job listing will be set as \'Cancelled\'.</p>',

  ]); ?>
  <!-- Send Message Modal -->
  <?php get_template_part('template-parts/base/modal/form_head', null, [
    'id' => 'im_create_job_offer_modal',
    'title' => 'Send a Job Offer'
  ]); ?>

  <div class="modal-body">
    <?php wp_nonce_field('im_create_job_offer'); ?>
    <input type="hidden" name="job_id" value="<?= $job_id ?>">
    <input type="hidden" name="applicant_id" value="">
    <textarea class="form-control w-100 mb-3" name="message" id="message" cols="30" rows="5" placeholder="Enter Message"></textarea>
    <p class="mb-3 small">Once the applicant accept the offer, they will be hired for the job.<br><br>
      After this action the job listing will be set to <b>'In Progress'</b> and no new applicant can a apply or be hired for the job</p>
  </div>
  <?php get_template_part('template-parts/base/modal/form_foot'); ?>

  <?php get_template_part('template-parts/base/modal/form_head', null, [
    'id' => 'im_create_job_offer_modal',
    'title' => 'Send a Job Offer'
  ]); ?>

  <div class="modal-body">
    <?php wp_nonce_field('im_create_job_offer'); ?>
    <input type="hidden" name="job_id" value="<?= $job_id ?>">
    <input type="hidden" name="applicant_id" value="">
    <textarea class="form-control w-100 mb-3" name="message" id="message" cols="30" rows="5" placeholder="Enter Message"></textarea>
    <p class="mb-3 small">Once the applicant accept the offer, they will be hired for the job.<br><br>
      After this action the job listing will be set to <b>'In Progress'</b> and no new applicant can a apply or be hired for the job</p>
  </div>
  <?php get_template_part('template-parts/base/modal/form_foot'); ?>

  <!--/Send Message Modal -->

  <!-- Remove Job Application Modal -->
  <?php get_template_part('template-parts/job/modal/remove_job_application_modal', null, [
    'id' => 'im_customer_remove_job_application_modal',
    'job_id' => $job_id,
    'post_action_name' => 'im_customer_remove_job_application',

  ]); ?>
  <!-- /Remove Job Application Modal -->

  <?php if ($worker_has_completions) { ?>
    <?php get_template_part('template-parts/base/modal/form_head', null, [
      'id' => 'im_cancel_payment_request_modal',
      'title' => 'Cancel Payment Request'
    ]); ?>

    <div class="modal-body">
      <?php wp_nonce_field('im_customer_cancel_payment_request'); ?>
      <input type="hidden" name="job_id" value="<?= $job_id ?>">
      <p>
        Are you sure you want to cancel the payment request?<br>
        Once this action is completed, the job listing will be marked as "Incompleted."
      </p>
    </div>
    <?php get_template_part('template-parts/base/modal/form_foot', ['button_text' => 'Cancel Payment Request']); ?>
  <?php } ?>


<?php } ?>


<?php get_template_part('template-parts/base/foot'); ?>