<?php
    require_once 'db_connect.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scroll-Triggered Animations | Modern Landing Page</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #6c63ff;
            --secondary: #36d1dc;
            --accent: #ff6584;
            --dark: #1a1a2e;
            --light: #f8f9fa;
            --transition: all 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            --shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: var(--light);
            color: var(--dark);
            line-height: 1.6;
            overflow-x: hidden;
        }

        /* Scroll Progress Indicator */
        .scroll-progress {
            position: fixed;
            top: 0;
            left: 0;
            width: 0%;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            z-index: 1000;
            transition: width 0.1s;
        }

        /* Navigation */
        .main-nav {
            position: fixed;
            top: 0;
            width: 100%;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 999;
            box-shadow: var(--shadow);
            transition: var(--transition);
        }

        .logo {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--primary);
            text-decoration: none;
        }

        .logo span {
            color: var(--secondary);
        }

        .nav-links {
            display: flex;
            gap: 30px;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--dark);
            font-weight: 600;
            transition: var(--transition);
            position: relative;
        }

        .nav-links a:after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            background: var(--primary);
            bottom: -5px;
            left: 0;
            transition: var(--transition);
        }

        .nav-links a:hover:after {
            width: 100%;
        }

        /* Parallax Hero Section */
        .hero {
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 0 20px;
        }

        .parallax-bg {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            z-index: 0;
        }

        .parallax-layer {
            position: absolute;
            width: 100%;
            height: 100%;
            background-size: contain;
            background-repeat: no-repeat;
            background-position: center;
        }

        .layer-1 {
            background-image: url('https://images.unsplash.com/photo-1519681393784-d120267933ba?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80');
            opacity: 0.3;
            background-size: cover;
        }

        .layer-2 {
            background-image: url('https://images.unsplash.com/photo-1519681393784-d120267933ba?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80');
            opacity: 0.2;
            background-size: cover;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 800px;
            opacity: 0;
            transform: translateY(50px);
            transition: var(--transition);
        }

        .hero-content.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .hero h1 {
            font-size: 4rem;
            margin-bottom: 20px;
            text-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .hero p {
            font-size: 1.4rem;
            margin-bottom: 30px;
        }

        .cta-button {
            display: inline-block;
            padding: 15px 40px;
            background: var(--accent);
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1.1rem;
            transition: var(--transition);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }

        .cta-button:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.3);
        }

        :root {
    --primary: #10b981;
    --primary-dark: #059669;
    --secondary: #3b82f6;
    --dark: #1e293b;
    --light: #f8fafc;
    --shadow-sm: 0 2px 4px rgba(0,0,0,0.05);
    --shadow-md: 0 4px 20px rgba(0,0,0,0.08);
    --shadow-lg: 0 10px 40px rgba(0,0,0,0.12);
    --gradient-primary: linear-gradient(135deg, #10b981, #059669);
    --gradient-dark: linear-gradient(135deg, #1e293b, #0f172a);
}

/* Section Styling */
#causes {
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    position: relative;
    overflow: hidden;
}

#causes::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 300px;
    background: var(--gradient-primary);
    opacity: 0.05;
    transform: skewY(-3deg);
    transform-origin: top left;
}

/* Section Header */
#causes .section-title {
    display: inline-block;
    font-size: 1.1rem;
    font-weight: 600;
    letter-spacing: 2px;
    text-transform: uppercase;
    color: var(--primary);
    background: rgba(16, 185, 129, 0.1);
    padding: 8px 20px;
    border-radius: 30px;
    margin-bottom: 15px;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(16, 185, 129, 0.2);
}

#causes .display-6 {
    color: var(--dark);
    position: relative;
    padding-bottom: 20px;
    margin-bottom: 30px;
}

#causes .display-6::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 80px;
    height: 4px;
    background: var(--gradient-primary);
    border-radius: 2px;
}

/* Cause Cards */
.cause-card {
    background: rgba(255, 255, 255, 0.95);
    border: none;
    border-radius: 24px;
    overflow: hidden;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    backdrop-filter: blur(10px);
    box-shadow: var(--shadow-md);
    height: 100%;
    border: 1px solid rgba(255, 255, 255, 0.8);
    position: relative;
}

