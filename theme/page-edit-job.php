
<?php
/**
* Template Name: Post a Job 
 *
 * @package    WPLite
 * @subpackage Templates
 * @author     Idea Maker
 * @since      1.0.0
 */
$params = [
	'fields' => 
	['title', 'description', 'city', 'images', 'video_links', 'price', 'payment_rate'],
  'fields_only' => true,
];
$job_id = isset($_GET['job_id']) ? $_GET['job_id'] : '-1';
$job = pods('job', $job_id);
?>
<?php get_template_part('template-parts/base/head');?>
<div class="col-12 mb-4">  
  <form action="" method="POST" class="pods-submittable pods-form">
  	<div class="pods-submittable-fields">
	    <h2 class="mb-4 card-title">Edit Job</h2>
	    <?php wp_nonce_field( 'im_job_update'); ?>
	    <input type="hidden" name="job_id" value="<?=$job_id?>">

	    <?=$job->form($params)?>
	    <button type="submit" class="btn btn-lg btn-primary mt-4 pods-submit-button">Save Job</button>
	  </form>
  </div>
</div>
<?php get_template_part('template-parts/base/foot');?>