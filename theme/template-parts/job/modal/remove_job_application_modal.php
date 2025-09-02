<?php 
extract($args);

get_template_part('template-parts/base/modal/form_head', null, ['id' => !empty($id) ? $id : 'im_remove_job_application_modal', 'title' => 'Cancel Job Application']);?>
<div class="modal-body">
<?php get_template_part('template-parts/job/form/job_action_form_fields', null, [
	'job_id' => $job_id,
	'user_id' => @$user_id,
	'body_text' => !empty($body_text) ? $body_text : 'Are you want to cancel this job application?',
	'post_action_name' => !empty($post_action_name) ? $post_action_name : 'im_worker_remove_job_application',
]);?>
</div>
<?php get_template_part('template-parts/base/modal/form_foot');?>
