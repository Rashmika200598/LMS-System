<?php include "connection.php" ?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>LMS System || SignUp & SignIn</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" href="Resources/logo.png" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --accent: #a855f7;
            --glass-bg: rgba(255, 255, 255, 0.05);
            --glass-border: rgba(255, 255, 255, 0.1);
            --body-bg: radial-gradient(circle at top right, #1e1b4b, #020617);
            --text-main: #ffffff;
        }

        [data-bs-theme="light"] {
            --accent: #2563eb;
            --glass-bg: rgba(255, 255, 255, 0.7);
            --glass-border: rgba(0, 0, 0, 0.08);
            --body-bg: radial-gradient(circle at top right, #eff6ff, #dbeafe);
            --text-main: #1e293b;
        }

        body {
            background: var(--body-bg);
            background-attachment: fixed;
            min-height: 100vh;
            color: var(--text-main);
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            overflow-x: hidden;
        }

        /* 🌓 Theme Toggle Button */
        .theme-btn {
            position: fixed;
            top: 25px;
            right: 25px;
            z-index: 1001;
            width: 50px;
            height: 50px;
            border-radius: 15px;
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
            border: 1px solid var(--glass-border);
            color: var(--accent);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
        }

        /* 💎 Glass Card */
        .glass-card {
            background: var(--glass-bg);
            backdrop-filter: blur(20px) saturate(160%);
            -webkit-backdrop-filter: blur(20px) saturate(160%);
            border: 1px solid var(--glass-border);
            border-radius: 35px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        /* 🖼️ Left Side Animation */
        .img-float {
            animation: floating 6s ease-in-out infinite;
            filter: drop-shadow(0 20px 30px rgba(0,0,0,0.3));
        }

        @keyframes floating {
            0% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-25px) rotate(2deg); }
            100% { transform: translateY(0px) rotate(0deg); }
        }

        .title1 {
            font-weight: 800;
            background: linear-gradient(to right, var(--text-main), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .title2 {
            color: var(--accent);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Form Controls */
        .lb {
            background: rgba(255, 255, 255, 0.05) !important;
            border: 1px solid var(--glass-border) !important;
            border-radius: 12px !important;
            color: var(--text-main) !important;
            padding: 10px 15px;
        }
        [data-bs-theme="light"] .lb { background: rgba(0, 0, 0, 0.03) !important; }

        .btn-accent {
            background: var(--accent);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 12px;
            font-weight: 600;
            transition: 0.3s;
        }
        .btn-accent:hover {
            transform: scale(1.02);
            box-shadow: 0 0 20px var(--accent);
            color: white;
        }

        .a1 { color: var(--accent); text-decoration: none; font-weight: 600; cursor: pointer; }
    </style>
</head>

<body>

    <button class="theme-btn" onclick="toggleTheme()">
        <i class="bi bi-moon-stars-fill" id="themeIcon"></i>
    </button>

    <div class="container-fluid vh-100 d-flex align-items-center">
        <div class="container">
            <div class="row g-0 glass-card overflow-hidden">
                
                <div class="col-lg-5 d-none d-lg-flex flex-column align-items-center justify-content-center p-5 border-end border-white border-opacity-10">
                    <img src="Resources/logo.png" class="img-float mb-4" width="200" alt="LMS Logo">
                    <h1 class="title1 text-center">Welcome our LMS System</h1>
                    <p class="text-center opacity-75 mt-3">Join our community of learners and master new skills with our advanced LMS platform.</p>
                </div>

                <div class="col-12 col-lg-7 p-4 p-md-5">
                    
                    <div class="text-center mb-4">
                        <h3 class="title1 d-lg-none">Welcome To Learning!</h3>
                    </div>

                    <div class="col-12 d-none" id="SignUpBox">
                        <div class="row g-3">
                            <div class="col-12"><p class="title2 h4">Sign Up</p></div>
                            
                            <div class="col-12 d-none" id="msgdiv">
                                <div class="alert alert-danger lb" role="alert" id="msg"></div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label small">A/L Year</label>
                                <select id="year" class="form-select lb">
                                    <option value="0">Select</option>
                                    <?php
                                    $Exam_year_rs = Database::search("SELECT * FROM `year` ");
                                    while($Exam_year_data = $Exam_year_rs->fetch_assoc()) {
                                        echo "<option value='".$Exam_year_data["Yearid"]."'>".$Exam_year_data["year"]."</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label small">Username</label>
                                <input type="text" class="form-control lb" id="userName">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small">First Name</label>
                                <input type="text" class="form-control lb" id="fname">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small">Last Name</label>
                                <input type="text" class="form-control lb" id="lname">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small">Password</label>
                                <input type="password" class="form-control lb" id="password">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small">Confirm</label>
                                <input type="password" class="form-control lb" id="cpassword">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small">Mobile</label>
                                <input type="tel" class="form-control lb" id="mobile">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small">Email</label>
                                <input type="email" class="form-control lb" id="email">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small">Gender</label>
                                <select id="gender" class="form-select lb">
                                    <option value="0">Select</option>
                                    <?php
                                    $rs = Database::search("SELECT * FROM `gender` ");
                                    while($data = $rs->fetch_assoc()) {
                                        echo "<option value='".$data["Gid"]."'>".$data["Name"]."</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small">NIC</label>
                                <input type="text" class="form-control lb" id="nic">
                            </div>

                            <div class="col-12 mt-4">
                                <button class="btn-accent w-100" onclick="signUp();">Create Account</button>
                                <p class="text-center mt-3">Already have an account? <a class="a1" onclick="changeView();">Login</a></p>
                            </div>
                        </div>
                    </div>

                    <div class="col-12" id="signInBox">
                        <div class="row g-4">
                            <div class="col-12"><p class="title2 h4">Sign In</p></div>
                            
                            <div class="col-12 d-none" id="msgdiv2">
                                <div class="alert alert-danger lb" role="alert" id="msg2"></div>
                            </div>

                            <?php
                            $UserName = $_COOKIE["userName"] ?? "";
                            $password = $_COOKIE["password"] ?? "";
                            ?>

                            <div class="col-12">
                                <label class="form-label">Username</label>
                                <input type="text" class="form-control lb" id="UserName2" value="<?php echo $UserName; ?>">
                            </div>

                            <div class="col-12">
                                <label class="form-label">Password</label>
                                <div class="input-group">
                                    <input type="password" class="form-control lb border-end-0" id="password2" value="<?php echo $password; ?>">
                                    <button class="btn lb border-start-0" type="button" onclick="showPassword();">
                                        <i class="bi bi-eye-fill" id="btn1"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="col-12 d-flex justify-content-between">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="rememberMe">
                                    <label class="form-check-label small">Remember Me</label>
                                </div>
                                <a class="a1 small" onclick="foget_password_Model();">Forgot Password?</a>
                            </div>

                            <div class="col-12">
                                <button class="btn-accent w-100 py-3" onclick="signIn();">Login Account</button>
                            </div>
                            <div class="col-12">
                                <button class="btn btn-outline-secondary w-100 border-2" style="border-radius: 12px;" onclick="changeView();">New User? Create Account</button>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="forgotPasswordModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content glass-card p-3">
                <div class="modal-header border-0">
                    <h5 class="modal-title title2">Reset Password</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div id="forgot-step-1">
                        <input type="email" id="forgot-email" class="form-control lb mb-3" placeholder="Email Address">
                        <button class="btn-accent w-100" onclick="forgotPassword();">Send Code</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/script.js"></script>
    <script>
        function toggleTheme() {
            const html = document.documentElement;
            const icon = document.getElementById('themeIcon');
            if (html.getAttribute('data-bs-theme') === 'dark') {
                html.setAttribute('data-bs-theme', 'light');
                icon.classList.replace('bi-moon-stars-fill', 'bi-sun-fill');
            } else {
                html.setAttribute('data-bs-theme', 'dark');
                icon.classList.replace('bi-sun-fill', 'bi-moon-stars-fill');
            }
        }
    </script>
</body>
</html>