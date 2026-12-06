<?php
include "connection.php";

$Task_name = $_POST["tn"];
$unit = $_POST["u"];
$year = $_POST["y"];
$Deaddate = $_POST["dd"];
$Deadtime = $_POST["dt"];


if (empty($Task_name) || $unit == 0 || $year == 0 || empty($Deaddate) || empty($Deadtime)) {
    echo ("All Filed is Required!");
} else {
    // Time date
    $d = new DateTime();
    $tz = new DateTimeZone("Asia/Colombo");
    $d->setTimezone($tz);
    $date = $d->format("Y-m-d H:i:s");

    Database::iud("INSERT INTO `tasks`(`Name`,`sub_unit_SubUnitid`,`year_Yearid`,`Date_pulish`,`End Date`,`Endtime`,`status_Statusid`) 
    VALUES('".$Task_name."','".$unit."','".$year."','".$date."','".$Deaddate."','".$Deadtime."','1')");
    echo("success");

}
