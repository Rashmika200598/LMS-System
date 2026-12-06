<?php
session_start();
include "connection.php";

$sid = $_GET["sid"];

if (isset($_SESSION["a"])) {
?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width,initial-scale=1.0">
        <title>Edit SubUnits || LMS Dashboard</title>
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
                            <h5 class="mb-0">✏️ Edit Sub Units Details</h5>
                        </div>

                        <div class="card-body">

                            <?php
                            $subUnit_rs = Database::search("SELECT * FROM `sub_unit`  WHERE `SubUnitid` = '" . $sid . "' ");
                            $subUnit_data = $subUnit_rs->fetch_assoc();
                            ?>

                            <div class="mb-3">
                                <label class="form-label">Sub Unit </label>
                                <input type="text" class="form-control" id="subU"
                                    placeholder="<?php echo $subUnit_data["name"]; ?>">
                            </div>

                            <?php
                            $Subject_rs = Database::search("SELECT * FROM `subject`");
                            $Subject_num = $Subject_rs->num_rows;
                            ?>
                            <div class="mb-3">
                                <label class="form-label">Subject</label>
                                <select class="form-select" id="subject">
                                    <?php
                                    for ($y = 0; $y < $Subject_num; $y++) {
                                        $Subject_data = $Subject_rs->fetch_assoc();
                                    ?>
                                        <option value="<?php echo $Subject_data["Subjectid"]; ?>" <?php if ($subUnit_data["subject_Subjectid"] == $Subject_data["Subjectid"]) echo "selected"; ?>><?php echo $Subject_data["Name"]; ?></option>
                                    <?php
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="card-footer d-flex justify-content-between">
                                <button type="submit" class="btn btn-success" onclick="Editunit('<?php echo $sid; ?>');">💾 Save Changes</button>
                                <a href="manageSubUnit.php" class="btn btn-secondary">⬅ Back</a>                                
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