
<div class="d-flex flex-column">
	<div class="card">
		<div class="card-header d-flex justify-content-center">
			<h1>Sign Up</h1>
		</div>
		<div class="card-body d-flex justify-content-center">
			<form class="w-100" name="signup_form" id="signup_form" action="" method="post">
				<?php wp_nonce_field( 'im_signup'); ?>
				<div class="mb-3">
					<label class="form-label" for="user_email">Email</label>
					<input class="form-control w-100" required type="email" name="user_email" id="user_email" value="" />
				</div>
				<div class="mb-3">
					<label for="user_password" class="form-label">Password</label>
					<input type="password" required class="form-control" name="user_password" id="user_password"  value="" />
				</div>
				<div class="mb-3">
					<label for="user_password_confirm" class="form-label">Password Confirm</label>
					<input type="password" required class="form-control" name="user_password_confirm" id="user_password_confirm"  value="" />
				</div>
				<!--<div class="mb-4">
					<label for="" class="mb-2">Payment Details</label>
					<div class="card bg-light shadow-none">
						<div class="card-body">
								<div id="payment-element"></div>
		            </div>
            </div>
          </div>-->
				<div class="mb-3 d-flex align-items-center">
					<input type="submit" name="wp-submit" id="wp-submit" class="btn btn-primary" value="Sign Up" />
				</div>
			</form>
		</div>
	</div>
	<a class="align-self-end fw-bold mt-4 text-decoration-none" title="Register new account" href="<?=im_get_login_url()?>">Already have an account?</a>
</div>

<!--<script src="https://js.stripe.com/v3/"></script>
    <script defer>

    	(function () {

		  const public_key = 'pk_test_51LiRtwE2ufdIbBSjkV50W0rRBKQJOlKdct4nxThPBUDTZdqEItjd1WhtjJkirIsa6jKimf4doTRpjV3EyVx7L46R00vRGOCuei';

		  const stripe = Stripe(public_key);
		  const options = {
			  mode: 'setup',
			  currency: 'usd',
			  paymentMethodCreation: 'manual',
			  // Fully customizable with appearance API.
			  appearance: {},
			};

		// Set up Stripe.js and Elements to use in checkout form
		const elements = stripe.elements(options);

		// Create and mount the Payment Element
		const paymentElementOptions = { layout: 'accordion'};
		const paymentElement = elements.create('payment', paymentElementOptions);
		paymentElement.mount('#payment-element');

			// Custom styling can be passed to options when creating an Element.
		  /*
		  const style = {
		    base: {
		    // Add your base input styles here. For example:
		      fontSize: '16px',
		      color: '#32325d',
		    },
		  }
		  const appearance = {};
		  const options = { layout: 'accordion',};
  const elements = stripe.elements({appearance });
	  const paymentElement = elements.create('card', {style});
	  paymentElement.mount('#payment-element');
	  	*/
		const $form =  document.querySelector('#signup_form');
	  	if (!$form) {
	  		return;
	  	}
	  	$form.addEventListener('submit', async function (e) {
	  		e.preventDefault();
	  		e.stopPropagation();
	  		const additionalData = {};
			
			
			// Create the ConfirmationToken using the details collected by the Payment Element
  // and additional shipping information
	  		// Trigger form validation and wallet collection

  const {error: submitError} = await elements.submit();
  if (submitError) {
  	console.log(error)
    return;
  }
  const {error, confirmationToken} = await stripe.createConfirmationToken({
    elements,
    params: {
      return_url: 'https://example.com/order/123/complete'
    }
  });
  console.log(error, confirmationToken);
  /*
	  		stripe.createToken(paymentElement).then(function(result) {
	      // Stop loading!

	      if (result.token) {
	        // If we received a token, show the token ID.
	        console.log(result.token);
	      } else {
	      }
    });
	      */
	  		
	  	})
	  })();
	  
</script>-->