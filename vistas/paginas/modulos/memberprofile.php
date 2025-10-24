<?php 
if ($rutas[1] == "anonymous") {
	$rutas[1] = "error no mostrar sobre este user";
}else{
	$infoProfile = ControladorWeb::ctrUserProfile($rutas[1], "extensive");
}
?>
<?php if (!empty($infoProfile["username"])): ?>
	<?php  $urlsUser = json_decode($infoProfile["info_profile"], true); ?>
	<section id="section-profile-user">
		<div class="container mt-4 mb-5 p-4 g-0">
			<div class="row">
				<div class="col-12 col-sm-12 col-md-2 col-lg-2 col-xl-2 g-0">
					<div class="row">
						<div class="col-12 text-center">
							<img src="<?php echo $urlWeb;?>/vistas/img/profile/<?php echo $infoProfile["image"];?>" alt="user" class="img-thumbnail img-fluid" id="">
							<h5 class="text-uppercase"><strong><?php echo $infoProfile["username"];?></strong></h5>
						</div>
						<div class="col-12 text-center mt-1">
							<?php if (!empty($urlsUser["facebook"])): ?>
								<a href="<?php echo $urlsUser["facebook"];?>" target="_blank" rel="external">
									<img src="<?php echo $urlWeb;?>/vistas/img/facebook.png" alt="facebook" class="img-fluid urls-user">
								</a>
							<?php endif ?>
							<?php if (!empty($urlsUser["twitter"])): ?>
								<a href="<?php echo $urlsUser["twitter"];?>" target="_blank" rel="external">
									<img src="<?php echo $urlWeb;?>/vistas/img/twitter.png" alt="twitter" class="img-fluid urls-user">
								</a>
							<?php endif ?>
							<?php if (!empty($urlsUser["website"])): ?>
								<a href="<?php echo $urlsUser["website"];?>" target="_blank" rel="external">
									<img src="<?php echo $urlWeb;?>/vistas/img/website.png" alt="website" class="img-fluid urls-user">
								</a>
							<?php endif ?>
						</div>
					<!--<div class="col-12">
						<strong>Pastes:</strong> x
					</div>-->
				</div>
			</div>
			<div class="col-12 col-sm-12 col-md-10 col-lg-10 col-xl-10 ps-5 pe-5">
				<div class="row p-3 bg-white">
					<?php foreach ($infoProfile["pastes"] as $key => $value): ?>
						<div class="col-12 pb-2 mb-3" id="item-archive">
							<a href="<?php echo $urlWeb."/".$value["slug"];?>"><h4><i class="fas fa-paste"></i> <?php echo $value["title"]; ?></h4></a>
							<label><i class="fas fa-eye"></i> <?php echo $value["views"]; ?> | </label>
							<label><i class="fas fa-calendar-alt"></i> <?php $date = date_create($value["date"]); echo date_format($date, "d-m-Y"); ?></label>
						</div>
					<?php endforeach ?>
				</div>
			</div>
		</div>
	</div>
</section>
<br><br><br><br>
<?php else: ?>
	<?php include "404.php"; ?>
<?php endif ?>
