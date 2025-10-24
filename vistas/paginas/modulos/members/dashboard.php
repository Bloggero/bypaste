<?php 

$infoAlert = $_SERVER["REQUEST_URI"];

$infoAlert = explode("?", $infoAlert);

/*Verificar si se eliminan los datos*/
if (isset($rutas[2]) && $rutas[2] != "delete" || isset($rutas[4])) {

 header("Location: $urlWeb/member/dashboard?error");
 die();

}

if (isset($rutas[2]) && isset($rutas[3]) && !isset($rutas[4])) {

  if ($rutas[2] == "delete") {

   $deleteItem = ControladorMember::ctrDeleteItem($_SESSION["token_user"], $rutas[3]);

   if ($deleteItem == "ok") {

     header("Location: $urlWeb/member/dashboard?success");
     die();

   }else{

     header("Location: $urlWeb/member/dashboard?error");
     die();

   }

 }

}
/*//Verificar si se eliminan los datos*/
#search
//if (isset($infoAlert) && !empty($infoAlert[1])) {
//  $getInfo = explode("=", $infoAlert[1]);
//  if ($getInfo[0] == "search") {
//    $search = ControladorMember::ctrBuscar($_SESSION["token_user"], $_SESSION["id_user"], $getInfo[1]);
//    echo '<pre>'; print_r($search); echo '</pre>';
//  }
//}


#pagination
if (isset($infoAlert[1]) && is_numeric($infoAlert[1])) { $paginaActual = ControladorGeneral::ctrPagination($infoAlert[1]);
}else{ $paginaActual = 1; }

$pasteRow = ControladorMember::ctrMostrarRow($_SESSION["token_user"], $paginaActual);

if ($pasteRow == "error") {

  header("Location: $urlWeb");
  die();

}
#Announcements
$announcements = ControladorMember::ctrAnnouncements($_SESSION["token_user"]);
?>
<?php if (isset($announcements) && !empty($announcements)): ?>
<section>
 <div class="container" id="announcements">
  <h6 class="fw-bold"><i class="fas fa-bullhorn"></i> Announcements</h6>
  <?php foreach ($announcements as $key => $value): ?>
    <hr>
    <div class="row">
      <div class="col-12">
        <div class="row">
          <div class="col-12">
            <h5 class="fw-bold float-start"><?php echo $value["title"]; ?></h5>
            <p class="float-end">
              <?php $date = date_create($value["date"]); echo date_format($date, "d-m-Y H:i"); ?>
            </p>
          </div>
        </div>
        <?php echo $value["content"]; ?>
      </div>
    </div>
  <?php endforeach ?>
</div>
</section>
<?php endif ?>
<section>
 <div class="container" id="my-pastes">
  <div class="row">
      <?php if (isset($infoAlert[1]) && $infoAlert[1] == "error"): ?>
   <div class="col-12">
          <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Ups!!! Error</strong>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        </div>
 <?php endif ?>
 <?php if (isset($infoAlert[1]) && $infoAlert[1] == "success"): ?>
  <div class="col-12">
          <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>Data were successfully updated</strong>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        </div>
<?php endif ?>
   <div class="col-12">
        <h1 class="fw-bold text-uppercase">My Pastes</h1>
        <hr />
      </div>

<div class="col-12">
        <a href="<?php echo $urlWeb;?>/member/new" class="btn btn-primary float-end"><i class="fas fa-plus"></i> New Paste</a>
      </div>
      <!--Content-->
  <div class="col-12 table-responsive">
  <table class="table table-hover text-nowrap">
   <thead>
    <tr>
     <th scope="col">Title</th>
     <th scope="col">Status</th>
     <th scope="col">Copy</th>
     <th scope="col">Date</th>
     <!--<th scope="col">Reportes</th>-->
     <th scope="col">Views</th>
     <th scope="col">Skill</th>
     <th scope="col">Options</th>
   </tr>
 </thead>
 <tbody>
  <?php foreach ($pasteRow as $key => $value): ?>
        <?php if (empty($value["title"])): ?>
          <?php else: ?>
   <tr class="align-left">
    <th scope="row" width="300px" title="<?php echo $value["title"]; ?>"><a href="<?php echo $urlWeb."/".$value["slug"]; ?>" target="_blank"><?php echo substr($value["title"], 0, 30); ?></a></th>
    <td width="5rem">
      <?php 
      switch ($value["status"]) {
       case '1':
       echo '<span class="badge bg-success">Active</span>';
       break;
       case '2':
       echo '<span class="badge bg-danger">Expired</span>';
       break;
       case '3':
       echo '<span class="badge bg-dark">Removed</span>';
       break;

       default:
       echo '<span class="badge bg-success">Active</span>';
       break;
     }
     ?></td>
     <td>
       <div class="input-group mb-3">
        <input type="text" class="form-control" placeholder="Username" value="<?php echo $urlWeb."/".$value["slug"]; ?>" disabled>
        <button type="button" class="btn btn-primary" data-bs-container="body" data-bs-toggle="popover" data-bs-placement="right" data-bs-content="Copied!" data-clipboard-text="<?php echo $urlWeb."/".$value["slug"]; ?>" ><i class="fas fa-copy"></i></button>
      </div>
    </td>
    <td width="100px"><?php $date = date_create($value["date"]); echo date_format($date,"d-m-Y"); ?></td>
    <!--<td><?php echo $value["report"]; ?></td>-->
    <td width="50px"><?php echo $value["views"]; ?></td>
    <td>
      <?php if (!empty($value["password"])): ?>
      <i class="fas fa-lock" title="Password"></i>
      <?php endif ?>
      <?php if ($value["captcha"] == 1): ?>
      <i class="fas fa-robot" title="Captcha"></i>
      <?php endif ?>
      <?php if ($value["list"] == 1): ?>
        <i class="fas fa-globe-americas" title="Public"></i>
      <?php else: ?>
        <i class="fas fa-user-secret" title="Unlisted"></i>
      <?php endif ?>
      <?php if ($value["shortener"] == 1): ?>
        <i class="fas fa-paper-plane" title="Shortener"></i>
      <?php endif ?>
    </td>
    <td><a href="<?php echo $urlWeb;?>/member/edit/<?php echo $value["slug"];?>">
     <button class="btn btn-success"><i class="fas fa-pen-square"></i></button></a>
     <button class="btn btn-danger" name="delete" onclick="delet<?php echo $value["slug"];?>()" value=""><i class="fas fa-trash-alt"></i></button>
   </td>
 </tr>
<script>
function delet<?php echo $value["slug"];?>()
{
  var opcion = confirm("Are you sure?");
  if (opcion == true) {
    window.location = "<?php echo $urlWeb;?>/member/dashboard/delete/<?php echo $value["slug"];?>";
  } else {
  }
}
</script>
 <?php endif ?>
<?php endforeach ?>
</tbody>
</table>
<hr />
<input type="hidden" id="rutaActual" name="rutaActual" value="<?php echo $urlWeb;?>/member/dashboard">
<div class="btn-toolbar" role="toolbar" aria-label="Toolbar with button groups">
 <div class="container d-none d-md-block">
  <ul class="pagination justify-content-center" totalPaginas="<?php echo $pasteRow["totalpaginas"];?>" paginaActual="<?php echo $paginaActual;?>" rutaPagina=""></ul>
</div>
</div>
<?php if (empty($pasteRow[0])): ?>
 <center>
   <a href="<?php echo $urlWeb;?>/member/new" class="btn btn-danger">Create a first paste</a>
 </center>
<?php endif ?>
</div>
</div>
</div>
</section>
<br><br>