<?php 

class ControladorAdmin{

/*=====================================
=            Verificar Rol            =
=====================================*/

static public function ctrVerificarAdmin($token, $role){

	if ($role != "admin") {
		return "error";
	}

	$values = "role, token";
	$match = "token";
	$verificar = ModeloAdmin::mdlVerificarAdmin("users", $values, $match, $token);
	
	if ($verificar != "error" && $verificar["role"] == "admin" && $verificar["token"] == $token) {
		return "ok";
	}else{
		return "error";
	}

}

/*=====  End of Verificar Rol  ======*/

/*===========================================
=            Datos de las tablas            =
===========================================*/
static public function ctrTraerDatos($token, $role, $pagina, $datosPorPagina, $paginaActual){

	$verificar = ControladorAdmin::ctrVerificarAdmin($token, $role);
	if ($verificar == "error") {return $verificar;}

	if ($pagina == "users") {
	
		$values = "id, username, status, ip, date";

	}elseif($pagina == "pastes") {
	
		$values = "id, slug, id_user, status, title, views, password, captcha, shortener, list, date";

	}elseif($pagina == "pages") {
		
		$values = "id, title, slug, status, date";

	}elseif($pagina == "announcements") {

		$values = "id, title, status, date";

	}elseif($pagina == "reports") {
	
		$values = "id, slug, type, commentary, status, ip, date";

	}elseif($pagina == "shorteners") {
		$pagina = "options";
	
		$values = "id, title, content";

	}else{
		return "error";
	}

	$desde = ($paginaActual-1)*$datosPorPagina;

	#paginacion
	$allReports = ModeloAdmin::mdlTraerTotal($pagina);
	$totalPaginas = ceil($allReports[0]/$datosPorPagina); //solo usado para enviar a la vista


	$allReports = ModeloAdmin::mdlAllInfo($pagina, "id", $values, $desde, $datosPorPagina); 
	$allReports["totalpaginas"] = $totalPaginas;


	return $allReports;

}


/*=====  End of Datos de las tablas  ======*/
/*===================================
=            Editar Item            =
===================================*/
static public function ctrEditItem($token, $role, $pagina, $value){
	/*puede mostrar los datos de x item y tambien editarlos*/

	$verificar = ControladorAdmin::ctrVerificarAdmin($token, $role);
	if ($verificar == "error") {return $verificar;}


	if (isset($_POST["update"])) {
		#se guardan los nuevos datos
		if ($pagina == "users") {
			$match = "id";
			$values = array("username" => $_POST["username"], 
				"status" => $_POST["status"], 
				"email" => $_POST["email"]
			);
			$update = ModeloAdmin::mdlUpdateUser($pagina, $match, $values, $value);

		}elseif ($pagina == "pastes") {
			$match = "slug";
			$values = array("title" => $_POST["title"], 
				"content" => $_POST["content"], 
				"status" => $_POST["status"]
			);
			$update = ModeloAdmin::mdlUpdatePaste($pagina, $match, $values, $value);


		}elseif ($pagina == "pages") {
			$match = "id";
			$values = array("title" => $_POST["title"], 
				"content" => $_POST["content"], 
				"status" => $_POST["status"],
				"slug" => $_POST["slug"]
			);
			$update = ModeloAdmin::mdlUpdatePages($pagina, $match, $values, $value);


		}elseif ($pagina == "announcements") {
			$match = "id";
			$values = array("title" => $_POST["title"], 
				"content" => $_POST["content"], 
				"status" => $_POST["status"]
			);
			$update = ModeloAdmin::mdlUpdateAnnouncement($pagina, $match, $values, $value);


		}elseif ($pagina == "reports") {
			$match = "id";
			$values = array("status" => $_POST["status"], 
				"commentary" => $_POST["commentary"]
			);
			$update = ModeloAdmin::mdlUpdateReports($pagina, $match, $values, $value);


		}elseif ($pagina == "shorteners") {
			
			$nuevoArray = array("name" => $_POST["name"], "status" => $_POST["status"], "url" => $_POST["url"]);
			
			$clave =  $_POST["item"];

			$remplazos = array($clave => $nuevoArray);

			$infoAdmin = ControladorGeneral::ctrOptions("shorteners");

			$infoAdmin = json_decode($infoAdmin["content"], true);

			$infoAdmin = array_replace($infoAdmin, $remplazos);

			$infoAdmin = json_encode($infoAdmin);

			$match = "id";
			
			$values = array("content" => $infoAdmin);

			$update = ModeloAdmin::mdlUpdateOption("options", $match, $values, 11);

		}else{
			return "error";
		}

		if ($update == "ok") {
			echo '<script>

			if ( window.history.replaceState ) {

				window.history.replaceState( null, null, window.location.href );

			}
			</script>';

			$generalWeb = ControladorGeneral::ctrOptions("dominio");
			$urlWeb = $generalWeb["content"]."/admin/".$pagina."?success";
			header("Location: $urlWeb");
			die();
		}else{
			return "error";
		}
	}


	if ($pagina == "users") {
		$match = "id";
		$values = "id, username, status, role, email, image, token, ip, date";
	}elseif ($pagina == "pastes") {
		$match = "slug";		
		$values = "id, id_user, status, title, content, slug, password, list, captcha, report, views, ip, date";
	}elseif ($pagina == "pages") {
		$match = "id";
		$values = "id, title, content, slug, status, date";
	}elseif ($pagina == "announcements") {
		$match = "id";
		$values = "id, id_user, title, content, status, date";
	}elseif ($pagina == "reports") {
		$match = "id";
		$values = "id, slug, type, commentary, status, ip, date";
	}else{
		return "error";
	}


	$search = ModeloAdmin::mdlSearchInfo($pagina, $match, $values, $value);

	return $search;

}

/*=====  End of Editar Item  ======*/


/*==============================
=            Buscar            =
==============================*/
static public function ctrBuscar($token, $role, $pagina, $value){

	$verificar = ControladorAdmin::ctrVerificarAdmin($token, $role);
	if ($verificar == "error") {return $verificar;}

	if ($pagina == "users") {
		
		$item = "username";
		$values = "id, username, status, ip, date";
		
	}elseif($pagina == "pastes") {
		/*NOTA: Se debe tambien poder buscar por nombre ej: Ane Koi Suki Kirai Daisuki*/
		$item = "slug";
		$values = "id, slug, id_user, status, title, views, password, captcha, list, date";

	
	}elseif($pagina == "reports") {
		
		$item = "slug";
		$values = "id, slug, type, commentary, status, ip, date";

	}else{
		return "error";
	}

	$pregMatch = ControladorGeneral::ctrPregMatch($item, $value);
	if ($pregMatch == "error") {return $pregMatch;}

	$buscar = ModeloAdmin::mdlBuscar($pagina, $item, $value, $values);

	return $buscar;
}

/*=====  End of Buscar  ======*/


/*=================================
=            Dashboard            =
=================================*/

static public function ctrDashboard($token, $role){

	$verificar = ControladorAdmin::ctrVerificarAdmin($token, $role);
	if ($verificar == "error") {return $verificar;}

	$allUsers = ModeloAdmin::mdlTraerTotal("users");
	$allPastes = ModeloAdmin::mdlTraerTotal("pastes");
	$allReports = ModeloAdmin::mdlTraerTotal("reports");
	#ultimas paginas
	$values = "id, title, slug, status, date";
	$lastPages = ModeloAdmin::mdlAllInfo("pages", "id", $values, 0, 5);
	#ultimos annuncements
	$values = "id, title, status, date";
	$lastAnnouncements = ModeloAdmin::mdlAllInfo("announcements", "id", $values, 0, 5);
	#ultimos Reportes
	$values = "id, slug, commentary, ip, date";
	$lastReports = ModeloAdmin::mdlAllInfo("reports", "id", $values, 0, 5);
	#ultimos Usuarios
	$values = "id, username, status, ip, date";
	$lastUsers = ModeloAdmin::mdlAllInfo("users", "id", $values, 0, 5);
	#ultimos Pastes
	$values = "id, id_user, status, title, slug, list, password, captcha, shortener, date";
	$lastPastes = ModeloAdmin::mdlAllInfo("pastes", "id", $values, 0, 5);

	$retornar = array("users" => $allUsers, "pastes" => $allPastes, "reports" => $allReports, "lastPages" => $lastPages, "lastAnnouncements" => $lastAnnouncements, "lastReports" => $lastReports, "lastUsers" => $lastUsers, "lastPastes" => $lastPastes);
	return $retornar;

}


/*=====  End of Dashboard  ======*/
/*================================
=            Usuarios            =
================================*/
static public function ctrAddUser($token, $role){
	$verificar = ControladorAdmin::ctrVerificarAdmin($token, $role);
	if ($verificar == "error") {return $verificar;}

	$verification = ModeloAdmin::mdlSearchInfo("users", "username", "username", $_POST["username"]);
	if (!empty($verification)) {return "error";}
	$verification = ModeloAdmin::mdlSearchInfo("users", "email", "email", $_POST["email"]);
	if (!empty($verification)) {return "error";}

	/*crear Token*/
	$caracteresPermitidos = "0123456789abcdefghijklmnopqrstuvwxyz";
	$limit = mt_rand(49, 50);
	$i = 0;
	while ($i < 1) {
		$newToken = substr(str_shuffle($caracteresPermitidos), 0, $limit);
		$infoverificarToken = ModeloAdmin::mdlSearchInfo("users", "token", "token", $newToken);
		$i = (empty($infoverificarToken[0])?1:0);
	}
	/*//crear Token*/

	/*hash password*/
	$options = ["cost" => 10];
	$_POST["password"] = password_hash($_POST["password"], PASSWORD_BCRYPT, $options);
	/*//hash password*/

	$infoProfile = json_encode(array("facebook" => "", "twitter" => "", "website" => "", "aboutme" => ""));

	$settingsPaste = json_encode(array("default-title" => "","default-password" => "", "default-status" => "1","default-captcha" => "0"));

	$settingsAds = json_encode(array("default-img" =>"","default-url" => "", "global-img" => "","global-url" => ""));

	$items = "id, username, status, role, email, password, image, token, info_profile, settings_paste, settings_ads, ip";

	$values = array("username" => $_POST["username"],
		"status" => $_POST["status"],
		"role" => $_POST["role"],
		"email" => $_POST["email"],
		"password" => $_POST["password"],
		"image" => "defaultuser.png",
		"token" => $newToken,
		"info_profile" => $infoProfile,
		"settings_paste" => $settingsPaste,
		"settings_ads" => $settingsAds,
		"ip" => $_SERVER["REMOTE_ADDR"]);

	$add = ModeloAdmin::mdlAddUser("users", $items, $values);
	if ($add == "ok") {
			echo '<script>

			if ( window.history.replaceState ) {

				window.history.replaceState( null, null, window.location.href );

			}
			</script>';

			$generalWeb = ControladorGeneral::ctrOptions("dominio");
			$urlWeb = $generalWeb["content"]."/admin/"."users"."?success";
			header("Location: $urlWeb");
			die();
		}else{
			return "error";
		}

}

/*=====  End of Usuarios  ======*/
/*==============================
=            Pastes            =
==============================*/


/*=====  End of Pastes  ======*/
/*===============================
=            Reports            =
===============================*/



/*=====  End of Reports  ======*/
/*=============================
=            Pages            =
=============================*/

static public function ctrAddPage($token, $role){
	$verificar = ControladorAdmin::ctrVerificarAdmin($token, $role);
	if ($verificar == "error") {return $verificar;}

	$items = "id, title, content, slug, status, date";

	$values = array("title" => $_POST["title"],
		"content" => $_POST["content"],
		"slug" => $_POST["slug"],
		"status" => $_POST["status"]);

	$add = ModeloAdmin::mdlAddPage("pages", $items, $values);
	if ($add == "ok") {
			echo '<script>

			if ( window.history.replaceState ) {

				window.history.replaceState( null, null, window.location.href );

			}
			</script>';

			$generalWeb = ControladorGeneral::ctrOptions("dominio");
			$urlWeb = $generalWeb["content"]."/admin/"."pages"."?success";
			header("Location: $urlWeb");
			die();
		}else{
			return "error";
		}
}



/*=====  End of Pages  ======*/
/*=====================================
=            Announcements            =
=====================================*/

static public function ctrAddAnnouncement($token, $role){
	$verificar = ControladorAdmin::ctrVerificarAdmin($token, $role);
	if ($verificar == "error") {return $verificar;}

	$items = "id, id_user, title, content, status, date";

	$values = array("id_user" => $_SESSION["id_user"],
					"title" => $_POST["title"],
					"content" => $_POST["content"],
					"status" => $_POST["status"]);

	$add = ModeloAdmin::mdlAddAnnouncement("announcements", $items, $values);
	if ($add == "ok") {
			echo '<script>

			if ( window.history.replaceState ) {

				window.history.replaceState( null, null, window.location.href );

			}
			</script>';

			$generalWeb = ControladorGeneral::ctrOptions("dominio");
			$urlWeb = $generalWeb["content"]."/admin/"."announcements"."?success";
			header("Location: $urlWeb");
			die();
		}else{
			return "error";
		}
}


/*=====  End of Announcements  ======*/
/*==================================
=            Shorteners            =
==================================*/
static public function ctrAddShorteners($token, $role){
	$verificar = ControladorAdmin::ctrVerificarAdmin($token, $role);
	if ($verificar == "error") {return $verificar;}

			$nuevoArray = array("name" => $_POST["name"], "status" => $_POST["status"], "url" => $_POST["url"]);

			$infoAdmin = ControladorGeneral::ctrOptions("shorteners");

			$infoAdmin = json_decode($infoAdmin["content"], true);
			
			$clave = count($infoAdmin);
			
			$infoAdmin[$clave++] = $nuevoArray;

			$infoAdmin = json_encode($infoAdmin);

			$match = "id";
			
			$values = array("content" => $infoAdmin);

			$add = ModeloAdmin::mdlUpdateOption("options", $match, $values, 11);


	
	if ($add == "ok") {
			echo '<script>

			if ( window.history.replaceState ) {

				window.history.replaceState( null, null, window.location.href );

			}
			</script>';

			$generalWeb = ControladorGeneral::ctrOptions("dominio");
			$urlWeb = $generalWeb["content"]."/admin/"."shorteners"."?success";
			header("Location: $urlWeb");
			die();
		}else{
			return "error";
		}
}



/*=====  End of Shorteners  ======*/




}