<?php
include "connection.php";

$OTid = $_GET["OTidd"];

$OTP_rs = Database::search("SELECT * FROM `otpcode` WHERE `idOTPCode` = '".$OTid."'");
$OTP_data = $OTP_rs->fetch_assoc();

if($OTP_data["status_Statusid"] == 1){
    Database::iud("UPDATE `otpcode` SET `status_Statusid` = '2' WHERE `idOTPCode` = '".$OTid."'");
    echo("sucess");
}else if($OTP_data["status_Statusid"] == 2){
    Database::iud("UPDATE `otpcode` SET `status_Statusid` = '1' WHERE `idOTPCode` = '".$OTid."'");
    echo("sucess");
}

?>