<?php
session_start();
include "connection.php";

$UNic = $_GET["Nicid"];

if (isset($_SESSION["a"])) {
?>
    <!DOCTYPE html>
    <html lang="en" data-bs-theme="dark">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width,initial-scale=1.0">
        <title>Edit User || LMS Dashboard</title>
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
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 20px;
            }

            /* 💎 Liquid Glass UI */
            .glass-card {
                background: var(--glass-bg);
                backdrop-filter: blur(20px) saturate(180%);
                -webkit-backdrop-filter: blur(20px) saturate(180%);
                border: 1px solid var(--glass-border);
                border-radius: 28px;
                box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
                padding: 40px;
                width: 100%;
                max-width: 550px;
            }

            /* 🎨 Accent Styling */
            .section-title {
                font-weight: 800;
                background: linear-gradient(to right, var(--accent-primary), var(--accent-secondary));
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                margin-bottom: 30px;
                text-align: center;
            }

            .form-label {
                font-weight: 600;
                font-size: 0.9rem;
                opacity: 0.8;
                margin-left: 5px;
            }

            .form-control, .form-select {
                background: var(--glass-bg) !important;
                border: 1px solid var(--glass-border) !important;
                color: var(--text-main) !important;
                border-radius: 12px;
                padding: 12px;
                transition: 0.3s;
            }

            .form-control:focus, .form-select:focus {
                border-color: var(--accent-secondary) !important;
                box-shadow: 0 0 15px rgba(139, 92, 246, 0.2);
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
            }

            .btn-save {
                background: linear-gradient(135deg, var(--accent-primary), var(--accent-secondary));
                border: none;
                border-radius: 12px;
                padding: 12px 25px;
                font-weight: 700;
                color: white;
                transition: 0.3s ease;
            }

            .btn-save:hover {
                transform: translateY(-2px);
                box-shadow: 0 10px 20px rgba(249, 115, 22, 0.3);
                color: white;
            }

            .btn-back {
                background: var(--glass-bg);
                border: 1px solid var(--glass-border);
                color: var(--text-main);
                border-radius: 12px;
                padding: 12px 20px;
                transition: 0.3s;
            }

            .btn-back:hover {
                background: rgba(255, 255, 255, 0.1);
                color: var(--text-main);
            }

            /* Scrollbar */
            ::-webkit-scrollbar { width: 6px; }
            ::-webkit-scrollbar-thumb { background: var(--glass-border); border-radius: 10px; }
        </style>
    </head>

    <body>
        <button class="theme-toggle-btn" id="themeSwitcher">
            <i class="bi bi-moon-stars-fill" id="themeIcon"></i>
        </button>

        <div class="glass-card">
            <div id="editdiv" class="d-none mb-3">
                <div class="alert alert-danger py-2" id="editmsg" style="border-radius: 12px; font-size: 0.85rem;"></div>
            </div>

            <h2 class="section-title">Edit User</h2>

            <?php
            $user_rs = Database::search("SELECT * FROM `user` INNER JOIN `year` ON `user`.`year_Yearid` = `year`.`Yearid` WHERE `NIC` = '" . $UNic . "' ");
            $user_data = $user_rs->fetch_assoc();
            ?>

            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label">Registration NIC (ReadOnly)</label>
                    <input type="text" class="form-control opacity-75" value="<?php echo $UNic; ?>" readonly>
                </div>

                <div class="col-md-6">
                    <label class="form-label">First Name</label>
                    <input type="text" class="form-control" id="fn" placeholder="<?php echo $user_data["F_Name"] != null ? $user_data["F_Name"] : "Enter New First Name" ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Last Name</label>
                    <input type="text" class="form-control" id="lname" placeholder="<?php echo $user_data["L_Name"] != null ? $user_data["L_Name"] : "Enter New Last Name" ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label">A/L Year</label>
                    <input type="text" class="form-control opacity-75" value="<?php echo $user_data["year"]; ?>" readonly>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Gender</label>
                    <select class="form-select" id="gender">
                        <option value="1" <?php if ($user_data["gender_Gid"] == 1) echo "selected"; ?>>Male</option>
                        <option value="2" <?php if ($user_data["gender_Gid"] == 2) echo "selected"; ?>>Female</option>
                    </select>
                </div>

                <div class="col-12">
                    <label class="form-label">Mobile Number</label>
                    <input type="text" class="form-control" id="mobile" placeholder="<?php echo $user_data["Mobile"] != null ? $user_data["Mobile"] : "Enter New Mobile" ?>">
                </div>

                <div class="col-12">
                    <label class="form-label">email</label>
                    <input type="email" class="form-control" id="email" placeholder="<?php echo $user_data["email"] != null ? $user_data["email"] : "Enter New Email" ?>">
                </div>

                <div class="col-12 d-flex gap-2 mt-4">
                    <button class="btn btn-save flex-grow-1" onclick="SaveNew('<?php echo $UNic; ?>');">
                        👤 Update Profile
                    </button>
                    <a href="userMangemnt.php" class="btn btn-back">
                        <i class="bi bi-arrow-left"></i> Back
                    </a>
                </div>
            </div>
        </div>

        <script src="js/bootstrap.bundle.js"></script>
        <script src="js/script.js"></script>
        <script>
            // Theme Logic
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