<?php 
$infoUser = ControladorMember::ctrPanelUsuario($_SESSION["token_user"], null);
$infoProfile = json_decode($infoUser["info_profile"], true);
$settingsPaste = json_decode($infoUser["settings_paste"], true);
$settingsAds = json_decode($infoUser["settings_ads"], true);
$settingsShorteners = json_decode($infoUser["shorteners"], true);
$settingsShortenersOptions = ControladorGeneral::ctrOptions("shorteners");
$settingsShortenersOptions = json_decode($settingsShortenersOptions["content"], true);
function inputvalue($array, $name){
  /*con esto verifico si existe el nombre en los datos guardados en el usuario en base a los del administrador*/
  /*y agrega el contenido segun el nombre del elemento*/
   $infoShort = array_search($name, array_column($array, "name"));
    if (isset($_POST["$name"])) {
    return $_POST["$name"];
  }
  if (isset($array[$infoShort]["name"]) && $array[$infoShort]["name"] == $name) {
    return $array[$infoShort]["api"];
  }
}
if (isset($_POST["update-profile"])) {
  $updateProfile = ControladorMember::ctrUpdateProfile($_SESSION["token_user"]);
}
if (isset($_POST["update-paste-settings"])) {
  $updateProfile = ControladorMember::ctrUpdateSettings($_SESSION["token_user"], $settingsPaste);
}
if (isset($_POST["update-ads"])) {
  $updateProfile = ControladorMember::ctrUpdateAds($_SESSION["token_user"]);
}
if (isset($_POST["update-pass"])) {
  $updateProfile = ControladorMember::ctrUpdatePassword($_SESSION["token_user"]);
}
if (isset($_POST["update-shorteners"])) {
  $updateProfile = ControladorMember::ctrUpdateShorteners($_SESSION["token_user"], $settingsShortenersOptions);
}
?>
<section>
 <div class="container" id="my-profile">

  <div class="row">

    <div class="col-12">
      <?php if (isset($updateProfile) && $updateProfile == "ok" ): ?>
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>Data were successfully updated</strong>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
      <script>

        if ( window.history.replaceState ) {

          window.history.replaceState( null, null, window.location.href );

        }
      </script>
    <?php endif ?>
    <?php if (isset($updateProfile) && $updateProfile == "error"): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      <strong>Data were not updated</strong>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  <?php endif ?>
  <?php if (isset($updateProfile) && $updateProfile == "error-image"): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      <strong>The image must be smaller than 5 mb and only .png and .jpg</strong>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  <?php endif ?>
</div>
<div class="col-4">
  <div class="d-flex align-items-start">
    <div class="w-100 nav flex-column nav-pills me-3" id="v-pills-tab" role="tablist" aria-orientation="vertical">

      <button class="nav-link active" id="v-pills-profile-tab" data-bs-toggle="pill" data-bs-target="#v-pills-profile" type="button" role="tab" aria-controls="v-pills-profile" aria-selected="true">Profile</button>
      <hr>
      <button class="nav-link" id="v-pills-psettings-tab" data-bs-toggle="pill" data-bs-target="#v-pills-psettings" type="button" role="tab" aria-controls="v-pills-psettings" aria-selected="false">Paste Settings</button>
      <hr>
      <button class="nav-link" id="v-pills-pads-tab" data-bs-toggle="pill" data-bs-target="#v-pills-pads" type="button" role="tab" aria-controls="v-pills-pads" aria-selected="false">Paste Ads</button>
      <hr>
      <button class="nav-link" id="v-pills-pshorteners-tab" data-bs-toggle="pill" data-bs-target="#v-pills-pshorteners" type="button" role="tab" aria-controls="v-pills-pshorteners" aria-selected="false">Shorteners</button>
      <hr>
      <button class="nav-link" id="v-pills-pass-tab" data-bs-toggle="pill" data-bs-target="#v-pills-pass" type="button" role="tab" aria-controls="v-pills-pass" aria-selected="false">Update Password</button>
    </div>
  </div>
