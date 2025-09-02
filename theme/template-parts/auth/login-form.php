<div class="d-flex flex-column">	
	<div class="card">

		<div class="card-header d-flex justify-content-center">
			<h1>Log in</h1>
		</div>
		<div class="card-body d-flex justify-content-center">
			<form class="w-100" name="loginform" id="loginform" action="" method="post">
				<?php wp_nonce_field( 'im_login'); ?>
				<div class="mb-3">
					<label class="form-label" for="user_login">Username</label>
					<input class="form-control" required type="text" name="user_login" id="user_login" value="" />
				</div>
				<div class="mb-3">
					<label for="user_password" class="form-label">Password</label>
					<input type="password" required class="form-control mb-1" name="user_password" id="user_password" class="input" value="" />
					<a class="small text-decoration-none" title="Request password reset" href="<?=im_get_forgot_password_url()?>">Forgot password?</a>
				</div>
				<div class="mb-3 d-flex">
					<label for="rememberme"><input class="me-2"  name="rememberme" type="checkbox" id="rememberme" value="forever" />Remember Me</label>
				</div>
				<div class="mb-3 d-flex align-items-center">
					<input type="submit" name="wp-submit" id="wp-submit" class="btn btn-primary" value="Log in" />
				</div>
			</form>
		</div>
	</div>
	<a class="align-self-end fw-bold mt-4 text-decoration-none" title="Register new account" href="<?=im_get_signup_url()?>">Create an account?</a>
</div>