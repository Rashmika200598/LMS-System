<?php

include "connection.php";

$Tid     = $_POST["Tid"];
$Tname   = $_POST["Tn"];
$unit    = $_POST["u"];
$year    = $_POST["y"];
$Dead_Date    = $_POST["Dd"];
$Dead_Time    = $_POST["Dt"];

if (!empty($Tid)) {

    // Collect updates dynamically
    $updates = [];

    if (!empty($Tname)) {
        $updates[] = "`Name` = '" . $Tname . "'";
    }
    if (!empty($unit)) {
        $updates[] = "`sub_unit_SubUnitid` = '" . $unit . "'";
    }

    if (!empty($year)) {
        $updates[] = "`year_Yearid` = '" . $year . "'";
    }

    if (!empty($Dead_Date)) {
        $updates[] = "`End Date` = '" . $Dead_Date . "'";
    }

    if (!empty($Dead_Time)) {
        $updates[] = "`Endtime` = '" . $Dead_Time . "'";
    }

    if (!empty($updates)) {
        $query = "UPDATE `tasks` SET " . implode(", ", $updates) . " WHERE `Tid` = '" . $Tid . "'";
        Database::iud($query);
        echo ("success");
    } else {
        echo ("Required at least one field to edit");
    }
} else {
    echo ("Oops Something Went Wrong!");
}
