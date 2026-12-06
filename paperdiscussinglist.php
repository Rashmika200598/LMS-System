<?php
include "header.php";
include "connection.php";

if (isset($_SESSION["u"])) {

    // Check if OTP was submitted
    if (isset($_POST["otp"])) {
        $enteredOtp = $_POST["otp"];
        $otp_rs = Database::search("SELECT * FROM `otpcode` WHERE `status_Statusid` = '1' LIMIT 1");
        $otp_data = $otp_rs->fetch_assoc();

        if ($otp_data && $enteredOtp == $otp_data["OTP"]) {
            $otpVerified = true;
        } else {
            ?>
            <script> 
              window.location = "home.php";
            </script>
            <?php
            exit();
        }
    } else {
        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
          <meta charset="utf-8">
          <meta name="viewport" content="width=device-width, initial-scale=1">
          <title>Enter OTP</title>
          <link href="css/bootstrap.css" rel="stylesheet">
          <style>
            :root {
                --accent: #8b5cf6;
                --glass-bg: rgba(255, 255, 255, 0.05);
                --glass-border: rgba(255, 255, 255, 0.1);
                --text-main: #ffffff;
            }
            [data-bs-theme="light"] {
                --glass-bg: rgba(255, 255, 255, 0.7);
                --glass-border: rgba(0, 0, 0, 0.08);
                --text-main: #1f2937;
            }
            body {
              background: radial-gradient(circle at top right, #1e1b4b, #0f172a);
              min-height: 100vh;
              display: flex;
              align-items: center;
              justify-content: center;
              font-family: 'Inter', system-ui, sans-serif;
              color: var(--text-main);
            }
            .glass-card {
              background: var(--glass-bg);
              backdrop-filter: blur(16px) saturate(180%);
              -webkit-backdrop-filter: blur(16px) saturate(180%);
              border: 1px solid var(--glass-border);
              border-radius: 24px;
              box-shadow: 0 10px 40px rgba(0,0,0,0.2);
              max-width: 400px;
              width: 100%;
              transition: all 0.3s ease;
            }
            .otp-title { font-weight: 800; color: var(--accent); }
            .btn-accent {
              background: var(--accent);
              border: none;
              color: white;
              font-weight: 600;
              border-radius: 12px;
              padding: 12px;
              transition: 0.3s;
            }
            .btn-accent:hover {
              filter: brightness(1.1);
              transform: translateY(-2px);
              box-shadow: 0 5px 15px rgba(139, 92, 246, 0.4);
            }
            .glass-input {
              background: rgba(0,0,0,0.05);
              border: 1px solid var(--glass-border);
              color: var(--text-main);
              border-radius: 12px;
              text-align: center;
            }
          </style>
        </head>
        <body>
          <div class="glass-card p-5">
            <h2 class="text-center mb-4 otp-title">🔒 Security Check</h2>
            <p class="text-center opacity-75 mb-4">Verification required to access recordings.</p>
            <form method="post">
              <input type="number" name="otp" class="form-control glass-input mb-3 py-3 fs-4 fw-bold" placeholder="Enter OTP" maxlength="6" required>
              <button type="submit" class="btn btn-accent w-100">Verify & Continue</button>
            </form>
          </div>
        </body>
        </html>
        <?php
        exit();
    }

    if (isset($otpVerified) && $otpVerified) {
        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
          <meta charset="utf-8">
          <meta name="viewport" content="width=device-width, initial-scale=1">
          <title>Recordings</title>
          <link href="css/bootstrap.css" rel="stylesheet">
          <style>
            :root {
                --accent: #8b5cf6;
                --glass: rgba(255, 255, 255, 0.05);
                --glass-border: rgba(255, 255, 255, 0.1);
            }
            [data-bs-theme="light"] {
                --glass: rgba(255, 255, 255, 0.6);
                --glass-border: rgba(0, 0, 0, 0.05);
            }
            body { 
                background: #0f172a; 
                color: var(--text-main);
                font-family: 'Inter', sans-serif;
            }
            .liquid-container { max-width: 900px; padding: 40px 20px; }
            
            .accordion-item {
              background: var(--glass) !important;
              backdrop-filter: blur(12px);
              border: 1px solid var(--glass-border) !important;
              border-radius: 18px !important;
              margin-bottom: 12px;
              overflow: hidden;
            }
            .accordion-button {
              background: transparent !important;
              color: var(--text-main) !important;
              font-weight: 700;
              padding: 20px;
            }
            .accordion-button:not(.collapsed) {
              color: var(--accent) !important;
              box-shadow: none;
            }
            .recording-inner-card {
                background: rgba(139, 92, 246, 0.05);
                border: 1px solid var(--glass-border);
                border-radius: 15px;
                padding: 20px;
                transition: 0.3s;
            }
            .recording-inner-card:hover {
                background: rgba(139, 92, 246, 0.1);
            }
            .section-title {
                font-weight: 800;
                background: linear-gradient(to right, #a78bfa, #8b5cf6);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
            }
          </style>
        </head>
        <body class="hBoday">
          <div class="container liquid-container">
            <h2 class="text-center mb-5 section-title">Paper Discussion Archives</h2>
            
            <div class="accordion" id="recordingsAccordion">
              <?php
              $RECODING_rs = Database::search("SELECT * FROM `recoding` WHERE `year_Yearid` = '" . $_SESSION["u"]["year_Yearid"] . "' AND `status_Statusid` = '1' ORDER BY `date` DESC");
              $Recodeing_num = $RECODING_rs->num_rows;

              if ($Recodeing_num > 0) {
                $i = 1;
                while ($Recodeing_data = $RECODING_rs->fetch_assoc()) {
                  $headingId = "heading" . $i;
                  $collapseId = "day" . $i;
              ?>
                  <div class="accordion-item shadow-sm">
                    <h2 class="accordion-header" id="<?php echo $headingId; ?>">
                      <button class="accordion-button <?php echo $i > 1 ? 'collapsed' : ''; ?>" type="button"
                        data-bs-toggle="collapse" data-bs-target="#<?php echo $collapseId; ?>"
                        aria-expanded="<?php echo $i == 1 ? 'true' : 'false'; ?>"
                        aria-controls="<?php echo $collapseId; ?>">
                        📅 <?php echo htmlspecialchars($Recodeing_data["date"]); ?>
                      </button>
                    </h2>
                    <div id="<?php echo $collapseId; ?>" class="accordion-collapse collapse <?php echo $i == 1 ? 'show' : ''; ?>"
                      aria-labelledby="<?php echo $headingId; ?>" data-bs-parent="#recordingsAccordion">
                      <div class="accordion-body">
                        <div class="recording-inner-card">
                          <h5 class="fw-bold mb-1 text-primary"><?php echo $Recodeing_data["title"]; ?></h5>
                          <p class="opacity-75 small mb-3">SFT Paper Discussion Video Feed</p>
                          <button class="btn btn-accent btn-sm px-4" onclick="recodewatch(<?php echo $Recodeing_data['idrecoding']; ?>);">
                            ▶ Play Recording
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
              <?php
                  $i++;
                }
              } else {
                echo "<div class='text-center glass-card p-4 mx-auto'><p class='text-danger fw-bold mb-0'>No recordings available for your year.</p></div>";
              }
              ?>
            </div>
          </div>

          <?php include "footer.php"; ?>
          <script src="js/script.js"></script>
        </body>
        </html>
        <?php
    }
} else {
  echo "<div class='vh-100 d-flex align-items-center justify-content-center'><p class='text-danger fw-bold h4'>Please Login First To Access Recordings.</p></div>";
}
?>