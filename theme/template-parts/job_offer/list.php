 <?php

$job_offers = $args['job_offers'];
$offer_authors = $args['offer_authors'];

get_template_part('template-parts/base/alert/head');
if ($job_offers->total() > 0) {
	while ( $job_offers->fetch() ) {
		$id = $job_offers->id();
		$author_id = $job_offers->raw('request_author.ID');
		$author = $offer_authors[$author_id];
		$author_name = $author['name'];
		$author_id = $author['id'];
		$message = $job_offers->field('request_message');
		$post_date = $job_offers->field('post_date');
		$offer_status =  $job_offers->field('request_status');
		$job_id = $job_offers->field('request_job.ID');

	  	get_template_part('template-parts/job_offer/item', null, [
	  		'id' => $id,	
	  		'author_id' => $author_id,
	  		'author_name' => $author_name,
	  		'message' => $message,
	  		'post_date' => $post_date,
	  		'offer_status' => $offer_status,
	  		'job_id' => $job_id,
	  	]);
		?>

		
	<?php } ?>
	<?= $job_offers->pagination( array( 'type' => 'advanced' ) ); ?>
<?php } else {?>
	<p>No items to show</p>
<?php } ?>
<?php get_template_part('template-parts/base/alert/foot'); ?>
