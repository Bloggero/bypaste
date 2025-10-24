<?php 
$defaultData = ControladorMember::ctrPanelUsuario($_SESSION["token_user"], "status, settings_paste, settings_ads, shorteners");
$settingsPaste = json_decode($defaultData["settings_paste"], true);
$settingsAds = json_decode($defaultData["settings_ads"], true);
$settingsShorteners = json_decode($defaultData["shorteners"], true);
foreach ($settingsShorteners as $key => $value) {
  if (!empty($value["api"])) {
    $settingsShorteners = 1;
    break;
  }else{
    $settingsShorteners = 0;
  }
}
$save = ControladorMember::ctrGuardarPaste($_SESSION["token_user"]);
?>
<section  id="newpaste">
  <div class="container" id="my-pastes">

   <div class="row">

    <div class="col-12">
      <?php if ($save == "error"): ?>
        <div class="alert alert-danger">
          <strong><i class="fas fa-exclamation-triangle"></i> OOPS!</strong> Error
        </div>
      <?php endif ?>
      <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
      <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
      <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
      <form class="form" method="post" autocomplete="off">
        <div class="mb-3">
          <textarea id="note" name="paste" id="paste" required><?php if (isset($_POST["paste"]) && $save == "error") {echo $_POST["paste"];} ?></textarea>
        </div>
        <div class="row">
          <div class="col-12 col-sm-12 col-md-5 col-lg-5 col-xl-5 col-xxl-5">
            <div class="mb-3">
              <label for="paste-title" class="form-label">Paste Title [Optional]</label>
              <input type="text" class="form-control" id="paste-title" placeholder="Title" name="paste-title" value="<?php if (isset($_POST["paste-title"]) && $save == "error") {echo $_POST["paste-title"];}else{echo $settingsPaste["default-title"];} ?>">
            </div>
            <div class="mb-3">
              <label for="paste-list" class="form-label">Paste Status</label>
              <select name="paste-list" id="paste-list" class="form-select">
                <option value="1">Public</option>
                <option value="0" <?php if ($settingsPaste["default-status"] == 0) {echo "selected";}?>>Unlisted</option>
              </select>
            </div>
            <div class="mb-3">
              <label for="paste-password-p" class="form-label">Password [Optional]</label>
              <input type="password" class="form-control" id="paste-password-p" placeholder="Password" name="paste-password-p" value="<?php if (!empty($settingsPaste["default-password"])) {echo "**********"; } ?>">
            </div>
         <!-- <div class="mb-3">
            <label for="paste-expiration" class="form-label">Paste Expiration:</label>
            <select name="pastes-expiration" id="paste-expiration" class="form-select">
              <option value="never">Never</option>
              <option value="visit">One view</option>
              <option value="day">One Day</option>
            </select>
          </div>
        -->
        <div class="mb-3 form-check">
          <label class="form-check-label" for="paste-captcha">Captcha</label>
          <input type="checkbox" class="form-check-input" id="paste-captcha" name="paste-captcha" <?php if ($settingsPaste["default-captcha"] == 1) { echo "checked"; } ?>>
        </div>
        <div class="mb-3 form-check">
          <label class="form-check-label" for="paste-shortener">Shortener <a href="<?php echo $urlWeb;?>/member/profile">(Update API)</a></label>
          <input type="checkbox" class="form-check-input" id="paste-shortener" name="paste-shortener" <?php if (isset($settingsPaste["default-shortener"]) && $settingsPaste["default-shortener"] == 1) { echo "checked"; } ?> <?php if ($settingsShorteners == 0) { echo "disabled";} ?>>
        </div>
<!--
          <div class="mb-3 form-check">
            <label class="form-check-label" for="paste-encrypt">Encrypt your paste data</label>
            <input type="checkbox" class="form-check-input" id="paste-encrypt" name="paste-encrypt">
          </div>
        -->
      </div>
      <div class="col-12 col-sm-12 col-md-5 col-lg-5 col-xl-5 col-xxl-5">
          <!--
          <div class="mb-3">
            <label for="paste-commentary" class="form-label">Commentary [Optional]</label>
            <textarea name="paste-commentary" id="paste-commentary" cols="30" rows="4" class="form-control"></textarea>
          </div>

        -->
        <div class="mb-3">
          <label for="paste-banner720" class="form-label">Banner 720x90 [Optional]</label>
          <input type="url" class="form-control" id="paste-banner720" placeholder="URL: https://www.example.com/YOUR-IMG" name="paste-banner-img" value="<?php if (isset($_POST["paste-banner-img"]) && $save == "error") {echo $_POST["paste-banner-img"];}else{echo $settingsAds["default-img"];} ?>">
        </div>
        <div class="mb-3">
          <label for="paste-url" class="form-label">Banner 720x90 URL [Optional]</label>
          <input type="url" class="form-control" id="paste-url" placeholder="URL: https://www.example.com/YOUR-URL" name="paste-banner-url" value="<?php if (isset($_POST["paste-banner-url"]) && $save == "error") {echo $_POST["paste-banner-url"];}else{echo $settingsAds["default-url"];} ?>">
        </div>
        <button type="submit" class="btn btn-success btn-lg text-uppercase float-start mt-5" name="create-paste">Create New Paste</button>
      </div>
    </div>
  </form>
</div>
</div>
</div>
</section>
<script>
  $('#note').summernote({
    placeholder: '',
    tabsize: 2,
    height: 350,
    toolbar: [
    ['font', ['bold', 'underline']],
    ['color', ['color']],
    ['para', ['ul', 'ol']],
    ['table', ['table']],
    ['insert', ['link']]
    ]
  });
</script>

