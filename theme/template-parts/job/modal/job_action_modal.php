<?php
	extract($args);
 get_template_part('template-parts/base/modal/form_head', null, ['id' => $id, 'title' => $title]);
 ?>
<div class="modal-body">
<?php get_template_part('template-parts/job/form/job_action_form_fields', null, [
	'job_id' => $job_id,
	'user_id' => @$user_id,
	'body_text' => !empty($body_text) ? $body_text : '',
	'post_action_name' => $post_action_name,
]);?>
</div>
<?php get_template_part('template-parts/base/modal/form_foot');?>
