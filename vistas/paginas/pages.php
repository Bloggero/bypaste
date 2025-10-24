<?php 
if (!isset($rutas[1]) || isset($rutas[2])) {
	include "paginas/404.php";
	die();
}
include "modulos/mostrar-pages.php";