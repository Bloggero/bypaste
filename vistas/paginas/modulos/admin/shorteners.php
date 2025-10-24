<?php 
/*success or error*/

$infoAlert = $_SERVER["REQUEST_URI"];

$infoAlert = explode("?", $infoAlert);
#edit
if (isset($rutas[2]) && $rutas[2] == "edit" && isset($rutas[3]) && is_numeric($rutas[3])) {
	$viewItem = ControladorAdmin::ctrEditItem($_SESSION["token_user"], $_SESSION["role"], "shorteners", $rutas[3]);
	$viewItem = ControladorGeneral::ctrOptions("shorteners");
	$viewItem = json_decode($viewItem["content"], true);

}
#add
if (isset($rutas[2]) && $rutas[2] == "add") {
	if (isset($_POST["add"])) {
		
		$addItem = ControladorAdmin::ctrAddShorteners($_SESSION["token_user"], $_SESSION["role"]);
	}
}

#pagination
if (isset($infoAlert[1]) && is_numeric($infoAlert[1])) { $paginaActual = ControladorGeneral::ctrPagination($infoAlert[1]);
}else{ $paginaActual = 1; }

//$infoAdmin = ControladorAdmin::ctrTraerDatos($_SESSION["token_user"], $_SESSION["role"], "shorteners", 5, $paginaActual);
$infoAdmin = ControladorGeneral::ctrOptions("shorteners");

$infoAdmin = json_decode($infoAdmin["content"], true);

if ($infoAdmin == "error") {

	header("Location: $urlWeb");
	die();

}

?>

<?php if (isset($rutas[2]) && $rutas[2] == "add"): ?>
	<?php 
	#html add

	$page = "shorteners";
	require "add.php";
 ?>
<?php elseif (isset($viewItem) && !empty($viewItem) && $rutas[3] <= count($viewItem)): ?>
<?php 
#html editar
	$page = "shorteners";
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
				<h1 class="fw-bold text-uppercase">shorteners</h1>
				<hr />
				<a href="<?php echo $urlWeb;?>/admin/shorteners/add" class="btn btn-primary"><i class="fas fa-plus"></i> New </a>
			</div>
			<!--Content-->
			<div class="col-12 table-responsive">
				<table class="table table-hover text-nowrap">
					<thead>
						<tr>
							<th scope="col">#</th>
							<th scope="col">Name</th>
							<th scope="col">Status</th>
							<th scope="col">Url</th>
							<th scope="col">Actions</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ($infoAdmin as $key => $value): ?>
							<?php if (empty($key)): ?>
								<?php else: ?>
									<tr>
										<td><?php echo $key;?></td>
										<th scope="row" width="300px"><?php echo $value["name"]; ?></th>
										<td>
											<?php 
											switch ($value["status"]) 
											{
												case '0':
												echo '<span class="badge bg-danger">Inactive</span>';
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
 								<td><a href="<?php echo $value["url"]; ?>" target="_blank"><?php echo $value["url"]; ?></a></td>
										<td>
											<div class="btn-group btn-group-toggle" data-toggle="buttons">
												<a href="<?php echo $urlWeb.'/admin/shorteners/edit/'.$key; ?>" class="btn btn-success"><i class="fas fa-pen-square"></i> Edit</a>
											</div>
										</td>
									</tr>
							<?php endif ?>
						<?php endforeach ?>
					</tbody>
				</table>
			</div>
			<div class="col-12">
				<input type="hidden" id="rutaActual" name="rutaActual" value="<?php echo $urlWeb;?>/admin/shorteners">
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