<?php

include "connection.php";

$RecodingId      = $_POST["RID"];
$Title   = $_POST["t"];
$RecodingURL    = $_POST["RU"];  
$year = $_POST["y"];
$RecodingDate = $_POST["RD"];



if (!empty($RecodingId)) {

    // Collect updates dynamically
    $updates = [];
   
    if (!empty($Title)) {
        $updates[] = "`title` = '" . $Title . "'";
    }

    if (!empty($RecodingURL)) {
        $updates[] = "`recodingUrl` = '" . $RecodingURL . "'";
    }

    if (!empty($year)) {
        $updates[] = "`year_Yearid` = '" . $year . "'";
    }

    if (!empty($RecodingDate)) {
        $updates[] = "`date` = '" . $RecodingDate . "'";
    }
    
    if (!empty($updates)) {
        $query = "UPDATE `recoding` SET " . implode(", ", $updates) . " WHERE `idrecoding` = '" . $RecodingId . "'";
        Database::iud($query);
        echo ("success");
    } else {
        echo ("Required at least one field to edit");
    }
} else {
    echo ("Oops Something Went Wrong!");
}
