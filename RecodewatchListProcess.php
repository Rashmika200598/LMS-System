<?php
session_start();
include "connection.php";

$RecodId = $_GET["Recodid"];

// Insert log
Database::iud("INSERT INTO `watch_log`(`user_TNo`,`recoding_idrecoding`,`time`) 
VALUES('".$_SESSION["u"]["TNo"]."','".$RecodId."',NOW())");

// Get the last inserted ID
$lastId = Database::$connection->insert_id; // adjust if your Database class uses another method

// Return it as plain text or JSON
echo $lastId;
?>