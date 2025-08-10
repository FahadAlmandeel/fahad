<?php
session_start();
require 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Travel eSIM by Zain</title>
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
        .card {
            background: var(--card-bg);
            color: var(--text-color);
            border-radius: 1.1rem;
            overflow: hidden;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.13);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            font-size: 0.98rem;
            font-weight: 500;
            letter-spacing: 0.01em;
        }
        .card:hover {
            transform: translateY(-6px) scale(1.018);
            box-shadow: 0 10px 28px rgba(0, 0, 0, 0.18);
        }
        .card-img {
            width: 100%;
            height: 18rem;
            object-fit: cover;
            transition: opacity 0.3s ease;
        }
        .card:hover .card-img {
            opacity: 0.93;
        }
        .btn-primary {
            background: var(--gradient);
            color: #ffffff;
            padding: 1rem 2.5rem;
            border-radius: 9999px;
            font-weight: 600;
            font-size: 1rem;
            transition: background 0.3s ease, transform 0.3s ease, box-shadow 0.3s ease;
            display: inline-block;
            text-align: center;
            width: auto;
            box-shadow: 0 3px 12px rgba(59, 130, 246, 0.22);
            font-weight: 700;
            letter-spacing: 0.04em;
        }
        .btn-primary:hover {
            background: linear-gradient(90deg, #8b5cf6, #3b82f6);
            transform: translateY(-2px) scale(1.03);
            box-shadow: 0 6px 18px rgba(59, 130, 246, 0.28);
        }
        .faq-answer {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.4s cubic-bezier(.4,0,.2,1), opacity 0.4s;
            opacity: 0;
            font-size: 0.98rem;
            font-weight: 500;
        }
        .faq-answer.open {
            max-height: 200px;
            opacity: 1;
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
    <div>
        <section class="section container mx-auto mt-16 text-center" data-aos="fade-up">
            <div class="section-inner">
                <h1 class="text-4xl md:text-7xl font-extrabold uppercase mb-8 tracking-wide">Explore the World with Ease</h1>
                <p class="text-xl md:text-2xl mb-12 max-w-4xl mx-auto leading-relaxed">Seamless eSIM plans for 190+ countries, powered by Zain’s cutting-edge global connectivity expertise.</p>
                <a href="#countries" class="btn-primary mx-auto block w-72" data-tippy-content="Explore Plans">Discover Plans</a>
            </div>
        </section>

        <section id="countries" class="section container mx-auto mt-20" data-aos="zoom-in">
            <div class="section-inner">
                <h2 class="text-3xl md:text-4xl font-bold uppercase mb-10 text-center">Choose Your Destination</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8 lg:gap-12">
                    <?php
                    $stmt = $pdo->query("SELECT * FROM countries ORDER BY name");
                    $index = 0;
                    while ($country = $stmt->fetch()) {
                        echo '<div class="card text-gray-900" data-tilt data-tilt-max="10" data-tilt-speed="400" data-tilt-perspective="1000" data-aos="fade-up" data-aos-delay="' . ($index * 100) . '"><a href="country_plans.php?country_id=' . $country['id'] . '" class="block"><img src="' . htmlspecialchars($country['image_url']) . '" alt="' . htmlspecialchars($country['name']) . '" class="card-img"><div class="p-6 md:p-8 text-center"><h3 class="text-xl md:text-2xl font-medium uppercase">' . htmlspecialchars($country['name']) . '</h3></div></a></div>';
                        $index++;
                    }
                    ?>
                </div>
            </div>
        </section>

        <section id="help" class="section container mx-auto mt-20" data-aos="fade-up">
            <div class="section-inner">
                <h2 class="text-3xl md:text-4xl font-bold uppercase mb-10 text-center">Help & Support</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-8 lg:gap-12">
                    <div class="card p-6 md:p-8 text-gray-900" data-tilt data-tilt-max="10" data-tilt-speed="400" data-tilt-perspective="1000">
                        <h3 class="text-2xl md:text-3xl font-medium mb-6 uppercase">Contact Support</h3>
                        <form class="space-y-6 md:space-y-8">
                            <div class="relative">
                                <input type="text" placeholder="Name" class="w-full p-4 md:p-5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600 text-gray-900">
                                <label class="absolute top-0 left-4 -translate-y-3 bg-transparent text-sm font-medium text-gray-500 transition-all">Name</label>
                            </div>
                            <div class="relative">
                                <input type="email" placeholder="Email" class="w-full p-4 md:p-5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600 text-gray-900">
                                <label class="absolute top-0 left-4 -translate-y-3 bg-transparent text-sm font-medium text-gray-500 transition-all">Email</label>
                            </div>
                            <div class="relative">
                                <textarea placeholder="Your Question" class="w-full p-4 md:p-5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600 text-gray-900" rows="5"></textarea>
                                <label class="absolute top-0 left-4 -translate-y-3 bg-transparent text-sm font-medium text-gray-500 transition-all">Your Question</label>
                            </div>
                            <button type="submit" class="btn-primary w-full" data-tippy-content="Submit Inquiry">Submit</button>
                        </form>
                        <div class="mt-6 md:mt-8 text-lg md:text-xl text-gray-900">
                            <p>Email: support@zaineSIM.com</p>
                            <p>Phone: +973 1234 5678</p>
                            <p>Live Chat: Available 24/7</p>
                        </div>
                    </div>
                    <div class="card p-6 md:p-8 text-gray-900" data-tilt data-tilt-max="10" data-tilt-speed="400" data-tilt-perspective="1000">
                        <h3 class="text-2xl md:text-3xl font-medium mb-6 uppercase">Frequently Asked Questions</h3>
                        <div class="space-y-6 md:space-y-8">
                            <div class="border-b pb-4 md:pb-6">
                                <button type="button" class="w-full text-left font-medium text-blue-500 hover:text-blue-700 transition duration-300 text-lg md:text-xl faq-toggle" data-tippy-content="Click to expand">How do I activate my eSIM?</button>
                                <div class="faq-answer text-gray-900">Scan the QR code provided after purchase with your eSIM-compatible device.</div>
                            </div>
                            <div class="border-b pb-4 md:pb-6">
                                <button type="button" class="w-full text-left font-medium text-blue-500 hover:text-blue-700 transition duration-300 text-lg md:text-xl faq-toggle" data-tippy-content="Click to expand">Which devices support eSIM?</button>
                                <div class="faq-answer text-gray-900">Devices like iPhone 12+, Samsung Galaxy S20+, and Google Pixel 4+ support eSIM.</div>
                            </div>
                            <div class="border-b pb-4 md:pb-6">
                                <button type="button" class="w-full text-left font-medium text-blue-500 hover:text-blue-700 transition duration-300 text-lg md:text-xl faq-toggle" data-tippy-content="Click to expand">Can I use my eSIM globally?</button>
                                <div class="faq-answer text-gray-900">Yes, our eSIMs work in 190+ countries with local partners.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="about" class="section container mx-auto mt-20" data-aos="fade-up">
            <div class="section-inner">
                <h2 class="text-3xl md:text-4xl font-bold uppercase mb-10 text-center">About Us</h2>
                <div class="card p-6 md:p-8 text-gray-900" data-tilt data-tilt-max="10" data-tilt-speed="400" data-tilt-perspective="1000">
                    <p class="text-xl md:text-2xl mb-6 leading-relaxed">Travel eSIM by Zain delivers reliable, high-speed connectivity for travelers worldwide. Rooted in Bahrain’s innovative telecom heritage, we provide tailored eSIM plans across 190+ countries.</p>
                    <p class="text-xl md:text-2xl leading-relaxed">With strategic partnerships and advanced network technology, we ensure seamless roaming and exclusive benefits, enhancing your travel experience.</p>
                </div>
            </div>
        </section>

        <section id="why-choose-us" class="section container mx-auto mt-20" data-aos="zoom-in">
            <div class="section-inner">
                <h2 class="text-3xl md:text-4xl font-bold uppercase mb-10 text-center">Why Choose Us</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8 lg:gap-12">
                    <div class="card p-6 md:p-8 text-center text-gray-900" data-tilt data-tilt-max="10" data-tilt-speed="400" data-tilt-perspective="1000" data-aos="fade-up" data-aos-delay="0">
                        <h3 class="text-xl md:text-2xl font-medium mb-4 uppercase">Global Coverage</h3>
                        <p class="text-base md:text-lg">Access reliable networks in 190+ countries.</p>
                    </div>
                    <div class="card p-6 md:p-8 text-center text-gray-900" data-tilt data-tilt-max="10" data-tilt-speed="400" data-tilt-perspective="1000" data-aos="fade-up" data-aos-delay="200">
                        <h3 class="text-xl md:text-2xl font-medium mb-4 uppercase">Instant Activation</h3>
                        <p class="text-base md:text-lg">Activate your plan in minutes via QR code.</p>
                    </div>
                    <div class="card p-6 md:p-8 text-center text-gray-900" data-tilt data-tilt-max="10" data-tilt-speed="400" data-tilt-perspective="1000" data-aos="fade-up" data-aos-delay="400">
                        <h3 class="text-xl md:text-2xl font-medium mb-4 uppercase">Eco-Friendly</h3>
                        <p class="text-base md:text-lg">Go digital to reduce plastic waste.</p>
                    </div>
                </div>
            </div>
        </section>

        <footer class="bg-gray-900 p-10 md:p-12 mt-20" data-aos="fade-up">
            <div class="container mx-auto text-center">
                <div class="space-x-8 mb-6">
                    <a href="#home" class="text-gray-400 hover:text-93c5fd transition duration-300 uppercase text-lg md:text-xl" data-tippy-content="Home">Home</a>
                    <a href="#help" class="text-gray-400 hover:text-93c5fd transition duration-300 uppercase text-lg md:text-xl" data-tippy-content="Help">Help</a>
                    <a href="#about" class="text-gray-400 hover:text-93c5fd transition duration-300 uppercase text-lg md:text-xl" data-tippy-content="About">About</a>
                    <a href="#why-choose-us" class="text-gray-400 hover:text-93c5fd transition duration-300 uppercase text-lg md:text-xl" data-tippy-content="Why Choose Us">Why Choose Us</a>
                </div>
                <p class="text-base md:text-lg text-gray-500">&copy; 2025 Travel eSIM by Zain. All rights reserved.</p>
            </div>
        </footer>
    </div>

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

            // FAQ Toggle
            document.querySelectorAll('.faq-toggle').forEach(button => {
                button.addEventListener('click', () => {
                    const answer = button.nextElementSibling;
                    answer.classList.toggle('open');
                });
            });

            // Smooth Scroll
            document.querySelector('a[href="#countries"]').addEventListener('click', (e) => {
                e.preventDefault();
                document.getElementById('countries').scrollIntoView({ behavior: 'smooth', block: 'start' });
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