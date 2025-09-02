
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
	['title', 'description', 'city', 'images', 'video_links', 'job_type', 'price'],
  'fields_only' => true,
];
$job = pods('job');
?>
<?php get_template_part('template-parts/base/head');?>
<div class="col-12 mb-4">  
  <h1 class="mb-4 fw-bold">Post a Job</h1>
  <form action="" method="POST">
    <?php wp_nonce_field( 'im_job_create'); ?>
    <?=$job->form($params)?>
    <button type="submit" class="btn btn-lg btn-primary mt-4">Post Job</button>
  </form>
</div>
<?php get_template_part('template-parts/base/foot');?>
