<?php 
require_once "conexion.mdl.php";

class ModeloWeb{

	/*===============================
	=            Options            =
	===============================*/

	static public function mdlOptions($tabla, $item, $value){

		$stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE $item = :$item");
		$stmt->bindParam(":".$item, $value, PDO::PARAM_STR);
		$stmt->execute();
		return $stmt->fetch();

		$stmt->close();
		$stmt = null;

	}
	
	/*=====  End of Options  ======*/

/*======================================
=            Verificar Slug            =
======================================*/

static public function mdlVerificarSlug($tabla, $item, $value){

	$stmt = Conexion::conectar()->prepare("SELECT $item FROM $tabla WHERE $item LIKE '%$value%'");


	$stmt->execute();

	return $stmt->fetchAll();

	$stmt->close();
	$stmt = null;


}

/*=====  End of Verificar Slug  ======*/
/*=======================================
=            Save Paste Anon            =
=======================================*/
static public function mdlGuardarPaste($tabla, $values){

	$stmt = Conexion::conectar()->prepare("INSERT INTO $tabla (id_user, status, title, slug, content, commentary, bannerImg, bannerUrl, password, expiration, list, captcha, shortener, report, views, ip) VALUES (:id_user, :status, :title, :slug, :content, :commentary, :bannerImg, :bannerUrl, :password, :expiration, :list, :captcha, :shortener, :report, :views, :ip)");

	$stmt->bindParam(":id_user", $values["id_user"], PDO::PARAM_INT);
	$stmt->bindParam(":status", $values["status"], PDO::PARAM_INT);
	$stmt->bindParam(":title", $values["title"], PDO::PARAM_STR);
	$stmt->bindParam(":slug", $values["slug"], PDO::PARAM_STR);
	$stmt->bindParam(":content", $values["content"], PDO::PARAM_STR);
	$stmt->bindParam(":commentary", $values["commentary"], PDO::PARAM_STR);
	$stmt->bindParam(":bannerImg", $values["bannerImg"], PDO::PARAM_STR);
	$stmt->bindParam(":bannerUrl", $values["bannerUrl"], PDO::PARAM_STR);
	$stmt->bindParam(":password", $values["password"], PDO::PARAM_STR);
	$stmt->bindParam(":expiration", $values["expiration"], PDO::PARAM_STR);
	$stmt->bindParam(":list", $values["list"], PDO::PARAM_STR);
	$stmt->bindParam(":captcha", $values["captcha"], PDO::PARAM_STR);
	$stmt->bindParam(":shortener", $values["shortener"], PDO::PARAM_STR);
	$stmt->bindParam(":report", $values["report"], PDO::PARAM_STR);
	$stmt->bindParam(":views", $values["views"], PDO::PARAM_STR);
	$stmt->bindParam(":ip", $values["ip"], PDO::PARAM_STR);
	echo '<pre>'; print_r($stmt); echo '</pre>';

	if ($stmt->execute()) {
		return "ok";
	}else{
		print_r(Conexion::conectar()->errorInfo());
		return "error";
	}

	$stmt->close();
	$stmt = null;

}
/*=====  End of Save Paste Anon  ======*/

/*====================================================================================================================================
=            Mostrar Paste NOTA: Esto agregarlo en otro documento al igual que el modelo y cambiar los nombres de objetos            =
====================================================================================================================================*/

static public function mdlMostrarPaste($tabla, $item, $value){

	$stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE $item = :$item");
	$stmt->bindParam(":".$item, $value, PDO::PARAM_STR);
	$stmt->execute();
	return $stmt->fetch();

	$stmt->close();
	$stmt = null;

}

/*=====  End of Mostrar Paste NOTA: Esto agregarlo en otro documento al igual que el modelo y cambiar los nombres de objetos  ======*/

/*=======================================
=            Actualizar View            =
=======================================*/

static public function mdlActualizarView($tabla, $item, $item2, $value, $value2){

	$value2++;  //poner esto en el controlador

	$stmt = Conexion::conectar()->prepare("UPDATE $tabla SET $item2 = $value2 WHERE $item = :$item");
	$stmt->bindParam(":".$item, $value, PDO::PARAM_STR);

	if ($stmt->execute()) {
		return "ok";
	}else{
		return "error";
	}

	$stmt->close();
	$stmt = null;


}

/*=====  End of Actualizar View  ======*/
/*=======================================================
=            Traer Info Precisa del usuario             =
=======================================================*/
/*Actualizado, esto en lugar del traerusuario o traer info 
del usuario este debe funcionar despues en general pero no remplaza aun dichas funciones*/

static public function mdlUserProfile($tabla, $item, $itemValue, $values){

	$stmt = Conexion::conectar()->prepare("SELECT $values FROM $tabla WHERE $item = :$item");
	$stmt->bindParam(":".$item, $itemValue, PDO::PARAM_STR);
	$stmt->execute();
	return $stmt->fetch();
}



/*=====  End of Traer Info Precisa del usuario   ======*/
/*======================================================
=            Traer Los Pastes de un usuario            =
======================================================*/
/*Traeremos todos los pastes de un usuario pero con ul limit*/

static public function mdlUserPastes($tabla, $values, $item, $itemValue, $limit){

	$stmt = Conexion::conectar()->prepare("SELECT $values FROM $tabla WHERE $item = :$item ORDER BY id DESC LIMIT $limit");
	$stmt->bindParam(":".$item, $itemValue, PDO::PARAM_INT);
	$stmt->execute();
	return $stmt->fetchAll();


}




/*=====  End of Traer Los Pastes de un usuario  ======*/



/*================================================
=            Traer nombre del usuario            =
================================================*/

static public function mdlTraerUsuario($table, $match, $value, $values){


	$stmt = Conexion::conectar()->prepare("SELECT $values FROM $table WHERE $match = :$match");
	
	$stmt->bindParam(":".$match, $value, PDO::PARAM_STR);
	$stmt->execute();
	
	return $stmt->fetch();
	$stmt->close();
	$stmt = null;

}
/*=====  End of Traer nombre del usuario  ======*/


/*=================================
=            Recientes            =
=================================*/

static public function mdlRecientes($tabla, $condition, $values, $desde, $datosPorPagina){

	if ($desde == null && $datosPorPagina == null) {

		$stmt = Conexion::conectar()->prepare("SELECT count(*) FROM $tabla WHERE $condition[0] = :lvl1 AND $condition[2] = :lvl3");

		$stmt->bindParam(":lvl1", $condition[1], PDO::PARAM_STR);
	
		$stmt->bindParam(":lvl3", $condition[3], PDO::PARAM_STR);

		$stmt->execute();
	
		return $stmt->fetch();
		

	}else{

		$stmt = Conexion::conectar()->prepare("SELECT $values FROM $tabla WHERE $condition[0] = :lvl1 AND $condition[2] = :lvl3 ORDER BY $condition[4] DESC LIMIT $desde, $datosPorPagina");

		$stmt->bindParam(":lvl1", $condition[1], PDO::PARAM_STR);
	
		$stmt->bindParam(":lvl3", $condition[3], PDO::PARAM_STR);

		$stmt->execute();
	
		return $stmt->fetchAll();

	}

	$stmt->close();
		$stmt = null;

}


/*=====  End of Recientes  ======*/
/*===============================
=            Paginas            =
===============================*/
static public function mdlMostrarPaginas($tabla, $item, $value){

	$stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE $item LIKE '%$value%' AND status = 1 LIMIT 1");

	$stmt->execute();
	return $stmt->fetch();
	$stmt->close();
	$stmt = null;



	
}


/*=====  End of Paginas  ======*/

/*================================
=            Reportar            =
================================*/

static public function mdlReportar($tabla, $value){

	$stmt = Conexion::conectar()->prepare("INSERT INTO $tabla (id, slug, type, commentary, ip) VALUES (null, :slug, :type, :commentary, :ip)");
	$stmt->bindParam(":slug", $value["slug"], PDO::PARAM_STR);
	$stmt->bindParam(":type", $value["type"], PDO::PARAM_STR);
	$stmt->bindParam(":commentary", $value["commentary"], PDO::PARAM_STR);
	$stmt->bindParam(":ip", $value["ip"], PDO::PARAM_STR);

	if ($stmt->execute()) {
		return "ok";
	}else{
		return "error";
	}
	$stmt->close();
	$stmt = null;
	


}


/*=====  End of Reportar  ======*/

/*================================================
=            Informacion de X usuario            =
================================================*/
/*esto lo uso tambien en el auth aqui esta copiado por asi decirlo ya que lo uso tambien en el member/profile revisar si cambiar o que hacer con este*/

static public function mdlUserInfo($tabla, $items, $search, $value){

	$stmt = Conexion::conectar()->prepare("SELECT $items FROM $tabla WHERE $search = :$search");
	$stmt->bindParam(":".$search, $value, PDO::PARAM_STR);
	$stmt->execute();
	return $stmt->fetch();
	$stmt->close();
	$stmt = null;

}


/*=====  End of Informacion de X usuario  ======*/


}