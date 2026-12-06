<?php
session_start();
include "connection.php";

$Tno = $_GET["NUTid"];

if (isset($_SESSION["a"])) {
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>User Added Task List || LMS Dashboard</title>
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

                <?php
                $User_rs = Database::search("SELECT * FROM `user` WHERE `TNo` = '" . $Tno . "'");
                $User_data = $User_rs->fetch_assoc();
                ?>

                <!-- Header -->
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">👤 <?php echo $User_data["F_Name"] . " " . $User_data["L_Name"]; ?> Task List</h5>
                </div>

                <?php
                // Fetch all tasks for this user
                $UAtask_rs = Database::search("SELECT * FROM `add_user_tasks`
                    INNER JOIN `user` ON `add_user_tasks`.`User_TNo` = `user`.`TNo`
                    WHERE `user`.`TNo` = '" . $Tno . "'");

                $UAtask_num = $UAtask_rs->num_rows;
                ?>

                <!-- Body -->
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead class="table-dark">
                                <tr>
                                    <th>#</th>
                                    <th>Task</th>
                                    <th>Added Date</th>
                                    <th>Complete Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if ($UAtask_num == 0) {
                                    echo "<tr><td colspan='5' class='text-danger fw-bold text-center'>Can't find Tasks for this User.</td></tr>";
                                } else {
                                    $i = 1;
                                    while ($task = $UAtask_rs->fetch_assoc()) {
                                        // Check if task is completed by looking up in task_add_new_complete
                                        $complete_rs = Database::search("SELECT * FROM `task_add_new_complete`
                                            WHERE `add_user_tasks_AUid` = '" . $task["AUid"] . "'");
                                        $complete_data = $complete_rs->fetch_assoc();
                                ?>
                                        <tr>
                                            <td><?php echo $i; ?></td>
                                            <td><?php echo $task["name"]; ?></td>
                                            <td><?php echo $task["added_date"]; ?></td>
                                            <td>
                                                <?php
                                                if (!empty($complete_data)) {
                                                    echo $complete_data["date_complete"];
                                                } else {
                                                    echo "-";
                                                }
                                                ?>
                                            </td>
                                            <td>
                                                <?php
                                                if (!empty($complete_data)) {
                                                     ?>
                                                    <span class="badge bg-success">Complete</span>
                                                <?php
                                                } else {
                                                     ?>
                                                    <span class="badge bg-danger">Not Complete</span>
                                                <?php
                                                }
                                                ?>
                                            </td>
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
                        <button class="btn btn-warning text-light" onclick="window.print();">🖨️ Print</button>
                        <a href="UserOwnTasks.php" class="btn btn-secondary">⬅ Back</a>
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
