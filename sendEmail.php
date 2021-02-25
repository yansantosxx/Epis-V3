<?php
use PHPMailer\PHPMailer\PHPMailer;


function sendEmail($dest_email, $name, $scro, $cate, $insc, $cpf_cnpj, $datereq, $database, $keysearch){
$sql = "";
try {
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
$mailer->Username = 'anuidade2020@cfo.org.br';
$mailer->Password = '#Cfoanuidade2020';
$mailer->FromName = "Conselho federal de Odontologia - CFO";
$mailer->From = 'anuidade2020@cfo.org.br';
$mailer->AddAddress($dest_email, $name);
$mailer->Subject = 'Resposta sobre a solicitação para parcelamento da anuidade 2020 - CFO';
$mailer->isHTML(true);

$msg = 'Esta é uma mensagem automática gerada pelo Sistema da Anuidade 2020. Seu parcelamento esta disponível clicando no <b>link</b> logo a baixo. Na mesma opção pode-se acompanhar a baixa do pagamento sobre o referido debito.';
$mailer->Body = createMsgEmail($msg, $name, $scro, $cate, $insc, $cpf_cnpj, $datereq);
$mailer->Send();
### atualiza status de envio da solicitação processada ###
$sql = "UPDATE `queue_response_mailer` SET `status`='(PROCESSED)',`response`='(ENVIADO)',`dateresponse`= '".date("Y-m-d H:i:s")."' WHERE `keysearch`='".$keysearch."';";
echo ".....Enviado!";
} catch(Exception $e){
$sql = "UPDATE `queue_response_mailer` SET `status`='(PROCESSED)',`response`='(NÃO ENVIADO)',`dateresponse`= '".date("Y-m-d H:i:s")."' WHERE `keysearch`='".$keysearch."';";
echo "Fail - " . $mailer->ErrorInfo;
}
$database->query($sql)->fetchAll();
}