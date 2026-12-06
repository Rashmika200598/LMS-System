<?php

include "connection.php";

$Subjid      = $_POST["subid"];
$Subject   = $_POST["Sub"];
$Stream    = $_POST["Stream"];

if (!empty($Subjid)) {

    // Collect updates dynamically
    $updates = [];
   
    if (!empty($Subject)) {
        $updates[] = "`Name` = '" . $Subject . "'";
    }
    if (!empty($Stream)) {
        $updates[] = "`stream_Sid` = '" . $Stream . "'";
    }
    
    if (!empty($updates)) {
        $query = "UPDATE `subject` SET " . implode(", ", $updates) . " WHERE `Subjectid` = '" . $Subjid . "'";
        Database::iud($query);
        echo ("success");
    } else {
        echo ("Required at least one field to edit");
    }
} else {
    echo ("Oops Something Went Wrong!");
}
