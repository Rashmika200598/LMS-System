<?php
session_start();
include "connection.php";

$TaskId = $_GET["Tid"];

if (isset($_SESSION["a"])) {
?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width,initial-scale=1.0">
        <title>Question And Answer || LMS Dashboard</title>
        <link href="css/bootstrap.css" rel="stylesheet">
        <link rel="icon" href="Resources/logo.png" />
    </head>

    <body>
        <div class="container mt-5">
            <div class="row justify-content-center">
                <div class="col-md-12">
                    <div class="card shadow-sm">

                        <!-- Error Message -->
                        <div class="col-12 d-none" id="editdiv">
                            <div class="alert alert-danger" role="alert" id="editmsg"></div>
                        </div>

                        <!-- Header -->
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">🤔 Question And Answer Details</h5>
                        </div>

                        <?php
                        // Fetch Task
                        $Task_rs = Database::search("SELECT * FROM `tasks` WHERE `Tid` = '" . $TaskId . "'");
                        $Task_data = $Task_rs->fetch_assoc();

                        // Fetch Questions & Answers
                        $QA_rs = Database::search("SELECT * FROM `answer_has_questions`
                            INNER JOIN `answer` ON `answer_has_questions`.`answer_Aid` = `answer`.`Aid`  
                            INNER JOIN `questions` ON `answer_has_questions`.`Questions_id` = `questions`.`Qid`  
                            WHERE `answer_has_questions`.`tasks_Tid` ='" . $TaskId . "' ORDER BY `answer_has_questions`.`id` ASC ");
                        $QANum = $QA_rs->num_rows;
                        ?>

                        <!-- Body -->
                        <div class="card-body">
                            <!-- Task Name -->
                            <div class="mb-3">
                                <span class="fw-bold fs-5 text-danger"><?php echo $Task_data["Name"]; ?></span>
                                <span class="fw-bold fs-6">: Question And Answers</span>
                            </div>

                            <!-- Full Table -->
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>#</th>
                                            <th>Question</th>
                                            <th>Correct Answer</th>
                                            <th>Answer 1</th>
                                            <th>Answer 2</th>
                                            <th>Answer 3</th>
                                            <th>Answer 4</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if ($QANum == 0) {
                                            echo "<p class='text-danger fw-bold text-center'>Can't find Questions And answers Plz Click ➕ and Add.</p>";
                                        } else {
                                            $i = 1;
                                            for ($x = 0; $x < $QANum; $x++) {
                                                $QA_data = $QA_rs->fetch_assoc()
                                        ?>
                                                <tr>
                                                    <td><?php echo $i; ?></td>
                                                    <td><?php echo $QA_data["quetion"]; ?></td>
                                                    <td><?php echo $QA_data["answer"]; ?></td>
                                                    <td><?php echo $QA_data["option1"]; ?></td>
                                                    <td><?php echo $QA_data["option2"]; ?></td>
                                                    <td><?php echo $QA_data["option3"]; ?></td>
                                                    <td><?php echo $QA_data["option4"]; ?></td>
                                                    <td><button class="btn btn-sm btn-warning" onclick="window.location='editQuestion&Answers.php?QAid=<?php echo $QA_data['id']; ?>&Tid=<?php echo $TaskId; ?>'">Edit</button></td>
                                                </tr>
                                        <?php
                                                $i++;
                                            }
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>

                            <!-- Buttons -->
                            <div class="d-flex justify-content-between mt-3">
                                <button type="button" class="btn btn-info text-light" onclick="window.location='addQA.php?Tid=<?php echo $TaskId; ?>'">➕ Add</button>
                                <button class="btn btn-warning text-light" onclick="window.print();">🖨️ Print</button>
                                <a href="AnswerQuestions.php" class="btn btn-secondary">⬅ Back</a>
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