<?php
include "connection.php";

$user_nic = $_GET["Uid"];

$user_rs = Database::search("SELECT * FROM `user` WHERE `NIC` = '".$user_nic."'");
$user_data = $user_rs->fetch_assoc();

if($user_data["status_Statusid"] == 1){
    Database::iud("UPDATE `user` SET `status_Statusid` = '2' WHERE `NIC` = '".$user_nic."'");
    echo("sucess");
}else if($user_data["status_Statusid"] == 2){
    Database::iud("UPDATE `user` SET `status_Statusid` = '1' WHERE `NIC` = '".$user_nic."'");
    echo("sucess");
}

?>