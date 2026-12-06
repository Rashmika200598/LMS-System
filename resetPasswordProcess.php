<?php
include "connection.php";

$email = $_POST["email"];
$action = $_POST["action"];

if ($action == "verify") {
    $code = $_POST["code"];

    if (empty($code)) {
        echo "Verification code is Required!";
    } else {
        $result = Database::search("SELECT `TNo` FROM `user` WHERE `email` ='" . $email . "' ");

        if (!$result && $result->num_rows == 0) {
            echo "User not Found!";
        } else {
            $user = $result->fetch_assoc();

            $codeResult = Database::search(
                "SELECT `token_hash`,`expiry` FROM `password_rset_token` WHERE `user_TNo`= '" . $user["TNo"] . "' ORDER BY `created_at` DESC LIMIT 1"
            );

            if (!$codeResult || $codeResult->num_rows == 0) {
                echo "No Code Requested.";
            } else {
                $codeRecord = $codeResult->fetch_assoc();
                $expiry = strtotime($codeRecord["expiry"]);
                $now = time();

                if ($now > $expiry) {
                    echo "Code expired";
                } else if (password_verify($code, $codeRecord["token_hash"])) {
                    echo "success";
                } else {
                    echo "Invalid Code";
                }
            }
        }
    }
} else if ($action == "reset") {
    $password = $_POST["password"];
    $cpassword = $_POST["cpassword"];

    if (empty($password)) {
        echo "Please Enter the Password";
    } else if ($password != $cpassword) {
        echo "Password Do not Match";
    } else if (strlen($password) < 4) {
        echo "Password  must be 4+ Characters.";
    } else {
        $result = Database::search("SELECT `TNo` FROM `user` WHERE `email` ='" . $email . "' ");

        if ($result || $result->num_rows > 0) {
            $user = $result->fetch_assoc();

            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            Database::iud(
                "UPDATE `user` SET `Password` = '" . $passwordHash . "' WHERE `TNo` = '" . $user["TNo"] . "' "
            );

            Database::iud("DELETE FROM  `password_rset_token` WHERE `user_TNo` = '" . $user["TNo"] . "' ");
            echo "success";
        } else {
            echo "User Not Found!";
        }
    }
} else {
    echo "Invalid action";
}
