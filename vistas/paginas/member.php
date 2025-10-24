<?php 
if (!isset($_SESSION["token_user"])) {
	header("Location: $urlWeb/auth/signin");
	die();
}
if (!isset($rutas[1])) {
	header("Location: $urlWeb/member/dashboard");
	die();
}
#rutas aceptadas
$onlyRute = array("dashboard", "edit", "new", "profile");
$onlyRute = in_array($rutas[1], $onlyRute);
if ($onlyRute != 1) {
	header("Location: $urlWeb/member/dashboard");
	die();
}

$verificarStatus = ControladorMember::ctrUserStatus($_SESSION["token_user"]);
if ($verificarStatus == "error") {
	$urlWeb = $urlWeb."/auth/logout";
	header("Location: $urlWeb");
	die();		
}

if ($rutas[1] == "profile" && !isset($rutas[2])) {
		#perfil

	include "modulos/members/profile.php";

}elseif($rutas[1] == "dashboard") {
		#dashboard

	include "modulos/members/dashboard.php";

}elseif($rutas[1] == "new") {
		#nuevo paste de usuario

	include "modulos/members/new.php";


}elseif($rutas[1] == "edit") {
		#editar paste

	include "modulos/members/edit.php";

}else{
		#error
	include "modulos/404.php";
}
