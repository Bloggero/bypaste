<?php 
	if ($rutas[0] == "pages" && !empty($rutas[1])) {
		$mostrarPagina = ControladorWeb::ctrMostrarPaginas($rutas[1]);
	}
 ?>
<?php if ($mostrarPagina == "error" || $mostrarPagina["status"] == 0): ?>
	<?php include "404.php"; ?>
	<?php else: ?>
<section>
	<div class="container mt-3 mb-3" id="pages">
		<div class="row">
			<div class="col-8 col-sm-10 col-md-10 col-lg-11 p-3">
				<center>
				<h1><strong><?php echo strtoupper($mostrarPagina["title"]); ?></strong></h1>
				</center>
				<hr>
				<?php echo $mostrarPagina["content"]; ?>
			</div>
		</div>
	</div>
</section>
<?php endif ?>