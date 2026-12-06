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
        <title>Add Recording || LMS Dashboard</title>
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
                            <h5 class="mb-0">➕ Add New Recording</h5>
                        </div>

                        <div class="card-body">

                            <div class="mb-3">
                                <label class="form-label">Title </label>
                                <input type="text" class="form-control" id="tit"
                                    placeholder="Add Title For Recording here....">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Recording URL </label>
                                <input type="text" class="form-control" id="RURL"
                                    placeholder="Add Recoding URL here....">
                            </div>
                           
                            <div class="mb-3">
                                <label class="form-label">Recording Date </label>
                                <input type="date" class="form-control" id="RD" >
                            </div>

                            <div class="card-footer d-flex justify-content-between">
                                <button type="submit" class="btn btn-success" onclick="addRecoding(<?php echo $Yid; ?>);">💾 Submit</button>
                                <a href="YearRecordList.php?Yid=<?php echo $Yid; ?>" class="btn btn-secondary">⬅ Back</a>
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