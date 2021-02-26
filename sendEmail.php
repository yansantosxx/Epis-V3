<?php
use PHPMailer\PHPMailer\PHPMailer;


function sendEmail($dest_email, $nome, $email, $assunto, $mensagem, $datereq, $database, $keysearch){
echo "Enviando resposta para " . $dest_email . "\n";
$mailer = new PHPMailer(true);
$mailer->SMTPDebug = 2;
$mailer->Port = 465;
$mailer->SMTPOptions = array(
'ssl' => array(
'verify_peer' => false,
'verify_peer_name' => false,
'allow_self_signed' => true
)
);
$mailer->CharSet = "UTF-8";
$mailer->SMTPSecure = 'tls';
$mailer->Host = 'email-ssl.com.br';
$mailer->SMTPAuth = true;
$mailer->Username = 'campanhaepis@cfo.org.br';
$mailer->Password = 'Xqr6w7J7NMRWdBC9';
$mailer->FromName = "Conselho federal de Odontologia - CFO";
$mailer->From = 'campanhaepis@cfo.org.br';
$mailer->AddAddress($dest_email, $nome);
$mailer->Subject = 'Campanha EPIs - CFO';
$mailer->isHTML(true); 

$msg = 'Esta é uma mensagem automática gerada pelo Sistema dos EPIS 2021.';
$mailer->Body = createMsgEmail($msg, $nome, $email, $assunto, $mensagem, $datereq);
$mailer->Send();
}