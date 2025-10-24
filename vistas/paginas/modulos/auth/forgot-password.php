<?php 

if (isset($_SESSION["token_user"])) {
 header("Location: $urlWeb/member/dashboard");
 die();
}

if (isset($rutas[2]) && isset($rutas[3]) && !isset($rutas[4]) || isset($_POST["update"])){
  
  $recover = ControladorAuth::ctrRecuperarPassword($rutas[2], $rutas[3]);

}else{
  $recover = ControladorAuth::ctrRecuperarPassword(null, null);

}
?>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<section id="section-recover">
 <div class="container mt-5 mb-5 p-4 g-0">
  <div class="row ">
   <div class="col aling-self-start">
   </div>
   <div class="col-12 col-sm-8 col-md-7 col-lg-4 col-xl-4 align-self-center pt-4 pb-4" id="recover">
    <?php if (isset($recover["status"]) && $recover["status"] == "update"): ?>
      <form class="form" method="post">
        <?php if (isset($recover["info"]) && $recover["info"] == "no-match-password"): ?>
          <div class="alert alert-danger">
            <strong><i class="fas fa-exclamation-triangle"></i> Unable to change your password (Not the same)</strong>
          </div>
        <?php endif ?>
        <?php if (isset($recover) && $recover == "error"): ?>
         <div class="alert alert-danger" role="alert">
          <strong><i class="fas fa-exclamation-triangle"></i>  Invalid User.</strong>              
        </div>
      <?php endif ?>
      <div class="mb-3">
        <input type="password" name="password" placeholder="Password" class="form-control" required>
      </div>
      <div class="mb-3">
        <input type="password" name="re-password" placeholder="Re-enter Password" class="form-control" required>
      </div>
      <div class="mb-3 d-grid gap-2">
        <button class="btn btn-success" name="update">Submit</button>                
      </div>
    </form>
    <br><br><br><br>
    <?php else: ?>
     <form class="form" method="post" >
      <?php if (isset($recover) && $recover == "update-success"): ?>
        <div class="alert alert-success" role="alert">
         <strong>Well done, the password was updated, you can now log in</strong>
         <strong><a href="<?php echo $urlWeb;?>/auth/signin">Click here to signin</a></strong>
       </div>
     <?php endif ?>
     <?php if (isset($recover) && $recover == "error"): ?>
       <div class="alert alert-danger" role="alert">
        <strong><i class="fas fa-exclamation-triangle"></i>  Invalid User.</strong>              
      </div>
    <?php endif ?>
    <?php if (isset($recover) && $recover == "send-success"): ?>
      <div class="alert alert-success" role="alert">
       <strong>Kindly check your email for reset password link.</strong>
     </div>
   <?php endif ?>
   <p>Enter your e-mail address below to reset your password.</p>
   <div class="mb-3">
    <input type="email" class="form-control" name="recover-email" placeholder="Email address" required>
  </div>
  <div class="mb-3">
    <?php 
    $captcha = ControladorGeneral::ctrCaptcha("site");
    echo $captcha;
    ?>
  </div>
  <div class="mb-3 d-grid gap-2">
    <button class="btn btn-success" name="recover">Submit</button>
  </div>
</form>
<?php endif ?>

</div>
<div class="col aling-self-end">
</div>
</div>
</div>
</section>