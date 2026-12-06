<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <link href="css/bootstrap.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        :root {
            --accent-color: #f97316;
            --accent-gradient: linear-gradient(135deg, #f97316, #d946ef);
            --sidebar-bg: rgba(15, 23, 42, 0.7);
            --glass-border: rgba(255, 255, 255, 0.1);
            --sidebar-width: 280px;
        }

        [data-bs-theme="light"] {
            --sidebar-bg: rgba(255, 255, 255, 0.6);
            --glass-border: rgba(0, 0, 0, 0.05);
        }

        body {
            font-family: 'Inter', sans-serif;
            transition: background 0.3s ease;
        }

        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: var(--sidebar-bg);
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            border-right: 1px solid var(--glass-border);
            display: flex;
            flex-direction: column;
            z-index: 1000;
        }

        .logo-container {
            padding: 2rem 1.5rem;
            border-bottom: 1px solid var(--glass-border);
        }

        .sidebar h4 {
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-weight: 800;
            color: var(--accent-color);
            margin: 1.5rem 0 0.5rem 1.5rem;
        }

        .nav-wrapper {
            flex-grow: 1;
            overflow-y: auto;
            padding: 0.5rem 1rem;
            scrollbar-width: thin;
            /* 💎 Fix: Prevents content jump when scrollbar appears */
            scrollbar-gutter: stable; 
        }

        .sidebar a {
            text-decoration: none;
            color: var(--bs-body-color);
            padding: 12px 18px;
            display: flex;
            align-items: center;
            border-radius: 12px;
            margin-bottom: 5px;
            font-weight: 500;
            transition: all 0.3s ease;
            font-size: 0.95rem;
            /* 💎 Fix: Ensures width stays consistent */
            width: 100%; 
        }

        .sidebar a:hover {
            background: rgba(249, 115, 22, 0.1);
            color: var(--accent-color);
            transform: translateX(5px);
        }

        .sidebar a.active {
            background: var(--accent-gradient) !important;
            color: white !important;
            box-shadow: 0 8px 15px rgba(249, 115, 22, 0.3);
        }

        .sidebar-footer {
            padding: 1.5rem;
            border-top: 1px solid var(--glass-border);
            background: rgba(0,0,0,0.05);
        }

        .theme-switch-btn {
            width: 100%;
            padding: 10px;
            border-radius: 10px;
            border: 1px solid var(--glass-border);
            background: transparent;
            color: var(--bs-body-color);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            cursor: pointer;
            font-weight: 600;
            transition: 0.3s;
        }
    </style>
</head>

<body>
  <div class="sidebar">
    <div class="logo-container">
        <img src="Resources/logo.png" alt="Logo" class="img-fluid" style="max-width:120px;">
    </div>

    <h4>Main Menu</h4>
    
    <div class="nav-wrapper">
        <a href="AdminPanel.php">Dashboard</a>
        <a href="userMangemnt.php">User Management</a>
        <a href="adding_Subjects.php">Subject Management</a>
        <a href="manageSubUnit.php">Sub Units Management</a>
        <a href="OurTasks.php">Our Tasks</a>
        <a href="TaskProgress.php">Task Progress</a>
        <a href="AnswerQuestions.php">Answers and Questions</a>
        <a href="UserOwnTasks.php">User Own Tasks</a>
        <a href="PaperDiscusiionmange.php">Paper Discussion</a>
        <a href="OTP.php">OTP Generate</a>
        <a href="TWPD.php">Track Watch</a>
    </div>

    <div class="sidebar-footer">
        <button class="theme-switch-btn" id="themeToggle" type="button">
            <i class="bi bi-moon-stars-fill"></i>
            <span>Switch Theme</span>
        </button>
        <a onclick="signOut();" class="text-danger mt-3 d-block text-center" style="cursor: pointer; text-decoration: none;">
            <i class="bi bi-box-arrow-right me-2"></i>Log Out
        </a>
    </div>
</div>

<script>
(function() {
    const html = document.documentElement;
    const currentUrl = window.location.pathname.split('/').pop() || 'AdminPanel.php';

    // 1. Set Active Link based on URL
    document.querySelectorAll('.nav-wrapper a').forEach(link => {
        if (link.getAttribute('href') === currentUrl) {
            link.classList.add('active');
        } else {
            link.classList.remove('active');
        }
    });

    // 2. Theme Toggle Handler
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('#themeToggle');
        if (!btn) return;

        const currentTheme = html.getAttribute('data-bs-theme');
        const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
        
        // Apply to Document
        html.setAttribute('data-bs-theme', newTheme);
        localStorage.setItem('theme', newTheme);
        
        // Update Button Icon
        const icon = btn.querySelector('i');
        if (icon) {
            icon.className = newTheme === 'dark' ? 'bi bi-moon-stars-fill' : 'bi bi-sun-fill';
        }

        // 📊 Refresh Chart if it exists on the main page
        if (typeof chartInstance !== 'undefined' && chartInstance) {
            // Re-draw chart to update axis colors
            if (typeof drawChart === 'function') {
                drawChart(chartInstance.data, chartInstance.options.plugins.title.text);
            }
        }
    });

    // 3. Ensure Icon matches saved theme on load
    window.addEventListener('DOMContentLoaded', () => {
        const activeTheme = html.getAttribute('data-bs-theme');
        const icon = document.querySelector('#themeToggle i');
        if (icon) {
            icon.className = activeTheme === 'dark' ? 'bi bi-moon-stars-fill' : 'bi bi-sun-fill';
        }
    });
})();
</script>

    
</body>
</html>