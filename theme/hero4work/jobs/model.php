<?php
function im_get_applicant_list_ids($job_id)
{
    $job = pods('job', $job_id);
    $applicant_list = $job->field('applicant_list');
    $applicant_list_ids = array_map(function ($user) {
        return $user['ID'];
    }, $applicant_list);
    return $applicant_list_ids;
}
function im_is_applicant($job_id, $user_id)
{
    $applicant_list_ids = im_get_applicant_list_ids($job_id);
    return in_array($user_id, $applicant_list_ids);
}
