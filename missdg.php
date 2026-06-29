<?php
session_start();
require 'db.php'; 

$addons = $conn->query("SELECT * FROM ingredients WHERE category = 'addon' AND is_active = 1");
$crunches = $conn->query("SELECT * FROM ingredients WHERE category = 'crunch' AND is_active = 1");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Oats To Go | Our Mission</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Serif+Oriya:wght@400..700&display=swap" rel="stylesheet">
</head>
<body class="home-body">

    <nav class="top-nav">
        <div class="nav-left">
            <span class="hamburger" onclick="toggleSidebar()">&#9776;</span>
            <div class="logo-circle">
                <img src="logo.png" alt="Oats To Go Logo" class="actual-logo">
            </div>
            <ul class="nav-links">
                <li><a href="index.php">HOME</a></li>
                <li><a href="index.php#menu">SIGNATURES</a></li>
                <li><a href="#about">ABOUT</a></li>
                <li><a href="#contact">CONTACT</a></li>
                <li><a href="#sdg">SDG</a></li> 
            </ul>
        </div>
        <ul class="nav-right">
            <?php if(isset($_SESSION['user_id'])): ?>
                <li><a href="history.php">HISTORY</a></li>
            <?php endif; ?>
            
            <?php if(isset($_SESSION['user_id'])): ?>
                <li><a href="logout.php">LOGOUT</a></li>
            <?php else: ?>
                <li><a href="login.php">LOGIN</a></li>
            <?php endif; ?>
        </ul>
    </nav>

    <!-- SIDEBAR -->
    <div id="sidebar" class="sidebar">
        <span class="close-menu" onclick="toggleSidebar()">&times;</span>
        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="history.php">HISTORY</a>
            <a href="logout.php">LOGOUT</a>
        <?php else: ?>
            <a href="login.php">LOGIN</a>
        <?php endif; ?>
    </div>

    <div id="page-content"><section id="about" class="about-section">
        <div class="about-container">
            
            <div class="about-image-stack">
                <img src="images/6.jpg" alt="About 1" class="about-img img-a">
                <img src="images/11.jpg" alt="About 2" class="about-img img-b">
                <img src="images/17.jpg" alt="About 3" class="about-img img-c">
                <img src="images/1.jpg" alt="About 4" class="about-img img-d">
            </div>

            <div class="about-text">
                <h2 class="section-subtitle">OUR MISSION</h2>
                <h3 class="section-title-large">Real Food.<br>Real Energy.</h3>
                <p>At Oats To Go, our goal is simple: to make healthy, sustainable eating effortless. We believe that absolute convenience shouldn't require compromising on your physiological health or the environment.</p>
                <p>Every bowl we craft is purposefully designed to fuel your day with high-quality, nutrient-dense ingredients while actively supporting sustainable agricultural practices and local communities.</p>
                
            </div>

        </div>
    </section>

    <section id="sdg" class="sdg-section">
        <div class="sdg-header">
            <h2>OUR SDG 3 COMMITMENT</h2>
            <p>(Good Health and Wellbeing)</p>
        </div>
        <div class="sdg-grid">
            <div class="sdg-item">
                <a href="#nutrition-link" class="sdg-img-link"><img src="images/stock1.jpg" alt="Nutrition" class="sdg-icon"></a>
                <h3>Nutrition</h3>
                <p>Focusing on balanced, whole foods and nutrient-dense meals that fuel the body and support long-term physiological health.</p>
            </div>
            <div class="sdg-item">
                <a href="#energy-link" class="sdg-img-link"><img src="images/stock2.png" alt="Energy" class="sdg-icon"></a>
                <h3>Energy</h3>
                <p>Maximizing daily vitality and metabolic efficiency through wholesome eating habits, consistent nourishment, and proper lifestyle choices.</p>
            </div>
            <div class="sdg-item">
                <a href="#community-link" class="sdg-img-link"><img src="images/stock3.jpg" alt="Community Health" class="sdg-icon"></a>
                <h3>Community Health</h3>
                <p>Extending wellness beyond the individual by fostering supportive environments, accessible healthcare resources, and collective well-being.</p>
            </div>
        </div>
    </section>

    <!-- =========================================
       CONTACT US SECTION
       ========================================= -->
    <section id="contact" class="contact-section">
        <div class="contact-container">
            <h2>Get In Touch</h2>
            <p>Have a question, a suggestion, or just want to say hello? We'd love to hear from you! Fill out the form below and we'll get back to you as soon as possible.</p>
            
            <form action="#" method="POST" class="contact-form">
                <input type="text" name="name" placeholder="Your Name" required>
                <input type="email" name="email" placeholder="Your Email" required>
                <textarea name="message" rows="6" placeholder="Your Message" required></textarea>
                <button type="submit" class="btn-solid">Send Message</button>
            </form>
        </div>
    </section>

    <footer class="bottom-footer">
        <p class="footer-text">OATS TO GO © 2026</p>
    </footer></div>

    <script>
        // --- MODAL LOGIC (Placeholder to prevent errors) ---
        // Although the modal isn't on this page, the `openModal` in the nav needs the function to exist.
        function openModal(bowlName, basePrice) {
            // In a real scenario, you might want to redirect to the builder page
            // or implement a shared modal. For now, we'll just log it.
            console.log(`Attempted to order: ${bowlName} for ${basePrice}`);
            alert("To customize your order, please visit the Home page!");
        }

        function closeModal() {
            // Placeholder
        }

        function updateItemQty(btnElement, change, name, price) {
            // Placeholder
        }

        function updateCartDisplay() {
            // Placeholder
        }

        // --- CAROUSEL LOGIC (Placeholder) ---
        function changeSlide(step) {
            // Placeholder
        }

        // Initialize dummy variables if other scripts expect them
        let cartItems = {};
        let currentBasePrice = 0;
        let currentBaseName = "";


        // --- SIDEBAR LOGIC ---
        function toggleSidebar() {
            const sidebar = document.getElementById("sidebar");
            sidebar.classList.toggle("active");
        }

        // --- SMOOTH SCROLL LOGIC ---
        function smoothScrollTo(targetSelector, duration, offset = 0) {
            const target = document.querySelector(targetSelector);
            if (!target) return;
            
            const targetPosition = target.getBoundingClientRect().top + window.scrollY - offset;
            const startPosition = window.scrollY;
            const distance = targetPosition - startPosition;
            let startTime = null;

            function animation(currentTime) {
                if (startTime === null) startTime = currentTime;
                const timeElapsed = currentTime - startTime;
                const run = ease(timeElapsed, startPosition, distance, duration);
                window.scrollTo(0, run);
                if (timeElapsed < duration) requestAnimationFrame(animation);
            }

            function ease(t, b, c, d) {
                t /= d / 2;
                if (t < 1) return c / 2 * t * t + b;
                t--;
                return -c / 2 * (t * (t - 2) - 1) + b;
            }

            requestAnimationFrame(animation);
        }

        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;
                
                // Using 90 for the offset to account for the sticky navbar height
                const offset = 90; 
                smoothScrollTo(targetId, 800, offset); 
            });
        });
    </script>

    </body>
</html>