<!DOCTYPE html>
<html lang="ml">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>സ്നേഹ സല്ലാപം</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Noto+Sans+Malayalam:wght@400;600;700;800&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Noto Sans Malayalam', sans-serif;
            background: #fefefe;
            min-height: 100vh;
            overflow-x: hidden;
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
    </style>
</head>
<body>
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
                        കരുതലിന്റെ കൂട്ടായ്മ
                    </h1>

                    <p class="description7">
                        ഒരു സമൂഹത്തിന്റെ ശക്തി അതിലെ അംഗങ്ങളുടെ ഐക്യത്തിലാണ്. സ്നേഹ സല്ലാപം സമൂഹസേവനത്തിലൂടെയും പരസ്പര സഹായത്തിലൂടെയും മനുഷ്യത്വത്തിന്റെ പുതിയ മാനങ്ങൾ സൃഷ്ടിക്കുന്നു.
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
</body>
</html>