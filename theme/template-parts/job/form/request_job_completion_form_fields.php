<?php wp_nonce_field( 'im_worker_request_job_completion'); ?>
<input type="hidden" name="job_id" value="<?=$job_id?>">
<input type="hidden" name="applicant_id" value="">
<div class="card bg-light shadow-none mb-3"> 
	<div class="card-body"> 
		<h5 class="fw-bold">Details:</h5>
		<ul class="nav flex-column">
			<li>Title: <?=$title?></li>
			<li>Customer: <?=$user_name?></li>
			<li>City: <?=$user_city?></li>
			<li>Type: <?=$job_type?></li>
			<li>Price: <?=$price?></li>
		</ul>
	</div>
</div>
<p>We will send a completion request to <b><?=$user_name?></b>.<br>
	After your request is accepted, you will receive the agreed payment.<br>  
	You request an alternative payment amount for your work.
</p>
<div class="input-group mb-3">
	<span class="input-group-text">$</span>
	<input type="number" class="form-control" name="payment_amount" placeholder="<?=$price?>">
</div>