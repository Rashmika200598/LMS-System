<?php
include "connection.php";

$Taskid = $_GET["Uid"];

$Task_rs = Database::search("SELECT * FROM `tasks` WHERE `Tid` = '".$Taskid."'");
$Task_data = $Task_rs->fetch_assoc();

if($Task_data["status_Statusid"] == 1){
    Database::iud("UPDATE `tasks` SET `status_Statusid` = '2' WHERE `Tid` = '".$Taskid."'");
    echo("sucess");
}else if($Task_data["status_Statusid"] == 2){
    Database::iud("UPDATE `tasks` SET `status_Statusid` = '1' WHERE `Tid` = '".$Taskid."'");
    echo("sucess");
}

?>