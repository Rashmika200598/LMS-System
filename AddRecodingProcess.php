<?php
include "connection.php";

$YearId = $_POST["y"];
$Title = $_POST["t"];
$RecodingURL = $_POST["RU"];
$RecodingDate = $_POST["RD"];


if (empty($YearId)) {
    echo ("Oops Something Went Wrong!!..");
} else {
    if (empty($Title) || empty($RecodingURL) || empty($RecodingDate)) {
        echo ("All Filed is Required Please fill All Filed!");
    } else {       
        Database::iud("INSERT `recoding`(`title`,`recodingUrl`,`year_Yearid`,`date`,`status_Statusid`) VALUES('" . $Title . "','".$RecodingURL."','".$YearId."','".$RecodingDate."','1') ");
        echo ("success");
    }
}
 