<?php 
class ControladorMember{
/*=======================================
=            Verificar Token            =
=======================================*/
static public function ctrVerificarToken($token){
	$verificarToken = ModeloMember::mdlVerificarToken("users", "token", $token);
	if (empty($verificarToken["id"]) || $verificarToken["id"] != $_SESSION["id_user"]) {
		return "error";
	}else{
		return "ok";
	}
}
/*=====  End of Verificar Token  ======*/
/*========================================
=            Verificar Author            =
========================================*/
static public function ctrVerificarAuthor($token, $author){
	$verificarAuthor = ModeloMember::mdlVerificarToken("users", "token", $token);
	if (empty($verificarAuthor["id"]) || $verificarAuthor["id"] != $author) {
		return "error";
	}else{
		return "ok";
	}
}
/*=====  End of Verificar Author  ======*/
/*=====================================
=            Verificar Rol            =
=====================================*/
static public function ctrUserStatus($token){
	/*actualmente usado en pagina members*/
	$values = "id, status";
	$verificar = ModeloMember::mdlUserInfo("users", $values, "token", $token);
	if (empty($verificar["status"]) || $verificar["status"] != 1) {
		return "error";
	}
	return $verificar;
}
/*=====  End of Verificar Rol  ======*/
/*===================================
=            Create Slug            =
===================================*/
static public function ctrCreateSlug($min, $max){
		$caracteresPermitidos = "0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ";
		$limit = mt_rand($min, $max);
		$i = 0;
		while ($i < 1) {
			$slug = substr(str_shuffle($caracteresPermitidos), 0, $limit);
			$tablaSlug = "pastes";
			$itemsSlug = "slug";
			$verificarSlug = ModeloWeb::mdlVerificarSlug($tablaSlug, $itemsSlug, $slug);
			$i = (empty($verificarSlug[0][0])?1:0);
		}
		return $slug;
}
/*=====  End of Create Slug  ======*/
/*=====================================
=            Panel Usuario            =
=====================================*/
static public function ctrPanelUsuario($token, $values){

	$verificarToken = ControladorMember::ctrVerificarToken($token);
	if ($verificarToken != "ok") {return $verificarToken;}

	if ($values != null) {
		$values = $values;
		//actualmente lo uso en new paste
	}else{
		$values = "username, status, email, info_profile, settings_paste, shorteners, settings_ads";
	}

	$userInfo = ModeloMember::mdlUserInfo("users", $values, "token", $token);

	if ($userInfo && $userInfo["status"] == 1) {

		return $userInfo;

	}else{
		return "error traer info";
	}
}

/*=====  End of Panel Usuario  ======*/
/*=====================================
=            Announcements            =
=====================================*/
static public function ctrAnnouncements($token){
	$verificarToken = ControladorMember::ctrVerificarToken($token);
	if ($verificarToken != "ok") {return $verificarToken;}

	$values = "id, title, content, status, date";
	$announcements = ModeloMember::mdlAnnouncements("announcements", "status", $values, "id");
	return $announcements;
}
/*=====  End of Announcements  ======*/
/*======================================
=            Update Profile            =
======================================*/
static public function ctrUpdateProfile($token){
	
	$verificarToken = ControladorMember::ctrVerificarToken($token);
	if ($verificarToken != "ok") {return $verificarToken;}

	if (isset($_POST["facebook"]) && !empty($_POST["facebook"])) {
		$pregMatch = ControladorGeneral::ctrPregMatch("url", $_POST["facebook"]);
		if ($pregMatch == "error") {return $pregMatch;}
	}
	if (isset($_POST["twitter"]) && !empty($_POST["twitter"])) {
		$pregMatch = ControladorGeneral::ctrPregMatch("url", $_POST["twitter"]);
		if ($pregMatch == "error") {return $pregMatch;}
	}
	if (isset($_POST["website"]) && !empty($_POST["website"])) {
		$pregMatch = ControladorGeneral::ctrPregMatch("url", $_POST["website"]);
		if ($pregMatch == "error") {return $pregMatch;}
	}
	if (isset($_POST["aboutme"]) && !empty($_POST["aboutme"])) {
		$pregMatch = ControladorGeneral::ctrPregMatch("content", $_POST["aboutme"]);
		if ($pregMatch == "error") {return $pregMatch;}
	}

	$tabla = "users";
	$search = "token";
	$userInfo = ModeloMember::mdlUserInfo($tabla, "username", $search, $token);

	#cargar imamgen
	if (isset($_FILES["profile-img"]["tmp_name"]) && !empty($_FILES["profile-img"]["tmp_name"])){

		if ($_FILES["profile-img"]["type"] == "image/jpeg" || $_FILES["profile-img"]["type"] == "image/png") {
		}else{
			return "error-image";
		}
		//peso de la imagen para verificar que no sea mayor a 5 mb
		if (filesize($_FILES["profile-img"]["tmp_name"]) <= 5500000) {
		//list trae el ancho y alto original de la imagen
			list($ancho, $alto) = getimagesize($_FILES["profile-img"]["tmp_name"]);

			$nuevoAncho = 300;
			$nuevoAlto = 300;

			$directorio = "vistas/img/profile/";

			$nombreImagen = $userInfo["username"].".jpg";

			$ruta = $directorio.$nombreImagen;

			if ($_FILES["profile-img"]["type"] == "image/jpeg") {
				$origen = imagecreatefromjpeg($_FILES["profile-img"]["tmp_name"]);
			}else{
				$origen = imagecreatefrompng($_FILES["profile-img"]["tmp_name"]);
			}

			$destino = imagecreatetruecolor($nuevoAncho, $nuevoAlto);

			imagecopyresized($destino, $origen, 0, 0, 0, 0, $nuevoAncho, $nuevoAlto, $ancho, $alto);

			imagejpeg($destino, $ruta);

			if (imagejpeg($destino, $ruta)) {
				$updateProfile = ModeloMember::mdlUpdateProfile($tabla, "image", $nombreImagen, $search, $token);
			}
				// Liberar memoria
			clearstatcache();
			imagedestroy($destino);


		}else{
			return "error-image";
		}
	}

	$item = "info_profile";
	$values = json_encode(array("facebook" => $_POST["facebook"],"twitter" => $_POST["twitter"], "website" => $_POST["website"],"aboutme" => $_POST["aboutme"]));

	$updateProfile = ModeloMember::mdlUpdateProfile($tabla, $item, $values, $search, $token);

	return $updateProfile;
}
/*=====  End of Update Profile  ======*/
/*=============================================
=            Update Paste Settings            =
=============================================*/
static public function ctrUpdateSettings($token, $settings){
	
	$verificarToken = ControladorMember::ctrVerificarToken($token);
	if ($verificarToken != "ok") {return $verificarToken;}

	if (isset($_POST["default-title"]) && !empty($_POST["default-title"])) {
		$pregMatch = ControladorGeneral::ctrPregMatch("title", $_POST["default-title"]);
		if ($pregMatch == "error") {return $pregMatch;}
	}

	if (isset($_POST["default-password"]) && !empty($_POST["default-password"])) {

		if ($_POST["default-password"] == "*********") {

			$_POST["default-password"] = $settings["default-password"];
		}else{
			$options = ["cost" => 10];
		
		$_POST["default-password"] = password_hash($_POST["default-password"], PASSWORD_BCRYPT, $options);
		}
	}

	if (!isset($_POST["default-status"])) {
		return "error";
	}
	if ($_POST["default-status"] < 0 || $_POST["default-status"] > 1) {
		$_POST["default-status"] = 1;
	}
	if (!isset($_POST["default-captcha"])) {
		return "error";
	}
	if ($_POST["default-captcha"] < 0 || $_POST["default-captcha"] > 1) {
		$_POST["default-captcha"] = 1;
	}

	$tabla = "users";
	$item = "settings_paste";
	$values = json_encode(array("default-title" => $_POST["default-title"],"default-password" => $_POST["default-password"], "default-status" => $_POST["default-status"],"default-captcha" => $_POST["default-captcha"]));

	$updatePaste = ModeloMember::mdlUpdateProfile($tabla, $item, $values, "token", $token);

	return $updatePaste;
}
/*=====  End of Update Paste Settings  ======*/
/*================================================
=            Update Paste default Ads            =
================================================*/
static public function ctrUpdateAds($token){

	$verificarToken = ControladorMember::ctrVerificarToken($token);
	if ($verificarToken != "ok") {return $verificarToken;}

	if (isset($_POST["default-img"]) && !empty($_POST["default-img"])) {
		$pregMatch = ControladorGeneral::ctrPregMatch("url", $_POST["default-img"]);
		if ($pregMatch == "error") {return $pregMatch;}
	}
	if (isset($_POST["default-url"]) && !empty($_POST["default-url"])) {
		$pregMatch = ControladorGeneral::ctrPregMatch("url", $_POST["default-url"]);
		if ($pregMatch == "error") {return $pregMatch;}
	}
	if (isset($_POST["global-img"]) && !empty($_POST["global-img"])) {
		$pregMatch = ControladorGeneral::ctrPregMatch("url", $_POST["global-img"]);
		if ($pregMatch == "error") {return $pregMatch;}
	}
	if (isset($_POST["global-url"]) && !empty($_POST["global-url"])) {
		$pregMatch = ControladorGeneral::ctrPregMatch("url", $_POST["global-url"]);
		if ($pregMatch == "error") {return $pregMatch;}
	}
	$tabla = "users";

	$item = "settings_ads";

	$values = json_encode(array("default-img" => $_POST["default-img"],"default-url" => $_POST["default-url"], "global-img" => $_POST["global-img"],"global-url" => $_POST["global-url"]));

	$updateAds = ModeloMember::mdlUpdateProfile($tabla, $item, $values, "token", $token);

	return $updateAds;
}
/*=====  End of Update Paste default Ads  ======*/
/*=======================================
=            Update Password            =
=======================================*/
static public function ctrUpdatePassword($token){

	$verificarToken = ControladorMember::ctrVerificarToken($token);
	if ($verificarToken != "ok") {return $verificarToken;}

	if (!isset($_POST["newpassword"]) || empty($_POST["newpassword"]) || !isset($_POST["re-newpassword"]) || empty($_POST["re-newpassword"]) || !isset($_POST["actual-password"]) || empty($_POST["actual-password"])) {
		return "error";
	}
	if ($_POST["newpassword"] != $_POST["re-newpassword"]) {
		return "error";
	}

	$values = "id, username, password";
	
	$userInfo = ModeloMember::mdlUserInfo("users", $values, "token", $token);
	
	if (empty($userInfo)) {return "error";}
	
	if ($userInfo["id"] != $_SESSION["id_user"] || !password_verify($_POST["actual-password"], $userInfo["password"]) ) {
		return "error";
	}

	$options = ["cost" => 10];
	$_POST["newpassword"] = password_hash($_POST["newpassword"], PASSWORD_BCRYPT, $options);

	$updatePassword = ModeloMember::mdlUpdateProfile("users", "password", $_POST["newpassword"], "token", $token);

	return $updatePassword;
}
/*=====  End of Update Password  ======*/
/*=========================================
=            Update Shorteners            =
=========================================*/
static public function ctrUpdateShorteners($token, $shorteners){
	$verificarToken = ControladorMember::ctrVerificarToken($token);
	if ($verificarToken != "ok") {return $verificarToken;}

	if (isset($_POST["update-shorteners"])) {
		$initialArray = null;
		$clave = 0;
		foreach ($shorteners as $key => $value) {
			if ($value["status"] != 0) {
				$shortener = $value["name"];
				if (isset($_POST["$shortener"]) && !empty($_POST["$shortener"])) {
					$pregMatch = ControladorGeneral::ctrPregMatch("title", $_POST["$shortener"]);
					if ($pregMatch == "error") {return $pregMatch;}
				}
				$initialArray[$clave++] = $newArray = array("name" => $shortener, "api" => $_POST["$shortener"]);
			}
		}
		$initialArray = json_encode($initialArray);
		$updateShorteners = ModeloMember::mdlUpdateProfile("users", "shorteners", $initialArray, "token", $token);
		return $updateShorteners;
	}
}

/*=====  End of Update Shorteners  ======*/

/*==================================
=            Save Paste            =
==================================*/
static public function ctrGuardarPaste($token){
	if (isset($_POST["create-paste"])) {

		$verificarToken = ControladorMember::ctrVerificarToken($token);
		if ($verificarToken != "ok") {return $verificarToken;}

		if (empty($_POST["paste-title"])) {

			$_POST["paste-title"] = "Untitled";

		}elseif(!empty($_POST["paste-title"])) {
			
			$pregMatch = ControladorGeneral::ctrPregMatch("title", $_POST["paste-title"]);
			
			if ($pregMatch == "error") {

				return $pregMatch;

			}else{

				$_POST["paste-title"] = trim($_POST["paste-title"]);

				$_POST["paste-title"] = htmlspecialchars($_POST["paste-title"]);

				$_POST["paste-title"] = stripcslashes($_POST["paste-title"]);

			}
		}

		if (!empty($_POST["paste-password-p"])) {

			if ($_POST["paste-password-p"] == "**********") {
				$defaultData = ControladorMember::ctrPanelUsuario($token, "status, settings_paste");
				$settingsPaste = json_decode($defaultData["settings_paste"], true);
				echo '<pre>'; print_r($settingsPaste); echo '</pre>';
				$_POST["paste-password-p"] = $settingsPaste["default-password"];

			}else{

			$options = ["cost" => 10];
			$_POST["paste-password-p"] = password_hash($_POST["paste-password-p"], PASSWORD_BCRYPT, $options);

			}
		}else{
			$_POST["paste-password-p"] = NULL;
		}
		if (isset($_POST["paste-captcha"])) {
			$_POST["paste-captcha"] = 1;
		}else{
			$_POST["paste-captcha"] = 0;
		}
		if (isset($_POST["paste-shortener"])) {
			$_POST["paste-shortener"] = 1;
		}else{
			$_POST["paste-shortener"] = 0;
		}

		if (!empty($_POST["paste-banner-img"])) {
			
			$pregMatch = ControladorGeneral::ctrPregMatch("url", $_POST["paste-banner-img"]);
			
			if ($pregMatch == "error") {return $pregMatch;}

		}else{
			$_POST["paste-banner-img"] = NULL;
		}

		if (!empty($_POST["paste-banner-url"])) {

			$pregMatch = ControladorGeneral::ctrPregMatch("url", $_POST["paste-banner-url"]);
			
			if ($pregMatch == "error") {return $pregMatch;}

		}else{
			$_POST["paste-banner-url"] = NULL;
		}

		if (!isset($_POST["paste-list"])) {
			return "error";
		}

		if ($_POST["paste-list"] < 0 || $_POST["paste-list"] > 1) {
			$_POST["paste-list"] = 1;
		}

		$slug = ControladorMember::ctrCreateSlug(3,7);

		$tabla = "pastes";
		$datos = array("id_user" => $_SESSION["id_user"],
			"status" => 1,
			"title" => $_POST["paste-title"],
			"slug" => $slug,
			"content" => $_POST["paste"],
			"commentary" => NULL,
			"bannerImg" => $_POST["paste-banner-img"],
			"bannerUrl" => $_POST["paste-banner-url"],
			"password" => $_POST["paste-password-p"],
			"expiration" => 0,
			"list" => $_POST["paste-list"],
			"captcha" => $_POST["paste-captcha"],
			"shortener" => $_POST["paste-shortener"],
			"report" => 0,
			"views" => 0,
			"ip" => $_SERVER['REMOTE_ADDR'],
		);
		$savePaste = ModeloMember::mdlGuardarPaste($tabla, $datos);
		if ($savePaste == "ok") {

			$generalWeb = ControladorGeneral::ctrOptions("dominio");
			$urlWeb = $generalWeb["content"]."/".$slug;
			header("Location: $urlWeb");
			die();

		}else{
			return "error";
		}

	}

}
/*=====  End of Save Paste  ======*/
/*======================================================
=            Mostrar Pastes en el Dashboard            =
======================================================*/
static public function ctrMostrarRow($token, $paginaActual){
	$datosPorPagina = 10;
		
	$verificarToken = ControladorMember::ctrVerificarToken($token);
	if ($verificarToken != "ok") {return $verificarToken;}

		$tabla = "pastes";
		
		$conditions = array("id_user", $_SESSION["id_user"], "id");

		$cantidadDatos = ModeloMember::mdlMostrarRow($tabla, $conditions, null, null, null);

		$totalPaginas = ceil($cantidadDatos[0]/$datosPorPagina); //solo usado para enviar a la vista

		$desde = ($paginaActual-1)*$datosPorPagina;
		
		$values = "id_user, status, title, slug, password, list, captcha, shortener, report, views, date";

		$respuesta = ModeloMember::mdlMostrarRow($tabla, $conditions, $values, $desde, $datosPorPagina);
		
		if ($respuesta) {

			$respuesta["totalpaginas"] = $totalPaginas;

			return $respuesta;

		}else{
			return $respuesta;
		}

}
/*=====  End of Mostrar Pastes en el Dashboard  ======*/
/*====================================
=            Editar Paste            =
====================================*/
static public function ctrTraerEditar($token, $value){

	$verificarToken = ControladorMember::ctrVerificarToken($token);
	if ($verificarToken != "ok") {return $verificarToken;}
	
	$pregMatch = ControladorGeneral::ctrPregMatch("slug", $value);
	if ($pregMatch == "error") {return $pregMatch;}

	$respuesta = ModeloMember::mdlTraerEditar("pastes", "slug", $value);

	if (empty($respuesta["id"])) {
		return "error";
	}

	$verificarAuthor = ControladorMember::ctrVerificarAuthor($token, $respuesta["id_user"]);
	if ($verificarAuthor != "ok") {return $verificarAuthor;}

	if ($respuesta["status"] != 3) {
		return $respuesta;
	}else{
		return "error";
	}
}

static public function ctrUpdatePaste($token, $value, $slug){

	if (isset($_POST["update-paste"])) {

		$verificarToken = ControladorMember::ctrVerificarToken($token);
		if ($verificarToken != "ok") {return $verificarToken;}

		$pregMatch = ControladorGeneral::ctrPregMatch("slug", $slug);
		if ($pregMatch == "error") {return $pregMatch;}

		$verificarAuthor = ControladorMember::ctrVerificarAuthor($token, $_SESSION["id_user"]);
		if ($verificarAuthor != "ok") {return $verificarAuthor;}

			if ($_POST["update-password"] == "*********") {
				
				$_POST["update-password"] = "no edit";

			}elseif(empty($_POST["update-password"])){

				$_POST["update-password"] = NULL;

			}else{
				$options = ["cost" => 10];
				$_POST["update-password"] = password_hash($_POST["update-password"], PASSWORD_BCRYPT, $options);
			}

			if (empty($_POST["update-title"])) {

				$_POST["update-title"] = "Untitled";

			}elseif(!empty($_POST["update-title"])) {
				$pregMatch = ControladorGeneral::ctrPregMatch("title", $value);
				if ($pregMatch == "error") {return $pregMatch;}

				$_POST["update-title"] = trim($_POST["update-title"]);
				$_POST["update-title"] = htmlspecialchars($_POST["update-title"]);
				$_POST["update-title"] = stripcslashes($_POST["update-title"]);
			}
			
			if (!empty($_POST["update-banner-img"])) {

				$pregMatch = ControladorGeneral::ctrPregMatch("url", $_POST["update-banner-img"]);
				if ($pregMatch == "error") {return $pregMatch;}

			}else{
				$_POST["update-banner-img"] = NULL;
			}

			if (!empty($_POST["update-banner-url"])) {

				$pregMatch = ControladorGeneral::ctrPregMatch("url", $_POST["update-banner-url"]);
				if ($pregMatch == "error") {return $pregMatch;}

			}else{
				$_POST["update-banner-url"] = NULL;
			}

			if (isset($_POST["update-captcha"])) {
				$_POST["update-captcha"] = 1;
			}else{
				$_POST["update-captcha"] = 0;
			}
			if (isset($_POST["update-shortener"])) {
				$_POST["update-shortener"] = 1;
			}else{
				$_POST["update-shortener"] = 0;
			}
			if (!isset($_POST["update-list"])) {
				return "error";
			}
			if ($_POST["update-list"] < 0 || $_POST["update-list"] > 1) {
				$_POST["update-list"] = 1;
			}

			$tabla = "pastes";
			$values = array("item" => "id",
				"value" => $value,
				"title" => $_POST["update-title"],
				"content" => $_POST["paste"],
				"bannerImg" => $_POST["update-banner-img"],
				"bannerUrl" => $_POST["update-banner-url"],
				"password" => $_POST["update-password"],
				"list" => $_POST["update-list"],
				"captcha" => $_POST["update-captcha"],
				"shortener" => $_POST["update-shortener"]
			);
			$updatePaste = ModeloMember::mdlEditar($tabla, $values);

			if ($updatePaste == "ok") {

				$generalWeb = ControladorGeneral::ctrOptions("dominio");
				$urlWeb = $generalWeb["content"]."/".$slug;
				header("Location: $urlWeb");
				die();

			}else{
				return "error";
			}

	}
}
/*=====  End of Editar Paste  ======*/
/*====================================
=            Borrar Items            =
====================================*/
static public function ctrDeleteItem($token, $value){
	
	$verificarToken = ControladorMember::ctrVerificarToken($token);
	if ($verificarToken != "ok") {return $verificarToken;}

	$pregMatch = ControladorGeneral::ctrPregMatch("slug", $value);
	if ($pregMatch == "error") {return $pregMatch;}

	if (!isset($value)) { return "error"; }

	$respuesta = ModeloMember::mdlTraerEditar("pastes", "slug", $value);

	if (empty($respuesta[0])) {
		return "error";
	}
	$verificarAuthor = ControladorMember::ctrVerificarAuthor($token, $respuesta[1]);
	if ($verificarAuthor != "ok") {return $verificarAuthor;}

	$deleteItem = ModeloMember::mdlDeleteItem("pastes", "id", $respuesta[0]);
	return $deleteItem;

}
/*=====  End of Borrar Items  ======*/
}