<?php 

if (isset($rutas[0])) {

	$infoPaste = ControladorWeb::ctrMostrarPaste($rutas[0]);
}

if (isset($_POST["send-report"])) {
	$reportar = ControladorWeb::ctrReportar($_POST["slug-report"], null, $_POST["reason-report"], $_SERVER['REMOTE_ADDR']);
	echo '<script>

	if ( window.history.replaceState ) {

		window.history.replaceState( null, null, window.location.href );

	}
	</script>';
}

 //function toLink($text){
 //$text = html_entity_decode($text);
 //$text = " ".$text;
 //$text = eregi_replace('(((f|ht){1}tp://)[-a-zA-Z0-9@:%_+.~#?&//=]+)',
 //'<a href="\1">\1</a>', $text);
 //$text = eregi_replace('(((f|ht){1}tps://)[-a-zA-Z0-9@:%_+.~#?&//=]+)',
 //'<a href="\1">\1</a>', $text);
 //$text = eregi_replace('([[:space:]()[{}])(www.[-a-zA-Z0-9@:%_+.~#?&//=]+)',
 //'\1<a href="http://\2">\2</a>', $text);
 //$text = eregi_replace('([_.0-9a-z-]+@([0-9a-z][0-9a-z-]+.)+[a-z]{2,3})',
 //'<a href="mailto:\1">\1</a>', $text);
 //return $text;
 //}

?>
<?php if (isset($infoPaste["protected"])): ?>
	<?php include "proteccion.php"; ?>
<?php endif ?>
<?php if ($infoPaste == "error"): ?>
	<?php include "404.php"; ?>
<?php endif ?>
<?php if (isset($infoPaste["list"])): ?>
	<?php if (!isset($_SESSION["id_user"])): ?>
		<?php /*este bloque es solo para poner un anuncio en todos los pastes*/ ?>
		<div class="container mt-3" style="background-color: #FFB740;">
		<div class="row">
			<div class="col-12 text-gray-dark p-2 text-center">
				¿Quieres crear y compartir tus <strong>Pastes</strong> totalmente gratis? solo registrate en <strong>ByPaste.net</strong> <a href="https://bypaste.net/auth/signup" class="btn btn-success">REGISTRATE</a>
			</div>
		</div>
	</div>
	<div class="container mt-3">
		<div class="row">
			<div class="col-12 text-center">
				<a href="https://bypaste.net/auth/signup"><img src="https://bypaste.net/vistas/img/information/bypaste.png" alt="bypaste" class="img-fluid"></a>
			</div>
		</div>
	</div>
	<?php endif ?>
<div class="container mt-3 mb-3">
	<div class="row">
	<div class="col-12 col-sm-12 col-md-9 col-lg-9 col-xl-9"  id="c-paste">
	<div class="row p-2">	
		<?php if (isset($reportar) && $reportar == "ok"): ?>
			<div class="alert alert-success alert-dismissible fade show" role="alert">
				<strong>Paste successfully reported!</strong>
				<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
			</div>
		<?php endif ?>
		<?php if (isset($reportar) && $reportar == "error"): ?>
			<div class="alert alert-danger alert-dismissible fade show" role="alert">
				Something happened and the report could not be sent. Try again later or contact us.
				<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
			</div>
		<?php endif ?>
		<div class="col-8 col-sm-10 col-md-10 col-lg-11">
			<h1><?php echo $infoPaste["title"]; ?></h1>
			<?php if ($infoPaste["username"] == "anonymous"): ?>
			<label><i class="fas fa-user"></i> anonymous | </label>
			<?php endif ?>
			<label><i class="fas fa-calendar-alt"></i> <?php $date = date_create($infoPaste["date"]); echo date_format($date, "d-m-Y"); ?></label>
			<label> | <i class="fas fa-eye"></i> <?php echo $infoPaste["views"]; ?></label>
			<?php if ($infoPaste["list"] == 1): ?>
					| <label><i class="fas fa-key"></i> Public</label>
				<?php else: ?>
					| <label><i class="fas fa-key"></i> Private</label>
			<?php endif ?>
		</div>
	</div>
	<div class="row p-3">
		<div class="col-12 p-2" id="title-paste"><strong class="float-start pt-1">PASTE</strong>
			<label class="float-end"><button class="btn btn-primary btn-sm" type="button" data-bs-toggle="modal" data-bs-target="#share">Share</button> <button class="btn btn-success btn-sm" type="button" id="button-addon4" onclick="sltpaste()" data-clipboard-target="#content-paste">Copy</button> 
				<?php if (isset($reportar) && $reportar == "ok"): ?>
					<?php else: ?>
						<button class="btn btn-danger btn-sm" type="button" data-bs-toggle="modal" data-bs-target="#report-issue">Report</button> 
				<?php endif ?>
					<?php if (isset($_SESSION["id_user"]) && isset($infoPaste["id_user"]) && $_SESSION["id_user"] == $infoPaste["id_user"]): ?>
						<script>
						function alerta()
						{
							var mensaje;
							var opcion = confirm("Are you sure?");
							if (opcion == true) {
								window.location = "<?php echo $urlWeb;?>/member/dashboard/delete/<?php echo $infoPaste["slug"];?>";
							} else {
							}
						}
						</script>
						<a href="<?php echo $urlWeb;?>/member/edit/<?php echo $infoPaste["slug"];?>" class="btn btn-warning btn-sm">Edit</a>
						<button onclick="alerta()" class="btn btn-warning btn-sm">Delete</button>
					<?php endif ?>
			</label>
		</div>
		<section id="content-paste" class="p-3">
			<?php 
					 //$texto_ejemplo = $infoPaste["content"];
					 //$texto_final = toLink($texto_ejemplo);
					 //echo $texto_final;
				?>
			<?php echo $infoPaste["content"]; ?>
		</section>
		<?php if (!empty($infoPaste["bannerImg"])): ?>
			<div class="col-12 text-center mt-3">
				<?php if (!empty($infoPaste["bannerUrl"])): ?>
					<a href="<?php echo $infoPaste['bannerUrl']; ?>" target="_blank"><img src="<?php echo $infoPaste[7]; ?>" id="owner-user-paste" class="img-fluid"></a>
					<?php else: ?>
						<img src="<?php echo $infoPaste['bannerImg'];?>" id="owner-user-paste" class="img-fluid">
				<?php endif ?>
			</div>
		<?php endif ?>
	</div>
</div>
<div class="col-12 col-sm-12 col-md-3 col-lg-3 col-xl-3 ps-5">
	<div class="row">
		<?php if ($infoPaste["username"] != "anonymous"): ?>
			<?php include "infouser.php"; ?>
		<?php endif ?>

		<?php include "recientes.php"; ?>
	</div>
</div>

	</div>
</div>
	<?php include "modalsyjs.php"; ?>
<?php endif ?>