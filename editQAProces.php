<?php
include "connection.php";

$QAid          = $_POST["QAid"];
$Question      = $_POST["q1"];
$CorrectAnswer = $_POST["ac"];
$Answer1       = $_POST["a1"];
$Answer2       = $_POST["a2"];
$Answer3       = $_POST["a3"];
$Answer4       = $_POST["a4"];

if (!empty($QAid)) {
    // Get existing record
    $QA_rs   = Database::search("SELECT * FROM `answer_has_questions` WHERE `id` = '" . $QAid . "'");
    $QA_data = $QA_rs->fetch_assoc();

    $updates = [];

    // Update Question if provided
    if (!empty($Question)) {
        $questionId = $QA_data["Questions_id"];
        // Use the actual column name in your DB (currently 'quetion')
        Database::iud("UPDATE `questions` SET `quetion` = '" . $Question . "' WHERE `Qid` = '" . $questionId . "'");
    }

    // Update Correct Answer if provided
    if (!empty($CorrectAnswer)) {
        $answerId = $QA_data["answer_Aid"];
        Database::iud("UPDATE `answer` SET `answer` = '" . $CorrectAnswer . "' WHERE `Aid` = '" . $answerId . "'");
    }

    // Collect option updates dynamically
    if (!empty($Answer1)) {
        $updates[] = "`option1` = '" . $Answer1 . "'";
    }
    if (!empty($Answer2)) {
        $updates[] = "`option2` = '" . $Answer2 . "'";
    }
    if (!empty($Answer3)) {
        $updates[] = "`option3` = '" . $Answer3 . "'";
    }
    if (!empty($Answer4)) {
        $updates[] = "`option4` = '" . $Answer4 . "'";
    }

    // Apply option updates if any
    if (!empty($updates)) {
        $query = "UPDATE `answer_has_questions` SET " . implode(", ", $updates) . " WHERE `id` = '" . $QAid . "'";
        Database::iud($query);
    }

    if (!empty($Question) || !empty($CorrectAnswer) || !empty($updates)) {
        echo "success";
    } else {
        echo "Required at least one field to edit";
    }
} else {
    echo "Oops Something Went Wrong!";
}
?>
