<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}
require 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Zain eSIM Plans</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700;900&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://unpkg.com/tippy.js@6/dist/tippy.css" rel="stylesheet">
    <style>
        :root {
            --primary-bg: rgba(20, 30, 48, 0.7);
            --navbar-bg: rgba(15, 23, 42, 0.97);
            --card-bg: linear-gradient(135deg, #1e293b 0%, #2d3748 100%);
            --text-color: #ffffff;
            --accent-color: #FFD700; /* Gold accent */
            --gradient: linear-gradient(90deg, #FFD700, #B8860B);
        }
        [data-theme="light"] {
            --primary-bg: rgba(255, 255, 255, 0.9);
            --navbar-bg: rgba(255, 255, 255, 0.95);
            --card-bg: linear-gradient(135deg, #f5f5f5 0%, #e5e5e5 100%);
            --text-color: #1e293b;
            --accent-color: #B8860B;
            --gradient: linear-gradient(90deg, #B8860B, #FFD700);
        }
        body {
            background: url('https://images.pexels.com/photos/5034340/pexels-photo-5034340.jpeg?_gl=1*13wx1st*_ga*Nzk2MjYyODg2LjE3NTQ1NjQxNDA.*_ga_8JE65Q40S6*czE3NTQ1NjQxMzkkbzEkZzEkdDE3NTQ1NjQxNDgkajUxJGwwJGgw') no-repeat center center fixed;
            background-size: cover; /* Ensure it covers the full page */
            background-position: center 10%;
            background-attachment: fixed;
            font-family: 'Inter', 'Segoe UI', 'Arial', sans-serif;
            font-weight: 400;
            color: var(--text-color);
            margin: 0;
            overflow-x: hidden;
            scroll-behavior: smooth;
            line-height: 1.6;
            background-color: var(--primary-bg);
            transition: background-color 0.5s, color 0.5s;
            position: relative;
        }
        .bg-overlay {
            position: fixed;
            top: 0; left: 0; width: 100vw; height: 100vh;
            background: rgba(20,30,48,0.45);
            z-index: 0;
            pointer-events: none;
        }
        .parallax {
            background-attachment: scroll;
            background-position: center;
            transition: background-position 0.1s ease;
        }
        .navbar {
            background: var(--navbar-bg);
            position: sticky;
            top: 0;
            z-index: 1000;
            transition: padding 0.3s, background 0.3s;
            box-shadow: 0 2px 16px 0 rgba(31, 38, 135, 0.13);
        }
        .navbar-shadow {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 16px;
            z-index: 999;
            pointer-events: none;
            background: linear-gradient(180deg,rgba(31,38,135,0.10),transparent);
        }
        .scroll-progress {
            height: 4px;
            background: var(--gradient);
            width: 0;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1001;
            transition: width 0.3s ease;
        }
        .navbar-brand img {
            height: 2.75rem;
            transition: opacity 0.3s, transform 0.3s;
        }
        .navbar-brand:hover img {
            opacity: 0.85;
            transform: scale(1.07) rotate(-2deg);
        }
        .nav-link {
            position: relative;
            color: var(--text-color);
            text-transform: uppercase;
            font-weight: 500;
            padding: 1.2rem 1.8rem;
            transition: color 0.3s ease, transform 0.2s ease;
            font-size: 1.08rem;
            letter-spacing: 0.08em;
        }
        .nav-link:hover {
            color: var(--accent-color);
            transform: translateY(-2px);
        }
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 3px;
            background: var(--accent-color);
            transition: width 0.3s ease;
        }
        .nav-link:hover::after {
            width: 100%;
        }
        .theme-toggle {
            background: var(--gradient);
            border-radius: 50%;
            width: 2.5rem;
            height: 2.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background 0.3s;
        }
        .theme-toggle:hover {
            background: linear-gradient(90deg, #B8860B, #FFD700);
        }
        .section {
            background: rgba(255, 255, 255, 0.12);
            border-radius: 1.75rem;
            margin: 4rem 0 8rem;
            backdrop-filter: blur(5px);
            border: 1.5px solid rgba(255,255,255,0.22);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.18);
            position: relative;
        }
        .section-inner {
            padding: 4rem 2rem;
            max-width: 1200px;
            margin: 0 auto;
            box-sizing: border-box;
            background: rgba(255,255,255,0.18);
            border-radius: 1.25rem;
            box-shadow: 0 2px 16px 0 rgba(31, 38, 135, 0.10);
        }
        h1, h3 {
            font-weight: 900;
            letter-spacing: 0.04em;
            text-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }
        h1 {
            font-size: 2.5rem;
        }
        h3 {
            font-size: 1.3rem;
        }
        .esim-card {
            background: var(--card-bg);
            border-radius: 1.5rem;
            padding: 1.5rem;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            color: var(--text-color);
        }
        .esim-card:hover {
            transform: translateY(-8px) scale(1.025);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
        }
        .esim-card h4 {
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: var(--accent-color);
        }
        .esim-card p {
            font-size: 1.08rem;
            font-weight: 500;
            margin-bottom: 0.5rem;
        }
        .form-group {
            position: relative;
            margin-bottom: 1.5rem;
        }
        .form-control, .form-select {
            background: rgba(255, 255, 255, 0.2);
            color: var(--text-color);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 10px;
            padding: 0.75rem 1rem;
            font-size: 1.08rem;
            font-weight: 500;
            transition: border-color 0.3s, box-shadow 0.3s;
            width: 100%;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--accent-color);
            box-shadow: 0 0 10px rgba(255, 215, 0, 0.5);
            outline: none;
        }
        .form-label {
            position: absolute;
            top: -0.5rem;
            left: 1rem;
            font-size: 0.9rem;
            font-weight: 700;
            color: var(--accent-color);
            background: var(--card-bg);
            padding: 0 0.5rem;
            transition: all 0.3s;
        }
        .form-control:placeholder-shown + .form-label, .form-select:placeholder-shown + .form-label {
            top: 0.75rem;
            font-size: 1.08rem;
            color: #ccc;
        }
        .form-control:not(:placeholder-shown) + .form-label, .form-select:not(:placeholder-shown) + .form-label,
        .form-control:focus + .form-label, .form-select:focus + .form-label {
            top: -0.5rem;
            font-size: 0.9rem;
            color: var(--accent-color);
        }
        .btn-primary {
            background: var(--gradient);
            border: none;
            border-radius: 30px;
            font-weight: 700;
            font-size: 1.13rem;
            letter-spacing: 0.04em;
            padding: 0.75rem 2rem;
            transition: box-shadow 0.3s, transform 0.3s, background 0.3s;
            box-shadow: 0 4px 15px rgba(255, 215, 0, 0.3);
            color: #fff;
            cursor: pointer;
        }
        .btn-primary:hover {
            background: linear-gradient(90deg, #B8860B, #FFD700);
            box-shadow: 0 8px 20px rgba(255, 215, 0, 0.5);
            transform: translateY(-2px);
        }
        .preloader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: var(--navbar-bg);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10000;
            transition: opacity 0.5s ease;
        }
        .preloader.hidden {
            opacity: 0;
            pointer-events: none;
        }
        .loader {
            border: 4px solid var(--accent-color);
            border-top: 4px solid transparent;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        /* Make select option text black by default */
        select option {
            color: #1e293b !important;
        }
    </style>
</head>
<body class="scroll-smooth parallax">
    <div class="bg-overlay"></div>
    <div class="scroll-progress" id="scroll-progress"></div>
    <div class="navbar-shadow"></div>
    <nav class="navbar px-4 py-4">
        <div class="container mx-auto flex justify-between items-center">
            <a href="index.php" class="navbar-brand" data-aos="fade-down">
                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/b/b1/Zain_%28Unternehmen%29_logo.svg/1200px-Zain_%28Unternehmen%29_logo.svg.png?20191005033033" alt="Zain Logo">
            </a>
            <button id="menu-toggle" class="md:hidden text-white focus:outline-none p-2" data-tippy-content="Menu">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"/>
                </svg>
            </button>
            <div class="hidden md:flex space-x-8 items-center">
                <?php
                if (!isset($_SESSION['user_id'])) {
                    echo '<a href="auth.php" class="nav-link" data-tippy-content="Sign In / Register">Sign In / Register</a>';
                } else {
                    echo '<a href="user_plans.php" class="nav-link" data-tippy-content="View Your Plans">My Plans</a>';
                    echo '<a href="logout.php" class="nav-link" data-tippy-content="Log Out">Log Out</a>';
                    if (!empty($_SESSION['is_admin'])) {
                        echo '<a href="dashboard.php" class="nav-link" data-tippy-content="Admin Panel">Admin Panel</a>';
                    }
                }
                ?>
                <div class="theme-toggle" id="theme-toggle" data-tippy-content="Toggle Theme">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
            </div>
        </div>
        <div id="mobile-menu" class="md:hidden fixed top-0 right-0 h-full w-64 bg-gray-900 transform translate-x-full transition-transform duration-300 z-50">
            <div class="flex justify-end p-4">
                <button id="menu-close" class="text-white" data-tippy-content="Close Menu">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <div class="flex flex-col space-y-6 p-6">
                <?php
                if (!isset($_SESSION['user_id'])) {
                    echo '<a href="auth.php" class="text-white hover:text-93c5fd transition duration-300" data-tippy-content="Sign In / Register">Sign In / Register</a>';
                } else {
                    echo '<a href="user_plans.php" class="text-white hover:text-93c5fd transition duration-300" data-tippy-content="View Your Plans">My Plans</a>';
                    echo '<a href="logout.php" class="text-white hover:text-93c5fd transition duration-300" data-tippy-content="Log Out">Log Out</a>';
                    if (!empty($_SESSION['is_admin'])) {
                        echo '<a href="dashboard.php" class="text-white hover:text-93c5fd transition duration-300" data-tippy-content="Admin Panel">Admin Panel</a>';
                    }
                }
                ?>
            </div>
        </div>
    </nav>
    <section class="section container mx-auto mt-16" data-aos="fade-up">
        <div class="section-inner">
            <h1 class="text-center mb-4" style="color: var(--accent-color);">Your Premium eSIM Plans</h1>
            <div class="text-center mb-4">
                <a href="index.php" class="btn-primary" data-tippy-content="Return to Home">Back to Home</a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8 lg:gap-12">
                <?php
                $stmt = $pdo->prepare("SELECT e.*, b.id AS bundle_id, p.data_amount, p.duration_days, p.price, p.calls, c.name AS country_name 
                                       FROM esims e 
                                       LEFT JOIN bundles b ON e.id = b.esim_id 
                                       LEFT JOIN plans p ON b.plan_id = p.id 
                                       LEFT JOIN countries c ON p.country_id = c.id 
                                       WHERE e.user_id = ?");
                $stmt->execute([$_SESSION['user_id']]);
                $index = 0;
                while ($row = $stmt->fetch()) {
                    echo '<div class="esim-card" data-tilt data-tilt-max="10" data-tilt-speed="400" data-tilt-perspective="1000" data-aos="fade-up" data-aos-delay="' . ($index * 100) . '">';
                    echo '<h4>eSIM: ' . htmlspecialchars($row['esim_number']) . '</h4>';
                    echo '<p>Country: ' . htmlspecialchars($row['country_name'] ?? '-') . '</p>';
                    echo '<p>Data: ' . htmlspecialchars($row['data_amount'] ?? '-') . '</p>';
                    echo '<p>Duration: ' . ($row['duration_days'] ?? '-') . ' days</p>';
                    echo '<p>Price: ' . ($row['price'] ? number_format($row['price'], 2) . ' BHD' : '-') . '</p>';
                    echo '<p>Calls: ' . ($row['calls'] ?? '-') . '</p>';
                    echo '</div>';
                    $index++;
                }
                ?>
            </div>
            <h3 class="mt-4 text-center" style="color: var(--accent-color);">Add eSIM</h3>
            <form action="add_esim.php" method="POST" class="mb-4" data-aos="fade-up" data-aos-delay="200">
                <div class="form-group">
                    <input type="text" class="form-control" id="esimNumber" name="esim_number" placeholder="eSIM Number" required>
                    <label for="esimNumber" class="form-label">eSIM Number</label>
                </div>
                <button type="submit" class="btn-primary" data-tippy-content="Add eSIM">Add eSIM</button>
            </form>
            <h3 class="mt-4 text-center" style="color: var(--accent-color);">Add Bundle to eSIM</h3>
            <form action="add_bundle.php" method="POST" data-aos="fade-up" data-aos-delay="400">
                <div class="form-group">
                    <select class="form-select" id="esimId" name="esim_id" required>
                        <option value="" disabled selected>Select eSIM</option>
                        <?php
                        $stmt = $pdo->prepare("SELECT * FROM esims WHERE user_id = ?");
                        $stmt->execute([$_SESSION['user_id']]);
                        while ($esim = $stmt->fetch()) {
                            echo '<option value="' . $esim['id'] . '">' . htmlspecialchars($esim['esim_number']) . '</option>';
                        }
                        ?>
                    </select>
                    <label for="esimId" class="form-label">eSIM</label>
                </div>
                <div class="form-group">
                    <select class="form-select" id="planId" name="plan_id" required>
                        <option value="" disabled selected>Select Plan</option>
                        <?php
                        $country_id = isset($_GET['country_id']) ? (int)$_GET['country_id'] : 0;
                        $query = "SELECT p.*, c.name AS country_name FROM plans p JOIN countries c ON p.country_id = c.id";
                        if ($country_id) {
                            $query .= " WHERE p.country_id = ?";
                            $stmt = $pdo->prepare($query);
                            $stmt->execute([$country_id]);
                        } else {
                            $stmt = $pdo->query($query);
                        }
                        while ($plan = $stmt->fetch()) {
                            $plan_desc = htmlspecialchars($plan['country_name'] . ' - ' . $plan['data_amount'] . ' for ' . $plan['duration_days'] . ' days (' . number_format($plan['price'], 2) . ' BHD');
                            if ($plan['calls']) {
                                $plan_desc .= ', ' . $plan['calls'] . ' mins';
                            }
                            $plan_desc .= ')';
                            echo '<option value="' . $plan['id'] . '">' . $plan_desc . '</option>';
                        }
                        ?>
                    </select>
                    <label for="planId" class="form-label">Plan</label>
                </div>
                <button type="submit" class="btn-primary" data-tippy-content="Add Bundle">Add Bundle</button>
            </form>
        </div>
    </section>
    <script src="https://unpkg.com/vanilla-tilt@1.7.0/dist/vanilla-tilt.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://unpkg.com/@popperjs/core@2"></script>
    <script src="https://unpkg.com/tippy.js@6"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Theme Toggle
            const themeToggle = document.getElementById('theme-toggle');
            const body = document.body;
            const currentTheme = localStorage.getItem('theme') || 'dark';
            body.setAttribute('data-theme', currentTheme);
            themeToggle.addEventListener('click', () => {
                const newTheme = body.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
                body.setAttribute('data-theme', newTheme);
                localStorage.setItem('theme', newTheme);
            });

            // Scroll Progress
            const progressBar = document.getElementById('scroll-progress');
            window.addEventListener('scroll', () => {
                const totalHeight = document.body.scrollHeight - window.innerHeight;
                const progress = (window.scrollY / totalHeight) * 100;
                progressBar.style.width = progress + '%';
            });

            // Parallax Effect
            window.addEventListener('scroll', () => {
                const scrollY = window.scrollY;
                document.body.style.backgroundPositionY = -(scrollY * 0.3) + 'px';
            });

            // Menu Toggle
            const menuToggle = document.getElementById('menu-toggle');
            const menuClose = document.getElementById('menu-close');
            const mobileMenu = document.getElementById('mobile-menu');
            menuToggle.addEventListener('click', () => {
                mobileMenu.classList.remove('translate-x-full');
            });
            menuClose.addEventListener('click', () => {
                mobileMenu.classList.add('translate-x-full');
            });

            // Form Label Animation
            document.querySelectorAll('.form-control, .form-select').forEach(input => {
                input.addEventListener('focus', () => {
                    input.classList.add('not-empty');
                });
                input.addEventListener('blur', () => {
                    if (input.value === '') {
                        input.classList.remove('not-empty');
                    }
                });
                if (input.value !== '') {
                    input.classList.add('not-empty');
                }
            });

            // AOS Initialization
            AOS.init({ duration: 800, once: true });

            // Tippy Tooltips
            tippy('[data-tippy-content]', {
                theme: 'light-border',
                animation: 'scale',
            });
        });
    </script>
</body>
</html>