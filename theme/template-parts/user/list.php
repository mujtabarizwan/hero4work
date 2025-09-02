<?php 
$users = $args['users'];
$job = $args['job'];
get_template_part('template-parts/base/alert/head');
if (!empty($users->total())) {
	while ( $users->fetch() ) {
		$name = $users->field( 'user_name' ); 
	  	$bio = $users->field( 'user_description' );	
	  	$registered_date = $users->field('user_registered');
	  	$formatted_registered_date = im_time_elapsed_string($registered_date);
	  	$user_id = $users->id();
	  	$profile_url = get_permalink(get_page_by_path('profile')) . '?user_id=' . $user_id;

	  	echo get_template_part('template-parts/user/item', null, [
	  		'name' => $name,
	  		'bio' => $bio,
	  		'registered_date' => $formatted_registered_date,
	  		'users' => $users,
	  		'user_id' => $user_id,
	  		'job' => $job,
	  		'profile_url' => $profile_url,
	  	]);
		?>
	<?php } ?>
	<?= $users->pagination( array( 'type' => 'advanced' ) ); ?>
	<?php } else {?>
	<p>No items to show</p>
<?php }?>
<?php get_template_part('template-parts/base/alert/foot'); ?>
