
IM.defineContentLoader  = (container) => {
	container = document.querySelector(container);
	let controller;
	
	return async (url) => {
		if (!container) {
			return;
		}
		let parent = container.closest('.im-async-content-container'); 
		let loader = parent.querySelector('.im-async-content-loader');
		if (controller) {
			controller.abort();
		}
		controller = new AbortController();
		const signal = controller.signal;
		if (loader) {
			loader.classList.remove('d-none');
		}
		try {
			const response = await fetch(url, {signal});
			if (!response.ok) {
				throw new Error(`Response status: ${response.status}`);
			}
			const html = await response.text();
			container.innerHTML = html;
		} catch (error) {
			console.error(error.message);
		} finally {
			if (loader) {
				loader.classList.add('d-none');
			}
		}
	}
}
(function () {
	const jobFilters = document.querySelector('#job_list_filter_form');
	const jobSearch = document.querySelector('#job_list_search_form')
	let controller;

	function debounce(callback, wait) {
		let timerId;
		return (...args) => {
			clearTimeout(timerId);
			timerId = setTimeout(() => {
				callback(...args);
			}, wait);
		};
	}

	const loadJobList = IM.defineContentLoader('#im_job_list');
	async function fetchJobList() {
		let searchFormData;
		let searchQueryString = '';
		let filtersFormData;
		let filtersQueryString = '';
		if (jobSearch) {
			searchFormData = new FormData(jobSearch);
			searchQueryString = '&' + new URLSearchParams(searchFormData).toString();
		}
		if (jobFilters) {
			filtersFormData = new FormData(jobFilters); 
			filtersQueryString = '&' + new URLSearchParams(filtersFormData).toString();
		}
		const url = IM.ajaxurl + `?action=im_fetch_job_list${searchQueryString}${filtersQueryString}`;
		loadJobList(url);
	}
	if (jobFilters) {
		jobFilters.addEventListener("change", (e) => {
			fetchJobList();
		});
	}
	if (jobSearch) {

		const searchJobList = debounce(fetchJobList, 300);
		jobSearch.addEventListener("input", (e) => {
			searchJobList();
		});
	}
	fetchJobList();
})();

(function () {
	const loadPropectiveJobList = IM.defineContentLoader('#im_prospective_job_list');
	async function fetchProspectiveJobList() {
		const url = IM.ajaxurl + `?action=im_fetch_prospective_job_list`;
		loadPropectiveJobList(url);
	}
	const list = document.querySelector('#im_prospective_job_list');
	if (list) {
		list.addEventListener('click', async function (e) {
			const target = e.target;
			if (!target.hasAttribute('data-im-worker-accept-job-offer-action')) {
				return;
			}
			const offerId = target.getAttribute('data-im-offer-id') ;
			const url = IM.ajaxurl + `?action=im_worker_accept_job_offer&job_offer_id=${offerId}`;
			target.setAttribute('disabled', 'disabled');
			try {
				await fetch(url, {
					method: 'POST',
				});
			} catch(error) {
				console.error(error.message);
			} finally {
				await fetchProspectiveJobList();
			}
		});

	}
	fetchProspectiveJobList();
})();

(function () {
	/*
	const $canJobApplicationModal = document.querySelector('#cancel_job_application_modal');
	const $hireForJobModal = document.querySelector('#hire_for_job_modal');
	const $requestJobCancellationModal = document.querySelector('#request_job_cancellation_modal');
	const $sendMessageModal = document.querySelector('#send_message_modal');
	*/
	const applicantionFormModals = document.querySelectorAll('.im-application-form-modal');
	const closeActiveModal = () => {
		const $modal = document.querySelector('.modal.show')
		const bsModal = bootstrap.Modal.getInstance($modal);
		if (bsModal) {
			bsModal.hide();
		}

	}
	const loadApplicantList = IM.defineContentLoader('#applicant_list')
	const applicantListUrl = IM.ajaxurl + `?action=im_fetch_applicant_list`;
	loadApplicantList(applicantListUrl);

	applicantionFormModals.forEach(function ($modal) {
		$modal.addEventListener('show.bs.modal', event => {
			const $modal = event.target;
			const modalId = $modal.getAttribute('id');
			const $relatedTarget = event.relatedTarget;
			const userId = $relatedTarget.getAttribute('data-user-id');
			const jobId = $relatedTarget.getAttribute('data-job-id');
			const userName = $relatedTarget.getAttribute('data-user-name');
			const $modalForm = $modal.querySelector('form');
			const $applicantIdInput = $modalForm.querySelector('input[name="applicant_id"]')
			const $jobIdInput = $modalForm.querySelector('input[name="job_id"]')

			if (modalId === 'im_worker_remove_job_application_modal' || modalId === 'im_cancel_payment_request_modal') {
				return;
			}
			$modal.querySelectorAll('[data-im-user-name]').forEach(function (el) {
				el.textContent = userName;
			})

			$applicantIdInput.value = userId;
			$jobIdInput.value = jobId;

		});
		$modal.addEventListener('submit', async function (e) {
			const form = e.target;
			const modal = form.closest('.im-application-form-modal');

			const modalId = modal.getAttribute('id');

			
			if (!(modalId === 'im_customer_remove_job_application_modal' || modalId === 'im_create_job_offer_modal')) {
				return;	
			}

			e.preventDefault();
			e.stopPropagation();


			try {
				const formData = new FormData(form)
				const url = IM.ajaxurl + `?action=im_jobs`;
				const response = await fetch(url, {
					method: 'POST',
					body: formData
				});
			} catch (error) {
				console.log(error.message)
			} finally {
				loadApplicantList(applicantListUrl);
				closeActiveModal();
			}

			/*
			e.preventDefault();
			e.stopPropagation();
			const $form = e.target;
			const formData = new FormData($form);
			const url = $form.getAttribute('action');
			const response = await fetch(url, {
				method: 'POST',
				body: formData

			});
			*/
			closeActiveModal();
		})
	});

})();
