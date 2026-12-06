<?php
session_start();
if (isset($_SESSION["a"])) {
    include "connection.php";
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

                <?php include "sidebar.php"; ?>

                <!-- Main Content -->
                <div class="col-md-10 p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="mb-0">👤⚒️ User Own Tasks</h4>
                        <div class="mx-3 flex-grow-1 d-flex justify-content-center">
                            <input type="text" class="form-control w-50" placeholder="Search User Tno or Name ...." id="searchTask" oninput="UATasksearchTasks();">
                        </div>
                        <button class="btn btn-dark" onclick="printUserMangeResult();">
                            <i class="bi bi-printer-fill"></i> Print
                        </button>
                    </div>

                    <?php
                    // Fetch tasks joined with user info
                    $AUTasks_rs = Database::search("SELECT * FROM `add_user_tasks` 
                INNER JOIN `user` ON `add_user_tasks`.`user_TNo` = `user`.`TNo` 
                ORDER BY `add_user_tasks`.`AUid` DESC");
                    $AUTasks_num = $AUTasks_rs->num_rows;
                    ?>

                    <!-- User Table -->
                    <div class="card shadow-sm" id="viewArea">
                        <div class="card-body">
                            <?php
                            if ($AUTasks_num == 0) {
                                echo "<p class='text-danger fw-bold text-center'>No tasks found.</p>";
                            } else {
                                // Group tasks by user
                                $users = [];
                                while ($AUTaskData = $AUTasks_rs->fetch_assoc()) {
                                    $username = $AUTaskData["F_Name"] . " " . $AUTaskData["L_Name"];
                                    if (!isset($users[$username])) {
                                        // store TNo once for linking and display
                                        $users[$username] = $AUTaskData["TNo"];
                                    }
                                }
                            ?>
                                <table class="table table-striped table-hover">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>#</th>
                                            <th>User</th>
                                            <th>TNo</th>
                                            <th>Check User Tasks</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbh">
                                        <?php
                                        $i = 1;
                                        foreach ($users as $username => $tno) {
                                        ?>
                                            <tr>
                                                <td><?php echo $i; ?></td>
                                                <td><?php echo $username; ?></td>
                                                <td><?php echo $tno; ?></td>
                                                <td>
                                                   <button class='btn btn-sm btn-info' onclick="window.location='UserAddedTaskList.php?NUTid=<?php echo $tno; ?>'">Click Here To Check Question & Answers</button> 
                                                </td>
                                            </tr>
                                        <?php                                            
                                            $i++;
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            <?php } ?>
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