<?php if (isset($_SESSION["token_user"])): ?>

  <?php include "vistas/paginas/modulos/members/new.php"; ?>
  
  <?php else: ?>

    <?php $save = ControladorWeb::ctrGuardarPasteAnon(); ?>
    <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <section id="newpaste">
      <div class="container" id="my-pastes">
        <div class="row">
          <div class="col-12 text-center">
            <h2>Create New Paste</h2>
          </div>  
          <div class="col-12">
            <?php if ($save == "error"): ?>
              <div class="alert alert-danger">
                <strong><i class="fas fa-exclamation-triangle"></i> OOPS!</strong> Error
              </div>
            <?php endif ?>
            <form class="form" method="post" autocomplete="off">
              <div class="mb-3">
                <textarea id="note" name="paste" id="paste" required><?php if (isset($_POST["paste"]) && $save == "error") {echo $_POST["paste"];} ?></textarea>
              </div>
              <div class="row">
                <div class="col-12 col-sm-12 col-md-5 col-lg-5 col-xl-5 col-xxl-5">
                  <div class="mb-3">
                    <label for="paste-title" class="form-label">Title [Optional]</label>
                    <input type="text" class="form-control" id="paste-title" placeholder="Title" name="paste-title" value="<?php if (isset($_POST["paste-title"]) && $save == "error") {echo $_POST["paste-title"];} ?>">
                  </div>
                  <div class="mb-3">
                    <label for="paste-list" class="form-label">Paste Status</label>
                    <select name="paste-list" id="paste-list" class="form-select">
                      <option value="public">Public</option>
                      <option value="unlisted" disabled>Unlisted [Only From Users]</option>
                    </select>
                  </div>
                  <div class="mb-3">
                    <label for="paste-password" class="form-label">Password [Optional]</label>
                    <input type="password" class="form-control" id="paste-password" placeholder="Password" name="paste-password">
                  </div>
                  <div class="mb-3 form-check">
                    <label class="form-check-label" for="paste-captcha">Captcha</label>
                    <input type="checkbox" class="form-check-input" id="paste-captcha" name="paste-captcha">
                  </div>

                </div>
                <div class="col-12 col-sm-12 col-md-5 col-lg-5 col-xl-5 col-xxl-5">
                  <div class="mb-3">
                    <label for="paste-banner720" class="form-label">Banner 720x90 [Optional / Only From Users]</label>
                    <input type="url" class="form-control" id="paste-banner720" placeholder="URL: https://www.example.com/YOUR-IMG" name="paste-banner720" disabled>

                  </div>
                  
                  <div class="mb-3">
                    <label for="paste-url" class="form-label">Banner 720x90 URL [Optional / Only From Users]</label>
                    <input type="url" class="form-control" id="paste-url" placeholder="URL: https://www.example.com/YOUR-URL" name="paste-url" disabled>
                  </div>

                  <div class="mb-3">
                    <?php 
                    $captcha = ControladorGeneral::ctrCaptcha("site");
                    echo $captcha;
                    ?>
                  </div>
                  <button type="submit" class="btn btn-success btn-lg text-uppercase float-start" name="create-paste">Create New Paste</button>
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
<?php endif ?>