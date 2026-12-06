<?php   include "header.php"; ?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark"> <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>LMS System || My Task List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="icon" href="Resources/logo.png" />

    <style>
        :root {
            --accent-color: #8b5cf6; /* Vivid Electric Violet */
            --glass-bg: rgba(255, 255, 255, 0.03);
            --glass-border: rgba(255, 255, 255, 0.12);
            --body-bg: radial-gradient(circle at top right, #1e1b4b, #020617);
            --text-main: #f8fafc;
        }

        [data-bs-theme="light"] {
            --accent-color: #6366f1;
            --glass-bg: rgba(255, 255, 255, 0.7);
            --glass-border: rgba(0, 0, 0, 0.08);
            --body-bg: radial-gradient(circle at top right, #f1f5f9, #cbd5e1);
            --text-main: #0f172a;
        }

        body {
            background: var(--body-bg);
            background-attachment: fixed;
            min-height: 100vh;
            color: var(--text-main);
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            transition: all 0.4s ease;
        }

        /* 💎 Liquid Glass Cards */
        .task-card-1, .task-card-2 {
            background: var(--glass-bg);
            backdrop-filter: blur(18px) saturate(160%);
            -webkit-backdrop-filter: blur(18px) saturate(160%);
            border: 1px solid var(--glass-border);
            border-radius: 24px;
            padding: 2rem;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            margin-bottom: 2rem;
        }

        /* 🎨 Custom Items */
        .task-item {
            background: rgba(139, 92, 246, 0.06);
            border: 1px solid var(--glass-border);
            border-left: 5px solid var(--accent-color);
            border-radius: 15px;
            padding: 1rem;
            margin-bottom: 1rem;
            transition: transform 0.2s cubic-bezier(0.175, 0.885, 0.32, 1.275), background 0.3s;
            cursor: pointer;
        }

        .task-item:hover {
            transform: scale(1.02);
            background: rgba(139, 92, 246, 0.12);
        }

        /* 🌗 Input & Button Styling */
        .form-control {
            background: rgba(0, 0, 0, 0.1) !important;
            border: 1px solid var(--glass-border) !important;
            color: var(--text-main) !important;
            border-radius: 12px;
            padding: 0.75rem;
        }

        .btn-primary {
            background: var(--accent-color) !important;
            border: none !important;
            border-radius: 12px;
            padding: 0.75rem 1.5rem;
            font-weight: 700;
            box-shadow: 0 4px 15px rgba(139, 92, 246, 0.4);
        }

        .btn-primary:hover {
            filter: brightness(1.1);
            transform: translateY(-2px);
        }

        .done {
            text-decoration: line-through;
            opacity: 0.5;
            color: #10b981 !important; /* Success Green */
        }

        .modal-content {
            background: var(--glass-bg);
            backdrop-filter: blur(25px);
            border: 1px solid var(--glass-border);
            border-radius: 25px;
        }

        .text-primary { color: var(--accent-color) !important; }
    </style>
</head>

<body>

    <div class="col-12 d-none" id="editdiv">
        <div class="alert alert-danger mx-4 mt-3" role="alert" id="editmsg"></div>
    </div>

    <?php
    include "connection.php";  

    if (isset($_SESSION["u"])) {
    ?>

        <div class="container py-5">
            <div class="row">
                <div class="col-12 text-center" id="serchresult1">
                    
                    <div class="task-card-1" >
                        <div class="input-group mb-3 w-75 mx-auto">
                            <input type="text" class="form-control text-center fw-bold" placeholder="🔍 Search your tasks..." id="search1" />
                            <button class="btn btn-primary" onclick="SearchOwnTask();">Search Task</button>
                        </div>
                        <div class="text-center">
                            <a href="tasklist.php" class="btn btn-outline-danger btn-sm rounded-pill px-4">Back to Main Task List</a>
                        </div>
                    </div>

                    <div class="row justify-content-center gap-4">
                        <div class="task-card-2 col-12 col-md-5">
                            <h4 class="mb-4 text-primary fw-bold">Active Tasks</h4>

                            <div class="input-group mb-4">
                                <input type="text" class="form-control fw-bold" placeholder="What's next? Add it here.." id="Text1" />
                                <button class="btn btn-primary" onclick="AddYourTasks();">Add</button>
                            </div>

                            <div class="task-list-scroll">
                            <?php
                            $task_rs = Database::search("SELECT * FROM `add_user_tasks` WHERE `User_TNo` = '" . $_SESSION["u"]["TNo"] . "' AND `AUid` NOT IN (SELECT `add_user_tasks_AUid` FROM `task_add_new_complete` WHERE `User_TNo` = '" . $_SESSION["u"]["TNo"] . "')");
                            $task_num = $task_rs->num_rows;

                            if ($task_num == 0) {
                                echo "<p class='opacity-50 mt-4'>No pending tasks. Relax!</p>";
                            } else {
                                for ($x = 0; $x < $task_num; $x++) {
                                    $task_data = $task_rs->fetch_assoc();
                            ?>
                                    <div class="task-item" data-bs-toggle="modal" data-bs-target="#confirmModal" data-id="<?php echo $task_data['AUid']; ?>">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div class="d-flex align-items-center gap-3">
                                                <input type="checkbox" class="form-check-input m-0" disabled />
                                                <span class="fw-bold fs-5"> <?php echo $task_data["name"]; ?></span>
                                            </div>
                                            <span class="badge rounded-pill bg-danger-subtle text-danger p-2 px-3" style="font-size: 0.7rem;">
                                                <?php echo $task_data["added_date"]; ?>
                                            </span>
                                        </div>
                                    </div>
                            <?php
                                }
                            }
                            ?>
                            </div>
                        </div>

                        <div class="task-card-2 col-12 col-md-5">
                            <h4 class="mb-4 text-success fw-bold">Completed</h4>

                            <div class="task-list-scroll">
                            <?php
                            $Do_tasks_rs = Database::search("SELECT * FROM `task_add_new_complete` INNER JOIN `add_user_tasks` ON `task_add_new_complete`.`add_user_tasks_AUid`=`add_user_tasks`.`AUid` WHERE `task_add_new_complete`.`User_TNo` = '" . $_SESSION["u"]["TNo"] . "' ");
                            $Do_task_num = $Do_tasks_rs->num_rows;

                            if ($Do_task_num > 0) {
                                for ($x = 0; $x < $Do_task_num; $x++) {
                                    $Do_tasks_data = $Do_tasks_rs->fetch_assoc();
                            ?>
                                    <div class="task-item border-success border-opacity-25 opacity-75">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div class="d-flex align-items-center gap-3">
                                                <i class="bi bi-check-circle-fill text-success fs-5"></i>
                                                <span class="fw-bold done text-start"><?php echo $Do_tasks_data["name"]; ?></span>
                                            </div>
                                            <small class="opacity-50 fst-italic"><?php echo $Do_tasks_data["date_complete"]; ?></small>
                                        </div>
                                    </div>
                            <?php
                                }
                            } else {
                                echo "<p class='opacity-50 mt-4'>Keep working to see tasks here.</p>";
                            }
                            ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="confirmModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content text-center border-0">
                    <div class="modal-header border-0 pb-0">
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="d-none" id="editdiv1">
                            <div class="alert alert-danger" role="alert" id="editmsg1"></div>
                        </div>
                        <i class="bi bi-patch-check text-primary display-4 mb-3"></i>
                        <h4 class="fw-bold">Finish Task?</h4>
                        <p class="opacity-75">Are you sure you want to mark this task as completed?</p>
                    </div>
                    <div class="modal-footer border-0 justify-content-center pb-4">
                        <button type="button" class="btn btn-secondary px-4 rounded-pill" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-primary px-5 rounded-pill" id="confirmYes">Confirm Complete</button>
                    </div>
                </div>
            </div>
        </div>

    <?php
    } else {
        echo ("<div class='vh-100 d-flex align-items-center justify-content-center'>
                <div class='task-card-1'>
                    <h3 class='text-danger fw-bold'>Please Login First</h3>
                    <p>Redirecting to login...</p>
                </div>
              </div>");
    }
    include "footer.php";
    ?>

    <script>
        let currentId = null;
        var confirmModal = document.getElementById('confirmModal');
        
        confirmModal.addEventListener('show.bs.modal', function(event) {
            var button = event.relatedTarget;
            currentId = button.getAttribute('data-id');
        });

        document.getElementById("confirmYes").addEventListener("click", function() {
            fetch("addnewTaskCompletePrcess.php", {
                    method: "POST",
                    headers: { "Content-Type": "application/x-www-form-urlencoded" },
                    body: "id=" + currentId
                })
                .then(response => response.text())
                .then(data => {
                    if (data == "Sucessfully") {
                        document.getElementById("editmsg1").innerHTML = "✅ Task Completed Successfully!";
                        document.getElementById("editmsg1").className = "alert alert-success text-center fw-bold";
                        document.getElementById("editdiv1").className = "d-block";

                        setTimeout(() => { window.location.reload(); }, 1500);
                    } else {
                        document.getElementById("editmsg1").innerHTML = "Error: " + data;
                        document.getElementById("editmsg1").className = "alert alert-danger text-center";
                        document.getElementById("editdiv1").className = "d-block";
                    }
                });
        });
    </script>
    <script src="js/script.js"></script>    
</body>
</html>