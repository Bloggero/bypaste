<?php if (isset($_SESSION["token_user"])): ?>
<nav class="navbar navbar-expand-lg navbar-light ">
	<div class="container">
		<a class="navbar-brand" href="<?php echo $urlWeb;?>">
			<h3><strong><?php echo $nombreWeb; ?></strong></h3>
		</a>
		<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
			<span class="navbar-toggler-icon"></span>
		</button>
		<div class="collapse navbar-collapse text-center" id="navbarSupportedContent">
			<ul class="navbar-nav mb-2 mb-lg-0">
				<li class="nav-item">
					<a class="nav-link link-item-nav" aria-current="page" href="<?php echo $urlWeb;?>/member/new">New Paste</a>
				</li>
				<!--<li class="nav-item">
					<a class="nav-link link-item-nav" aria-current="page" href="#">Trendin</a>
				</li>-->
				<li class="nav-item">
					<a class="nav-link link-item-nav" aria-current="page" href="<?php echo $urlWeb;?>/recent">Recent</a>
				</li>
			</ul>
			<ul class="navbar-nav ms-auto text-center mb-2 mb-lg-0">
				<li >
					<a class="nav-link sign-in" href="<?php echo $urlWeb;?>/member/dashboard">Dashboard</a>
				</li>
			</ul>
		</div>
	</div>
</nav>
<?php else: ?>
<nav class="navbar navbar-expand-lg navbar-light ">
	<div class="container">
		<a class="navbar-brand" href="<?php echo $urlWeb;?>">
			<h3><strong><?php echo $nombreWeb; ?></strong></h3>
		</a>
		<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
			<span class="navbar-toggler-icon"></span>
		</button>
		<div class="collapse navbar-collapse text-center" id="navbarSupportedContent">
			<ul class="navbar-nav mb-2 mb-lg-0">
				<li class="nav-item">
					<a class="nav-link link-item-nav" aria-current="page" href="<?php echo $urlWeb;?>#newpaste">New Paste</a>
				</li>
				<li class="nav-item">
					<a class="nav-link link-item-nav" aria-current="page" href="<?php echo $urlWeb;?>/recent">Recent</a>
				</li>
			</ul>
			<ul class="navbar-nav ms-auto text-center mb-2 mb-lg-0">
				<li class="nav-item">
					<a class="nav-link sign-up" href="<?php echo $urlWeb;?>/auth/signup">Sing Up</a>
				</li>
				<li >
					<a class="nav-link sign-in" href="<?php echo $urlWeb;?>/auth/signin">Sign In</a>
				</li>
			</ul>
		</div>
	</div>
</nav>
<?php endif ?>