.cause-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 5px;
    background: var(--gradient-primary);
    z-index: 1;
}

.cause-card:hover {
    transform: translateY(-12px) scale(1.02);
    box-shadow: var(--shadow-lg);
    border-color: rgba(16, 185, 129, 0.3);
}

.cause-card .card-img-wrap {
    position: relative;
    overflow: hidden;
    height: 220px;
}

.cause-card .card-img-wrap::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 60px;
    background: linear-gradient(to top, rgba(255,255,255,0.9), transparent);
}

.cause-card img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.6s ease;
}

.cause-card:hover img {
    transform: scale(1.08);
}

.card-body {
    padding: 1.5rem !important;
    display: flex;
    flex-direction: column;
    height: calc(100% - 220px);
}

.card-body h5 {
    color: var(--dark);
    font-size: 1.25rem;
    font-weight: 700;
    line-height: 1.4;
    margin-bottom: 12px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.card-body .text-muted {
    color: #64748b !important;
    font-size: 0.9rem;
    line-height: 1.5;
    margin-bottom: 20px;
    flex-grow: 1;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

/* Progress Section */
.progress {
    height: 10px;
    background-color: #e2e8f0;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: inset 0 2px 4px rgba(0,0,0,0.1);
    margin: 15px 0;
}

.progress-bar {
    background: var(--gradient-primary);
    border-radius: 10px;
    position: relative;
    overflow: hidden;
    transition: width 1.5s cubic-bezier(0.4, 0, 0.2, 1);
}

.progress-bar::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(90deg, 
        transparent 0%, 
        rgba(255,255,255,0.4) 50%, 
        transparent 100%);
    animation: shimmer 2s infinite;
}

@keyframes shimmer {
    0% { transform: translateX(-100%); }
    100% { transform: translateX(100%); }
}

/* Stats Display */
.d-flex.justify-content-between {
    margin: 15px 0;
    font-size: 0.9rem;
}

.d-flex.justify-content-between span:first-child {
    color: var(--primary);
    font-weight: 700;
    background: rgba(16, 185, 129, 0.1);
    padding: 4px 12px;
    border-radius: 15px;
}

.d-flex.justify-content-between span:last-child {
    color: var(--dark);
    font-weight: 600;
}

/* Donate Button */
.btn-outline-dark {
    border: 2px solid var(--dark);
    color: var(--dark);
    background: transparent;
    padding: 10px 24px;
    font-weight: 600;
    letter-spacing: 0.5px;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.btn-outline-dark:hover {
    background: var(--gradient-primary);
    border-color: var(--primary);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(16, 185, 129, 0.3);
}

.btn-outline-dark a {
    color: inherit;
    text-decoration: none;
    display: block;
    width: 100%;
}

.btn-outline-dark:hover a {
    color: white;
}

/* No Campaigns Message */
.col-12.text-center .text-muted {
    background: rgba(255, 255, 255, 0.9);
    padding: 40px;
    border-radius: 20px;
    font-size: 1.1rem;
    box-shadow: var(--shadow-md);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(226, 232, 240, 0.8);
}

/* Responsive Design */
@media (max-width: 768px) {
    .cause-card {
        margin-bottom: 20px;
    }
    
    .cause-card .card-img-wrap {
        height: 200px;
    }
    
    .cause-card:hover {
        transform: translateY(-8px);
    }
    
    #causes .display-6 {
        font-size: 2rem;
    }
}

/* Dark Mode Support */
@media (prefers-color-scheme: dark) {
    #causes {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
    }
    
    .cause-card {
        background: rgba(30, 41, 59, 0.9);
        border-color: rgba(51, 65, 85, 0.5);
    }
    
    #causes .display-6,
    .card-body h5,
    .d-flex.justify-content-between span:last-child {
        color: #f1f5f9;
    }
    
    .card-body .text-muted {
        color: #94a3b8 !important;
    }
    
    .progress {
        background-color: #334155;
    }
    
    .btn-outline-dark {
        border-color: #64748b;
        color: #94a3b8;
    }
    
    .btn-outline-dark:hover {
        border-color: var(--primary);
    }
}

