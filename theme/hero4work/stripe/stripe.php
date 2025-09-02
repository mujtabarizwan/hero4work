<?php 

require_once THEME_DIR_PATH . '/hero4work/stripe/constants.php';

add_action( 'template_redirect', 'im_stripe_on_redirect');
function im_stripe_on_redirect() {
	if (get_query_var('pagename') === 'stripe-oauth-success' && is_user_logged_in()) {
		$code = isset($_GET['code']) ? $_GET['code'] : '';
		$state = isset($_GET['state']) ? $_GET['state'] : '';
		im_stripe_handle_oauth_success($code, $state);
	}
	if (get_query_var('pagename') === 'stripe-payment-success' && is_user_logged_in()) {
		$job_id = isset($_GET['job_id']) ? $_GET['job_id'] : '';
		if (empty($job_id)) {
			im_redirect();
		}
		$job = pods('job', $job_id);
		if (!$job->exists()) {
			im_redirect();
		}

		$job_owner_id = $job->field('author');
		$current_worker_id = $job->field('current_worker.ID');
		$job_completion_request = im_get_job_completion_request($job_id, $current_worker_id, $job_owner_id, 'on_review');
		if ($job_completion_request->total() > 0) {
			$job_completion_request->fetch();
			$job_completion_request->save([
				'request_status' => 'accepted',
			]);
			$job->save([
				'job_status' => 'completed',
			]);
			im_push_alert('This job has been completed. Your payment has been successfully transferred.', 'success');
		}
		wp_redirect(get_permalink($job_id));
		exit();
	}
}

//Adds the custome '/stripe-oauth-success' endpoint to handle the redirect callback from stripe connect
add_action( 'init', 'im_stripe_rewrite_init' );
function im_stripe_rewrite_init(){
    add_rewrite_rule(
        '^stripe-oauth-success/?$',
        'index.php?pagename=stripe-oauth-success]',
        'top' );

    add_rewrite_rule(
        '^stripe-payment-success/?$',
        'index.php?pagename=stripe-payment-success]',
        'top' );
}


function im_stripe_get_oauth_url() {
	$site_url =  get_site_url();
	$current_user = wp_get_current_user();
	$user_id = get_current_user_id();
    $email = $current_user->user_email;
    $client_id = 'ca_RhgnJd3eoD90LT5AOd4tYS8YFXKRYYVX';
    $state = urlencode(base64_encode(IM_STRIPE_STATE_SECRET_KEY . $user_id));
	$query = http_build_query([
		'response_type' =>  'code',
		'client_id' => $client_id,
		'scope' => 'read_write',
		'redirect_uri' =>  $site_url . '/stripe-oauth-success/',
		'stripe_user[email]' =>  $email,
		'stripe_user[country]' => '',
		'state' => $state,
	]);
	return 'https://connect.stripe.com/oauth/authorize?' . $query;
}
function im_stripe_handle_oauth_success($code, $state)  {
	if (!empty($code) && !empty($state)) {
		 try {

	 	\Stripe\Stripe::setApiKey(IM_STRIPE_API_KEY_SECRET);

        $resp = \Stripe\OAuth::token([
            'grant_type' => 'authorization_code',
            'code' => $code,
        ]);
        $stripe_user_id =  $resp->stripe_user_id;
        $user_id = base64_decode(urldecode($state));
        $user_id = str_replace(IM_STRIPE_STATE_SECRET_KEY, '', $user_id);
        $pods = pods('user', $user_id);
        $pods->save([
        	'stripe_user_id' => $stripe_user_id,
        ]);
        im_push_alert('Your stripe account has been connected successfully.', 'success');
        /*
        \Stripe\Account::update([
        	'stripe_user_id' => $stripe_user_id,
        	'metadata' => [
        		'user_id' => $user_id,
        		'user_email' => $email
        	],
        ]);
	        */
	    } catch (\Stripe\Exception\OAuth\OAuthErrorException $e) {
	    	im_push_alert('Error: ' . $e->getMessage());
	    }

	} else if (isset($_GET['error'])) {
	    // The user was redirect back from the OAuth form with an error.
	    $error = $_GET['error'];
	    $error_description = $_GET['error_description'];
	    $message = '<p>Error: code=' . \htmlspecialchars($error, \ENT_QUOTES) . ', description=' . \htmlspecialchars($error_description, \ENT_QUOTES) . "</p>\n";
	    $message .="<p>Click <a href=\"?\">here</a> to restart the OAuth flow.</p>\n";
	    im_push_alert($message);
	} elseif (isset($_GET['deauth'])) {
    // Deauthorization request
	    $accountId = $_GET['deauth'];
	    try {
	        \Stripe\OAuth::deauthorize([
	            'stripe_user_id' => $accountId,
	        ]);
	    } catch (\Stripe\Exception\OAuth\OAuthErrorException $e) {
	        im_push_alert('Error: ' . $e->getMessage());
	    }

	    echo '<p>Success! Account <code>' . \htmlspecialchars($accountId, \ENT_QUOTES) . "</code> is disconnected.</p>\n";
	    echo "<p>Click <a href=\"?\">here</a> to restart the OAuth flow.</p>\n";
	} else {
	    im_push_alert("Could not connect to your Stripe account.");
	}
    im_redirect('profile');
}

