<?php 
if (!isset($rutas[1])) {
	header("Location: $urlWeb");
	die();
}
include "modulos/memberprofile.php";