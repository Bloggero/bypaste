<?php 
/*success or error*/

$infoAlert = $_SERVER["REQUEST_URI"];

$infoAlert = explode("?", $infoAlert);
#edit
if (isset($rutas[2]) && $rutas[2] == "edit" && isset($rutas[3]) && is_numeric($rutas[3])) {
	$viewItem = ControladorAdmin::ctrEditItem($_SESSION["token_user"], $_SESSION["role"], "announcements", $rutas[3]);
}
#add
if (isset($rutas[2]) && $rutas[2] == "add") {
	if (isset($_POST["add"])) {
		$addItem = ControladorAdmin::ctrAddAnnouncement($_SESSION["token_user"], $_SESSION["role"]);
	}
}

#pagination
if (isset($infoAlert[1]) && is_numeric($infoAlert[1])) { $paginaActual = ControladorGeneral::ctrPagination($infoAlert[1]);
}else{ $paginaActual = 1; }

$infoAdmin = ControladorAdmin::ctrTraerDatos($_SESSION["token_user"], $_SESSION["role"], "announcements", 5, $paginaActual);
if ($infoAdmin == "error") {

	header("Location: $urlWeb");
	die();

}
?>
<?php if (isset($rutas[2]) && $rutas[2] == "add"): ?>
	<?php 
	#html add

	$page = "announcements";
	require "add.php";
 ?>
<?php elseif (isset($viewItem) && !empty($viewItem)): ?>
<?php 
#html editar

	$page = "announcements";
	require "edit.php";
 ?>
<?php else: ?>
<section>
	<div class="container" id="my-pastes">
		<div class="row">
			<?php if (isset($infoAlert[1]) && $infoAlert[1] == "success"): ?>
				<div class="col-12">
					<div class="alert alert-success alert-dismissible fade show" role="alert">
						<strong>Data were successfully updated</strong>
						<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
					</div>
				</div>
			<?php endif ?>
			<div class="col-12">
				<h1 class="fw-bold text-uppercase">Announcements</h1>
				<hr />
				<a href="<?php echo $urlWeb;?>/admin/announcements/add" class="btn btn-primary"><i class="fas fa-plus"></i> New </a>
			</div>
			<!--Content-->
			<div class="col-12 table-responsive">
				<table class="table table-hover text-nowrap">
					<thead>
						<tr>
							<th scope="col">ID</th>
							<th scope="col">Title</th>
							<th scope="col">Status</th>
							<th scope="col">Date</th>
							<th scope="col">Actions</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ($infoAdmin as $key => $value): ?>
							<?php if (empty($value["id"])): ?>
								<?php else: ?>
									<tr>
										<td><?php echo $value["id"];?></td>
										<th scope="row" width="300px"><?php echo $value["title"] ?></th>
										<td>
											<?php 
											switch ($value["status"]) 
											{
												case '0':
												echo '<span class="badge bg-secondary">Inactive</span>';
												break;
												case '1':
												echo '<span class="badge bg-success">Active</span>';
												break;

												default:
												echo '<span class="badge bg-success">Active</span>';
												break;
											}
											?>
										</td>
 								<td><?php $date = date_create($value["date"]); echo date_format($date, "d-m-Y H:i"); ?></td>
										<td>
											<div class="btn-group btn-group-toggle" data-toggle="buttons">
												<a href="<?php echo $urlWeb.'/admin/announcements/edit/'.$value["id"]; ?>" class="btn btn-success"><i class="fas fa-pen-square"></i> Edit</a>
											</div>
										</td>
									</tr>
							<?php endif ?>
						<?php endforeach ?>
					</tbody>
				</table>
			</div>
			<div class="col-12">
				<input type="hidden" id="rutaActual" name="rutaActual" value="<?php echo $urlWeb;?>/admin/announcements">
				<div class="btn-toolbar" role="toolbar" aria-label="Toolbar with button groups">
					<div class="container d-none d-md-block">
						<ul class="pagination justify-content-center" totalPaginas="<?php echo $infoAdmin["totalpaginas"];?>" paginaActual="<?php echo $paginaActual;?>" rutaPagina=""></ul>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<?php endif ?>