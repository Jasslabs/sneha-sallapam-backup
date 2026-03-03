<?php
    require_once 'db_connect.php'; ?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Snehasallapam | Community & Charity</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500&family=Outfit:wght@500;700;800&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <style>
        /* --- 1. General Variables & Reset --- */
        :root {
            --primary: #00b894; /* Modern Teal/Green */
            --primary1: #4361ee;
            --secondary1: #3a0ca3;
            --accent1: #f72585;
            --light: #f8f9fa;
            --dark: #212529;
            --success1: #4cc9f0;
            --warning1: #f8961e;
            --secondary: #2d3436;
            --accent: #fdcb6e;
            --text-body: #636e72;
             --lumina-black: #1a1a1a;
            --lumina-cream: #f4f1ea;
            --lumina-accent: #e65100;
            --lumina-teal: #00695c;
        }

        body {
            font-family: 'Inter', sans-serif;
            color: var(--text-body);
            overflow-x: hidden;
            cursor: none; /* Hiding default cursor for custom one */
        }

        
 * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

         /* Hero */
        .hero-section {
            min-height: 90vh;
            padding-top: 100px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .hero-title {
            font-size: clamp(3rem, 10vw, 8rem);
            line-height: 0.9;
            font-weight: 700;
            letter-spacing: -2px;
            margin-bottom: 2rem;
        }


             /* Animated gradient background */
        .hero-section7 {
            position: relative;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            background: linear-gradient(135deg, #fef3c7 0%, #fce7f3 50%, #ddd6fe 100%);
        }

        /* Floating orbs */
        .orb7 {
            position: absolute;
            border-radius: 50%;
            filter: blur(60px);
            opacity: 0.5;
            animation: floatOrb 20s ease-in-out infinite;
        }

        .orb1 {
            width: 500px;
            height: 500px;
            background: linear-gradient(135deg, #fbbf24, #f59e0b);
            top: -100px;
            left: -100px;
            animation-delay: 0s;
        }

        .orb2 {
            width: 400px;
            height: 400px;
            background: linear-gradient(135deg, #ec4899, #db2777);
            bottom: -150px;
            right: -150px;
            animation-delay: 5s;
        }

        .orb3 {
            width: 350px;
            height: 350px;
            background: linear-gradient(135deg, #8b5cf6, #7c3aed);
            top: 40%;
            right: 10%;
            animation-delay: 10s;
        }

        @keyframes floatOrb {
            0%, 100% { transform: translate(0, 0) scale(1); }
            33% { transform: translate(50px, -50px) scale(1.1); }
            66% { transform: translate(-30px, 30px) scale(0.9); }
        }

        .container7 {
            max-width: 1400px;
            margin: 0 auto;
            padding: 80px 60px;
            position: relative;
            z-index: 2;
        }

        /* Decorative elements */
        .deco-circle {
            position: absolute;
            border: 2px solid rgba(236, 72, 153, 0.2);
            border-radius: 50%;
            animation: rotate 30s linear infinite;
        }

        .deco-circle.large {
            width: 600px;
            height: 600px;
            top: -200px;
            right: -200px;
        }

        .deco-circle.medium {
            width: 400px;
            height: 400px;
            bottom: -100px;
            left: -100px;
            animation-direction: reverse;
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .content-grid7 {
            display: grid;
            grid-template-columns: 1.2fr 1fr;
            gap: 80px;
            align-items: center;
        }

        .text-content7 {
            position: relative;
        }

        .badge7 {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: 2px solid rgba(236, 72, 153, 0.2);
            border-radius: 50px;
            font-size: 14px;
            font-weight: 600;
            color: #db2777;
            margin-bottom: 32px;
            animation: pulse 3s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(236, 72, 153, 0.4); }
            50% { transform: scale(1.05); box-shadow: 0 0 0 20px rgba(236, 72, 153, 0); }
        }

        .badge::before {
            content: '●';
            color: #22c55e;
            animation: blink 2s ease-in-out infinite;
        }

        @keyframes blink {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.3; }
        }

        h1 {
            font-size: 84px;
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 32px;
            position: relative;
        }

        .gradient-text7 {
            background: linear-gradient(135deg, #f59e0b 0%, #ec4899 50%, #8b5cf6 100%);
            background-size: 200% 200%;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: gradientFlow 8s ease infinite;
            display: inline-block;
        }

        @keyframes gradientFlow {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        .description7 {
            font-size: 20px;
            line-height: 1.8;
            color: rgba(0, 0, 0, 0.7);
            margin-bottom: 24px;
        }

        .feature-list7 {
            display: flex;
            flex-direction: column;
            gap: 16px;
            margin: 40px 0;
        }

        .feature-item7 {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 20px 24px;
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            border: 2px solid rgba(0, 0, 0, 0.05);
            border-radius: 16px;
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .feature-item7:hover {
            transform: translateX(12px);
            border-color: rgba(236, 72, 153, 0.3);
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        }

        .feature-icon7 {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, #fbbf24, #f59e0b);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            flex-shrink: 0;
        }

        .feature-item7:nth-child(2) .feature-icon {
            background: linear-gradient(135deg, #ec4899, #db2777);
        }

        .feature-item7:nth-child(3) .feature-icon {
            background: linear-gradient(135deg, #8b5cf6, #7c3aed);
        }

        .feature-text7 {
            font-size: 18px;
            font-weight: 600;
            color: rgba(0, 0, 0, 0.8);
        }

        .cta-group7 {
            display: flex;
            gap: 20px;
            align-items: center;
            margin-top: 48px;
        }

        .primary-btn {
            padding: 20px 48px;
            background: linear-gradient(135deg, #ec4899, #db2777);
            color: white;
            border: none;
            border-radius: 50px;
            font-size: 18px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 12px;
            transition: all 0.4s ease;
            box-shadow: 0 10px 40px rgba(236, 72, 153, 0.3);
        }

        .primary-btn:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 60px rgba(236, 72, 153, 0.4);
        }

        .secondary-btn {
            padding: 20px 48px;
            background: rgba(255, 255, 255, 0.9);
            color: #db2777;
            border: 2px solid rgba(236, 72, 153, 0.3);
            border-radius: 50px;
            font-size: 18px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 12px;
            transition: all 0.4s ease;
        }

        .secondary-btn:hover {
            background: white;
            border-color: #ec4899;
            transform: translateY(-4px);
        }

        .visual-content7 {
            position: relative;
        }

        .card-stack7 {
            position: relative;
            width: 100%;
            height: 600px;
        }

        .floating-card7 {
            position: absolute;
            background: white;
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.12);
            border: 2px solid rgba(0, 0, 0, 0.06);
            transition: all 0.4s ease;
        }

        .floating-card7:hover {
            transform: translateY(-12px) scale(1.02);
            box-shadow: 0 30px 80px rgba(0, 0, 0, 0.16);
        }

        .card1 {
            width: 85%;
            top: 0;
            left: 0;
            animation: floatCard1 6s ease-in-out infinite;
        }

        .card2 {
            width: 75%;
            top: 120px;
            right: 0;
            animation: floatCard2 7s ease-in-out infinite;
        }

        .card3 {
            width: 80%;
            bottom: 0;
            left: 10%;
            animation: floatCard3 8s ease-in-out infinite;
        }

        @keyframes floatCard1 {
            0%, 100% { transform: translateY(0) rotate(-2deg); }
            50% { transform: translateY(-20px) rotate(2deg); }
        }

        @keyframes floatCard2 {
            0%, 100% { transform: translateY(0) rotate(2deg); }
            50% { transform: translateY(-15px) rotate(-2deg); }
        }

        @keyframes floatCard3 {
            0%, 100% { transform: translateY(0) rotate(1deg); }
            50% { transform: translateY(-25px) rotate(-1deg); }
        }

        .card-icon7 {
            width: 64px;
            height: 64px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            margin-bottom: 20px;
        }

        .card1 .card-icon {
            background: linear-gradient(135deg, #fbbf24, #f59e0b);
        }

        .card2 .card-icon {
            background: linear-gradient(135deg, #ec4899, #db2777);
        }

        .card3 .card-icon {
            background: linear-gradient(135deg, #8b5cf6, #7c3aed);
        }

        .card-title7 {
            font-size: 24px;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 12px;
        }

        .card-desc7 {
            font-size: 16px;
            color: rgba(0, 0, 0, 0.6);
            line-height: 1.6;
        }

        .card-number7 {
            font-size: 48px;
            font-weight: 800;
            background: linear-gradient(135deg, #f59e0b, #ec4899);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 8px;
        }

        @media (max-width: 1200px) {
            .content-grid {
                grid-template-columns: 1fr;
                gap: 60px;
            }

            h1 {
                font-size: 64px;
            }

            .card-stack {
                height: 500px;
            }
        }

        @media (max-width: 768px) {
            .container7 {
                padding: 60px 24px;
            }

            h1 {
                font-size: 48px;
            }

            .description7 {
                font-size: 18px;
            }

            .cta-group7 {
                flex-direction: column;
                align-items: stretch;
            }

            .primary-btn,
            .secondary-btn {
                justify-content: center;
            }

            .card-stack7 {
                height: 600px;
            }

            .floating-card7 {
                padding: 24px;
            }
        }


            /* Add these media queries to your existing <style> section */

/* Tablet and below (1200px) */
@media (max-width: 1200px) {
    .content-grid7 {
        grid-template-columns: 1fr !important;
        gap: 60px !important;
    }
    
    h1 {
        font-size: 64px !important;
    }
    
    .card-stack7 {
        height: 500px !important;
    }
    
    .orb1, .orb2, .orb3 {
        width: 350px !important;
        height: 350px !important;
    }
}

/* Mobile (768px) */
@media (max-width: 768px) {
    .container7 {
        padding: 60px 24px !important;
    }
    
    h1 {
        font-size: 48px !important;
    }
    
    .badge7 {
        font-size: 13px !important;
        padding: 10px 20px !important;
    }
    
    .description7 {
        font-size: 18px !important;
    }
    
    .feature-list7 {
        gap: 14px !important;
    }
    
    .feature-item7 {
        padding: 18px 22px !important;
    }
    
    .feature-icon7 {
        width: 44px !important;
        height: 44px !important;
        font-size: 22px !important;
    }
    
    .feature-text7 {
        font-size: 17px !important;
    }
    
    .cta-group7 {
        flex-direction: column !important;
        align-items: stretch !important;
        gap: 16px !important;
    }
    
    .primary-btn, .secondary-btn {
        justify-content: center !important;
        padding: 18px 40px !important;
        font-size: 17px !important;
    }
    
    .card-stack7 {
        height: 650px !important;
    }
    
    .floating-card7 {
        padding: 32px !important;
    }
    
    .card-icon7 {
        width: 56px !important;
        height: 56px !important;
        font-size: 28px !important;
    }
    
    .card-title7 {
        font-size: 22px !important;
    }
    
    .card-desc7 {
        font-size: 15px !important;
    }
    
    .card-number7 {
        font-size: 42px !important;
    }
}

//* --- Vision Mission Section Styles --- */
.premium-vm-section {
    padding: 100px 0;
    position: relative;
    background: #fff; /* or #fdfbf7 based on your theme */
    overflow: hidden;
    z-index: 1;
}

/* 1. Animated Background Blobs */
.vm-blob {
    position: absolute;
    border-radius: 50%;
    filter: blur(80px);
    opacity: 0.4;
    z-index: -1;
    animation: blob-float 10s infinite ease-in-out alternate;
}
.blob-1 { top: -10%; left: -10%; width: 400px; height: 400px; background: #a8edea; animation-delay: 0s; }
.blob-2 { bottom: -10%; right: -10%; width: 350px; height: 350px; background: #fed6e3; animation-delay: 2s; }
.blob-3 { top: 40%; left: 40%; width: 300px; height: 300px; background: #e2d1c3; animation-delay: 4s; opacity: 0.2; }

@keyframes blob-float {
    0% { transform: translate(0, 0) scale(1); }
    100% { transform: translate(30px, 50px) scale(1.1); }
}

/* 2. Header Styles */
.vm-subtitle-pill {
    display: inline-block;
    padding: 8px 20px;
    border-radius: 50px;
    background: rgba(0, 0, 0, 0.05);
    color: #636e72;
    font-weight: 700;
    font-size: 0.85rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 20px;
}

/* 3. Card Base Styles */
.vm-card {
    background: #ffffff;
    border-radius: 24px;
    padding: 40px 30px;
    position: relative;
    border: 1px solid rgba(0,0,0,0.03);
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); /* Bouncy effect */
    height: 100%;
    overflow: hidden;
    text-align: center;
    z-index: 1;
}

/* Hover Lift & Shadow */
.vm-card:hover {
    transform: translateY(-15px);
}

/* 4. Unique Color Themes per Card */

/* Vision: Blue/Cyan Theme */
.card-vision { --theme-color: #00cec9; --theme-bg: linear-gradient(135deg, #81ecec 0%, #00cec9 100%); }
.card-vision:hover { box-shadow: 0 20px 40px rgba(0, 206, 201, 0.2); border-bottom: 5px solid var(--theme-color); }

/* Mission: Orange/Gold Theme */
.card-mission { --theme-color: #fab1a0; --theme-bg: linear-gradient(135deg, #ffeaa7 0%, #fab1a0 100%); }
.card-mission:hover { box-shadow: 0 20px 40px rgba(250, 177, 160, 0.3); border-bottom: 5px solid #e17055; }

/* Values: Green/Teal Theme */
.card-values { --theme-color: #55efc4; --theme-bg: linear-gradient(135deg, #55efc4 0%, #00b894 100%); }
.card-values:hover { box-shadow: 0 20px 40px rgba(0, 184, 148, 0.2); border-bottom: 5px solid #00b894; }


/* 5. Icon Styles */
.vm-icon-wrapper {
    width: 80px;
    height: 80px;
    margin: 0 auto 25px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    color: white;
    background: var(--theme-bg); /* Uses the specific card variable */
    box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    transition: transform 0.5s ease;
}

.vm-card:hover .vm-icon-wrapper {
    transform: scale(1.1) rotate(10deg);
}

/* 6. Typography */
.vm-card-title {
    font-weight: 800;
    margin-bottom: 5px;
    color: #2d3436;
}

.vm-card-malayalam {
    display: block;
    font-family: 'Manjari', sans-serif;
    color: var(--theme-color); /* Uses specific card color */
    font-weight: 700;
    margin-bottom: 15px;
    font-size: 1.1rem;
    filter: brightness(0.8); /* Make text slightly darker than the raw color */
}

.vm-card-text {
    color: #636e72;
    line-height: 1.7;
    font-size: 0.95rem;
}

/* Quote Icon Decoration */
.vm-quote-icon {
    position: absolute;
    top: 20px;
    right: 30px;
    font-size: 4rem;
    font-family: serif;
    color: var(--theme-color);
    opacity: 0.1;
    line-height: 0;
    transition: transform 0.4s ease;
}

.vm-card:hover .vm-quote-icon {
    transform: translateY(-5px) scale(1.2);
    opacity: 0.2;
}

/* Small Mobile (480px) */
@media (max-width: 480px) {
    .container7 {
        padding: 40px 20px !important;
    }
    
    h1 {
        font-size: 38px !important;
    }
    
    .badge7 {
        font-size: 12px !important;
        padding: 9px 18px !important;
    }
    
    .description7 {
        font-size: 16px !important;
        margin-bottom: 20px !important;
    }
    
    .feature-list7 {
        margin: 32px 0 !important;
    }
    
    .feature-item7 {
        padding: 16px 20px !important;
        gap: 14px !important;
    }
    
    .feature-icon7 {
        width: 40px !important;
        height: 40px !important;
        font-size: 20px !important;
    }
    
    .feature-text7 {
        font-size: 16px !important;
    }
    
    .cta-group7 {
        margin-top: 36px !important;
    }
    
    .primary-btn, .secondary-btn {
        padding: 16px 32px !important;
        font-size: 16px !important;
    }
    
    .floating-card7 {
        padding: 28px !important;
    }
    
    .card-icon7 {
        width: 48px !important;
        height: 48px !important;
        font-size: 24px !important;
    }
    
    .card-title7 {
        font-size: 20px !important;
    }
    
    .card-desc7 {
        font-size: 14px !important;
    }
    
    .card-number7 {
        font-size: 38px !important;
    }
    
    .orb1, .orb2, .orb3 {
        width: 250px !important;
        height: 250px !important;
    }
    
    .deco-circle {
        display: none; /* Hide decorative circles on small screens */
    }
}
        .text-teal { color: var(--lumina-teal) !important; }

        /* Buttons */
        .btn-lumina {
            background-color: var(--lumina-black);
            color: white;
            border-radius: 50px;
            padding: 15px 30px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-lumina:hover {
            background-color: var(--lumina-teal);
            color: white;
            transform: translateY(-2px);
        }

        .btn-outline-lumina {
            border: 2px solid var(--lumina-black);
            color: var(--lumina-black);
            border-radius: 50px;
            padding: 15px 30px;
            font-weight: 600;
        }

        .btn-outline-lumina:hover {
            background-color: var(--lumina-black);
            color: white;
        }
        

        /* Floating Action Buttons CSS */
.floating-buttons {
    position: fixed;
    right: 30px;
    bottom: 30px;
    display: flex;
    flex-direction: column;
    gap: 15px;
    z-index: 1000;
}

.float-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 60px;
    height: 60px;
    border-radius: 50%;
    border: none;
    cursor: pointer;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
    transition: all 0.3s ease;
    text-decoration: none;
}

.float-btn:hover {
    transform: scale(1.1);
    box-shadow: 0 6px 30px rgba(0, 0, 0, 0.25);
}

.whatsapp-btn {
    background: #25D366;
    color: white;
}

.whatsapp-btn:hover {
    background: #128C7E;
}

.enquiry-btn {
    background: #FFD700;
    color: #2d3e50;
    width: auto;
    padding: 0 20px;
    border-radius: 30px;
    font-weight: 600;
    font-size: 14px;
    gap: 8px;
    writing-mode: vertical-rl;
    text-orientation: mixed;
    height: 140px;
    width: 50px;
}

.enquiry-text {
    letter-spacing: 1px;
    transform: rotate(180deg);
}

.enquiry-btn:hover {
    background: #FFC700;
}

/* Pulse animation for WhatsApp button */
@keyframes pulse {
    0% {
        box-shadow: 0 0 0 0 rgba(37, 211, 102, 0.7);
    }
    70% {
        box-shadow: 0 0 0 15px rgba(37, 211, 102, 0);
    }
    100% {
        box-shadow: 0 0 0 0 rgba(37, 211, 102, 0);
    }
}

.whatsapp-btn {
    animation: pulse 2s infinite;
}

@media (max-width: 768px) {
    .floating-buttons {
        right: 20px;
        bottom: 20px;
    }
    
    .float-btn {
        width: 50px;
        height: 50px;
    }
    
    .enquiry-btn {
        height: 120px;
        width: 45px;
        font-size: 12px;
    }
}


        
        /* Decorative elements */
        .banner::before {
            content: "";
            position: absolute;
            top: -50%;
            right: -10%;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
        }

        .banner::after {
            content: "";
            position: absolute;
            bottom: -30%;
            left: -10%;
            width: 250px;
            height: 250px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
        }

        /* Mobile responsiveness */
        @media (max-width: 768px) {
            .banner {
                padding: 30px 15px;
            }

            .banner h1 {
                font-size: 2rem;
            }

            .banner p {
                font-size: 1rem;
            }

            .cta-button {
                padding: 10px 25px;
                font-size: 1rem;
            }
        }

        @media (max-width: 480px) {
            .banner h1 {
                font-size: 1.7rem;
            }

            .banner p {
                font-size: 0.95rem;
            }
        }
        
        h1, h2, h3, h4, h5, .navbar-brand {
            font-family: 'Outfit', sans-serif;
            color: var(--secondary);
        }

        /* Marquee */
        .marquee-container {
            background: var(--lumina-black);
            color: var(--lumina-cream);
            padding: 1.5rem 0;
            overflow: hidden;
            white-space: nowrap;
            position: relative;
        }

        .marquee-content {
            display: inline-block;
            animation: marquee 25s linear infinite;
        }

        .marquee-item {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1rem;
            font-weight: 300;
            text-transform: uppercase;
            margin: 0 2rem;
        }

        @keyframes marquee {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }


        .marquee-container1 {
            overflow: hidden;
            position: relative;
            padding: 20px 0;
        }

        .marquee-content1 {
            display: flex;
            width: max-content;
        }

        .marquee-item1 {
            flex-shrink: 0;
            padding: 0 20px;
            display: flex;
            align-items: center;
        }

        /* Basic Horizontal Marquee */
        .basic-marquee .marquee-content1 {
            animation: basic-scroll 30s linear infinite;
        }

        @keyframes basic-scroll {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }

        /* Reverse Horizontal Marquee */
        .reverse-marquee .marquee-content1 {
            animation: reverse-scroll 25s linear infinite;
        }

        @keyframes reverse-scroll {
            0% { transform: translateX(-50%); }
            100% { transform: translateX(0); }
        }

        /* Pause on hover */
        .marquee-container:hover .marquee-content {
            animation-play-state: paused;
        }

        /* Marquee items styling */
        .marquee-item1 {
            font-size: 1.2rem;
            font-weight: 600;
        }

        .tag {
            background: var(--primary1);
            color: white;
            padding: 5px 15px;
            border-radius: 50px;
            font-size: 0.9rem;
            font-weight: 600;
        }

        .tech-tag {
            background: var(--accent1);
        }

        .feature-tag {
            background: var(--success1);
        }

        .news-tag {
            background: var(--warning1);
        }

        /* --- 2. Custom Mouse Cursor --- */
        .cursor-dot,
        .cursor-outline {
            position: fixed;
            top: 0;
            left: 0;
            transform: translate(-50%, -50%);
            border-radius: 50%;
            z-index: 9999;
            pointer-events: none;
        }
        .cursor-dot {
            width: 8px;
            height: 8px;
            background-color: var(--secondary);
        }
        .cursor-outline {
            width: 40px;
            height: 40px;
            border: 1px solid var(--secondary);
            transition: width 0.2s, height 0.2s, background-color 0.2s;
        }
        /* Hover state for cursor */
        body.hovering .cursor-outline {
            width: 60px;
            height: 60px;
            background-color: rgba(0, 184, 148, 0.1);
            border-color: var(--primary);
        }

/* ===== SIMPLE MODERN NAVBAR ===== */
.main-nav {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    background: white;
    box-shadow: 0 2px 20px rgba(0,0,0,0.08);
    z-index: 1000;
    padding: 15px 20px;
}

.nav-container {
    max-width: 1200px;
    margin: 0 auto;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

/* Logo */
.logo a {
    display: flex;
    align-items: center;
    text-decoration: none;
    gap: 10px;
}

.logo img {
    height: 60px;
    width: auto;
    border-radius: 8px;
}

.logo span {
    font-family: 'Outfit', sans-serif;
    font-weight: 700;
    font-size: 1.4rem;
    color: purple;
}

/* Desktop Menu */
.nav-menu {
    display: flex;
    align-items: center;
    gap: 25px;
}

.nav-link {
    text-decoration: none;
    color: #666;
    font-weight: 500;
    font-size: 0.95rem;
    padding: 8px 0;
    position: relative;
    transition: color 0.3s;
}

.nav-link:hover,
.nav-link.active {
    color: #00b894;
}

.nav-link.active::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 2px;
    background: #00b894;
}

.donate-btn {
    background: #00b894;
    color: white;
    padding: 10px 25px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    font-size: 0.9rem;
    transition: all 0.3s;
    border: none;
    cursor: pointer;
}

.donate-btn:hover {
    background: #00a383;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0,184,148,0.3);
}

/* Mobile Toggle Button */
.mobile-toggle {
    display: none;
    flex-direction: column;
    justify-content: space-between;
    width: 30px;
    height: 21px;
    background: none;
    border: none;
    cursor: pointer;
    padding: 0;
}

.mobile-toggle span {
    display: block;
    height: 3px;
    background: #666;
    border-radius: 3px;
    transition: 0.3s;
}

/* Mobile Menu (Hidden) */
.mobile-menu {
    display: none;
    flex-direction: column;
    background: white;
    padding: 20px;
    box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    border-top: 1px solid #eee;
}

.mobile-link {
    padding: 15px;
    text-decoration: none;
    color: #333;
    font-weight: 500;
    font-size: 1.1rem;
    border-bottom: 1px solid #f0f0f0;
}

.mobile-link:last-child {
    border-bottom: none;
}

.mobile-link:hover,
.mobile-link.active {
    color: #00b894;
    background: rgba(0,184,148,0.05);
}

.mobile-donate-btn {
    margin-top: 15px;
    background: #00b894;
    color: white;
    padding: 15px;
    border-radius: 10px;
    text-decoration: none;
    font-weight: 600;
    text-align: center;
    font-size: 1rem;
}

/* Navbar Spacer */
.nav-spacer {
    height: 90px;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
    .nav-menu {
        display: none;
    }
    
    .mobile-toggle {
        display: flex;
    }
    
    .mobile-menu.active {
        display: flex;
    }
    
    .logo span {
        font-size: 1.2rem;
    }
    
    .nav-spacer {
        height: 80px;
    }
    
    /* Animate hamburger when active */
    .mobile-toggle.active span:nth-child(1) {
        transform: rotate(45deg) translate(6px, 6px);
    }
    
    .mobile-toggle.active span:nth-child(2) {
        opacity: 0;
    }
    
    .mobile-toggle.active span:nth-child(3) {
        transform: rotate(-45deg) translate(6px, -6px);
    }
}
        .timeline-wrapper {
            position: relative;
            padding: 50px 0;
            overflow-x: auto;
            overflow-y: visible;
            scroll-behavior: smooth;
        }

        /* Custom scrollbar */
        .timeline-wrapper::-webkit-scrollbar {
            height: 12px;
        }

        .timeline-wrapper::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
        }

        .timeline-wrapper::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.3);
            border-radius: 10px;
        }

        .timeline-wrapper::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.5);
        }

        .timeline {
            display: flex;
            position: relative;
            min-width: max-content;
            padding: 0 100px;
        }

        /* Horizontal line */
        .timeline::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(to right, 
                rgba(255, 255, 255, 0.3),
                rgba(255, 255, 255, 0.8),
                rgba(255, 255, 255, 0.8),
                rgba(255, 255, 255, 0.3)
            );
            transform: translateY(-50%);
            animation: lineGrow 2s ease;
        }

        @keyframes lineGrow {
            from {
                width: 0;
            }
            to {
                width: 100%;
            }
        }

        .timeline-item {
            position: relative;
            margin-right: 80px;
            display: flex;
            flex-direction: column;
            align-items: center;
            opacity: 0;
            animation: popIn 0.6s ease forwards;
        }

        .timeline-item:last-child {
            margin-right: 0;
        }

        @keyframes popIn {
            0% {
                opacity: 0;
                transform: scale(0.5) translateY(50px);
            }
            60% {
                transform: scale(1.1) translateY(-10px);
            }
            100% {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        .timeline-item:nth-child(1) { animation-delay: 0.1s; }
        .timeline-item:nth-child(2) { animation-delay: 0.2s; }
        .timeline-item:nth-child(3) { animation-delay: 0.3s; }
        .timeline-item:nth-child(4) { animation-delay: 0.4s; }
        .timeline-item:nth-child(5) { animation-delay: 0.5s; }
        .timeline-item:nth-child(6) { animation-delay: 0.6s; }
        .timeline-item:nth-child(7) { animation-delay: 0.7s; }
        .timeline-item:nth-child(8) { animation-delay: 0.8s; }
        .timeline-item:nth-child(9) { animation-delay: 0.9s; }
        .timeline-item:nth-child(10) { animation-delay: 1s; }

        /* Alternating up and down */
        .timeline-item:nth-child(even) {
            flex-direction: column-reverse;
        }

        .timeline-content {
            width: 280px;
            background: white;
            padding: 25px;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.2);
            position: relative;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            margin-bottom: 40px;
        }

        .timeline-item:nth-child(even) .timeline-content {
            margin-bottom: 0;
            margin-top: 40px;
        }

        .timeline-content:hover {
            transform: translateY(-15px) scale(1.05);
            box-shadow: 0 25px 60px rgba(0,0,0,0.3);
            z-index: 10;
        }

        /* Arrow pointing to center line */
        .timeline-content::after {
            content: '';
            position: absolute;
            left: 50%;
            width: 0;
            height: 0;
            border: 15px solid transparent;
            transform: translateX(-50%);
        }

        .timeline-item:nth-child(odd) .timeline-content::after {
            bottom: -30px;
            border-top-color: white;
        }

        .timeline-item:nth-child(even) .timeline-content::after {
            top: -30px;
            border-bottom-color: white;
        }

        /* Center dot on line */
        .timeline-dot {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 25px;
            height: 25px;
            background: white;
            border: 5px solid #667eea;
            border-radius: 50%;
            z-index: 5;
            box-shadow: 0 0 30px rgba(102, 126, 234, 0.8);
            animation: dotPulse 2s ease-in-out infinite;
        }

        @keyframes dotPulse {
            0%, 100% {
                box-shadow: 0 0 30px rgba(102, 126, 234, 0.8);
                transform: translate(-50%, -50%) scale(1);
            }
            50% {
                box-shadow: 0 0 50px rgba(102, 126, 234, 1);
                transform: translate(-50%, -50%) scale(1.2);
            }
        }

        .timeline-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin: 0 auto 15px;
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
            transition: transform 0.3s ease;
        }

        .timeline-content:hover .timeline-icon {
            transform: rotate(360deg) scale(1.1);
        }

        .timeline-content h3 {
            color: #2c3e50;
            font-size: 1.2rem;
            margin-bottom: 10px;
            text-align: center;
            line-height: 1.3;
        }

        .timeline-content p {
            color: #6c757d;
            font-size: 0.9rem;
            line-height: 1.6;
            text-align: center;
            margin-bottom: 12px;
        }

        .date-badge {
            display: inline-block;
            width: 100%;
            padding: 10px 15px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            font-weight: 700;
            font-size: 0.95rem;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
        }

        .event-tag {
            display: inline-block;
            padding: 6px 12px;
            background: linear-gradient(135deg, #ff6b6b, #ee5a6f);
            color: white;
            border-radius: 20px;
            font-size: 0.75rem;
            margin-top: 10px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Different gradient colors for tags */
        .tag-community { background: linear-gradient(135deg, #667eea, #764ba2); }
        .tag-anniversary { background: linear-gradient(135deg, #f093fb, #f5576c); }
        .tag-recognition { background: linear-gradient(135deg, #4facfe, #00f2fe); }
        .tag-sports { background: linear-gradient(135deg, #43e97b, #38f9d7); }
        .tag-milestone { background: linear-gradient(135deg, #fa709a, #fee140); }
        .tag-social { background: linear-gradient(135deg, #30cfd0, #330867); }
        .tag-official { background: linear-gradient(135deg, #a8edea, #fed6e3); }
        .tag-health { background: linear-gradient(135deg, #ff9a56, #ff6a88); }
        .tag-education { background: linear-gradient(135deg, #667eea, #764ba2); }
        .tag-environment { background: linear-gradient(135deg, #43e97b, #38f9d7); }

        /* Year markers */
        .year-marker {
            position: absolute;
            top: -80px;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(255, 255, 255, 0.9);
            color: #667eea;
            padding: 15px 30px;
            border-radius: 50px;
            font-size: 1.5rem;
            font-weight: 800;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            z-index: 20;
            animation: bounce 2s ease-in-out infinite;
        }

        .timeline-item:nth-child(even) .year-marker {
            top: auto;
            bottom: -80px;
        }

        @keyframes bounce {
            0%, 100% {
                transform: translateX(-50%) translateY(0);
            }
            50% {
                transform: translateX(-50%) translateY(-10px);
            }
        }

        /* Navigation hints */
        .scroll-hint {
            text-align: center;
            color: white;
            margin-top: 40px;
            font-size: 1.1rem;
            animation: fadeIn 2s ease 1.5s both;
        }

        .scroll-hint i {
            animation: slideRight 2s ease-in-out infinite;
            margin-left: 10px;
        }

        @keyframes slideRight {
            0%, 100% {
                transform: translateX(0);
            }
            50% {
                transform: translateX(10px);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .section-header h1 {
                font-size: 2rem;
            }

            .section-header p {
                font-size: 1rem;
            }

            .timeline {
                padding: 0 50px;
            }

            .timeline-item {
                margin-right: 50px;
            }

            .timeline-content {
                width: 240px;
                padding: 20px;
            }

            .timeline-content h3 {
                font-size: 1rem;
            }

            .timeline-content p {
                font-size: 0.85rem;
            }

            .year-marker {
                font-size: 1.2rem;
                padding: 10px 20px;
            }
        }

        @media (max-width: 480px) {
            .section-header h1 {
                font-size: 1.5rem;
            }

            .timeline-content {
                width: 200px;
                padding: 15px;
            }

            .timeline-icon {
                width: 50px;
                height: 50px;
                font-size: 1.2rem;
            }
        }

        /* --- 4. Modern Hero Slider (Ken Burns Effect) --- */
        .carousel-item {
            height: 100vh;
            min-height: 600px;
            overflow: hidden;
        }
        .carousel-bg-img {
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background-size: cover;
            background-position: center;
            transform: scale(1);
            transition: transform 8s ease-in-out; /* Smooth Zoom */
        }
        .carousel-item.active .carousel-bg-img {
            transform: scale(1.10); /* The Zoom Level */
        }
        .carousel-overlay {
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.6));
        }
        .hero-content {
            position: relative;
            z-index: 10;
            top: 45%;
            transform: translateY(-50%);
            color: white;
        }
        /* Text Entrance Animations */
        .carousel-item.active h1 {
            animation: fadeInUp 1s ease-out both 0.5s;
        }
        .carousel-item.active p {
            animation: fadeInUp 1s ease-out both 0.8s;
        }
        .carousel-item.active .btn {
            animation: fadeInUp 1s ease-out both 1s;
        }

         /* Cards */
        .impact-card {
            background: white;
            border-radius: 24px;
            padding: 2rem;
            border: 1px solid #eee;
            height: 100%;
            transition: all 0.3s ease;
        }

        .impact-card:hover {
            border-color: var(--lumina-teal);
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }

        .card-icon-wrapper {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
            font-size: 1.5rem;
        }

        /* --- Events Section Styling --- */
        .event-card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            transition: transform 0.3s ease;
            background: #fff;
        }
        .event-card:hover {
            transform: translateY(-5px);
        }
        .event-date {
            background-color: var(--primary); /* Uses the Teal color defined earlier */
            color: white;
            min-width: 100px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 15px;
        }
        .event-date .day { font-size: 2rem; font-weight: 800; line-height: 1; }
        .event-date .month { font-size: 0.9rem; text-transform: uppercase; letter-spacing: 1px; }

        /* --- Hierarchy / Chain of Command Styling --- */
        .org-chart-node {
            position: relative;
            padding: 20px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            border-top: 4px solid var(--primary);
            text-align: center;
            transition: 0.3s;
            z-index: 2;
        }
        .org-chart-node:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.12);
        }
        /* Fix for hierarchy images */
.org-img {
    width: 100%; /* Make image responsive to container */
    height: auto; /* Maintain aspect ratio */
    max-width: 300px; /* Set maximum size */
    max-height: 250px; /* Set maximum height */
    object-fit: contain; /* Show full image without cropping */
    border-radius: 10%;
    border: 3px solid #fff;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    margin-bottom: 15px;
}

/* Mobile responsive fix for hierarchy images */
@media (max-width: 768px) {
    .org-img {
        width: 80px; /* Smaller size for mobile */
        height: 80px;
        object-fit: cover; /* On mobile, cover might work better for small circles */
        border-radius: 50%; /* Make it circular on mobile */
        margin-bottom: 0;
    }
    
    /* For the head/leader image on mobile */
    .hierarchy-connector .org-img {
        width: 100px;
        height: 100px;
    }
}
        /* The Vertical Connector Line */
        .hierarchy-connector {
            position: relative;
        }
        .hierarchy-connector::after {
            content: '';
            position: absolute;
            width: 2px;
            background-color: #e0e0e0;
            top: 0;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            z-index: 0;
        }
        /* Horizontal Line for splitting branches */
        .branch-connector {
            position: relative;
            height: 40px;
            margin-bottom: 20px;
        }
        .branch-connector::before {
            content: '';
            position: absolute;
            height: 2px;
            background-color: #e0e0e0;
            top: 0;
            left: 25%; /* Adjust based on number of children */
            right: 25%;
        }
        .branch-connector::after {
            content: '';
            position: absolute;
            width: 2px;
            height: 100%;
            background-color: #e0e0e0;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
        }
        /* --- 5. 3D Tilt Cards --- */
        .cause-card {
            border: none;
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            transform-style: preserve-3d;
            transform: perspective(1000px);
        }
        .card-img-wrap {
            height: 150px;
            overflow: hidden;
            border-radius: 16px 16px 0 0;
        }
        .card-img-wrap img {
            width: 60%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }
        .cause-card:hover .card-img-wrap img {
            transform: scale(1.1);
        }
        .progress {
            height: 8px;
            border-radius: 4px;
            background-color: #f1f2f6;
        }

        /* --- 6. New Sections --- */
        .section-title {
            font-size: 0.9rem;
            font-weight: 700;
            color: var(--primary);
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 10px;
            display: block;
        }
        
        /* Testimonial Box */
        .testimonial-box {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.05);
            text-align: center;
            position: relative;
        }
        .testimonial-box i {
            color: var(--primary);
            font-size: 2rem;
            margin-bottom: 20px;
        }

        /* --- Buttons --- */
        .btn-primary-custom {
            background-color: var(--primary);
            color: white;
            border: none;
            padding: 12px 35px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-primary-custom:hover {
            background-color: #00a383;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 184, 148, 0.3);
            color: white;
        }

      /* Hero Banner Style */
        .hero-banner1 {
            position: relative;
            width: 100%;
            height: 600px;
            overflow: hidden;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .hero-banner1 img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
        }

        .hero-overlay1 {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 20px;
        }

        .hero-content1 {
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

        .hero-content1 h1 {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 20px;
            text-shadow: 2px 2px 10px rgba(0,0,0,0.3);
            line-height: 1.2;
        }

        .hero-content1 p {
            font-size: 1.3rem;
            margin-bottom: 30px;
            text-shadow: 1px 1px 5px rgba(0,0,0,0.3);
        }

        .hero-btn1 {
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

        .hero-btn1:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.4);
            background: #ffeb3b;
        }

        .hero-btn1 i {
            margin-left: 10px;
            transition: transform 0.3s ease;
        }

        .hero-btn1:hover i {
            transform: translateX(5px);
        }

        /* Full Width Banner Style */
        .full-width-banner {
            position: relative;
            width: 100%;
            height: 310px;
            overflow: hidden;
            margin: 20px 30px;
            
        }

        .full-width-banner img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            align-items: center;
            transition: transform 0.5s ease;
        }

        .full-width-banner:hover img {
            transform: scale(1.05);
        }

        /* Contained Banner Style */
        .container1 {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .contained-banner1 {
            position: relative;
            width: 100%;
            height: 350px;
            border-radius: 20px;
            overflow: hidden;
            margin: 40px 0;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }

        .contained-banner1 img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .contained-banner1:hover img {
            transform: scale(1.1);
        }

        .banner-overlay1 {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            padding: 30px;
            background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
            color: white;
        }

        .banner-overlay1 h2 {
            font-size: 2rem;
            margin-bottom: 10px;
        }

        .banner-overlay1 p {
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
        .carousel-banner1 {
            position: relative;
            width: 100%;
            height: 500px;
            overflow: hidden;
            margin: 40px 0;
        }

        .carousel-slides1 {
            display: flex;
            transition: transform 0.5s ease-in-out;
            height: 100%;
        }

        .carousel-slide1 {
            min-width: 100%;
            height: 100%;
            position: relative;
        }

        .carousel-slide1 img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .carousel-controls1 {
            position: absolute;
            top: 50%;
            width: 100%;
            display: flex;
            justify-content: space-between;
            transform: translateY(-50%);
            padding: 0 20px;
            z-index: 10;
        }

        .carousel-btn1 {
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

        .carousel-btn1:hover {
            background: rgba(255, 255, 255, 0.5);
            transform: scale(1.1);
        }

        .carousel-indicators1 {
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

        /* --- Responsive Banner Fixes --- */

        /* 1. Hero Banner Responsive */
        @media (max-width: 768px) {
            .hero-banner1 {
                height: 400px; /* Reduce height on mobile */
            }
            .hero-content1 h1 {
                font-size: 2rem; /* Smaller title */
            }
            .hero-content1 p {
                font-size: 1rem;
            }
            .hero-btn1 {
                padding: 10px 25px;
                font-size: 0.9rem;
            }
        }

        /* 2. Carousel Banner Responsive */
        @media (max-width: 768px) {
            .carousel-banner1 {
                height: 300px; /* Reduce height */
            }
            /* Hide arrows on very small screens if they cover text */
            .carousel-btn1 {
                width: 35px;
                height: 35px;
                font-size: 1rem;
            }
        }

        /* 3. Split Banner Responsive (Stack them on mobile) */
        @media (max-width: 768px) {
            .split-banner {
                grid-template-columns: 1fr; /* Force single column */
                gap: 15px;
            }
            .split-banner-item {
                height: 250px; /* Adjust height for stacked items */
            }
        }

        /* 4. Full Width & Contained Banner Responsive */
        @media (max-width: 768px) {
            .full-width-banner {
                height: 200px;
                margin: 40px 0;
            }
            .contained-banner1 {
                height: 250px;
            }
            .banner-overlay1 h2 {
                font-size: 1.5rem;
            }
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

        /* --- Responsive Hierarchy Fixes --- */

        @media (max-width: 768px) {
            /* Hide the vertical lines on mobile */
            .hierarchy-connector::after {
                display: none;
            }
            
            /* Hide the horizontal branch connector line */
            .branch-connector {
                display: none !important;
            }

            /* Remove top borders from cards on mobile */
            .org-chart-node {
                border-top: none; 
                border-left: 4px solid var(--primary); /* Keep side border for style */
                text-align: left; /* Left align looks better in list view */
                display: flex;
                align-items: center;
                gap: 15px;
                padding: 15px;
            }

            /* Adjust image size in the card for mobile */
            .org-img {
                width: 60px;
                height: 60px;
                margin-bottom: 0; /* Remove bottom margin since we use flex gap */
            }
            
            /* Adjust Tier 3 (Small circles) grid */
            .col-6 {
                width: 50%; /* Ensure 2 per row on mobile */
            }
        }

        /* --- Responsive Hero Carousel Fixes --- */

        @media (max-width: 768px) {
            /* 1. Reduce the height of the slider on mobile */
            #home .carousel-item {
                height: 65vh;      /* Reduce from 100vh */
                min-height: 450px; /* Reduce minimum height */
            }

            /* 2. Scale down the huge Title text */
            #home .hero-content h1.display-2 {
                font-size: 2.5rem; /* Override the default huge size */
                font-weight: 700;
                margin-bottom: 1rem !important;
            }

            /* 3. Scale down the paragraph text */
            #home .hero-content p.lead {
                font-size: 1rem !important;
                margin-bottom: 1.5rem !important;
            }

            /* 4. Make buttons stack vertically on very small screens */
            #home .hero-content .btn {
                display: block;       /* Make them block level */
                width: 100%;          /* Full width */
                margin: 0 0 10px 0 !important; /* Add spacing below, remove side margin */
                font-size: 1rem;
                padding: 10px;
            }

            /* 5. Ensure the content doesn't touch the edges */
            #home .hero-content {
                padding-left: 15px;
                padding-right: 15px;
                width: 100%;
            }
            
            /* 6. Fix the background image scaling */
            .carousel-bg-img {
                background-position: center;
            }
        }

                /* --- Full Width Banner Mobile Fix --- */
        @media (max-width: 768px) {
            .full-width-banner {
                /* Remove fixed height so it fits the image */
                height: auto !important;
                min-height: auto !important;
                margin: 0 0; /* Add a little space above/below */
            }

            .full-width-banner img {
                /* Reset styles to standard responsive image */
                height: auto !important;
                width: 100% !important;
                
                /* Prevent cropping */
                object-fit: contain !important; 
                
                /* Optional: Add a small shadow if it's on a white background */
                box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            }
        }

        /* --- News Card Spacing Fixes --- */

        /* 1. Ensure the carousel container fits tightly */
        .news-carousel-container {
            position: relative;
            width: 100%;
            /* Force a fixed aspect ratio or max-height to prevent jumping */
            height: 250px; 
            overflow: hidden;
            border-top-left-radius: 12px; /* Match card radius */
            border-top-right-radius: 12px;
            background-color: #f0f0f0; /* Placeholder color while loading */
        }

        /* 2. Force images to fill the space without gaps */
        .news-carousel-img {
            width: 100%;
            height: 250px; /* Must match container height */
            object-fit: cover; /* Crop to fit, don't stretch */
            display: block; /* Removes bottom whitespace of inline elements */
        }

        /* 3. Remove bottom margin from carousel itself */
        .carousel {
            margin-bottom: 0 !important;
        }

        /* 4. Adjust the date badge position */
        .news-date-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            z-index: 10; /* Ensure it stays on top of carousel */
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
        }
        

                /* --- Contained Banner Mobile Fix --- */
        @media (max-width: 768px) {
            .contained-banner {
                /* 1. Reduce the fixed height */
                height: 250px !important;
                
                /* 2. Adjust margins */
                margin: 20px 0 !important;
                border-radius: 15px !important; /* Slightly less rounded on mobile */
            }

            /* 3. Fix the image scaling */
            .contained-banner img {
                height: 100% !important;
                width: 100% !important;
                object-fit: cover !important;
            }

            /* 4. Adjust the text overlay */
            .banner-overlay {
                padding: 15px !important; /* Less padding */
            }

            .banner-overlay h2 {
                font-size: 1.5rem !important; /* Smaller Title */
                margin-bottom: 5px !important;
            }

            .banner-overlay p {
                font-size: 0.9rem !important; /* Smaller Description */
                margin-bottom: 0 !important;
            }
        }

        /* Hide cursor on mobile devices */
        @media (max-width: 768px) {
            .cursor-dot,
            .cursor-outline {
                display: none !important;
                opacity: 0 !important;
                visibility: hidden !important;
            }
            
            /* Also ensure the normal cursor doesn't show */
            * {
                cursor: none !important;
            }
        }

        /* Optional: Hide cursor on touch devices regardless of screen size */
        @media (hover: none) and (pointer: coarse) {
            .cursor-dot,
            .cursor-outline {
                display: none !important;
                opacity: 0 !important;
                visibility: hidden !important;
            }
        }

          .hero-section3 {
            background: linear-gradient(135deg, #e8f4f8 0%, #f0f8ff 100%);
            min-height: 100vh;
            padding: 80px 40px;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        .container3 {
            max-width: 1400px;
            margin: 0 auto;
            width: 100%;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }

        .hero-content3 {
            z-index: 10;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: white;
            padding: 12px 20px;
            border-radius: 50px;
            font-size: 14px;
            font-weight: 600;
            color: #333;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        .badge::before {
            content: '✓';
            width: 24px;
            height: 24px;
            background: #2563eb;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
        }

        h1 {
            font-size: 56px;
            font-weight: 800;
            line-height: 1.2;
            color: #000;
            margin-bottom: 30px;
        }

        .highlight {
            color: #2563eb;
        }

        .email-form {
            display: flex;
            gap: 15px;
            margin-bottom: 50px;
            max-width: 500px;
        }

        .email-input {
            flex: 1;
            padding: 16px 24px;
            border: 2px solid #e5e7eb;
            border-radius: 50px;
            font-size: 16px;
            outline: none;
            transition: all 0.3s ease;
        }

        .email-input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
        }

        .cta-button {
            padding: 16px 40px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 50px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
        }

        .cta-button:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(37, 99, 235, 0.4);
        }

        .reviews {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .review-card {
            background: white;
            padding: 20px;
            border-radius: 16px;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-width: 140px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }

        .review-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
        }

        .review-logo {
            height: 30px;
            margin-bottom: 12px;
            font-weight: 700;
            font-size: 18px;
        }

        .stars {
            display: flex;
            gap: 4px;
            margin-bottom: 8px;
        }

        .star {
            color: #fbbf24;
            font-size: 18px;
        }

        .rating {
            font-weight: 700;
            font-size: 16px;
            color: #333;
        }

        .hero-visual {
            position: relative;
            z-index: 5;
        }

        .dashboard-mockup {
            background: white;
            border-radius: 24px;
            padding: 30px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            position: relative;
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-20px);
            }
        }

        .mockup-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .mockup-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 12px;
            padding: 20px;
            color: white;
            font-size: 12px;
            min-height: 100px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .mockup-card.large {
            grid-column: span 2;
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }

        .mockup-card.green {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        }

        .mockup-card.yellow {
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        }

        .floating-elements {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 150%;
            height: 150%;
            pointer-events: none;
        }

        .floating-card {
            position: absolute;
            background: white;
            border-radius: 12px;
            padding: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            animation: floatSlow 8s ease-in-out infinite;
        }

        .floating-card:nth-child(1) {
            top: 10%;
            right: 10%;
            animation-delay: 0s;
        }

        .floating-card:nth-child(2) {
            bottom: 20%;
            left: 5%;
            animation-delay: 2s;
        }

        @keyframes floatSlow {
            0%, 100% {
                transform: translateY(0px) rotate(0deg);
            }
            50% {
                transform: translateY(-30px) rotate(5deg);
            }
        }

        @media (max-width: 1024px) {
            .container3 {
                grid-template-columns: 1fr;
                gap: 40px;
            }

            h1 {
                font-size: 42px;
            }

            .hero-visual {
                order: -1;
            }
        }

        @media (max-width: 768px) {
            .hero-section {
                padding: 60px 20px;
            }

            h1 {
                font-size: 36px;
            }

            .email-form {
                flex-direction: column;
            }

            .mockup-grid {
                grid-template-columns: 1fr;
            }

            .mockup-card.large {
                grid-column: span 1;
            }
        }

        
       .admin-access-container {
    background: white;
    border-radius: 16px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    padding: 40px;
    max-width: 500px;
    width: 100%;
    text-align: center;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    /* Remove fixed positioning and center in normal flow */
    margin: 50px auto;
    position: relative;
}

.admin-access-container:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
}

.admin-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #4361ee, #3a0ca3);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    color: white;
    font-size: 32px;
}

.admin-title {
    color: #2b2d42;
    font-size: 28px;
    margin-bottom: 10px;
    font-weight: 700;
}

.admin-description {
    color: #6c757d;
    font-size: 16px;
    line-height: 1.6;
    margin-bottom: 30px;
}

.admin-access-btn {
    background: linear-gradient(135deg, #4361ee, #3a0ca3);
    color: white;
    border: none;
    padding: 14px 30px;
    font-size: 16px;
    font-weight: 600;
    border-radius: 50px;
    cursor: pointer;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    box-shadow: 0 4px 15px rgba(67, 97, 238, 0.3);
    width: 100%;
    max-width: 250px;
}

.admin-access-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(67, 97, 238, 0.4);
    background: linear-gradient(135deg, #3a56d4, #300a8c);
}

.admin-access-btn:active {
    transform: translateY(1px);
}

.admin-features {
    display: flex;
    justify-content: space-between;
    margin-top: 30px;
    flex-wrap: wrap;
}

.feature {
    flex: 1;
    min-width: 120px;
    margin: 10px;
    padding: 15px;
    background: #f8f9fa;
    border-radius: 10px;
    transition: transform 0.3s ease;
}

.feature:hover {
    transform: translateY(-5px);
    background: #e9ecef;
}

.feature i {
    font-size: 24px;
    color: #4361ee;
    margin-bottom: 10px;
}

.feature p {
    font-size: 14px;
    color: #495057;
    font-weight: 500;
}

.admin-note {
    margin-top: 25px;
    padding: 15px;
    background: #fff3cd;
    border-radius: 8px;
    border-left: 4px solid #ffc107;
    font-size: 14px;
    color: #856404;
    text-align: left;
}

@media (max-width: 480px) {
    .admin-access-container {
        padding: 30px 20px;
        margin: 30px auto;
        max-width: calc(100% - 30px);
    }
    
    .admin-title {
        font-size: 24px;
    }
    
    .admin-features {
        flex-direction: column;
    }
}

/* Mobile Responsive Styles */
@media (max-width: 1024px) {
    .mockup-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
    }
    
    .mockup-card.slim-card.large {
        grid-column: span 1;
    }
    
    .dashboard-mockup {
        padding: 15px;
    }
}

@media (max-width: 768px) {
    .hero-section3 {
        padding: 20px 20px;
    }
    
    .container3 {
        grid-template-columns: 1fr;
        gap: 30px;
    }
    
    .dashboard-mockup {
        padding: 12px;
        border-radius: 12px;
    }
    
    .mockup-grid {
        grid-template-columns: 1fr;
        gap: 10px;
    }
    
    .mockup-card.slim-card {
        min-height: 50px;
        padding: 12px;
    }
    
    .card-value {
        font-size: 16px;
    }
    
    .card-main-title {
        font-size: 14px;
    }
    
    .floating-card.slim-floating {
        padding: 8px;
        max-width: 100px;
    }
    
    .floating-title {
        font-size: 9px;
    }
    
    .floating-subtitle {
        font-size: 8px;
    }
}

@media (max-width: 480px) {
    .dashboard-mockup {
        padding: 10px;
    }
    
    .mockup-card.slim-card {
        min-height: 50px;
        padding: 10px;
    }
    
    .card-title {
        font-size: 10px;
    }
    
    .card-value {
        font-size: 14px;
    }
    
    .card-value-small {
        font-size: 12px;
    }
    
    .card-main-title {
        font-size: 12px;
    }
    
    .floating-card.slim-floating {
        display: none; /* Hide floating cards on very small screens */
    }
}
/* Modern Charity Gradient Navbar */
.custom-navbar {
    background: linear-gradient(90deg, #e0d6d3ff, #dbd6d6ff, #e0dbcdff, #e0dcccff);
    padding: 15px 0;
    transition: all 0.3s ease-in-out;
}

.custom-navbar .navbar-brand {
    font-size: 1.4rem;
    color: #fff !important;
    letter-spacing: 0.5px;
}

.custom-navbar .nav-link {
    color: #0e0c0cd9 !important;
    font-weight: 600;
    margin-left: 15px;
    transition: 0.3s ease;
}

.custom-navbar .nav-link:hover,
.custom-navbar .nav-link.active {
    color: #5423ddff !important;
    text-shadow: 0 0 6px rgba(255,255,255,0.7);
}

/* Hamburger icon always visible */
.navbar-toggler {
    border: none !important;
    padding: 6px 10px;
}

.navbar-toggler-icon {
    filter: brightness(200%);
}
.logo-img {
    height: 80px;      /* Adjust to your preferred size */
    width: auto;
    object-fit: contain;
}

/* Fix hamburger overflow in mobile */
@media (max-width: 576px) {
    .navbar-toggler {
        margin-right: 0;
    }
}

    /* --- Masonry Gallery Styles --- */
.masonry-section {
    background-color: #f8f9fa; /* Matches your light theme */
    padding: 60px 0;
}

.filter-container {
    padding: 15px 0;
    margin-bottom: 30px;
    overflow-x: auto;
    white-space: nowrap;
    text-align: center;
}

.filter-buttons {
    display: inline-flex;
    gap: 10px;
}

.filter-btn {
    padding: 8px 20px;
    border-radius: 50px;
    border: 1px solid #e0e0e0;
    background-color: white;
    color: #555;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
}

.filter-btn:hover, .filter-btn.active {
    background-color: var(--primary); /* Uses your existing Teal/Green variable */
    color: white;
    border-color: var(--primary);
}

.masonry-grid {
    column-count: 4; /* Default for desktop */
    column-gap: 20px;
}

.masonry-item {
    break-inside: avoid;
    margin-bottom: 20px;
    background-color: white;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
    opacity: 0;
    transform: translateY(20px);
    cursor: pointer;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border: 1px solid rgba(0,0,0,0.05);
}

.masonry-item.visible {
    animation: fadeInUpMasonry 0.6s ease forwards;
}

.masonry-item:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
}

.masonry-item img {
    width: 100%;
    height: auto;
    display: block;
    transition: transform 0.5s ease;
}

.masonry-item:hover img {
    transform: scale(1.03);
}

.item-content {
    padding: 15px;
}

.item-title {
    font-weight: 700;
    font-size: 1rem;
    margin-bottom: 5px;
    color: #333;
}

.item-description {
    font-size: 0.85rem;
    color: #777;
    margin-bottom: 10px;
    line-height: 1.4;
}

.item-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 0.75rem;
    color: #999;
    border-top: 1px solid #eee;
    padding-top: 10px;
}

.item-category {
    background-color: #f0f0f0;
    padding: 2px 8px;
    border-radius: 4px;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.7rem;
}

/* Lightbox Styles */
.lightbox-modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.95);
    z-index: 9999; /* Higher than navbar */
    opacity: 0;
    transition: opacity 0.3s ease;
}

.lightbox-modal.active {
    display: flex;
    justify-content: center;
    align-items: center;
    opacity: 1;
}

.lightbox-content {
    max-width: 90%;
    max-height: 90vh;
    position: relative;
    display: flex;
    flex-direction: column;
    align-items: center;
}

.lightbox-img {
    max-width: 100%;
    max-height: 80vh;
    border-radius: 8px;
    box-shadow: 0 0 50px rgba(0,0,0,0.5);
}

.lightbox-info {
    background-color: white;
    padding: 20px;
    border-radius: 12px;
    max-width: 600px;
    width: 100%;
    margin-top: 15px;
    text-align: center;
}

.lightbox-close {
    position: absolute;
    top: 20px;
    right: 20px;
    background: transparent;
    border: none;
    color: white;
    font-size: 2rem;
    cursor: pointer;
    z-index: 10001;
}

.lightbox-nav button {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255,255,255,0.2);
    color: white;
    width: 50px;
    height: 50px;
    border-radius: 50%;
    font-size: 1.2rem;
    cursor: pointer;
    transition: all 0.3s ease;
}

.lightbox-nav button:hover {
    background: rgba(255, 255, 255, 0.3);
}

#prevBtn { left: 20px; }
#nextBtn { right: 20px; }

/* Responsive Columns */
@media (max-width: 1200px) { .masonry-grid { column-count: 3; } }
@media (max-width: 900px) { .masonry-grid { column-count: 2; } }
@media (max-width: 576px) { .masonry-grid { column-count: 1; } }

/* Animations */
@keyframes fadeInUpMasonry {
    to { opacity: 1; transform: translateY(0); }
}

.loading-indicator {
    text-align: center;
    padding: 30px;
    display: none;
    width: 100%;
}
.loading-indicator.active { display: block; }
.spinner {
    display: inline-block;
    width: 30px;
    height: 30px;
    border: 3px solid rgba(0,0,0,0.1);
    border-radius: 50%;
    border-top-color: var(--primary);
    animation: spin 1s ease-in-out infinite;
}
@keyframes spin { to { transform: rotate(360deg); } }
    </style>

    
</head>


<body>

<nav class="navbar navbar-expand-lg custom-navbar sticky-top">
    <div class="container">

        <a class="navbar-brand fw-bold d-flex align-items-center" href="index.php">
    <img src="images/snehalogo.jpeg" alt="Snehasallapam Logo" class="logo-img me-2">
    Snehasallapam
</a>


        <!-- Toggler -->
        <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Collapsible Menu -->
        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">

                <li class="nav-item">
                    <a class="nav-link <?php echo ($active == 'home') ? 'active' : ''; ?>" href="index.php">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?php echo ($active == 'home') ? 'active' : ''; ?>" href="gallery.php">Activity Pin Board</a>
                </li>

                 <li class="nav-item">
                    <a class="nav-link <?php echo ($active == 'bhavana_sallapam') ? 'active' : ''; ?>" href="bhavana_sallapam.php">Bhavana Sallapam</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?php echo ($active == 'events') ? 'active' : ''; ?>" href="newspage.php">News Events</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?php echo ($active == 'aboutus') ? 'active' : ''; ?>" href="aboutus.php">About Us</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?php echo ($active == 'whatwedo') ? 'active' : ''; ?>" href="whatwedo.php">What We DO</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?php echo ($active == 'members') ? 'active' : ''; ?>" href="hierarchy.php">Office Bearers</a>
                </li>

                

                <li class="nav-item">
                    <a class="nav-link <?php echo ($active == 'about') ? 'active' : ''; ?>" href="contactus.php">Contact Us</a>
                </li>

            </ul>
        </div>
    </div>
</nav>




<!-- Mobile Menu -->
<div id="mobileMenu" style="
    display: none;
    position: fixed;
    top: 70px;
    left: 0;
    right: 0;
    bottom: 0;
    background: white;
    z-index: 999;
    padding: 20px;
    overflow-y: auto;
">
    <a href="#" style="display: block; padding: 15px; color: #333; text-decoration: none; border-bottom: 1px solid #eee; font-size: 1.1rem;">Home</a>
    <a href="helpdesk.php" style="display: block; padding: 15px; color: #333; text-decoration: none; border-bottom: 1px solid #eee; font-size: 1.1rem;">Helpdesk</a>
    <a href="newspage.php" style="display: block; padding: 15px; color: #333; text-decoration: none; border-bottom: 1px solid #eee; font-size: 1.1rem;">News</a>
    <a href="hierarchy.php" style="display: block; padding: 15px; color: #333; text-decoration: none; border-bottom: 1px solid #eee; font-size: 1.1rem;">Org Chart</a>
    <a href="donate.php" style="display: block; margin-top: 20px; background: #00b894; color: white; padding: 15px; border-radius: 10px; text-decoration: none; text-align: center; font-weight: 600; font-size: 1.1rem;">Donate</a>
</div>


     <!-- Full Width Banner -->
    <div class="full-width-banner">
        <img src="images/snehabanner7.png" alt="Full Width Banner">
    </div>
    <div class="container1">
        <div class="carousel-banner1">
            <div class="carousel-slides1" id="carouselSlides1">
                <?php
                // Fetch Slides from Database
                $slide_query = "SELECT * FROM slider_images ORDER BY id DESC";
                $slide_result = $conn->query($slide_query);

                if ($slide_result && $slide_result->num_rows > 0) {
                    while ($slide = $slide_result->fetch_assoc()) {
                        ?>
                        <div class="carousel-slide1">
                            <img src="<?php echo htmlspecialchars($slide['image_path']); ?>" alt="Slider Image">
                            <div class="hero-overlay1">
                                <div class="hero-content1">
                                    <?php if(!empty($slide['title'])): ?>
                                        <h1><?php echo htmlspecialchars($slide['title']); ?></h1>
                                    <?php endif; ?>
                                    
                                    <?php if(!empty($slide['subtitle'])): ?>
                                        <p><?php echo htmlspecialchars($slide['subtitle']); ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                } else {
                    // FALLBACK: Default images if database is empty
                    ?>
                    <div class="carousel-slide1">
                        <img src="images/sneha4.jpeg" alt="Default Slide 1">
                    </div>
                    <div class="carousel-slide1">
                        <img src="images/sneha5.jpeg" alt="Default Slide 2">
                    </div>
                    <?php
                }
                ?>
            </div>
            
            <div class="carousel-controls1">
                <button class="carousel-btn1" onclick="moveSlide(-1)"><i class="fas fa-chevron-left"></i></button>
                <button class="carousel-btn1" onclick="moveSlide(1)"><i class="fas fa-chevron-right"></i></button>
            </div>
            <div class="carousel-indicators1" id="indicators"></div>
        </div>
    </div>


<section class="premium-vm-section" id="vision-mission">
    <div class="vm-blob blob-1"></div>
    <div class="vm-blob blob-2"></div>
    <div class="vm-blob blob-3"></div>

    <div class="container position-relative">
        
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="vm-subtitle-pill">Our Foundation</span>
            <h2 class="display-4 fw-bold mt-2" style="font-family: 'Outfit', sans-serif; color: #2d3436;">
                Driven by <span style="color: #00b894;">Purpose</span>
            </h2>
            <p class="text-muted lead mx-auto mt-3" style="max-width: 600px;">
                Guiding principles that light our path towards a compassionate society.
            </p>
        </div>

        <div class="row g-4 align-items-stretch">
            
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
                <<div class="vm-card card-vision" style="background: linear-gradient(135deg, #7b3dcc 0%, #e0f7fa 100%); border: 1px solid #b2ebf2;">

                    <div class="vm-icon-wrapper">
                        <i class="fas fa-eye"></i>
                    </div>
                    <div class="vm-quote-icon">”</div>
                    
                    <h3 class="vm-card-title">Our Vision</h3>
                    <span class="vm-card-malayalam">നമ്മുടെ ലക്ഷ്യം</span>
                    
                    <p class="vm-card-text">
                        To create a society where compassion bridges the gap between the privileged and the needy, fostering a culture of unconditional support and unity.
                    </p>
                    <hr style="opacity: 0.1; margin: 20px 0;">
                    <p class="vm-card-text small text-secondary fst-italic mb-0">
                        "ജാതിമത വർണ്ണ വർഗ്ഗ ഭേദമന്യേ, എല്ലാവർക്കും സ്നേഹവും സാന്ത്വനവും പകർന്നു നൽകി മുന്നേറുന്ന ഒരു സമൂഹത്തെ സൃഷ്ടിക്കുക."
                    </p>
                </div>
            </div>

            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
               <div class="vm-card card-mission" style="background: linear-gradient(135deg, #db6666 0%, #fff3e0 100%); border: 1px solid #ffe0b2;">
                    <div class="vm-icon-wrapper">
                        <i class="fas fa-paper-plane"></i>
                    </div>
                    <div class="vm-quote-icon">”</div>

                    <h3 class="vm-card-title">Our Mission</h3>
                    <span class="vm-card-malayalam">നമ്മുടെ ദൗത്യം</span>
                    
                    <p class="vm-card-text">
                        To provide timely aid in healthcare, education, and housing while ensuring 100% transparency, making every contribution count for those in despair.
                    </p>
                    <hr style="opacity: 0.1; margin: 20px 0;">
                    <p class="vm-card-text small text-secondary fst-italic mb-0">
                        "സുതാര്യതയും വിശ്വാസ്യതയും ഉറപ്പുവരുത്തി, അടിസ്ഥാന ആവശ്യങ്ങളിൽ കഷ്ടത അനുഭവിക്കുന്നവർക്ക് കരുണയുടെ കരങ്ങൾ എത്തിക്കുക."
                    </p>
                </div>
            </div>

            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="300">
                <div class="vm-card card-values" style="background: linear-gradient(135deg, #ffffff 0%, #4fcc59 100%); border: 1px solid #c8e6c9;">
                    <div class="vm-icon-wrapper">
                        <i class="fas fa-heart"></i>
                    </div>
                    <div class="vm-quote-icon">”</div>

                    <h3 class="vm-card-title">Core Values</h3>
                    <span class="vm-card-malayalam">നമ്മുടെ മൂല്യങ്ങൾ</span>
                    
                    <p class="vm-card-text">
                        Integrity, Empathy, and Action. We believe in helping with dignity, ensuring that charity empowers the receiver rather than just aiding them.
                    </p>
                    <hr style="opacity: 0.1; margin: 20px 0;">
                    <p class="vm-card-text small text-secondary fst-italic mb-0">
                        "സത്യസന്ധത, സഹജീവി സ്നേഹം. ഓരോ സഹായവും അർഹരായവരിലേക്ക് അന്തസ്സോടെ എത്തുന്നുണ്ടെന്ന് ഉറപ്പുവരുത്തുന്ന വിശ്വസ്തത."
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

  
  
    <section class="hero-section3">
        <div class="container3">
            <div class="hero-content3">
                <div class="badge">
                   SNEHA SALLAPAM-Kannur City
                </div>
                
                <h3>
                    ഭൂമിയിലുള്ളവരോട് കരുണ കാണിക്കൂ;
                    <span class="highlight">ആകാശത്തുള്ളവന്‍ നിങ്ങളോടും കരുണ കാണിക്കും'</span>
                </h3>

                <!-- <form class="email-form" onsubmit="event.preventDefault();">
                    <input type="email" class="email-input" placeholder="Email" required>
                    <button type="submit" class="cta-button">COntact us</button>
                </form> -->

                <div class="reviews">
                    <div class="review-card">
                        <div class="review-logo">റമദാൻ റിലീഫ്</div>
                        <div class="stars">
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                        </div>
                        <div class="rating"></div>
                    </div>

                    <div class="review-card">
                        <div class="review-logo">പലിശ രഹിത വായ്പ</div>
                        <div class="stars">
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                        </div>
                        <div class="rating"></div>
                    </div>

                    <div class="review-card">
                        <div class="review-logo">ഭക്ഷണ കിറ്റ്</div>
                        <div class="stars">
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                        </div>
                        <div class="rating"></div>
                    </div>

                    <div class="review-card">
                        <div class="review-logo">മെഡിക്കൽ സപ്പോർട്ട്</div>
                        <div class="stars">
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                        </div>
                        <div class="rating"></div>
                    </div>
                </div>
            </div>

            <div class="hero-visual">
                <div class="dashboard-mockup">
                    <div class="mockup-grid">
                        <div class="mockup-card">
                            <div>Charity and Community</div>
                            <div style="font-size: 24px; font-weight: bold;"></div>
                            <div></div>
                        </div>
                        
                        <div class="mockup-card green large">
                            <div style="font-weight: bold; font-size: 18px;">Connecting the needy </div>
                            <div style="margin-top: 20px;">Connected Systems</div>
                        </div>

                        <div class="mockup-card yellow">
                            <div>The Social Group</div>
                            <div style="margin-top: auto;">
                                <div style="background: rgba(255,255,255,0.3); padding: 8px; border-radius: 8px; margin-top: 10px;">Approved</div>
                            </div>
                        </div>

                        <div class="mockup-card">
                            <div>kannur, City</div>
                            <div style="font-size: 20px; font-weight: bold; margin-top: auto;">Join Us</div>
                        </div>

                        <div class="mockup-card yellow large">
                            <div>sneha sallapam</div>
                            <div style="font-size: 12px; opacity: 0.9;">The Community</div>
                            <div style="margin-top: 15px; font-size: 11px;">Since 2020</div>
                        </div>
                    </div>
                </div>

                <div class="floating-elements">
                    <div class="floating-card">
                        <div style="font-size: 11px; font-weight: 600; color: #666;">PPAP</div>
                        <div style="font-size: 10px; color: #999; margin-top: 4px;">Upcoming Maintenance</div>
                    </div>
                    
                    <div class="floating-card">
                        <div style="font-size: 11px; font-weight: 600; color: #666;">Checklist</div>
                        <div style="font-size: 10px; color: #999; margin-top: 4px;">Quality Verification</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

     <!-- Marquee -->
    <div class="marquee-container">
        <div class="marquee-content">
            <!-- Repeated items for smooth loop -->
            <span class="marquee-item">റമദാൻ റിലീഫ്<span class="text-teal">•</span></span>
            <span class="marquee-item">പലിശ രഹിത വായ്പ <span class="text-teal">•</span></span>
            <span class="marquee-item">Action <span class="text-teal">•</span></span>
            <span class="marquee-item">Compassion <span class="text-teal">•</span></span>
            <span class="marquee-item">ഭക്ഷണ കിറ്റ് <span class="text-teal">•</span></span>
            <span class="marquee-item">Future <span class="text-teal">•</span></span>
            <!-- Duplicate -->
            <span class="marquee-item">Community <span class="text-teal">•</span></span>
            <span class="marquee-item">Integrity <span class="text-teal">•</span></span>
            <span class="marquee-item">Action <span class="text-teal">•</span></span>
            <span class="marquee-item">നിർധനരായ പെണ്മക്കളുടെ വിവാഹം <span class="text-teal">•</span></span>
            <span class="marquee-item">Sustainability <span class="text-teal">•</span></span>
            <span class="marquee-item">Future <span class="text-teal">•</span></span>
             <!-- Duplicate 2 for large screens -->
            <span class="marquee-item">Community <span class="text-teal">•</span></span>
            <span class="marquee-item">Integrity <span class="text-teal">•</span></span>
            <span class="marquee-item">ഭവന നിർമ്മാണം <span class="text-teal">•</span></span>
            <span class="marquee-item">Compassion <span class="text-teal">•</span></span>
            <span class="marquee-item">മെഡിക്കൽ സപ്പോർട്ട് <span class="text-teal">•</span></span>
            <span class="marquee-item">Future <span class="text-teal">•</span></span>
        </div>
    </div>

    <section class="hero-section7">
        <div class="orb7 orb1"></div>
        <div class="orb7 orb2"></div>
        <div class="orb7 orb3"></div>
        
        <div class="deco-circle large"></div>
        <div class="deco-circle medium"></div>

        <div class="container7">
            <div class="content-grid7">
                <div class="text-content7">
                    <div class="badge7">
                        സജീവ സമൂഹം
                    </div>

                    <h1>
                        <span class="gradient-text7">സ്നേഹ സല്ലാപം</span><br>
                        ഭവന സല്ലാപത്തിനു തുടക്കം കുറിച്ചു 
                    </h1>

                    <p class="description7">
                         സ്നേഹ സല്ലാപം ചാരിറ്റബിൾ ട്രസ്റ്റിന്റെ സ്വപ്ന പദ്ധതിയായ ഭവന സല്ലാപത്തിനു തുടക്കം 
കുറിക്കുന്ന വിവരം സന്തോഷ പൂർവ്വം അറിയിക്കട്ടെ.    

സമൂഹത്തിൽ തല ചായ്ക്കുവാൻ കിടപ്പാടം ഇല്ലാതെ പ്രയാസപ്പെടുന്ന നിർധനരും നിരാലംബരുമായ കുടുംബത്തിന് വീട് നിർമ്മിച്ച് നൽകുക എന്നതാണ് ഇതിന്റെ ലക്ഷ്യം.

കാരുണ്ണ്യത്തിന്റെ കരസ്പർശം നൽകുന്ന ആശ്വാസത്തിന്നായി കാത്തിരിക്കുന്നവർ നമ്മുടെ നാട്ടിൽ ഏറെയുണ്ട്. 

സ്നേഹ സല്ലാപം ട്രസ്റ്റിന്റെ ചിരകാല സ്വപ്ന പദ്ധതി വിജയിപ്പിക്കുന്നതിന് എല്ലാവരുടെയും സഹകരണവും സഹായവും പിന്തുണയും പ്രതീക്ഷിക്കുന്നു
                    </p>

                    <div class="feature-list7">
                        <div class="feature-item7">
                            <div class="feature-icon7">🤝</div>
                            <div class="feature-text7">സമൂഹ വികസന പദ്ധതികൾ</div>
                        </div>
                        <div class="feature-item7">
                            <div class="feature-icon7">💖</div>
                            <div class="feature-text7">സാമൂഹിക ക്ഷേമ പ്രവർത്തനങ്ങൾ</div>
                        </div>
                        <div class="feature-item7">
                            <div class="feature-icon7">🌟</div>
                            <div class="feature-text7">വിദ്യാഭ്യാസ സഹായ പരിപാടികൾ</div>
                        </div>
                    </div>

                    <div class="cta-group7">
                        <a href="#" class="primary-btn">
                            <span>നമ്മളുമായി ചേരൂ</span>
                            <span>→</span>
                        </a>
                        <a href="#" class="secondary-btn">
                            <span>കൂടുതലറിയുക</span>
                        </a>
                    </div>
                </div>

                <div class="visual-content7">
                    <div class="card-stack7">
                        <div class="floating-card7 card1">
                            <div class="card-icon">🎯</div>
                            <h3 class="card-title">നമ്മുടെ ലക്ഷ്യം</h3>
                            <p class="card-desc">സമൂഹത്തിലെ എല്ലാവരും ഐക്യത്തോടെ മുന്നേറുന്ന ഒരു നാളെ സൃഷ്ടിക്കുക</p>
                        </div>

                        <div class="floating-card7 card2">
                            <div class="card-number">25K+</div>
                            <h3 class="card-title">സഹായികൾ</h3>
                            <p class="card-desc">സ്നേഹസല്ലാപം കുടുംബത്തിൽ ചേർന്നിട്ടുള്ളവർ</p>
                        </div>

                        <div class="floating-card7 card3">
                            <div class="card-icon">✨</div>
                            <h3 class="card-title">ആഘോഷിക്കാം</h3>
                            <p class="card-desc">ഓരോ വിജയവും ഒരു പുതിയ തുടക്കമാണ്</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    

     <div class="cursor-dot"></div>
    <div class="cursor-outline"></div>

    

 
    <!-- <header id="home" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-pause="false">
        <div class="carousel-inner">
            <div class="carousel-item active">
              <img src="https://placehold.co/1920x1080/2c3e50/fff?text=Compassion" 
     style="max-width: 300px; height: auto;">
                <div class="carousel-overlay"></div>
                <div class="container hero-content text-center">
                    <div class="row justify-content-center">
                        <div class="col-lg-9">
                            <h1 class="display-2 fw-bold mb-4">Spreading Love,<br>Creating Hope</h1>
                            <p class="lead mb-5 opacity-75 fs-4">Snehasallapam connects generous hearts with those who need them most in Kerala and beyond.</p>
                            <div>
                                <a href="donate.php" class="btn btn-primary-custom btn-lg me-3">Start Giving</a>
                                <a href="#" class="btn btn-outline-light btn-lg rounded-pill px-4">Watch Video <i class="fas fa-play-circle ms-2"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="carousel-item">
                <div class="carousel-bg-img" style="background-image: url('https://placehold.co/27ae60/fff?text=');"></div>
                <div class="carousel-overlay"></div>
                <div class="container hero-content text-center">
                    <div class="row justify-content-center">
                        <div class="col-lg-9">
                            <h1 class="display-2 fw-bold mb-4">Education is the<br>Future</h1>
                            <p class="lead mb-5 opacity-75 fs-4">We provide books, uniforms, and scholarships to over 500 students annually.</p>
                            <a href="donate.php" class="btn btn-primary-custom btn-lg">Sponsor a Child</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="carousel-item">
               <div style="width: 300px; height: 150px; overflow: hidden;">
    <img src="https://placehold.co/1920x1080/2c3e50/fff?text=SnehaSallapam" 
         style="width: 100%; height: 100%; object-fit: cover;">
</div>
                <div class="carousel-overlay"></div>
                <div class="container hero-content text-center">
                    <div class="row justify-content-center">
                        <div class="col-lg-9">
                            <h1 class="display-2 fw-bold mb-4">Visit<br>US</h1>
                            <p class="lead mb-5 opacity-75 fs-4">At the New Cit lights</p>
                            <a href="donate.php" class="btn btn-primary-custom btn-lg">Dontate for a cause</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#home" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#home" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </header> -->

    <div class="container" style="margin-top: -80px; position: relative; z-index: 20;">
        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="0">
                <div class="bg-white p-4 rounded-4 shadow-sm d-flex align-items-center">
                    <div class="bg-light p-3 rounded-circle text-primary me-3">
                        <i class="fas fa-hand-holding-heart fa-2x"></i>
                    </div>
                    <div>
                        <h3 class="fw-bold mb-0">10k+</h3>
                        <small class="text-muted">Donors</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="bg-white p-4 rounded-4 shadow-sm d-flex align-items-center">
                    <div class="bg-light p-3 rounded-circle text-success me-3">
                        <i class="fas fa-users fa-2x"></i>
                    </div>
                    <div>
                        <h3 class="fw-bold mb-0">50+</h3>
                        <small class="text-muted">Communities Served</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="bg-white p-4 rounded-4 shadow-sm d-flex align-items-center">
                    <div class="bg-light p-3 rounded-circle text-warning me-3">
                        <i class="fas fa-smile-beam fa-2x"></i>
                    </div>
                    <div>
                        <h3 class="fw-bold mb-0">1M+</h3>
                        <small class="text-muted">Lives Impacted</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

     
   

    <div class="container mb-3"> 
        <h2 class="fw-bold"><i class="fas fa-undo me-2 text-primary"></i> SNEHASALLAPAM MEMBERS</h2>
    </div>
    
    <div class="marquee-container1 reverse-marquee">
        <div class="marquee-content1">
            <?php
            // 1. Fetch Members from Database
            $marq_query = "SELECT name FROM marquee_members ORDER BY id DESC";
            $marq_res = $conn->query($marq_query);
            
            // 2. Define Tag Colors to cycle through
            $tags = ['tech-tag', 'feature-tag', 'news-tag']; 
            $t_count = 0;

            if ($marq_res && $marq_res->num_rows > 0) {
                // Loop through members
                while ($member = $marq_res->fetch_assoc()) {
                    // Cycle colors
                    $current_tag = $tags[$t_count % count($tags)];
                    ?>
                    <div class="marquee-item1">
                        <span class="tag <?php echo $current_tag; ?>">
                            <?php echo htmlspecialchars($member['name']); ?>
                        </span>
                    </div>
                    <?php
                    $t_count++;
                }
                
                // OPTIONAL: Repeat the loop once more to make the marquee look full if you have few members
                if($marq_res->num_rows < 10) {
                    $marq_res->data_seek(0); // Reset pointer
                    while ($member = $marq_res->fetch_assoc()) {
                        $current_tag = $tags[$t_count % count($tags)];
                        echo '<div class="marquee-item1"><span class="tag '.$current_tag.'">'.htmlspecialchars($member['name']).'</span></div>';
                        $t_count++;
                    }
                }
            } else {
                // Fallback if database is empty
                echo '<div class="marquee-item1"><span class="tag tech-tag">Members List Updating...</span></div>';
            }
            ?>
        </div>
    </div>
</section>
    <div class="container">
        <!-- Contained Banner with Overlay -->
        <div class="contained-banner">
            <img src="images/sneha3.jpeg" alt="Contained Banner">
            <div class="banner-overlay">
                <h2>Our team</h2>
                <p>Discover breathtaking destinations around the globe</p>
            </div>
        </div>

        <!-- Split Banner -->
        <div class="split-banner">
            <div class="split-banner-item">
                <img src="images/sneha1.jpeg" alt="Split Banner 1">
                <div class="split-banner-overlay">
                    <div class="split-banner-content">
                        <h3>Mountain Adventures</h3>
                        <p>Conquer new heights</p>
                    </div>
                </div>
            </div>
            <div class="split-banner-item">
                <img src="images/sneha2.jpeg" alt="Split Banner 2">
                <div class="split-banner-overlay">
                    <div class="split-banner-content">
                        <h3>Beach Paradise</h3>
                        <p>Relax by the ocean</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

  <section class="masonry-section" id="activity-board">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-title">Gallery</span>
            <h2 class="fw-bold">Activity Pin Board</h2>
            <p class="text-muted">Highlights from our recent community activities</p>
        </div>

        <div class="filter-container" data-aos="fade-up" data-aos-delay="100">
            <div class="filter-buttons" id="filterButtons">
                <button class="filter-btn active" data-filter="all">All</button>
                <?php
                // Fetch unique categories
                $cat_sql = "SELECT DISTINCT category FROM pins WHERE category != '' ORDER BY category ASC";
                $cat_result = $conn->query($cat_sql);
                if ($cat_result && $cat_result->num_rows > 0) {
                    while($cat_row = $cat_result->fetch_assoc()) {
                        $cat_name = $cat_row['category'];
                        echo '<button class="filter-btn" data-filter="' . htmlspecialchars($cat_name) . '">' . 
                              htmlspecialchars(ucfirst($cat_name)) . 
                             '</button>';
                    }
                }
                ?>
            </div>
        </div>

            <div class="masonry-grid" id="masonryGrid">
                </div>

            <div class="loading-indicator" id="loadingIndicator">
                <div class="spinner"></div>
                <p class="text-muted mt-2 small">Loading more memories...</p>
            </div>
        </div>
    </section>

    <div class="lightbox-modal" id="lightboxModal">
        <button class="lightbox-close" id="closeLightbox">&times;</button>
        <div class="lightbox-nav">
            <button id="prevBtn"><i class="fas fa-chevron-left"></i></button>
            <button id="nextBtn"><i class="fas fa-chevron-right"></i></button>
        </div>
        <div class="lightbox-content">
            <img class="lightbox-img" id="lightboxImage" src="" alt="Activity Image">
            <div class="lightbox-info">
                <h4 id="lightboxTitle" class="fw-bold mb-2"></h4>
                <p id="lightboxDescription" class="text-muted small mb-2"></p>
                <div class="d-flex justify-content-center gap-3 text-secondary small">
                    <span id="lightboxAuthor"><i class="fas fa-user me-1"></i> <span></span></span>
                    <span id="lightboxCategory" class="badge bg-light text-dark border"></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Hero Section -->

        <div class="container">
            <div class="row">
                <div class="col-lg-10">
                    <h1 class="hero-title">
                        BUILDING <br>
                        <span class="text-teal">BRIDGES</span> <br>
                        NOT WALLS.
                    </h1>
                </div>
            </div>
       
                <div class="col-md-6 d-flex justify-content-md-end align-items-start gap-3 mt-4 mt-md-0">
                    <a href="#join" class="btn btn-lumina">
                        Get Involved <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                    <a href="#impact" class="btn btn-outline-lumina">Our Impact</a>
                </div>
            </div>
        </div>
        <!-- Decorative blur -->
        <div style="position: absolute; top: 20%; right: -10%; width: 500px; height: 500px; background: radial-gradient(circle, rgba(230,81,0,0.1) 0%, rgba(0,105,92,0.1) 100%); border-radius: 50%; filter: blur(80px); z-index: -1;"></div>



    

 <!-- Mission Grid
    <section id="mission" class="py-5 my-5">
        <div class="container">
            <div class="row mb-5">
                <div class="col-12">
                    <span class="text-teal fw-bold text-uppercase small tracking-wide">Our Pillars</span>
                    <h2 class="display-4 fw-bold mt-2">Holistic support for a thriving society.</h2>
                </div>
            </div>

            <div class="row g-4">
                <!-- Card 1 -->
                <!-- <div class="col-md-4">
                    <div class="impact-card">
                        <div class="card-icon-wrapper bg-warning bg-opacity-10 text-warning">
                            <i class="bi bi-heart-fill"></i>
                        </div>
                        <h3 class="h4 fw-bold mb-3">Food Security</h3>
                        <p class="text-muted mb-4">Operating 12 local pantries and a mobile kitchen ensuring no child goes to bed hungry in our district.</p>
                        <a href="#" class="text-dark fw-bold text-decoration-underline">Learn more</a>
                    </div>
                </div> -->
                <!-- Card 2 -->
                <!-- <div class="col-md-4">
                    <div class="impact-card bg-dark text-white border-0 transform-up">
                        <div class="card-icon-wrapper bg-secondary bg-opacity-25 text-white">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <h3 class="h4 fw-bold mb-3">Youth Education</h3>
                        <p class="text-light opacity-75 mb-4">After-school mentorship programs, coding bootcamps, and art workshops for over 500 teens annually.</p>
                        <a href="#" class="text-white fw-bold text-decoration-underline">Learn more</a>
                    </div>
                </div> -->
                <!-- Card 3 -->
                <!-- <div class="col-md-4">
                    <div class="impact-card">
                        <div class="card-icon-wrapper bg-success bg-opacity-10 text-success">
                            <i class="bi bi-tree-fill"></i>
                        </div>
                        <h3 class="h4 fw-bold mb-3">Urban Renewal</h3>
                        <p class="text-muted mb-4">Transforming vacant lots into community gardens and safe green spaces for mental well-being.</p>
                        <a href="#" class="text-dark fw-bold text-decoration-underline">Learn more</a>
                    </div>
                </div>
            </div>
        </div> -->
    <!-- </section> --> -->

    <section class="py-5 bg-light">
    <div class="container">
        <div class="row align-items-end mb-5">
            <div class="col-md-8" data-aos="fade-right">
                <span class="section-title">Join Us</span>
                <h2 class="fw-bold">Upcoming Events</h2>
            </div>
            <div class="col-md-4 text-md-end" data-aos="fade-left">
                <a href="#" class="btn btn-outline-secondary rounded-pill">View All Calendar</a>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-6" data-aos="fade-up">
                <div class="event-card d-flex h-100">
                    <div class="event-date">
                        <span class="day">15</span>
                        <span class="month">Aug</span>
                    </div>
                    <div class="p-4 flex-grow-1">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="badge bg-light text-dark border">Fundraiser</span>
                            <small class="text-muted"><i class="far fa-clock me-1"></i> 10:00 AM</small>
                        </div>
                        <h5 class="fw-bold">Onam Charity Feast</h5>
                        <p class="text-muted small mb-3">Join us for a grand Sadya distribution for the homeless in Kochi.</p>
                        <a href="#" class="text-primary fw-bold text-decoration-none small">Register Now <i class="fas fa-arrow-right ms-1"></i></a>
                    </div>
                </div>
            </div>

            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                <div class="event-card d-flex h-100">
                    <div class="event-date bg-dark"> <span class="day">02</span>
                        <span class="month">Sep</span>
                    </div>
                    <div class="p-4 flex-grow-1">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="badge bg-light text-dark border">Volunteer</span>
                            <small class="text-muted"><i class="far fa-clock me-1"></i> 07:00 AM</small>
                        </div>
                        <h5 class="fw-bold">Beach Clean-up Drive</h5>
                        <p class="text-muted small mb-3">Let's keep our coastline clean. Gloves and bags provided.</p>
                        <a href="#" class="text-secondary fw-bold text-decoration-none small">Join Team <i class="fas fa-arrow-right ms-1"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-light">
    <div class="container">
        <div class="row g-4">
            
            <?php
 // 1. Define an array of Bootstrap background colors to cycle through
            $colors = [ 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)', // Purple
                'linear-gradient(135deg, #271929ff 0%, #f5576c 100%)', // Pink
                'linear-gradient(135deg, #181f1aff 0%, #38f9d7 100%)', // Green
                'linear-gradient(135deg, #30cfd0 0%, #330867 100%)', // Teal
                'linear-gradient(135deg, #191d16ff 0%, #201619ff 100%)', // Pastel
                'linear-gradient(135deg, #ff9a56 0%, #ff6a88 100%)', // Coral]; 
        ];
            // 2. Initialize a counter
            $counter = 0;


            // 1. Fetch Upcoming Events (limited to 4, ordered by date)
            $events_query = "SELECT * FROM events WHERE event_date >= CURDATE() ORDER BY event_date ASC LIMIT 12";
            $events_result = $conn->query($events_query);

            if ($events_result && $events_result->num_rows > 0) {
                while($event = $events_result->fetch_assoc()):
                    $date = new DateTime($event['event_date']);

                   // Pick the color based on the counter (cycles through colors)
                    $bg_gradient = $colors[$counter % count($colors)];

                     // Random button text options
                    $button_texts = [
                        'Details <i class="fas fa-arrow-right ms-1"></i>',
                        'Register Now <i class="fas fa-user-plus ms-1"></i>',
                        'Join Team <i class="fas fa-users ms-1"></i>',
                        'Learn More <i class="fas fa-info-circle ms-1"></i>',
                        'Book Now <i class="fas fa-ticket-alt ms-1"></i>',
                        'Sign Up <i class="fas fa-pen ms-1"></i>'
                    ];
                    $random_button = $button_texts[array_rand($button_texts)];
            ?>
                <div class="col-lg-6" data-aos="fade-up">
                    <div class="event-card d-flex h-100">
                       <div class="event-date" style="background: <?php echo $bg_gradient; ?>;">
                            <span class="day"><?php echo $date->format('d'); ?></span>
                            <span class="month"><?php echo $date->format('M'); ?></span>
                        </div>
                        <div class="p-4 flex-grow-1">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="badge bg-light text-dark border">
                                    <?php echo htmlspecialchars($event['location']); ?>
                                </span>
                                <small class="text-muted">
                                    <i class="far fa-clock me-1"></i> 
                                    <?php echo $event['event_time'] ? date('h:i A', strtotime($event['event_time'])) : 'All Day'; ?>
                                </small>
                            </div>
                            <h5 class="fw-bold"><?php echo htmlspecialchars($event['title']); ?></h5>
                            <p class="text-muted small mb-3"><?php echo substr(htmlspecialchars($event['description']), 0, 80) . '...'; ?></p>
                            <a href="event-details.php?id=<?php echo $event['id']; ?>" class="text-primary fw-bold text-decoration-none small">
                                <?php echo $random_button; ?>
                            </a>
                        </div>
                    </div>
                </div>
            <?php 
             $counter++; // Increment counter
                endwhile;
            } else {
                echo '<p class="text-center py-5">No upcoming events are scheduled at this time.</p>';
            }
            ?>
        </div>
    </div>
</section>

<!-- <section class="py-5">
    <div class="container">
        
        <div class="row g-4">
            <?php
            // 1. Fetch Latest News
            $news_query = "SELECT * FROM news ORDER BY publish_date DESC LIMIT 9";
            $news_result = $conn->query($news_query);

            if ($news_result && $news_result->num_rows > 0) {
                while($news = $news_result->fetch_assoc()):
                    $date = new DateTime($news['publish_date']);
            ?>
                <div class="col-md-4" data-aos="fade-up">
                    <article class="card border-0 shadow-sm h-100">
                        <div class="position-relative">
                            <img src="<?php echo htmlspecialchars($news['image_url'] ?: 'https://placehold.co/600x400?text=News'); ?>" class="card-img-top rounded-top" alt="<?php echo htmlspecialchars($news['title']); ?>">
                            <span class="position-absolute bottom-0 start-0 bg-white px-3 py-1 m-3 rounded fw-bold shadow-sm small text-primary">
                                <?php echo $date->format('M d, Y'); ?>
                            </span>
                        </div>
                        <div class="card-body p-4">
                            <span class="badge bg-secondary text-white mb-2"><?php echo htmlspecialchars($news['category']); ?></span>
                            <h5 class="card-title fw-bold hover-primary cursor-pointer"><?php echo htmlspecialchars($news['title']); ?></h5>
                            <p class="card-text text-muted small"><?php echo substr(htmlspecialchars($news['content']), 0, 100) . '...'; ?></p>
                            <a href="#" class="btn btn-link text-decoration-none p-0 fw-bold mt-2">Read Story</a>
                        </div>
                    </article>
                </div>
            <?php 
                endwhile;
            } else {
                echo '<p class="text-center py-5">No news updates available.</p>';
            }
            ?>
        </div>
    </div>
</section> -->

<!-- <section class="py-5 position-relative">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-title">Leadership</span>
            <h2 class="fw-bold">Chain of Command</h2>
            <p class="text-muted">Meet the dedicated leaders guiding Snehasallapam</p>
        </div>

        <?php
        // 1. Fetch all members and map them into groups
        $members_query = "SELECT * FROM hierarchy ORDER BY parent_id ASC, id ASC";
        $members_result = $conn->query($members_query);
        $hierarchy_map = []; // Key: parent_id, Value: array of children members
        $top_level = [];     // Members with parent_id = NULL

        if ($members_result) {
            while ($member = $members_result->fetch_assoc()) {
                if ($member['parent_id'] === NULL || $member['parent_id'] == 0) {
                    $top_level[] = $member;
                } else {
                    // Cast to int to ensure correct map key comparison
                    $hierarchy_map[(int)$member['parent_id']][] = $member;
                }
            }
        }

        // --- TIER 1: The Absolute Head (President/Founder) ---
        if (!empty($top_level)) {
            // Assuming the first member in top_level is the absolute head
            $head = $top_level[0];
            $head_img = !empty($head['image_url']) ? htmlspecialchars($head['image_url']) : 'https://placehold.co/150x150?text=Head';
        ?>
            <div class="row justify-content-center position-relative hierarchy-connector pb-5">
                <div class="col-md-4 col-lg-3" data-aos="zoom-in">
                    <div class="org-chart-node">
                        <img src="<?php echo $head_img; ?>" class="org-img" alt="<?php echo htmlspecialchars($head['name']); ?>">
                        <h5 class="fw-bold mb-1"><?php echo htmlspecialchars($head['name']); ?></h5>
                        <p class="text-primary small fw-bold mb-0"><?php echo htmlspecialchars($head['role']); ?></p>
                        <small class="text-muted">Top Leadership</small>
                    </div>
                </div>
            </div>

            <?php 
            // Check if the Head has direct reports (Tier 2)
            $tier2_members = $hierarchy_map[$head['id']] ?? [];

            if (!empty($tier2_members)) {
            ?>
                <div class="row justify-content-center">
                    <div class="col-8 branch-connector d-none d-md-block"></div>
                </div>

                <div class="row justify-content-center pb-5">
                    <?php
                    $delay_start = 100;
                    foreach ($tier2_members as $tier2) {
                        $tier2_img = !empty($tier2['image_url']) ? htmlspecialchars($tier2['image_url']) : 'https://placehold.co/150x150?text=Director';
                        // Check if this Tier 2 member has direct reports (Tier 3)
                        $has_tier3 = isset($hierarchy_map[$tier2['id']]);
                    ?>
                        <div class="col-md-4 col-lg-3 mb-4 mb-md-0 <?php echo $has_tier3 ? 'hierarchy-connector' : ''; ?>" data-aos="fade-up" data-aos-delay="<?php echo $delay_start; ?>">
                            <div class="org-chart-node border-top-0 border-start border-4 border-primary">
                                <img src="<?php echo $tier2_img; ?>" class="org-img" alt="<?php echo htmlspecialchars($tier2['name']); ?>">
                                <h5 class="fw-bold mb-1"><?php echo htmlspecialchars($tier2['name']); ?></h5>
                                <p class="text-primary small fw-bold mb-0"><?php echo htmlspecialchars($tier2['role']); ?></p>
                                <small class="text-muted">Reports to President</small>
                            </div>
                        </div>
                    <?php
                        $delay_start += 100;
                    }
                    ?>
                </div>

                <div class="row g-4 justify-content-center pt-3">
                    <?php
                    $tier3_delay_start = $delay_start; // Continue the animation delay
                    foreach ($tier2_members as $tier2) {
                        $tier3_members = $hierarchy_map[$tier2['id']] ?? [];
                        
                        // Check if we need to display a horizontal connector above the Tier 3 members
                        if(!empty($tier3_members)) {
                            // Display the horizontal connector just for this group of subordinates
                            echo '<div class="col-12 text-center"><span class="badge bg-secondary mb-3">Reports to ' . htmlspecialchars($tier2['name']) . '</span></div>';
                        }
                        
                        foreach ($tier3_members as $tier3) {
                            $tier3_img = !empty($tier3['image_url']) ? htmlspecialchars($tier3['image_url']) : 'https://placehold.co/100x100?text=Staff';
                            
                            // Tier 3: Small Circular Photo Style
                    ?>
                            <div class="col-md-3 col-6" data-aos="fade-up" data-aos-delay="<?php echo $tier3_delay_start; ?>">
                                <div class="text-center">
                                    <img src="<?php echo $tier3_img; ?>" class="rounded-circle mb-2 shadow-sm" width="70" alt="<?php echo htmlspecialchars($tier3['name']); ?>">
                                    <h6 class="fw-bold mb-0"><?php echo htmlspecialchars($tier3['name']); ?></h6>
                                    <small class="text-muted"><?php echo htmlspecialchars($tier3['role']); ?></small>
                                </div>
                            </div>
                    <?php
                            $tier3_delay_start += 100;
                        }
                    }
                    ?>
                </div>

            <?php
            } // end if (!empty($tier2_members))
        } else {
            echo '<p class="text-center py-5">No organization structure defined yet. Please add members via the Admin Panel.</p>';
        }
        ?>
    </div>
</section> -->





  

   



<!-- <section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-5">
            <div data-aos="fade-right">
                <span class="section-title">Updates</span>
                <h2 class="fw-bold">Latest News</h2>
            </div>
        </div>

         <div class="row g-4">
            <?php
            // 1. Fetch Latest News
            $news_query = "SELECT * FROM news ORDER BY publish_date DESC LIMIT 9";
            $news_result = $conn->query($news_query);

            if ($news_result && $news_result->num_rows > 0) {
                while($news = $news_result->fetch_assoc()):
                    $date = new DateTime($news['publish_date']);
            ?>
                <div class="col-md-4" data-aos="fade-up">
                    <article class="card border-0 shadow-sm h-100">
                        <div class="position-relative">
                            <img src="<?php echo htmlspecialchars($news['image_url'] ?: 'https://placehold.co/600x400?text=News'); ?>" class="card-img-top rounded-top" alt="<?php echo htmlspecialchars($news['title']); ?>">
                            <span class="position-absolute bottom-0 start-0 bg-white px-3 py-1 m-3 rounded fw-bold shadow-sm small text-primary">
                                <?php echo $date->format('M d, Y'); ?>
                            </span>
                        </div>
                        <div class="card-body p-4">
                            <span class="badge bg-secondary text-white mb-2"><?php echo htmlspecialchars($news['category']); ?></span>
                            <h5 class="card-title fw-bold hover-primary cursor-pointer"><?php echo htmlspecialchars($news['title']); ?></h5>
                            <p class="card-text text-muted small"><?php echo substr(htmlspecialchars($news['content']), 0, 100) . '...'; ?></p>
                            <a href="#" class="btn btn-link text-decoration-none p-0 fw-bold mt-2">Read Story</a>
                        </div>
                    </article>
                </div>
            <?php 
                endwhile;
            } else {
                echo '<p class="text-center py-5">No news updates available.</p>';
            }
            ?>
        </div> -->

        <section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-5">
            <div data-aos="fade-right">
                <span class="section-title">Updates</span>
                <h2 class="fw-bold">Latest News</h2>
            </div>
        </div>

        <div class="row g-4">
            <?php
            // Fetch Latest News
            $news_query = "SELECT * FROM news ORDER BY publish_date DESC LIMIT 9";
            $news_result = $conn->query($news_query);

            if ($news_result && $news_result->num_rows > 0) {
                while($news = $news_result->fetch_assoc()):
                    $news_id = $news['id'];
                    $date = new DateTime($news['publish_date']);
                    
                    // Fetch Images
                    $img_query = "SELECT image_path FROM news_images WHERE news_id = $news_id ORDER BY is_primary DESC, id ASC";
                    $img_result = $conn->query($img_query);
                    $images = [];
                    while($img = $img_result->fetch_assoc()) {
                        $images[] = $img['image_path'];
                    }
                    if(empty($images)) $images[] = 'https://placehold.co/600x400?text=News';
                    
                    $carouselID = 'carouselNews' . $news_id;
            ?>
                <div class="col-md-4" data-aos="fade-up">
                    <article class="card border-0 shadow-sm h-100">
                        
                        <div class="news-carousel-container">
                            
                            <span class="news-date-badge badge bg-white text-primary px-3 py-2 rounded fw-bold">
                                <?php echo $date->format('M d'); ?>
                            </span>

                            <?php if(count($images) > 1): ?>
                                <div id="<?php echo $carouselID; ?>" class="carousel slide h-100" data-bs-ride="carousel">
                                    <div class="carousel-inner h-100">
                                        <?php foreach($images as $index => $img_path): ?>
                                            <div class="carousel-item h-100 <?php echo $index === 0 ? 'active' : ''; ?>">
                                                <img src="<?php echo htmlspecialchars($img_path); ?>" class="news-carousel-img" alt="News">
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                    <button class="carousel-control-prev" type="button" data-bs-target="#<?php echo $carouselID; ?>" data-bs-slide="prev">
                                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    </button>
                                    <button class="carousel-control-next" type="button" data-bs-target="#<?php echo $carouselID; ?>" data-bs-slide="next">
                                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    </button>
                                </div>
                            <?php else: ?>
                                <img src="<?php echo htmlspecialchars($images[0]); ?>" class="news-carousel-img" alt="News">
                            <?php endif; ?>
                        </div>
                        
                        <div class="card-body p-4 d-flex flex-column">
                            <div class="mb-2">
                                <span class="badge bg-light text-secondary border"><?php echo htmlspecialchars($news['category']); ?></span>
                            </div>
                            <h5 class="card-title fw-bold hover-primary cursor-pointer mb-3">
                                <a href="news-details.php?id=<?php echo $news_id; ?>" class="text-decoration-none text-dark">
                                    <?php echo htmlspecialchars($news['title']); ?>
                                </a>
                            </h5>
                            <p class="card-text text-muted small mb-4 flex-grow-1">
                                <?php echo substr(htmlspecialchars($news['content']), 0, 100) . '...'; ?>
                            </p>
                            <a href="news-details.php?id=<?php echo $news_id; ?>" class="btn btn-outline-primary btn-sm rounded-pill align-self-start fw-bold px-3">
                                Read Story <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </article>
                </div>
            <?php 
                endwhile;
            } else {
                echo '<div class="col-12 text-center py-5 text-muted">No news updates available.</div>';
            }
            ?>
        </div>
    </div>
</section>

        <!-- <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up">
                <article class="card border-0 shadow-sm h-100">
                    <div class="position-relative">
                        
                        <img src="https://placehold.co/600x400?text=Education" class="card-img-top rounded-top" alt="News">
                        <span class="position-absolute bottom-0 start-0 bg-white px-3 py-1 m-3 rounded fw-bold shadow-sm small text-primary">
                            Oct 25, 2025
                        </span>
                    </div>
                    <div class="card-body p-4">
                        <h5 class="card-title fw-bold hover-primary cursor-pointer">New Library Opened in Wayanad</h5>
                        <p class="card-text text-muted small">We successfully inaugurated a new community library with over 5,000 books for local students.</p>
                        <a href="#" class="btn btn-link text-decoration-none p-0 fw-bold mt-2">Read Story</a>
                    </div>
                </article>
            </div>

            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <article class="card border-0 shadow-sm h-100">
                    <div class="position-relative">
                        
                        <img src="https://placehold.co/600x400?text=Health" class="card-img-top rounded-top" alt="News">
                        <span class="position-absolute bottom-0 start-0 bg-white px-3 py-1 m-3 rounded fw-bold shadow-sm small text-primary">
                            Oct 20, 2025
                        </span>
                    </div>
                    <div class="card-body p-4">
                        <h5 class="card-title fw-bold hover-primary cursor-pointer">Medical Camp Success</h5>
                        <p class="card-text text-muted small">Over 300 patients received free checkups and medicines during our weekend health drive.</p>
                        <a href="#" class="btn btn-link text-decoration-none p-0 fw-bold mt-2">Read Story</a>
                    </div>
                </article>
            </div>

            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <article class="card border-0 shadow-sm h-100">
                    <div class="position-relative">
                        
                        <img src="https://placehold.co/600x400?text=Award" class="card-img-top rounded-top" alt="News">
                        <span class="position-absolute bottom-0 start-0 bg-white px-3 py-1 m-3 rounded fw-bold shadow-sm small text-primary">
                            Sep 15, 2025
                        </span>
                    </div>
                    <div class="card-body p-4">
                        <h5 class="card-title fw-bold hover-primary cursor-pointer">Best NGO Award 2025</h5>
                        <p class="card-text text-muted small">Snehasallapam was honored with the State Award for excellence in social service.</p>
                        <a href="#" class="btn btn-link text-decoration-none p-0 fw-bold mt-2">Read Story</a>
                    </div>
                </article>
            </div>
        </div>
    </div>
</section> -->



<section>
    <div class="admin-access-container">
        <div class="admin-icon">
            <i class="fas fa-user-shield"></i>
        </div>
        
        <h1 class="admin-title">Admin Area Access</h1>
        
        <p class="admin-description">
            Access the administrative dashboard to manage users, content, settings, and view analytics for your application.
        </p>
        
        <button class="admin-access-btn" onclick="goToAdminArea()">
            <i class="fas fa-arrow-right"></i>
            Enter Admin Area
        </button>
        
        <div class="admin-features">
            <div class="feature">
                <i class="fas fa-users-cog"></i>
                <p>User Management</p>
            </div>
            <div class="feature">
                <i class="fas fa-chart-bar"></i>
                <p>Analytics</p>
            </div>
            <div class="feature">
                <i class="fas fa-cogs"></i>
                <p>Settings</p>
            </div>
        </div>
        
        <div class="admin-note">
            <i class="fas fa-info-circle"></i>
            <strong>Note:</strong> Administrative access is restricted to authorized personnel only.
        </div>
    </div>
</section>
    

    <script>
        function goToAdminArea() {
            // Replace with the actual URL of your admin area
            window.location.href = "/admin/login.php";
            
            // If using a SPA framework, you might use:
            // router.push('/admin');
            // history.pushState(null, null, '/admin');
        }
    </script>

    <script>
       

        // Auto-scroll animation on load
        let scrolled = false;
        setTimeout(() => {
            if (!scrolled) {
                wrapper.scrollTo({
                    left: 300,
                    behavior: 'smooth'
                });
                setTimeout(() => {
                    wrapper.scrollTo({
                        left: 0,
                        behavior: 'smooth'
                    });
                }, 1500);
            }
        }, 2000);

        wrapper.addEventListener('scroll', () => {
            scrolled = true;
        });
    </script>

    <!-- <section id="testimonials" class="py-5 bg-light">
        <div class="container py-5">
            <div class="text-center mb-5">
                <span class="section-title">Testimonials</span>
                <h2 class="fw-bold">Voices of the Community</h2>
            </div>
            <div id="testimonialCarousel" class="carousel slide text-center" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <div class="row justify-content-center">
                            <div class="col-md-8">
                                <div class="testimonial-box">
                                    <i class="fas fa-quote-left"></i>
                                    <p class="lead fst-italic text-muted mb-4">"Snehasallapam helped me complete my education when I had lost all hope. Today I am an engineer, and I owe it all to them."</p>
                                    <img src="https://placehold.co/80x80?text=User" class="rounded-circle shadow-sm mb-3" alt="User">
                                    <h5 class="fw-bold mb-0">Arjun Nair</h5>
                                    <small class="text-primary">Beneficiary</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="row justify-content-center">
                            <div class="col-md-8">
                                <div class="testimonial-box">
                                    <i class="fas fa-quote-left"></i>
                                    <p class="lead fst-italic text-muted mb-4">"Transparency is what I love about this organization. I know exactly where my donation goes."</p>
                                    <img src="https://placehold.co/80x80?text=User" class="rounded-circle shadow-sm mb-3" alt="User">
                                    <h5 class="fw-bold mb-0">Fatima S.</h5>
                                    <small class="text-primary">Regular Donor</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mt-4">
                    <button class="btn btn-light rounded-circle shadow-sm me-2" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="prev"><i class="fas fa-chevron-left"></i></button>
                    <button class="btn btn-light rounded-circle shadow-sm" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="next"><i class="fas fa-chevron-right"></i></button>
                </div>
            </div>
        </div>
    </section> -->
    <!-- Floating Action Buttons HTML -->
<div class="floating-buttons">
    <a href="https://wa.me/918086401212" class="float-btn whatsapp-btn" title="WhatsApp">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
        </svg>
    </a>
    
    <button class="float-btn enquiry-btn" title="Enquire Now">
        <span class="enquiry-text"><a href="donate.php">Donate Now</a></span>
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
        </svg>
    </button>
</div>



    <footer class="bg-dark text-white pt-5 pb-4" style="border-top: 5px solid var(--primary);">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <h3 class="fw-bold text-white mb-3">Snehasallapam</h3>
                    <p class="text-white-50">Dedicated to serving the underprivileged in God's Own Country since 2010.</p>
                    <div class="d-flex gap-3 mt-4">
                        <a href="#" class="text-white"><i class="fab fa-facebook fa-lg"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-instagram fa-lg"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-twitter fa-lg"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 mb-4">
                    <h5 class="fw-bold mb-3 text-white">Quick Links</h5>
                    <ul class="list-unstyled text-white-50">
                        <li><a href="#" class="text-decoration-none text-white-50 hover-white">Home</a></li>
                        <li><a href="#" class="text-decoration-none text-white-50 hover-white">Our Story</a></li>
                        <li><a href="#" class="text-decoration-none text-white-50 hover-white">Campaigns</a></li>
                        <li><a href="#" class="text-decoration-none text-white-50 hover-white">Contact</a></li>
                    </ul>
                </div>
                <div class="col-lg-6 mb-4">
                    <h5 class="fw-bold mb-3 text-white">Newsletter</h5>
                    <p class="text-white-50">Get updates on our latest charity drives.</p>
                    <div class="input-group mb-3">
                        <input type="text" class="form-control border-0 py-3" placeholder="Your email address">
                        <button class="btn btn-primary-custom rounded-0 rounded-end px-4" type="button">Subscribe</button>
                    </div>
                </div>
            </div>
            <div class="border-top border-secondary pt-3 text-center text-white-50 small">
                &copy; 2025 Snehasallapam. All rights reserved. Developed by <a href="https://www.intertechard.com">Intertech ARD Systems</a>.
            </div>
        </div>
    </footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/vanilla-tilt/1.7.0/vanilla-tilt.min.js"></script>
        
        <script>
/* --- MASONRY GALLERY LOGIC --- */
document.addEventListener('DOMContentLoaded', () => {
    
    // 1. Data Loading from PHP
    const itemData = <?php
        $sql = "SELECT * FROM pins ORDER BY id DESC";
        $result = $conn->query($sql);
        $items = [];
        if ($result) {
            while($row = $result->fetch_assoc()) {
                $items[] = [
                    'id' => $row['id'],
                    'title' => $row['title'],
                    'description' => $row['description'],
                    'category' => $row['category'],
                    'author' => $row['author'],
                    'img' => $row['image_path']
                ];
            }
        }
        echo json_encode($items);
    ?>;

    // Variables
    let currentPage = 1;
    const itemsPerPage = 8; // Increased slightly for wider screens
    let currentFilter = 'all';
    let isLoading = false;
    let allItems = [...itemData];
    let lightboxIndex = 0;
    let filteredItems = [];

    // DOM Elements
    const masonryGrid = document.getElementById('masonryGrid');
    const loadingIndicator = document.getElementById('loadingIndicator');
    const filterButtons = document.querySelectorAll('.filter-btn');
    const lightboxModal = document.getElementById('lightboxModal');
    
    // Init function
    function initMasonry() {
        if(!masonryGrid) return; // Guard clause if section missing
        renderItems();
        setupEvents();
    }

    function renderItems() {
        if (currentPage === 1) masonryGrid.innerHTML = '';
        
        filteredItems = currentFilter === 'all' 
            ? allItems 
            : allItems.filter(item => item.category === currentFilter);
        
        const startIndex = (currentPage - 1) * itemsPerPage;
        const endIndex = startIndex + itemsPerPage;
        const itemsToShow = filteredItems.slice(startIndex, endIndex);
        
        itemsToShow.forEach((item, index) => {
            const el = createItem(item);
            masonryGrid.appendChild(el);
            // Stagger animation
            setTimeout(() => el.classList.add('visible'), index * 100);
        });
        
        loadingIndicator.classList.remove('active');
        isLoading = false;
    }

    function createItem(item) {
        const div = document.createElement('div');
        div.className = 'masonry-item';
        div.innerHTML = `
            <img src="${item.img}" alt="${item.title}" loading="lazy">
            <div class="item-content">
                <div class="item-title">${item.title}</div>
                <div class="item-description">${item.description ? item.description.substring(0, 60) + '...' : ''}</div>
                <div class="item-footer">
                    <span>${item.author}</span>
                    <span class="item-category">${item.category}</span>
                </div>
            </div>
        `;
        div.onclick = () => openLightbox(item.id);
        return div;
    }

    function setupEvents() {
        // Filters
        filterButtons.forEach(btn => {
            btn.onclick = () => {
                filterButtons.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                currentFilter = btn.dataset.filter;
                currentPage = 1;
                renderItems();
            };
        });

        // Infinite Scroll
        window.addEventListener('scroll', () => {
            if ((window.innerHeight + window.scrollY) >= document.body.offsetHeight - 500 && !isLoading) {
                const total = currentFilter === 'all' ? allItems.length : filteredItems.length;
                if (currentPage * itemsPerPage < total) {
                    isLoading = true;
                    loadingIndicator.classList.add('active');
                    setTimeout(() => { currentPage++; renderItems(); }, 600);
                }
            }
        });

        // Lightbox
        const closeBtn = document.getElementById('closeLightbox');
        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');

        if(closeBtn) closeBtn.onclick = closeLightbox;
        if(prevBtn) prevBtn.onclick = () => navigateLightbox(-1);
        if(nextBtn) nextBtn.onclick = () => navigateLightbox(1);
        
        // Close on background click
        lightboxModal.onclick = (e) => {
            if (e.target === lightboxModal) closeLightbox();
        };
    }

    function openLightbox(id) {
        // Recalculate filtered items to ensure navigation works within current filter
        const currentContextItems = currentFilter === 'all' 
            ? allItems 
            : allItems.filter(item => item.category === currentFilter);

        lightboxIndex = currentContextItems.findIndex(i => i.id === id);
        if (lightboxIndex > -1) {
            updateLightbox(currentContextItems[lightboxIndex]);
            lightboxModal.classList.add('active');
            document.body.style.overflow = 'hidden'; // Prevent background scroll
        }
    }

    function updateLightbox(item) {
        document.getElementById('lightboxImage').src = item.img;
        document.getElementById('lightboxTitle').textContent = item.title;
        document.getElementById('lightboxDescription').textContent = item.description;
        document.getElementById('lightboxAuthor').querySelector('span').textContent = item.author;
        document.getElementById('lightboxCategory').textContent = item.category;
    }

    function closeLightbox() {
        lightboxModal.classList.remove('active');
        document.body.style.overflow = '';
    }

    function navigateLightbox(dir) {
        const currentContextItems = currentFilter === 'all' 
            ? allItems 
            : allItems.filter(item => item.category === currentFilter);
            
        lightboxIndex = (lightboxIndex + dir + currentContextItems.length) % currentContextItems.length;
        updateLightbox(currentContextItems[lightboxIndex]);
    }

    // Run
    initMasonry();
});
</script>
        
        <script>
        // Carousel functionality
        let currentSlide = 0;
        const slides = document.querySelectorAll('.carousel-slide1');
        const slidesContainer = document.getElementById('carouselSlides1');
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
    <script>
        // 1. Init AOS Animation
        AOS.init({ duration: 1000, once: true });

        // 2. Custom Cursor Logic
        const cursorDot = document.querySelector('.cursor-dot');
        const cursorOutline = document.querySelector('.cursor-outline');

        window.addEventListener('mousemove', (e) => {
            const posX = e.clientX;
            const posY = e.clientY;

            // Dot follows immediately
            cursorDot.style.left = `${posX}px`;
            cursorDot.style.top = `${posY}px`;

            // Outline follows with slight delay (animation via CSS)
            cursorOutline.animate({
                left: `${posX}px`,
                top: `${posY}px`
            }, { duration: 500, fill: "forwards" });
        });

        // Add hover effect to cursor when over links/buttons
        const interactiveElements = document.querySelectorAll('a, button, .cause-card');
        interactiveElements.forEach(el => {
            el.addEventListener('mouseenter', () => document.body.classList.add('hovering'));
            el.addEventListener('mouseleave', () => document.body.classList.remove('hovering'));
        });

     
 

</script>
    


    
</body>
</html>