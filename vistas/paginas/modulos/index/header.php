<section id="hero-container">
		<div id="hero-content" class="container h-100">
			<div class="row g-0 h-100 d-flex">
				<div id="hero-text" class="col-md-6 text-dark align-content-center">
					<h1 class="display-3 fw-bold mb-4">Share your content with whole world</h1>
					<p class="lead mb-4"><strong><?php echo $nombreWeb; ?> this is the best tool to share texts, links and content of fast and easy way. <br> <u>LET'S START NOW! IS FULLY FREE!</u></strong></p>
					<?php if (!isset($_SESSION["token_user"])): ?>
						<a href="#newpaste" class="btn btn-warning">New Paste</a>
						<a href="<?php echo $urlWeb;?>/auth/signup" class="btn btn-danger">Register</a>
						<a href="<?php echo $urlWeb;?>/auth/signin" class="btn btn-success">Login</a>
						<?php else: ?>
							<div class="d-grid gap-2">
								<a href="#newpaste" class="btn btn-warning">New Paste</a>
							</div>
					<?php endif ?>
				</div>
				<div class="col-md-6" >
					<img src="<?php echo $urlWeb;?>/vistas/img/11119.png" id="hero-img" class="img-fluid" alt="ALT SEO">
				</div>
			</div>
		</div>
	</section>