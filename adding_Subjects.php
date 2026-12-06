<?php
session_start();
if (isset($_SESSION["a"])) {
?>
    <!DOCTYPE html>
    <html lang="en" data-bs-theme="dark">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width,initial-scale=1.0">
        <title>Subject Management || LMS Dashboard</title>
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
                overflow-x: hidden;
            }

            /* 📐 Sidebar Adjustment */
            .main-content {
                margin-left: var(--sidebar-width);
                min-height: 100vh;
                transition: all 0.3s ease;
            }

            @media (max-width: 992px) {
                .main-content { margin-left: 0; }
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
                background: rgba(0,0,0,0.2) !important;
                border-bottom: 2px solid var(--glass-border);
                text-transform: uppercase;
                font-size: 0.75rem;
                letter-spacing: 1px;
            }

            .btn-action {
                border-radius: 10px;
                font-weight: 600;
                transition: 0.3s;
            }

            /* 📜 Custom Scrollbar */
            ::-webkit-scrollbar { width: 8px; }
            ::-webkit-scrollbar-track { background: transparent; }
            ::-webkit-scrollbar-thumb {
                background: var(--glass-border);
                border-radius: 10px;
            }
            ::-webkit-scrollbar-thumb:hover { background: var(--accent-secondary); }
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
                                <h2 class="section-title mb-0">Subject Management</h2>
                                <p class="opacity-50 small">Configure and organize academic subjects</p>
                            </div>

                            <div class="flex-grow-1 d-flex justify-content-center px-md-5">
                                <div class="input-group w-100" style="max-width: 500px;">
                                    <span class="input-group-text search-input border-end-0"><i class="bi bi-search"></i></span>
                                    <input type="text" class="form-control search-input border-start-0" placeholder="Search Subject Or Stream..." id="searchSubject" oninput="searchSubject();">
                                </div>
                            </div>

                            <div class="d-flex gap-2">
                                <button class="btn btn-action btn-dark shadow-sm" onclick="printUserMangeResult();">
                                    <i class="bi bi-printer me-2"></i>Print
                                </button>
                                <button class="btn btn-action btn-primary shadow-sm" onclick="window.location='Addsubject.php'">
                                    <i class="bi bi-plus-circle me-2"></i>Add Subject
                                </button>
                            </div>
                        </div>

                        <?php
                        $subject_rs = Database::search("SELECT * FROM `subject` INNER JOIN `stream` ON `subject`.`stream_Sid` = `stream`.`Sid` ORDER BY `subject`.`Subjectid` ASC ");
                        $subject_num = $subject_rs->num_rows;
                        ?>

                        <div class="glass-card overflow-hidden" id="viewArea">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th class="ps-4">#</th>
                                            <th>Subject Name</th>
                                            <th>Academic Stream</th>
                                            <th class="text-end pe-4">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tb">
                                        <?php
                                        $i = 1;
                                        for ($x = 0; $x < $subject_num; $x++) {
                                            $subject_data = $subject_rs->fetch_assoc();
                                        ?>
                                            <tr>
                                                <td class="ps-4 fw-bold opacity-75"><?php echo $i; ?></td>
                                                <td><span class="fw-semibold"><?php echo $subject_data["Name"]; ?></span></td>
                                                <td><span class="badge bg-secondary-subtle text-secondary border border-secondary px-3"><?php echo $subject_data["SName"]; ?></span></td>
                                                <td class="text-end pe-4">
                                                    <button class="btn btn-sm btn-action btn-warning" onclick="window.location='editsubject.php?sid=<?php echo $subject_data['Subjectid']; ?>'">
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
                    </div>
                </div>
            </div>
        </div>

        <script src="js/bootstrap.bundle.js"></script>
        <script src="js/script.js"></script>
        <script>
            // Theme Switcher Logic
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