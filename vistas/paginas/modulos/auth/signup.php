<?php 
if (isset($_SESSION["token_user"])) {
	header("Location: $urlWeb/member/dashboard");
	die();
}
$register = ControladorAuth::ctrRegistrar();
?>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<section id="section-register">
	<div class="container mt-5 mb-5 p-4 g-0">
		<div class="row">
			<div class="col aling-self-start">
			</div>
			<div class="col-12 col-sm-8 col-md-7 col-lg-4 col-xl-4 align-self-center pt-4 pb-4" id="register">

				<form class="form" method="post">
					<?php if ($register == "error"): ?>
						<div class="alert alert-danger" role="alert">
							<strong><i class="fas fa-exclamation-triangle"></i> Unable to add the user.</strong>
						</div>
					<?php endif ?>
					<p class="text-center">Register a new membership</p>
					<div class="mb-3">
						<input type="text" class="form-control" name="username" placeholder="Username" value="<?php if($register == "error" && isset($_POST["username"])){echo $_POST["username"];} ?>" required>
					</div>
					<div class="mb-3">
						<input type="email" class="form-control" name="email" placeholder="Email" value="<?php if($register == "error" && isset($_POST["email"])){echo $_POST["email"];} ?>" required>
					</div>
					<div class="mb-3">
						<input type="password" class="form-control" name="password" placeholder="Password" required>
					</div>
					<div class="mb-3">
						<input type="password" class="form-control" name="re-password" placeholder="Re-enter Password" required>
					</div>
					<div class="mb-3">
						 <?php 
                  $captcha = ControladorGeneral::ctrCaptcha("site");
                  echo $captcha;
                 ?>
					</div>
					<div class="mb-3">
						<input class="form-check-input" type="checkbox" value="" id="agree" name="agree">
						<label class="form-check-label" for="agree">
							I agree to the <a href="<?php echo $urlWeb;?>/pages/terms" target="_blank">Terms of Use</a> and <a href="<?php echo $urlWeb;?>/pages/privacy" target="_blank">Privacy Policy</a>.
						</label>
					</div>
					<div class="mb-3 d-grid gap-2">
						<button class="btn btn-success" name="register">Register</button>
					</div>
					<hr>
					<a href="<?php echo $urlWeb;?>/auth/signin">I already have a membership</a>
				</form>
			</div>
			<div class="col aling-self-end">
			</div>
		</div>
	</div>
</section>