</div>
<div class="col-8">
  <div class="tab-content" id="v-pills-tabContent">
    <div class="tab-pane fade show active" id="v-pills-profile" role="tabpanel" aria-labelledby="v-pills-profile-tab">
     <div class="row">
      <div class="col-12">
        <h1 class="fw-bold text-uppercase">Profile</h1>
      </div>
      <hr />
      <div class="col-12">
        <div class="row g-5">
          <div class="col-md-6">
            <label for="username" class="form-label">Username</label>
            <input type="text" class="form-control" id="username" value="<?php echo $infoUser["username"];?>" disabled="disabled">
          </div>
          <div class="col-md-6">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" value="<?php echo $infoUser["email"];?>" disabled="disabled">
          </div>
        </div>
        <hr>
      </div>
      <form class="row g-3" method="post" autocomplete="off" enctype="multipart/form-data">
        <div class="col-12">
         <label for="profile-img" class="form-label">Profile Picture</label>
         <input class="form-control" type="file" id="profile-img" name="profile-img">
         <hr>
       </div>
       <div class="col-12 col-sm-12 col-md-4 col-lg-4 col-xl-4 col-xxl-4">
        <div class="input-group">
          <div class="input-group-text"><i class="fab fa-facebook-f"></i></div>
          <input type="url" class="form-control" id="facebook" name="facebook" placeholder="https://www.facebook.com/" value="<?php if (isset($_POST["facebook"])) { echo $_POST["facebook"]; }else{ echo $infoProfile["facebook"]; } ?>">
          
        </div>
      </div>
      <div class="col-12 col-sm-12 col-md-4 col-lg-4 col-xl-4 col-xxl-4">
        <div class="input-group">
          <div class="input-group-text"><i class="fab fa-twitter"></i></div>
          <input type="url" class="form-control" id="twitter" name="twitter" placeholder="https://twitter.com/" value="<?php if (isset($_POST["twitter"])) { echo $_POST["twitter"]; }else{ echo $infoProfile["twitter"]; } ?>">
        </div>
      </div>
      <div class="col-12 col-sm-12 col-md-4 col-lg-4 col-xl-4 col-xxl-4">
        <div class="input-group">
          <div class="input-group-text"><i class="fas fa-globe-americas"></i></div>
          <input type="url" class="form-control" id="website" name="website" placeholder="https://example.com/" value="<?php if (isset($_POST["website"])) { echo $_POST["website"]; }else{ echo $infoProfile["website"]; } ?>">
        </div>
      </div>
      <div class="col-12">
        <label for="aboutme" class="form-label">About Me</label>
        <textarea class="form-control" cols="30" rows="5" id="aboutme" name="aboutme" placeholder="About Me"><?php if (isset($_POST["aboutme"])) { echo $_POST["aboutme"]; }else{ echo $infoProfile["aboutme"]; } ?></textarea>
      </div>
      
      <div class="d-grid gap-2">
        <button type="submit" class="btn btn-primary" name="update-profile">Update profile</button>
      </div>
    </form>
  </div>
</div>
<!--2-->
<div class="tab-pane fade" id="v-pills-psettings" role="tabpanel" aria-labelledby="v-pills-psettings-tab">
  <div class="row">
    <div class="col-12">
      <h1 class="fw-bold text-uppercase">Paste Settings</h1>
    </div>
    <hr />
    <div class="col-12">
      <form class="row g-3" method="post">
        <div class="col-12">
          <div class="input-group">
            <div class="input-group-text">Default Paste Title [Optional]</div>
            <input type="text" class="form-control" id="default-title" name="default-title" placeholder="Default Paste Title [Optional]" value="<?php if (isset($_POST["default-title"])) { echo $_POST["default-title"]; }else{ echo $settingsPaste["default-title"]; } ?>">
          </div>
        </div>
        <div class="col-12">
          <div class="input-group">
            <div class="input-group-text">Default Paste Password [Optional]</div>
            <input type="text" class="form-control" id="default-password" name="default-password" placeholder="Default Paste Password [Optional]" value="<?php if (!empty($settingsPaste["default-password"])) {echo "*********";}?>">
          </div>
        </div>
        <div class="col-12">
          <div class="input-group">
            <div class="input-group-text">Default Paste Status [Optional]</div>
            <select name="default-status" id="default-status" class="form-select">
              <option value="1">Public</option>
              <option value="0" <?php if ($settingsPaste["default-status"] == 0) {echo "selected";}?>>Unlisted</option>
            </select>
          </div>
        </div>

        <div class="col-12">
          <div class="input-group">
            <div class="input-group-text">Default Paste Captcha [Optional]</div>
            <select name="default-captcha" id="default-captcha" class="form-select">
              <option value="1">Active</option>
              <option value="0" <?php if ($settingsPaste["default-captcha"] == 0) {echo "selected";}?>>Inactive</option>
            </select>
          </div>
        </div>
        <div class="d-grid gap-2">
          <button type="submit" class="btn btn-primary" name="update-paste-settings">Update Paste Settings</button>
        </div>
      </form>
    </div>
  </div>
