<?php 
class ControladorGeneral{

/*===============================
=            Options            =
===============================*/
static public function ctrOptions($value){
	$respuesta = ModeloWeb::mdlOptions("options", "title", $value);
	return $respuesta;
}
/*=====  End of Options  ======*/
/*===============================
=            Captcha            =
===============================*/
//$captcha = ControladorGeneral::ctrCaptcha("secret");
//if ($captcha == "error") {return $captcha;}
//OR-------------------
//<script src="https://www.google.com/recaptcha/api.js" async defer></script>
//$captcha = ControladorGeneral::ctrCaptcha("site");
//echo $captcha;
static public function ctrCaptcha($type){
	if (!empty($type) && $type == "site") {
		$captcha = ControladorGeneral::ctrOptions("captcha_site_key");
		$captcha = '<div class="g-recaptcha" data-sitekey="'.$captcha['content'].'"></div>';
		return $captcha;
	}elseif(!empty($type) && $type == "secret") {

		$captcha = ControladorGeneral::ctrOptions("captcha_secret_key");
		$captcha_response = true;
		$recaptcha = $_POST['g-recaptcha-response'];

		$url = 'https://www.google.com/recaptcha/api/siteverify';
		$data = array(
			'secret' => $captcha["content"],
			'response' => $recaptcha
		);
		$options = array(
			'http' => array (
				'method' => 'POST',
				'content' => http_build_query($data)
			)
		);
		$context  = stream_context_create($options);
		$verify = file_get_contents($url, false, $context);
		$captcha_success = json_decode($verify);
		$captcha_response = $captcha_success->success;

		if (!$captcha_response) {
			return "error";
		}else{
			return "ok";
		}
	}else{
		return "error";
	}
}
/*=====  End of Captcha  ======*/
/*==================================
=            Preg_Match            =
==================================*/
//$pregMatch = ControladorGeneral::ctrPregMatch("slug", $value);
//if ($pregMatch == "error") {return $pregMatch;}
static public function ctrPregMatch($type, $value){

	if (!empty($type) && $type == "email") {

		$value = filter_var($value, FILTER_SANITIZE_EMAIL);
		if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
			return "error";
		}
		
	}elseif(!empty($type) && $type == "username") {

		if (!preg_match("/^\w+$/", $value)) {
			return "error";
		}

	}elseif(!empty($type) && $type == "slug") {
		
		if (!preg_match("/^[a-zA-Z0-9_]+$/", $value)) {
			return "error";
		}

	}elseif(!empty($type) && $type == "title") {

		if (!preg_match("/^[a-zA-ZÑñáéíóú0-9_ ]+$/", $value)) {
			return "error";
		}

	}elseif(!empty($type) && $type == "content") {

		if (!preg_match("/^[a-zA-ZÑñáéíóú0-9_ ]+$/", $value)) {
			return "error";
		}

	}elseif(!empty($type) && $type == "url") {

		$value = filter_var($value, FILTER_SANITIZE_URL);

		if (filter_var($value, FILTER_VALIDATE_URL) === false) {
			return "error";
		}
	}
}
/*=====  End of Preg_Match  ======*/
/*==================================
=            Pagination            =
==================================*/
static public function ctrPagination($rutaPagination){
		if ($rutaPagination >= 1 && is_numeric($rutaPagination)) {
			$actualPage = $rutaPagination;
		}else{
			$actualPage = 1;
		}
	return $actualPage;

}
/*=====  End of Pagination  ======*/

}