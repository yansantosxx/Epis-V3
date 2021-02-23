<?php

class DB{

private $connection;

private static $_instance;

private $dbhost = "191.252.191.11";
private $dbuser = "yan";
private $dbpass = "987Ukl%";
private $dbname = "db_prescricao_eletronica";
/*
 * Get an instance of the Database
 * @return Instance
 */
public static function getInstance()
{
    if (! self::$_instance) {
        self::$_instance = new self();
    }
    return self::$_instance;
}

// Constructor
private function __construct()
{
    try {
        $this->connection = new PDO('mysql:host=' . $this->dbhost . ';dbname=' . $this->dbname, $this->dbuser, $this->dbpass);
        $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Error handling
    } catch (PDOException $e) {
        die("Falha ao conectar ao banco de dados: " . $e->getMessage());
    }
}

// Magic method clone is empty to prevent duplication of connection
private function __clone()
{}

// Get the connection
public function getConnection()
{
    return $this->connection;
}
}

$db = DB::getInstance();
$con = $db->getConnection();

$cpf_cnpj = $_POST['cpf_cnpj'];
$scro = $_POST['scro'];
$id_categoria = $_POST['id_categoria'];
$insc = $_POST['insc'];

$QueryPessoa = "SELECT `id_situacao` FROM `tb_pessoa` WHERE `cpf_cnpj` LIKE '$cpf_cnpj' and `scro` LIKE '$scro' and `id_categoria` LIKE '$id_categoria' and `insc` LIKE '$insc' and `insc` != 0";
$QuerySiscafi = "SELECT `id_situacao` FROM `tb_siscafi` WHERE `cpf_cnpj` LIKE '$cpf_cnpj' and `scro` LIKE '$scro' and `id_categoria` LIKE '$id_categoria' and `insc` LIKE '$insc' and `insc` != 0";
$QueryCupom = "SELECT `cupom` FROM `tb_cupom` WHERE `situacao` LIKE 'Disponivel'";
$QueryDB =  "UPDATE `tb_cupom` SET `scro` = '$scro', `id_categoria` = '$id_categoria', `insc` = '$insc', `situacao` = 'Usado' WHERE `cupom` = '";

echo $QueryDB;

    $stmt = $con->prepare($QueryPessoa);
    $stmt->execute();
    
    $retorno = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $contagem = count($retorno); 
    
    if ($contagem > 0 && $contagem != null) {
        $stmt = $con->prepare($QueryCupom);
        $stmt->execute();
        $retornoCupom = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if(!empty($retornoCupom)){
        $cupom  = $retornoCupom[0]['cupom'];
        
        $stmtDB = $con->prepare($QueryDB . $cupom . "';");
        echo $QueryDB . $cupom . ";";
        $stmtDB->execute();
        
        header('Location: https://www.cfo.octamed.com.br/' . "?cupom=$cupom");
        }
    }
   
else {
    $stmt = $con->prepare($QuerySiscafi);
    $stmt->execute();
    
    $retorno = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $contagem = count($retorno); 
    
    echo '<pre>'.print_r($contagem, true).'</pre>';

    if ($contagem > 0 && $contagem != null) {
        $stmt = $con->prepare($QueryCupom);
        $stmt->execute();
        $retornoCupom = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
        if(!empty($retornoCupom)){
            $cupom  = $retornoCupom[0]['cupom'];
            $stmtDB = $con->prepare($QueryDB . $cupom . "';");
            $stmtDB->execute();
    
            header('Location: https://www.cfo.octamed.com.br/' . "?cupom=$cupom");
            }
        }

        else {
         echo"<script language='javascript' type='text/javascript'>alert('Os dados inseridos estão incorretos, por favor verifique e valide novamente.');window.location.href='https://apiv1shj8745.cfo.org.br/';</script>";
         exit();

        }
       
}
?>



