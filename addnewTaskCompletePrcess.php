<?php
session_start();
include "connection.php";

$TaskId = intval($_POST["id"]);


if (isset($TaskId)) {
    $d = new DateTime();
    $tz = new DateTimeZone("Asia/Colombo");
    $d->setTimezone($tz);
    $date = $d->format("Y-m-d H:i:s");

    Database::iud("INSERT INTO `task_add_new_complete`(`User_TNo`,`date_complete`,`add_user_tasks_AUid`,`status_Statusid`) VALUES('" . $_SESSION["u"]["TNo"] . "','" . $date . "','" . $TaskId . "','1')");
    echo ("Sucessfully");
} else {
    echo ("Fail");
}
