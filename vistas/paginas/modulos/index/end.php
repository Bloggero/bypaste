	<div class="container-fluid py-5 z-depth-1" id="end">
		<section class="p-md-3 mx-md-5 text-lg-left">
			<h2 class="font-weight-bold text-center mb-5 pb-3"><strong>Are you ready?</strong></h2>
			<div class="row text-center d-flex justify-content-center">
				<div class="col-12">
				<?php if (!isset($_SESSION["token_user"])): ?>
						<a href="#newpaste" class="btn btn-warning">New Paste</a>
						<a href="<?php echo $urlWeb;?>/auth/signup" class="btn btn-danger">Register</a>
						<a href="<?php echo $urlWeb;?>/auth/signin" class="btn btn-success">Login</a>
						<?php else: ?>
							<a href="#newpaste" class="btn btn-warning">New Paste</a>
					<?php endif ?>

				</div>
			</div>
		</section>
	</div>