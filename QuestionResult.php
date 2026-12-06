<?php 
include "header.php"; 
include "connection.php"; 
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>LMS | Performance Result</title>
    <link href="https://cdn.npmmirror.com/bootstrap/5.3.3/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        :root {
            --accent: #00f2ff; 
            --glass-bg: rgba(255, 255, 255, 0.03);
            --glass-border: rgba(255, 255, 255, 0.1);
        }

        [data-bs-theme="light"] {
            --glass-bg: rgba(255, 255, 255, 0.7);
            --glass-border: rgba(0, 0, 0, 0.08);
            --accent: #0891b2;
        }

        body {
            background: radial-gradient(circle at top right, #0f172a, #020617);
            background-attachment: fixed;
            min-height: 100vh;
            transition: 0.5s ease;
        }

        [data-bs-theme="light"] body {
            background: radial-gradient(circle at top right, #f1f5f9, #cbd5e1);
        }

        /* 💎 Liquid Glass Card */
        .glass-card {
            background: var(--glass-bg);
            backdrop-filter: blur(25px) saturate(200%);
            -webkit-backdrop-filter: blur(25px) saturate(200%);
            border: 1px solid var(--glass-border);
            border-radius: 35px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.5);
            padding: 3.5rem;
            margin-top: 2rem;
        }

        .chart-container {
            position: relative;
            width: 300px;
            height: 300px;
            margin: 0 auto;
        }

        .chart-center-text {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 2.8rem;
            font-weight: 900;
            color: var(--accent);
            text-shadow: 0 0 20px rgba(0, 242, 255, 0.5);
        }

        .t1 {
            text-transform: uppercase;
            letter-spacing: 4px;
            background: linear-gradient(to right, #fff, var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 800;
        }

        .btn-action {
            border-radius: 15px;
            padding: 12px 28px;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.85rem;
            transition: 0.3s;
        }

        .btn-action:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 242, 255, 0.2);
        }

        @media print {
            .no-print { display: none !important; }
            body { background: white; color: black; }
            .glass-card { border: none; box-shadow: none; backdrop-filter: none; }
        }
    </style>
</head>

<body>
    <?php
    if (isset($_SESSION["u"])) {
        // Fetch data from GET
        $CorrectCount = isset($_GET["Cont"]) ? (int)$_GET["Cont"] : 0;
        $Tid = isset($_GET["Tid"]) ? $_GET["Tid"] : 0;

        // Configuration
        $totalQuestions = 10; // Adjust if your tasks have different totals
        $percentage = ($CorrectCount / $totalQuestions) * 100;
        $wrongPercentage = 100 - $percentage;

        // Date Logic
        $d = new DateTime();
        $tz = new DateTimeZone("Asia/Colombo");
        $d->setTimezone($tz);
        $date = $d->format("Y-m-d H:i:s");

        // Database Check & Insert
        $DailyTaskChek = Database::search("SELECT * FROM `usertask` WHERE `User_TNo` = '" . $_SESSION["u"]["TNo"] . "' AND `tasks_Tid` = '" . $Tid . "'");
        if ($DailyTaskChek->num_rows == 0) {
            Database::iud("INSERT INTO `usertask`(`User_TNo`,`tasks_Tid`,`date_complete`,`Prograss`,`Usstatus_Statusid`) VALUES('" . $_SESSION["u"]["TNo"] . "','" . $Tid . "','" . $date . "','" . $percentage . "','1') ");
        }
        ?>

        <div class="container py-5">
            <h2 class="text-center mb-4 t1">Progress Report</h2>
            
            <div class="glass-card mx-auto text-center" style="max-width: 600px;">
                <div class="chart-container">
                    <canvas id="resultChart"></canvas>
                    <div class="chart-center-text"><?php echo $percentage; ?>%</div>
                </div>

                <div class="row mt-5 justify-content-center">
                    <div class="col-auto d-flex align-items-center gap-2">
                        <span style="width:12px; height:12px; background:#00f2ff; border-radius:3px; display:inline-block;"></span>
                        <span class="fw-bold opacity-75">Correct: <?php echo $CorrectCount; ?></span>
                    </div>
                    <div class="col-auto d-flex align-items-center gap-2">
                        <span style="width:12px; height:12px; background:#ff3366; border-radius:3px; display:inline-block;"></span>
                        <span class="fw-bold opacity-75">Incorrect: <?php echo ($totalQuestions - $CorrectCount); ?></span>
                    </div>
                </div>

                <div class="mt-5 d-flex flex-wrap justify-content-center gap-3 no-print">
                    <button class="btn btn-action btn-outline-info" onclick="window.print();">
                        <i class="bi bi-printer me-2"></i> Print Report
                    </button>
                    <button class="btn btn-action btn-danger" onclick="generatePDF();">
                        <i class="bi bi-file-pdf me-2"></i> Export PDF
                    </button>
                    <button class="btn btn-action btn-warning text-dark" onclick="window.location.href='home.php'">
                        <i class="bi bi-house me-2"></i> Dashboard
                    </button>
                </div>
            </div>
        </div>

    <?php 
    } else {
        echo "<div class='container py-5 text-center'><div class='glass-card d-inline-block px-5'><h4 class='text-danger fw-bold'>Please Login First</h4></div></div>";
    }
    include "footer.php"; 
    ?>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

    <script>
        // Use DOMContentLoaded to ensure Canvas is ready
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('resultChart').getContext('2d');
            
            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: ['Correct', 'Incorrect'],
                    datasets: [{
                        data: [<?php echo $percentage; ?>, <?php echo $wrongPercentage; ?>],
                        backgroundColor: ['#00f2ff', '#ff3366'],
                        hoverOffset: 20,
                        borderWidth: 0,
                        borderRadius: 8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '85%',
                    plugins: {
                        legend: { display: false },
                        tooltip: { 
                            backgroundColor: 'rgba(0,0,0,0.8)',
                            padding: 12,
                            cornerRadius: 10
                        }
                    }
                }
            });
        });

        // PDF Export Logic
        async function generatePDF() {
            const { jsPDF } = window.jspdf;
            const pdf = new jsPDF("p", "mm", "a4");
            const canvas = document.getElementById("resultChart");
            const chartImg = canvas.toDataURL("image/png");

            // PDF Background
            pdf.setFillColor(15, 23, 42); 
            pdf.rect(0, 0, 210, 297, 'F');

            // Header
            pdf.setTextColor(255, 255, 255);
            pdf.setFontSize(24);
            pdf.text("OFFICIAL PERFORMANCE REPORT", 105, 35, { align: "center" });

            // Chart
            pdf.addImage(chartImg, "PNG", 55, 55, 100, 100);
            
            // Percentage Text
            pdf.setTextColor(0, 242, 255);
            pdf.setFontSize(48);
            pdf.text("<?php echo $percentage; ?>%", 105, 110, { align: "center" });

            // Metadata
            pdf.setTextColor(200, 200, 200);
            pdf.setFontSize(14);
            pdf.text("Task ID: <?php echo $Tid; ?>", 105, 180, { align: "center" });
            pdf.text("Score: <?php echo $CorrectCount; ?> Out of <?php echo $totalQuestions; ?>", 105, 190, { align: "center" });
            pdf.text("Date: <?php echo $date; ?>", 105, 200, { align: "center" });

            pdf.save("Result_<?php echo $Tid; ?>.pdf");
        }
    </script>
</body>
</html>