/* Loading Animation for Cards */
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

[data-aos="fade-up"] {
    animation: fadeInUp 0.8s cubic-bezier(0.4, 0, 0.2, 1) forwards;
}

/* Hover effect for tilt.js */
.cause-card[data-tilt] {
    transform-style: preserve-3d;
    perspective: 1000px;
}

.cause-card[data-tilt] .card-body {
    transform: translateZ(20px);
}

/* Custom scrollbar for the section */
#causes::-webkit-scrollbar {
    width: 8px;
}

#causes::-webkit-scrollbar-track {
    background: rgba(241, 245, 249, 0.5);
    border-radius: 4px;
}

#causes::-webkit-scrollbar-thumb {
    background: var(--primary);
    border-radius: 4px;
}

        /* Scroll Indicator */
        .scroll-indicator {
            position: absolute;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            flex-direction: column;
            align-items: center;
            z-index: 2;
        }

        .mouse {
            width: 30px;
            height: 50px;
            border: 2px solid white;
            border-radius: 15px;
            position: relative;
        }

        .wheel {
            width: 4px;
            height: 10px;
            background: white;
            border-radius: 2px;
            position: absolute;
            top: 10px;
            left: 50%;
            transform: translateX(-50%);
            animation: scroll-wheel 2s infinite;
        }

        @keyframes scroll-wheel {
            0% { opacity: 1; top: 10px; }
            100% { opacity: 0; top: 30px; }
        }

        /* Animated Sections */
        .section {
            padding: 120px 40px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .section-title {
            text-align: center;
            margin-bottom: 80px;
            position: relative;
        }

        .section-title h2 {
            font-size: 2.8rem;
            color: var(--primary);
            display: inline-block;
        }

        .section-title:after {
            content: '';
            display: block;
            width: 80px;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            margin: 15px auto;
            border-radius: 2px;
        }

        /* Fade-in-up Content Cards */
        .content-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 40px;
            margin-top: 60px;
        }

        .content-card {
            background: white;
            border-radius: 15px;
            padding: 40px 30px;
            box-shadow: var(--shadow);
            opacity: 0;
            transform: translateY(50px);
            transition: var(--transition);
        }

        .content-card.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .content-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }

        .card-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 25px;
            color: white;
            font-size: 1.8rem;
        }

        .content-card h3 {
            font-size: 1.6rem;
            margin-bottom: 15px;
            color: var(--dark);
        }

        /* Horizontal Scroll Section */
        .horizontal-section {
            background: linear-gradient(135deg, var(--dark), #16213e);
            color: white;
            padding: 100px 0;
            overflow: hidden;
        }

        .horizontal-container {
            display: flex;
            width: 400%;
            transition: transform 0.3s ease;
        }

        .horizontal-slide {
            width: 25%;
            min-height: 500px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 0 40px;
        }

        .horizontal-slide h2 {
            font-size: 2.5rem;
            margin-bottom: 30px;
        }

        .horizontal-nav {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 40px;
        }

        .horizontal-dot {
            width: 12px;
            height: 12px;
            background: rgba(255,255,255,0.3);
            border-radius: 50%;
            cursor: pointer;
            transition: var(--transition);
        }

        .horizontal-dot.active {
            background: white;
            transform: scale(1.3);
        }

        /* Scroll Velocity Effects */
        .velocity-section {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            text-align: center;
        }

        .velocity-container {
            max-width: 800px;
            margin: 0 auto;
        }

        .velocity-element {
            display: inline-block;
            padding: 20px 40px;
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            margin: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: transform 0.5s ease, opacity 0.5s ease;
        }

        /* Staggered Animation Section */
        .staggered-section {
            background: #f8f9fa;
        }

        .staggered-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .staggered-item {
            background: white;
            border-radius: 10px;
            padding: 40px 20px;
            text-align: center;
            box-shadow: var(--shadow);
            opacity: 0;
            transform: translateY(30px);
            transition: var(--transition);
        }

        .staggered-item.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* Footer */
        footer {
            background: var(--dark);
            color: white;
            padding: 60px 40px;
            text-align: center;
        }

        .footer-content {
            max-width: 800px;
            margin: 0 auto;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2.5rem;
            }
            
            .hero p {
                font-size: 1.1rem;
            }
            
            .section {
                padding: 80px 20px;
            }
            
            .content-grid {
                grid-template-columns: 1fr;
            }
            
            .staggered-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .nav-links {
                display: none;
            }
        }
    </style>
