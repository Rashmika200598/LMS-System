<?php
session_start();
include "connection.php";

$TaskId = $_GET["Tid"];

if (isset($_SESSION["a"])) {
?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <title>Edit User || LMS Dashboard</title>
        <meta name="viewport" content="width=device-width,initial-scale=1.0">
        <link href="css/bootstrap.css" rel="stylesheet">
        <link rel="icon" href="Resources/logo.png" />
    </head>

    <body>
        <div class="container mt-5">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6">
                    <div class="card shadow-sm">

                        <div class="col-12 d-none" id="editdiv">
                            <div class="alert alert-danger" role="alert" id="editmsg"></div>
                        </div>

                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">✏️ Edit Task Details</h5>
                        </div>

                        <div class="card-body">

                            <?php
                            $Task_rs = Database::search("SELECT * FROM `tasks` 
                            INNER JOIN  `year` ON `tasks`.`year_Yearid` = `year`.`Yearid`
                            INNER JOIN  `sub_unit` ON `tasks`.`sub_unit_SubUnitid` = `sub_unit`.`SubUnitid` WHERE `tasks`.`Tid` = '" . $TaskId . "'");
                            $Task_data = $Task_rs->fetch_assoc();
                            ?>

                            <div class="mb-3">
                                <label class="form-label">Task Name</label>
                                <input type="text" class="form-control" id="taskname"
                                    value="<?php echo $Task_data["Name"]; ?>">
                            </div>

                            <?php
                            $unit_rs = Database::search("SELECT * FROM `sub_unit`");
                            $unit_num = $unit_rs->num_rows;
                            ?>
                            <div class="mb-3">
                                <label class="form-label">Unit</label>
                                <select class="form-select" id="unit">
                                    <?php
                                    for ($y = 0; $y < $unit_num; $y++) {
                                        $unit_data = $unit_rs->fetch_assoc();
                                    ?>
                                        <option value="<?php echo $unit_data["SubUnitid"]; ?>" <?php if ($Task_data["sub_unit_SubUnitid"] == $unit_data["SubUnitid"]) echo "selected"; ?>><?php echo $unit_data["name"]; ?></option>
                                    <?php
                                    }
                                    ?>
                                </select>
                            </div>

                            <?php
                            $year_rs = Database::search("SELECT * FROM `year`");
                            $year_num = $year_rs->num_rows;
                            ?>
                            <div class="mb-3">
                                <label class="form-label">A/L Year</label>
                                <select class="form-select" id="year">
                                    <?php
                                    for ($y = 0; $y < $year_num; $y++) {
                                        $year_data = $year_rs->fetch_assoc();
                                    ?>
                                        <option value="<?php echo $year_data["Yearid"]; ?>" <?php if ($Task_data["year_Yearid"] == $year_data["Yearid"]) echo "selected"; ?>><?php echo $year_data["year"]; ?></option>
                                    <?php
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Publish Date</label>
                                <input type="datetime" class="form-control"
                                    value="<?php echo $Task_data["Date_pulish"]; ?>" readonly>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Dead Line Date</label>
                                <input type="date" class="form-control" id="DeadDate"
                                    value="<?php echo $Task_data["End Date"]; ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Dead Line Time</label>
                                <input type="time" class="form-control" id="DeadTime"
                                    value="<?php echo $Task_data["Endtime"]; ?>" required>
                            </div>


                            <div class="d-flex justify-content-between">
                                <button type="submit" class="btn btn-success" onclick="SaveNewTask('<?php echo $TaskId; ?>');">💾 Save Changes</button>
                                <a href="OurTasks.php" class="btn btn-secondary">⬅ Back</a>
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