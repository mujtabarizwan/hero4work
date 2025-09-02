<?php 
$jobs = $args['jobs'];
$job_offer_map = isset($args['job_offer_map']) ? $args['job_offer_map'] : [];
$show_job_status = @$args['show_job_status'];
if (!empty($jobs->total())) {
	while ( $jobs->fetch() ) {
		$job_id = $jobs->id();
		$title = $jobs->field( 'title' ); 
	  	$job_type = $jobs->field( 'job_type' );	
	  	$description = $jobs->field( 'description' );
	  	$price = $jobs->field('price');
	  	$post_date = $jobs->field('post_date');
	  	$author_id = $jobs->field('author');
	  	$author = get_userdata($author_id);
	  	$formatted_post_date = im_time_elapsed_string($post_date);
	  	$job_view_url = get_permalink($jobs->field('ID'));
	  	$job_status = $jobs->field('job_status');
	  	$applicant_list = $jobs->field('applicant_list');
	  	$job_offer = @$job_offer_map[$job_id];


	  	get_template_part('template-parts/job/item', null, [
	  		'jobs' => $jobs,
	  		'title' => $title,
	  		'job_type' => $job_type,
	  		'description' => $description,
	  		'price' => $price,
	  		'post_date' => $post_date,
	  		'author_id' => $author_id,
	  		'formatted_post_date' => $formatted_post_date,
	  		'job_view_url' => $job_view_url,
	  		'job_status' => $job_status,
	  		'applicant_list' => $applicant_list,
	  		'show_job_status' => $show_job_status,
	  		'job_offer' => $job_offer,
	  	]);
		?>

		
	<?php } ?>
	<?= $jobs->pagination( array( 'type' => 'advanced' ) ); ?>
<?php } else {?>
	<p>No items to show</p>
<?php }?>
