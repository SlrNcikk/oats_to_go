<?php
session_start();
require 'db.php'; // Required for pulling dynamic ingredients

// Fetch dynamic ingredients for the modal builder
$addons = $conn->query("SELECT * FROM ingredients WHERE category = 'addon' AND is_active = 1");
$crunches = $conn->query("SELECT * FROM ingredients WHERE category = 'crunch' AND is_active = 1");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Oats To Go | Home</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Noto+Serif+Oriya:wght@400..700&display=swap" rel="stylesheet">
</head>
<body class="home-body">

    <nav class="top-nav">
        <div class="nav-left">
            <span class="hamburger" onclick="toggleSidebar()">&#9776;</span>
            <div class="logo-circle">
                <img src="logo.png" alt="Oats To Go Logo" class="actual-logo">
            </div>
            <ul class="nav-links">
                <li><a href="#home">HOME</a></li>
                <li><a href="#menu">SIGNATURES</a></li>
                <li><a href="missdg.php#about">ABOUT</a></li>
                <li><a href="missdg.php#contact">CONTACT</a></li>
                <li><a href="missdg.php#sdg">SDG</a></li>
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

   <div id="page-content"><main id="home" class="hero-section">
        <div class="carousel-container">
            
            <button class="slider-arrow prev" onclick="changeSlide(-1)" aria-label="Previous slide">&#10094;</button>

            <div class="carousel-viewport">
<div class="carousel-stage" id="carouselStage">

    <div class="hero-slide">
        <div class="hero-banner">
            <a href="#menu" class="banner-link" aria-label="Explore Menu">
                <picture>
                    <source media="(min-width: 769px)" srcset="images/Carr1.png">
                    <img src="images/Coo (1).png" alt="Fuel Your Day With Oats" class="responsive-hero-img">
                </picture>
            </a>
        </div>
    </div>

    <div class="hero-slide">
        <div class="hero-banner">
            <a href="#" class="banner-link" onclick="openModal('Mango Delight', 130); return false;" aria-label="Order Mango Delight">
                <picture>
                    <source media="(min-width: 769px)" srcset="images/Carr2.png">
                    <img src="images/Coo (2).png" alt="Mango Delight New Arrival" class="responsive-hero-img">
                </picture>
            </a>
        </div>
    </div>

    <div class="hero-slide">
        <div class="hero-banner">
            <div class="banner-link">
                <picture>
                    <source media="(min-width: 769px)" srcset="images/Carr3.png">
                    <img src="images/Coo (3).png" alt="Special Promo 3" class="responsive-hero-img">
                </picture>
            </div>
        </div>
    </div>

    <div class="hero-slide">
        <div class="hero-banner">
            <div class="banner-link">
                <picture>
                    <source media="(min-width: 769px)" srcset="images/Carr4.png">
                    <img src="images/Coo (4).png" alt="Special Promo 4" class="responsive-hero-img">
                </picture>
            </div>
        </div>
    </div>

    <div class="hero-slide slide-image-left">
        <div class="hero-banner">
            <div class="banner-link">
                <picture>
                    <source media="(min-width: 769px)" srcset="images/Carr5.png">
                    <img src="images/Coo (5).png" alt="Special Promo 5" class="responsive-hero-img">
                </picture>
            </div>
        </div>
    </div>

</div>
            </div>

            <button class="slider-arrow next" onclick="changeSlide(1)" aria-label="Next slide">&#10095;</button>
            
