<?php 

if (isset($_SESSION["token_user"])) {
   header("Location: $urlWeb/member/dashboard");
   die();
}

$login = ControladorAuth::ctrLogin();
/*success or error*/

$infoAlert = $_SERVER["REQUEST_URI"];

$infoAlert = explode("?", $infoAlert);
/*//success or error*/

?>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<section id="section-login">
   <div class="container mt-5 mb-5 p-4 g-0">
      <div class="row ">
         <div class="col aling-self-start">
         </div>
         <div class="col-12 col-sm-8 col-md-7 col-lg-4 col-xl-4 align-self-center pt-4 pb-4" id="login">

           <form class="form" method="post" >
            <?php if ($login == "error"): ?>
               <div class="alert alert-danger">
                  <strong><i class="fas fa-exclamation-triangle"></i> Invalid username or password, try again</strong>              
               </div>
            <?php endif ?>
            <?php if (isset($infoAlert[1]) && $infoAlert[1] == "error"): ?>
               <div class="alert alert-danger" role="alert">
                <strong><i class="fas fa-exclamation-triangle"></i> Invalid username or password, try again</strong>              
             </div>
          <?php endif ?>
          <?php if (isset($infoAlert[1]) && $infoAlert[1] == "success"): ?>
            <div class="alert alert-success" role="alert">
               <strong>Successfully registered user</strong>
            </div>
         <?php endif ?>
         <p class="text-center">Sign in to start your session</p>
         <div class="mb-3">
            <input type="text" class="form-control" name="user" placeholder="Username or email address" value="<?php if($login == "error" && isset($_POST["user"])){echo $_POST["user"];} ?>" required>
         </div>
         <div class="mb-3">
            <input type="password" class="form-control" name="password" placeholder="Password" required>
         </div>
         <div class="mb-3">
            <?php 
                  $captcha = ControladorGeneral::ctrCaptcha("site");
                  echo $captcha;/*traemos el captcha con estas dos lineas*/
                 ?>
         </div>
         <div class="mb-3 d-grid gap-2">
            <button class="btn btn-success" name="login">Sign in</button>
         </div>
         <hr>
         <a href="<?php echo $urlWeb;?>/auth/forgot-password">I forgot my password</a>
         <br>
         <a href="<?php echo $urlWeb;?>/auth/signup">Register a new account</a>
      </form>
   </div>
   <div class="col aling-self-end">
   </div>
</div>
</div>
</section>