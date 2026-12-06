<?php
include "connection.php";

$UserTaskid = $_GET["Tid"];

$Task_rs = Database::search("SELECT * FROM `usertask` WHERE `UTid` = '".$UserTaskid."'");
$Task_data = $Task_rs->fetch_assoc();

if($Task_data["Usstatus_Statusid"] == 1){
    Database::iud("UPDATE `usertask` SET `Usstatus_Statusid` = '2' WHERE `UTid` = '".$UserTaskid."'");
    echo("sucess");
}else if($Task_data["Usstatus_Statusid"] == 2){
    Database::iud("UPDATE `usertask` SET `Usstatus_Statusid` = '1' WHERE `UTid` = '".$UserTaskid."'");
    echo("sucess");
}

?>