</head>
<body>
    <!-- Scroll Progress Indicator -->
    <div class="scroll-progress" id="scrollProgress"></div>

    <!-- Navigation -->
    <nav class="main-nav">
        <a href="index,php" class="logo">Sneha<span>Sallapam</span></a>
        <div class="nav-links">
            <a href="#features">Office Bearers</a>
            <a href="#horizontal">News</a>
            <a href="contactus.php">Contact Us</a>
            <a href="">About us</a>
        </div>
    </nav>

    <!-- Parallax Hero Section -->
    <section class="hero" id="hero">
        <div class="parallax-bg">
            <div class="parallax-layer layer-1" id="parallaxLayer1"></div>
            <div class="parallax-layer layer-2" id="parallaxLayer2"></div>
        </div>
        <div class="hero-content" id="heroContent">
            <h1>Scroll-Triggered Animations</h1>
            <p>Experience modern scroll-based animations using Intersection Observer API. Explore parallax effects, fade-in animations, horizontal scrolling, and velocity-based interactions.</p>
            <a href="#features" class="cta-button">Explore Animations</a>
        </div>
        <div class="scroll-indicator">
            <div class="mouse">
                <div class="wheel"></div>
            </div>
            <span>Scroll Down</span>
        </div>
    </section>

    <!-- Fade-in-up Sections -->
    <!-- <section class="section" id="features">
        <div class="section-title">
            <h2>Animation Features</h2>
            <p>Elements fade in as you scroll down the page</p>
        </div>
        <div class="content-grid">
            <div class="content-card" data-animate="fade-up">
                <div class="card-icon">
                    <i class="fas fa-eye"></i>
                </div>
                <h3>Intersection Observer</h3>
                <p>Elements detect when they enter the viewport and trigger smooth animations without performance issues.</p>
            </div>
            <div class="content-card" data-animate="fade-up" data-delay="100">
                <div class="card-icon">
                    <i class="fas fa-layer-group"></i>
                </div>
                <h3>Parallax Effects</h3>
                <p>Background layers move at different speeds creating depth and immersion as you scroll through content.</p>
            </div>
            <div class="content-card" data-animate="fade-up" data-delay="200">
                <div class="card-icon">
                    <i class="fas fa-expand-alt"></i>
                </div>
                <h3>Horizontal Scroll</h3>
                <p>Break the vertical scroll pattern with horizontal sections that reveal content in a unique way.</p>
            </div>
        </div>
    </section> -->

    <section id="causes" class="py-5 my-5">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-title">What We Do</span>
            <h2 class="display-6 fw-bold">Active Campaigns</h2>
        </div>

        <div class="row g-4">
            
            <?php
            // 1. Fetch Active Causes from Database
            // We limit to 3 or 6 to keep the grid looking good
            $causes_query = "SELECT * FROM causes WHERE is_active = TRUE ORDER BY id DESC LIMIT 12";
            $causes_result = $conn->query($causes_query);

            if ($causes_result && $causes_result->num_rows > 0) {
                while($cause = $causes_result->fetch_assoc()):
                    // Calculate Percentage
                    $percentage = 0;
                    if($cause['goal_amount'] > 0){
                        $percentage = ($cause['raised_amount'] / $cause['goal_amount']) * 100;
                        $percentage = round($percentage); // Round to nearest whole number
                    }
                    // Cap visual percentage at 100% so the bar doesn't overflow
                    $visual_percentage = min(100, $percentage);
            ?>
                <div class="col-md-4" data-aos="fade-up">
                    <div class="card cause-card h-100" data-tilt data-tilt-max="5" data-tilt-speed="400">
                        <div class="card-img-wrap">
                            <?php 
                                $img_src = !empty($cause['image_url']) ? htmlspecialchars($cause['image_url']) : 'https://placehold.co/600x400/27ae60/fff?text=Donation';
                            ?>
                            <img src="<?php echo $img_src; ?>" alt="<?php echo htmlspecialchars($cause['title']); ?>">
                        </div>
                        
                        <div class="card-body p-4">
                            <h5 class="fw-bold"><?php echo htmlspecialchars($cause['title']); ?></h5>
                            <p class="text-muted small">
                                <?php echo htmlspecialchars(substr($cause['description'], 0, 100)) . '...'; ?>
                            </p>
                            
                            <div class="d-flex justify-content-between small fw-bold mb-1">
                                <span><?php echo $percentage; ?>% Raised</span>
                                <span>Goal: Rs.<?php echo number_format($cause['goal_amount']); ?></span>
                            </div>
                            
                            <div class="progress mb-3">
                                <div class="progress-bar bg-success" role="progressbar" style="width: <?php echo $visual_percentage; ?>%"></div>
                            </div>
                            
                            <a href="donate.php"><button class="btn btn-outline-dark rounded-pill w-100 btn-sm"><a href="donate.php">DONATE</a></button></a>
                        </div>
                    </div>
                </div>
            <?php 
                endwhile; 
            } else {
                // Fallback if no causes exist
                echo '<div class="col-12 text-center"><p class="text-muted">No active campaigns at the moment.</p></div>';
            }
            ?>
        </div>
    </div>
