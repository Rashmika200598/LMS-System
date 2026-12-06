<?php
session_start();
include "connection.php";
if (isset($_SESSION["a"])) {

    $uid = $_GET["Uid"];

    $user_rs = Database::search("SELECT * FROM `user` WHERE `TNo` = '" . $uid . "'");
    $user_data = $user_rs->fetch_assoc();

    $wlog_rs = Database::search("SELECT r.idrecoding,
        r.title AS rec_title,
        COUNT(w.idwatch_log) AS watch_count,
        MIN(w.time) AS first_watch,
        MAX(w.time) AS last_watch
        FROM watch_log w
        INNER JOIN recoding r ON w.recoding_idrecoding = r.idrecoding
        WHERE w.user_TNo = '" . $uid . "'
        GROUP BY r.idrecoding
    ");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel ||User Watch Records</title>
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <link href="css/bootstrap.css" rel="stylesheet">
    <link rel="icon" href="Resources/logo.png" />
</head>
<body class="bg-light">
    <div class="container py-4">
        <h2 class="mb-4 text-center">📺 <?php echo $user_data["F_Name"] . " " . $user_data["L_Name"]; ?> Watch Records</h2>

        <div class="card shadow-sm">
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Video Title</th>
                            <th>Times Watched</th>
                            <th>See More</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if($wlog_rs->num_rows > 0){
                            $i = 1;
                        while ($wlog_data = $wlog_rs->fetch_assoc()) {
                        ?>
                            <tr>
                                <td><?php echo $i; ?></td>
                                <td><?php echo $wlog_data["rec_title"]; ?></td>
                                <td><?php echo $wlog_data["watch_count"]; ?></td>
                                <td>
                                    <button type="button" onclick="window.location='watchDetails.php?rec_id=<?php echo $wlog_data['idrecoding']; ?>&uid=<?php echo $uid; ?>'" 
                                       class="btn btn-sm btn-info">See More</button>
                                </td>
                            </tr>
                        <?php
                            $i++;
                        }
                        }else{
                             echo "<p class='text-danger fw-bold text-center'>Can't Find User Watch Record!...</p>";
                        }
                        
                        ?>
                    </tbody>
                </table>
            </div>
        </div>        
        <div class="mt-3">
            <a href="TWPD.php" class="btn btn-secondary">⬅️ Back</a>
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