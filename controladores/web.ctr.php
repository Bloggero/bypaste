<?php 
class ControladorWeb{
/*=========================================================
=            Objetos sin necesidad de usuarios            =
=========================================================*/
/*==========================================
=            Save Paste Anon               =
==========================================*/
static public function ctrGuardarPasteAnon(){
	if (isset($_POST["create-paste"])) {

		$captcha = ControladorGeneral::ctrCaptcha("secret");
		if ($captcha == "error") {return $captcha;}

		if (empty($_POST["paste-title"])) {

			$_POST["paste-title"] = "Untitled";

		}elseif(!empty($_POST["paste-title"])){

			$pregMatch = ControladorGeneral::ctrPregMatch("title", $_POST["paste-title"]);

			if ($pregMatch == "error") {

				return $pregMatch;

			}else{

				$_POST["paste-title"] = trim($_POST["paste-title"]);

				$_POST["paste-title"] = htmlspecialchars($_POST["paste-title"]);

				$_POST["paste-title"] = stripcslashes($_POST["paste-title"]);

			}

		}

		if (!empty($_POST["paste-password"])) {

			$options = ["cost" => 10];
			$_POST["paste-password"] = password_hash($_POST["paste-password"], PASSWORD_BCRYPT, $options);

		}else{
			$_POST["paste-password"] = NULL;
		}
		if (isset($_POST["paste-captcha"])) {
			$_POST["paste-captcha"] = 1;
		}else{
			$_POST["paste-captcha"] = 0;
		}
		/*crear slug*/
		$caracteresPermitidos = "0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ";
		$limit = mt_rand(3, 7);
		$i = 0;
		while ($i < 1) {
			$slug = substr(str_shuffle($caracteresPermitidos), 0, $limit);
			$tablaSlug = "pastes";
			$itemsSlug = "slug";
			$verificarSlug = ModeloWeb::mdlVerificarSlug($tablaSlug, $itemsSlug, $slug);
			$i = (empty($verificarSlug[0][0])?1:0);
		}

		/*//crear slug*/

		$tabla = "pastes";
		$values = array("id_user" => 1,
			"status" => 1,
			"title" => $_POST["paste-title"],
			"slug" => $slug,
			"content" => $_POST["paste"],
			"commentary" => NULL,
			"bannerImg" => NULL,
			"bannerUrl" => NULL,
			"password" => $_POST["paste-password"],
			"expiration" => 0,
			"list" => 1,
			"captcha" => $_POST["paste-captcha"],
			"shortener" => 0,
			"report" => 0,
			"views" => 0,
			"ip" => $_SERVER['REMOTE_ADDR'],
		);
		$savePaste = ModeloWeb::mdlGuardarPaste($tabla, $values);

		if ($savePaste == "ok") {

			echo '<script>

			if ( window.history.replaceState ) {

				window.history.replaceState( null, null, window.location.href );

			}
			</script>';

			$generalWeb = ControladorGeneral::ctrOptions("dominio");
			$urlWebPasteAnon = $generalWeb["content"]."/".$slug;
			header("Location: $urlWebPasteAnon");
			die();

		}else{
			return "error";
		}
	}
}
/*=====  End of Save Paste Anon  ======*/
/*==================================
=            Show Paste            =
==================================*/
static public function ctrMostrarPaste($value){
	
	if (!isset($value)) {
		return "error";
	}

	$pregMatch = ControladorGeneral::ctrPregMatch("slug", $value);
	if ($pregMatch == "error") {return $pregMatch;}


	$respuesta = ModeloWeb::mdlMostrarPaste("pastes", "slug", $value);

	if (isset($respuesta["id"])) {

		if ($respuesta["status"] == 1) {

				//si es el owner o admin puede ver todo sin saltar nada
			if (isset($_SESSION["id_user"]) && $respuesta["id_user"] == $_SESSION["id_user"] || isset($_SESSION["role"]) && $_SESSION["role"] == "admin") {
					$respuesta["captcha"] = 0;
					$respuesta["password"] = null;
					$respuesta["shortener"] = null;
			}
			/*El infooalert es para mientras, esto busca el short que viene despues de acortar y saltar el enlace*/
			$infoAlert = $_SERVER["REQUEST_URI"];

			$infoAlert = explode("short", $infoAlert);

			if (isset($infoAlert[1])) {
				if (!empty($infoAlert[1])) {
					$respuesta["shortener"] = null;
				}
			}
			/*//*/
			if (isset($_POST["protected"])) {
				/*este protected contempla password, captcha y shortener*/
				/*verifica si tiene cada uno de los bloqueo y si es asi los agrega a un array, en caso de que tenga shortener entonces los quita momentaneamente y luego de saltar el enlace ya agrega el resto*/

					//verificamos las opciones esto es cuando tiene pass o captcha
				if (!empty($respuesta["password"])) {
					$protected1 = 1;
				}else{
					$protected1 = 0;
				}

				if ($respuesta["captcha"] == 1) {
					$protected2 = 1;
				}else{
					$protected2 = 0;

				}
				if ($respuesta["shortener"] == 1) {
					$protected1 = 0;
					$protected1 = 0;
					$protected3 = 1;

				}else{
					$protected3 = 0;
				}

				#pass
				if ($protected1 == 1) {

					if (isset($_POST["password"])) {

						if (!empty($_POST["password"])) {
							if (password_verify($_POST["password"], $respuesta["password"])) {

								$respuesta["password"] = null;
								$responseProtected1 = 0;

							}else{
								$responseProtected1 = 2;
								//return "failed password";
							}
						}else{
							$responseProtected1 = 1;
						}
					}else{
						$responseProtected1 = 1;

					}

				}else{
					$responseProtected1 = 0;
				}

				#captcha
				if ($protected2 == 1) {

					if (isset($_POST["g-recaptcha-response"])) {

						$captcha = ControladorGeneral::ctrCaptcha("secret");


						if ($captcha == "error") {

							$responseProtected2 = 1;

						}else{
							
							$responseProtected2 = 0;
							
						}
					}
				}else{
					$responseProtected2 = 0;
				}
				#shortener
				if ($protected3 == 1) {

					$pregMatch = ControladorGeneral::ctrPregMatch("slug", $value);
					if ($pregMatch == "error") {return $pregMatch;}
					
					$datosUsuario = ModeloWeb::mdlTraerUsuario("users", "id", $respuesta["id_user"], "shorteners");
					
					$arrayInfo = json_decode($datosUsuario["shorteners"], true);
					
					$newArray = null;
					$clave = 0;
					$slug = $value;/*creo esta variable para que no tome $value el valor del foreach*/
					$contador = 0;
					foreach ($arrayInfo as $key => $value) {

						if (!empty($value["api"])) {
							$contador++;
							/*trae solo los que tienen una api*/
							$newArray[$clave++] = array("name" => $value["name"], "api" => $value["api"]);
						}

					}
					if ($contador == 0) {
						#debug
						/*por algun motivo no tiene la informacion de los acortadores entonces que redirija sin acortar, esto como prevencion de fallos por si hacen algo sin permiso*/
						/*cambiar esto luego ya que no esta bien structurado*/
						$generalWeb = ControladorGeneral::ctrOptions("dominio");
						$urlWeb = $generalWeb["content"];
						$sendUrl = $urlWeb."/".$slug."?short="."sh";

						header("Location: $sendUrl");
   						die();
					}

					/*uso uno al azar, esto como un rotadoro*/
					$roll = rand(0, count($newArray)-1);
					
					$generalWeb = ControladorGeneral::ctrOptions("dominio");
					$urlWeb = $generalWeb["content"];

					$generalWeb = ControladorGeneral::ctrOptions("shorteners");
					$shorteners = json_decode($generalWeb["content"], true);

					/*devuelve la posicion del acortador en los aceptados*/
   					$infoShort = array_search($newArray[$roll]["name"], array_column($shorteners, "name"));

   					if (!$infoShort) {
   						return "error";
   					}
   					#creo un token
   					$caracteresPermitidos = "0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ";
					$limit = mt_rand(15, 30);
					$shortToken = substr(str_shuffle($caracteresPermitidos), 0, $limit);
					#creo la url
					$sendUrl = $urlWeb."/".$slug."?short=".$shortToken;


					switch ($shorteners[$infoShort]["url"]) {
						/*aqui adentro ponemos personalizado segun sea la web, si son adlinkfly script como la mayoria entonces no se agrega abajo sino que queda como default*/
						case 'http://ouo.io/':
						$shortUrl = $shorteners[$infoShort]["url"] ."qs/" . $newArray[$roll]["api"] . "?s=" . $sendUrl;
						break;
						case 'http://adf.ly/':
						$shortUrl = $shorteners[$infoShort]["url"] . $newArray[$roll]["api"] . "/" . $sendUrl;

						break;
						
						default:
						$shortUrl = $shorteners[$infoShort]["url"] ."st?api=" . $newArray[$roll]["api"] . "&url=" . $sendUrl;
						break;
					}

   					if ($shorteners[$infoShort]["status"] == 0) {
   						/*si esta inactivo el acortador entonces que lo deje pasar sin problemas*/
   						header("Location: $sendUrl");
   						die();
   					}

   					if (!$shortUrl) {
   						return "error";
   					}
						$responseProtected3 = 1;
				}else{
					$responseProtected3 = 0;
				}


				if ($responseProtected1 == 0 && $responseProtected2 == 0 && $responseProtected3 == 0) {

						//ambos son correctos

					echo '<script>

					if ( window.history.replaceState ) {

						window.history.replaceState( null, null, window.location.href );

					}
					</script>';

				}else{
					//ambos o ninguno es correcto

					if ($responseProtected1 == 2) {
							//si la contraseña es incorrecta
						$protected = array("protected" => 1, "password" => $protected1, "captcha" => $protected2, "error-password" => 1);

					}elseif (isset($shortUrl) && $responseProtected3 == 1) {
						header("Location: $shortUrl");
						die();
					}else{

						$protected = array("protected" => 1, "password" => $protected1, "captcha" => $protected2);

					}
					return $protected;

				}

			}

				/*Si no esta la peticion para verificar pass y captcha y tampoco
				 se envio un reporte verificamos si usa pass y captcha por lo general
				 se ejecuta solo la primera vez que ingresamos*/
				 if (!isset($_POST["protected"]) && !isset($_POST["send-report"])) {
				 	if (!empty($respuesta["password"])) {
				 		$protected1 = 1;
				 	}else{
				 		$protected1 = 0;
				 	}

				 	if ($respuesta["captcha"] == 1) {
				 		$protected2 = 1;
				 	}else{
				 		$protected2 = 0;

				 	}
				 	if ($respuesta["shortener"] == 1) {
				 		$protected3 = 1;
				 	}else{
				 		$protected3 = 0;

				 	}

				 	if ($protected1 == 0 && $protected2 == 0 && $protected3 == 0) {
				 	}else{

				 		$protected = array("protected" => 1, "password" => $protected1, "captcha" => $protected2, "shortener" => $protected3);

				 		return $protected;
				 	}
				 }

				 $actualizarView = ModeloWeb::mdlActualizarView("pastes", "id", "views", $respuesta["id"], $respuesta["views"]);

				if ($respuesta["id_user"] == 1) { //si el usuario es anonymous

					$respuesta["username"] = "anonymous";

					return $respuesta;

				}else{

					$datosUsuario = ModeloWeb::mdlTraerUsuario("users", "id", $respuesta["id_user"], "username");

					$respuesta["username"] = $datosUsuario["username"];

					if ($respuesta["username"] == "") {
						$respuesta["username"] = "anonymous";
					}

					return $respuesta;
				}

			}elseif($respuesta["status"] == 2 || $respuesta["status"] == 3) {
				return "error";
			}

		}else{
			return "error"; //no hay respuesta
		}

	}




/*=====  End of Show Paste  ======*/

/*=================================
=            Recientes            =
=================================*/

static public function ctrRecientes($paginaActual, $modulo){
	$datosPorPagina = 25;

	$tabla = "pastes";
	$conditions = array("status", 1, "list", 1, "id");

	$datos = "id";

	$cantidadDatos = ModeloWeb::mdlRecientes($tabla, $conditions, $datos, null, null);

	$totalPaginas = ceil($cantidadDatos[0]/$datosPorPagina); //solo usado para enviar a la vista
	
	$desde = ($paginaActual-1)*$datosPorPagina;

	if ($modulo == "basic") {
		$datos = "title, slug, password, captcha, shortener, views, date";
		$datosPorPagina = 10;
	}elseif ($modulo == "extensive") {
		$datos = "id, title, slug, password, captcha, shortener, views, date";
	}else{
		$datos = "id, title, slug, password, captcha, shortener, views, date";
	}

	$respuesta = ModeloWeb::mdlRecientes($tabla, $conditions, $datos, $desde, $datosPorPagina);

	if ($respuesta) {
		if ($modulo == "basic") {
			return $respuesta;
		}
		$respuesta["totalpaginas"] = $totalPaginas;
		
		return $respuesta;
	}else{
		return "error";
	}
}

/*=====  End of Recientes  ======*/
/*===============================
=            Pages             =
===============================*/
static public function ctrMostrarPaginas($value){
	if (!isset($value)) {
		return "error";
	}
	$pregMatch = ControladorGeneral::ctrPregMatch("slug", $value);
	if ($pregMatch == "error") {
		return $pregMatch;
	}else{
		
		$tabla = "pages";
		
		$item = "slug";
		
		$traerPagina = ModeloWeb::mdlMostrarPaginas($tabla, $item, $value);
		
		if ($traerPagina) {

			return $traerPagina;

		}else{

			return "error";
		}
	}
}
/*=====  End of Pages  ======*/
/*====================================
=            Report Paste            =
====================================*/
static public function ctrReportar($value, $type, $reason, $addr){

	if (isset($_POST["send-report"])) {

		if (!empty($value)) {
			
			$pregMatch = ControladorGeneral::ctrPregMatch("slug", $value);
			
			if ($pregMatch == "error") {return $pregMatch;}
			
			$pregMatch = ControladorGeneral::ctrPregMatch("content", $reason);
			
			if ($pregMatch == "error") {$reason = null;}


			$tabla = "reports";
			$values = array("slug" => $value,
				"type" => null,
				"commentary" => $reason,
				"status" => 0,
				"ip" => $addr);

			$enviarReporte = ModeloWeb::mdlReportar($tabla, $values);

			return $enviarReporte;


		}else{
			return "error";
		}
	}
}
/*=====  End of Report Paste  ======*/
/*====================================
=            User Profile            =
====================================*/
static public function ctrUserProfile($user, $modulo){

	$pregMatch = ControladorGeneral::ctrPregMatch("username", $user);
		
	if ($pregMatch == "error") {return $pregMatch;}

	$tabla = "users";
	$item = "username";
	$values = "id, username, image, info_profile";

	$infoUser = ModeloWeb::mdlUserProfile($tabla, $item, $user, $values);

	if (!empty($infoUser["id"])) {

		if ($modulo == "basic") {
			//la informacion basica sin los pastes
			return $infoUser;

		}elseif ($modulo == "extensive") {
			//informaccion ya con pastes

			$tabla = "pastes";
			$values = "id, id_user, status, title, slug, list, views, date";

			$item = "id_user";

			$pastes = ModeloWeb::mdlUserPastes($tabla, $values, $item, $infoUser["id"], 10);

			$infoUser["pastes"] = $pastes; 

			return $infoUser;
		}
	}else{
		return "error";
	}
}
/*=====  End of User Profile  ======*/
/*===============================
=            Contact            =
===============================*/
static public function ctrSendMessage(){

	if (isset($_POST["send-message"])) {

		$captcha = ControladorGeneral::ctrCaptcha("secret");
		if ($captcha == "error") {return $captcha;}

		if (!isset($_POST["checkemail"])) {
			return "error";
		}
		if (!empty($_POST["your-name"]) && !empty($_POST["your-email"]) && !empty($_POST["your-subjet"]) && !empty($_POST["your-message"])) {

			$pregMatch = ControladorGeneral::ctrPregMatch("content", $_POST["your-name"]);
			if ($pregMatch == "error") {return $pregMatch;}

			$pregMatch = ControladorGeneral::ctrPregMatch("email", $_POST["your-email"]);

			if ($pregMatch == "error") {return $pregMatch;}

			$pregMatch = ControladorGeneral::ctrPregMatch("content", $_POST["your-subjet"]);

			if ($pregMatch == "error") {return $pregMatch;}

			$pregMatch = ControladorGeneral::ctrPregMatch("content", $_POST["your-message"]);

			if ($pregMatch == "error") {return $pregMatch;}

		$message = "Nombre: ". "<b>".$_POST["your-name"]. "</b>" . "<br>" . "Mensaje:" . "<br>" . $_POST["your-message"];

			$send = ControladorEmail::ctrEnviarEmail("contact", $_POST["your-name"], $_POST["your-email"], $_POST["your-subjet"], $message);
			return $send;
		}else{
			return "error";
		}
	}
} 
/*=====  End of Contact  ======*/

}