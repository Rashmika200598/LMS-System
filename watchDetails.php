<?php
session_start();
include "connection.php";
if (isset($_SESSION["a"])) {

    $recid   = $_GET["rec_id"];
    $user_id = $_GET["uid"];

    // Get user info
    $user_rs   = Database::search("SELECT `F_Name`,`L_Name` FROM `user` WHERE `TNo` = '" . $user_id . "'");
    $user_data = $user_rs->fetch_assoc();

    // Get video title
    $title_rs  = Database::search("SELECT `title` FROM `recoding` WHERE `idrecoding` = '" . $recid . "'");
    $title_data = $title_rs->fetch_assoc();

    // Get all watch logs for this user and recording
    $recordTimes_rs = Database::search("
        SELECT w.idwatch_log, w.recoding_idrecoding
        FROM watch_log w
        WHERE w.recoding_idrecoding = '" . $recid . "'
          AND w.user_TNo = '" . $user_id . "'
    ");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Watched Records Times || LMS System</title>
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <link href="css/bootstrap.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-4">
        <h2 class="mb-4 text-center">
            📺 <?php echo $user_data["F_Name"] . " " . $user_data["L_Name"]; ?>
            Watched <?php echo $title_data["title"]; ?> Records
        </h2>

        <div class="card shadow-sm">
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Time Start</th>
                            <th>Time End</th>
                            <th>Duration (seconds)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $i = 1;
                        if ($recordTimes_rs->num_rows > 0) {
                            while ($recTimeData = $recordTimes_rs->fetch_assoc()) {
                                // Get watch time duration rows for this watch log
                                $watchLoging_rs = Database::search("
                                    SELECT time_start, time_end
                                    FROM watch_time_duration
                                    WHERE watch_log_idwatch_log = '" . $recTimeData["idwatch_log"] . "'
                                ");

                                while ($atchLogin_data = $watchLoging_rs->fetch_assoc()) {
                                    $start = $atchLogin_data["time_start"];
                                    $end   = $atchLogin_data["time_end"];
                                    $duration = "";
                                    if (!empty($start) && !empty($end)) {
                                        $duration = strtotime($end) - strtotime($start);
                                    }
                                    ?>
                                    <tr>
                                        <td><?php echo $i; ?></td>
                                        <td><?php echo $start; ?></td>
                                        <td><?php echo $end; ?></td>
                                        <td><?php echo $duration; ?></td>
                                    </tr>
                                    <?php
                                    $i++;
                                }
                            }
                        } else {
                            echo "<tr><td colspan='4' class='text-center'>No watch records found</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-3">
            <a href="javascript:history.back()" class="btn btn-secondary">⬅️ Back</a>
        </div>
    </div>
    <script src="js/bootstrap.bundle.js"></script>
</body>
</html>
<?php
} else {
    echo "<script>window.location='adminLogin.php';</script>";
}
?>