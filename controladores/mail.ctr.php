<?php 

	//Import PHPMailer classes into the global namespace
//These must be at the top of your script, not inside a function
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class ControladorEmail{


	static public function ctrEnviarEmail($typeMessage, $fromName, $fromEmail, $fromJubjet, $fromMessage){


    if (!empty($typeMessage) && !empty($fromName) && !empty($fromEmail) && !empty($fromJubjet) && !empty($fromMessage)) {

       if ($typeMessage == "reset-password") {

        $emailParaEnviar = $fromEmail;
        $fromEmail = "no-reply@bypaste.net";
        $fromName = "no-reply";
        $fromJubjet = "Password Reset";

      }
      if($typeMessage == "contact") {

        $emailParaEnviar = "micorreo@misitioweb.com";
        //traer luego desde la db
      }

//Instantiation and passing `true` enables exceptions
$mail = new PHPMailer(true);



try {
    //Server settings
  // $mail->SMTPDebug = SMTP::DEBUG_SERVER;                      //Enable verbose debug output
  // $mail->isSMTP();                                            //Send using SMTP
  // $mail->Host       = 'smtp.example.com';                     //Set the SMTP server to send through
  // $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
  // $mail->Username   = 'user@example.com';                     //SMTP username
  // $mail->Password   = 'secret';                               //SMTP password
  // $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;         //Enable TLS encryption; `PHPMailer::ENCRYPTION_SMTPS` encouraged
  // $mail->Port       = 587;                                    //TCP port to connect to, use 465 for `PHPMailer::ENCRYPTION_SMTPS` above

	$mail->isMail();

    //Recipients
    $mail->setFrom('bypaste@bypaste.net', 'ByPaste');

    $mail->addAddress($emailParaEnviar);     //Add a recipient
    //$mail->addAddress('ellen@example.com');               //Name is optional
    $mail->addReplyTo($fromEmail, $fromName);
    
    //$mail->addCC('cc@example.com');
    //$mail->addBCC('bcc@example.com');

    //Attachments
    //$mail->addAttachment('/var/tmp/file.tar.gz');         //Add attachments
    //$mail->addAttachment('/tmp/image.jpg', 'new.jpg');    //Optional name

    //Content
    $mail->isHTML(true);                                  //Set email format to HTML
    $mail->Subject = $fromJubjet;
    $mail->Body    = $fromMessage;

    $mail->send();
    return "ok";
} catch (Exception $e) {
    //echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
   return "error";
}





		}


	}


}