</div>
    </main>

    <section id="menu" class="menu-section">
        <div class="section-header">
            <h2>Signature Bowls</h2>
        </div>
        <div class="promo-grid">

            <!-- BOWL 1: Image Right -->
            <div class="promo-card">
                <div class="promo-content">
                    <h2>B-Berry Cheescake Oats</h2>
                    <p>Savor the perfect morning indulgence with these creamy overnight oats swirled with tangy berry compote and topped with a luscious cheesecake-inspired cream layer.</p>
                    <div class="promo-buttons">
                        <button class="btn-outline">Learn More</button>
                        <button class="btn-solid" onclick="openModal('B-Berry Cheescake Oats', 130)">Order Now</button>
                    </div>
                </div>
                <div class="promo-image">
                    <img src="images/9no.png" alt="B-Berry Cheescake Oats" class="cheesecake-img">
                </div>
            </div>
            
            <!-- BOWL 2: Image Left -->
            <div class="promo-card">
                <div class="promo-image">
                    <img src="images/24no.png" alt="Mango Delight" class="cheesecake-img">
                </div>
                <div class="promo-content">
                    <h2>Mango Delight</h2>
                    <p>Indulge in a refreshing blend of creamy oats layered with vibrant, juicy mango chunks and a hint of tropical sweetness.</p>
                    <div class="promo-buttons">
                        <button class="btn-outline">Learn More</button>
                        <button class="btn-solid" onclick="openModal('Mango Delight', 130)">Order Now</button>
                    </div>
                </div>
            </div>

            <!-- BOWL 3: Image Right -->
            <div class="promo-card">
                <div class="promo-content">
                    <h2>Peanut Butter Bliss</h2>
                    <p>Experience pure indulgence with these creamy overnight oats featuring a rich, velvety swirl of peanut butter and a satisfying crunch of roasted nuts.</p>
                    <div class="promo-buttons">
                        <button class="btn-outline">Learn More</button>
                        <button class="btn-solid" onclick="openModal('Peanut Butter Bliss', 130)">Order Now</button>
                    </div>
                </div>
                <div class="promo-image">
                    <img src="images/16no.png" alt="Peanut Butter Bliss" class="cheesecake-img">
                </div>
            </div>

            <!-- BOWL 4: Image Left -->
            <div class="promo-card">
                <div class="promo-image">
                    <img src="images/23no.png" alt="Apple Cinnamon" class="cheesecake-img">
                </div>
                <div class="promo-content">
                    <h2>Apple Cinnamon</h2>
                    <p>Warm up your morning with these spiced overnight oats, infused with aromatic cinnamon and tender, caramelized apple pieces for a comforting, pie-inspired treat.</p>
                    <div class="promo-buttons">
                        <button class="btn-outline">Learn More</button>
                        <button class="btn-solid" onclick="openModal('Apple Cinnamon', 130)">Order Now</button>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <footer class="bottom-footer">
        <p class="footer-text">&copy; 2026 Teamang. All Rights Reserved.</p>
    </footer></div>

   <!-- EASTER EGG MODAL -->
   <div id="easterEggModal" class="easter-egg-overlay">
        <div class="easter-egg-content">
            <span class="close-modal" onclick="closeEasterEgg()">&times;</span>
            <!-- Make sure you have this image in your /images/ folder -->
            <img src="images/east.png" alt="The Creators" class="easter-egg-image">
            <p class="easter-egg-caption">Website created by Teamang!</p>
        </div>
    </div>


   <!-- =========================================
         JAVASCRIPT LOGIC
         ========================================= -->
    <script>
        const isLoggedIn = <?php echo isset($_SESSION['user_id']) ? 'true' : 'false'; ?>;
        const modal = document.getElementById('orderModal');
        let currentBasePrice = 0;
        let currentBaseName = "";
        
        // The master cart array that holds [ {name: "Banana", price: 12, qty: 2} ]
        let cartItems = {};

        function openModal(bowlName, basePrice) {
            if (!isLoggedIn) {
                window.location.href = 'login.php'; // Redirect to login if not authenticated
                return; 
            }

            currentBaseName = bowlName;
            currentBasePrice = parseFloat(basePrice);
            
            document.getElementById('modalBaseTitle').innerText = bowlName;
            
            let priceDisplay = document.getElementById('modalBasePriceDisplay');
            if(priceDisplay) {
                priceDisplay.innerText = "₱" + currentBasePrice;
            }

            document.getElementById('baseBowlInput').value = bowlName;
            document.getElementById('basePriceInput').value = currentBasePrice;

            // Reset Everything on Open
            cartItems = {};
            document.querySelectorAll('.qty-count').forEach(el => el.innerText = "0");
            
            updateCartDisplay();
            
            modal.style.display = "flex";
            document.body.style.overflow = "hidden"; 
        }

        function closeModal() {
            modal.style.display = "none";
            document.body.style.overflow = "auto";
        }

        window.onclick = function(event) {
            if (event.target == modal) closeModal();
        }

       // --- SIDEBAR LOGIC ---
        function toggleSidebar() {
            const sidebar = document.getElementById("sidebar");
            // FIXED: Standardized class toggles to fully prevent element width layout collisions
            sidebar.classList.toggle("active");
        }

        // --- QUANTITY & JAR LOGIC ---
        function updateItemQty(btnElement, change, name, price) {
            const qtyDisplay = btnElement.parentElement.querySelector('.qty-count');
            let currentQty = parseInt(qtyDisplay.innerText);
            let newQty = currentQty + change;

            // Don't allow negative numbers
            if (newQty < 0) return;

            // Update the display number
            qtyDisplay.innerText = newQty;

            // Track it in our JS Object
            name = name.toUpperCase();
            if (!cartItems[name]) {
                cartItems[name] = { price: price, qty: 0 };
            }
            cartItems[name].qty = newQty;

            updateCartDisplay();
        }

        function updateCartDisplay() {
            let total = currentBasePrice;
            let hiddenHTML = '';
            let summaryHTML = '';
            const summaryList = document.getElementById('summaryList');

            // Add base bowl to summary list (Wireframe style)
            if (summaryList) {
                summaryHTML += `<li class="summary-item summary-base-item"><span>${currentBaseName}</span><span>${currentBasePrice.toFixed(2)} PHP</span></li>`;
            }

            for (const [name, data] of Object.entries(cartItems)) {
                if (data.qty > 0) {
                    const itemSubtotal = data.price * data.qty;
                    total += itemSubtotal;

                    for(let i=0; i<data.qty; i++) {
                        hiddenHTML += `<input type="hidden" name="items[]" value="${name}">`;
                    }

                    // Visible summary list (Wireframe style)
                    if (summaryList) {
                        summaryHTML += `<li class="summary-item"><span>${data.qty}x ${name}</span><span>${itemSubtotal.toFixed(2)} PHP</span></li>`;
                    }
                }
            }

            if (summaryList) {
                summaryList.innerHTML = summaryHTML;
            }

            document.getElementById('liveTotalDisplay').innerText = total.toFixed(2) + " PHP";
            document.getElementById('cartTotalInput').value = total.toFixed(2);
            document.getElementById('hiddenInputs').innerHTML = hiddenHTML;
        }

        // Smooth Scroll Logic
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
                // Pass 80 as an offset to account for any sticky top navigation height
                smoothScrollTo(targetId, 800, 80); 
            });
        });

        // --- CAROUSEL SLIDER LOGIC (stacked / peek behind active) ---
        const carouselStage = document.getElementById('carouselStage');
        const carouselViewport = document.querySelector('.carousel-viewport');
        const carouselContainer = document.querySelector('.carousel-container');
        const slides = Array.from(carouselStage.querySelectorAll('.hero-slide'));
        let slideIndex = 0;
        let slideTimer;
        let isAnimating = false;
        const SLIDE_MS = 550;

        function updateSlides(animate = true) {
            const count = slides.length;
            const prevIndex = (slideIndex - 1 + count) % count;
            const nextIndex = (slideIndex + 1) % count;

            slides.forEach((slide) => {
                slide.classList.remove('is-active', 'is-prev', 'is-next');
                if (!animate) slide.style.transition = 'none';
            });

            slides[slideIndex].classList.add('is-active');

            if (count > 2) {
                slides[prevIndex].classList.add('is-prev');
                slides[nextIndex].classList.add('is-next');
            } else if (count === 2) {
                const otherIndex = slideIndex === 0 ? 1 : 0;
                slides[otherIndex].classList.add(slideIndex === 0 ? 'is-next' : 'is-prev');
            }

            if (!animate) {
                void carouselStage.offsetHeight;
                slides.forEach((slide) => { slide.style.transition = ''; });
            }
        }

        function changeSlide(step) {
            if (isAnimating || slides.length < 2) return;
            isAnimating = true;
            slideIndex = (slideIndex + step + slides.length) % slides.length;
            updateSlides(true);
            resetTimer();
            setTimeout(() => { isAnimating = false; }, SLIDE_MS);
        }

        function autoSlide() {
            changeSlide(1);
        }

        function startTimer() {
            slideTimer = setInterval(autoSlide, 5000);
        }

        function resetTimer() {
            clearInterval(slideTimer);
            startTimer();
        }

        let touchStartX = 0;
        let touchStartY = 0;

        carouselViewport.addEventListener('touchstart', (e) => {
            touchStartX = e.changedTouches[0].screenX;
            touchStartY = e.changedTouches[0].screenY;
        }, { passive: true });

        carouselViewport.addEventListener('touchend', (e) => {
            const deltaX = e.changedTouches[0].screenX - touchStartX;
            const deltaY = e.changedTouches[0].screenY - touchStartY;

            if (Math.abs(deltaX) < 50 || Math.abs(deltaX) < Math.abs(deltaY)) return;

            if (deltaX < 0) changeSlide(1);
            else changeSlide(-1);
        }, { passive: true });

        // --- HOVER TO PAUSE LOGIC ---
        // When the mouse enters the carousel area, clear the auto-slide timer.
        carouselContainer.addEventListener('mouseenter', () => {
            clearInterval(slideTimer);
        });

        // When the mouse leaves, restart the auto-slide timer.
        carouselContainer.addEventListener('mouseleave', () => {
            resetTimer();
        });

        updateSlides(false);
        if (slides.length > 1) startTimer();
    </script>
    <script>
        // --- EASTER EGG LOGIC ---
        const easterEggModal = document.getElementById('easterEggModal');

        function showEasterEgg() {
            easterEggModal.style.display = 'flex';
        }

        function closeEasterEgg() {
            easterEggModal.style.display = 'none';
        }

        document.addEventListener('keydown', function(event) {
            // Check for Alt+T (or Alt+t)
            if (event.altKey && event.key.toLowerCase() === 't') {
                event.preventDefault(); // Prevent any default browser action
                showEasterEgg();
            }
        });
    </script>

</body>
</html>