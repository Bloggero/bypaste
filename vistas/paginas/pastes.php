<?php 
if (isset($rutas[1])) {
	/*si hay mas que solo el slug redirija solo al slug*/
	$quitarRutas = $urlWeb."/".$rutas[0]; 
	header("Location: $quitarRutas");
	die();

}elseif($rutas[0] == "recent") {
#pastes recientes
	include "modulos/recientes.php";

}elseif($rutas[0] == "contact") {
#contactar
	include "modulos/contact.php";

}elseif($rutas[0] == "partners") {
#contactar
	include "modulos/partners.php";

}elseif($rutas[0] == "404") {
#error 404
	include "modulos/404.php";

}else{
#paste
	include "modulos/pastes/contenido.php";
}
