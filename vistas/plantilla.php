<?php 
$generalWeb = ControladorGeneral::ctrOptions("dominio");
$urlWeb = $generalWeb["content"];
$generalWeb = ControladorGeneral::ctrOptions("site_name");
$nombreWeb = $generalWeb["content"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="description" content="Create and publish text or links. You can use <?php echo $nombreWeb;?> to create text online to easily share and store text. online notepad. Take notes online and publish.">
	<meta name="keywords" content="Create and publish text or links.">
	<meta name="author" content="<?php echo $nombreWeb;?>">
	<?php include "paginas/modulos/build/header.php"; ?>
	<link rel="stylesheet" href="<?php echo $urlWeb;?>/vistas/css/bootstrap.min.css">
	<link rel="stylesheet" href="<?php echo $urlWeb;?>/vistas/css/style-css.css">
	<link href="<?php echo $urlWeb;?>/vistas/fonts/css/all.css" rel="stylesheet">
	<link rel="shortcut icon" type="image/png" href="<?php echo $urlWeb;?>/favicon.png"/>
	
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-0ZBZLG8768"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-0ZBZLG8768');
</script>
</head>
<body>
<?php /*nav*/ include "paginas/modulos/build/navbar.php";  ?>
	<?php 
		#navbar2		
		if (isset($_SESSION["id_user"]) && isset($_SESSION["role"])) {include "paginas/modulos/members/options.php";}
		if (isset($_SESSION["id_user"]) && isset($_SESSION["role"]) && $_SESSION["role"] == "admin") {include "paginas/modulos/admin/options.php";}

		if (isset($verificarRuta) && $verificarRuta == "member") {
			#miembros
			
			include "paginas/member.php";

		}elseif(isset($verificarRuta) && $verificarRuta == "admin") {
			#admin

			include "paginas/admin.php";


		}elseif(isset($verificarRuta) && $verificarRuta == "pages") {
			#paginas

			include "paginas/pages.php";

		}elseif(isset($verificarRuta) && $verificarRuta == "auth") {
			#sistem auth

			include "paginas/Auth.php";

		}elseif(isset($verificarRuta) && $verificarRuta == "profile") {

			include "paginas/memberprofile.php";

		}elseif(isset($verificarRuta) && $verificarRuta == "link") {
			#las paginas sin "/" y los pastes
			include "paginas/pastes.php";

		}elseif(isset($verificarRuta) && $verificarRuta == "index") {
			#index

			include "paginas/landing.php";

		}else{
			#error 404
			include "paginas/404.php";
		}
		?>
<?php /*footer*/ echo "\n"; include "paginas/modulos/build/footer.php"; echo "\n"; ?>
<?php if ($verificarRuta != "index"): ?>
	<?php include "paginas/modulos/build/footerscripts.php"; ?>
<?php endif ?>
</body>
</html>