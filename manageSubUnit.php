<?php
session_start();
if (isset($_SESSION["a"])) {
?>
    <!DOCTYPE html>
    <html lang="en" data-bs-theme="dark">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width,initial-scale=1.0">
        <title>Sub Units Management || LMS Dashboard</title>
        <link href="css/bootstrap.css" rel="stylesheet">
        <link rel="icon" href="Resources/logo.png" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
        <style>
            :root {
                --accent-color: #f97316;
                --accent-gradient: linear-gradient(135deg, #f97316, #d946ef);
                --sidebar-width: 280px;
                --glass-bg: rgba(15, 23, 42, 0.7);
                --glass-border: rgba(255, 255, 255, 0.1);
                --card-glass: rgba(255, 255, 255, 0.03);
            }

            [data-bs-theme="light"] {
                --sidebar-bg: rgba(248, 250, 252, 0.8);
                --glass-border: rgba(0, 0, 0, 0.08);
                --card-glass: rgba(255, 255, 255, 0.6);
                --bs-body-bg: #f1f5f9;
            }

            body {
                font-family: 'Inter', system-ui, -apple-system, sans-serif;
                background-color: var(--bs-body-bg);
                transition: all 0.3s ease;
                min-height: 100vh;
                overflow: hidden;
                /* Main window fixed, sections scroll */
            }

            /* --- Sidebar Styling --- */
            .sidebar {
                width: var(--sidebar-width);
                height: 100vh;
                position: fixed;
                left: 0;
                top: 0;
                background: var(--glass-bg);
                backdrop-filter: blur(25px) saturate(180%);
                -webkit-backdrop-filter: blur(25px) saturate(180%);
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
                color: var(--bs-body-color);
                padding: 12px 18px;
                display: flex;
                align-items: center;
                border-radius: 12px;
                margin-bottom: 6px;
                font-weight: 500;
                transition: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            }

            .sidebar a:hover {
                background: rgba(249, 115, 22, 0.1);
                color: var(--accent-color);
                transform: translateX(4px);
            }

            .sidebar a.active {
                background: var(--accent-gradient);
                color: white !important;
                box-shadow: 0 10px 20px rgba(249, 115, 22, 0.3);
            }

            /* --- Main Content Section --- */
            .main-content {
                margin-left: var(--sidebar-width);
                height: 100vh;
                overflow-y: auto;
                /* 📜 Scrollable content area */
                padding: 2.5rem;
                scrollbar-width: thin;
            }

            .glass-panel {
                background: var(--card-glass);
                backdrop-filter: blur(15px);
                -webkit-backdrop-filter: blur(15px);
                border: 1px solid var(--glass-border);
                border-radius: 24px;
                padding: 30px;
                box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            }

            .page-title {
                font-weight: 800;
                background: var(--accent-gradient);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                letter-spacing: -0.5px;
            }

            /* 💎 Liquid Glass Input */
            .glass-input {
                background: var(--card-glass) !important;
                border: 1px solid var(--glass-border) !important;
                color: var(--bs-body-color) !important;
                border-radius: 12px;
                backdrop-filter: blur(10px);
                padding: 12px 20px;
            }

            /* 🌗 Table Styling */
            .table-container {
                border-radius: 16px;
                overflow: hidden;
                border: 1px solid var(--glass-border);
            }

            .table {
                margin-bottom: 0;
                color: var(--bs-body-color);
            }

            .table thead th {
                background: rgba(0, 0, 0, 0.15);
                border: none;
                text-transform: uppercase;
                font-size: 0.7rem;
                letter-spacing: 1px;
                padding: 18px;
            }

            .table tbody tr {
                transition: 0.2s;
                border-bottom: 1px solid var(--glass-border);
            }

            .table tbody tr:hover {
                background: rgba(249, 115, 22, 0.05) !important;
            }

            /* Buttons */
            .btn-accent {
                background: var(--accent-gradient);
                border: none;
                color: white !important;
                font-weight: 600;
                border-radius: 12px;
                transition: 0.3s;
            }

            .btn-accent:hover {
                box-shadow: 0 8px 15px rgba(249, 115, 22, 0.4);
                transform: translateY(-2px);
            }

            /* 🌗 Custom Scrollbar */
            ::-webkit-scrollbar {
                width: 6px;
            }

            ::-webkit-scrollbar-thumb {
                background: var(--glass-border);
                border-radius: 10px;
            }
        </style>
    </head>

    <body>

        <?php include "sidebar.php"; ?>

        <div class="main-content">

            <div class="col-12 d-none mb-4" id="editdiv">
                <div class="alert alert-danger glass-panel border-0" id="editmsg"></div>
            </div>

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-4 mb-5">
                <div>
                    <h2 class="page-title mb-1">Sub Units Management</h2>
                    <p class="text-muted small mb-0">Manage and organize your course curriculum units</p>
                </div>

                <div class="flex-grow-1 d-flex justify-content-center px-lg-5">
                    <div class="input-group" style="max-width: 450px;">
                        <span class="input-group-text glass-input border-end-0"><i class="bi bi-search"></i></span>
                        <input type="text" class="form-control glass-input border-start-0" placeholder="Search units or subjects..." id="searchunit" oninput="searchUnit();">
                    </div>
                </div>

                <button class="btn btn-action btn-dark shadow-sm" onclick="printUserMangeResult();">
                    <i class="bi bi-printer me-2"></i>Print
                </button>
            </div>

            <?php
            include "connection.php";
            $subunit_rs = Database::search("SELECT * FROM `sub_unit` INNER JOIN `subject` ON `sub_unit`.`subject_Subjectid` = `subject`.`Subjectid` ORDER BY `sub_unit`.`SubUnitid` ASC ");
            $subunit_num = $subunit_rs->num_rows;
            ?>

            <div class="glass-panel shadow-lg" id="viewArea">
                <div class="table-container mb-4">
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th width="80">#</th>
                                    <th>Unit Name</th>
                                    <th>Linked Subject</th>
                                    <th width="150" class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="tb">
                                <?php
                                $i = 1;
                                for ($x = 0; $x < $subunit_num; $x++) {
                                    $subunit_data = $subunit_rs->fetch_assoc();
                                ?>
                                    <tr>
                                        <td class="fw-bold text-muted"><?php echo $i; ?></td>
                                        <td class="fw-semibold"><?php echo $subunit_data["name"]; ?></td>
                                        <td>
                                            <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-3 py-2">
                                                <i class="bi bi-bookmark-fill me-1 small"></i> <?php echo $subunit_data["Name"]; ?>
                                            </span>
                                        </td>
                                        <td class="text-end">
                                            <button class="btn btn-sm btn-action btn-warning" onclick="window.location='editsubunits.php?sid=<?php echo $subunit_data['SubUnitid']; ?>'">
                                                <i class="bi bi-pencil-square"></i> Edit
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
                </div>

                <button class="btn btn-accent px-4 py-2" onclick="window.location='Addsuunits.php'">
                    <i class="bi bi-plus-lg me-2"></i> Create New Sub Unit
                </button>
            </div>
        </div>

        <script src="js/bootstrap.bundle.js"></script>
        <script src="js/script.js"></script>
        <script>
            // 🌓 Theme Logic
            const themeBtn = document.getElementById('themeToggle');
            const themeIcon = document.getElementById('themeIcon');
            const html = document.documentElement;

            const updateThemeUI = (theme) => {
                themeIcon.className = theme === 'dark' ? 'bi bi-moon-stars-fill' : 'bi bi-sun-fill';
            };

            themeBtn.addEventListener('click', () => {
                const currentTheme = html.getAttribute('data-bs-theme');
                const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
                html.setAttribute('data-bs-theme', newTheme);
                localStorage.setItem('theme', newTheme);
                updateThemeUI(newTheme);
            });

            // Load saved preference
            const savedTheme = localStorage.getItem('theme') || 'dark';
            html.setAttribute('data-bs-theme', savedTheme);
            updateThemeUI(savedTheme);
        </script>
    </body>

    </html>
<?php
} else {
    echo "<script>window.location = 'adminLogin.php';</script>";
}
?>