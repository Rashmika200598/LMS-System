<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>LMS System || Admin Login</title>

    <link rel="stylesheet" href="css/bootstrap.css" />
    <link rel="stylesheet" href="css/SignIn&SignUp.css" />
    <link rel="icon" href="Resources/logo.png" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <style>
        /* 🎨 Theme Variables & Accent Color */
        :root {
            --accent: #00f2fe; /* Electric Cyan */
            --glass-bg: rgba(255, 255, 255, 0.05);
            --glass-border: rgba(255, 255, 255, 0.15);
            --text-main: #ffffff;
            --input-bg: rgba(0, 0, 0, 0.2);
        }

        /* 🌗 Adaptable Light Theme */
        [data-bs-theme="light"] {
            --glass-bg: rgba(255, 255, 255, 0.6);
            --glass-border: rgba(0, 0, 0, 0.08);
            --text-main: #1f2937;
            --input-bg: rgba(255, 255, 255, 0.8);
        }

        body.MBody {
            background: radial-gradient(circle at top left, #0f172a, #020617);
            background-attachment: fixed;
            min-height: 100vh;
            color: var(--text-main);
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            transition: all 0.4s ease;
        }

        /* 💎 Liquid Glass Card */
        .glass-card {
            background: var(--glass-bg);
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            border: 1px solid var(--glass-border);
            border-radius: 28px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            transition: transform 0.3s ease;
        }

        .glass-card:hover {
            transform: translateY(-5px);
        }

        /* 🎨 Accent Styles */
        .title-accent {
            font-weight: 800;
            background: linear-gradient(to right, #4facfe, var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .lb {
            background: var(--input-bg) !important;
            border: 1px solid var(--glass-border) !important;
            color: var(--text-main) !important;
            border-radius: 12px;
            padding: 12px;
        }

        .lb:focus {
            border-color: var(--accent) !important;
            box-shadow: 0 0 15px rgba(0, 242, 254, 0.3);
        }

        .btn-login {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: #000;
            font-weight: 700;
            border: none;
            border-radius: 12px;
            padding: 12px 30px;
            transition: 0.3s;
        }

        .btn-login:hover {
            transform: scale(1.03);
            box-shadow: 0 10px 20px rgba(0, 242, 254, 0.4);
            filter: brightness(1.1);
        }

        .eye-btn {
            background: var(--input-bg);
            border: 1px solid var(--glass-border);
            color: var(--text-main);
            border-radius: 12px;
            padding: 12px;
        }

        /* Alert styling */
        .alert-danger {
            background: rgba(220, 53, 69, 0.2);
            border: 1px solid rgba(220, 53, 69, 0.3);
            color: #ff8e98;
            backdrop-filter: blur(10px);
            border-radius: 12px;
        }
    </style>
</head>

<body class="MBody">

    <div class="container-fluid min-vh-100 d-flex justify-content-center align-items-center">
        <div class="col-12 col-md-8 col-lg-5 p-5 glass-card">
            <div class="row g-4">

                <div class="col-12 d-none" id="editdiv">
                    <div class="alert alert-danger" role="alert" id="editmsg"></div>
                </div>
                <div class="col-12 d-none" id="Amsgdiv">
                    <div class="alert alert-danger" role="alert" id="Amsg"></div>
                </div>

                <div class="col-12 text-center">
                    <p class="h3 title-accent mb-1">Admin Portal</p>
                    <p class="small opacity-50">Authorized access only</p>
                </div>

                <?php
                $email = "";
                $password = "";
                if (isset($_COOKIE["AdminEmail"])) { $email = $_COOKIE["AdminEmail"]; }
                if (isset($_COOKIE["password"])) { $password = $_COOKIE["password"]; }
                ?>

                <div class="col-12">
                    <label class="form-label fw-bold small">ADMIN EMAIL</label>
                    <div class="input-group">
                        <span class="input-group-text lb border-end-0"><i class="bi bi-envelope"></i></span>
                        <input type="text" class="form-control lb border-start-0" placeholder="admin@example.com"
                            id="Aemail" value="<?php echo $email; ?>">
                    </div>
                </div>

                <div class="col-12">
                    <label class="form-label fw-bold small">SECURE PASSWORD</label>
                    <div class="d-flex gap-2">
                        <input type="password" class="form-control lb"
                            placeholder="••••••••" id="password2" value="<?php echo $password; ?>">
                        <button class="btn eye-btn" type="button" onclick="showPassword();">
                            <i class="bi bi-eye-fill" id="btn1"></i>
                        </button>
                    </div>
                </div>

                <div class="col-12 d-flex justify-content-between align-items-center">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="ArememberMe" 
                               style="background-color: var(--input-bg); border-color: var(--accent);">
                        <label class="form-check-label small" for="ArememberMe">Keep me logged in</label>
                    </div>
                </div>

                <div class="col-12 mt-4 text-center">
                    <button class="btn btn-login w-100 py-3" onclick="adminLogin();">
                        SIGN IN TO DASHBOARD
                    </button>
                </div>

            </div>
        </div>
    </div>

    <script src="js/script.js"></script>
    <script src="js/bootstrap.bundle.js"></script>
</body>

</html>