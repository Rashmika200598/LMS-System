<?php
session_start();
if (isset($_SESSION["a"])) {
    include "connection.php";
    $pid = $_GET["pid"];

    $user_rs = Database::search("SELECT * FROM `user` WHERE `NIC` = '" . $pid . "' ");
    $user_data = $user_rs->fetch_assoc();


    $parent_rs = Database::search("SELECT * FROM `parent` INNER JOIN `parent_type` ON `parent`.`parent_type_Parentid`=`parent_type`.`Parentid` WHERE `user_TNo` = '" . $user_data["TNo"] . "'");
    $parent_num = $parent_rs->num_rows;
    $parent_data = $parent_rs->fetch_assoc();
?>

    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <title>Parent Details Viewer</title>
        <link href="css/bootstrap.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    </head>

    <body class="bg-light">
        <div class="container py-5">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="mb-0">👨‍👩‍👧 Parent Details</h3>
                <button class="btn btn-dark" onclick="window.print();">
                    <i class="bi bi-printer-fill"></i> Print
                </button>
            </div>

            <?php
            if ($parent_num == 1) {
            ?>
                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <h5 class="text-secondary"> Parent Name</h5>
                                <p class="fw-bold"><?php echo $parent_data["PName"]; ?></p>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <h5 class="text-secondary">Mobile</h5>
                                <p class="fw-bold"><?php echo $parent_data["PMobile"]; ?></p>
                            </div>

                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <h5 class="text-secondary">Parent Type</h5>
                                <p class="fw-bold"><?php echo $parent_data["type"]; ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            <?php
            } else {
                 echo "<p class='text-danger fw-bold text-center'>User Not Added gardient Details.</p>";
            }

            ?>


            <div class="d-flex justify-content-center mt-4">
                <a href="userMangemnt.php" class="btn btn-secondary">⬅ Back</a>
            </div>
        </div>

        <script src="js/bootstrap.bundle.js"></script>        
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
