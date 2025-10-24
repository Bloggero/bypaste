<?php /*abajo del footer va esto, hay condiciones ya que asi no se muestran si no son necesariois*/ ?>
<?php if ($verificarRuta == "member" || $verificarRuta == "admin"): ?>
	<?php /*solo para members, admin y recientes*/ ?>
	<script src="<?php echo $urlWeb;?>/vistas/js/plugins/pagination.min.js"></script>
	<script src="<?php echo $urlWeb;?>/vistas/js/script.js"></script>
<?php endif ?>
<?php if ($verificarRuta == "link" && $rutas[0] != "recent" && $rutas[0] != "contact" || $verificarRuta == "member"): ?>
	<?php if (!isset($infoPaste)): ?>
		<?php /*Popover*/ ?>
		<script src="<?php echo $urlWeb;?>/vistas/js/bootstrap.bundle.min.js"></script>
		<script>
			var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'))
			var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
				return new bootstrap.Popover(popoverTriggerEl)
			})
		</script>
	<?php endif ?>
	<?php if (!isset($infoPaste) || isset($infoPaste) && $infoPaste != "error"): ?>
	<script src="<?php echo $urlWeb;?>/vistas/js/clipboard.min.js"></script>
	<script>
		var btns = document.querySelectorAll('button');
		var clipboard = new ClipboardJS(btns);
		clipboard.on('success', function (e) {
			console.log(e);
		});
		clipboard.on('error', function (e) {
			console.log(e);
		});
	</script>
<?php endif ?>
<?php endif ?>