<?php
session_start();
if (isset($_SESSION["a"])) {
    include "connection.php";
?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width,initial-scale=1.0">
        <title>Paper Discusion Mangement || LMS Dashboard</title>
        <link href="css/bootstrap.css" rel="stylesheet">
        <link href="css/AdminPanel.css" rel="stylesheet">
        <link rel="icon" href="Resources/logo.png" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">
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
                        <h4 class="mb-0">💽 Paper Discusion Mangement</h4>
                        <div class="mx-3 flex-grow-1 d-flex justify-content-center">
                            <input type="text" class="form-control w-50" placeholder="Search Year ...." id="searchTask" oninput="RecordYearSearch();">
                        </div>                       
                    </div>

                    <?php
                    // Fetch tasks joined with user info
                    $year_rs = Database::search("SELECT * FROM `year` ORDER BY `Yearid` DESC ");
                    $year_num = $year_rs->num_rows;
                    ?>

                    <!-- User Table -->
                    <div class="card shadow-sm" id="viewArea">
                        <div class="card-body">
                            <?php
                            if ($year_num == 0) {
                                echo "<p class='text-danger fw-bold text-center'>No  Years found.</p>";
                            } else {

                            ?>
                                <table class="table table-striped table-hover">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>#</th>
                                            <th>A/L Year</th>
                                            <th>Check User Recordings</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbh">
                                        <?php
                                        $i = 1;
                                        while ($yaerData = $year_rs->fetch_assoc()) {
                                        ?>
                                            <tr>
                                                <td><?php echo $i; ?></td>
                                                <td><?php echo $yaerData["year"]; ?></td>
                                                <td>
                                                    <button class='btn btn-sm btn-info' onclick="window.location='YearRecordList.php?Yid=<?php echo $yaerData['Yearid']; ?>'">Click Here To Mange Recorde</button>
                                                </td>
                                            </tr>
                                        <?php
                                            $i++;
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            <?php } ?>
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