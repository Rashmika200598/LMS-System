<?php

include "connection.php";
require "email/email.php";

$email = $_POST["email"];

if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "Invalid email";
} else {

    $result = Database::search("SELECT `TNo`,`F_Name`,`L_Name` FROM `user` WHERE `email` ='" . $email . "' ");

    
    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();

        $userName = $user["F_Name"]." ".$user["L_Name"];

        // Delete Old Records
        Database::iud("DELETE FROM `password_rset_token` WHERE `user_TNo` = '" . $user["TNo"] . "'");

        $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $codeHash = password_hash($code, PASSWORD_DEFAULT);
        $expiry = date("Y-m-d H:i:s", time() + 600); //Expire in 10 mins

        Database::iud("INSERT INTO `password_rset_token`(`user_TNo`,`token_hash`,`expiry`) VALUES ('".$user["TNo"]."','".$codeHash."','".$expiry."')");

        EmailHelper::sendResetCode($email, $userName, $code);
        echo "success";
    } else {
        echo "No User found!";
    }
}
