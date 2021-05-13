<?php
//Import PHPMailer classes into the global namespace
//These must be at the top of your script, not inside a function
use PHPMailer\PHPMailer\PHPMailer;

//Load Composer's autoloader
require 'vendor\phpmailer\phpmailer\src\Exception.php';
require 'vendor\phpmailer\phpmailer\src\PHPMailer.php';
require 'vendor\phpmailer\phpmailer\src\SMTP.php';
require 'vendor\autoload.php';

//Instantiation and passing `true` enables exceptions
$mail = new PHPMailer(true);

    $mail->SMTPOptions = [
        'ssl' => [
            'verify_peer' => false,
            'verify_peer_name' => false,
            'allow_self_signed' => true,
        ]
    ];
    //Server settings
    //$mail->SMTPDebug = 3;                      //Enable verbose debug output
    $mail->isSMTP();                                            //Send using SMTP
    $mail->Mailer = smtp;
    $mail->Host       = 'email-ssl.com.br';                     //Set the SMTP server to send through
    $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
    $mail->Username   = 'campanhaepis@cfo.org.br';        //SMTP username
    $mail->Password   = 'b9QUKX6abQ8zPxHAAA!';                            //SMTP password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;         //Enable TLS encryption; `PHPMailer::ENCRYPTION_SMTPS` encouraged
    $mail->Port       = 465;                                    //TCP port to connect to, use 465 for `PHPMailer::ENCRYPTION_SMTPS` above
    $mail->SMTPAutoTLS = false;

    //Recipients
    $mail->setFrom($_POST['email'], $_POST['nome']);
    $mail->addAddress($mail->Username);     //Add a recipient
    $mail->addBCC('yan.zaremare@cfo.org.br');

    //Content
    $mail->isHTML(true);                                  //Set email format to HTML
    $mail->Subject = $_POST['assunto'];
    $mail->Body    = $_POST['mensagem'];
    $mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

    if($mail->send()){
        echo "<script language='javascript' type='text/javascript'>alert('Email enviado com sucesso!');window.location.href='https://epi.cfo.org.br/';</script>";
    } return;

