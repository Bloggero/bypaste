<?php 
/*success or error*/

$infoAlert = $_SERVER["REQUEST_URI"];

$infoAlert = explode("?", $infoAlert);
#search
if (isset($infoAlert) && !empty($infoAlert[1])) {
	
	$getInfo = explode("=", $infoAlert[1]);

	if ($getInfo[0] == "search") {
		$search = ControladorAdmin::ctrBuscar($_SESSION["token_user"], $_SESSION["role"], "pastes", $getInfo[1]);
	}
}
#edit
if (isset($rutas[2]) && $rutas[2] == "edit" && isset($rutas[3]) && !empty($rutas[3])) {
	$viewItem = ControladorAdmin::ctrEditItem($_SESSION["token_user"], $_SESSION["role"], "pastes", $rutas[3]);
}

#pagination
if (isset($infoAlert[1]) && is_numeric($infoAlert[1])) { $paginaActual = ControladorGeneral::ctrPagination($infoAlert[1]);
}else{ $paginaActual = 1; }

	$infoAdmin = ControladorAdmin::ctrTraerDatos($_SESSION["token_user"], $_SESSION["role"], "pastes", 5, $paginaActual);

if ($infoAdmin == "error") {

	header("Location: $urlWeb");
	die();

}
?>
<?php if (isset($search)): ?>
	<?php 
	#search
	$page = "pastes";
	require("search.php");	
	?>
<?php elseif (isset($rutas[2]) && $rutas[2] == "add"): ?>
	

<?php elseif (isset($viewItem) && !empty($viewItem)): ?>
<?php 
#html editar

	$page = "pastes";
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
				<h1 class="fw-bold text-uppercase">Pastes</h1>
				<hr />
			</div>
			<div class="col-12">
				<form method="get" class="form float-end">
					<div class="input-group mb-3">
						<input type="text" name="search" id="search" class="form-control" placeholder="Search" aria-label="Search" aria-describedby="button-addon2">
						<button class="btn btn-warning" type="submit" id="button-addon2"><i class="fas fa-search"></i></button>
					</div>
				</form>
				<a href="<?php echo $urlWeb;?>/member/new" class="btn btn-primary"><i class="fas fa-plus"></i> New </a>
			</div>
			<!--Content-->
			<div class="col-12 table-responsive">
				<table class="table table-hover text-nowrap">
					<thead>
						<tr>
							<th scope="col">Title</th>
							<th scope="col">Slug</th>
							<th scope="col">Status</th>
							<th scope="col">Date</th>
							<th scope="col">Views</th>
							<th scope="col">Skill</th>
							<th scope="col">Actions</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ($infoAdmin as $key => $value): ?>
							<?php if (empty($value["id"])): ?>
								<?php else: ?>
									<tr>
										<th scope="row" width="50" title="<?php echo $value["title"];?>"><a href="<?php echo $urlWeb."/".$value["slug"];?>"><?php echo substr($value["title"],0,30) ?></a></th>
										<td><?php echo $value["slug"] ?></td>
										<td>
											<?php 
											switch ($value["status"]) 
											{
												case '1':
												echo '<span class="badge bg-success">Active</span>';
												break;
												case '2':
												echo '<span class="badge bg-dark">Expired</span>';
												break;
												case '3':
												echo '<span class="badge bg-danger">Removed</span>';
												break;

												default:
												echo '<span class="badge bg-success">Active</span>';
												break;
											}
											?>
										</td>
		 								<td><?php $date = date_create($value["date"]); echo date_format($date, "d-m-Y H:i"); ?></td>
										<td><?php echo $value["views"]; ?></td>
										<td>
											<?php if (!empty($value["password"])): ?>
												<i class="fas fa-lock" title="Password"></i>
											<?php endif ?>
											<?php if ($value["captcha"] == 1): ?>
												<i class="fas fa-robot" title="Captcha"></i>
											<?php endif ?>
											<?php if ($value["list"] == 1): ?>
												<i class="fas fa-globe-americas" title="Public"></i>
											<?php else: ?>
												<i class="fas fa-user-secret" title="Unlisted"></i>
											<?php endif ?>
											<?php if ($value["shortener"] == 1): ?>
												<label><i class="fas fa-paper-plane" title="Shortener"></i></label>
											<?php endif ?>
										</td>
											<td>
											<div class="btn-group btn-group-toggle" data-toggle="buttons">
												<!--Boton editar-->
												<a href="<?php echo $urlWeb."/".$value["slug"];?>" class="btn btn-primary"><i class="fas fa-eye"></i> View</a>
												<a href="<?php echo $urlWeb;?>/admin/pastes/edit/<?php echo $value["slug"]; ?>" class="btn btn-success"><i class="fas fa-pen-square"></i> Edit</a>
											</div>
										</td>
									</tr>
									<script>
										function delet<?php echo $value["id"];?>()
										{
											var opcion = confirm("Are you sure?");
											if (opcion == true) {
												window.location = "<?php echo $urlWeb;?>/admin/pastes/desactive/<?php echo $value["id"];?>";
											} else {
											}
										}
									</script>
							<?php endif ?>
						<?php endforeach ?>
					</tbody>
				</table>
			</div>
			<div class="col-12">
				<input type="hidden" id="rutaActual" name="rutaActual" value="<?php echo $urlWeb;?>/admin/pastes">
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

