<?php if (isset($infoPaste["protected"])): ?>
	<section id="section-paste-password">
		<div class="container mt-5 mb-5 p-4 g-0">
			<div class="row ">
				<div class="col aling-self-start">
				</div>
				<div class="col-12 col-sm-8 col-md-7 col-lg-4 col-xl-4 align-self-center pt-4 pb-4" id="paste-password">
					<form class="form" method="post" autocomplete="off">
						
						<?php if (isset($infoPaste["shortener"]) && $infoPaste["shortener"] == 1): ?>
							<h6>To unlock this paste, please skip the link</h6>
							<hr>
							<div class="d-grid gap-2 mb-5 p-2">
									<button type="submit" class="btn btn-success" name="protected">Skip link <i class="fas fa-paper-plane"></i></button>
								</div>
							<?php else: ?>
								<?php if (isset($infoPaste["error-password"])): ?>
									<div class="alert alert-danger" role="alert">
										<i class="fas fa-exclamation-triangle"></i> Password is incorrect.
									</div>
								<?php endif ?>
								<?php if ($infoPaste["password"] == 1): ?>
									<h6>To unlock this paste, please enter password</h6>
									<hr>
									<div class="input-group mb-3">
										<label class="input-group-text" for="password"><i class="fas fa-lock"></i></label>
										<input type="password" name="password" class="form-control" aria-describedby="password" aria-label="password" focus="focus" placeholder="Password" id="password" required>
									</div>
								<?php endif ?>
								<?php if ($infoPaste["captcha"] == 1): ?>
									<script src="https://www.google.com/recaptcha/api.js" async defer></script>
									<div class="mb-3">
										<center>
											<?php 
											$captcha = ControladorGeneral::ctrCaptcha("site");
											echo $captcha;
											?>
										</center>
										<br>
									</div>
									<?php if (isset($_POST["captcha"]) == "error-captcha"): ?>
										<div class="alert alert-danger">
											<i class="fas fa-exclamation-triangle"></i> The captcha is required.
										</div>
									<?php endif ?>
								<?php endif ?>
								<div class="d-grid gap-2">
									<button type="submit" class="btn btn-primary" name="protected">Continue</button>
								</div>
							<?php endif ?>

						</form>
					</div>
					<div class="col aling-self-end">
					</div>
				</div>
			</div>
			<br><br><br><br>
		</section>
		<?php else: ?>
			<div class="container mt-3 mb-3" id="c-paste">
				<div class="row p-2">	
					<?php endif ?>