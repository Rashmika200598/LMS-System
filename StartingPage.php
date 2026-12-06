  <?php include "header.php"; ?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Home || LMS System</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="icon" href="Resources/logo.png" />

    <style>
        :root {
            --accent-color: #6366f1;
            --glass-bg: rgba(255, 255, 255, 0.05);
            --glass-border: rgba(255, 255, 255, 0.1);
        }

        [data-bs-theme="light"] {
            --glass-bg: rgba(0, 0, 0, 0.03);
            --glass-border: rgba(0, 0, 0, 0.08);
            --accent-color: #4f46e5;
        }

        body {
            background: radial-gradient(circle at top right, #1e1b4b, #0f172a);
            background-attachment: fixed;
            min-height: 100vh;
        }

        [data-bs-theme="light"] body {
            background: radial-gradient(circle at top right, #e0e7ff, #f8fafc);
        }

        /* 💎 Liquid Glass Card UI */
        .glass-card {
            background: var(--glass-bg);
            backdrop-filter: blur(15px) saturate(180%);
            -webkit-backdrop-filter: blur(15px) saturate(180%);
            border: 1px solid var(--glass-border);
            border-radius: 28px;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
        }

        .glass-card::before {
            content: "";
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: linear-gradient(135deg, transparent, rgba(255,255,255,0.05));
            pointer-events: none;
        }

        .glass-card:hover {
            transform: translateY(-12px) scale(1.02);
            border-color: var(--accent-color);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }

        /* 🎨 Icon Glow Effects */
        .dashboard-img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            padding: 5px;
            background: rgba(255, 255, 255, 0.1);
            border: 2px solid var(--glass-border);
            transition: 0.3s;
        }

        .glass-card:hover .dashboard-img {
            border-color: var(--accent-color);
            transform: rotate(5deg);
        }

        .card-title {
            letter-spacing: 0.5px;
            font-size: 1.1rem;
            margin-top: 15px;
            opacity: 0.9;
        }

        /* Custom glow per card type */
        .glow-info:hover { box-shadow: 0 15px 30px rgba(0, 210, 255, 0.2); }
        .glow-warning:hover { box-shadow: 0 15px 30px rgba(255, 193, 7, 0.2); }
        .glow-success:hover { box-shadow: 0 15px 30px rgba(40, 167, 69, 0.2); }
        .glow-danger:hover { box-shadow: 0 15px 30px rgba(220, 53, 69, 0.2); }

    </style>
</head>

<body> 

    <div class="container py-5">
        <div class="text-center mb-5 mt-4">
            <h2 class="fw-bold text-uppercase opacity-75" style="letter-spacing: 3px;">Student Workspace</h2>
            <div class="mx-auto" style="width: 60px; height: 4px; background: var(--accent-color); border-radius: 10px;"></div>
        </div>

        <div class="row g-4 justify-content-center">

            <div class="col-12 col-sm-6 col-md-4" onclick="window.location='updateProfile.php'">
                <div class="card glass-card text-center h-100 p-4 glow-info">
                    <div class="card-body">
                        <img src="Resources/AccountSettings.png" class="dashboard-img rounded-circle mb-3 shadow-sm" alt="Account">
                        <h5 class="card-title fw-bold text-info">Account Settings</h5>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-md-4" onclick="window.location='tasklist.php'">
                <div class="card glass-card text-center h-100 p-4 glow-warning">
                    <div class="card-body">
                        <img src="Resources/TaskManagemnet.png" class="dashboard-img rounded-circle mb-3 shadow-sm" alt="Tasks">
                        <h5 class="card-title fw-bold text-warning">Global Tasks</h5>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-md-4" onclick="window.location='My_taskList.php'">
                <div class="card glass-card text-center h-100 p-4 glow-success">
                    <div class="card-body">
                        <img src="Resources/owntasks.png" class="dashboard-img rounded-circle mb-3 shadow-sm" alt="Own Tasks">
                        <h5 class="card-title fw-bold text-success">Personal Planner</h5>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-md-4" onclick="window.location='paperdiscussinglist.php'">
                <div class="card glass-card text-center h-100 p-4 glow-info">
                    <div class="card-body">
                        <img src="Resources/PaperDiscussing.png" class="dashboard-img rounded-circle mb-3 shadow-sm" alt="Discussion">
                        <h5 class="card-title fw-bold text-primary">Paper Discussion</h5>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-md-4" onclick="window.location='ChatBot.php'">
                <div class="card glass-card text-center h-100 p-4 glow-info">
                    <div class="card-body">
                        <img src="Resources/LMS_ChatBot.png" class="dashboard-img rounded-circle mb-3 shadow-sm" alt="ChatBot">
                        <h5 class="card-title fw-bold" style="color: #00f2fe;">AI Chat Assistant</h5>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-md-4" onclick="window.location='home.php'">
                <div class="card glass-card text-center h-100 p-4 glow-danger">
                    <div class="card-body">
                        <img src="Resources/BacktoDashboard.png" class="dashboard-img rounded-circle mb-3 shadow-sm" alt="Home">
                        <h5 class="card-title fw-bold text-danger">Main Portal</h5>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <?php include "footer.php"; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>