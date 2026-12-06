<?php
session_start();
if (isset($_SESSION["a"])) {
  include "connection.php";

  // Fetch user tasks
  $User_task_rs = Database::search("SELECT * FROM `usertask` 
        INNER JOIN `user` ON `usertask`.`user_TNo` = `user`.`TNo`");

  $colors = ["#f97316", "#d946ef", "#3b82f6", "#10b981", "#6366f1", "#f43f5e"];
  $users = [];
  $colorIndex = 0;

  while ($row = $User_task_rs->fetch_assoc()) {
    $name = $row["F_Name"] . " " . $row["L_Name"];
    $tasks = explode(",", $row["tasks_Tid"]); 

    if (!isset($users[$name])) {
      $users[$name] = [
        "name" => $name,
        "TNo" => $row["TNo"],
        "NIC" => $row["NIC"],
        "tasks" => $tasks,
        "color" => $colors[$colorIndex % count($colors)]
      ];
      $colorIndex++;
    } else {
      $users[$name]["tasks"] = array_merge($users[$name]["tasks"], $tasks);
    }
  }

  $users = array_values($users);
?>
  <!DOCTYPE html>
  <html lang="en" data-bs-theme="dark">

  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Progress Tracker || LMS Dashboard</title>
    <link href="css/bootstrap.css" rel="stylesheet">
    <link rel="icon" href="Resources/logo.png" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            /* 🎨 Eye-catching Accents */
            --accent-color: #f97316;
            --accent-gradient: linear-gradient(135deg, #f97316, #d946ef);
            
            /* 💎 Liquid Glass Variables */
            --sidebar-width: 280px;
            --glass-bg: rgba(15, 23, 42, 0.7);
            --glass-border: rgba(255, 255, 255, 0.1);
            --card-glass: rgba(255, 255, 255, 0.03);
            --text-main: #f8fafc;
        }

        [data-bs-theme="light"] {
            --sidebar-bg: rgba(255, 255, 255, 0.8);
            --glass-border: rgba(0, 0, 0, 0.08);
            --card-glass: rgba(255, 255, 255, 0.4);
            --text-main: #1e293b;
            --bs-body-bg: #f1f5f9;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background-color: var(--bs-body-bg);
            color: var(--text-main);
            transition: all 0.3s ease;
            min-height: 100vh;
            overflow: hidden;
        }

        /* --- Sidebar Styling --- */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            left: 0; top: 0;
            background: var(--glass-bg);
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            border-right: 1px solid var(--glass-border);
            display: flex;
            flex-direction: column;
            z-index: 1000;
        }

        .nav-wrapper { flex-grow: 1; overflow-y: auto; padding: 1rem; }
        
        .sidebar a {
            text-decoration: none; color: var(--text-main);
            padding: 12px 18px; display: flex; align-items: center;
            border-radius: 12px; margin-bottom: 5px; transition: 0.3s;
        }

        .sidebar a:hover { background: rgba(249, 115, 22, 0.1); color: var(--accent-color); }
        .sidebar a.active { 
            background: var(--accent-gradient); color: white !important; 
            box-shadow: 0 8px 15px rgba(249, 115, 22, 0.3); 
        }

        /* --- Main Content (Scrollable) --- */
        .main-content {
            margin-left: var(--sidebar-width);
            height: 100vh;
            overflow-y: auto;
            padding: 40px;
            scrollbar-width: thin;
        }

        .glass-panel {
            background: var(--card-glass);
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

        .glass-input {
            background: var(--card-glass) !important;
            border: 1px solid var(--glass-border) !important;
            color: var(--text-main) !important;
            border-radius: 12px;
            backdrop-filter: blur(5px);
        }

        /* Table Styling */
        .table { color: var(--text-main); }
        .table thead th { border: none; background: rgba(0,0,0,0.1); padding: 15px; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 1px; }
        .table tbody tr { border-bottom: 1px solid var(--glass-border); transition: 0.2s; }
        .table tbody tr:hover { background: rgba(249, 115, 22, 0.05); }

        .btn-accent {
            background: var(--accent-gradient);
            border: none; color: white !important;
            font-weight: 600; border-radius: 10px;
            transition: 0.3s;
        }
        .btn-accent:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(249, 115, 22, 0.4); }

        /* Chart Canvas Area */
        #progressChart {
            background: rgba(255, 255, 255, 0.01);
            border-radius: 16px;
            padding: 10px;
        }

        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-thumb { background: var(--glass-border); border-radius: 10px; }
    </style>
  </head>

  <body>
   <?php include "sidebar.php"; ?>

    <div class="main-content">
        <div class="col-12 d-none mb-4" id="editdiv">
            <div class="alert alert-danger glass-panel" id="editmsg"></div>
        </div>

        <div class="text-center mb-5">
            <h2 class="page-title">📈 User Task Progress Tracker</h2>
            <div class="d-flex justify-content-center mt-3">
                <div class="input-group w-50">
                    <span class="input-group-text glass-input border-end-0"><i class="bi bi-search"></i></span>
                    <input type="text" class="form-control glass-input border-start-0" placeholder="Search TNo, UserName Or NIC..." id="searchUser" oninput="searchUser();">
                </div>
            </div>
        </div>

        <div class="glass-panel mb-5">
            <h5 id="chartTitle" class="fw-bold mb-4 opacity-75 text-center">All Users Combined Progress</h5>
            <canvas id="progressChart" height="100"></canvas>
        </div>

        <div class="glass-panel">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>User</th>
                            <th>TNo</th>
                            <th>NIC</th>
                            <th>Completion</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody id="userTable"></tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="js/bootstrap.bundle.js"></script>

    <script>
      let users = <?php echo json_encode($users); ?>;
      let chartInstance;

      function renderUsers(filteredUsers = users) {
        const table = document.getElementById('userTable');
        table.innerHTML = '';
        filteredUsers.forEach((user, i) => {
          const total = user.tasks.length;
          const done = user.tasks.filter(t => t.trim() !== "").length;
          table.innerHTML += `
            <tr>
              <td class="opacity-50">${i + 1}</td>
              <td class="fw-semibold" style="cursor:pointer; color:var(--accent-color)" onclick="window.location='userTaskProcessing.php?nic=${user.NIC}'">${user.name}</td>
              <td><code>${user.TNo}</code></td>
              <td>${user.NIC}</td>
              <td>
                <div class="d-flex align-items-center gap-2">
                    <div class="progress flex-grow-1" style="height: 6px; background: rgba(0,0,0,0.1)">
                        <div class="progress-bar" style="width: ${(done/total)*100}%; background: var(--accent-gradient)"></div>
                    </div>
                    <span class="small fw-bold">${done}/${total}</span>
                </div>
              </td>
              <td class="text-end">
                <button class="btn btn-sm btn-accent px-3" onclick="showUserLineChart('${user.name}')">
                  Show Progress
                </button>
              </td>
            </tr>
          `;
        });
      }

      function showUserLineChart(name) {
        const user = users.find(u => u.name === name);
        const data = {
          labels: user.tasks.map((_, i) => i + 1),
          datasets: [{
            label: user.name + " Progress",
            data: user.tasks.map((t, i) => user.tasks.slice(0, i + 1).filter(x => x.trim() !== "").length),
            borderColor: user.color,
            backgroundColor: user.color + '22',
            fill: true,
            tension: 0.3,
            pointRadius: 4
          }]
        };
        drawChart(data, user.name + " Progress");
      }

      function showOverallLineChart(filteredUsers = users) {
        let allTasks = [];
        filteredUsers.forEach(user => { allTasks = allTasks.concat(user.tasks); });
        const data = {
          labels: allTasks.map((_, i) => i + 1),
          datasets: [{
            label: "Combined Progress",
            data: allTasks.map((t, i) => allTasks.slice(0, i + 1).filter(x => x.trim() !== "").length),
            borderColor: "#d946ef",
            backgroundColor: "rgba(217, 70, 239, 0.1)",
            fill: true,
            tension: 0.3
          }]
        };
        drawChart(data, "Combined Progress");
      }

      function drawChart(data, title) {
        const ctx = document.getElementById('progressChart').getContext('2d');
        const isDark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
        const textColor = isDark ? '#94a3b8' : '#64748b';
        const gridColor = isDark ? 'rgba(255,255,255,0.05)' : 'rgba(0,0,0,0.05)';

        if (chartInstance) chartInstance.destroy();
        chartInstance = new Chart(ctx, {
          type: 'line',
          data: data,
          options: {
            responsive: true,
            plugins: { 
                title: { display: true, text: title, color: textColor },
                legend: { labels: { color: textColor } }
            },
            scales: {
              x: { grid: { color: gridColor }, ticks: { color: textColor } },
              y: { grid: { color: gridColor }, ticks: { color: textColor }, beginAtZero: true }
            }
          }
        });
      }

      function searchUser() {
        const query = document.getElementById('searchUser').value.toLowerCase();
        const filtered = users.filter(user =>
          user.name.toLowerCase().includes(query) ||
          (user.TNo && user.TNo.toLowerCase().includes(query)) ||
          (user.NIC && user.NIC.toLowerCase().includes(query))
        );
        renderUsers(filtered);
        if (filtered.length > 0) showOverallLineChart(filtered);
      }

      // 🌓 Theme Toggle Logic
      const themeBtn = document.getElementById('themeToggle');
      const html = document.documentElement;
      themeBtn.addEventListener('click', () => {
          const newTheme = html.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
          html.setAttribute('data-bs-theme', newTheme);
          localStorage.setItem('theme', newTheme);
          if(chartInstance) drawChart(chartInstance.data, chartInstance.options.plugins.title.text);
      });

      renderUsers();
      showOverallLineChart();
    </script>
  </body>
  </html>
<?php
} else {
  echo '<script>window.location = "adminLogin.php";</script>';
}
?>