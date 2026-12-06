<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Task Management</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --accent-color: #00f2fe; /* Neon Cyan */
            --accent-glow: rgba(0, 242, 254, 0.4);
            --glass-bg: rgba(255, 255, 255, 0.03);
            --glass-border: rgba(255, 255, 255, 0.1);
        }

        [data-bs-theme="light"] {
            --glass-bg: rgba(0, 0, 0, 0.02);
            --glass-border: rgba(0, 0, 0, 0.08);
            --accent-color: #6366f1; /* Indigo for better light-mode visibility */
        }

        /* 💎 Liquid Glass Footer Styling */
        .glass-footer {
            background: var(--glass-bg);
            backdrop-filter: blur(15px) saturate(180%);
            -webkit-backdrop-filter: blur(15px) saturate(180%);
            border-top: 1px solid var(--glass-border);
            padding: 60px 0 30px 0;
            margin-top: 80px;
        }

        /* 🎨 Social Icon Accents */
        .social-circle {
            width: 45px;
            height: 45px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            color: inherit;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
            margin: 0 8px;
        }

        .social-circle:hover {
            color: var(--accent-color);
            border-color: var(--accent-color);
            box-shadow: 0 0 20px var(--accent-glow);
            transform: translateY(-5px) scale(1.1);
        }

        .contact-icon {
            color: var(--accent-color);
            margin-right: 12px;
            font-size: 1.2rem;
        }

        .footer-brand {
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
            background: linear-gradient(135deg, var(--accent-color), #a855f7);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .copyright-section {
            border-top: 1px solid var(--glass-border);
            padding-top: 25px;
            margin-top: 40px;
            font-size: 0.9rem;
            opacity: 0.6;
        }
    </style>
</head>

<body>

    <footer class="glass-footer">
        <div class="container">
            <div class="row g-4 justify-content-between">
                
                <div class="col-12 col-lg-5 text-center text-lg-start">
                    <h4 class="footer-brand mb-3">Task Management</h4>
                    <p class="opacity-75 mb-4 px-3 px-lg-0">
                        Stay organized and boost your academic productivity with our next-gen management tools.
                    </p>
                    
                    <div class="d-flex justify-content-center justify-content-lg-start">
                        <a href="#" class="social-circle"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="social-circle"><i class="bi bi-twitter-x"></i></a>
                        <a href="#" class="social-circle"><i class="bi bi-whatsapp"></i></a>
                        <a href="#" class="social-circle"><i class="bi bi-linkedin"></i></a>
                        <a href="#" class="social-circle"><i class="bi bi-youtube"></i></a>
                    </div>
                </div>

                <div class="col-12 col-lg-4">
                    <h5 class="text-uppercase fw-bold mb-4 text-center text-lg-start opacity-50" style="letter-spacing: 2px;">Contact</h5>
                    
                    <div class="d-flex flex-column gap-3 text-center text-lg-start">
                        <div class="fw-medium">
                            <i class="bi bi-geo-alt-fill contact-icon"></i> Galle, Pinnaduwa, Sri Lanka
                        </div>
                        <div class="fw-medium">
                            <i class="bi bi-envelope-at-fill contact-icon"></i> TaskManagement@gmail.com
                        </div>
                        <div class="fw-medium">
                            <i class="bi bi-telephone-fill contact-icon"></i> +94 91 224 5566
                        </div>
                        <div class="fw-medium">
                            <i class="bi bi-printer-fill contact-icon"></i> +94 91 224 5577
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12 text-center copyright-section">
                    <p class="mb-0">&copy; 2026 <span class="fw-bold">LMS Task Management</span>. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="