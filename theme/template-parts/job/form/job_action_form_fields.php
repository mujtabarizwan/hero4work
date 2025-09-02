
<?php 
extract($args);
wp_nonce_field($post_action_name); ?>
<input type="hidden" name="job_id" value="<?=$job_id?>">
<input type="hidden" name="applicant_id" value="<?=$user_id?>">
<p class="mb-0"><?=$body_text?></p>