</div>
<!--3-->
<div class="tab-pane fade" id="v-pills-pads" role="tabpanel" aria-labelledby="v-pills-pads-tab">
 <div class="row">

  <div class="col-12">
    <h1 class="fw-bold text-uppercase">Paste Ads</h1>
  </div>
  <hr />
  <div class="col-12">

    <form class="row g-3" method="post" action="<?php echo $urlWeb."/member/profile";?>">
      <center><strong>Paste Ads</strong></center><hr>
      <div class="col-12">
        <label for="about" class="form-label">Banner 720x90 [Optional]</label>
        <input type="url" class="form-control" name="default-img" id="default-img" placeholder="URL: https://example.com/YOUR-IMG" value="<?php if (isset($_POST["default-img"])) { echo $_POST["default-img"]; }else{ echo $settingsAds["default-img"]; } ?>">
      </div>
      <div class="col-12">
        <label for="about" class="form-label">Banner 720x90 URL [Optional]</label>
        <input type="url" class="form-control" name="default-url" id="default-url" placeholder="URL: https://example.com/YOUR-URL" value="<?php if (isset($_POST["default-url"])) { echo $_POST["default-url"]; }else{ echo $settingsAds["default-url"]; } ?>">
      </div>
      <hr>
      <center><strong>Password Ads/ Captcha Ads [Global]</strong></center><hr>

      <div class="col-12">
        <label for="about" class="form-label">Banner 720x90 [Optional]</label>
        <input type="url" class="form-control" name="global-img" id="global-img" placeholder="URL: https://example.com/YOUR-IMG" value="<?php if (isset($_POST["global-img"])) { echo $_POST["global-img"]; }else{ echo $settingsAds["global-img"]; } ?>">
      </div>
      <div class="col-12">
        <label for="about" class="form-label">Banner 720x90 URL [Optional]</label>
        <input type="url" class="form-control" name="global-url" id="global-url" placeholder="URL: https://example.com/YOUR-URL" value="<?php if (isset($_POST["global-url"])) { echo $_POST["global-url"]; }else{ echo $settingsAds["global-url"]; } ?>">
      </div>

      <div class="d-grid gap-2">
        <button type="submit" class="btn btn-primary" name="update-ads">Update Paste Ads</button>
      </div>
    </form>

  </div>
</div>
</div>
<!--4-->
<div class="tab-pane fade" id="v-pills-pshorteners" role="tabpanel" aria-labelledby="v-pills-pshorteners-tab">
 <div class="row">

  <div class="col-12">
    <h1 class="fw-bold text-uppercase">Shorteners</h1>
  </div>
  <hr />
  <div class="col-12">
    <p><strong>Nota:</strong> La API o Token de cualquier acortador puede ser encontrada en las opciones Tools/quick de cada acortador. Para Adfly, se necesita el ID del usuario. <br>Cuando un paste tenga la opción de acortar, este bloqueará su contenido hasta que se salte el enlace acortado con tus API/Token, ByPaste automáticamente tomará alguno de los acortadores que tengas disponibles y creará el enlace (funciona como rotador de acortadores).</p>
  </div>
  <div class="col-12">
    <form class="row g-3" method="post" action="<?php echo $urlWeb."/member/profile";?>">
      <?php foreach ($settingsShortenersOptions as $key => $value): ?>
        <?php if ($value["status"] != 0): ?>
        <div class="col-6">
          <label for="<?php echo $value["name"]; ?>" class="form-label fw-bold text-uppercase"><?php echo $value["name"]; ?></label>
          <input type="text" class="form-control" name="<?php echo $value["name"]; ?>" id="<?php echo $value["name"]; ?>" placeholder="API" value="<?php echo inputvalue($settingsShorteners, $value["name"]); ?>">
        </div>
        <?php endif ?>
      <?php endforeach ?>
      <div class="d-grid gap-2">
        <button type="submit" class="btn btn-primary" name="update-shorteners">Update API Shorteners</button>
      </div>
    </form>

  </div>
</div>
</div>
<!--5-->
<div class="tab-pane fade" id="v-pills-pass" role="tabpanel" aria-labelledby="v-pills-pass-tab">
 <div class="row">

  <div class="col-12">
    <h1 class="fw-bold text-uppercase">Update Password</h1>
  </div>
  <hr />
  <div class="col-12">
    <form class="row g-3" method="post" action="<?php echo $urlWeb."/member/profile";?>">
      <div class="col-12 mb-3">
        <label for="newpassword" class="form-label">New Password [Optional]</label>
        <input type="password" class="form-control" name="newpassword" id="newpassword" placeholder="Password" autocomplete="off" required>
      </div>
      <div class="col-12 mb-3">
        <label for="re-newpassword" class="form-label">Re-enter Password [Optional]</label>
        <input type="password" class="form-control" name="re-newpassword" id="re-newpassword" placeholder="Re-enter Password" autocomplete="off" required>
      </div>
      <hr>
      <div class="col-12 mb-3">
        <label for="password" class="form-label">Password [Required to save changes]</label>
        <input type="password" class="form-control" name="actual-password" id="actual-password" placeholder="[Required to save changes]" required>
      </div>
      <div class="d-grid gap-2">
        <button type="submit" class="btn btn-primary" name="update-pass">Update Password</button>
      </div>
    </form>

  </div>
</div>
</div>
</div>
</div>
</div>
</div>
</section>