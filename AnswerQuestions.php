<?php
session_start();
if (isset($_SESSION["a"])) {
?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width,initial-scale=1.0">
        <title>Answer and Questions For Unit || LMS Dashboard</title>
        <link href="css/bootstrap.css" rel="stylesheet">
        <link href="css/AdminPanel.css" rel="stylesheet">
        <link rel="icon" href="Resources/logo.png" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">
    </head>

    <body>
        <div class="container-fluid">
            <div class="row">

                <div class="col-12 d-none" id="editdiv">
                    <div class="alert alert-danger" role="alert" id="editmsg"></div>
                </div>

                <?php
                include "sidebar.php";
                include "connection.php";
                ?>

                <!-- Main Content -->
                <div class="col-md-10 p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="mb-0">❓Answer and Questions For Unit</h4>
                        <div class="mx-3 flex-grow-1 d-flex justify-content-center">
                            <input type="text" class="form-control w-50" placeholder="Search Tasks Name...." id="searchTask" oninput="QAsearchTasks();">
                        </div>
                        <button class="btn btn-dark" onclick="printUserMangeResult();">
                            <i class="bi bi-printer-fill"></i> Print
                        </button>
                    </div>

                    <?php
                    $Tasks_rs = Database::search("SELECT * FROM `tasks` ORDER BY `tasks`.`Tid` ASC");
                    $Tasks_num = $Tasks_rs->num_rows;
                    ?>

                    <!-- User Table -->
                    <div class="card shadow-sm" id="viewArea">
                        <div class="card-body">
                            <table class="table table-striped table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>#</th>
                                        <th>Task</th>
                                        <th>Questions and Answers</th>
                                    </tr>
                                </thead>
                                <tbody id="tbh">
                                    <?php
                                    $i = 1;
                                    for ($x = 0; $x < $Tasks_num; $x++) {
                                        $TaskData = $Tasks_rs->fetch_assoc();
                                    ?>
                                        <tr>
                                            <td><?php echo $i; ?></td>
                                            <td><?php echo $TaskData["Name"]; ?></td>                                            
                                                <td>
                                                <button class="btn btn-sm btn-info" onclick="window.location='Question&AnswersList.php?Tid=<?php echo $TaskData['Tid']; ?>'">Click Here To Check Question & Answers</button>
                                                </td>
                                        </tr>
                                    <?php
                                        $i++;
                                    }
                                    ?>
                                </tbody>
                            </table>                            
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