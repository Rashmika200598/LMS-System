<?php include "header.php"; ?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>LMS System || Task Management</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
  <link rel="icon" href="Resources/logo.png" />

  <style>
    :root {
      --accent-color: #6366f1;
      /* Electric Indigo */
      --accent-gradient: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
      --glass-bg: rgba(255, 255, 255, 0.05);
      --glass-border: rgba(255, 255, 255, 0.1);
    }

    [data-bs-theme="light"] {
      --glass-bg: rgba(0, 0, 0, 0.03);
      --glass-border: rgba(0, 0, 0, 0.1);
    }

    body {
      background: radial-gradient(circle at top right, #1e1b4b, #0f172a);
      background-attachment: fixed;
      min-height: 100vh;
      transition: background 0.4s ease;
    }

    [data-bs-theme="light"] body {
      background: radial-gradient(circle at top right, #e0e7ff, #f8fafc);
    }

    /* 💎 Liquid Glass UI */
    .glass-card {
      background: var(--glass-bg);
      backdrop-filter: blur(12px) saturate(180%);
      -webkit-backdrop-filter: blur(12px) saturate(180%);
      border: 1px solid var(--glass-border);
      border-radius: 24px;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .glass-card:hover {
      transform: translateY(-8px) scale(1.01);
      border-color: var(--accent-color);
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
    }

    /* 🎨 Eye-catching Accents */
    .accent-text {
      background: var(--accent-gradient);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      font-weight: 800;
    }

    .btn-accent {
      background: var(--accent-gradient);
      color: white !important;
      border: none;
      border-radius: 12px;
      padding: 12px 30px;
      font-weight: 600;
      box-shadow: 0 10px 20px rgba(99, 102, 241, 0.3);
      transition: 0.3s;
    }

    .btn-accent:hover {
      opacity: 0.9;
      box-shadow: 0 15px 25px rgba(99, 102, 241, 0.4);
      transform: translateY(-2px);
    }

    /* 🌗 Theme Toggle Button */
    #theme-toggle {
      position: fixed;
      top: 20px;
      right: 20px;
      z-index: 1050;
      width: 50px;
      height: 50px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      background: var(--glass-bg);
      backdrop-filter: blur(10px);
      border: 1px solid var(--glass-border);
      color: var(--accent-color);
      font-size: 1.5rem;
      transition: 0.3s;
    }

    .section-header {
      border-left: 5px solid var(--accent-color);
      padding-left: 15px;
      margin-bottom: 25px;
    }
  </style>
</head>

<body>

 

  <?php

  include "connection.php";
  $is_logged_in = isset($_SESSION["u"]);
  ?>

  <div class="container py-5">
    <div class="row justify-content-center text-center mb-5">
      <div class="col-lg-9">
        <h1 class="display-3 mb-3">Welcome to <span class="accent-text">LMS</span> System</h1>
        <p class="lead opacity-75">Your central hub for effective and efficient task management.</p>
        <div class="mt-4">
          <?php if ($is_logged_in): ?>
            <button class="btn btn-accent btn-lg" onclick="window.location = 'StartingPage.php'">Get Started <i class="bi bi-rocket-takeoff ms-2"></i></button>
          <?php else: ?>
            <a href="index.php" class="btn btn-outline-secondary btn-lg px-5">Login to Sync Tasks</a>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <div class="row g-4 justify-content-center">
      <div class="col-md-5">
        <h3 class="section-header fw-bold" onclick="window.location = 'tasklist.php'" style="cursor:pointer">Today's Tasks</h3>

        <?php
        if ($is_logged_in) {
          $user_year = $_SESSION["u"]["year_Yearid"];
          $Task_rs = Database::search("SELECT * FROM `tasks` WHERE `year_Yearid`='" . $user_year . "'");

          if ($Task_rs->num_rows == 0): ?>
            <div class="card glass-card mb-3">
              <div class="card-body">
                <h5>No Tasks Appointed</h5>
                <p class="small opacity-50">You are all caught up!</p>
              </div>
            </div>
            <?php else:
            while ($Task_data = $Task_rs->fetch_assoc()): ?>
              <div class="card glass-card mb-3">
                <div class="card-body">
                  <h5 class="fw-bold text-danger"><?php echo $Task_data["Name"]; ?></h5>
                  <p class="mb-0 small opacity-75"><i class="bi bi-clock me-2"></i>Due: <?php echo $Task_data["End Date"] . " " . $Task_data["Endtime"]; ?></p>
                </div>
              </div>
          <?php endwhile;
          endif;
        } else { ?>
          <div class="card glass-card mb-3 opacity-50">
            <div class="card-body">
              <h5>Review Progress</h5>
              <p class="small">Check updates from each subject.</p>
            </div>
          </div>
        <?php } ?>
      </div>

      <div class="col-md-5">
        <h3 class="section-header fw-bold" onclick="window.location='My_taskList.php'" style="cursor:pointer">Your Own Tasks</h3>

        <?php
        if ($is_logged_in) {
          $ownTask_rs = Database::search("SELECT * FROM `add_user_tasks` WHERE `user_TNo` = '" . $_SESSION["u"]["TNo"] . "' ORDER BY `AUid` DESC ");
          if ($ownTask_rs->num_rows == 0): ?>
            <div class="card glass-card mb-3">
              <div class="card-body">
                <h5>Empty List</h5>
                <p class="small opacity-50">Add a personal task to stay organized.</p>
              </div>
            </div>
            <?php else:
            while ($OwnTask_data = $ownTask_rs->fetch_assoc()): ?>
              <div class="card glass-card mb-3">
                <div class="card-body">
                  <h5 class="fw-bold text-warning"><?php echo $OwnTask_data["name"]; ?></h5>
                  <p class="mb-0 small opacity-75"><i class="bi bi-calendar-plus me-2"></i>Added: <?php echo $OwnTask_data["added_date"]; ?></p>
                </div>
              </div>
          <?php endwhile;
          endif;
        } else { ?>
          <div class="card glass-card mb-3 opacity-50">
            <div class="card-body">
              <h5>Prepare Notes</h5>
              <p class="small">Design slides and rehearse points.</p>
            </div>
          </div>
        <?php } ?>
      </div>
    </div>
  </div>

  <?php include "footer.php"; ?>

  <script>
    function toggleTheme() {
      const html = document.documentElement;
      const icon = document.getElementById('theme-icon');

      if (html.getAttribute('data-bs-theme') === 'dark') {
        html.setAttribute('data-bs-theme', 'light');
        icon.className = 'bi bi-sun-fill';
        localStorage.setItem('theme', 'light');
      } else {
        html.setAttribute('data-bs-theme', 'dark');
        icon.className = 'bi bi-moon-stars-fill';
        localStorage.setItem('theme', 'dark');
      }
    }

    // Apply saved theme on load
    window.onload = () => {
      const savedTheme = localStorage.getItem('theme') || 'dark';
      document.documentElement.setAttribute('data-bs-theme', savedTheme);
      document.getElementById('theme-icon').className = savedTheme === 'dark' ? 'bi bi-moon-stars-fill' : 'bi bi-sun-fill';
    };
  </script>

</body>

</html>