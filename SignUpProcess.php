<?php
include "connection.php";

$year = $_POST["y"];
$UserName = $_POST["U"];
$Fname = $_POST["F"];
$Lname = $_POST["l"];
$Password = $_POST["p"];
$cpassword = $_POST["cp"];
$mobile = $_POST["m"];
$email = $_POST["e"];
$gender = $_POST["g"];
$nic = $_POST["n"];


if ($year == 0) {
    echo ("Please Select Your A/L Exam Year..");
} else if (empty($UserName)) {
    echo ("Please Enter UserName...");
} else if (empty($Fname)) {
    echo ("Please Enter First Name..");
} else if (empty($Lname)) {
    echo ("Please Enter Last Name..");
} else if (empty($Password)) {
    echo ("Please Enter Password..");
} else if ($Password != $cpassword) {
    echo ("Conform Password Are not Same..");
} else if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo ("Invalide Email...");
} else if (empty($mobile)) {
    echo ("Please Enter Mobile Number..");
} else if (strlen($mobile) != 10) {
    echo ("Mobile Number Must Contain 10 Digits");
} else if (!preg_match("/07[0,1,2,4,5,6,7,8]{1}[0-9]{7}/", $mobile)) {
    echo ("Invalid Mobile Number");
} else if ($gender == 0) {
    echo ("Please Select Your Gender..");
} else if (empty($nic)) {
    echo ("Please Enter Nic..");
} else if (strlen($nic) != 12) {
    echo ("NIC Number Must Contain 12 Digits (Valid New ID Only)");
} else {
    // DB

    $Details_rs = Database::search("SELECT * FROM `user` WHERE `TNo` = '" . $UserName . "' ");
    $Details_num = $Details_rs->num_rows;

    $passwordHash = password_hash($Password, PASSWORD_DEFAULT);

    if ($Details_num > 0) {
        echo ("User Alreday Exists, Use Another UserName.");
    } else {
        // Time date
        $d = new DateTime();
        $tz = new DateTimeZone("Asia/Colombo");
        $d->setTimezone($tz);
        $date = $d->format("Y-m-d H:i:s");

        Database::iud("INSERT INTO `user`
        (`TNo`,`F_Name`,`L_Name`,`year_Yearid`,`NIC`,`Password`,`Mobile`,`Joined_date`,`gender_Gid`,`status_Statusid`,`email`) 
        VALUES('" . $UserName . "','" . $Fname . "','" . $Lname . "','" . $year . "','" . $nic . "','" . $passwordHash . "','" . $mobile . "','" . $date . "','" . $gender . "','2','".$email."')");

        echo ("sucess");
    }
}
