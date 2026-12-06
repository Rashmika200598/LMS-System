<?php
session_start();
if (isset($_SESSION["a"])) {
?>
    <!DOCTYPE html>
    <html lang="en" data-bs-theme="dark">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width,initial-scale=1.0">
        <title>Tasks Management || LMS Dashboard</title>
        <link href="css/bootstrap.css" rel="stylesheet">
        <link rel="icon" href="Resources/logo.png" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
        <style>
            :root {
                /* 🎨 Eye-catching Accents */
                --accent-color: #f97316;
                --accent-gradient: linear-gradient(135deg, #f97316, #d946ef);
                
                /* 💎 Liquid Glass Variables */
                --sidebar-bg: rgba(15, 23, 42, 0.7);
                --glass-bg: rgba(255, 255, 255, 0.03);
                --glass-border: rgba(255, 255, 255, 0.1);
                --sidebar-width: 280px;
                --text-main: #f8fafc;
            }

            [data-bs-theme="light"] {
                --sidebar-bg: rgba(255, 255, 255, 0.8);
                --glass-bg: rgba(255, 255, 255, 0.4);
                --glass-border: rgba(0, 0, 0, 0.08);
                --text-main: #1e293b;
            }

            body {
                font-family: 'Inter', system-ui, -apple-system, sans-serif;
                background-color: var(--bs-body-bg);
                color: var(--text-main);
                transition: all 0.3s ease;
                min-height: 100vh;
                overflow: hidden; /* Prevent double scrollbars */
            }

            /* --- Sidebar Styling --- */
            .sidebar {
                width: var(--sidebar-width);
                height: 100vh;
                position: fixed;
                left: 0; top: 0;
                background: var(--sidebar-bg);
                backdrop-filter: blur(20px) saturate(180%);
                -webkit-backdrop-filter: blur(20px) saturate(180%);
                border-right: 1px solid var(--glass-border);
                display: flex;
                flex-direction: column;
                z-index: 1000;
            }

            .nav-wrapper {
                flex-grow: 1;
                overflow-y: auto;
                padding: 1rem;
            }

            .sidebar a {
                text-decoration: none;
                color: var(--text-main);
                padding: 12px 18px;
                display: flex;
                align-items: center;
                border-radius: 12px;
                margin-bottom: 5px;
                transition: 0.3s;
                font-size: 0.95rem;
            }

            .sidebar a:hover {
                background: rgba(249, 115, 22, 0.1);
                color: var(--accent-color);
            }

            .sidebar a.active {
                background: var(--accent-gradient);
                color: white !important;
                box-shadow: 0 8px 15px rgba(249, 115, 22, 0.3);
            }

            /* --- Main Content Section (Scrollable) --- */
            .main-content {
                margin-left: var(--sidebar-width);
                height: 100vh;
                overflow-y: auto; /* 📜 Scrollable */
                padding: 40px;
                scrollbar-width: thin;
            }

            .glass-card {
                background: var(--glass-bg);
                backdrop-filter: blur(15px);
                -webkit-backdrop-filter: blur(15px);
                border: 1px solid var(--glass-border);
                border-radius: 24px;
                padding: 30px;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            }

            .page-title {
                font-weight: 800;
                background: var(--accent-gradient);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
            }

            /* Glass Table Styling */
            .table {
                color: var(--text-main);
                border-collapse: separate;
                border-spacing: 0 10px;
            }

            .table thead th {
                background: rgba(0, 0, 0, 0.1);
                border: none;
                text-transform: uppercase;
                font-size: 0.75rem;
                letter-spacing: 1px;
                padding: 15px;
            }

            .table tbody tr {
                background: rgba(255, 255, 255, 0.02);
                transition: 0.2s;
            }

            .table tbody tr td {
                border-top: 1px solid var(--glass-border);
                border-bottom: 1px solid var(--glass-border);
                padding: 15px;
            }

            .table tbody tr td:first-child { border-left: 1px solid var(--glass-border); border-radius: 15px 0 0 15px; }
            .table tbody tr td:last-child { border-right: 1px solid var(--glass-border); border-radius: 0 15px 15px 0; }

            .table tbody tr:hover {
                background: rgba(249, 115, 22, 0.05);
                transform: translateY(-2px);
            }

            /* Glass Inputs */
            .glass-input {
                background: var(--glass-bg) !important;
                border: 1px solid var(--glass-border) !important;
                color: var(--text-main) !important;
                border-radius: 12px;
                backdrop-filter: blur(5px);
            }

            .btn-accent {
                background: var(--accent-gradient);
                border: none;
                color: white !important;
                font-weight: 600;
                border-radius: 12px;
                transition: 0.3s;
            }

            .btn-accent:hover {
                box-shadow: 0 5px 15px rgba(249, 115, 22, 0.4);
                transform: translateY(-2px);
            }

            .badge-active { background: #10b981; color: white; }
            .badge-inactive { background: #ef4444; color: white; }

            /* Scrollbar style */
            ::-webkit-scrollbar { width: 6px; }
            ::-webkit-scrollbar-thumb { background: var(--glass-border); border-radius: 10px; }
        </style>
    </head>

    <body>
        <?php include "sidebar.php"; ?>
        
        <div class="main-content">
            
            <div class="col-12 d-none mb-3" id="editdiv">
                <div class="alert alert-danger glass-card border-0" id="editmsg"></div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-5">
                <div>
                    <h2 class="page-title mb-0">⚒️ Tasks Management</h2>
                    <p class="text-muted small mb-0">Monitor and publish curriculum tasks</p>
                </div>
                
                <div class="mx-3 flex-grow-1 d-flex justify-content-center">
                    <div class="input-group" style="max-width: 450px;">
                        <span class="input-group-text glass-input border-end-0"><i class="bi bi-search"></i></span>
                        <input type="text" class="form-control glass-input border-start-0" placeholder="Search tasks or units..." id="searchTask" oninput="searchTasks();">
                    </div>
                </div>

                <button class="btn glass-input px-4" onclick="printUserMangeResult();">
                    <i class="bi bi-printer me-2"></i>Print
                </button>
            </div>

            <?php
            include "connection.php";
            $Tasks_rs = Database::search("SELECT * FROM `tasks` 
            INNER JOIN `year` ON `tasks`.`year_Yearid` = `year`.`Yearid`
            INNER JOIN `sub_unit` ON `tasks`.`sub_unit_SubUnitid` = `sub_unit`.`SubUnitid` ORDER BY `tasks`.`Tid` DESC ");
            $Tasks_num = $Tasks_rs->num_rows;
            ?>

            <div class="glass-card shadow-lg" id="viewArea">
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Task Name</th>
                                <th>Unit</th>
                                <th>Year</th>
                                <th>Published</th>
                                <th>Deadline</th>
                                <th>Status</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="tb">
                            <?php
                            $i = 1;
                            for ($x = 0; $x < $Tasks_num; $x++) {
                                $TaskData = $Tasks_rs->fetch_assoc();
                            ?>
                                <tr>
                                    <td class="fw-bold opacity-50"><?php echo str_pad($i, 2, "0", STR_PAD_LEFT); ?></td>
                                    <td class="fw-semibold"><?php echo $TaskData["Name"]; ?></td>
                                    <td><span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-3 py-2"><?php echo $TaskData["name"]; ?></span></td>
                                    <td><?php echo $TaskData["year"]; ?></td>
                                    <td><small><?php echo $TaskData["Date_pulish"]; ?></small></td>
                                    <td><small class="text-accent fw-bold"><?php echo $TaskData["End Date"]; ?></small></td>
                                    <td onclick="Tstatus(<?php echo $TaskData['Tid']; ?>);" style="cursor: pointer;">
                                        <?php if ($TaskData["status_Statusid"] == 1) { ?>
                                            <span class="badge badge-active px-3 py-2 rounded-pill"><i class="bi bi-check-circle-fill me-1"></i> Active</span>
                                        <?php } else { ?>
                                            <span class="badge badge-inactive px-3 py-2 rounded-pill"><i class="bi bi-x-circle-fill me-1"></i> Inactive</span>
                                        <?php } ?>
                                    </td>
                                    <td class="text-end">
                                        <button class="btn btn-sm btn-accent px-3 py-2" onclick="window.location='editTasks.php?Tid=<?php echo $TaskData['Tid']; ?>'">
                                            <i class="bi bi-pencil-square me-1"></i> Edit
                                        </button>
                                    </td>
                                </tr>
                            <?php
                                $i++;
                            }
                            ?>
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    <button class="btn btn-accent px-4 py-2" onclick="window.location='AddsTaks.php'">
                        <i class="bi bi-plus-lg me-2"></i> Add New Task
                    </button>
                </div>
            </div>
        </div>

        <script src="js/bootstrap.bundle.js"></script>
        <script src="js/script.js"></script>
        <script>
            // 🌓 Theme Toggle Logic
            const themeBtn = document.getElementById('themeToggle');
            const themeIcon = document.getElementById('themeIcon');
            const html = document.documentElement;

            themeBtn.addEventListener('click', () => {
                const currentTheme = html.getAttribute('data-bs-theme');
                const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
                html.setAttribute('data-bs-theme', newTheme);
                localStorage.setItem('theme', newTheme);
                themeIcon.className = newTheme === 'dark' ? 'bi bi-moon-stars-fill' : 'bi bi-sun-fill';
            });

            // Load saved theme
            const savedTheme = localStorage.getItem('theme') || 'dark';
            html.setAttribute('data-bs-theme', savedTheme);
            themeIcon.className = savedTheme === 'dark' ? 'bi bi-moon-stars-fill' : 'bi bi-sun-fill';
        </script>
    </body>

    </html>
<?php
} else {
    echo "<script>window.location = 'adminLogin.php';</script>";
}
?>