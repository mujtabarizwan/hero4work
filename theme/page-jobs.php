<?php

$cities = im_city_list();
get_template_part('template-parts/base/head'); ?>
<div class="col-12">
	<form class="mb-4" action="" method="POST" id="job_list_search_form">
		<div class="input-group">
			<span class="input-group-text">
				<i class="bi bi-search"></i>
			</span>
			<input type="search" name="search" class="form-control" placeholder="Search">
		</div>
	</form>
</div>
<div class="col-lg-4 col-12">

	<form action="" method="POST" id="job_list_filter_form">
		<legend class="h3 fw-bold mb-4">Filters</legend>
		<input type="hidden" name="job_status[]" value="open">
		<section class="mb-4">
			<h5 class="mb-3">Job Type</h5>
			<ul class="nav flex-colum">
				<li>
					<div class="ps-0 form-check">
						<input type="checkbox" name="job_type_hourly" id="job_type_hourly">
						<label class="form-check-label" for="job_type_hourly">
							Hourly
						</label>
					</div>
					<ul class="ps-3 nav flex-colum">
						<li>
							<div class="d-flex align-items-center mb-3 gap-3">
								<div class="d-flex justify-content-between gap-3">
									<div class="input-group">
										<span class="input-group-text">$</span>
										<input type="number" class="form-control" name="hourly_min_price" placeholder="Min" aria-label="Amount (to the nearest dollar)">
										<span class="input-group-text">/hr</span>
									</div>
									<div class="input-group">
										<span class="input-group-text">$</span>
										<input type="number" class="form-control" name="hourly_max_price" placeholder="Max" aria-label="Amount (to the nearest dollar)">
										<span class="input-group-text">/hr</span>
									</div>
								</div>
							</div>
						</li>
					</ul>
				</li>
			</ul>
			<ul class="nav flex-colum">
				<li>
					<div class="ps-0 form-check">
						<input type="checkbox" name="job_type_fixed_price" id="job_type_fixed_price">
						<label class="form-check-label" for="job_type_fixed_price">
							Fixed-Price
						</label>
					</div>
					<ul class="ps-3 nav flex-column">
						<li>
							<div class="ps-0 form-check">
								<input type="checkbox" name="fixed_price_list[]" id="fixed_price_list" value="less_than_100">
								<label class="form-check-label" for="fixed_price_list[]">
									Less than $100
								</label>
							</div>
						</li>
						<li>
							<div class="ps-0 form-check">
								<input type="checkbox" name="fixed_price_list[]" id="fixed_price_list" value="100_to_500">
								<label class="form-check-label" for="fixed_price_list[]">
									$100 to $500
								</label>
							</div>
						</li>
						<li>
							<div class="ps-0 form-check">
								<input type="checkbox" name="fixed_price_list[]" id="fixed_price_list" value="500_to_1000">
								<label class="form-check-label" for="fixed_price_list[]">
									$500 to $1K
								</label>
							</div>
						</li>
						<li>
							<div class="ps-0 form-check">
								<input type="checkbox" name="fixed_price_list[]" id="fixed_price_list" value="1000_to_5000">
								<label class="form-check-label" for="fixed_price_list[]">
									$1K to $5K
								</label>
							</div>
						</li>
						<li>
							<div class="ps-0 form-check">
								<input type="checkbox" name="fixed_price_list[]" id="fixed_price_list" value="greater_than_5000">
								<label class="form-check-label" for="fixed_price_list[]">
									$5K +
								</label>
							</div>
						</li>
						<li>
							<div class="d-flex align-items-center mb-3 gap-3">
								<input type="checkbox" name="job_type">
								<div class="d-flex justify-content-between gap-3">
									<div class="input-group">
										<span class="input-group-text">$</span>
										<input type="text" class="form-control" name="fixed_min_price" placeholder="Min" aria-label="Amount (to the nearest dollar)">
									</div>
									<div class="input-group">
										<span class="input-group-text">$</span>
										<input type="text" class="form-control" name="fixed_max_price" placeholder="Max" aria-label="Amount (to the nearest dollar)">
									</div>
								</div>
							</div>
						</li>
					</ul>

				</li>
			</ul>
		</section>
		<section class="mb-4">
			<div class="ps-0 form-check">
				<input type="checkbox" name="due_date" id="due_date">
				<label class="form-check-label" for="due_date">
					Due Date
				</label>
			</div>
			<div class="ps-3 d-flex justify-content-between">

				<div class="form-control-container">
					<label for="due_date_start_date">From</label>
					<input type="date" name="due_date_start_date" class="form-control">
				</div>
				<div class="form-control-container">
					<label for="due_date_end_date">to</label>
					<input type="date" name="due_date_end_date" class="form-control">
				</div>

			</div>
		</section>
		<section class="mb-4">
			<div class="ps-0 form-check">
				<input type="checkbox" name="city" id="city">
				<label class="form-check-label" for="city">
					City
				</label>
			</div>
			<div class="dropdown">
				<button type="button" class="btn btn-outline-primary dropdown-toggle w-100 text-start" data-bs-toggle="dropdown" aria-expanded="false" data-bs-auto-close="outside">
					Select Cities
				</button>
				<ul class="dropdown-menu overflow-auto mt-2" style="max-height: 300px;">
					<?php foreach ($cities as $city) { ?>
						<li class="px-3 py-2">
							<label>
								<input type="checkbox" name="city_list[]" value="<?= strtolower($city) ?>">
								<?= $city ?>
							</label>
						</li>
					<?php } ?>
				</ul>
			</div>
		</section>
	</form>
</div>
<div class="col-lg-8 col-12">
	<?php get_template_part('template-parts/base/card/async-content', null, [
		'id' => 'im_job_list',
	]); ?>
</div>



<?php get_template_part('template-parts/base/foot'); ?>