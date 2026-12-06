<?php
include "connection.php";

$Rid = $_GET["Rid"];

$recoding_rs = Database::search("SELECT * FROM `recoding` WHERE `idrecoding` = '".$Rid."'");
$recoding_data = $recoding_rs->fetch_assoc();

if($recoding_data["status_Statusid"] == 1){
    Database::iud("UPDATE `recoding` SET `status_Statusid` = '2' WHERE `idrecoding` = '".$Rid."'");
    echo("sucess");
}else if($recoding_data["status_Statusid"] == 2){
    Database::iud("UPDATE `recoding` SET `status_Statusid` = '1' WHERE `idrecoding` = '".$Rid."'");
    echo("sucess");
}

?>