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
        <title>Add Question And Answers || LMS Dashboard</title>
        <link href="css/bootstrap.css" rel="stylesheet">
        <link rel="icon" href="Resources/logo.png" />
    </head>

    <body>
        <div class="container mt-5">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6">
                    <div class="card shadow-sm">

                        <div class="col-12 d-none" id="editdiv">
                            <div class="alert alert-danger" role="alert" id="editmsg"></div>
                        </div>

                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">➕ Add New Add Question And Answers</h5>
                        </div>

                        <div class="card-body">

                            <div class="mb-3">
                                <label class="form-label">Question </label>
                                <input type="text" class="form-control" id="Question"
                                    placeholder="Enter Your Question Here...">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Correct Answer </label>
                                <input type="text" class="form-control" id="CAnswer"
                                    placeholder="Enter Your Correct Answer Here...">
                            </div>

                            <div class="mb-3">
                                <label class="form-label"> Answer 1 </label>
                                <input type="text" class="form-control" id="Answer1"
                                    placeholder="Enter Your Answer 1 Here...">
                            </div>

                            <div class="mb-3">
                                <label class="form-label"> Answer 2 </label>
                                <input type="text" class="form-control" id="Answer2"
                                    placeholder="Enter Your Answer 2 Here...">
                            </div>

                            <div class="mb-3">
                                <label class="form-label"> Answer 3 </label>
                                <input type="text" class="form-control" id="Answer3"
                                    placeholder="Enter Your Answer 3 Here...">
                            </div>

                            <div class="mb-3">
                                <label class="form-label"> Answer 4 </label>
                                <input type="text" class="form-control" id="Answer4"
                                    placeholder="Enter Your Answer 4 Here...">
                            </div>
                          
                            <div class="card-footer d-flex justify-content-between">
                                <button type="submit" class="btn btn-success" onclick="addQA(<?php echo $TaskId; ?>);">💾 Submit</button>
                                <a href="Question&AnswersList.php?Tid=<?php echo $TaskId; ?>" class="btn btn-secondary">⬅ Back</a>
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