<?php


  include('../assets/vendor/Mailer/src/PHPMailer.php');
  include('../assets/vendor/Mailer/src/SMTP.php');
  include('../assets/vendor/Mailer/src/Exception.php');
  
  try{
     
      
        $emailto = $_POST['email'];
        $subject = $_POST['subject'];
        $bodyemail = $_POST['message'];
        $fromname = $_POST['name'];
        $host = 'mail.privateemail.com';
        $port = '587';
        $SMTPAuth = 'login';
        $SMTPSecure = 'tls';
        $password = 'IanZoe$2023';
        
        
        $mail = new PHPMailer\PHPMailer\PHPMailer();
        
        
        
        $mail -> isSMTP();
        $mail -> SMTPDebug = 2;
        $mail -> Host = $host;
        $mail -> SMTPAuth = $SMTPAuth;
        $mail -> SMTPSecure = $SMTPSecure;
        $mail -> Username = $username;
        $mail -> Password = $password;
        
        $mail -> SMTPOption = array(
            'ssl' => array (
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
                )
            );
            
         $mail -> setFrom($username,$fromname);
         $mail -> addAddress = ($emailto);
         $mail -> isHTML(true);
         $mail -> Subject = $subject;
         $mail -> body = $bodyemail;
         
          if( !$mail->send()) {
   echo('No se pudo enviar el mensaje');die();
  } 
    echo 'Correo envias con exito!!!';die();
        
  } catch (Execption $e){
  }
  
?>
