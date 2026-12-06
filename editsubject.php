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
        <title>Edit Subject || LMS Dashboard</title>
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
                            <h5 class="mb-0">✏️ Edit Subject Details</h5>
                        </div>

                        <div class="card-body">

                            <?php
                            $subject_rs = Database::search("SELECT * FROM `subject`  WHERE `subject`.`Subjectid` = '" . $sid . "' ");
                            $subject_data = $subject_rs->fetch_assoc();
                            ?>

                            <div class="mb-3">
                                <label class="form-label">Subject </label>
                                <input type="text" class="form-control" id="sub"
                                    placeholder="<?php echo $subject_data["Name"]; ?>">
                            </div>

                            <?php
                            $Stream_rs = Database::search("SELECT * FROM `stream`");
                            $Stream_num = $Stream_rs->num_rows;
                            ?>
                            <div class="mb-3">
                                <label class="form-label">Stream</label>
                                <select class="form-select" id="stream">
                                    <?php
                                    for ($y = 0; $y < $Stream_num; $y++) {
                                        $Stream_data = $Stream_rs->fetch_assoc();
                                    ?>
                                        <option value="<?php echo $Stream_data["Sid"]; ?>" <?php if ($subject_data["stream_Sid"] == $Stream_data["Sid"]) echo "selected"; ?>><?php echo $Stream_data["SName"]; ?></option>
                                    <?php
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="card-footer d-flex justify-content-between">
                                <button type="submit" class="btn btn-success" onclick="EditSubject('<?php echo $sid; ?>');">💾 Save Changes</button>
                                <a href="adding_Subjects.php" class="btn btn-secondary">⬅ Back</a>                                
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