<?php
include "connection.php";
session_start();

$Text_add = $_GET["add"];

if(empty($Text_add)){
    echo("Please Enter You want to add Tasks");
}else{
    // Time date
        $d = new DateTime();
        $tz = new DateTimeZone("Asia/Colombo");
        $d->setTimezone($tz);
        $date = $d->format("Y-m-d H:i:s");
    
        Database::iud("INSERT INTO `add_user_tasks`(`name`,`added_date`,`User_TNo`) VALUES('".$Text_add."','".$date."','".$_SESSION["u"]["TNo"]."')");
        echo("success");
}
?>