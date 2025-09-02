<?php
add_action('wp_ajax_im_fetch_job_list', 'im_fetch_job_list');
add_action('wp_ajax_nopriv_im_fetch_job_list', 'im_fetch_job_list');

function im_fetch_job_list()
{
    global $wpdb;

    $hourly_filter = isset($_GET['job_type_hourly']) ? $_GET['job_type_hourly'] : '';
    $hourly_min_price = isset($_GET['hourly_min_price']) ? $_GET['hourly_min_price'] : 0;
    $hourly_max_price = isset($_GET['hourly_max_price']) ? $_GET['hourly_max_price'] : 0;

    $fixed_price_filter = isset($_GET['job_type_fixed_price']) ? $_GET['job_type_fixed_price'] : '';
    $fixed_price_list = isset($_GET['fixed_price_list'])  ? $_GET['fixed_price_list'] : [];

    $fixed_min_price = isset($_GET['fixed_min_price']) ? $_GET['fixed_min_price'] : '';
    $fixed_max_price = isset($_GET['fixed_max_price']) ? $_GET['fixed_max_price'] : '';

    $due_date_filter = isset($_GET['due_date'])  ? $_GET['due_date'] : '';
    $due_date_start = isset($_GET['due_date_start_date'])  ? $_GET['due_date_start_date'] : '';
    $due_date_end = isset($_GET['due_date_end_date'])  ? $_GET['due_date_end_date'] : '';

    $city_filter = isset($_GET['city'])  ? $_GET['city'] : [];
    $city_list = isset($_GET['city_list'])  ? $_GET['city_list'] : [];
    $search = isset($_GET['search']) ? $_GET['search']  : '';
    $where = '';
    $orderby = "t.post_date DESC";
    $search_sql = '';
    $filters_sql_list = [];
    $prepare_value_list = [];
    $job_type_filter_list = [];

    if (!empty($search)) {
        $search_key_sql =  '%' . $wpdb->esc_like($search) . '%';
        $search_sql = "(t.post_title LIKE '%s') OR (description.meta_value LIKE '%s')";
        $orderby = "t.post_title LIKE $search_sql DESC, t.post_date DESC";
        $prepare_value_list[] = $search_key_sql;
        $prepare_value_list[] = $search_key_sql;
    }
    if (!empty($hourly_filter)) {
        $min_sql = !empty($hourly_min_price) ? "price.meta_value >= %d" : '';
        $max_sql = !empty($hourly_max_price) ? "price.meta_value <= %d" : '';
        $hourly_filter_sql = '';

        if (!empty($min_sql) && !empty($max_sql)) {
            $hourly_filter_sql .= $min_sql . ' AND ' . $max_sql;
            $prepare_value_list[] = $hourly_min_price;
            $prepare_value_list[] = $hourly_max_price;
        } else {
            if (!empty($min_sql)) {
                $hourly_filter_sql .= $min_sql;
                $prepare_value_list[] = $hourly_min_price;
            } else if (!empty($max_sql)) {
                $hourly_filter_sql .= $max_sql;
                $prepare_value_list[] = $hourly_max_price;
            }
        }
        if (!empty($hourly_filter_sql)) {
            $job_type_filter_list[] = "job_type.meta_value = 'hourly_rate' AND " . $hourly_filter_sql;
        }
    }
    if (!empty($fixed_price_filter)) {
        $fixed_price_filter_sql_list = [];
        $fixed_price_sql_map = [
            'less_than_100' => 'price.meta_value < 100',
            '100_to_500' => 'price.meta_value >= 100 AND price.meta_value <= 500',
            '500_to_1000' =>  'price.meta_value >= 500 AND price.meta_value <= 1000',
            '1000_to_5000' =>  'price.meta_value >= 1000 AND price.meta_value <= 5000',
            'greater_than_5000' => 'price.meta_value >= 5000',
        ];
        $fixed_price_filter_sql_list = array_map(function ($range) use ($fixed_price_sql_map) {
            return $fixed_price_sql_map[$range];
        }, $fixed_price_list);

        $min_sql = !empty($fixed_min_price) ? "price.meta_value >= %d" : '';
        $max_sql = !empty($fixed_max_price) ? "price.meta_value <= %d" : '';

        if (!empty($min_sql) && !empty($max_sql)) {
            $fixed_price_filter_sql_list[] = $min_sql . ' AND ' . $max_sql;
            $prepare_value_list[] = $fixed_min_price;
            $prepare_value_list[] = $fixed_max_price;
        } else {
            if (!empty($min_sql)) {
                $fixed_price_filter_sql_list[] = $min_sql;
                $prepare_value_list[] = $fixed_min_price;
            } else if (!empty($max_sql)) {
                $fixed_price_filter_sql_list[] = $max_sql;
                $prepare_value_list[] = $fixed_max_price;
            }
        }
        if (!empty($fixed_price_filter_sql_list)) {
            $fixed_price_sql = implode(' OR ', array_map(function ($filter) {
                return '(' . $filter . ')';
            }, $fixed_price_filter_sql_list));
            $fixed_price_sql = "job_type.meta_value = 'fixed_price' AND " . $fixed_price_sql;
            $job_type_filter_list[] = $fixed_price_sql;
        }
    }
    if (!empty($job_type_filter_list)) {
        $job_type_sql = '';
        if (count($job_type_filter_list) > 1) {
            $job_type_sql = "(" . implode(") OR (", $job_type_filter_list) . ')';
        } else {
            $job_type_sql = $job_type_filter_list[0];
        }
        $filters_sql_list[] = $job_type_sql;
    }
    if (!empty($due_date_filter)) {
        if (!empty($due_date_start) && !empty($due_date_end)) {
            $filters_sql_list[] = "DATE(due_date.meta_value) BETWEEN DATE(%s) AND DATE(%s)";
            $prepare_value_list[] = $due_date_start;
            $prepare_value_list[] = $due_date_end;
        } else {
            if (!empty($due_date_start)) {
                $filters_sql_list[] = "DATE(due_date.meta_value) >= DATE(%s)";
                $prepare_value_list[] = $due_date_start;
            } else if (!empty($due_date_end)) {
                $filters_sql_list[] = "DATE(due_date.meta_value) <= DATE(%s)";
                $prepare_value_list[] = $due_date_end;
            }
        }
    }
    if (!empty($city_filter) && !empty($city_list)) {
        $city_list = array_map(function ($city) {
            return "'" . $city . "'";
        }, $city_list);
        $city_list_sql = implode(',', $city_list);
        $filters_sql_list[] = "city.meta_value in ($city_list_sql)";
    }
    $filters_sql_list = array_map(function ($filter) {
        return '(' . $filter . ')';
    }, $filters_sql_list);
    $filters_sql = implode(' AND ', $filters_sql_list);

    if (!empty($filters_sql) && !empty($search_sql)) {
        $where = "($search_sql) AND ($filters_sql)";
    } else if (!empty($filters_sql)) {
        $where = $filters_sql;
    } else if (!empty($search_sql)) {
        $where = $search_sql;
    }
    if (!empty($prepare_value_list)) {
        $where = $wpdb->prepare($where, $prepare_value_list);
    }


    $owner_id = isset($_GET['owner_id']) ? $_GET['owner_id'] : '';
    if (!empty($owner_id)) {
        $where .= !empty($where) ? ' AND ' : '';
        $where .=  't.post_author = ' . $owner_id;
    }
    $job_status = isset($_GET['job_status']) ? $_GET['job_status'] : [];
    if (count($job_status) > 0) {
        $where .= !empty($where) ? ' AND ' : '';
        $job_status_sql =  "('" . implode("', '", $job_status) . "')";
        $where .=  'job_status.meta_value IN ' . $job_status_sql;
    }


    $find_params = [
        'limit' => 10,
        'page' => 1,
        'where' => $where,
        'orderby' => $orderby,
    ];
    $jobs = pods('job', $find_params);

    echo get_template_part('template-parts/job/list', null, ['jobs' => $jobs]);
    wp_die();
}
