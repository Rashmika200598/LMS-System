<?php
include "connection.php";
session_start();

if (isset($_SESSION["a"])) {
?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width,initial-scale=1.0">
        <title>Admin Panel | OTP Generator</title>
        <link rel="icon" href="Resources/logo.png" />
        <link href="css/bootstrap.css" rel="stylesheet">
        <link href="css/AdminPanel.css" rel="stylesheet">
    </head>

    <body>
        <div class="container-fluid">
            <div class="row">

                <div class="col-12 d-none" id="editdiv">
                    <div class="alert alert-danger" role="alert" id="editmsg"></div>
                </div>

                <?php include "sidebar.php"; ?>

                <!-- Main Content -->
                <div class="col-md-10 p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="mb-0">🔐 Recoding Security</h4>
                    </div>

                    <?php
                    $OTP_rs = Database::search("SELECT * FROM `otpcode`");
                    $OTP_data = $OTP_rs->fetch_assoc();
                    ?>

                    <!-- OTP Generator Card -->
                    <div class="row justify-content-center mb-4">
                        <div class="col-md-6">
                            <div class="card shadow p-4 text-center">
                                <h4 class="mb-3 fw-bold">6‑Digit OTP Generator</h4>

                                <!-- OTP Display -->
                                <div id="otpBox" class="display-5 fw-bold text-primary mb-3"><?php echo $OTP_data["OTP"]; ?></div>

                                <!-- Buttons -->
                                <div class="d-flex justify-content-center gap-2">
                                    <button class="btn btn-success" onclick="generateOTP()">Generate</button>
                                    <button class="btn btn-outline-secondary" onclick="copyOTP()">Copy</button>
                                </div>

                                <!-- Copy status -->
                                <div id="copyStatus" class="mt-3 text-muted"></div>
                            </div>
                        </div>
                    </div>                    

                    <!-- Extra Labels for Existing Codes -->
                    <div class="card shadow-sm p-3">
                        <h5 class="fw-bold mb-3">Existing Codes</h5>
                        <div class="form-check form-switch mb-2">
                            <?php
                            if ($OTP_data["status_Statusid"] == 1) {
                            ?>
                                <span class="badge bg-success me-2" onclick="OTstatus(<?php echo $OTP_data['idOTPCode']; ?>);">Active</span>
                            <?php
                            } else if ($OTP_data["status_Statusid"] == 2) {
                            ?>
                                <span class="badge bg-danger me-2" onclick="OTstatus(<?php echo $OTP_data['idOTPCode']; ?>);">Inactive</span>
                            <?php
                            }
                            ?>
                            <span class="text-muted small">
                                <?php echo htmlspecialchars($OTP_data["OTP"]); ?>
                                <?php
                                if ($OTP_data["status_Statusid"] == 1) {
                                    echo '<span class="text-success small">(Enabled)</span>';
                                } else if ($OTP_data["status_Statusid"] == 2) {
                                    echo '<span class="text-danger small">(Disabled)</span>';
                                }
                                ?>
                            </span>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    
        <script src="js/bootstrap.js"></script>
        <script src="js/script.js"></script>
    </body>

    </html>
<?php
} else {
    echo "<script>window.location = 'adminLogin.php';</script>";
}
?>