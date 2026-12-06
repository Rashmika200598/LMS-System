<?php
session_start();
include "connection.php";

if (isset($_SESSION["a"])) {
?>
    <!DOCTYPE html>
    <html lang="en" data-bs-theme="dark">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width,initial-scale=1.0">
        <title>Add New Subject || LMS Dashboard</title>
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
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 20px;
                transition: all 0.4s ease;
                overflow-y: auto;
            }

            /* 💎 Liquid Glass UI */
            .glass-card {
                background: var(--glass-bg);
                backdrop-filter: blur(25px) saturate(180%);
                -webkit-backdrop-filter: blur(25px) saturate(180%);
                border: 1px solid var(--glass-border);
                border-radius: 30px;
                box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
                width: 100%;
                max-width: 500px;
                padding: 40px;
            }

            .section-title {
                font-weight: 800;
                background: linear-gradient(to right, var(--accent-primary), var(--accent-secondary));
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                text-align: center;
                margin-bottom: 30px;
            }

            /* 🌗 Theme Toggle */
            .theme-toggle-btn {
                position: fixed;
                top: 25px;
                right: 25px;
                z-index: 1050;
                width: 48px;
                height: 48px;
                border-radius: 14px;
                background: var(--glass-bg);
                backdrop-filter: blur(10px);
                border: 1px solid var(--glass-border);
                color: var(--text-main);
                display: flex;
                align-items: center;
                justify-content: center;
                cursor: pointer;
                transition: 0.3s ease;
            }

            .theme-toggle-btn:hover {
                background: var(--accent-secondary);
                color: white;
                transform: scale(1.1);
            }

            /* Form Elements */
            .form-label {
                font-weight: 600;
                font-size: 0.85rem;
                opacity: 0.7;
                margin-bottom: 8px;
                display: block;
            }

            .form-control, .form-select {
                background: var(--glass-bg) !important;
                border: 1px solid var(--glass-border) !important;
                color: var(--text-main) !important;
                border-radius: 15px;
                padding: 12px 18px;
                transition: 0.3s;
            }

            .form-control:focus, .form-select:focus {
                border-color: var(--accent-primary) !important;
                box-shadow: 0 0 20px rgba(249, 115, 22, 0.15);
            }

            /* Buttons */
            .btn-submit {
                background: linear-gradient(135deg, var(--accent-primary), var(--accent-secondary));
                border: none;
                border-radius: 15px;
                padding: 14px;
                font-weight: 700;
                color: white;
                box-shadow: 0 10px 20px -5px rgba(249, 115, 22, 0.4);
                transition: 0.3s;
            }

            .btn-submit:hover {
                transform: translateY(-2px);
                box-shadow: 0 15px 25px -5px rgba(249, 115, 22, 0.5);
                color: white;
            }

            .btn-back {
                background: rgba(255, 255, 255, 0.05);
                border: 1px solid var(--glass-border);
                color: var(--text-main);
                border-radius: 15px;
                padding: 14px;
                transition: 0.3s;
            }

            /* Custom Scrollbar */
            ::-webkit-scrollbar { width: 6px; }
            ::-webkit-scrollbar-thumb { background: var(--glass-border); border-radius: 10px; }
        </style>
    </head>

    <body>
        <button class="theme-toggle-btn" id="themeSwitcher">
            <i class="bi bi-moon-stars-fill" id="themeIcon"></i>
        </button>

        <div class="glass-card">
            <div class="col-12 d-none" id="editsubdiv">
                <div class="alert alert-success border-0 mb-4" role="alert" id="editsub" style="border-radius: 15px; background: rgba(220, 53, 69, 0.2); color: #ff8e9a;"></div>
            </div>

            <h2 class="section-title">Add New Subject</h2>

            <div class="mb-4">
                <label class="form-label"><i class="bi bi-book me-2"></i>Subject Name</label>
                <input type="text" class="form-control" id="sub" placeholder="Enter Subject Name (e.g. Physics)">
            </div>

            <?php
            $Stream_rs = Database::search("SELECT * FROM `stream` ORDER BY `SName` ASC");
            $Stream_num = $Stream_rs->num_rows;
            ?>
            <div class="mb-5">
                <label class="form-label"><i class="bi bi-layers me-2"></i>Academic Stream</label>
                <select class="form-select" id="stream">
                    <option value="0">Select Stream</option>
                    <?php
                    for ($y = 0; $y < $Stream_num; $y++) {
                        $Stream_data = $Stream_rs->fetch_assoc();
                    ?>
                        <option value="<?php echo $Stream_data["Sid"]; ?>"><?php echo $Stream_data["SName"]; ?></option>
                    <?php
                    }
                    ?>
                </select>
            </div>

            <div class="d-flex gap-3">
                <button type="submit" class="btn btn-submit flex-grow-1" onclick="addsubject();">
                    <i class="bi bi-check-circle me-2"></i> Create Subject
                </button>
                <a href="adding_Subjects.php" class="btn btn-back px-4">
                    <i class="bi bi-arrow-left"></i> Back
                </a>
            </div>
        </div>

        <script src="js/bootstrap.bundle.js"></script>
        <script src="js/script.js"></script>
        <script>
            // Adaptive Theme Logic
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