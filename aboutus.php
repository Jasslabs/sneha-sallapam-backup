<?php
require_once 'db_connect.php';

// Fetch Team Members from Hierarchy Table
$team_sql = "SELECT * FROM hierarchy ORDER BY parent_id ASC, id ASC";
$team_res = $conn->query($team_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | Snehasallapam</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;500;700;800&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        :root {
            --primary: #4361ee;
            --secondary: #3a0ca3;
            --accent: #f72585;
            --dark: #0f172a;
            --light: #f8f9fa;
        }

        body {
            font-family: 'Inter', sans-serif;
            color: #475569;
            background-color: #ffffff;
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5, .display-font {
            font-family: 'Outfit', sans-serif;
            color: var(--dark);
        }

        /* --- Custom Navbar (Matches Index) --- */
        .navbar {
            padding: 20px 0;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        }
        .navbar-brand { font-weight: 800; color: var(--secondary) !important; }
        .nav-link { font-weight: 500; color: #64748b !important; }
        .nav-link:hover, .nav-link.active { color: var(--primary) !important; }

        /* --- Hero Section --- */
        .page-hero {
            position: relative;
            padding: 120px 0 80px;
            background: linear-gradient(135deg, #fdfbf7 0%, #f0f4ff 100%);
            overflow: hidden;
        }
        
        .hero-blob {
            position: absolute;
            width: 500px;
            height: 500px;
            background: linear-gradient(135deg, rgba(67, 97, 238, 0.1), rgba(247, 37, 133, 0.1));
            border-radius: 50%;
            filter: blur(80px);
            z-index: 0;
        }
        .blob-1 { top: -100px; right: -100px; }
        .blob-2 { bottom: -100px; left: -100px; }

        .hero-img-container {
            position: relative;
            z-index: 2;
        }
        
        .hero-img {
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.15);
            transform: rotate(-2deg);
            transition: transform 0.5s ease;
        }
        
        .hero-img:hover { transform: rotate(0deg) scale(1.02); }

        /* --- Stats Section --- */
        .stats-section {
            background: var(--dark);
            color: white;
            padding: 80px 0;
            position: relative;
        }
        
        .stat-item h3 { color: var(--primary); font-size: 3.5rem; font-weight: 800; margin-bottom: 0; }
        .stat-item p { color: #94a3b8; font-size: 1.1rem; }

        /* --- Mission Cards --- */
        .mission-card {
            border: none;
            border-radius: 20px;
            padding: 40px;
            background: white;
            box-shadow: 0 10px 40px rgba(0,0,0,0.05);
            height: 100%;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .mission-card:hover { transform: translateY(-10px); box-shadow: 0 20px 50px rgba(0,0,0,0.1); }
        
        .mission-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; width: 4px; height: 100%;
            background: var(--primary);
        }
        
        .icon-box {
            width: 70px; height: 70px;
            background: #eff6ff;
            color: var(--primary);
            border-radius: 16px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.8rem;
            margin-bottom: 25px;
        }

        /* --- Team Grid --- */
        .team-card {
            border: none;
            background: transparent;
            text-align: center;
            transition: all 0.3s ease;
        }
        
        .team-img-wrapper {
            width: 180px;
            height: 180px;
            margin: 0 auto 20px;
            position: relative;
            border-radius: 50%;
            padding: 5px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
        }
        
        .team-img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 50%;
            border: 4px solid white;
            transition: all 0.3s ease;
        }
        
        .team-card:hover .team-img { transform: scale(1.05); }
        
        .team-role {
            display: inline-block;
            padding: 5px 15px;
            background: #eff6ff;
            color: var(--primary);
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 10px;
        }

        /* --- CTA --- */
        .cta-section {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            border-radius: 30px;
            padding: 80px 40px;
            text-align: center;
            color: white;
            margin: 80px 0;
        }
        
        .btn-white {
            background: white;
            color: var(--primary);
            padding: 15px 40px;
            border-radius: 50px;
            font-weight: 700;
            transition: all 0.3s;
        }
        
        .btn-white:hover {
            background: var(--dark);
            color: white;
            transform: translateY(-3px);
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-hands-helping me-2"></i>Snehasallapam
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link active" href="about.php">About Us</a></li>
                    <li class="nav-item"><a class="nav-link" href="events1.php">Events</a></li>
                    <li class="nav-item"><a class="nav-link" href="gallery.php">Gallery</a></li>
                    <li class="nav-item ms-3">
                        <a href="donate.php" class="btn btn-primary rounded-pill px-4">Donate</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="page-hero">
        <div class="hero-blob blob-1"></div>
        <div class="hero-blob blob-2"></div>
        
        <div class="container position-relative z-2">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0" data-aos="fade-right">
                    <span class="text-primary fw-bold text-uppercase letter-spacing-2">Who We Are</span>
                    <h2 class="display-5 fw-bold mt-3 mb-4">സ്നേഹസല്ലാപം <span style="color: var(--primary);">കാരുണ്യത്തിന്റെ കൈപ്പട</span></h2>
                    <p class="lead mb-4 text-muted">
                        സ്നേഹസല്ലാപം ഒരു സംഘടന മാത്രമല്ല, 
                        സേവന സന്നദ്ധതയുടെ ഒരു പ്രസ്ഥാനമാണ്. നന്മയുള്ള ഹൃദയങ്ങളെയും സഹായം ആവശ്യമുള്ളവരെയും തമ്മിൽ ബന്ധിപ്പിക്കുന്ന, വിശ്വാസത്തിലും സ്നേഹത്തിലും കെട്ടിപ്പടുത്ത ഒരു കൂട്ടായ്മ.
                    </p>
                    <div class="d-flex gap-3">
                        <a href="#team" class="btn btn-dark rounded-pill px-4 py-2">Meet the Team</a>
                        <a href="#mission" class="btn btn-outline-dark rounded-pill px-4 py-2">Our Mission</a>
                    </div>
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <div class="hero-img-container text-center">
                        <img src="images/snehaboutus1.png" alt="Volunteers" class="img-fluid hero-img">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="stats-section">
        <div class="container">
            <div class="row text-center g-4">
                <div class="col-md-3 col-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="stat-item">
                        <h3>12+</h3>
                        <p>Years of Service</p>
                    </div>
                </div>
                <div class="col-md-3 col-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="stat-item">
                        <h3>5k+</h3>
                        <p>Families Helped</p>
                    </div>
                </div>
                <div class="col-md-3 col-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="stat-item">
                        <h3>₹1Cr+</h3>
                        <p>Aid Distributed</p>
                    </div>
                </div>
                <div class="col-md-3 col-6" data-aos="fade-up" data-aos-delay="400">
                    <div class="stat-item">
                        <h3>200+</h3>
                        <p>Active Volunteers</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="mission" class="py-5 my-5">
        <div class="container">
            <div class="row g-4 align-items-stretch">
                <div class="col-lg-6" data-aos="fade-up">
                    <div class="mission-card">
                        <div class="icon-box">
                            <i class="fas fa-bullseye"></i>
                        </div>
                        <h2 class="fw-bold mb-3">Our Mission</h2>
                        <p class="text-muted fs-5">
                            To alleviate poverty and suffering by providing timely financial aid, educational support, and medical assistance. We aim to create a transparent ecosystem where every donation reaches the right hands without bureaucratic delays.
                        </p>
                    </div>
                </div>
                
                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="mission-card">
                        <div class="icon-box" style="background: #fdf2f8; color: var(--accent);">
                            <i class="fas fa-eye"></i>
                        </div>
                        <h2 class="fw-bold mb-3">Our Vision</h2>
                        <p class="text-muted fs-5">
                            A society where compassion is the currency and no one is left behind. We envision a future where technology bridges the gap between donors and beneficiaries, ensuring 100% transparency and trust in charity.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <span class="text-primary fw-bold text-uppercase">Why Trust Us</span>
                <h2 class="fw-bold display-6 mt-2">Core Values</h2>
            </div>
            
            <div class="row g-4 text-center">
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="p-4">
                        <i class="fas fa-file-invoice-dollar fa-3x text-primary mb-3"></i>
                        <h4 class="fw-bold">Transparency</h4>
                        <p class="text-muted">Every rupee collected is accounted for. We provide detailed reports to our donors.</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="p-4">
                        <i class="fas fa-heart fa-3x text-danger mb-3"></i>
                        <h4 class="fw-bold">Compassion</h4>
                        <p class="text-muted">We serve with empathy, treating every beneficiary with the dignity they deserve.</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="p-4">
                        <i class="fas fa-bolt fa-3x text-warning mb-3"></i>
                        <h4 class="fw-bold">Efficiency</h4>
                        <p class="text-muted">Our streamlined processes ensure help reaches those in need in record time.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="team" class="py-5 my-5">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <span class="text-primary fw-bold text-uppercase">The People Behind</span>
                <h2 class="fw-bold display-6 mt-2">Our Leadership</h2>
            </div>

            <div class="row g-4 justify-content-center">
                <?php 
                if($team_res->num_rows > 0):
                    while($member = $team_res->fetch_assoc()):
                        // Determine Image
                        $img_url = !empty($member['image_url']) ? $member['image_url'] : "https://ui-avatars.com/api/?name=" . urlencode($member['name']) . "&background=random";
                ?>
                    <div class="col-lg-3 col-md-4 col-sm-6" data-aos="fade-up">
                        <div class="team-card">
                            <div class="team-img-wrapper">
                                <img src="<?php echo htmlspecialchars($img_url); ?>" alt="<?php echo htmlspecialchars($member['name']); ?>" class="team-img">
                            </div>
                            <span class="team-role"><?php echo htmlspecialchars($member['role']); ?></span>
                            <h5 class="fw-bold mt-2"><?php echo htmlspecialchars($member['name']); ?></h5>
                            <div class="mt-2 text-muted small">
                                <i class="fab fa-linkedin me-2 cursor-pointer"></i>
                                <i class="fas fa-envelope cursor-pointer"></i>
                            </div>
                        </div>
                    </div>
                <?php 
                    endwhile; 
                else:
                ?>
                    <div class="col-12 text-center text-muted">Team members are being updated.</div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <div class="container" data-aos="zoom-in">
        <div class="cta-section">
            <h2 class="display-5 fw-bold mb-3">Ready to Make a Difference?</h2>
            <p class="lead mb-4 opacity-75">Join our community of changemakers. Your small contribution can change a life today.</p>
            <div class="d-flex justify-content-center gap-3 flex-wrap">
                <a href="donate.php" class="btn btn-white btn-lg">Donate Now</a>
                <a href="#" class="btn btn-outline-light btn-lg rounded-pill px-4">Become a Volunteer</a>
            </div>
        </div>
    </div>

    <footer class="bg-dark text-white pt-5 pb-3">
        <div class="container text-center">
            <p class="opacity-75">&copy; 2023 Snehasallapam. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            once: true
        });
    </script>
</body>
</html>