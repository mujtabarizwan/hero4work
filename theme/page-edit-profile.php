<?php
/**
* Template Name: Post a Job 
 *
 * @package    WPLite
 * @subpackage Templates
 * @author     Idea Maker
 * @since      1.0.0
 */

$profile_link = get_permalink(get_page_by_path('profile'));

$params = [
	'fields' => [
      'user_name', 
      'job_title',
      'user_description', 
      'city',
      'profile_image', 
      'images',
      'video_links',
      'portfolio' ],
  'fields_only' => true,
];



$user_id =  get_current_user_id();
$user = pods('user', $user_id);
$completed_profile = $user->field('completed_profile');
$stripe_user_id = $user->field('stripe_user_id');

$tab_name = isset($_GET['tabname']) ? $_GET['tabname'] : '';


  ?>

  <?php get_template_part('template-parts/base/head');?>
  <div class="col-12 mb-4">  
    <div class="d-flex row">  
      <!--<div class="d-flex align-items-center mb-4"> 
        <h1 class="pe-2 fw-bold">Account</h1>
      </div>-->
      <div class="col-lg-2 col-12"> 
        <ul class="nav nav-pills flex-lg-column" id="tab-nav" role="tablist">
          <li class="nav-item" role="presentation">
            <button class="nav-link <?=empty($tab_name) || $tab_name == 'profile' ? 'active' : ''?> w-100" data-bs-toggle="tab" data-bs-target="#details" type="button" role="tab" aria-controls="details" aria-selected="true">
              Profile 
            </button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link <?=$tab_name == 'payment' ? 'active' : ''?> w-100" data-bs-toggle="tab" data-bs-target="#payment_info" type="button" role="tab" aria-controls="payment_info" aria-selected="true">
              Payment
            </button>
          </li>
        </ul>
      </div>
      <div class="col-lg-9 col-12"> 
      <div class="tab-content" id="tab-content">
        <div class="tab-pane fade <?=empty($tab_name) || $tab_name == 'profile' ? 'active show' : ''?>" id="details" role="tabpanel" aria-labelledby="details-tab">
          <form action="" method="POST">
          <div class="card"> 
            <div class="card-header d-flex align-items-center">
                <h3 class="fw-bold mb-0 me-2">Profile Details</h3>
                <?php if (!empty($completed_profile)){?>
                <a class="text-decoration-none" href="<?=$profile_link?>">
                    (View)
              </a>
                <?php } ?>
            </div>
            <div class="card-body">
                <?php wp_nonce_field( 'im_profile'); ?>
                <?=$user->form($params)?>
				
                <div class="row">
                  <div class="col-6"><?=$user->form(['fields_only' => true, 'fields' => 'x_link'])?></div>
                  <div class="col-6"><?=$user->form(['fields_only' => true, 'fields' => 'facebook_link'])?></div>
                </div>
                <div class="row">
                  <div class="col-6"><?=$user->form(['fields_only' => true, 'fields' => 'instagram_link'])?></div>
                  <div class="col-6"><?=$user->form(['fields_only' => true, 'fields' => 'youtube_link'])?></div>
                </div>
                <div>
            </div>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-lg btn-primary my-2">Save Profile</button>
             </div>
          </div> 
          </form>
        </div>
        <div class="tab-pane fade <?=$tab_name == 'payment' ? 'active show' : ''?>" id="payment_info" role="tabpanel" aria-labelledby="payment_info-tab">
          <div class="card">
            <div class="card-header">
              <h3 class="fw-bold mb-0">Payment Information</h3>
            </div>
            <div class="card-body"> 
              <p>We use Stripe to handle job payments between workers and customers.<br>  
                <?php if (!empty($stripe_user_id)) {?>
                  <b class="text-success"> You are currently connected to Stripe.</b>
                <?php } else { ?>
                  Please connect your stripe account to apply for or to post a job.</p>
                  <a href="<?=im_stripe_get_oauth_url()?>" class="btn btn-primary">Connect to Stripe</a>
                <?php } ?>
            </div>
          </div>
        </div>
      </div>
       </div>
    </div>
  </div>
    <script src="https://js.stripe.com/v3/"></script>
    <script defer>
      if (false) {

      const public_key = 'pk_test_51LiRtwE2ufdIbBSjkV50W0rRBKQJOlKdct4nxThPBUDTZdqEItjd1WhtjJkirIsa6jKimf4doTRpjV3EyVx7L46R00vRGOCuei';
      const stripe = Stripe(public_key);
      console.log(stripe)
// Custom styling can be passed to options when creating an Element.
      const style = {
        base: {
    // Add your base input styles here. For example:
          fontSize: '16px',
          color: '#32325d',
        },
      };


const appearance = { /* appearance */ };
const options = { layout: 'accordion', /* options */ };
      const elements = stripe.elements({appearance });
      const paymentElement = elements.create('card', {style});
      paymentElement.mount('#payment-element');
      }
    </script>
<?php get_template_part('template-parts/base/foot');?>
