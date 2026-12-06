<?php
include "connection.php";
session_start();

$userName = $_POST["e"];
$password = $_POST["p"];
$rememberMe = isset($_POST["r"]) ? $_POST["r"] : false;


if (empty($userName)) {
    echo ("Please Enter Your UserName..");
} else if (empty($password)) {
    echo ("Please Enter Your Pasword..");
} else {
    $rs = Database::search("SELECT * FROM `user` WHERE `TNo`='" . $userName . "' ");

    if ($rs && $rs->num_rows > 0) {
        $rs_data = $rs->fetch_assoc();

        if (password_verify($password, $rs_data["Password"])) {
            $user_status = $rs_data["status_Statusid"];

            if ($user_status == 1) {                
                $_SESSION["u"] = $rs_data;
                if ($rememberMe == "true") {
                    setcookie("userName", $userName, time() + (60 * 60 * 24 * 365));
                    setcookie("password", $password, time() + (60 * 60 * 24 * 365));
                } else {
                    setcookie("userName", "", -1);
                    setcookie("password", "", -1);
                }
                echo ("success");
            } else if ($user_status == 2) {
                echo ("Your Account is Not Activated Please Call Admin To Activated Account!");
            }
        } else {
            echo ("Invalid UserName or Password");
        }
    }
}
