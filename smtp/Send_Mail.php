<?php 
function Send_Mail($to,$subject,$body)
{
    $para      = $to;
    $titulo    = $subject;
    $mensaje   = $body;

    mail($para, $titulo, $mensaje);
}
?>