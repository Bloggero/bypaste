<?php 
$sendMessage = ControladorWeb::ctrSendMessage();
if ($sendMessage == "ok") {
	echo '<script>

	if ( window.history.replaceState ) {

		window.history.replaceState( null, null, window.location.href );

	}
	</script>';
	header("Location: $urlWeb/contact?success");

}
/*success or error*/

$infoAlert = $_SERVER["REQUEST_URI"];

$infoAlert = explode("?", $infoAlert);
/*//success or error*/
?>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>

<section id="section-contact">
	<div class="container mt-5 mb-5 p-4 g-0">
		<div class="row">
			<div class="col aling-self-start">
			</div>
			<div class="col-12 col-sm-8 col-md-7 col-lg-4 col-xl-4 align-self-center pt-4 pb-4" id="contact">
				<form method="post">
					<?php if ($sendMessage == "error"): ?>
						<div class="alert alert-danger" role="alert">
							Error.
						</div>
					<?php endif ?>
					<?php if (isset($infoAlert[1]) && $infoAlert[1] == "success" && $sendMessage != "error"): ?>
						<div class="alert alert-success" role="alert">
							The mail was sent successfully.
						</div>
					<?php endif ?>
					<p class="text-center">CONTACT US</p>
					<div class="mb-3">
						<input type="text" class="form-control" name="your-name" placeholder="Name*" value="<?php if (isset($sendMessage) && $sendMessage == "error") {  echo $_POST["your-name"];}?>" required>
					</div>
					<div class="mb-3">
						<input type="email" class="form-control" name="your-email" placeholder="Email*" value="<?php if (isset($sendMessage) && $sendMessage == "error") {  echo $_POST["your-email"];}?>" required>
					</div>
					<div class="mb-3">
						<input type="mail" class="form-control" name="your-subjet" placeholder="Subjet*" value="<?php if (isset($sendMessage) && $sendMessage == "error") {  echo $_POST["your-subjet"];}?>" required>
					</div>
					<div class="mb-3">
						<textarea name="your-message" cols="30" rows="5" class="form-control" placeholder="Message*" required><?php if (isset($sendMessage) && $sendMessage == "error") {  echo $_POST["your-message"];}?></textarea>
					</div>
					<div class="mb-3">
						<?php 
						$captcha = ControladorGeneral::ctrCaptcha("site");
						echo $captcha;
						?>
					</div>
					<div class="mb-3">
						<div class="form-check">
							<input class="form-check-input" type="checkbox" value="" id="checkemail" name="checkemail">
							<label class="form-check-label" for="checkemail">
								I consent to collect my name and email. For more details check our <a href="<?php echo $urlWeb;?>/pages/privacy" target="_blank">Privacy Policy.</a>
							</label>
						</div>
					</div>
					<div class="mb-3 d-grid gap-2">
						<button type="submit" class="btn btn-success" name="send-message">SEND MESSAGE</button>
					</div>
				</form>
			</div>
			<div class="col aling-self-end">
			</div>
		</div>
	</div>
</section>