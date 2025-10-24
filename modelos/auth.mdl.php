<?php 
require_once "conexion.mdl.php";

class ModeloAuth{
/*================================================
=            Informacion de X usuario            =
================================================*/
static public function mdlUserInfo($tabla, $values, $match, $value){

	$stmt = Conexion::conectar()->prepare("SELECT $values FROM $tabla WHERE $match = :$match");
	$stmt->bindParam(":".$match, $value, PDO::PARAM_STR);
	$stmt->execute();
	return $stmt->fetch();
	$stmt->close();
	$stmt = null;

}
/*=====  End of Informacion de X usuario  ======*/
/*===================================
=            Verify Data            =
===================================*/
static public function mdlinfoVerificar($tabla, $item, $value){
	$stmt = Conexion::conectar()->prepare("SELECT $item FROM $tabla WHERE $item LIKE '%$value%'");
	$stmt->execute();
	return $stmt->fetchAll();
	$stmt->close();
	$stmt = null;

}
/*=====  End of Verify Data  ======*/
/*================================
=            Register            =
================================*/
static public function mdlRegistrar($tabla, $items, $value){
	$stmt = Conexion::conectar()->prepare("INSERT INTO $tabla ($items) VALUES (null, :username, :status, :role, :email, :password, :image, :token, :info_profile, :settings_paste, :settings_ads, :shorteners, :ip)");

	$stmt->bindParam(":username", $value["username"], PDO::PARAM_STR);
	$stmt->bindParam(":status", $value["status"], PDO::PARAM_INT);
	$stmt->bindParam(":role", $value["role"], PDO::PARAM_STR);
	$stmt->bindParam(":email", $value["email"], PDO::PARAM_STR);
	$stmt->bindParam(":password", $value["password"], PDO::PARAM_STR);
	$stmt->bindParam(":image", $value["image"], PDO::PARAM_STR);
	$stmt->bindParam(":token", $value["token"], PDO::PARAM_STR);
	$stmt->bindParam(":info_profile", $value["info_profile"], PDO::PARAM_STR);
	$stmt->bindParam(":settings_paste", $value["settings_paste"], PDO::PARAM_STR);
	$stmt->bindParam(":settings_ads", $value["settings_ads"], PDO::PARAM_STR);
	$stmt->bindParam(":shorteners", $value["shorteners"], PDO::PARAM_STR);
	$stmt->bindParam(":ip", $value["ip"], PDO::PARAM_STR);
	
	if ($stmt->execute()) {
		return "ok";
	}else{
		return "error";
	}
	$stmt->close();
	$stmt = null;
	
}
/*=====  End of Register  ======*/
/*=============================
=            Login            =
=============================*/
static public function mdlVerificarLogin($tabla, $item, $values, $value){
	$stmt = Conexion::conectar()->prepare("SELECT $values FROM $tabla WHERE $item = :$item");
	$stmt->bindParam(":".$item, $value, PDO::PARAM_STR);
	$stmt->execute();
	return $stmt->fetch();
	$stmt->close();
	$stmt = null;
}
/*=====  End of Login  ======*/
/*======================================
=            Reset Password            =
======================================*/
static public function mdlRecuperarPassword($tabla, $item, $value, $search, $searchValue){
	$stmt = Conexion::conectar()->prepare("UPDATE $tabla SET $item = :$item WHERE $search = :$search");
	$stmt->bindParam(":".$item, $value, PDO::PARAM_STR);
	$stmt->bindParam(":".$search, $searchValue, PDO::PARAM_STR);
	if ($stmt->execute()) {
		return "ok";
	}else{
		return "error";
	}
}
/*=====  End of Reset Password  ======*/
}