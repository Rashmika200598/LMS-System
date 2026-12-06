<?php
session_start();
if (isset($_SESSION["a"])) {
?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width,initial-scale=1.0">
        <title>Track Viedio Reccords || LMS Dashboard</title>
        <link href="css/bootstrap.css" rel="stylesheet">
        <link href="css/AdminPanel.css" rel="stylesheet">
        <link rel="icon" href="Resources/logo.png" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">
    </head>

    <body>
        <div class="container-fluid">
            <div class="row">

                <!-- Alert Section -->
                <div class="col-12 d-none" id="editdiv">
                    <div class="alert alert-danger" role="alert" id="editmsg"></div>
                </div>

                <?php
                include "sidebar.php";
                include "connection.php";
                ?>

                <!-- Main Content -->
                <div class="col-md-10 p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <!-- Left: Heading -->
                        <h4 class="mb-0">💹📃 Track Watch Paper Discussion</h4>

                        <!-- Center: Search Bar -->
                        <div class="mx-3 flex-grow-1 d-flex justify-content-center">
                            <input type="text" class="form-control w-50" placeholder="Search Name, UserName or NIC..." id="searchUser" oninput="searchTackUser();">
                        </div>

                        <!-- Right: Print Button -->
                        <button class="btn btn-dark" onclick="printUserMangeResult();">
                            <i class="bi bi-printer-fill"></i> Print
                        </button>
                    </div>

                    <?php
                    $user_rs = Database::search("SELECT * FROM `user`WHERE `status_Statusid` = '1' ");
                    $user_num = $user_rs->num_rows;
                    ?>

                    <!--  List Labels -->
                    <div class="card shadow-sm">
                        <ul class="list-group list-group-flush" id='tb'>

                            <?php
                            $i = 1;
                            for ($x = 0; $x < $user_num; $x++) {
                                $user_data = $user_rs->fetch_assoc();
                            ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center mb-2" onclick="window.location='Trackviediouser.php?Uid=<?php echo $user_data['TNo'];  ?>'">
                                    <span><i class="bi bi-person-circle"></i> <?php echo $user_data["F_Name"]." ".$user_data["L_Name"]; ?></span>
                                    <span class="badge bg-success rounded-pill"><?php echo $user_data["TNo"]; ?></span>
                                </li>
                            <?php
                            }
                            ?>

                        </ul>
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