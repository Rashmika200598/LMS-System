<?php
include "connection.php";

$subject = $_GET["sub"];
$Unit = $_GET["unit"];

if(empty($Unit) || $subject == 0){
    echo("Please Enter Subject And Select Stream");
}else{
    Database::iud("INSERT `sub_unit`(`name`,`subject_Subjectid`) VALUES('".$Unit."','".$subject."') ");
    echo("success");
}

?>