function im_stripe_handle_customer_payment_intent($job_id, $should_pay_alternative_amount = false) {
	$job = pods('job', $job_id);
	if (!$job->exists()) {
		im_redirect();
	}

	$customer_id = get_current_user_id(); 
	$worker_id = $job->field('current_worker.ID');



	$job_ownwer_id = $job->field('author');
	$job_worker_id = $job->field('current_worker.ID');
	
	if ($job_ownwer_id != $customer_id)  {
		im_redirect();
	}

	$job_completion_request = im_get_job_completion_request($job_id, $worker_id, $customer_id, 'on_review');
	if ($job_completion_request->total() > 0) {
		$job_completion_request->fetch();
	} else {
		im_redirect();
	}

	$job_price = $job->field('price');
	$job_title = $job->field('title');

	$alternative_payment_amount = $job_completion_request->field('payment_amount');
	$alternative_payment_amount = empty($alternative_payment_amount) ? $job_price : $alternative_payment_amount;



	$worker = pods('user', $worker_id);
	$worker_stripe_id = $worker->field('stripe_user_id');

	$payment_amount = !$should_pay_alternative_amount ? $job_price :  $alternative_payment_amount;
	$payment_amount = bcmul($payment_amount, 100); // to cents 
	$application_fee_amount = $payment_amount * 0.07; //7%

	$success_redirect_url = get_site_url() . '/stripe-payment-success?job_id=' . $job_id;
	$cancel_redirect_url = get_permalink($job_id);

	$stripe = new \Stripe\StripeClient(IM_STRIPE_API_KEY_SECRET);
	$checkout_session = $stripe->checkout->sessions->create([
		'line_items' => [
			[
				"price_data" => [
					'currency' => 'usd',
					'product_data' => [
						'name' => $job_title,
					],
					'unit_amount' => $payment_amount,
				],
				'quantity' => 1,
			]
		],
		'metadata' => [
			'listing_id' => $job_id,
			'worker_id' => $worker_id,
			'customer_id' => $customer_id,

		],
		'payment_intent_data' => [
			'application_fee_amount' => $application_fee_amount,
			'transfer_data' => [
				'destination' => $worker_stripe_id,
			]
		],
		'mode' => 'payment',
		'success_url' => $success_redirect_url,
		'cancel_url' => $cancel_redirect_url,

	]);
	wp_redirect($checkout_session->url);
	exit();

}
/*

add_action('init', function () {
$success_redirect_url = get_site_url() . '/job-payment-success';
	$cancel_redirect_url = get_permalink(140);
	$worker_stripe_id = 'acct_1Qwh8VE8eylnT16y';

	$stripe = new \Stripe\StripeClient(IM_STRIPE_API_KEY_SECRET);
	$checkout_session = $stripe->checkout->sessions->create([
		'line_items' => [
			[
				"price_data" => [
					'currency' => 'usd',
					'product_data' => [
						'name' => 'Test Session',
					],
					'unit_amount' =>  '4000',
				],
				'quantity' => 1,
			]
		],
		'metadata' => [
			'listing_id' => 1,
			'worker_id' => 1,
			'customer_id' => 2,

		],
		'payment_intent_data' => [
			'application_fee_amount' => '400',
			'transfer_data' => [
				'destination' => $worker_stripe_id,
			]
		],
		'mode' => 'payment',
		'success_url' => $success_redirect_url,
		'cancel_url' => $cancel_redirect_url,

	]);
	var_dump($checkout_session->url);

});
*/
/*
add_filter( 'template_include', 'im_template_include', 99 );
function im_template_include( $template ) {
    if ( is_page( 'job-list' )  ) {
        $new_template = locate_template( array( 'page-profile.php' ) );
        if ( '' != $new_template ) {
            return $new_template ;
        }
    }
    return $template;
}
*/
/*
add_filter( 'query_vars', 'wpse26388_query_vars' );
function wpse26388_query_vars( $query_vars ){
    $query_vars[] = 'property_id';
    return $query_vars;
}
*/
/*
add_action('init', 'x_add_rewrite_rule');
   function x_add_rewrite_rule(){
   // add_rewrite_rule(REGEX url, location, priority (i.e. top is before other rewrite rules)
   //basically tell wordress to add a query var if sidebar is added to url. change sidebar to what you want your link to be.
   // i set up a custom post type to make this work called custompostype..it does nothing but just to give post_type a value. 
   add_rewrite_rule('^sidebar?','index.php?pagename=sidebar&is_sidebar_page=1','top');
}

// register a query var
add_action('query_vars','market_set_query_var');
function market_set_query_var($vars) {
   array_push($vars, 'is_sidebar_page');
   return $vars;
}

// associate a template with your quer_var 
add_filter('template_include', 'market_include_template', 1000, 1);
function market_include_template($template){
    if(get_query_var('is_sidebar_page')){
    $new_template = locate_template( array( 'page-profile.php' ) ); // change this path to your file 
if(file_exists($new_template))
    $template = $new_template;
} 
return $template;
}
*/