<?php 
	$error_alerts = im_get_error_alerts();
	$success_alerts = im_get_success_alerts();
?>

<?php foreach ($error_alerts as $alert) {?>
	<div class="sticky-top pt-3">
		<div class="alert alert-danger alert-dismissible fade show" role="alert">
		  <?=$alert?>
	    <a href="javascript:;" role="button" class="position-absolute end-0 top-middle me-3" data-bs-dismiss="alert" aria-label="Close">
	    	<i class="bi bi-x-circle"></i>
	    </a>

		</div>
	</div>
<?php } ?>
<?php foreach ($success_alerts as $alert) {?>
	<div class="sticky-top pt-3">
		<div class="alert alert-success alert-dismissible fade show" role="alert">
		  <?=$alert?>
		  <a href="javascript:;" role="button" class="position-absolute end-0 top-middle me-3" data-bs-dismiss="alert" aria-label="Close">
		  	<i class="bi bi-x-circle"></i>
		  </a>
		</div>
	</div>
<?php } ?>