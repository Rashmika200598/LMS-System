<?php
include "connection.php";

$OTP_Code = $_GET["OTpcode"];

Database::iud("UPDATE `otpcode` SET `OTP` = '".$OTP_Code."' , `status_Statusid` = '1' ");

echo("sucess");
?>