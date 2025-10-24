<?php 
if ($infoPaste["username"] == "anonymous") {
	$infoPaste["username"] = "error no mostrar sobre este user";
}else{
	$infoProfile = ControladorWeb::ctrUserProfile($infoPaste["username"], "basic");
}
?>
<?php if (!empty($infoProfile["username"])): ?>
	<?php $urlsUser = json_decode($infoProfile["info_profile"], true); ?>
	<div class="col-12 text-center">
		<a href="<?php echo $urlWeb;?>/profile/<?php echo $infoPaste["username"];?>"><img src="<?php echo $urlWeb;?>/vistas/img/profile/<?php echo $infoProfile["image"];?>" alt="<?php echo $infoPaste["username"];?>" class="img-thumbnail img-fluid" id="img-user-paste"></a>

		<a href="<?php echo $urlWeb;?>/profile/<?php echo $infoPaste["username"];?>" class="text-decoration-none"><h5 class="text-uppercase"><strong><?php echo $infoProfile["username"];?></strong></h5></a>
	</div>
	<div class="col-12 text-center mt-1 mb-2">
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
	<?php endif ?>