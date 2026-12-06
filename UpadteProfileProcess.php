<?php
include "connection.php";
session_start();

$User_Tno = $_SESSION["u"]["TNo"];
$Fname = $_POST["F"];
$Lname = $_POST["L"];
$Mobile = $_POST["M"];
$Pname = $_POST["PN"];
$Pmobile = $_POST["PM"];
$Ptype = $_POST["PT"];

if (empty($Fname)) {
    echo ("Please Enter First Name..");
} else if (empty($Lname)) {
    echo ("Please Enter Your Last Name..");
} else if (empty($Mobile)) {
    echo ("Please Enter Mobile Number..");
} else if (strlen($Mobile) != 10) {
    echo ("Mobile Number Must Contain 10 Digits");
} else if (!preg_match("/07[0,1,2,4,5,6,7,8]{1}[0-9]{7}/", $Mobile)) {
    echo ("Invalid Mobile Number");
} else if (empty($Pname)) {
    echo ("Please Enter Parent Name..");
} else if (empty($Pmobile)) {
    echo ("Please ENter Parent Mobile Number..");
} else if (strlen($Pmobile) != 10) {
    echo ("Parent Mobile Number Must Contain 10 Digits");
} else if (!preg_match("/07[0,1,2,4,5,6,7,8]{1}[0-9]{7}/", $Pmobile)) {
    echo ("Invalid Parent Mobile Number");
} else if ($Ptype == 0) {
    echo ("Please Select Your Parent type..");
} else {
    // Check User
    $User_rs = Database::search("SELECT * FROM `user` WHERE `TNo` = '" . $User_Tno . "' ");
    $user_num = $User_rs->num_rows;

    if ($user_num == 1) {

        Database::iud(q: "UPDATE `user` SET `F_Name` = '" . $Fname . "',`L_Name` = '" . $Lname . "',`Mobile` = '" . $Mobile . "' WHERE `TNo`='" . $User_Tno . "' ");

        //  Check parent
        $Parent_rs = Database::search("SELECT * FROM `parent` WHERE `user_TNo` = '" . $User_Tno . "' ");

        if ($Parent_rs->num_rows == 1) {            
            Database::iud("UPDATE `parent` SET `PName` = '" . $Pname . "', `PMobile` = '" . $Pmobile . "',  `parent_type_Parentid` = '" . $Ptype . "'  WHERE `user_TNo` = '" . $User_Tno . "' ");
        } else {
            Database::iud("INSERT INTO `parent`(`user_TNo`,`PName`,`PMobile`,`parent_type_Parentid`) VALUES('" . $User_Tno . "','" . $Pname . "','" . $Pmobile . "','" . $Ptype . "') ");
        }

        // Image Uploading
        if (sizeof($_FILES) == 1) {

            $image = $_FILES["img"];
            $image_Extenction = $image["type"];

            $allow_Extention = array("image/jpeg", "image/png", "image/svg+xml");

            if (in_array($image_Extenction, $allow_Extention)) {

                $new_image_extension;

                if ($image_Extenction == "image/jpeg") {
                    $new_image_extension = ".jpeg";
                } else if ($image_Extenction == "image/png") {
                    $new_image_extension = ".png";
                } else if ($image_Extenction == "image/svg+xml") {
                    $new_image_extension = ".svg";
                }

                $file_name = "Resources//profile_images//" . $Fname . "_" . uniqid() . $new_image_extension;
                move_uploaded_file($image["tmp_name"], $file_name);

                // Check Have and image
                $profile_img_rs = Database::search("SELECT * FROM  `profile_img`  WHERE `user_TNo` = '" . $User_Tno . "'");

                if ($profile_img_rs->num_rows == 1) {
                    // Then Update Profile Image
                    Database::iud("UPDATE `profile_img` SET `path` = '" . $file_name . "' WHERE `user_TNo` = '" . $User_Tno . "'");
                    echo ("Updated");
                } else {
                    // Then insert Profile Image
                    Database::iud("INSERT INTO `profile_img`(`path`,`user_TNo`) VALUES('" . $file_name . "','" . $User_Tno . "')");
                    echo ("Saved");
                }
            }
        } else if (sizeof($_FILES) == 0) {
            echo ("You Have Not Selected Profile Image");
        } else {
            echo ("You Must Select Only One Image");
        }
    } else {
        echo ("Invalid User..");
    }
}
