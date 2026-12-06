<?php
session_start();
include "connection.php";

$search = $_POST["s"];

// Apply logic only if search is not empty
if (!empty($search)) {
    $query = "SELECT * FROM `tasks` WHERE `Name` LIKE '%" . $search . "%' 
              AND `year_Yearid` = '".$_SESSION["u"]["year_Yearid"]."' 
              AND `Tid` NOT IN (SELECT `tasks_Tid` FROM `usertask` WHERE `User_TNo` = '" . $_SESSION["u"]["TNo"] . "')";

    $task_rs = Database::search($query);
    $task_num = $task_rs->num_rows;
?>
    <div class="col-12 mb-4">
        <div class="glass-card p-4 text-center">
            <div class="input-group mb-3 shadow-sm">
                <input type="text" class="form-control glass-input text-center fw-bold" 
                       placeholder="Search your tasks..." id="search1" value="<?php echo htmlspecialchars($search); ?>" />
                <button class="btn btn-accent fw-bold" onclick="serchTasks();">
                    <i class="bi bi-search me-2"></i>Search
                </button>
            </div>
            <a href="My_taskList.php" class="btn btn-link text-accent fw-bold text-decoration-none">
                <i class="bi bi-plus-circle me-1"></i> Add Your Own Tasks
            </a>
        </div>
    </div>

    <div class="col-12 col-md-6 mb-4">
        <div class="glass-card p-4 h-100">
            <h4 class="text-center mb-4 text-accent fw-bold border-bottom pb-2 border-primary border-opacity-25">
                <i class="bi bi-hourglass-split me-2"></i>Tasks to Do
            </h4>
            
            <?php
            if ($task_num > 0) {
                for ($x = 0; $x < $task_num; $x++) {
                    $task_data = $task_rs->fetch_assoc();
            ?>
                <div onclick="window.location ='Task.php?taskId=<?php echo $task_data['Tid'];?>'" 
                     class="task-item-glass d-flex align-items-center justify-content-between p-3 mb-2">
                    <div class="d-flex align-items-center gap-3">
                        <input type="checkbox" class="form-check-input accent-check" disabled />
                        <div>
                            <span class="fw-bold d-block theme-text"><?php echo $task_data["Name"]; ?></span>
                            <span class="badge rounded-pill bg-danger-subtle text-danger small">
                                Due: <?php echo $task_data["End Date"]; ?>
                            </span>
                        </div>
                    </div>
                    <i class="bi bi-chevron-right text-accent"></i>
                </div>
            <?php
                }
            } else {
                echo "<div class='text-center py-4 opacity-50'><i class='bi bi-search fs-2 d-block mb-2'></i><p>No pending tasks match.</p></div>";
            }
            ?>
        </div>
    </div>

    <div class="col-12 col-md-6 mb-4">
        <div class="glass-card p-4 h-100">
            <h4 class="text-center mb-4 text-success fw-bold border-bottom pb-2 border-success border-opacity-25">
                <i class="bi bi-check2-all me-2"></i>Completed
            </h4>
            
            <?php
            $Do_tasks_rs = Database::search("SELECT * FROM `usertask` INNER JOIN `tasks` ON `usertask`.`tasks_Tid`=`tasks`.`Tid` 
                                            WHERE `User_TNo` = '" . $_SESSION["u"]["TNo"] . "' AND `Name` LIKE '%" . $search . "%'");
            $Do_task_num = $Do_tasks_rs->num_rows;

            if ($Do_task_num > 0) {
                for ($x = 0; $x < $Do_task_num; $x++) {
                    $Do_tasks_data = $Do_tasks_rs->fetch_assoc();
            ?>
                <div class="task-item-glass d-flex align-items-center p-3 mb-2 opacity-75">
                    <div class="d-flex align-items-center gap-3 w-100">
                        <input type="checkbox" class="form-check-input bg-success border-success" checked disabled />
                        <div class="flex-grow-1">
                            <span class="fw-bold d-block text-decoration-line-through theme-text"><?php echo $Do_tasks_data["Name"]; ?></span>
                            <small class="text-success fw-semibold">
                                <i class="bi bi-calendar-check me-1"></i><?php echo $Do_tasks_data["date_complete"]; ?>
                            </small>
                        </div>
                    </div>
                </div>
            <?php
                }
            } else {
                echo "<div class='text-center py-4 opacity-50'><i class='bi bi-clipboard-x fs-2 d-block mb-2'></i><p>No completed tasks found.</p></div>";
            }
            ?>
        </div>
    </div>

<?php
} else {
    echo "<div class='col-12 text-center py-5'><div class='glass-card d-inline-block px-5 py-4'>
            <i class='bi bi-search fs-1 text-accent d-block mb-3'></i>
            <h5 class='fw-bold theme-text'>Search Field Empty</h5>
            <p class='text-secondary'>Please enter a keyword to search for tasks.</p>
          </div></div>";
}
?>

<style>
/* 🎨 Accent & Theme Adaptation */
:root {
    --accent-primary: #6366f1; /* Electric Indigo */
    --glass-bg: rgba(255, 255, 255, 0.1);
    --glass-border: rgba(255, 255, 255, 0.2);
}

[data-bs-theme="dark"] .theme-text { color: #f8fafc; }
[data-bs-theme="light"] .theme-text { color: #1e293b; }

/* 💎 Liquid Glass Utility */
.glass-card {
    background: var(--glass-bg);
    backdrop-filter: blur(12px) saturate(180%);
    -webkit-backdrop-filter: blur(12px) saturate(180%);
    border: 1px solid var(--glass-border);
    border-radius: 20px;
    box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.15);
}

.task-item-glass {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid var(--glass-border);
    border-radius: 12px;
    transition: all 0.3s ease;
    cursor: pointer;
}

.task-item-glass:hover {
    transform: translateY(-3px);
    background: rgba(99, 102, 241, 0.15);
    border-color: var(--accent-primary);
}

.text-accent { color: var(--accent-primary) !important; }
.btn-accent { 
    background-color: var(--accent-primary); 
    border: none; 
    color: white;
    transition: 0.3s;
}
.btn-accent:hover {
    background-color: #4f46e5;
    box-shadow: 0 0 15px rgba(99, 102, 241, 0.4);
}

.glass-input {
    background: rgba(255, 255, 255, 0.05) !important;
    border: 1px solid var(--glass-border) !important;
    color: inherit !important;
    border-radius: 12px 0 0 12px !important;
}

.accent-check:checked {
    background-color: var(--accent-primary);
    border-color: var(--accent-primary);
}
</style>