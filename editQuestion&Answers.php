<?php
session_start();
include "connection.php";

$Tid = $_GET["Tid"];
$QAid = $_GET["QAid"];

if (isset($_SESSION["a"])) {
?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width,initial-scale=1.0">
        <title>Edit Question & Answers || LMS Dashboard</title>
        <link href="css/bootstrap.css" rel="stylesheet">
        <link rel="icon" href="Resources/logo.png" />
    </head>

    <body>
        <div class="container mt-5">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6">
                    <div class="card shadow-sm">

                        <div class="col-12 d-none" id="editsubdiv">
                            <div class="alert alert-danger" role="alert" id="editsub"></div>
                        </div>

                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">✏️ Question & Answers Details</h5>
                        </div>

                        <div class="card-body">

                            <?php

                            $QA_rs = Database::search("SELECT * FROM `answer_has_questions`
                            INNER JOIN `answer` ON `answer_has_questions`.`answer_Aid` = `answer`.`Aid`  
                            INNER JOIN `questions` ON `answer_has_questions`.`Questions_id` = `questions`.`Qid`  
                            WHERE `answer_has_questions`.`id` ='" . $QAid . "'");

                            $QA_data = $QA_rs->fetch_assoc();

                            ?>

                            <div class="mb-3">
                                <label class="form-label">Question </label>
                                <input type="text" class="form-control" id="Question"
                                    placeholder="<?php echo $QA_data["quetion"]; ?>">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Correct Answer </label>
                                <input type="text" class="form-control" id="CAnswer"
                                    placeholder="<?php echo $QA_data["answer"]; ?>">
                            </div>

                            <div class="mb-3">
                                <label class="form-label"> Answer 1 </label>
                                <input type="text" class="form-control" id="Answer1"
                                    placeholder="<?php echo $QA_data["option1"]; ?>">
                            </div>

                            <div class="mb-3">
                                <label class="form-label"> Answer 2 </label>
                                <input type="text" class="form-control" id="Answer2"
                                    placeholder="<?php echo $QA_data["option2"]; ?>">
                            </div>

                            <div class="mb-3">
                                <label class="form-label"> Answer 3 </label>
                                <input type="text" class="form-control" id="Answer3"
                                    placeholder="<?php echo $QA_data["option3"]; ?>">
                            </div>

                            <div class="mb-3">
                                <label class="form-label"> Answer 4 </label>
                                <input type="text" class="form-control" id="Answer4"
                                    placeholder="<?php echo $QA_data["option4"]; ?>">
                            </div>

                            <div class="card-footer d-flex justify-content-between">
                                <button type="submit" class="btn btn-success" onclick="EditQA('<?php echo $QAid; ?>','<?php echo $Tid; ?>');">💾 Save Changes</button>
                                <a href="Question&AnswersList.php?Tid=<?php echo $Tid; ?>" class="btn btn-secondary">⬅ Back</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script src="js/bootstrap.bundle.js"></script>
        <script src="js/script.js"></script>
    </body>

    </html>
<?php
} else {
?>
    <script>
        window.location = "adminLogin.php";
    </script>
<?php
}
?>