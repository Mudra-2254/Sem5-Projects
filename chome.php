<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Venera Perfume Store</title>
    <?php include 'topscript.php'; ?>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-color: #F5F5F0;
            --section-bg: #F5F5F0;
            --text-color: #000;
        }

        body {
            font-family: 'Playfair Display', serif;
            background: var(--bg-color);
            color: var(--text-color);
        }

        /* Hero Section */
        .hero {
            text-align: center;
            padding: 80px 20px;
            background: var(--bg-color);
        }

        .hero-title {
            font-size: 3rem;
            font-weight: 700;
            color: var(--text-color);
            min-height: 3.5rem;
            display: inline-block;
        }

        .hero-title::after {
            content: '|';
            animation: blink 0.7s infinite;
            margin-left: 2px;
            color: var(--text-color);
        }

        @keyframes blink {
            0%, 50%, 100% {
                opacity: 1;
            }

            25%, 75% {
                opacity: 0;
            }
        }

        .hero p {
            font-size: 1.25rem;
            font-style: italic;
            color: var(--text-color);
            margin-top: 15px;
        }

        /* Product Gallery Cards */
        .product-gallery .col-md-4 {
            display: flex;
            flex: 1 1 0;
            margin-bottom: 20px;
        }

        .product-gallery .card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            background: #FFD1DC;
            border: none;
            border-radius: 10px;
            display: flex;
            flex-direction: column;
            flex: 1 1 auto;
        }

        .product-gallery .card-img-top {
            height: 250px;
            object-fit: cover;
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
        }

        .product-gallery .card-body {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .product-gallery .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        /* Buttons - Explore & Learn More */
        .btn-explore,
        .btn-learn-more {
            background-color: #FFF8DC; /* Cornsilk */
            color: #000;
            border: none;
            font-weight: 600;
            letter-spacing: 0.5px;
            border-radius: 8px;
            padding: 8px 20px;
            font-size: 0.95rem;
            transition: all 0.4s ease;
        }

        .btn-explore:hover,
        .btn-learn-more:hover {
            background-color: #D6C3E2; /* classy contrast */
            color: #fff;
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        }

        /* About Section */
        .about-section {
            background: var(--section-bg);
            padding: 60px 20px;
            border-radius: 10px;
            color: var(--text-color);
        }

        .about-img {
            width: 100%;
            height: 350px;
            object-fit: cover;
            border-radius: 10px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .about-img:hover {
            transform: translateY(-10px) scale(1.05);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        /* Footer */
        footer {
            background-color: #3B2A3E;
            color: #fff;
        }

        footer a {
            color: #fff;
            text-decoration: none;
        }

        footer a:hover {
            color: #EA9BCB;
        }

        /* Responsive adjustments */
        @media (max-width: 992px) {
            .product-gallery .card-img-top {
                height: 220px;
            }
        }

        @media (max-width: 768px) {
            .product-gallery .card-img-top {
                height: 200px;
            }
        }

        @media (max-width: 576px) {
            .product-gallery .card-img-top {
                height: 180px;
            }
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <?php include 'nav.php'; ?>

    <!-- Hero Section -->
    <section class="hero">
        <h1 class="hero-title"></h1>
        <p>Discover fragrances crafted to captivate the senses and inspire confidence</p>
    </section>

    <!-- Trending Collection -->
    <div class="container my-5">
        <h2 class="text-center mb-5" style="color: var(--text-color);">Featured Collection</h2>
        <div class="row g-4 product-gallery">
            <div class="col-md-4 d-flex">
                <div class="card shadow-sm w-100">
                    <img src="images/bgph_1.jpg" class="card-img-top" alt="Elegant Aroma">
                    <div class="card-body">
                        <h5 class="card-title">Elegant Aroma</h5>
                        <p class="card-text">A sophisticated blend for every occasion.</p>
                        <a href="cviewproduct.php" class="btn btn-sm btn-explore">Explore</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 d-flex">
                <div class="card shadow-sm w-100">
                    <img src="images/bg_ph12.jpg" class="card-img-top" alt="Floral Essence">
                    <div class="card-body">
                        <h5 class="card-title">Floral Essence</h5>
                        <p class="card-text">Delightful floral fragrance that captivates the senses.</p>
                        <a href="cviewproduct.php" class="btn btn-sm btn-explore">Explore</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 d-flex">
                <div class="card shadow-sm w-100">
                    <img src="images/ph1.jpg" class="card-img-top" alt="Mystic Musk">
                    <div class="card-body">
                        <h5 class="card-title">Mystic Musk</h5>
                        <p class="card-text">A mysterious blend leaving a lasting impression.</p>
                        <a href="cviewproduct.php" class="btn btn-sm btn-explore">Explore</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- About Section -->
    <div class="container my-5 about-section">
        <div class="row align-items-center">
            <div class="col-md-6">
                <img src="images/bg_ph.jpg" class="about-img shadow" alt="About Venera Perfumes">
            </div>
            <div class="col-md-6">
                <h2>About Venera</h2>
                <p>
                    Venera specializes in luxury perfumes crafted with precision and elegance.
                    Our mission is to offer fragrances that evoke confidence, passion, and style.
                    Indulge in the finest blends designed for your unique personality.
                </p>
                <a href="#" class="btn btn-learn-more">Learn More</a>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <?php include "footer.php" ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Auto Typing Script -->
    <script>
        const phrases = [
            "Venera – Timeless Perfume Elegance",
            "Discover Fragrances That Inspire Confidence",
            "Luxury Scents Crafted for Your Senses"
        ];
        const heroTitle = document.querySelector(".hero-title");
        let phraseIndex = 0,
            charIndex = 0;
        let typingDelay = 100,
            erasingDelay = 50,
            delayBetweenPhrases = 2000;

        function type() {
            if (charIndex < phrases[phraseIndex].length) {
                heroTitle.textContent += phrases[phraseIndex].charAt(charIndex);
                charIndex++;
                setTimeout(type, typingDelay);
            } else {
                setTimeout(erase, delayBetweenPhrases);
            }
        }

        function erase() {
            if (charIndex > 0) {
                heroTitle.textContent = phrases[phraseIndex].substring(0, charIndex - 1);
                charIndex--;
                setTimeout(erase, erasingDelay);
            } else {
                phraseIndex = (phraseIndex + 1) % phrases.length;
                setTimeout(type, typingDelay);
            }
        }

        document.addEventListener("DOMContentLoaded", () => setTimeout(type, delayBetweenPhrases));
    </script>
</body>

</html>

















