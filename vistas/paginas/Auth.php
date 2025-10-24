<?php 
if (!isset($rutas[1])) { 
	header("Location: $urlWeb/auth/signin");
	die();
}
#rutas aceptadas
$onlyRute = array("signin", "signup", "forgot-password", "logout");

$onlyRute = in_array($rutas[1], $onlyRute);

if ($onlyRute != 1) {

	header("Location: $urlWeb/auth/signin");

	die();

}

if ($rutas[1] == "signin") {

	include "modulos/auth/signin.php";

}elseif ($rutas[1] == "signup") {

	include "modulos/auth/signup.php";


}elseif ($rutas[1] == "forgot-password") {

	include "modulos/auth/forgot-password.php";

}elseif ($rutas[1] == "logout") {

	session_destroy();
	header("Location: $urlWeb/auth/signin");
	die();

}