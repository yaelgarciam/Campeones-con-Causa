<?php 


$nombre=$_POST["name"];
$email=$_POST["email"];
$asunto=$_POST["subject"];
$mensaje=$_POST["message"];
$mail=$mensaje."  email send by:".$email;

$correo = "contacto@campeonesconcausa.org.mx";
mail($correo, $asunto, $mail);
echo "OK";

?>