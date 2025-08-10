<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zain eSIM Plans</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700;900&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://unpkg.com/tippy.js@6/dist/tippy.css" rel="stylesheet">
    <style>
        html {
            font-size: 15px; /* Zoom out base font size */
        }
        :root {
            --primary-bg: rgba(20, 30, 48, 0.7);
            --navbar-bg: rgba(15, 23, 42, 0.97);
            --card-bg: rgba(255, 255, 255, 0.93);
            --text-color: #ffffff;
            --accent-color: #93c5fd;
            --gradient: linear-gradient(90deg, #3b82f6, #8b5cf6);
        }
        [data-theme="light"] {
            --primary-bg: rgba(255, 255, 255, 0.9);
            --navbar-bg: rgba(255, 255, 255, 0.95);
            --card-bg: rgba(15, 23, 42, 0.93);
            --text-color: #1e293b;
            --accent-color: #2563eb;
            --gradient: linear-gradient(90deg, #2563eb, #7c3aed);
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
            height: 2.25rem;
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
            padding: 1rem 1.5rem;
            transition: color 0.3s ease, transform 0.2s ease;
            font-size: 1rem;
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
            width: 2.2rem;
            height: 2.2rem;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background 0.3s;
        }
        .theme-toggle:hover {
            background: linear-gradient(90deg, #8b5cf6, #3b82f6);
        }
        .section {
            background: rgba(255, 255, 255, 0.10);
            border-radius: 1.25rem;
            margin: 2.5rem 0 5rem;
            backdrop-filter: blur(4px);
            border: 1.5px solid rgba(255,255,255,0.18);
            box-shadow: 0 6px 24px 0 rgba(31, 38, 135, 0.13);
            position: relative;
        }
        .section-inner {
            padding: 2.5rem 1.2rem;
            max-width: 1100px;
            margin: 0 auto;
            box-sizing: border-box;
            background: rgba(255,255,255,0.13);
            border-radius: 1rem;
            box-shadow: 0 2px 12px 0 rgba(31, 38, 135, 0.08);
        }
        @media (min-width: 768px) {
            .section-inner {
                padding: 3.5rem 2rem;
            }
        }
        @media (min-width: 1920px) {
            .section-inner {
                padding: 5rem 3.5rem;
            }
        }
        .plans-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 2.5rem;
            margin-top: 1.5rem;
            box-shadow: 0 4px 18px 0 rgba(31, 38, 135, 0.08);
        }
        @media (min-width: 768px) {
            .plans-grid {
                grid-template-columns: 1fr 1fr;
            }
        }
        @media (min-width: 1200px) {
            .plans-grid {
                grid-template-columns: 1fr 1fr 1fr;
            }
        }
        .flip-card {
            perspective: 1800px;
            min-height: 370px;
            transition: transform 0.3s cubic-bezier(.4,2,.3,1), box-shadow 0.3s;
            will-change: transform;
        }
        .flip-card:hover, .flip-card.flipped {
            transform: scale(1.025);
            box-shadow: 0 10px 32px 0 rgba(59, 130, 246, 0.13);
        }
        .flip-card-inner {
            position: relative;
            width: 100%;
            height: 100%;
            transition: transform 0.7s cubic-bezier(.4,2,.3,1);
            transform-style: preserve-3d;
            will-change: transform;
        }
        .flip-card.flipped .flip-card-inner {
            transform: rotateY(180deg);
        }
        .flip-card-front, .flip-card-back {
            position: absolute;
            width: 100%;
            height: 100%;
            backface-visibility: hidden;
            border-radius: 1.2rem;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            box-shadow: 0 6px 18px rgba(0,0,0,0.10);
            background: var(--card-bg);
            color: var(--text-color);
        }
        .flip-card-front {
            z-index: 2;
        }
        .flip-card-back {
            background: linear-gradient(120deg, rgba(59,130,246,0.93) 0%, rgba(139,92,246,0.97) 100%);
            color: #fff;
            transform: rotateY(180deg);
            z-index: 3;
            justify-content: center;
            align-items: center;
            backdrop-filter: blur(7px);
            box-shadow: 0 6px 24px 0 rgba(139,92,246,0.13);
        }
        .card-img-wrap {
            position: relative;
            width: 100%;
            height: 10rem;
            overflow: hidden;
            border-top-left-radius: 1.2rem;
            border-top-right-radius: 1.2rem;
        }
        .card-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .card-img-gradient {
            position: absolute;
            left: 0; top: 0; width: 100%; height: 100%;
            background: linear-gradient(180deg,rgba(0,0,0,0.10) 0%,rgba(0,0,0,0.22) 100%);
            pointer-events: none;
        }
        .flip-card-content {
            padding: 1.2rem 1rem 0.7rem 1rem;
            flex: 1 1 auto;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
        }
        .card-title {
            font-weight: 800;
            font-size: 1.08rem;
            letter-spacing: 0.02em;
            margin-bottom: 0.5rem;
        }
        .card-text, .plan-benefits {
            font-size: 0.98rem;
            font-weight: 500;
            letter-spacing: 0.01em;
            margin-bottom: 1rem;
        }
        .flip-card-back .card-title,
        .flip-card-back .card-text,
        .flip-card-back .plan-benefits {
            color: #fff !important;
            text-shadow: 0 2px 12px rgba(59,130,246,0.10);
        }
        .plan-benefits {
            background: rgba(147, 197, 253, 0.13);
            border-radius: 0.8rem;
            padding: 0.8rem 1rem;
            margin-bottom: 1rem;
            color: #2563eb;
            font-size: 0.98rem;
            font-weight: 500;
        }
        .flip-card-back .plan-benefits {
            background: rgba(255,255,255,0.10);
            color: #fff;
        }
        .flip-btn {
            position: absolute;
            top: 0.7rem;
            right: 0.7rem;
            background: rgba(59,130,246,0.13);
            border: none;
            border-radius: 50%;
            width: 2.1rem;
            height: 2.1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 10;
            transition: background 0.2s, box-shadow 0.2s;
            box-shadow: 0 2px 8px rgba(59,130,246,0.07);
        }
        .flip-btn:hover {
            background: rgba(59,130,246,0.22);
            box-shadow: 0 4px 12px rgba(139,92,246,0.13);
        }
        .flip-btn svg {
            width: 1.1rem;
            height: 1.1rem;
            color: #fff;
        }
        .btn-primary {
            background: var(--gradient);
            color: #ffffff;
            padding: 0.8rem 2rem;
            border-radius: 9999px;
            font-weight: 700;
            font-size: 1rem;
            letter-spacing: 0.04em;
            transition: background 0.3s, transform 0.3s, box-shadow 0.3s;
            display: inline-block;
            text-align: center;
            width: auto;
            box-shadow: 0 3px 12px rgba(59, 130, 246, 0.22);
            border: none;
        }
        .btn-primary:hover {
            background: linear-gradient(90deg, #8b5cf6, #3b82f6);
            transform: translateY(-2px) scale(1.03);
            box-shadow: 0 6px 18px rgba(59, 130, 246, 0.28);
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
    </style>
</head>
<body class="scroll-smooth parallax">
    <div class="bg-overlay"></div>
    <div class="scroll-progress" id="scroll-progress"></div>
    <div class="navbar-shadow"></div>
    <nav class="navbar px-4 py-3">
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
    <section class="section container mx-auto mt-12" data-aos="fade-up">
        <div class="section-inner">
            <?php
            require 'config.php';
            $country_id = isset($_GET['country_id']) ? (int)$_GET['country_id'] : 0;
            $stmt = $pdo->prepare("SELECT name FROM countries WHERE id = ?");
            $stmt->execute([$country_id]);
            $country = $stmt->fetch();
            if ($country) {
                echo '<h1 class="text-4xl md:text-5xl font-extrabold uppercase mb-10 tracking-wide text-center" style="color: var(--text-color); text-shadow: 0 2px 4px rgba(0,0,0,0.2);">eSIM Plans for ' . htmlspecialchars($country['name']) . '</h1>';
            } else {
                echo '<h1 class="text-4xl md:text-5xl font-extrabold uppercase mb-10 tracking-wide text-center" style="color: var(--text-color); text-shadow: 0 2px 4px rgba(0,0,0,0.2);">Invalid Country</h1>';
            }
            ?>
            <div class="plans-grid">
                <?php
                $stmt = $pdo->prepare("SELECT p.*, c.name AS country_name, c.image_url 
                                       FROM plans p 
                                       JOIN countries c ON p.country_id = c.id 
                                       WHERE p.country_id = ? 
                                       ORDER BY p.data_amount");
                $stmt->execute([$country_id]);
                $planIndex = 0;
                while ($plan = $stmt->fetch()) {
                    $cardId = "flip-card-" . $planIndex;
                    echo '<div class="flip-card" data-tilt data-tilt-max="10" data-tilt-speed="400" data-tilt-perspective="1000" data-aos="fade-up" data-aos-delay="' . ($planIndex * 100) . '" id="' . $cardId . '">';
                    echo '  <div class="flip-card-inner">';
                    echo '    <div class="flip-card-front">';
                    echo '      <div class="card-img-wrap">';
                    echo '        <img src="' . htmlspecialchars($plan['image_url']) . '" class="card-img" alt="' . htmlspecialchars($plan['country_name']) . '">';
                    echo '        <div class="card-img-gradient"></div>';
                    echo '        <button class="flip-btn" title="Show Benefits" onclick="flipCard(event, \'' . $cardId . '\')" data-tippy-content="View Benefits">';
                    echo '          <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.4 15A7 7 0 1 1 12 5v2.5m0 0l2-2m-2 2l-2-2"/></svg>';
                    echo '        </button>';
                    echo '      </div>';
                    echo '      <div class="flip-card-content flex flex-col h-full">';
                    // Make country name and plan info text dark
                    echo '        <div class="card-title mb-2 text-gray-900">' . htmlspecialchars($plan['country_name']) . ' - ' . htmlspecialchars($plan['data_amount']) . '</div>';
                    echo '        <div class="card-text mb-4 text-gray-900">Duration: ' . $plan['duration_days'] . ' days<br>Price: ' . number_format($plan['price'], 2) . ' BHD';
                    if ($plan['calls']) {
                        echo '<br>Calls: ' . $plan['calls'] . ' minutes';
                    }
                    echo '</div>';
                    // Add to My Plans/Login button at the bottom (front)
                    echo '        <div class="mt-auto">';
                    if (isset($_SESSION['user_id'])) {
                        echo '<a href="user_plans.php?country_id=' . $country_id . '" class="btn-primary" data-tippy-content="Add to My Plans">Add to My Plans</a>';
                    } else {
                        echo '<a href="auth.php" class="btn-primary" data-tippy-content="Login to Add">Login to Add</a>';
                    }
                    echo '        </div>';
                    echo '      </div>';
                    echo '    </div>';
                    echo '    <div class="flip-card-back">';
                    echo '      <div class="flip-card-content flex flex-col items-center justify-center h-full">';
                    echo '        <div class="text-xl font-bold mb-4">Plan Benefits</div>';
                    echo '        <div class="plan-benefits mb-4 text-center">20% discount on Mastercard transactions<br>Unlimited data roaming<br>24/7 customer support</div>';
                    // Add to My Plans/Login button and Back button at the bottom (back)
                    echo '        <div class="mt-auto flex flex-col items-center w-full">';
                    if (isset($_SESSION['user_id'])) {
                        echo '<a href="user_plans.php?country_id=' . $country_id . '" class="btn-primary mb-3" data-tippy-content="Add to My Plans">Add to My Plans</a>';
                    } else {
                        echo '<a href="auth.php" class="btn-primary mb-3" data-tippy-content="Login to Add">Login to Add</a>';
                    }
                    // Back button to flip to front
                    echo '<button class="btn-primary" style="background: #fff; color: #2563eb; border: 1px solid #2563eb; margin-top: 0.5rem;" onclick="flipCard(event, \'' . $cardId . '\')" data-tippy-content="Back to Plan Details">Back</button>';
                    echo '        </div>';
                    echo '      </div>';
                    echo '    </div>';
                    echo '  </div>';
                    echo '</div>';
                    $planIndex++;
                }
                ?>
            </div>
        </div>
    </section>
    <script src="https://unpkg.com/vanilla-tilt@1.7.0/dist/vanilla-tilt.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://unpkg.com/@popperjs/core@2"></script>
    <script src="https://unpkg.com/tippy.js@6"></script>
    <script>
        function flipCard(e, id) {
            e.preventDefault();
            e.stopPropagation();
            const card = document.getElementById(id);
            if (card) {
                card.classList.toggle('flipped');
            }
        }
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