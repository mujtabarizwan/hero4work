<?php 
extract($args);
$status_map = [
	'jobs_in_progress' => [
		'label' => 'In Progress',
		'color' => 'warning',
	] ,
	'incompleted' => [
		'label' => 'Incomplete',
		'color' => 'danger',
	],
	'canceled' => [
		'label' => 'Canceled',
		'color' => 'danger',
	],
	'completed' => [
		'label' => 'Completed',
		'color' => 'success',
	],
];
$user_id = get_current_user_id();
?>
<a href="<?=$job_view_url?>" class="card text-decoration-none mb-4" title="View this job details">
	  <div class="card-header d-flex justify-content-between">
	  	<small> Posted <?= $formatted_post_date ?> </small>
	  	<?php if ($job_type == 'fixed_price') {?>
		  	<small><?php echo $jobs->display('job_type') ?>: <b><?php echo $jobs->display('price')?></b></small>
	  	<?php } else { ?>
	  		<small><?php echo $jobs->display('job_type') ?>: <b><?php echo $jobs->display('price')?>/hr</b></small>
	  	<?php } ?>
	  </div>
	  <div class="card-body">
	    <h4 class="fw-bold">
	    	<?=$title?>
		    <?php if (!empty($job_status) && !empty($show_job_status)) {?>
	  			<small class="ms-2 rounded-pill btn btn-sm mr-2 btn-<?=$status_map[$job_status]['color']?>"><?=$status_map[$job_status]['label']?></small>
		  	<?php }?>
		 </h4>
	  	<small><?php echo $jobs->display('due_date')?></small>
	    <p class="card-text mt-3"><?=$description?></p>
	  </div>
	  <?php if (!empty($job_offer) && $job_offer->is('request_status', 'on_review')) {?>
	  	<div class="card-footer">
		  	<a href="javascript:;" class="btn btn-primary d-flex align-items-center me-3"  data-bs-toggle="modal" data-bs-target="#im_view_job_offer_modal" data-user-id="<?=$user_id?>" data-job-id="<?=$job_id?>" data-message="<?php $job_offer->display('request_message')?>">
		      <i class="bi bi-bookmark-check me-2"></i>
	     	View Job Offer 
	      </a>
      </div>
	  <?php } ?>

	</a>