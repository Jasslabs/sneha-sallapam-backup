<?php
require_once 'db_connect.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bhavana Sallapam | Housing Project</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;700;800&family=Manjari:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        :root {
            --primary: #00b894;
            --secondary: #2d3436;
            --accent: #fdcb6e;
            --dark: #1e272e;
            --light: #f8f9fa;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: #fdfbf7;
            color: var(--secondary);
            overflow-x: hidden;
        }

        /* --- 1. Hero Section --- */
        .project-hero {
            position: relative;
            height: 70vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            color: white;
            background: linear-gradient(rgba(97, 93, 93, 0.6), rgba(105, 99, 99, 0.8)), 
                        url('images/bhavansallapam2.png') no-repeat center center/cover;
            background-size: cover;
            background-position: center;
        }

        .hero-title {
            font-size: clamp(2.5rem, 6vw, 4.5rem);
            font-weight: 800;
            text-shadow: 0 5px 15px rgba(0,0,0,0.3);
            color: blueviolet;
        }

        /* --- 2. Intro Poster Container --- */
        .intro-poster-wrapper {
            margin-top: -100px;
            position: relative;
            z-index: 10;
        }

        .glass-poster-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: 30px;
            padding: 40px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.1);
            border: 1px solid rgba(255,255,255,0.3);
        }

        .poster-image-frame {
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }

        /* --- 3. Office Bearers Section --- */
        .bearers-section {
            background: #fff;
            padding: 100px 0;
        }

        .bearers-container {
            background: var(--light);
            border-radius: 40px;
            padding: 60px 20px;
            text-align: center;
        }

        .bearers-poster {
            max-width: 1000px;
            width: 100%;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            border: 8px solid white;
        }

        /* --- 4. Housing Gallery (Modest Homes) --- */
        .gallery-item {
            border-radius: 20px;
            overflow: hidden;
            background: white;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            height: 100%;
            transition: transform 0.3s ease;
        }

        .gallery-item:hover { transform: translateY(-10px); }

        .house-img {
            width: 100%;
            height: 250px;
            object-fit: cover;
        }

        .house-details {
            padding: 20px;
        }

        /* Utilities */
        .malayalam-text { font-family: 'Manjari', sans-serif; line-height: 1.6; }
        .section-title { font-weight: 800; margin-bottom: 1.5rem; position: relative; }
        .section-title::after {
            content: ''; display: block; width: 60px; height: 4px; background: var(--primary); margin-top: 10px;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-light bg-white sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php"><i class="fas fa-chevron-left me-2"></i> Bhavana Sallapam</a>
        </div>
    </nav>

    <header class="project-hero">
        <div class="container text-center" data-aos="fade-up">
            <h1 class="hero-title">ഭവന സല്ലാപം</h1>
            <p class="lead malayalam-text" style="
                color: #ebe7e4;
                font-size: 2.4rem;
                line-height: 1.8;
                text-align: center;
                padding: 20px;
                background: rgba(243, 156, 18, 0.05);
                border-radius: 8px;
                border-left: 4px solid #F39C12;
                ">
                അഭയമില്ലാത്തവർക്ക് സ്നേഹത്തിന്റെ തണൽക്കൂട്ട്
                </p>
        </div>
    </header>

    <section class="intro-poster-wrapper">
        <div class="container">
            <div class="glass-poster-card" data-aos="fade-up">
                <div class="row align-items-center g-5">
                    <div class="col-lg-5">
                        <div class="poster-image-frame">
                            <img src="images/bhavansall1.jpeg" class="img-fluid" alt="Introduction Poster">
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <h2 class="section-title">Project Introduction</h2>
                        <p class="malayalam-text fs-5">
                            സ്വന്തമായൊരു വീട് എന്നത് ഏതൊരു മനുഷ്യന്റെയും അടിസ്ഥാനപരമായ സ്വപ്നമാണ്. സാമ്പത്തികമായി ഏറെ പിന്നോക്കം നിൽക്കുന്ന കുടുംബങ്ങൾക്ക് സുരക്ഷിതമായ ഒരു പാർപ്പിടം ഒരുക്കി നൽകുക എന്നതാണ് ഈ പദ്ധതിയുട ലക്ഷ്യം.
                        </p>
                        <p class="text-muted">
                            Bhavana Sallapam focuses on constructing functional, durable, and dignified homes for those living in temporary shelters or dilapidated conditions across our community.
                        </p>
                        <div class="row mt-4 g-3">
                            <div class="col-6">
                                <div class="p-3 border rounded-4 bg-light">
                                    <h4 class="fw-bold text-primary mb-0">500+</h4>
                                    <small>Sq. Ft Area</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-3 border rounded-4 bg-light">
                                    <h4 class="fw-bold text-primary mb-0">Basic</h4>
                                    <small>Amenities Included</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container py-5">
            <div class="text-center mb-5" data-aos="fade-up">
                <h2 class="fw-bold">Our Completed Projects</h2>
                <p class="text-muted">Standard 1-2 Bedroom basic homes built for families in need.</p>
            </div>
            
            <div class="row g-4">
                <div class="col-md-4" data-aos="fade-up">
                    <div class="gallery-item">
                        <img src="https://images.unsplash.com/photo-1589939705384-5185137a7f0f?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" class="house-img" alt="Modest Indian Home">
                        
                        <div class="house-details">
                            <h5 class="fw-bold mb-1">Standard Concrete Unit</h5>
                            <p class="small text-muted mb-0"><i class="fas fa-map-marker-alt me-1"></i> Completed: Sept 2024</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="gallery-item">
                        <img src="images/brickstruct.png" class="house-img" alt="Basic Housing">
                        
                        <div class="house-details">
                            <h5 class="fw-bold mb-1">Brick-Wall Shelter</h5>
                            <p class="small text-muted mb-0"><i class="fas fa-map-marker-alt me-1"></i> Completed: Jan 2025</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="gallery-item">
                        <img src="https://images.unsplash.com/photo-1510798831971-661eb04b3739?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" class="house-img" alt="Simple House">
                        
                        <div class="house-details">
                            <h5 class="fw-bold mb-1">Safety First Unit</h5>
                            <p class="small text-muted mb-0"><i class="fas fa-map-marker-alt me-1"></i> Completed: June 2024</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="bearers-section">
        <div class="container">
            <div class="bearers-container" data-aos="zoom-in">
                <div class="mb-5">
                    <h2 class="fw-bold">Office Bearers</h2>
                    <p class="text-muted malayalam-text">ഭവന സല്ലാപം കമ്മിറ്റി അംഗങ്ങൾ</p>
                </div>
                <img src="images/bhavansall.jpeg" class="bearers-poster" alt="Office Bearers Poster">
                
            </div>
        </div>
    </section>

    <section class="py-5 text-center">
        <div class="container">
            <div class="p-5 bg-dark text-white rounded-5 shadow-lg">
                <h2 class="fw-bold mb-4">Support This Mission</h2>
                <p class="lead mb-4">Your small contribution helps us buy bricks for someone's dream home.</p>
                <a href="donate1.php" class="btn btn-primary btn-lg rounded-pill px-5">Contribute Now</a>
            </div>
        </div>
    </section>

    <footer class="py-4 text-center border-top mt-5">
        <p class="text-muted small mb-0">&copy; <?php echo date('Y'); ?> Bhavana Sallapam | Snehasallapam Initiative</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 1000, once: true });
    </script>
</body>
</html>