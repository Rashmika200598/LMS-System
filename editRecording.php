<?php
session_start();
include "connection.php";

$RecordId = $_GET["Recid"];

if (isset($_SESSION["a"])) {
?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width,initial-scale=1.0">
        <title>Edit Recordings || LMS Dashboard</title>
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
                            <h5 class="mb-0">✏️ Edit Recording Details</h5>
                        </div>

                        <div class="card-body">

                            <?php
                            $recoding_rs = Database::search("SELECT * FROM `recoding`  WHERE `idrecoding` = '" . $RecordId . "' ");
                            $recoding_data = $recoding_rs->fetch_assoc();
                            ?>

                            <div class="mb-3">
                                <label class="form-label">Title </label>
                                <input type="text" class="form-control" id="tit"
                                    placeholder="<?php echo $recoding_data["title"]; ?>">
                            </div>

                             <div class="mb-3">
                                <label class="form-label">Recoding URL </label>
                                <input type="text" class="form-control" id="RURL"
                                    placeholder="<?php echo $recoding_data["recodingUrl"]; ?>">
                            </div>
                            <?php
                            $Year_rs = Database::search("SELECT * FROM `year`");
                            $year_num = $Year_rs->num_rows;
                            ?>

                            <div class="mb-3">
                                <label class="form-label">Year</label>
                                <select class="form-select" id="year">
                                    <?php
                                    for ($y = 0; $y < $year_num; $y++) {
                                        $Year_data = $Year_rs->fetch_assoc();
                                    ?>
                                        <option value="<?php echo $Year_data["Yearid"]; ?>" <?php if ($recoding_data["year_Yearid"] == $Year_data["Yearid"]) echo "selected"; ?>><?php echo $Year_data["year"]; ?></option>
                                    <?php
                                    }
                                    ?>
                                </select>
                            </div>

                             <div class="mb-3">
                                <label class="form-label">Recoding Date </label>
                                <input type="date" class="form-control" id="RD"
                                    value="<?php echo $recoding_data["date"]; ?>">
                            </div>

                            <div class="card-footer d-flex justify-content-between">
                                <button type="submit" class="btn btn-success" onclick="EditRecorde('<?php echo $RecordId; ?>');">💾 Save Changes</button>
                                <a href="YearRecordList.php?Yid=<?php echo $recoding_data["year_Yearid"];  ?>" class="btn btn-secondary">⬅ Back</a>                                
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