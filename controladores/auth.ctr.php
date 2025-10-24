<?php 

class ControladorAuth{
/*================================
=            Register            =
================================*/
static public function ctrRegistrar(){

	if (isset($_POST["register"])) {

		$captcha = ControladorGeneral::ctrCaptcha("secret");
		if ($captcha == "error") {return $captcha;}

		if (!isset($_POST["agree"])) {
			return "error";
		}
		if (!empty($_POST["username"])) {
			$_POST["username"] = trim($_POST["username"]);
		}else{
			return "error";
		}
		if (!empty($_POST["email"])) {
			$_POST["email"] = trim($_POST["email"]);
		}else{
			return "error";
		}

		
		$pregMatch = ControladorGeneral::ctrPregMatch("username", $_POST["username"]);
		
		if ($pregMatch == "error") {return $pregMatch;}
		
		$pregMatch = ControladorGeneral::ctrPregMatch("email", $_POST["email"]);
		
		if ($pregMatch == "error") {return $pregMatch;}

		$tabla = "users";

		$item = "username";
		
		$infoVerificarUser = ModeloAuth::mdlinfoVerificar($tabla, $item, $_POST["username"]);

		if (empty($infoVerificarUser[0])) {

			$item = "email";

			$infoVerificarEmail = ModeloAuth::mdlinfoVerificar($tabla, $item, $_POST["email"]);

			if (empty($infoVerificarEmail[0])) {

				if ($_POST["password"] == $_POST["re-password"]) {
					$options = ["cost" => 10];
					$_POST["password"] = password_hash($_POST["password"], PASSWORD_BCRYPT, $options);
				}else{

					return "error";
				}

			}else{
				return "error";

			}
		}else{
			return "error";
		}

		/*crear Token*/
		$caracteresPermitidos = "0123456789abcdefghijklmnopqrstuvwxyz";
		$limit = mt_rand(49, 50);
		$i = 0;
		$tabla = "users";
		$item = "username";
		while ($i < 1) {
			$newToken = substr(str_shuffle($caracteresPermitidos), 0, $limit);
			$infoverificarToken = ModeloAuth::mdlinfoVerificar($tabla, $item, $newToken);
			$i = (empty($infoverificarToken[0][0])?1:0);
		}

		/*//crear Token*/

		$tabla = "users";

		$infoProfile = json_encode(array("facebook" => "", "twitter" => "", "website" => "", "aboutme" => ""));

		$settingsPaste = json_encode(array("default-title" => "","default-password" => "", "default-status" => "1","default-captcha" => "0"));

		$settingsAds = json_encode(array("default-img" =>"","default-url" => "", "global-img" => "","global-url" => ""));

		$shorteners = json_encode(array("name" =>"","api" => ""));

		$items = "id, username, status, role, email, password, image, token, info_profile, settings_paste, settings_ads, shorteners, ip";

		$values = array("username" => $_POST["username"],
			"status" => 1,
			"role" => "member",
			"email" => $_POST["email"],
			"password" => $_POST["password"],
			"image" => "defaultuser.png",
			"token" => $newToken,
			"info_profile" => $infoProfile,
			"settings_paste" => $settingsPaste,
			"settings_ads" => $settingsAds,
			"shorteners" => $shorteners,
			"ip" => $_SERVER["REMOTE_ADDR"]);

		$respuesta = ModeloAuth::mdlRegistrar($tabla, $items, $values);

		if ($respuesta == "ok") {

					#Creo las sesion o lo que siga para verificar

			echo '<script>

			if ( window.history.replaceState ) {

				window.history.replaceState( null, null, window.location.href );

			}
			</script>';
			$generalWeb = ControladorGeneral::ctrOptions("dominio");
			$urlWeb = $generalWeb["content"]."/"."auth"."/"."signin?success";
			header("Location: $urlWeb");
			die();

		}else{
			return "error";

		}
	}

}
/*=====  End of Register  ======*/
/*=============================
=            Login            =
=============================*/

static public function ctrLogin(){
	if (isset($_POST["login"])) {

		
		$captcha = ControladorGeneral::ctrCaptcha("secret");
		
		if ($captcha == "error") {return $captcha;}

		$tabla = "users";
		$values = "id, username, status, role, password, token";

		
		if (!empty($_POST["user"])) {

			$_POST["user"] = trim($_POST["user"]);

		}else{

			return "error";

		}


		if(filter_var($_POST["user"], FILTER_VALIDATE_EMAIL)){
			#si es correo

			$pregMatch = ControladorGeneral::ctrPregMatch("email", $_POST["user"]);

			if ($pregMatch == "error") {
				return $pregMatch;
			}else{
				$item = "email";

				$infoUser = ModeloAuth::mdlVerificarLogin($tabla, $item, $values, $_POST["user"]);
			}

		}else{
			#es usuario  
			$pregMatch = ControladorGeneral::ctrPregMatch("username", $_POST["user"]);

			if ($pregMatch == "error") {

				return $pregMatch;

			}else{
				$item = "username";

				$infoUser = ModeloAuth::mdlVerificarLogin($tabla, $item, $values, $_POST["user"]);

			}

		}
		if (!empty($infoUser)) {

			if ($infoUser["status"] != 1) {
				return "error"; //no esta activo el usuario
			}

			if (password_verify($_POST["password"], $infoUser["password"])) {
				#creamos las sessions y redireccionamos podemos poner una redireccion de unos 3 segundos con js para que no sea brusco el cambio

				$_SESSION = array("id_user" => $infoUser["id"], "token_user" => $infoUser["token"], "role" => $infoUser["role"]);

				$generalWeb = ControladorGeneral::ctrOptions("dominio");
				#si es admin de una vez a su panel
				if ($_SESSION["role"] == "member") {
				
					$urlWeb = $generalWeb["content"]."/"."member/dashboard";
				
				}elseif ($_SESSION["role"] == "admin") {
				
					$urlWeb = $generalWeb["content"]."/"."admin/dashboard";
				
				}
				header("Location: $urlWeb");
				die();
			}else{
				return "error";//incorrect password
			}
		}else{
			return "error";//no match
		}
	}
}
/*=====  End of Login  ======*/
/*======================================
=            Reset Password            =
======================================*/

static public function ctrRecuperarPassword($user, $key){

	if (isset($_POST["recover"]) && $user == null && $key == null) {
		#muestra la opcion inicial de ingresar correo para recuperar pass

		if (isset($_POST["recover-email"])) {

			$pregMatch = ControladorGeneral::ctrPregMatch("email", $_POST["recover-email"]);

			if ($pregMatch == "error") {return $pregMatch;}

			$captcha = ControladorGeneral::ctrCaptcha("secret");
			if ($captcha == "error") {return $captcha;}

			$tabla = "users";
			
			$values = "username, status, email, activation_key";
			
			$search = "email";
			
			$userInfo = ModeloAuth::mdlUserInfo($tabla, $values, $search, $_POST["recover-email"]);

			if (!empty($userInfo["status"]) && $userInfo["status"] == 1) {

				/*crear llave de activacion*/
				$caracteresPermitidos = "0123456789abcdefghijklmnopqrstuvwxyz";
				$limit = mt_rand(49, 50);
				$i = 0;
				$item = "activation_key";
				while ($i < 1) {
					$newToken = substr(str_shuffle($caracteresPermitidos), 0, $limit);
					$infoverificarToken = ModeloAuth::mdlinfoVerificar($tabla, $item, $newToken);
					$i = (empty($infoverificarToken[0][0])?1:0);
				}
				/*//crear llave de activacion*/
				$recover = ModeloAuth::mdlRecuperarPassword($tabla, $item, $newToken, "username", $userInfo["username"]);

				if ($recover == "ok") {
					
					$generalWeb = ControladorGeneral::ctrOptions("dominio");
					$generalWebSiteName = ControladorGeneral::ctrOptions("site_name");

					$infoParaEnviar = $generalWeb["content"]."/"."auth/forgot-password/".$userInfo["username"]."/".$newToken;

				/*
				Enviar el correo con los datos

				*/
				$message = "Hello " . $userInfo["username"] ."<br>";
				$message .= "Someone requested that the password be reset for the following account: <br><br>";
				$message .= $generalWeb["content"]."<br><br>";
				$message .= "If this was a mistake, just ignore this email and nothing will happen. <br>";
				$message .= "To reset your password click on the following link or copy-paste it in your browser: <br><br>";
				$message .= '<a href="'.$infoParaEnviar.'" target="_blank">'.$infoParaEnviar.'</a>'."<br><br>";
				$message .= "Thanks, <br>";
				$message .= $generalWebSiteName["content"];

				$send = ControladorEmail::ctrEnviarEmail("reset-password" ,$userInfo["username"], $userInfo["email"], "Password Reset", $message);

				if ($send == "ok") {

					echo '<script>

					if ( window.history.replaceState ) {

						window.history.replaceState( null, null, window.location.href );

					}
					</script>';

					return "send-success";

				}else{

					return "error";
				}

			}else{
				return "error";
			}
		}else{

			return "error";
		}

	}else{
		return "error";
	}
}

if ($user != null && $key != null && !isset($_POST["update"])) {
			#muestra el formulario de cambiar password
	$pregMatch = ControladorGeneral::ctrPregMatch("username", $user);
	if ($pregMatch == "error") {return $pregMatch;}

	$pregMatch = ControladorGeneral::ctrPregMatch("slug", $key);
	if ($pregMatch == "error") {return $pregMatch;}

	$tabla = "users";

	$items = "username, status, activation_key";

	$search = "username";

	$userInfo = ModeloAuth::mdlUserInfo($tabla, $items, $search, $user);

	if (!empty($userInfo["status"]) && $userInfo["status"] == 1 && $userInfo["username"] == $user && $userInfo["activation_key"] == $key) {

		$update = array("status" => "update", "token" => $key);
		return $update;

	}else{
		return "error";
	}

}

if ($user != null && $key != null && isset($_POST["update"])) {
	#cuando se se pide actualizar la password

	if (!empty($_POST["password"]) && !empty($_POST["re-password"]) && $_POST["password"] == $_POST["re-password"]) {
		
		$options = ["cost" => 10];
		
		$_POST["password"] = password_hash($_POST["password"], PASSWORD_BCRYPT, $options);


		$pregMatch = ControladorGeneral::ctrPregMatch("username", $user);
		if ($pregMatch == "error") {return $pregMatch;}

		$pregMatch = ControladorGeneral::ctrPregMatch("slug", $key);
		if ($pregMatch == "error") {return $pregMatch;}

		$tabla = "users";

		$items = "username, status, activation_key";

		$search = "username";

		$userInfo = ModeloAuth::mdlUserInfo($tabla, $items, $search, $user);

		if (!empty($userInfo["status"]) && $userInfo["status"] == 1 && $userInfo["username"] == $user && $userInfo["activation_key"] == $key){

			$tabla = "users";

			$item = "password";

			$recover = ModeloAuth::mdlRecuperarPassword($tabla, $item, $_POST["password"], "username", $userInfo["username"]);

			if ($recover == "ok") {

				$item = "activation_key";

				$recover = ModeloAuth::mdlRecuperarPassword($tabla, $item, null, "username", $userInfo["username"]);

				if ($recover == "ok") {
					echo '<script>

					if ( window.history.replaceState ) {

						window.history.replaceState( null, null, window.location.href );

					}
					</script>';

					return "update-success";

				}else{
					return "error";
				}
			}else{
				return "error";
			}
		}
	}else{
		$update = array("status" => "update", "token" => $key, "info" => "no-match-password");
		return $update;
	}
}
}
/*=====  End of Reset Password  ======*/

}