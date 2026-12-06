<?php
session_start();
include "connection.php";

$Yid = $_GET["Yid"];

if (isset($_SESSION["a"])) {
?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width,initial-scale=1.0">
        <title>Recoding List || LMS Dashboard</title>
        <link href="css/bootstrap.css" rel="stylesheet">
        <link rel="icon" href="Resources/logo.png" />
    </head>

    <body>
        <div class="container mt-5">
            <div class="row justify-content-center">
                <div class="col-md-12">
                    <div class="card shadow-sm">

                        <!-- Error Message -->
                        <div class="col-12 d-none" id="editdiv">
                            <div class="alert alert-danger" role="alert" id="editmsg"></div>
                        </div>

                        <?php
                        $year_rs = Database::search("SELECT * FROM `year` WHERE `Yearid` = '" . $Yid . "'");
                        $year_data = $year_rs->fetch_assoc();
                        ?>

                        <!-- Header -->
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">📅 <?php echo $year_data["year"]; ?> Recoding List</h5>
                        </div>

                        <?php
                        // Fetch all tasks for this user
                        $Recording_rs = Database::search("SELECT * FROM `recoding`
                    INNER JOIN `year` ON `recoding`.`year_Yearid` = `year`.`Yearid`
                    WHERE `year`.`Yearid` = '" . $Yid . "'");

                        $recording_num = $Recording_rs->num_rows;
                        ?>

                        <!-- Body -->
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>#</th>
                                            <th>Title</th>
                                            <th>Recording URL</th>
                                            <th>Recording Date</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if ($recording_num == 0) {
                                            echo "<tr><td colspan='5' class='text-danger fw-bold text-center'>Can't Find Recording This Year.</td></tr>";
                                        } else {
                                            $i = 1;
                                            while ($RecodingData = $Recording_rs->fetch_assoc()) {
                                        ?>
                                                <tr>
                                                    <td><?php echo $i; ?></td>
                                                    <td><?php echo $RecodingData["title"]; ?></td>
                                                    <td><?php echo $RecodingData["recodingUrl"]; ?></td>
                                                    <td><?php echo $RecodingData["date"]; ?></td>
                                                    <td onclick="Rstatus(<?php echo $RecodingData['idrecoding']; ?>);">
                                                        <?php
                                                        if ($RecodingData["status_Statusid"] == 1) {
                                                        ?>
                                                            <span class="badge bg-success">Active</span>
                                                        <?php
                                                        } else if ($RecodingData["status_Statusid"] == 2) {
                                                        ?>
                                                            <span class="badge bg-danger">Inactive</span>
                                                        <?php
                                                        }
                                                        ?>

                                                    </td>
                                                    <td><button class="btn btn-sm btn-warning" onclick="window.location='editRecording.php?Recid=<?php echo $RecodingData['idrecoding'] ?>'">Edit</button></td>
                                                </tr>
                                        <?php
                                                $i++;
                                            }
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>

                            <!-- Buttons -->
                            <div class="d-flex justify-content-between mt-3">
                                <button type="button" class="btn btn-info text-light" onclick="window.location='addRecode.php?Yid=<?php echo $Yid; ?>'">➕ Add</button>
                                <button class="btn btn-warning text-light" onclick="window.print();">🖨️ Print</button>
                                <a href="PaperDiscusiionmange.php" class="btn btn-secondary">⬅ Back</a>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <script src="js/bootstrap.bundle.js"></script>
        <script src="js/script.js"></script>
    </body>

    </html>
<?php
} else {
?>
    <script>
        window.location = "adminLogin.php";
    </script>
<?php
}
?>