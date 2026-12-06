<?php

include "connection.php";

$unitid      = $_POST["subunitid"];
$UName   = $_POST["unit"];
$subject    = $_POST["subject"];  


if (!empty($unitid)) {

    // Collect updates dynamically
    $updates = [];
   
    if (!empty($UName)) {
        $updates[] = "`name` = '" . $UName . "'";
    }
    if (!empty($subject)) {
        $updates[] = "`subject_Subjectid` = '" . $subject . "'";
    }
    
    if (!empty($updates)) {
        $query = "UPDATE `sub_unit` SET " . implode(", ", $updates) . " WHERE `SubUnitid` = '" . $unitid . "'";
        Database::iud($query);
        echo ("success");
    } else {
        echo ("Required at least one field to edit");
    }
} else {
    echo ("Oops Something Went Wrong!");
}
