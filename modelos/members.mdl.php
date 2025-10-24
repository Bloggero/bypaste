<?php 
require_once "conexion.mdl.php";

class ModeloMember{

/*=======================================
=            Verificar Token            =
=======================================*/

static public function mdlVerificarToken($tabla2, $item, $value){

	$stmt = Conexion::conectar()->prepare("SELECT id FROM $tabla2 WHERE $item LIKE '%$value%'");
	$stmt->execute();
	return $stmt->fetch();

	$stmt->close();
	$stmt = null;
}
/*=====  End of Verificar Token  ======*/
/*======================================================
=            Mostrar Pastes en el Dashboard            =
======================================================*/

static public function mdlMostrarRow($tabla, $condition, $values, $desde, $datosPorPagina){

	if ($values == null && $desde == null && $datosPorPagina == null) {
		
		$stmt = Conexion::conectar()->prepare("SELECT count(*) FROM $tabla WHERE $condition[0] = :lvl1");
		
		$stmt->bindParam(":lvl1", $condition[1], PDO::PARAM_INT);
		
		$stmt->execute();
		
		return $stmt->fetch();
	}else{

		$stmt = Conexion::conectar()->prepare("SELECT $values FROM $tabla WHERE $condition[0] = :lvl1 ORDER BY $condition[2] DESC LIMIT $desde, $datosPorPagina");
		
		$stmt->bindParam(":lvl1", $condition[1], PDO::PARAM_INT);
		
		$stmt->execute();
		
		return $stmt->fetchAll();

	}
	$stmt->close();
	$stmt = null;


}
/*=====  End of Mostrar Pastes en el Dashboard  ======*/
/*=====================================
=            Announcements            =
=====================================*/

static public function mdlAnnouncements($tabla, $match, $values, $order){

	$stmt = Conexion::conectar()->prepare("SELECT $values FROM $tabla WHERE $match = 1 ORDER BY $order DESC");
	$stmt->execute();
	return $stmt->fetchAll();
	$stmt->close();
	$stmt = null;


}

/*=====  End of Announcements  ======*/

/*======================================
=            Update Profile            =
======================================*/

static public function mdlUpdateProfile($tabla, $item, $values, $search, $value){

	$stmt = Conexion::conectar()->prepare("UPDATE $tabla SET $item = :$item WHERE $search = :$search");

	$stmt->bindParam(":".$item, $values, PDO::PARAM_STR);
	$stmt->bindParam(":".$search, $value, PDO::PARAM_STR);

	if ($stmt->execute()) {
		return "ok";
	}else{
		return "error";
	}

}
/*=====  End of Update Profile  ======*/

/*==================================
=            Save Paste            =
==================================*/
static public function mdlGuardarPaste($tabla, $datos){

	$stmt = Conexion::conectar()->prepare("INSERT INTO $tabla (id_user, status, title, slug, content, commentary, bannerImg, bannerUrl, password, expiration, list, captcha, shortener, report, views, ip) VALUES (:id_user, :status, :title, :slug, :content, :commentary, :bannerImg, :bannerUrl, :password, :expiration, :list, :captcha, :shortener, :report, :views, :ip)");

	$stmt->bindParam(":id_user", $datos["id_user"], PDO::PARAM_INT);
	$stmt->bindParam(":status", $datos["status"], PDO::PARAM_INT);
	$stmt->bindParam(":title", $datos["title"], PDO::PARAM_STR);
	$stmt->bindParam(":slug", $datos["slug"], PDO::PARAM_STR);
	$stmt->bindParam(":content", $datos["content"], PDO::PARAM_STR);
	$stmt->bindParam(":commentary", $datos["commentary"], PDO::PARAM_STR);
	$stmt->bindParam(":bannerImg", $datos["bannerImg"], PDO::PARAM_STR);
	$stmt->bindParam(":bannerUrl", $datos["bannerUrl"], PDO::PARAM_STR);
	$stmt->bindParam(":password", $datos["password"], PDO::PARAM_STR);
	$stmt->bindParam(":expiration", $datos["expiration"], PDO::PARAM_STR);
	$stmt->bindParam(":list", $datos["list"], PDO::PARAM_STR);
	$stmt->bindParam(":captcha", $datos["captcha"], PDO::PARAM_STR);
	$stmt->bindParam(":shortener", $datos["shortener"], PDO::PARAM_STR);
	$stmt->bindParam(":report", $datos["report"], PDO::PARAM_STR);
	$stmt->bindParam(":views", $datos["views"], PDO::PARAM_STR);
	$stmt->bindParam(":ip", $datos["ip"], PDO::PARAM_STR);

	if ($stmt->execute()) {
		return "ok";
	}else{
		print_r(Conexion::conectar()->errorInfo());
		return "error";
	}

	$stmt->close();
	$stmt = null;

}
/*=====  End of Save Paste  ======*/
/*====================================
=            Editar Paste            =
====================================*/
static public function mdlTraerEditar($tabla, $item, $value){

	$stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE $item LIKE '%$value%'");

	$stmt->execute();

	return $stmt->fetch();

	$stmt->close();
	$stmt = null;
}
static public function mdlEditar($tabla, $values){

	if ($values["password"] == "no edit") {

		$stmt = Conexion::conectar()->prepare("UPDATE $tabla SET title = :title, content = :content, bannerImg = :bannerImg, bannerUrl = :bannerUrl, list = :list, captcha = :captcha, shortener = :shortener WHERE $values[item] = $values[value]");
		
	}
	if ($values["password"] != "no edit") {
		$stmt = Conexion::conectar()->prepare("UPDATE $tabla SET title = :title, content = :content, bannerImg = :bannerImg, bannerUrl = :bannerUrl, password = :password, list = :list, captcha = :captcha, shortener = :shortener WHERE $values[item] = $values[value]");
	}

	$stmt->bindParam(":title", $values["title"], PDO::PARAM_STR);
	$stmt->bindParam(":content", $values["content"], PDO::PARAM_STR);
	$stmt->bindParam(":bannerImg", $values["bannerImg"], PDO::PARAM_STR);
	$stmt->bindParam(":bannerUrl", $values["bannerUrl"], PDO::PARAM_STR);
	
	if ($values["password"] != "no edit") {
		$stmt->bindParam(":password", $values["password"], PDO::PARAM_STR);
	}
	$stmt->bindParam(":list", $values["list"], PDO::PARAM_INT);
	$stmt->bindParam(":captcha", $values["captcha"], PDO::PARAM_STR);
	$stmt->bindParam(":shortener", $values["shortener"], PDO::PARAM_STR);

	if ($stmt->execute()) {
		return "ok";
	}else{
		return "error";
	}

	$stmt->close();
	$stmt = null;
}
/*=====  End of Editar Paste  ======*/
/*====================================
=            Borrar Items            =
====================================*/

static public function mdlDeleteItem($tabla, $match, $value){

	$stmt = Conexion::conectar()->prepare("UPDATE $tabla SET status = 3 WHERE $match = :$match");
	
	$stmt->bindParam(":".$match, $value, PDO::PARAM_INT);
	
	$stmt->execute();
	if ($stmt) {
		return "ok";
	}else{
		print_r(Conexion::conectar()->errorInfo());

		return "error";
	}

	$stmt->close();
	$stmt = null;

}

/*=====  End of Borrar Items  ======*/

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