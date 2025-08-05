<?php
//include('database.php');
if (empty($_GET["pass"]) && empty($_GET["user"])) {
    $msg=validarEmail($_GET["email"]);
    echo $msg;
    return;
}

if (empty($_GET["pass"]) && empty($_GET["email"])) {
    $msg=validarUser($_GET["user"]);
    echo $msg;
    return;
}

if (! (empty($_GET["email"])) || ! (empty($_GET["user"])) || ! (empty($_GET["pass"]))) {
    
    $email = $_GET["email"];
    $usuario = $_GET["user"];
    $pass = $_GET["pass"];
    $activation = md5($email . time());
    //if(validarEmail($email)=="Email Valido"){
        $query="INSERT INTO `usuario` (usuario,clave,tipo,email,activacion,status) VALUES ( '$usuario', '$pass', 'tutor', '$email', '$activation', '0') ";
        include './smtp/Send_Mail.php';
        $base_url='localhost/CcC/activacion.php';
        //$conn->query($query);
        $to=$email;
        $subject="Email verification";
        $body='Hi, <br/> <br/> We need to make sure you are human. Please verify your email and get started using your Website account. <br/> <br/> <a href="'.$base_url.'activation/'.$activation.'">'.$base_url.'activation/'.$activation.'</a>';
        
        Send_Mail($to,$subject,$body);
    //}
}

function validarEmail($email)
{
    include('database.php');
    $query = "Select email from usuario where email='" . $email . "'";
    $data=$conn->query($query);
    $msg;
    if ($data->num_rows > 0) {
        $msg="Existe Email";
    }
    else {
        $msg="Email Valido";
    }
    $msg="Email Valido";
    return $msg;
}

function validarUser($usuario)
{
    include('database.php');
    $query = "Select usuario from usuario where usuario='" . $usuario . "'";
    $data=$conn->query($query);
    $msg;
    if ($data->num_rows>0) {
        $msg= "Existe User";
    }
    else{
        $msg="User Valido";
    }
    return $msg;
}
?>
