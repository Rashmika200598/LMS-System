<?php
include "connection.php";

$subject = $_GET["sub"];
$Stream = $_GET["stream"];

if(empty($subject) || $Stream == 0){
    echo("Please Enter Subject And Select Stream");
}else{
    Database::iud("INSERT `subject`(`Name`,`Stream_Sid`) VALUES('".$subject."','".$Stream."') ");
    echo("success");
}

?>