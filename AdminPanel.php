<?php
session_start();

if (isset($_SESSION["a"])) {
?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width,initial-scale=1.0">
        <title>AdminPanel || LMS Dashboard</title>
        <link href="css/bootstrap.css" rel="stylesheet">
        <link rel="icon" href="Resources/logo.png" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
        <style>
            /* 🎨 UI Definitions & Accent Colors */
            :root {
                --accent-primary: #f97316; /* Sunset Orange */
                --accent-secondary: #8b5cf6; /* Electric Violet */
                --glass-bg: rgba(255, 255, 255, 0.03);
                --glass-border: rgba(255, 255, 255, 0.1);
                --text-main: #f8fafc;
                --body-bg: radial-gradient(circle at top left, #0f172a, #020617);
                --sidebar-width: 280px; /* Standard sidebar width */
            }

            /* 🌗 Light Theme Adaptability */
            [data-bs-theme="light"] {
                --glass-bg: rgba(255, 255, 255, 0.7);
                --glass-border: rgba(0, 0, 0, 0.05);
                --text-main: #1e293b;
                --body-bg: radial-gradient(circle at top left, #f8fafc, #e2e8f0);
            }

            body {
                background: var(--body-bg);
                background-attachment: fixed;
                min-height: 100vh;
                color: var(--text-main);
                font-family: 'Inter', system-ui, sans-serif;
                transition: background 0.4s ease;
                user-select: none;
                margin: 0;
            }

            /* 📐 Sidebar Adjustment */
            .main-content {
                margin-left: var(--sidebar-width);
                min-height: 100vh;
                transition: all 0.3s ease;
            }

            @media (max-width: 992px) {
                .main-content {
                    margin-left: 0;
                }
            }

            /* 💎 Liquid Glass Cards */
            .glass-card {
                background: var(--glass-bg);
                backdrop-filter: blur(16px) saturate(180%);
                -webkit-backdrop-filter: blur(16px) saturate(180%);
                border: 1px solid var(--glass-border);
                border-radius: 24px;
                padding: 20px;
                box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
                transition: transform 0.3s ease;
            }

            .glass-card:hover {
                transform: translateY(-5px);
                border-color: var(--accent-secondary);
            }

            /* 🎨 Metrics Styling */
            .card-metric {
                border: none;
                border-radius: 20px;
                overflow: hidden;
                position: relative;
                z-index: 1;
            }

            .card-metric::before {
                content: "";
                position: absolute;
                top: 0; left: 0; right: 0; bottom: 0;
                background: linear-gradient(135deg, rgba(255,255,255,0.1), rgba(255,255,255,0.02));
                z-index: -1;
            }

            .metric-title {
                font-size: 0.85rem;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 1px;
                opacity: 0.8;
            }

            .metric-value {
                font-weight: 800;
                font-size: 2rem;
            }

            /* 📋 List Groups */
            .list-group-item {
                background: transparent;
                border: none;
                border-bottom: 1px solid var(--glass-border);
                color: var(--text-main);
                padding: 12px 15px;
                font-size: 0.9rem;
            }

            .list-group-item:last-child { border: none; }

            .section-title {
                font-weight: 800;
                background: linear-gradient(to right, var(--accent-primary), var(--accent-secondary));
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                margin-bottom: 20px;
            }
        </style>
    </head>

    <body>
        <?php
        include "sidebar.php";
        include "connection.php";

        $user_rs = Database::search("SELECT * FROM `user` ");
        $user_num = $user_rs->num_rows;

        $subject_rs = Database::search("SELECT * FROM `subject` ");
        $subject_num = $subject_rs->num_rows;

        $stream_rs = Database::search("SELECT * FROM `stream` ");
        $stream_num = $stream_rs->num_rows;

        $year_rs = Database::search("SELECT * FROM `year` ");
        $year_num = $year_rs->num_rows;
        ?>

        <div class="main-content">
            <div class="container-fluid p-lg-5 p-4">
                <div class="row">

                    <div class="col-12 d-none" id="editdiv">
                        <div class="alert alert-danger glass-card" role="alert" id="editmsg"></div>
                    </div>

                    <div class="col-12">
                        <h2 class="section-title">LMS Dashboard Overview</h2>

                        <div class="row g-4 mb-5">
                            <div class="col-md-3">
                                <div class="glass-card card-metric border-start border-4 border-primary">
                                    <p class="metric-title text-primary">Total Users</p>
                                    <h3 class="metric-value"><?php echo $user_num; ?></h3>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="glass-card card-metric border-start border-4 border-success">
                                    <p class="metric-title text-success">Subjects</p>
                                    <h3 class="metric-value"><?php echo $subject_num; ?></h3>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="glass-card card-metric border-start border-4 border-warning">
                                    <p class="metric-title text-warning">A/L Streams</p>
                                    <h3 class="metric-value"><?php echo $stream_num; ?></h3>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="glass-card card-metric border-start border-4 border-danger">
                                    <p class="metric-title text-danger">A/L Years</p>
                                    <h3 class="metric-value"><?php echo $year_num; ?></h3>
                                </div>
                            </div>
                        </div>

                        <div class="row g-4">
                            <div class="col-lg-6">
                                <div class="glass-card h-100">
                                    <h5 class="fw-bold mb-4"><i class="bi bi-person-plus me-2 text-primary"></i>Latest Registrations</h5>
                                    <?php $user_rs1 = Database::search("SELECT * FROM `user` ORDER BY `TNo` DESC LIMIT 10"); ?>
                                    <div class="list-group">
                                        <?php
                                        while ($user_data1 = $user_rs1->fetch_assoc()) {
                                            echo "<div class='list-group-item d-flex justify-content-between align-items-center'>
                                                    <span>{$user_data1["F_Name"]} {$user_data1["L_Name"]}</span>
                                                    <small class='opacity-50'>{$user_data1["Joined_date"]}</small>
                                                  </div>";
                                        }
                                        ?>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="glass-card h-100">
                                    <h5 class="fw-bold mb-4"><i class="bi bi-check2-circle me-2 text-success"></i>Recent Tasks</h5>
                                    <?php
                                    $user_Task_rs = Database::search("SELECT * FROM `usertask`  
                                        INNER JOIN `tasks` ON `usertask`.`tasks_Tid` = `tasks`.`Tid`
                                        INNER JOIN `user` ON `usertask`.`User_TNo` = `user`.`TNo`
                                        ORDER BY `usertask`.`UTid` DESC LIMIT 8");
                                    ?>
                                    <div class="list-group">
                                        <?php
                                        while ($user_task_data = $user_Task_rs->fetch_assoc()) {
                                            echo "<div class='list-group-item'>
                                                    <div class='d-flex justify-content-between'>
                                                        <span class='fw-bold text-truncate' style='max-width: 150px;'>{$user_task_data["Name"]}</span>
                                                        <span class='badge bg-success rounded-pill'>{$user_task_data["Prograss"]}%</span>
                                                    </div>
                                                    <small class='opacity-50 text-uppercase' style='font-size: 0.7rem;'>{$user_task_data["F_Name"]} | {$user_task_data["date_complete"]}</small>
                                                  </div>";
                                        }
                                        ?>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-8">
                                <div class="glass-card">
                                    <h6 class="mb-4 fw-bold">📈 Task Progress Trend</h6>
                                    <div style="height:250px;">
                                        <canvas id="taskProgressChart"></canvas>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="glass-card">
                                    <h6 class="mb-4 fw-bold">🍩 Completion Distribution</h6>
                                    <div style="height:250px;">
                                        <canvas id="taskPieChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script src="js/bootstrap.bundle.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            // Chart.js Theme Defaults for Glass UI
            Chart.defaults.color = getComputedStyle(document.body).getPropertyValue('--text-main');
            Chart.defaults.borderColor = 'rgba(255, 255, 255, 0.1)';

            // Line Chart Logic
            <?php
            $user_Task_rs2 = Database::search("SELECT * FROM `usertask` ORDER BY `UTid` ASC");
            $dates = []; $progress = [];
            while ($row = $user_Task_rs2->fetch_assoc()) {
                $dates[] = date("M d", strtotime($row["date_complete"]));
                $progress[] = (int)$row["Prograss"];
            }
            ?>

            const ctxLine = document.getElementById('taskProgressChart');
            if (ctxLine) {
                new Chart(ctxLine, {
                    type: 'line',
                    data: {
                        labels: <?php echo json_encode($dates); ?>,
                        datasets: [{
                            label: 'Progress (%)',
                            data: <?php echo json_encode($progress); ?>,
                            borderColor: '#8b5cf6',
                            backgroundColor: 'rgba(139, 92, 246, 0.1)',
                            fill: true,
                            tension: 0.4
                        }]
                    },
                    options: { responsive: true, maintainAspectRatio: false }
                });
            }

            // Pie Chart Logic
            const ctxPie = document.getElementById('taskPieChart');
            new Chart(ctxPie, {
                type: 'doughnut',
                data: {
                    labels: ['Completed', 'In Progress', 'Not Started'],
                    datasets: [{
                        data: [
                            <?php
                            $completed = Database::search("SELECT COUNT(*) AS c FROM `usertask` WHERE `Prograss`=100")->fetch_assoc()["c"];
                            $inprogress = Database::search("SELECT COUNT(*) AS c FROM `usertask` WHERE `Prograss`>0 AND `Prograss`<100")->fetch_assoc()["c"];
                            $notstarted = Database::search("SELECT COUNT(*) AS c FROM `usertask` WHERE `Prograss`=0")->fetch_assoc()["c"];
                            echo "$completed, $inprogress, $notstarted";
                            ?>
                        ],
                        backgroundColor: ['#10b981', '#f59e0b', '#ef4444'],
                        borderWidth: 0
                    }]
                },
                options: { 
                    responsive: true, 
                    maintainAspectRatio: false,
                    plugins: { legend: { position: 'bottom' } }
                }
            });
        </script>
    </body>

    </html>
<?php
} else {
    echo "<script>window.location = 'adminLogin.php';</script>";
}
?>