<?php 
require_once "conexion.mdl.php";
class ModeloAdmin{

/*=====================================
=            Verificar Admin            =
=====================================*/
static public function mdlVerificarAdmin($table, $values, $match, $item){

	$stmt = Conexion::conectar()->prepare("SELECT $values FROM $table WHERE $match = :$match");
	$stmt->bindParam(":".$match, $item, PDO::PARAM_STR);

	if ($stmt->execute()) {
		return $stmt->fetch();
	}else{
		return "error";
	}

	$stmt->close();
	$stmt = null;
}

/*=====  End of Verificar Admin  ======*/
/*===================================
=            Web Options            =
===================================*/
static public function mdlUpdateOption($tabla, $match, $values, $value){

	$stmt = Conexion::conectar()->prepare("UPDATE $tabla SET content = :content WHERE $match = :$match");
	$stmt->bindParam(":".$match, $value, PDO::PARAM_STR);
	$stmt->bindParam(":content", $values["content"], PDO::PARAM_STR);

	if ($stmt->execute()) {
		return "ok";
	}else{
		return "error";
	}
	
	$stmt->close();

	$stmt = null;
}


/*=====  End of Web Options  ======*/


/*=================================
=            Dashboard            =
=================================*/
static public function mdlTraerTotal($tabla){

	$stmt = Conexion::conectar()->prepare("SELECT count(*) FROM $tabla");
	$stmt->execute();
	return $stmt->fetch();

	$stmt->close();

	$stmt = null;

}

/*=====  End of Dashboard  ======*/
/*================================
=            Usuarios            =
================================*/
static public function mdlAddUser($tabla, $items, $value){

	$stmt = Conexion::conectar()->prepare("INSERT INTO $tabla ($items) VALUES (null, :username, :status, :role, :email, :password, :image, :token, :info_profile, :settings_paste, :settings_ads, :ip)");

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
	$stmt->bindParam(":ip", $value["ip"], PDO::PARAM_STR);
	
	if ($stmt->execute()) {
		return "ok";
	}else{
		return "error";
	}
	$stmt->close();
	$stmt = null;
}

static public function mdlUpdateUser($tabla, $match, $values, $value){

	$stmt = Conexion::conectar()->prepare("UPDATE $tabla SET username = :username, status = :status, email = :email WHERE $match = :$match");
	$stmt->bindParam(":".$match, $value, PDO::PARAM_STR);
	$stmt->bindParam(":username", $values["username"], PDO::PARAM_STR);
	$stmt->bindParam(":status", $values["status"], PDO::PARAM_STR);
	$stmt->bindParam(":email", $values["email"], PDO::PARAM_STR);

	if ($stmt->execute()) {
		return "ok";
	}else{
		return "error";
	}
	
	$stmt->close();

	$stmt = null;
}
/*=====  End of Usuarios  ======*/
/*==============================
=            Pastes            =
==============================*/
static public function mdlUpdatePaste($tabla, $match, $values, $value){

	$stmt = Conexion::conectar()->prepare("UPDATE $tabla SET title = :title, status = :status, content = :content WHERE $match = :$match");
	$stmt->bindParam(":".$match, $value, PDO::PARAM_STR);
	$stmt->bindParam(":title", $values["title"], PDO::PARAM_STR);
	$stmt->bindParam(":status", $values["status"], PDO::PARAM_STR);
	$stmt->bindParam(":content", $values["content"], PDO::PARAM_STR);

	if ($stmt->execute()) {
		return "ok";
	}else{
		return "error";
	}
	
	$stmt->close();

	$stmt = null;
}

/*=====  End of Pastes  ======*/
/*=============================
=            Pages            =
=============================*/
static public function mdlAddPage($tabla, $items, $value){

	$stmt = Conexion::conectar()->prepare("INSERT INTO $tabla ($items) VALUES (null, :title, :content, :slug, :status, null)");

	$stmt->bindParam(":title", $value["title"], PDO::PARAM_STR);
	$stmt->bindParam(":content", $value["content"], PDO::PARAM_STR);
	$stmt->bindParam(":slug", $value["slug"], PDO::PARAM_STR);
	$stmt->bindParam(":status", $value["status"], PDO::PARAM_STR);
	
	if ($stmt->execute()) {
		return "ok";
	}else{
		return "error";
	}
	$stmt->close();
	$stmt = null;
}


static public function mdlUpdatePages($tabla, $match, $values, $value){

	$stmt = Conexion::conectar()->prepare("UPDATE $tabla SET title = :title, status = :status, content = :content, slug = :slug WHERE $match = :$match");
	$stmt->bindParam(":".$match, $value, PDO::PARAM_STR);
	$stmt->bindParam(":title", $values["title"], PDO::PARAM_STR);
	$stmt->bindParam(":status", $values["status"], PDO::PARAM_STR);
	$stmt->bindParam(":content", $values["content"], PDO::PARAM_STR);
	$stmt->bindParam(":slug", $values["slug"], PDO::PARAM_STR);

	if ($stmt->execute()) {
		return "ok";
	}else{
		return "error";
	}
	
	$stmt->close();

	$stmt = null;
}

/*=====  End of Pages  ======*/
/*=====================================
=            Announcements            =
=====================================*/
static public function mdlAddAnnouncement($tabla, $items, $value){

	$stmt = Conexion::conectar()->prepare("INSERT INTO $tabla ($items) VALUES (null, :id_user, :title, :content, :status, null)");

	$stmt->bindParam(":id_user", $value["id_user"], PDO::PARAM_STR);
	$stmt->bindParam(":title", $value["title"], PDO::PARAM_STR);
	$stmt->bindParam(":content", $value["content"], PDO::PARAM_STR);
	$stmt->bindParam(":status", $value["status"], PDO::PARAM_STR);
	
	if ($stmt->execute()) {
		return "ok";
	}else{
		return "error";
	}
	$stmt->close();
	$stmt = null;
}

static public function mdlUpdateAnnouncement($tabla, $match, $values, $value){

	$stmt = Conexion::conectar()->prepare("UPDATE $tabla SET title = :title, status = :status, content = :content WHERE $match = :$match");
	$stmt->bindParam(":".$match, $value, PDO::PARAM_STR);
	$stmt->bindParam(":title", $values["title"], PDO::PARAM_STR);
	$stmt->bindParam(":status", $values["status"], PDO::PARAM_STR);
	$stmt->bindParam(":content", $values["content"], PDO::PARAM_STR);

	if ($stmt->execute()) {
		return "ok";
	}else{
		return "error";
	}
	
	$stmt->close();

	$stmt = null;
}



/*=====  End of Announcements  ======*/
/*===============================
=            Reports            =
===============================*/
static public function mdlUpdateReports($tabla, $match, $values, $value){

	$stmt = Conexion::conectar()->prepare("UPDATE $tabla SET status = :status, commentary = :commentary WHERE $match = :$match");
	$stmt->bindParam(":".$match, $value, PDO::PARAM_STR);
	$stmt->bindParam(":status", $values["status"], PDO::PARAM_STR);
	$stmt->bindParam(":commentary", $values["commentary"], PDO::PARAM_STR);

	if ($stmt->execute()) {
		return "ok";
	}else{
		return "error";
	}
	
	$stmt->close();

	$stmt = null;
}




/*=====  End of Reports  ======*/





/*=====================================================================
=            Traer Info de x tabla con paginacion incluida            =
=====================================================================*/

static public function mdlAllInfo($tabla, $item, $values, $desde, $cantidad){

	$stmt = Conexion::conectar()->prepare("SELECT $values FROM $tabla ORDER BY $item DESC LIMIT $desde,$cantidad");
	$stmt->execute();
	return $stmt->fetchAll();
	$stmt->close();

	$stmt = null;


}
/*=====  End of Traer Info de x tabla con paginacion incluida  ======*/
/*============================================
=            Traer Info de x Dato            =
============================================*/
static public function mdlSearchInfo($tabla, $match, $values, $value){

	$stmt = Conexion::conectar()->prepare("SELECT $values FROM $tabla WHERE $match = :$match");
	$stmt->bindParam(":".$match, $value, PDO::PARAM_STR);
	$stmt->execute();
	return $stmt->fetch();
	$stmt->close();

	$stmt = null;

}


/*=====  End of Traer Info de x Dato  ======*/


/*==============================
=            Buscar            =
==============================*/

static public function mdlBuscar($tabla, $item, $match, $values){

	$stmt = Conexion::conectar()->prepare("SELECT $values FROM $tabla WHERE $item LIKE '%$match%'");

	$stmt->execute();
	return $stmt->fetchAll();
	$stmt->close();

	$stmt = null;


}

/*=====  End of Buscar  ======*/




}