<?php
session_start();
include "connection.php";

if (isset($_SESSION["a"])) {
?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width,initial-scale=1.0">
        <title>Add Tasks || LMS Dashboard</title>
        <link href="css/bootstrap.css" rel="stylesheet">
        <link rel="icon" href="Resources/logo.png" />
    </head>

    <body>
        <div class="container mt-5">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6">
                    <div class="card shadow-sm">

                        <div class="col-12 d-none" id="editsubdiv">
                            <div class="alert alert-danger" role="alert" id="editsub"></div>
                        </div>

                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">➕ Add New Tasks</h5>
                        </div>

                        <div class="card-body">

                            <div class="mb-3">
                                <label class="form-label">Task Name </label>
                                <input type="text" class="form-control" id="Tname"
                                    placeholder="Enter Your Tasks Here...">
                            </div>

                            <?php
                            $unit_rs = Database::search("SELECT * FROM `sub_unit`");
                            $unit_num = $unit_rs->num_rows;
                            ?>
                            <div class="mb-3">
                                <label class="form-label">Unit</label>
                                <select class="form-select" id="unit">
                                    <option value="0">Select Unit</option>
                                    <?php
                                    for ($y = 0; $y < $unit_num; $y++) {
                                        $unit_data = $unit_rs->fetch_assoc();
                                    ?>
                                        <option value="<?php echo $unit_data["SubUnitid"]; ?>"><?php echo $unit_data["name"]; ?></option>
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
                                <label class="form-label">Year</label>
                                <select class="form-select" id="year">
                                    <option value="0">Select Year</option>
                                    <?php
                                    for ($z = 0; $z < $year_num; $z++) {
                                        $year_data = $year_rs->fetch_assoc();
                                    ?>
                                        <option value="<?php echo $year_data["Yearid"]; ?>"><?php echo $year_data["year"]; ?></option>
                                    <?php
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Dead Line Date </label>
                                <input type="date" class="form-control" id="Dd"
                                    placeholder="Enter Your Dead Line Date Here...">
                            </div>

                              <div class="mb-3">
                                <label class="form-label">Dead Line Time </label>
                                <input type="time" class="form-control" id="Dt"
                                    placeholder="Enter Your Dead Line Time Here...">
                            </div>

                            <div class="card-footer d-flex justify-content-between">
                                <button type="submit" class="btn btn-success" onclick="addTasksP();">💾 Submit</button>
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