  <?php 
  if (isset($rutas[3])) {
    $rutas[2] = null;
  }
  if (!empty($rutas[2])) {
    $infoEdit = ControladorMember::ctrTraerEditar($_SESSION["token_user"], $rutas[2]);
  }
  
  if (isset($_POST["update-paste"])) {

    $updatePaste = ControladorMember::ctrUpdatePaste($_SESSION["token_user"], $infoEdit[0], $rutas[2]);
  }
  ?>
  <section>
    <div class="container" id="my-pastes">
     <div class="row">
      <div class="col-12">
        <?php if (!empty($infoEdit) && $infoEdit != "error"): ?>
          <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
          <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
          <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
          <?php if (isset($updatePaste)  && $updatePaste == "error"): ?>
            <div class="alert alert-danger">
              <strong>Error. Verify data</strong>
            </div>
          <?php endif ?>
          <form class="form" method="post" autocomplete="off">
            <div class="mb-3">
              <textarea id="note" name="paste" id="paste" required><?php if (isset($updatePaste) && $updatePaste == "error") {  echo $_POST["paste"];}else{  echo $infoEdit["content"];} ?></textarea>
            </div>
            <div class="row">
              <div class="col-12 col-sm-12 col-md-5 col-lg-5 col-xl-5 col-xxl-5">
                <div class="mb-3">
                  <label for="update-title" class="form-label">Paste Title</label>
                  <input type="text" class="form-control" id="update-title" placeholder="Title" name="update-title" value="<?php if (isset($updatePaste) && $updatePaste == "error") {  echo $_POST["update-title"];}else{  echo $infoEdit["title"];} ?>">
                </div>
                <div class="mb-3">
                  <label for="update-list" class="form-label">Paste Status</label>
                  <select name="update-list" id="update-list" class="form-select">
                    <option value="1">Public</option>
                    <option value="0" <?php if ($infoEdit["list"] == 0) {echo "selected";}?>>Unlisted</option>
                  </select>
                </div>
                <div class="mb-3">
                  <label for="update-password" class="form-label">Password</label>
                  <input type="password" class="form-control" id="update-password" placeholder="Password" name="update-password" value="<?php if (!empty($infoEdit["password"])) {echo "*********";}?>">
                </div>
                <div class="mb-3 form-check">
                  <label class="form-check-label" for="update-captcha">Captcha</label>
                  <input type="checkbox" class="form-check-input" id="update-captcha" name="update-captcha" <?php if ($infoEdit["captcha"] == 1) {echo "checked";}?>>
                </div>
                <div class="mb-3 form-check">
                  <label class="form-check-label" for="update-shortener">Shortener <a href="<?php echo $urlWeb;?>/member/profile">(Update API)</a></label>
                  <input type="checkbox" class="form-check-input" id="update-shortener" name="update-shortener" <?php if ($infoEdit["shortener"] == 1) {echo "checked";}?>>
                </div>
              </div>
              <div class="col-12 col-sm-12 col-md-5 col-lg-5 col-xl-5 col-xxl-5">
                <div class="mb-3">
                  <label for="update-banner720" class="form-label">Banner 720x90</label>
                  <input type="url" class="form-control" id="update-banner720" placeholder="URL: https://www.example.com/YOUR-IMG" name="update-banner-img" value="<?php if (isset($updatePaste) && $updatePaste == "error") {  echo $_POST["update-banner-img"];}else{  echo $infoEdit["bannerImg"];} ?>">
                </div>
                <div class="mb-3">
                  <label for="update-url" class="form-label">Banner 720x90 URL</label>
                  <input type="url" class="form-control" id="update-url" placeholder="URL: https://www.example.com/YOUR-URL" name="update-banner-url" value="<?php if (isset($updatePaste) && $updatePaste == "error") {  echo $_POST["update-banner-url"];}else{  echo $infoEdit["bannerUrl"];} ?>">
                </div>
                <button type="submit" class="btn btn-success btn-lg text-uppercase float-start mt-5" name="update-paste">Update Paste</button>
              </div>
            </div>
          </form>
          <?php else: ?>
            <div class="alert alert-danger m-5" role="alert">
             Ops! There's not exist or don't have allow to see this.
           </div>
           <center>
             <img src="<?php echo $urlWeb;?>/vistas/img/nopermisos.jpg" alt="error" class="img-fluid">
           </center>

         <?php endif ?>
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