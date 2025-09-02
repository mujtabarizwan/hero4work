<?php

/**
 * The template for display blog posts page.
 *
 * @package    WPLite
 * @subpackage Templates
 * @author     Idea Maker
 * @since      1.0.0
 */

get_header();

$current_user_id = get_current_user_id();
$user_id = isset($_GET['user_id']) ? $_GET['user_id'] : $current_user_id;
$edit_profile_link = get_permalink(get_page_by_path('edit-profile'));
$user = pods('user', $user_id);
$is_owner_profile = $current_user_id == $user_id;

?>
<section class="py-5">
	<div class="container">
		<div class="row mb-4 justify-content-center justify-content-sm-start">
			<div class="col-lg-8 col-12">
				<?php if (!empty($user->field('user_name'))) { ?>
					<h1 class="mb-5 fw-bold">
						<?= $user->field('user_name') ?>
					</h1>
				<?php } ?>
				<ul class="nav nav-tabs" id="tab-nav" role="tablist">
					<li class="nav-item" role="presentation">
						<button class="nav-link active" data-bs-toggle="tab" data-bs-target="#details" type="button" role="tab" aria-controls="details" aria-selected="true">Details</button>
					</li>
					<!--<li class="nav-item"  role="presentation">
							<button class="nav-link" href="#" data-bs-toggle="tab" data-bs-target="#reviews" type="button" role="tab" aria-controls="reviews">Reviews</button>
						</li>-->
					<?php if ($is_owner_profile) { ?>
						<li class="nav-item" role="presentation">
							<button class="nav-link" data-bs-toggle="tab" data-bs-target="#my_jobs" type="button" role="tab" aria-controls="my_jobs">My Jobs</button>
						</li>
						<li class="nav-item" role="presentation">
							<button class="nav-link" data-bs-toggle="tab" data-bs-target="#prospective_jobs" type="button" role="tab" aria-controls="prospective_jobs">Prospective Jobs</button>
						</li>
					<?php } ?>
				</ul>
				<div class="tab-content  py-5" id="tab-content">
					<div class="tab-pane fade show active" id="details" role="tabpanel" aria-labelledby="details-tab">
						<header class="mb-4">
							<div class="d-flex align-items-center">
								<h2 class="fw-bold me-2">Details</h2>
								<?php if ($is_owner_profile) { ?>
									<a class="text-decoration-none" class="instagram_link" href="<?= $edit_profile_link ?>">(Edit)</a>
								<?php  } ?>
								<br>
							</div>
							<?php if (!empty($user->field('city'))) { ?>
								<b>City: </b><span><?= $user->field('city') ?></span>
							<?php } ?>
						</header>
						<?php if (!empty($user->field('user_description'))) { ?>
							<p class="mb-4"><?= $user->field('user_description') ?></p>
						<?php } ?>
						<?php $images = $user->field('images.guid'); ?>
						<?php if (!empty($images)) { ?>
							<div class="d-flex w-100 flex-wrap gap-3 mb-4">
								<?php foreach ($images as $i => $image) { ?>
									<img src="<?= $image ?>" style="aspect-ratio: 4/3; object-fit: contain; object-position: 50% 50%;" alt="Profile" class="img-thumbnail rounded w-25">
								<?php } ?>
							</div>
						<?php } ?>
					</div>
					<!--<div class="tab-pane fade" id="reviews" role="tabpanel" aria-labelledby="reviews-tab">
							<h2 class="mb-4 fw-bold">Reviews</h2>
						</div>-->
					<?php if ($is_owner_profile) { ?>
						<div class="tab-pane fade" id="my_jobs" role="tabpanel" aria-labelledby="my_jobs-tab">
							<h2 class="mb-4 fw-bold">My Jobs</h2>
							<form action="" id="job_list_filter_form" class="mb-4">
								<input type="hidden" name="owner_id" value="<?= $user_id ?>">
								<div class="d-flex align-items-center gap-3">
									<div class="position-relative btn-checkbox">
										<input class="position-absolute opacity-0 position-absolute top-0 start-0 w-100 h-100" type="checkbox" name="job_status[]" value="in_progress">
										<button class="btn rounded-pill">Jobs in Progress</button>
									</div>
									<div class="position-relative btn-checkbox">
										<input class="position-absolute opacity-0 position-absolute top-0 start-0 w-100 h-100" type="checkbox" name="job_status[]" value="completed">
										<button class="btn rounded-pill">Completed Jobs</button>
									</div>
									<div class="position-relative btn-checkbox">
										<input class="position-absolute opacity-0 position-absolute top-0 start-0 w-100 h-100" type="checkbox" name="job_status[]" value="past_jobs">
										<button class="btn rounded-pill">Incomplete Jobs</button>
									</div>
								</div>
							</form>
							<?php get_template_part('template-parts/base/card/async-content', null, [
								'id' => 'im_job_list',
							]); ?>
						</div>

						<div class="tab-pane fade" id="prospective_jobs" role="tabpanel" aria-labelledby="prospective_jobs-tab">
							<h2 class="mb-4 fw-bold">Prospective Jobs</h2>
							<?php get_template_part('template-parts/base/card/async-content', null, [
								'id' => 'im_prospective_job_list',
							]); ?>
						</div>
					<?php } ?>
				</div>
			</div>
			<div class="col-lg-4 col-12">
				<?php if (!$is_owner_profile) { ?>
					<button class="btn btn-primary btn-lg w-100 mb-4">Send A Job Offer</button>
				<?php } ?>
				<div class="article-card card">
					<a class="card-img-top">
						<img
							src="<?= !empty($user->field('profile_image.guid')) ? $user->field('profile_image.guid') : 'https://placehold.co/420x300?text=Profile Image' ?>"
							width="420"
							height="320"
							sizes="(min-width: 420px) 420px, 100vw"
							alt="Profile"
							loading="lazy"
							decoding="async"
							class="img-fluid" />
					</a>
					<div
						class="card-body"
						itemprop="text">
						<?php if ($user->field('user_name')) { ?>
							<h3 class="card-title" itemprop="headline"> <?= $user->field('user_name') ?></h3>
						<?php } ?>

						<a class="text-decoration-none" href="<?= $edit_profile_link ?>">Edit</a>
						<hr>
						<b>Social Links</b>
						<ul class="nav flex-column mt-3">
							<?php if ($user->field('x_link')) { ?>
								<li><a href="<?= $user->field('x_link') ?>">X Link</a></li>
							<?php } ?>
							<?php if ($user->field('facebook_link')) { ?>
								<li><a href="<?= $user->field('facebook_link') ?>">Facebook Link</a></li>
							<?php } ?>
							<?php if ($user->field('instagram_link')) { ?>
								<li><a href="<?= $user->field('instagram_link') ?>">Instagram Link</a></li>
							<?php } ?>
							<?php if ($user->field('youtube_link')) { ?>
								<li><a href="<?= $user->field('youtube_link') ?>">YouTube Link</a></li>
							<?php } ?>
						</ul>

					</div>
				</div>
			</div>
		</div>
		<?php if ($is_owner_profile) { ?>
			<?php get_template_part('template-parts/base/modal/form_head', null, [
				'id' => 'im_view_job_offer_modal',
				'title' => 'Job Offer'
			]); ?>

			<div class="modal-body">
				<?php wp_nonce_field('im_accept_job_offer'); ?>
				<input type="hidden" name="job_id" value="">
				<input type="hidden" name="applicant_id" value="">
				<p>You are about to accept a job offer from an employer. Once you accept the offer, you will officially be hired for the position. Please review all the details carefully before proceeding.</p>
			</div>
			<?php get_template_part('template-parts/base/modal/form_foot', null, ['button_text' => 'Accept Offer']); ?>
		<?php } ?>
</section>
<?php
get_footer();
