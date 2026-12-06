<?php
session_start();
include "connection.php";

$usernic = $_GET["nic"];

if (isset($_SESSION["a"])) {
?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <title>User Complete Task List || LMS Dashboard</title>
        <link href="css/bootstrap.css" rel="stylesheet">
        <link rel="icon" href="Resources/logo.png" />
    </head>

    <body>
        <div class="container mt-5">
            <div class="row justify-content-center">
                <div class="col-md-9 col-lg-12">
                    <div class="card shadow-sm">

                        <div class="col-12 d-none" id="editdiv">
                            <div class="alert alert-danger" role="alert" id="editmsg"></div>
                        </div>

                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0"> 📃 User Complete Tasks Details</h5>
                        </div>

                        <div class="card-body">

                            <table class="table table-bordered table-striped mt-4">
                                <thead class="table-dark">
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Task Name</th>
                                        <th>Date Complete</th>
                                        <th>Progress</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $userTask_rs = Database::search("SELECT * FROM `usertask` 
                                    INNER JOIN `user` ON `usertask`.`user_TNo` = `user`.`TNo` 
                                    INNER JOIN `tasks` ON `usertask`.`tasks_Tid` = `tasks`.`Tid` WHERE `user`.`NIC` ='" . $usernic . "' ORDER BY `usertask`.`UTid` DESC ");
                                    $userTaskNum = $userTask_rs->num_rows;
                                    ?>
                                    <?php
                                    $i = 1;

                                    for ($x = 0; $x < $userTaskNum; $x++) {
                                        $userTask_data = $userTask_rs->fetch_assoc();
                                    ?>
                                        <tr>
                                            <td><?php echo $i; ?></td>
                                            <td><?php echo $userTask_data["F_Name"] . " " . $userTask_data["L_Name"]; ?></td>
                                            <td><?php echo $userTask_data["Name"]; ?></td>
                                            <td><?php echo $userTask_data["date_complete"] ?></td>
                                            <td><?php echo $userTask_data["Prograss"] ?>%</td>
                                            <td onclick="UserTaskstatus(<?php echo $userTask_data['UTid']; ?>);">
                                                <?php
                                                if ($userTask_data["Usstatus_Statusid"] == 1) {
                                                ?>
                                                    <span class="badge bg-success">Active</span>
                                                <?php
                                                } else if ($userTask_data["Usstatus_Statusid"] == 2) {
                                                ?>
                                                    <span class="badge bg-danger">Inactive</span>
                                                <?php
                                                }
                                                ?>

                                            </td>
                                        </tr>
                                    <?php
                                        $i++;
                                    }
                                    ?>
                                </tbody>
                            </table>

                            <div class="d-flex justify-content-between">
                                <button type="submit" class="btn btn-success" onclick="window.print()"> 🖨️ Print</button>
                                <a href="TaskProgress.php" class="btn btn-secondary">⬅ Back</a>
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