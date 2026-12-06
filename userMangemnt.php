<?php
session_start();
if (isset($_SESSION["a"])) {
?>
    <!DOCTYPE html>
    <html lang="en" data-bs-theme="dark">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width,initial-scale=1.0">
        <title>User Management || LMS Dashboard</title>
        <link href="css/bootstrap.css" rel="stylesheet">
        <link rel="icon" href="Resources/logo.png" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
        <style>
            :root {
                --accent-primary: #f97316;
                --accent-secondary: #8b5cf6;
                --glass-bg: rgba(255, 255, 255, 0.03);
                --glass-border: rgba(255, 255, 255, 0.1);
                --text-main: #f8fafc;
                --body-bg: radial-gradient(circle at top left, #0f172a, #020617);
                --sidebar-width: 280px;
                /* Offset for sidebar */
            }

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
                font-family: 'Inter', system-ui, -apple-system, sans-serif;
                transition: all 0.4s ease;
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

            /* 💎 Liquid Glass Card */
            .glass-card {
                background: var(--glass-bg);
                backdrop-filter: blur(16px) saturate(180%);
                -webkit-backdrop-filter: blur(16px) saturate(180%);
                border: 1px solid var(--glass-border);
                border-radius: 24px;
                box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            }

            /* 🌗 Theme Toggle */
            .theme-toggle-btn {
                position: fixed;
                top: 20px;
                right: 20px;
                z-index: 1050;
                width: 45px;
                height: 45px;
                border-radius: 12px;
                background: var(--glass-bg);
                backdrop-filter: blur(10px);
                border: 1px solid var(--glass-border);
                color: var(--text-main);
                display: flex;
                align-items: center;
                justify-content: center;
                cursor: pointer;
                transition: 0.3s;
            }

            .theme-toggle-btn:hover {
                background: var(--accent-secondary);
                color: white;
                transform: scale(1.1);
            }

            /* 🎨 UI Elements */
            .section-title {
                font-weight: 800;
                background: linear-gradient(to right, var(--accent-primary), var(--accent-secondary));
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
            }

            .search-input {
                background: var(--glass-bg) !important;
                border: 1px solid var(--glass-border) !important;
                color: var(--text-main) !important;
                border-radius: 12px;
                backdrop-filter: blur(5px);
            }

            .table {
                color: var(--text-main) !important;
                vertical-align: middle;
            }

            .table thead th {
                background: rgba(0, 0, 0, 0.2) !important;
                border-bottom: 2px solid var(--glass-border);
                text-transform: uppercase;
                font-size: 0.75rem;
                letter-spacing: 1px;
            }

            .badge {
                padding: 0.5em 1em;
                border-radius: 8px;
            }

            .btn-action {
                border-radius: 10px;
                font-weight: 600;
                transition: 0.3s;
            }
        </style>
    </head>

    <body>
        <?php
        include "sidebar.php";
        include "connection.php";
        ?>

        <div class="main-content">
            <div class="container-fluid p-lg-5 p-4">
                <div class="row">

                    <div class="col-12 d-none" id="editdiv">
                        <div class="alert alert-danger glass-card" role="alert" id="editmsg"></div>
                    </div>

                    <div class="col-12">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-5 gap-3">
                            <div>
                                <h2 class="section-title mb-0">User Management</h2>
                                <p class="opacity-50 small">Manage and monitor LMS students & staff</p>
                            </div>

                            <div class="flex-grow-1 d-flex justify-content-center px-md-5">
                                <div class="input-group w-100" style="max-width: 500px;">
                                    <span class="input-group-text search-input border-end-0"><i class="bi bi-search"></i></span>
                                    <input type="text" class="form-control search-input border-start-0" placeholder="Search Name, Username or NIC..." id="searchUser" oninput="searchUser();">
                                </div>
                            </div>

                            <div class="d-flex gap-2">
                                <button class="btn btn-action btn-dark shadow-sm" onclick="printUserMangeResult();">
                                    <i class="bi bi-printer me-2"></i>Print
                                </button>
                                <button class="btn btn-action btn-primary shadow-sm" onclick="window.location='addUser.php'">
                                    <i class="bi bi-person-plus me-2"></i>Add User
                                </button>
                            </div>
                        </div>

                        <?php
                        $user_rs = Database::search("SELECT * FROM `user` INNER JOIN `year` ON `user`.`year_Yearid` = `year`.`Yearid` ORDER BY `user`.`TNo` DESC ");
                        $user_num = $user_rs->num_rows;
                        ?>

                        <div class="glass-card overflow-hidden" id="viewArea">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th class="ps-4">TNo</th>
                                            <th>Name</th>
                                            <th>NIC</th>
                                            <th>A/L Year</th>
                                            <th>Email</th>
                                            <th>Mobile</th>
                                            <th>Status</th>
                                            <th class="text-end pe-4">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tb">
                                        <?php
                                        for ($x = 0; $x < $user_num; $x++) {
                                            $user_data = $user_rs->fetch_assoc();
                                        ?>
                                            <tr>
                                                <td class="ps-4 fw-bold text-primary" style="cursor: pointer;" onclick="window.location='parentDetails.php?pid=<?php echo $user_data['NIC']; ?>'">
                                                    #<?php echo $user_data["TNo"]; ?>
                                                </td>
                                                <td>
                                                    <div class="fw-bold"><?php echo $user_data["F_Name"] . " " . $user_data["L_Name"]; ?></div>
                                                    <small class="opacity-50"><?php echo $user_data["Joined_date"]; ?></small>
                                                </td>
                                                <td><code class="text-secondary"><?php echo $user_data["NIC"]; ?></code></td>
                                                <td><span class="badge bg-secondary opacity-75"><?php echo $user_data["year"]; ?></span></td>
                                                <td><small><?php echo $user_data["email"]; ?></small></td>
                                                <td><?php echo $user_data["Mobile"]; ?></td>
                                                <td onclick="status(<?php echo $user_data['NIC']; ?>);" style="cursor: pointer;">
                                                    <?php if ($user_data["status_Statusid"] == 1) { ?>
                                                        <span class="badge bg-success-subtle text-success border border-success">Active</span>
                                                    <?php } else { ?>
                                                        <span class="badge bg-danger-subtle text-danger border border-danger">Inactive</span>
                                                    <?php } ?>
                                                </td>
                                                <td class="text-end pe-4">
                                                    <button class="btn btn-sm btn-action btn-warning" onclick="window.location='editUser.php?Nicid=<?php echo $user_data['NIC']; ?>'">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script src="js/bootstrap.bundle.js"></script>
        <script src="js/script.js"></script>
        <script>
            const themeBtn = document.getElementById('themeSwitcher');
            const themeIcon = document.getElementById('themeIcon');
            const html = document.documentElement;

            const savedTheme = localStorage.getItem('theme') || 'dark';
            html.setAttribute('data-bs-theme', savedTheme);
            updateThemeIcon(savedTheme);

            themeBtn.addEventListener('click', () => {
                const currentTheme = html.getAttribute('data-bs-theme');
                const newTheme = currentTheme === 'dark' ? 'light' : 'dark';

                html.setAttribute('data-bs-theme', newTheme);
                localStorage.setItem('theme', newTheme);
                updateThemeIcon(newTheme);
            });

            function updateThemeIcon(theme) {
                themeIcon.className = theme === 'dark' ? 'bi bi-moon-stars-fill' : 'bi bi-sun-fill';
            }
        </script>
    </body>

    </html>
<?php
} else {
    echo "<script>window.location = 'adminLogin.php';</script>";
}
?>