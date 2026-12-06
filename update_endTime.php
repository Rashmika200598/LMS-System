<?php
session_start();
include "connection.php";

if (isset($_POST["durationId"])) {
    $durationId = intval($_POST["durationId"]);
    Database::iud("UPDATE `watch_time_duration` 
                   SET `time_end` = NOW() 
                   WHERE `idwatch_time_duration` = '" . $durationId . "'");
    echo "updated";
}
