<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Responsive Banner Component</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
        }

        /* Hero Banner Style */
        .hero-banner {
            position: relative;
            width: 100%;
            height: 600px;
            overflow: hidden;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .hero-banner img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
        }

        .hero-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.8) 0%, rgba(118, 75, 162, 0.6) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 20px;
        }

        .hero-content {
            color: white;
            max-width: 800px;
            animation: fadeInUp 1s ease;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .hero-content h1 {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 20px;
            text-shadow: 2px 2px 10px rgba(0,0,0,0.3);
            line-height: 1.2;
        }

        .hero-content p {
            font-size: 1.3rem;
            margin-bottom: 30px;
            text-shadow: 1px 1px 5px rgba(0,0,0,0.3);
        }

        .hero-btn {
            display: inline-block;
            padding: 15px 40px;
            background: white;
            color: #667eea;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }

        .hero-btn:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.4);
            background: #ffeb3b;
        }

        .hero-btn i {
            margin-left: 10px;
            transition: transform 0.3s ease;
        }

        .hero-btn:hover i {
            transform: translateX(5px);
        }

        /* Full Width Banner Style */
        .full-width-banner {
            position: relative;
            width: 100%;
            height: 400px;
            overflow: hidden;
            margin: 40px 0;
        }

        .full-width-banner img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .full-width-banner:hover img {
            transform: scale(1.05);
        }

        /* Contained Banner Style */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .contained-banner {
            position: relative;
            width: 100%;
            height: 350px;
            border-radius: 20px;
            overflow: hidden;
            margin: 40px 0;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }

        .contained-banner img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .contained-banner:hover img {
            transform: scale(1.1);
        }

        .banner-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            padding: 30px;
            background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
            color: white;
        }

        .banner-overlay h2 {
            font-size: 2rem;
            margin-bottom: 10px;
        }

        .banner-overlay p {
            font-size: 1rem;
            opacity: 0.9;
        }

        /* Split Banner Style */
        .split-banner {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin: 40px 0;
        }

        .split-banner-item {
            position: relative;
            height: 300px;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .split-banner-item:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.25);
        }

        .split-banner-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .split-banner-item:hover img {
            transform: scale(1.15);
        }

        .split-banner-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.7), rgba(244, 144, 235, 0.7));
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 20px;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .split-banner-item:hover .split-banner-overlay {
            opacity: 1;
        }

        .split-banner-content {
            color: white;
        }

        .split-banner-content h3 {
            font-size: 1.8rem;
            margin-bottom: 10px;
        }

        .split-banner-content p {
            font-size: 1rem;
        }

        /* Carousel Banner Style */
        .carousel-banner {
            position: relative;
            width: 100%;
            height: 500px;
            overflow: hidden;
            margin: 40px 0;
        }

        .carousel-slides {
            display: flex;
            transition: transform 0.5s ease-in-out;
            height: 100%;
        }

        .carousel-slide {
            min-width: 100%;
            height: 100%;
            position: relative;
        }

        .carousel-slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .carousel-controls {
            position: absolute;
            top: 50%;
            width: 100%;
            display: flex;
            justify-content: space-between;
            transform: translateY(-50%);
            padding: 0 20px;
            z-index: 10;
        }

        .carousel-btn {
            background: rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(10px);
            border: none;
            color: white;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            cursor: pointer;
            font-size: 1.5rem;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .carousel-btn:hover {
            background: rgba(255, 255, 255, 0.5);
            transform: scale(1.1);
        }

        .carousel-indicators {
            position: absolute;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 10px;
            z-index: 10;
        }

        .indicator {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.5);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .indicator.active {
            background: white;
            width: 30px;
            border-radius: 6px;
        }

        /* Responsive Styles */
        @media (max-width: 992px) {
            .hero-banner {
                height: 500px;
            }

            .hero-content h1 {
                font-size: 2.5rem;
            }

            .hero-content p {
                font-size: 1.1rem;
            }

            .full-width-banner,
            .carousel-banner {
                height: 350px;
            }

            .split-banner {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .hero-banner {
                height: 400px;
            }

            .hero-content h1 {
                font-size: 2rem;
            }

            .hero-content p {
                font-size: 1rem;
            }

            .hero-btn {
                padding: 12px 30px;
                font-size: 1rem;
            }

            .full-width-banner,
            .contained-banner,
            .carousel-banner {
                height: 250px;
            }

            .split-banner-item {
                height: 200px;
            }

            .banner-overlay h2 {
                font-size: 1.5rem;
            }

            .carousel-btn {
                width: 40px;
                height: 40px;
                font-size: 1.2rem;
            }
        }

        @media (max-width: 480px) {
            .hero-banner {
                height: 350px;
            }

            .hero-content h1 {
                font-size: 1.5rem;
            }

            .hero-content p {
                font-size: 0.9rem;
            }

            .full-width-banner,
            .contained-banner,
            .carousel-banner {
                height: 200px;
            }
        }
    </style>
</head>
<body>
    <!-- Hero Banner with Overlay -->
    <div class="hero-banner">
        <img src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=1920&q=80" alt="Hero Banner">
        <div class="hero-overlay">
            <div class="hero-content">
                <h1>Discover Amazing Adventures</h1>
                <p>Join us for unforgettable experiences and create memories that last a lifetime</p>
                <a href="#" class="hero-btn">Get Started <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </div>

    <div class="container">
        <!-- Contained Banner with Overlay -->
        <div class="contained-banner">
            <img src="https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?auto=format&fit=crop&w=1920&q=80" alt="Contained Banner">
            <div class="banner-overlay">
                <h2>Explore the World</h2>
                <p>Discover breathtaking destinations around the globe</p>
            </div>
        </div>

        <!-- Split Banner -->
        <div class="split-banner">
            <div class="split-banner-item">
                <img src="https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?auto=format&fit=crop&w=1000&q=80" alt="Split Banner 1">
                <div class="split-banner-overlay">
                    <div class="split-banner-content">
                        <h3>Mountain Adventures</h3>
                        <p>Conquer new heights</p>
                    </div>
                </div>
            </div>
            <div class="split-banner-item">
                <img src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1000&q=80" alt="Split Banner 2">
                <div class="split-banner-overlay">
                    <div class="split-banner-content">
                        <h3>Beach Paradise</h3>
                        <p>Relax by the ocean</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Full Width Banner -->
    <div class="full-width-banner">
        <img src="https://images.unsplash.com/photo-1469474968028-56623f02e42e?auto=format&fit=crop&w=1920&q=80" alt="Full Width Banner">
    </div>

    <div class="container">
        <!-- Carousel Banner -->
        <div class="carousel-banner">
            <div class="carousel-slides" id="carouselSlides">
                <div class="carousel-slide">
                    <img src="https://images.unsplash.com/photo-1530789253388-582c481c54b0?auto=format&fit=crop&w=1920&q=80" alt="Slide 1">
                    <div class="hero-overlay">
                        <div class="hero-content">
                            <h1>Slide 1</h1>
                            <p>Beautiful landscapes await you</p>
                        </div>
                    </div>
                </div>
                <div class="carousel-slide">
                    <img src="https://images.unsplash.com/photo-1527489377706-5bf97e608852?auto=format&fit=crop&w=1920&q=80" alt="Slide 2">
                    <div class="hero-overlay">
                        <div class="hero-content">
                            <h1>Slide 2</h1>
                            <p>Adventure is calling</p>
                        </div>
                    </div>
                </div>
                <div class="carousel-slide">
                    <img src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=1920&q=80" alt="Slide 3">
                    <div class="hero-overlay">
                        <div class="hero-content">
                            <h1>Slide 3</h1>
                            <p>Create lasting memories</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="carousel-controls">
                <button class="carousel-btn" onclick="moveSlide(-1)"><i class="fas fa-chevron-left"></i></button>
                <button class="carousel-btn" onclick="moveSlide(1)"><i class="fas fa-chevron-right"></i></button>
            </div>
            <div class="carousel-indicators" id="indicators"></div>
        </div>
    </div>

    <script>
        // Carousel functionality
        let currentSlide = 0;
        const slides = document.querySelectorAll('.carousel-slide');
        const slidesContainer = document.getElementById('carouselSlides');
        const indicatorsContainer = document.getElementById('indicators');

        // Create indicators
        slides.forEach((_, index) => {
            const indicator = document.createElement('div');
            indicator.className = `indicator ${index === 0 ? 'active' : ''}`;
            indicator.onclick = () => goToSlide(index);
            indicatorsContainer.appendChild(indicator);
        });

        function updateCarousel() {
            slidesContainer.style.transform = `translateX(-${currentSlide * 100}%)`;
            
            // Update indicators
            document.querySelectorAll('.indicator').forEach((indicator, index) => {
                indicator.classList.toggle('active', index === currentSlide);
            });
        }

        function moveSlide(direction) {
            currentSlide += direction;
            if (currentSlide < 0) currentSlide = slides.length - 1;
            if (currentSlide >= slides.length) currentSlide = 0;
            updateCarousel();
        }

        function goToSlide(index) {
            currentSlide = index;
            updateCarousel();
        }

        // Auto-play carousel
        setInterval(() => {
            moveSlide(1);
        }, 5000);
    </script>
</body>
</html>