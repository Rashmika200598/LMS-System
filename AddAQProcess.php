<?php
include "connection.php";

$Tid = $_POST["Tid"];
$Question = $_POST["q1"];
$CorrectAnswer = $_POST["ac"];
$Answer1 = $_POST["a1"];
$Answer2 = $_POST["a2"];
$Answer3 = $_POST["a3"];
$Answer4 = $_POST["a4"];

if (empty($Tid)) {
    echo ("Oops Something Went Wrong!!..");
} else {
    if (empty($Question) || empty($CorrectAnswer) || empty($Answer1) || empty($Answer2) || empty($Answer3) || empty($Answer4)) {
        echo ("All Filed is Required Please fill All Filed!");
    } else {
        Database::iud("INSERT `questions`(`quetion`) VALUES('" . $Question . "') ");
        $Qid = Database::$connection->insert_id;

        Database::iud("INSERT `answer`(`answer`) VALUES('" . $CorrectAnswer . "') ");
        $CAid = Database::$connection->insert_id;

        Database::iud("INSERT `answer_has_questions`(`tasks_Tid`,`answer_Aid`,`Questions_id`,`option1`,`option2`,`option3`,`option4`) VALUES('" . $Tid . "','".$CAid."','".$Qid."','".$Answer1."','".$Answer2."','".$Answer3."','".$Answer4."') ");
        echo ("success");
    }
}
 