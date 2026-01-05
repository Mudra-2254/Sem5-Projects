<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Venera</title>
    <?php include "topscript.php" ?>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Playfair Display', serif;
            background-color: #F5F5F0;
            color: #000;
        }

        .about-border-head {
            padding: 20px;
            margin-bottom: 30px;
            border-radius: 10px;
            background-color: #fff;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }

        .about-border-head h2 {
            font-weight: 700;
            color: #3B2A3E;
        }

        .about-border-head p {
            font-size: 1.05rem;
            line-height: 1.6;
        }

        .shimmer-text {
            background: linear-gradient(90deg, #FFD1DC, #EA9BCB, #D6C3E2, #EA9BCB, #FFD1DC);
            background-size: 300% 100%;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: shimmer 3s linear infinite;
        }

        @keyframes shimmer {
            0% { background-position: -300% 0; }
            100% { background-position: 300% 0; }
        }

        .images img {
            width: 100%;
            height: 500px;
            object-fit: cover;
            border-radius: 10px;
        }
    </style>
</head>

<body>
    <?php include "nav.php" ?>

    <div class="container">
        <!-- Hero Image -->
        <div class="row">
            <div class="images mt-1">
                <img src="images/bgph_1.jpg" alt="Venera Perfumes">
            </div>
        </div> 

        <!-- About Us -->
        <div class="row">
            <div class="col-md-3"></div>
            <div class="col-md-6">
                <div class="about-border-head">
                    <h2 class="shimmer-text" align="center">About Us</h2>
                    <p>
                        <strong>Venera</strong> is your destination for luxury perfumes that exude elegance, sophistication, and unforgettable charm.  
                        Each fragrance is carefully crafted to create a unique signature, leaving an impression wherever you go.
                    </p>
                </div>    
            </div> 
            <div class="col-md-3"></div>
        </div>

        <!-- Mission and Vision -->
        <div class="row">
            <div class="col-md-6">
                <div class="about-border-head">
                    <h2 class="shimmer-text" align="center">Our Mission</h2>
                    <p>
                        Our mission is to craft exquisite scents that elevate elegance and confidence.  
                        We aim to inspire individuality through luxurious fragrances that leave a lasting impression.
                    </p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="about-border-head">
                    <h2 class="shimmer-text" align="center">Our Vision</h2>
                    <p>
                        Our vision is to become the world’s premier luxury perfume brand, celebrated for timeless scents that captivate the senses.  
                        At Venera, we believe every fragrance tells a story — of elegance, passion, and style.
                    </p>
                </div>
            </div>
        </div> 
    </div>

    <?php include "footer.php" ?>
</body>
</html>