</section>

    <!-- Horizontal Scroll Section -->
    <!-- <section class="horizontal-section" id="horizontal">
        <div class="section-title">
            <h2>Horizontal Scroll Gallery</h2>
            <p>Scroll horizontally to explore different sections</p>
        </div>
        <div class="horizontal-container" id="horizontalContainer">
            <div class="horizontal-slide" style="background: rgba(108, 99, 255, 0.1);">
                <h2>Slide 1: Modern Design</h2>
                <p>Horizontal scrolling creates unique user experiences that break from traditional vertical patterns.</p>
            </div>
            <div class="horizontal-slide" style="background: rgba(54, 209, 220, 0.1);">
                <h2>Slide 2: Smooth Transitions</h2>
                <p>Each slide transitions smoothly with scroll-based movement and visual feedback.</p>
            </div>
            <div class="horizontal-slide" style="background: rgba(255, 101, 132, 0.1);">
                <h2>Slide 3: Interactive Elements</h2>
                <p>Interactive elements respond to scroll position and direction for engaging experiences.</p>
            </div>
            <div class="horizontal-slide" style="background: rgba(26, 26, 46, 0.1);">
                <h2>Slide 4: Responsive Layout</h2>
                <p>Horizontal sections work seamlessly across all device sizes and screen orientations.</p>
            </div>
        </div>
        <div class="horizontal-nav">
            <div class="horizontal-dot active" data-slide="0"></div>
            <div class="horizontal-dot" data-slide="1"></div>
            <div class="horizontal-dot" data-slide="2"></div>
            <div class="horizontal-dot" data-slide="3"></div>
        </div>
    </section> -->

    <!-- Scroll Velocity Effects -->
    <!-- <section class="section velocity-section" id="velocity">
        <div class="section-title">
            <h2>Scroll Velocity Effects</h2>
            <p>Elements respond to your scrolling speed and direction</p>
        </div>
        <div class="velocity-container">
            <div class="velocity-element" id="velocityElement1">
                <h3>Speed Sensitive</h3>
                <p>This element reacts to how fast you scroll</p>
            </div>
            <div class="velocity-element" id="velocityElement2">
                <h3>Direction Aware</h3>
                <p>This element knows if you're scrolling up or down</p>
            </div>
            <div class="velocity-element" id="velocityElement3">
                <h3>Momentum Based</h3>
                <p>This element continues moving after you stop scrolling</p>
            </div>
        </div>
    </section> -->

    <!-- Staggered Animations -->
    <!-- <section class="section staggered-section" id="staggered">
        <div class="section-title">
            <h2>Staggered Animations</h2>
            <p>Elements animate sequentially as they enter the viewport</p>
        </div>
        <div class="staggered-grid">
            <div class="staggered-item" data-stagger="0">
                <i class="fas fa-rocket" style="font-size: 2.5rem; color: var(--primary); margin-bottom: 20px;"></i>
                <h3>Fast Performance</h3>
            </div>
            <div class="staggered-item" data-stagger="1">
                <i class="fas fa-paint-brush" style="font-size: 2.5rem; color: var(--secondary); margin-bottom: 20px;"></i>
                <h3>Beautiful Design</h3>
            </div>
            <div class="staggered-item" data-stagger="2">
                <i class="fas fa-code" style="font-size: 2.5rem; color: var(--accent); margin-bottom: 20px;"></i>
                <h3>Clean Code</h3>
            </div>
            <div class="staggered-item" data-stagger="3">
                <i class="fas fa-mobile-alt" style="font-size: 2.5rem; color: var(--primary); margin-bottom: 20px;"></i>
                <h3>Responsive</h3>
            </div>
            <div class="staggered-item" data-stagger="4">
                <i class="fas fa-lightbulb" style="font-size: 2.5rem; color: var(--secondary); margin-bottom: 20px;"></i>
                <h3>Creative</h3>
            </div>
            <div class="staggered-item" data-stagger="5">
                <i class="fas fa-bolt" style="font-size: 2.5rem; color: var(--accent); margin-bottom: 20px;"></i>
                <h3>Energetic</h3>
            </div>
            <div class="staggered-item" data-stagger="6">
                <i class="fas fa-heart" style="font-size: 2.5rem; color: var(--primary); margin-bottom: 20px;"></i>
                <h3>Passionate</h3>
            </div>
            <div class="staggered-item" data-stagger="7">
                <i class="fas fa-infinity" style="font-size: 2.5rem; color: var(--secondary); margin-bottom: 20px;"></i>
                <h3>Infinite</h3>
            </div>
        </div>
    </section> -->

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <h2>Scroll-Triggered Animations Demo</h2>
            <p>Built with Intersection Observer API, CSS animations, and vanilla JavaScript</p>
            <div style="margin-top: 40px;">
                <p>Try scrolling at different speeds, directions, and explore all the interactive elements!</p>
            </div>
        </div>
    </footer>

    <script>
        // Initialize Intersection Observer for animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        // Scroll Progress Indicator
        window.addEventListener('scroll', () => {
            const scrollProgress = document.getElementById('scrollProgress');
            const scrolled = (window.scrollY / (document.documentElement.scrollHeight - window.innerHeight)) * 100;
            scrollProgress.style.width = `${scrolled}%`;
            
            // Update navigation on scroll
            updateNavOnScroll();
        });

        // Parallax Effect
        window.addEventListener('scroll', () => {
            const scrolled = window.scrollY;
            const parallaxLayer1 = document.getElementById('parallaxLayer1');
            const parallaxLayer2 = document.getElementById('parallaxLayer2');
            
            parallaxLayer1.style.transform = `translateY(${scrolled * 0.5}px)`;
            parallaxLayer2.style.transform = `translateY(${scrolled * 0.3}px)`;
            
            // Hero content animation
            const heroContent = document.getElementById('heroContent');
            if (scrolled > 100) {
                heroContent.classList.add('visible');
            }
        });

        // Intersection Observer for fade-in animations
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    if (entry.target.classList.contains('content-card')) {
                        // Add delay based on data attribute
                        const delay = entry.target.getAttribute('data-delay') || 0;
                        setTimeout(() => {
                            entry.target.classList.add('visible');
                        }, parseInt(delay));
                    } else if (entry.target.classList.contains('staggered-item')) {
                        // Staggered animation with sequence
                        const staggerIndex = parseInt(entry.target.getAttribute('data-stagger'));
                        setTimeout(() => {
                            entry.target.classList.add('visible');
                        }, staggerIndex * 100);
                    } else {
                        entry.target.classList.add('visible');
                    }
                }
            });
        }, observerOptions);

        // Observe all animated elements
        document.querySelectorAll('.content-card, .staggered-item').forEach(el => {
            observer.observe(el);
        });

        // Horizontal Scroll Section
        let isHorizontalScrolling = false;
        let horizontalScrollPosition = 0;
        const horizontalContainer = document.getElementById('horizontalContainer');
        const horizontalSlides = document.querySelectorAll('.horizontal-slide');
        const horizontalDots = document.querySelectorAll('.horizontal-dot');
        const totalSlides = horizontalSlides.length;

        // Update horizontal scroll position
        function updateHorizontalScroll() {
            const scrollPercentage = (horizontalScrollPosition / (totalSlides - 1)) * 100;
            horizontalContainer.style.transform = `translateX(-${scrollPercentage}%)`;
            
            // Update active dot
            horizontalDots.forEach((dot, index) => {
                if (index === horizontalScrollPosition) {
                    dot.classList.add('active');
                } else {
                    dot.classList.remove('active');
                }
            });
        }

        // Dot click events
        horizontalDots.forEach(dot => {
            dot.addEventListener('click', () => {
                horizontalScrollPosition = parseInt(dot.getAttribute('data-slide'));
                updateHorizontalScroll();
            });
        });

        // Horizontal scroll with mouse wheel
        const horizontalSection = document.querySelector('.horizontal-section');
        horizontalSection.addEventListener('wheel', (e) => {
            e.preventDefault();
            
            if (!isHorizontalScrolling) {
                isHorizontalScrolling = true;
                
                if (e.deltaY > 0 && horizontalScrollPosition < totalSlides - 1) {
                    horizontalScrollPosition++;
                } else if (e.deltaY < 0 && horizontalScrollPosition > 0) {
                    horizontalScrollPosition--;
                }
                
                updateHorizontalScroll();
                
                setTimeout(() => {
                    isHorizontalScrolling = false;
                }, 500);
            }
        });

        // Scroll Velocity Effects
        let lastScrollTop = 0;
        let lastScrollTime = Date.now();
        let scrollVelocity = 0;

        window.addEventListener('scroll', () => {
            const currentScrollTop = window.pageYOffset || document.documentElement.scrollTop;
            const currentTime = Date.now();
            const timeDiff = currentTime - lastScrollTime;
            
            // Calculate scroll velocity
            if (timeDiff > 0) {
                scrollVelocity = Math.abs(currentScrollTop - lastScrollTop) / timeDiff;
            }
            
            // Update velocity elements
            const velocityElements = document.querySelectorAll('.velocity-element');
            velocityElements.forEach((el, index) => {
                if (index === 0) {
                    // Speed sensitive element
                    const scale = 1 + Math.min(scrollVelocity * 10, 0.5);
                    el.style.transform = `scale(${scale})`;
                } else if (index === 1) {
                    // Direction aware element
                    const rotation = currentScrollTop > lastScrollTop ? 5 : -5;
                    el.style.transform = `rotate(${rotation}deg)`;
                } else if (index === 2) {
                    // Momentum based element
                    const translateY = scrollVelocity * 50;
                    el.style.transform = `translateY(${translateY}px)`;
                }
            });
            
            lastScrollTop = currentScrollTop;
            lastScrollTime = currentTime;
        });

        // Navigation scroll spy
        function updateNavOnScroll() {
            const sections = document.querySelectorAll('.section, .hero, .horizontal-section');
            const navLinks = document.querySelectorAll('.nav-links a');
            
            let currentSection = '';
            
            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                const sectionHeight = section.clientHeight;
                
                if (window.scrollY >= sectionTop - 200) {
                    currentSection = section.getAttribute('id');
                }
            });
            
            navLinks.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href').substring(1) === currentSection) {
                    link.classList.add('active');
                }
            });
        }

        // Initialize hero animation on load
        window.addEventListener('load', () => {
            document.getElementById('heroContent').classList.add('visible');
        });
    </script>
</body>
</html>