<div class="col-12">
	<div class="row">
		<div class="col-12" id="title-paste">
			Recent Pastes
		</div>
	</div>
	<?php $infoRecientes = ControladorWeb::ctrRecientes(1, "basic"); ?>
	<?php foreach ($infoRecientes as $key => $value): ?>
		<?php if (!empty($value["title"])): ?>
			<div class="col-12 pb-2 mb-3" id="item-archive">
				<a href="<?php echo $urlWeb."/".$value["slug"];?>"><h6  max-width="300px"><i class="fas fa-paste"></i> <?php echo $value["title"]; ?></h6></a>
				<label><i class="fas fa-eye"></i> <?php echo $value["views"]; ?></label>
				<?php /*<label><i class="fas fa-calendar-alt"></i> <?php $date = date_create($value["date"]); echo date_format($date, "d-m-Y"); ?></label>*/?>
				<?php if ($value["shortener"] == 1): ?>
					| <label><i class="fas fa-paper-plane" title="Shortener required"></i></label>
				<?php endif ?>
				<?php if (!empty($value["password"])): ?>
					| <label><i class="fas fa-lock" title="Password required"></i></label>
				<?php endif ?>
				<?php if ($value["captcha"] == 1): ?>
					| <label><i class="fas fa-robot" title="Captcha required"></i></label>
				<?php endif ?>
			</div>
		<?php endif ?>
	<?php endforeach ?>
</div>