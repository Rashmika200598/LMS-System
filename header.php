<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Task Management</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="icon" href="Resources/logo.png" />

    <style>
        :root {
            /* 🎨 Eye-catching Accent Colors */
            --accent-gradient: linear-gradient(135deg, #8a2be2 0%, #00f2fe 100%);
            --accent-solid: #8a2be2;
            --glass-bg: rgba(255, 255, 255, 0.05);
            --glass-border: rgba(255, 255, 255, 0.12);
        }

        [data-bs-theme="light"] {
            --glass-bg: rgba(0, 0, 0, 0.03);
            --glass-border: rgba(0, 0, 0, 0.08);
        }

        /* 💎 Liquid Glass UI */
        .glass-nav {
            background: var(--glass-bg) !important;
            backdrop-filter: blur(15px) saturate(180%);
            -webkit-backdrop-filter: blur(15px) saturate(180%);
            border-bottom: 1px solid var(--glass-border);
            padding: 0.75rem 0;
        }

        .navbar-brand {
            font-weight: 800;
            background: var(--accent-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: -1px;
        }

        /* Dropdown Glass Effect */
        .dropdown-menu {
            background: var(--glass-bg) !important;
            backdrop-filter: blur(25px);
            border: 1px solid var(--glass-border);
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            margin-top: 10px;
        }

        .dropdown-item {
            border-radius: 8px;
            margin: 0 5px;
            width: calc(100% - 10px);
            transition: all 0.2s;
        }

        .dropdown-item:hover {
            background: var(--accent-gradient);
            color: white !important;
        }

        /* User Greeting Styles */
        .user-pill {
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            padding: 5px 15px;
            border-radius: 50px;
            font-size: 0.85rem;
        }

        .signout-btn {
            color: #ff4b5c;
            font-weight: bold;
            text-decoration: none;
            cursor: pointer;
            transition: 0.3s;
        }

        .signout-btn:hover {
            color: #ff0000;
            text-shadow: 0 0 10px rgba(255,75,92,0.3);
        }

        /* 🌗 Theme Toggle Styling */
        .theme-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 1px solid var(--glass-border);
            background: var(--glass-bg);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: 0.3s;
        }

        .theme-btn:hover {
            border-color: var(--accent-solid);
            transform: rotate(15deg);
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg glass-nav sticky-top">
        <div class="container">
            
            <a class="navbar-brand fs-3" href="StartingPage.php">
                <i class="bi bi-grid-1x2-fill me-2"></i>LMS
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navContent">
                <i class="bi bi-list fs-2"></i>
            </button>

            <div class="collapse navbar-collapse" id="navContent">
                
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item d-flex align-items-center">
                        <?php
                        session_start();
                        if (isset($_SESSION["u"])) {
                        ?>
                            <div class="user-pill d-flex align-items-center gap-2">
                                <span class="text-secondary">Hi,</span>
                                <span class="fw-bold text-uppercase text-info" style="cursor:pointer" onclick="window.location='home.php'">
                                    <?php echo $_SESSION["u"]["F_Name"] . " " . $_SESSION["u"]["L_Name"]; ?>
                                </span>
                                <span class="text-muted">|</span>
                                <span class="signout-btn" onclick="signOut();">SIGN OUT</span>
                            </div>
                        <?php
                        } else {
                        ?>
                            <a href="index.php" class="btn btn-sm btn-outline-light rounded-pill px-4">
                                <i class="bi bi-person-circle me-2"></i>Sign In / Register
                            </a>
                        <?php
                        }
                        ?>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-3">
                    
                    <div class="dropdown">
                        <button class="btn btn-dark btn-sm rounded-pill px-4 dropdown-toggle border-secondary" type="button" data-bs-toggle="dropdown">
                            My LMS
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end p-2">
                            <li><a class="dropdown-item py-2" href="updateProfile.php"><i class="bi bi-person me-2"></i>Profile</a></li>
                            <li><a class="dropdown-item py-2" href="tasklist.php"><i class="bi bi-list-check me-2"></i>Task List</a></li>
                            <li><a class="dropdown-item py-2" href="My_taskList.php"><i class="bi bi-journal-text me-2"></i>Personal Tasks</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item py-2" href="paperdiscussinglist.php"><i class="bi bi-chat-left-dots me-2"></i>Discussions</a></li>
                        </ul>
                    </div>

                    <div class="theme-btn" onclick="toggleTheme()" id="themeSwitcher">
                        <i class="bi bi-moon-stars-fill text-info" id="themeIcon"></i>
                    </div>

                </div>
            </div>
        </div>
    </nav>

    <script src="js/script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        function toggleTheme() {
            const html = document.documentElement;
            const icon = document.getElementById('themeIcon');
            const currentTheme = html.getAttribute('data-bs-theme');
            
            if (currentTheme === 'dark') {
                html.setAttribute('data-bs-theme', 'light');
                icon.className = 'bi bi-sun-fill text-warning';
                localStorage.setItem('theme', 'light');
            } else {
                html.setAttribute('data-bs-theme', 'dark');
                icon.className = 'bi bi-moon-stars-fill text-info';
                localStorage.setItem('theme', 'dark');
            }
        }

        // Apply saved preference on page load
        (function() {
            const savedTheme = localStorage.getItem('theme') || 'dark';
            document.documentElement.setAttribute('data-bs-theme', savedTheme);
            const icon = document.getElementById('themeIcon');
            if(savedTheme === 'light') {
                icon.className = 'bi bi-sun-fill text-warning';
            }
        })();
    </script>
</body>

</html>