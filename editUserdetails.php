<?php
include "connection.php";

$nic      = $_POST["nic"];
$Fname    = $_POST["fn"];
$Lname    = $_POST["ln"];
$email = $_POST["e"];
$mobile   = $_POST["m"];
$gender   = $_POST["g"];

if (!empty($nic)) {

    // Collect updates dynamically
    $updates = [];
   
    if (!empty($Fname)) {
        $updates[] = "`F_Name` = '" . $Fname . "'";
    }
    if (!empty($Lname)) {
        $updates[] = "`L_Name` = '" . $Lname . "'";
    }
    if (!empty($email)) {
        $updates[] = "`email` = '" . $email . "'";
    }
    if (!empty($mobile)) {
        $updates[] = "`Mobile` = '" . $mobile . "'";
    }
    if (!empty($gender)) {
        $updates[] = "`gender_Gid` = '" . $gender . "'";
    }

    if (!empty($updates)) {
        $query = "UPDATE `user` SET " . implode(", ", $updates) . " WHERE `NIC` = '" . $nic . "'";
        Database::iud($query);
        echo ("success");
    } else {
        echo ("Required at least one field to edit");
    }
} else {
    echo ("Oops Something Went Wrong!");
}
