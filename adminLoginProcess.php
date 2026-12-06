<?php
session_start();
include "connection.php";

$Aemail = $_POST["Ae"];
$Apassword = $_POST["Ap"];
$rememberMe = $_POST["r"];

if (empty($Aemail)) {
    echo ("Please Enter Admin Email");
} else if (empty($Apassword)) {
    echo ("Please Enter Admin Password");
} else {
    $Al_rs = Database::search("SELECT * FROM `admin` WHERE `email` = '" . $Aemail . "' AND `password` = '" . $Apassword . "' ");
    $Al_num = $Al_rs->num_rows;

    if ($Al_num == 0) {
        echo ("Can't Find Admin Account Please Check Email Or Password");
    } else {
        $d = $Al_rs->fetch_assoc();
        $_SESSION["a"] = $d;
         echo ("sucess");

        // Check Remember Me box
        if ($rememberMe == "true") {
            setcookie("AdminEmail", $Aemail, time() + (60 * 60 * 24 * 365));
            setcookie("password", $Apassword, time() + (60 * 60 * 24 * 365));
        } else {
            setcookie("AdminEmail", "", -1);
            setcookie("password", "", -1);
        }        
    }
}
