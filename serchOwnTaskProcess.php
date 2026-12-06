<?php
include "connection.php";
session_start();


$search = $_GET["search"];

$query = "SELECT * FROM `add_user_tasks`";

if (!empty($search)) {
    $query .= " WHERE `name` LIKE '%" . $search . "%' AND `User_TNo` = '" . $_SESSION["u"]["TNo"] . "' AND `AUid` NOT IN (SELECT `add_user_tasks_AUid` FROM `task_add_new_complete` WHERE `User_TNo` = '" . $_SESSION["u"]["TNo"] . "') ";

    $task_rs = Database::search($query);
    $task_num = $task_rs->num_rows;

?>
   <style>
    /* 🎨 UI Definitions & Accent Colors */
    :root {
        --accent-color: #8b5cf6; /* Electric Violet */
        --glass-bg: rgba(255, 255, 255, 0.05);
        --glass-border: rgba(255, 255, 255, 0.1);
        --text-color: #ffffff;
    }

    /* 🌗 Light Theme Adaptability */
    [data-bs-theme="light"] {
        --glass-bg: rgba(255, 255, 255, 0.6);
        --glass-border: rgba(0, 0, 0, 0.08);
        --text-color: #1f2937;
    }

    /* 💎 Liquid Glass Cards */
    .task-card-1, .task-card-2 {
        background: var(--glass-bg);
        backdrop-filter: blur(15px) saturate(180%);
        -webkit-backdrop-filter: blur(15px) saturate(180%);
        border: 1px solid var(--glass-border);
        border-radius: 20px;
        padding: 25px;
        margin-bottom: 20px;
        box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.1);
        color: var(--text-color);
    }

    /* ✨ Task Item Styling */
    .task-item {
        background: rgba(139, 92, 246, 0.05);
        border: 1px solid var(--glass-border);
        border-left: 4px solid var(--accent-color);
        border-radius: 12px;
        padding: 12px;
        margin-bottom: 12px;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .task-item:hover {
        transform: translateX(8px);
        background: rgba(139, 92, 246, 0.12);
    }

    .task-text { color: var(--text-color); }
    .text-primary { color: var(--accent-color) !important; }

    /* 🔘 Buttons & Inputs */
    .btn-primary {
        background-color: var(--accent-color) !important;
        border: none !important;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(139, 92, 246, 0.3);
    }

    .form-control {
        background: rgba(0, 0, 0, 0.05) !important;
        border: 1px solid var(--glass-border) !important;
        color: var(--text-color) !important;
        border-radius: 10px;
    }

    .done {
        opacity: 0.6;
        text-decoration: line-through;
        color: #10b981 !important; /* Success Green */
    }
</style>

<div class="row g-4 justify-content-center">
    <div class="col-12">
        <div class="task-card-1">
            <div class="input-group mb-3 shadow-sm">
                <input type="text" class="form-control text-center fw-bold" placeholder="Search your tasks..." id="search1" />
                <button class="btn btn-primary fw-bold" onclick="SearchOwnTask();">
                    <i class="bi bi-search me-2"></i>Search Task
                </button>
            </div>
            <div class="text-center">
                <a href="tasklist.php" class="btn btn-outline-danger btn-sm rounded-pill px-4">Back to Main List</a>
            </div>
        </div>
    </div>

    <div class="task-card-2 col-12 col-md-5 mx-md-2">
        <h4 class="text-center mb-4 text-primary fw-bold">Active Tasks</h4>

        <div class="input-group mb-4 shadow-sm">
            <input type="text" class="form-control fw-bold" placeholder="Add a new task..." id="Text1" />
            <button class="btn btn-primary fw-bold" onclick="AddYourTasks();">Add</button>
        </div>

        <?php
        if($task_num != 0){
            for ($x = 0; $x < $task_num; $x++) {
                $task_data = $task_rs->fetch_assoc();
        ?>
            <div class="task-item" data-bs-toggle="modal" data-bs-target="#confirmModal" data-id="<?php echo $task_data['AUid']; ?>">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-3">
                        <input type="checkbox" class="form-check-input" style="border-color: var(--accent-color);" disabled />
                        <span class="task-text fw-bold"> <?php echo $task_data["name"]; ?></span>
                    </div>
                    <span class="badge bg-danger-subtle text-danger rounded-pill" style="font-size: 0.7rem;">
                        <?php echo $task_data["added_date"]; ?>
                    </span>
                </div>
            </div>
        <?php
            }
        } else {
            echo "<div class='text-center py-4 opacity-50'><p class='fw-bold'>No tasks found for your search.</p></div>"; 
        }
        ?>
    </div>

    <div class="task-card-2 col-12 col-md-5 mx-md-2">
        <h4 class="text-center mb-4 text-success fw-bold">Completed Tasks</h4>

        <?php
        $Do_tasks_rs = Database::search("SELECT * FROM `task_add_new_complete` INNER JOIN `add_user_tasks` ON `task_add_new_complete`.`add_user_tasks_AUid`=`add_user_tasks`.`AUid` WHERE `name` LIKE '%".$search."%' AND `task_add_new_complete`.`User_TNo` = '" . $_SESSION["u"]["TNo"] . "'");
        $Do_task_num = $Do_tasks_rs->num_rows;

        if($Do_task_num == 0){
             echo "<div class='text-center py-4 opacity-50'><p class='fw-bold'>No history found.</p></div>"; 
        } else {
            for ($x = 0; $x < $Do_task_num; $x++) {
                $Do_tasks_data = $Do_tasks_rs->fetch_assoc();
        ?>
            <div class="task-item border-success border-opacity-25">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-3">
                        <i class="bi bi-check-circle-fill text-success fs-5"></i>
                        <span class="task-text fw-bold done"><?php echo $Do_tasks_data["name"]; ?></span>
                    </div>
                    <small class="opacity-50 text-end" style="font-size: 0.7rem;">
                        Done: <?php echo $Do_tasks_data["date_complete"]; ?>
                    </small>
                </div>
            </div>
        <?php
            }
        }
        ?>
    </div>
</div>

<?php
} else {
    echo "<p class='text-danger fw-bold'>Search Field Empty Please Reflesh And Enter You Want to Search.</p>";
}


?>