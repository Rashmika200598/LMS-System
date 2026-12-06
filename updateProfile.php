<?php
include "header.php";
include "connection.php";
if (isset($_SESSION["u"])) {
    $UserName = $_SESSION["u"]["TNo"];
    $DetailsRs = Database::search("SELECT * FROM `user` INNER JOIN `gender` ON `user`.`gender_Gid` = `gender`.`Gid` WHERE `TNo`='" . $UserName . "' ");
    $imgRs = Database::search("SELECT * FROM `profile_img` WHERE  `user_TNo`='" . $UserName . "'");
    $parentRs = Database::search("SELECT * FROM `parent` WHERE `user_TNo`='" . $UserName . "' ");

    $user_details = $DetailsRs->fetch_assoc();
    $img_details = $imgRs->fetch_assoc();
    $Parent_details = $parentRs->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>LMS | Profile Settings</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="icon" href="Resources/logo.png" />

    <style>
        :root {
            --accent-color: #6366f1;
            --glass-bg: rgba(255, 255, 255, 0.05);
            --glass-border: rgba(255, 255, 255, 0.1);
        }

        [data-bs-theme="light"] {
            --glass-bg: rgba(0, 0, 0, 0.03);
            --glass-border: rgba(0, 0, 0, 0.08);
            --accent-color: #4f46e5;
        }

        body {
            background: radial-gradient(circle at top right, #1e1b4b, #0f172a);
            background-attachment: fixed;
            min-height: 100vh;
        }

        [data-bs-theme="light"] body {
            background: radial-gradient(circle at top right, #e0e7ff, #f8fafc);
        }

        /* 💎 Liquid Glass Container */
        .glass-container {
            background: var(--glass-bg);
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            border: 1px solid var(--glass-border);
            border-radius: 30px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
        }

        /* 🎨 Profile Image Styling */
        .profile-img-wrapper {
            position: relative;
            width: 150px;
            height: 150px;
            margin: 0 auto;
        }

        .profile-img-view {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 30px;
            border: 4px solid var(--accent-color);
            padding: 5px;
            background: var(--glass-bg);
        }

        .btn-update-img {
            background: var(--accent-color);
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 12px;
            font-size: 0.85rem;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-update-img:hover {
            transform: scale(1.05);
            box-shadow: 0 0 15px var(--accent-color);
        }

        /* 📝 Form Controls */
        .form-label {
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            opacity: 0.8;
            margin-bottom: 8px;
        }

        .glass-input {
            background: rgba(255, 255, 255, 0.05) !important;
            border: 1px solid var(--glass-border) !important;
            border-radius: 12px !important;
            color: inherit !important;
            padding: 12px !important;
        }

        .glass-input:focus {
            border-color: var(--accent-color) !important;
            box-shadow: 0 0 0 0.25 row-gap rgba(99, 102, 241, 0.25);
        }

        .section-header {
            border-left: 4px solid var(--accent-color);
            padding-left: 15px;
            margin: 30px 0 20px 0;
        }
    </style>
</head>

<body>

    <div class="container py-5">
        <div class="row justify-content-center">
            
            <div class="col-12 col-lg-10 col-xl-8">
                <div class="d-none mb-3" id="editdiv">
                    <div class="alert alert-danger glass-card" role="alert" id="editmsg"></div>
                </div>

                <div class="glass-container p-4 p-md-5">
                    
                    <div class="row g-4">
                        <div class="col-12 text-center border-bottom border-secondary border-opacity-25 pb-4 mb-2">
                            <div class="profile-img-wrapper mb-3">
                                <?php
                                $displayImg = empty($img_details["path"]) ? "Resources/new_user.svg" : $img_details["path"];
                                ?>
                                <img src="<?php echo $displayImg; ?>" class="profile-img-view shadow" id="img" />
                            </div>
                            <h3 class="fw-bold mb-1 text-uppercase"><?php echo $user_details["F_Name"] . " " . $user_details["L_Name"]; ?></h3>
                            <p class="text-secondary mb-3"><?php echo $UserName; ?></p>
                            
                            <input type="file" class="d-none" id="profileimage" accept="image/*" />
                            <label for="profileimage" class="btn-update-img" onclick="changeProfileImg();">
                                <i class="bi bi-camera-fill me-2"></i>Edit Photo
                            </label>
                        </div>

                        <div class="col-12">
                            <h5 class="section-header fw-bold">Personal Details</h5>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">First Name</label>
                                    <input type="text" class="form-control glass-input" value="<?php echo $user_details["F_Name"]; ?>" id="fname" />
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Last Name</label>
                                    <input type="text" class="form-control glass-input" value="<?php echo $user_details["L_Name"]; ?>" id="lname" />
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Mobile</label>
                                    <input type="text" class="form-control glass-input" value="<?php echo $user_details["Mobile"]; ?>" id="mobile" />
                                </div>
                                
                                <div class="col-md-6">
                                    <label class="form-label opacity-50">NIC (Disabled)</label>
                                    <input type="text" class="form-control glass-input opacity-50" value="<?php echo $user_details["NIC"]; ?>" disabled />
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label opacity-50">Gender</label>
                                    <input type="text" class="form-control glass-input opacity-50" value="<?php echo $user_details["Name"] ?>" disabled />
                                </div>
                            </div>

                            <h5 class="section-header fw-bold">Guardian Information</h5>
                            <div class="row g-3">
                                <div class="col-md-12">
                                    <label class="form-label">Parent Name</label>
                                    <input type="text" class="form-control glass-input" value="<?php echo $Parent_details["PName"] ?? ''; ?>" id="Pname" <?php echo empty($Parent_details["PName"]) ? '' : 'disabled'; ?> />
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Guardian Mobile</label>
                                    <input type="text" class="form-control glass-input" value="<?php echo $Parent_details["PMobile"] ?? ''; ?>" id="Pmobile" <?php echo empty($Parent_details["PMobile"]) ? '' : 'disabled'; ?> />
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Relationship</label>
                                    <select id="ptype" class="form-select glass-input" <?php echo !empty($Parent_details["parent_type_Parentid"]) ? 'disabled' : ''; ?>>
                                        <option value="0">Select Relation</option>
                                        <?php
                                        $rs = Database::search("SELECT * FROM `parent_type`");
                                        while ($data = $rs->fetch_assoc()) {
                                            $selected = ($Parent_details["parent_type_Parentid"] ?? 0) == $data["Parentid"] ? 'selected' : '';
                                            echo "<option value='{$data["Parentid"]}' {$selected}>{$data["type"]}</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>

                            <div class="col-12 mt-5 text-center">
                                <button class="btn btn-primary px-5 py-3 rounded-pill fw-bold shadow" onclick="upadateProfille();">
                                    <i class="bi bi-cloud-arrow-up-fill me-2"></i>Update My Profile
                                </button>
                                <div class="mt-3">
                                    <a href="home.php" class="text-decoration-none opacity-75 hover-opacity-100">
                                        <i class="bi bi-arrow-left me-1"></i> Back to Dashboard
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <?php include "footer.php"; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>

</html>
<?php
} else {
    echo "<div class='container mt-5 text-center'><div class='alert alert-warning glass-card d-inline-block p-4'>
            <h4 class='fw-bold text-danger'><i class='bi bi-exclamation-triangle-fill'></i> Access Denied</h4>
            <p class='mb-0'>Please Login First To Access Profile Settings.</p>
          </div></div>";
}
?>