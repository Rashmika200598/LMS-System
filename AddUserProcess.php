<?php
include "connection.php";

$UserName = $_POST["un"];
$FirstName = $_POST["Fn"];
$LastName = $_POST["Ln"];
$Nic = $_POST["nic"];
$Year = $_POST["year"];
$Password = $_POST["pasword"];
$mobile = $_POST["m"];
$gender = $_POST["g"];
$email = $_POST["e"];

if (empty($UserName) || empty($FirstName) || empty($LastName) || empty($Nic) || $Year == 0 || empty($Password) || empty($mobile) || $gender == 0 || empty($email)) {
    echo ("All Filed is Required Please fill All Filed!");
} else if (strlen($mobile) != 10) {
    echo ("Mobile Number Must Contain 10 Digits");
} else if (!preg_match("/07[0,1,2,4,5,6,7,8]{1}[0-9]{7}/", $mobile)) {
    echo ("Invalid Mobile Number");
} else if (strlen($Nic) != 12) {
    echo ("NIC Number Must Contain 12 Digits");
} else if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo ("Invalide Email...");
} else {

 $passwordHash = password_hash($Password, PASSWORD_DEFAULT);

    $d = new DateTime();
    $tz = new DateTimeZone("Asia/Colombo");
    $d->setTimezone($tz);
    $date = $d->format("Y-m-d H:i:s");

    Database::iud("INSERT INTO `user`(`TNo`,`F_Name`,`L_Name`,`year_Yearid`,`NIC`,`Password`,`Mobile`,`Joined_date`,`gender_Gid`,`status_Statusid`,`email`) VALUES('" . $UserName . "','" . $FirstName . "','" . $LastName . "','" . $Year . "','" . $Nic . "','" . $passwordHash . "','" . $mobile . "','" . $date . "','" . $gender . "','1','".$email."') ");
    echo ("success");
}
