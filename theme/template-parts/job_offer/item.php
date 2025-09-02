<?php 
extract($args);
$user_id = get_current_user_id();
$formatted_post_date = im_time_elapsed_string($post_date);
?>
<div class="card text-decoration-none mb-4">
	<div class="card-header d-flex justify-content-between">
		<a class="text-dark text-decoration-none" href="<?=im_get_profile_url() . '?user_id=' . $author_id?>"><b><?=$author_name?></b> Job offer
			<?php if ($offer_status == 'accepted') {?>
				<span class="badge bg-success">Accepted</span>
			<?php } ?>
		</a>
		<small> Posted <?= $formatted_post_date ?> </small>
	</div>
	<div class="card-body">
		<p class="card-text mt-3"><?=$message?></p>
	</div>
	<div class="card-footer d-flex align-items-center justify-content-between">
		<?php if ($offer_status == 'on_review') {?>
			<button data-im-worker-accept-job-offer-action class="btn btn-primary d-inline-flex align-items-center me-3 w-auto" data-im-offer-id="<?=$id?>">
				<i class="bi bi-star me-2"></i>
				Accept Offer	
			</button>	
		<?php } ?>
		<a class="btn ms-auto btn-outline-primary" href="<?=get_permalink($job_id)?>">View Job</a>

	</div>
</div>

