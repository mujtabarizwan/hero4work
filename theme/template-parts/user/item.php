
<?php 
extract($args);
$is_hired = false;
$job_id = '';
$is_applicant = false;
$is_job_owner = false;
if ($job) {
  $job_id = $job->id();
  $current_worker_id = $job->field('current_worker.ID');
  $applicant_list = $job->field('applicant_list.ID');
  $job_status = $job->field('job_status');
  $current_user_id = get_current_user_id();
  $is_job_owner = $job->field('author') == $current_user_id;
  $is_hired = $current_worker_id == $user_id;
  $cancellation_application_action = $is_job_owner ? 'im_customer_remove_job_application' : 'im_worker_remove_job_application';
  $is_applicant = in_array($user_id, $applicant_list);
}
?>
<div class="card text-decoration-none mb-4" title="View this job details">
  <div class="card-header d-flex justify-content-between">
  	<small>Joined <?= $registered_date ?></small>
  </div>
  <div class="card-body">
    <h4 class="fw-bold">
    	<?=$name?>
	 </h4>
    <p class="card-text mt-3"><?=$bio?></p>
  </div>
  <div class="card-footer d-flex align-items-center"> 
    <div class="d-flex align-items-center me-auto">
    <?php if ($is_applicant && empty($is_hired)) {?>
      <a href="javascript:;" class="btn btn-primary d-flex align-items-center me-3"  data-bs-toggle="modal" data-bs-target="#im_create_job_offer_modal" data-user-id="<?=$user_id?>"  data-user-name="<?=$name?>" data-job-id="<?=$job_id?>">
      <i class="bi bi-bookmark-check me-2"></i>
      Send a Job Offer
      </a>
    <?php } ?>
    <?php if (false && !empty($is_hired) && $job_status == 'in_progress') {?>
    <a href="javascript:;" class="btn btn-danger d-flex align-items-center me-3"  data-bs-toggle="modal" data-bs-target="#im_request_job_cancellation_modal" data-user-name="<?=$name?>"  data-user-id="<?=$user_id?>" data-job-id="<?=$job_id?>">
      <i class="bi bi-file-earmark-x me-2"></i>
      Request Job Cancellation
    </a>
    <?php } ?>
    <?php if ($is_job_owner && $is_applicant && empty($is_hired) && $job_status == 'open') {?>
    <a href="javascript:;" class="btn btn-outline-danger d-flex align-items-center me-3"  data-bs-toggle="modal" data-bs-target="#im_customer_remove_job_application_modal" data-user-name="<?=$name?>"  data-user-id="<?=$user_id?>" data-job-id="<?=$job_id?>">
      <i class="bi bi-file-earmark-x me-2"></i>
      Remove Application 
    </a>
    <?php } ?>
    </div>
    <a href="<?=$profile_url?>" class="btn btn-outline-primary d-flex align-items-center">
      <i class="bi bi-person me-2"></i>
      View Applicant 
    </a>
  </div>
</div>