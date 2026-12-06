<?php
session_start();
include "connection.php";

if (isset($_SESSION["a"])) {
?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <title>Add Units || LMS Dashboard</title>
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
                            <h5 class="mb-0">➕ Add New Units</h5>
                        </div>

                        <div class="card-body">
                           
                            <div class="mb-3">
                                <label class="form-label">Unit Name </label>
                                <input type="text" class="form-control" id="unit"
                                    placeholder="Enter Your Subject Here...">
                            </div>

                            <?php
                            $Subject_rs = Database::search("SELECT * FROM `subject`");
                            $Subject_num = $Subject_rs->num_rows;
                            ?>
                            <div class="mb-3">
                                <label class="form-label">Subject</label>
                                <select class="form-select" id="sub">
                                    <option value="0">Select Subject</option>
                                    <?php
                                    for ($y = 0; $y < $Subject_num; $y++) {
                                        $subject_data = $Subject_rs->fetch_assoc();
                                    ?>
                                        <option value="<?php echo $subject_data["Subjectid"]; ?>"><?php echo $subject_data["Name"]; ?></option>
                                    <?php
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="card-footer d-flex justify-content-between">
                                <button type="submit" class="btn btn-success" onclick="addunit();">💾 Submit</button>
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