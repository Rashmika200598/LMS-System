<?php
include "header.php";
include "connection.php";

if (isset($_SESSION["u"])) {
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>LMS | Task Hub</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="icon" href="Resources/logo.png" />

    <style>
        :root {
            --accent-color: #6366f1;
            --glass-bg: rgba(255, 255, 255, 0.05);
            --glass-border: rgba(255, 255, 255, 0.1);
        }

        [data-bs-theme="light"] {
            --glass-bg: rgba(0, 0, 0, 0.02);
            --glass-border: rgba(0, 0, 0, 0.08);
            --accent-color: #4338ca;
        }

        body {
            background: radial-gradient(circle at top right, #1e1b4b, #0f172a);
            background-attachment: fixed;
            min-height: 100vh;
        }

        [data-bs-theme="light"] body {
            background: radial-gradient(circle at top right, #eef2ff, #f8fafc);
        }

        /* 💎 Liquid Glass Cards */
        .glass-card {
            background: var(--glass-bg);
            backdrop-filter: blur(15px) saturate(160%);
            -webkit-backdrop-filter: blur(15px) saturate(160%);
            border: 1px solid var(--glass-border);
            border-radius: 24px;
            padding: 25px;
            height: 100%;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        /* 🎨 Task Item Styling */
        .task-item {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid var(--glass-border);
            border-radius: 15px;
            padding: 12px 18px;
            margin-bottom: 12px;
            transition: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .task-item:hover {
            transform: translateX(8px);
            background: rgba(99, 102, 241, 0.1);
            border-color: var(--accent-color);
        }

        /* ⚡ Search Bar Customization */
        .glass-input {
            background: var(--glass-bg) !important;
            border: 1px solid var(--glass-border) !important;
            border-radius: 12px 0 0 12px !important;
            color: inherit !important;
            backdrop-filter: blur(5px);
        }

        .glass-btn {
            background: var(--accent-color) !important;
            border: none !important;
            border-radius: 0 12px 12px 0 !important;
            padding: 10px 25px !important;
            transition: 0.3s;
        }

        .glass-btn:hover {
            filter: brightness(1.2);
            box-shadow: 0 0 15px rgba(99, 102, 241, 0.4);
        }

        /* ✅ Status Styles */
        .done {
            text-decoration: line-through;
            opacity: 0.6;
        }

        .form-check-input:checked {
            background-color: #10b981;
            border-color: #10b981;
        }

        .date-sub {
            font-size: 0.75rem;
            font-weight: 500;
            opacity: 0.7;
        }
    </style>
</head>

<body>

    <div class="container py-5">
        <div class="row justify-content-center" id="serchresult">
            
            <div class="col-12 col-lg-10 mb-5">
                <div class="glass-card text-center">
                    <h3 class="fw-bold mb-4 opacity-75">TASK OVERVIEW</h3>
                    <div class="input-group mb-4 mx-auto" style="max-width: 600px;">
                        <input type="text" class="form-control glass-input fw-bold px-4" placeholder="Find a specific task..." id="search1" />
                        <button class="btn btn-primary glass-btn fw-bold" onclick="serchTasks();">
                            <i class="bi bi-search me-2"></i>Search
                        </button>
                    </div>
                    <div>
                        <a href="My_taskList.php" class="btn btn-outline-info rounded-pill px-4 fw-bold shadow-sm">
                            <i class="bi bi-plus-circle-fill me-2"></i>Create Personal Task
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-lg-5 mb-4">
                <div class="glass-card">
                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-primary rounded-circle p-2 me-3 shadow-sm">
                            <i class="bi bi-list-task text-white fs-5"></i>
                        </div>
                        <h4 class="fw-bold mb-0 text-primary">To Do Today</h4>
                    </div>

                    <div class="task-container">
                        <?php
                        $task_rs = Database::search("SELECT * FROM `tasks` WHERE `year_Yearid` = '" . $_SESSION["u"]["year_Yearid"] . "' AND `Tid` NOT IN (SELECT `tasks_Tid` FROM `usertask` WHERE `User_TNo` = '" . $_SESSION["u"]["TNo"] . "')");
                        $task_num = $task_rs->num_rows;

                        if($task_num == 0) echo "<p class='text-center opacity-50 py-4'>No pending tasks!</p>";

                        for ($x = 0; $x < $task_num; $x++) {
                            $task_data = $task_rs->fetch_assoc();
                        ?>
                            <a href="Task.php?taskId=<?php echo $task_data['Tid']; ?>" class="text-decoration-none text-reset">
                                <div class="task-item d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center gap-3">
                                        <input type="checkbox" class="form-check-input shadow-none" disabled />
                                        <div>
                                            <span class="fw-bold d-block"><?php echo $task_data["Name"]; ?></span>
                                            <span class="date-sub text-danger"><i class="bi bi-calendar-event me-1"></i>Due: <?php echo $task_data["End Date"]; ?></span>
                                        </div>
                                    </div>
                                    <i class="bi bi-chevron-right opacity-25"></i>
                                </div>
                            </a>
                        <?php } ?>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-lg-5 mb-4">
                <div class="glass-card">
                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-success rounded-circle p-2 me-3 shadow-sm">
                            <i class="bi bi-check2-all text-white fs-5"></i>
                        </div>
                        <h4 class="fw-bold mb-0 text-success">Finished</h4>
                    </div>

                    <div class="task-container">
                        <?php
                        $Do_tasks_rs = Database::search("SELECT * FROM `usertask` INNER JOIN `tasks` ON `usertask`.`tasks_Tid`=`tasks`.`Tid` WHERE `User_TNo` = '" . $_SESSION["u"]["TNo"] . "' ");
                        $Do_task_num = $Do_tasks_rs->num_rows;

                        if($Do_task_num == 0) echo "<p class='text-center opacity-50 py-4'>Start completing tasks!</p>";

                        for ($x = 0; $x < $Do_task_num; $x++) {
                            $Do_tasks_data = $Do_tasks_rs->fetch_assoc();
                        ?>
                            <div class="task-item d-flex align-items-center justify-content-between opacity-75">
                                <div class="d-flex align-items-center gap-3">
                                    <input type="checkbox" class="form-check-input shadow-none" checked disabled />
                                    <div>
                                        <span class="fw-bold d-block done"><?php echo $Do_tasks_data["Name"]; ?></span>
                                        <span class="date-sub text-success"><i class="bi bi-clock-history me-1"></i>Completed: <?php echo $Do_tasks_data["date_complete"]; ?></span>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <?php include "footer.php"; ?>
    <script src="js/script.js"></script>
</body>

</html>
<?php
} else {
    echo "<div class='container mt-5 text-center'><div class='glass-card d-inline-block px-5 py-4'><h4 class='text-danger fw-bold mb-0'><i class='bi bi-shield-lock-fill me-2'></i>Please Login First</h4></div></div>";
}
?>