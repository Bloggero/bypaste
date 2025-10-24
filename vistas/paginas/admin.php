<?php 
if (!isset($_SESSION["token_user"])) {
	header("Location: $urlWeb/auth/signin");
	die();
}
if (!isset($rutas[1])) {
	header("Location: $urlWeb/admin/dashboard");
	die();
}
#rutas aceptadas
$onlyRute = array("dashboard", "users", "pastes", "pages", "announcements", "shorteners", "reports");
$onlyRute = in_array($rutas[1], $onlyRute);
if ($onlyRute != 1) {
	header("Location: $urlWeb/admin/dashboard");
	die();
}

//verifico que si sea rol admin y que si tenga permisos
if (isset($_SESSION["role"]) && $_SESSION["role"] == "admin") {
	$role = ControladorAdmin::ctrVerificarAdmin($_SESSION["token_user"], $_SESSION["role"]);
	if ($role == "error") {
		$urlWeb = $urlWeb."/member/dashboard";
		header("Location: $urlWeb");
		die();
	}

}else{
	$urlWeb = $urlWeb."/member/dashboard";
	header("Location: $urlWeb");
	die();
}

if ($rutas[1] == "users") {
		#usuarios

	include "modulos/admin/users.php";

}elseif($rutas[1] == "dashboard") {
		#dashboard

	include "modulos/admin/dashboard.php";

}elseif($rutas[1] == "pastes") {
		#nuevo paste de usuario

	include "modulos/admin/pastes.php";


}elseif($rutas[1] == "pages") {
		#nuevo paste de usuario

	include "modulos/admin/pages.php";


}elseif($rutas[1] == "announcements") {
		#nuevo paste de usuario

	include "modulos/admin/announcements.php";


}elseif($rutas[1] == "reports") {
		#editar paste

	include "modulos/admin/reports.php";

}elseif($rutas[1] == "shorteners") {
		#editar paste

	include "modulos/admin/shorteners.php";

}else{
		#error
	include "modulos/404.php";
}
