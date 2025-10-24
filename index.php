<?php 
session_start();

require_once "controladores/plantilla.ctr.php";
require_once "controladores/general.ctr.php";

if (isset($_SESSION["token_user"])) {
	if ($_SESSION["role"] == "admin") {
		require_once "controladores/admin.ctr.php";
		require_once "modelos/admin.mdl.php";
	}
	require_once "controladores/members.ctr.php";
	require_once "modelos/members.mdl.php";
}else{
	require_once "controladores/auth.ctr.php";
	require_once "modelos/auth.mdl.php";
}

require_once "controladores/web.ctr.php";
require_once "modelos/web.mdl.php";
/*email*/
require_once "controladores/mail.ctr.php";
require_once "extensions/vendor/autoload.php";

$plantilla = new ControladorPlantilla();
$plantilla -> ctrTraerPlantilla();

