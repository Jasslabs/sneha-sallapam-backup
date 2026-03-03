<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hero Section</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
        }

        .hero-section {
            background: linear-gradient(135deg, #e8f4f8 0%, #f0f8ff 100%);
            min-height: 100vh;
            padding: 80px 40px;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            width: 100%;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }

        .hero-content {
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
            .container {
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
    </style>
</head>
<body>
    <section class="hero-section">
        <div class="container">
            <div class="hero-content">
                <div class="badge">
                    BUILT FOR FDA & ISO-COMPLIANT COMPANIES
                </div>
                
                <h1>
                    How effective product development, operations, and quality teams
                    <span class="highlight">drive accountability</span>
                </h1>

                <form class="email-form" onsubmit="event.preventDefault();">
                    <input type="email" class="email-input" placeholder="Email" required>
                    <button type="submit" class="cta-button">Book a Demo</button>
                </form>

                <div class="reviews">
                    <div class="review-card">
                        <div class="review-logo">Capterra</div>
                        <div class="stars">
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                        </div>
                        <div class="rating">4.7/5</div>
                    </div>

                    <div class="review-card">
                        <div class="review-logo">Software Advice</div>
                        <div class="stars">
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                        </div>
                        <div class="rating">4.9/5</div>
                    </div>

                    <div class="review-card">
                        <div class="review-logo">G2</div>
                        <div class="stars">
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                        </div>
                        <div class="rating">5/5</div>
                    </div>

                    <div class="review-card">
                        <div class="review-logo">Gartner</div>
                        <div class="stars">
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                            <span class="star">★</span>
                        </div>
                        <div class="rating">4.8/5</div>
                    </div>
                </div>
            </div>

            <div class="hero-visual">
                <div class="dashboard-mockup">
                    <div class="mockup-grid">
                        <div class="mockup-card">
                            <div>Average Training TAT</div>
                            <div style="font-size: 24px; font-weight: bold;">4.3 Days</div>
                            <div>↓ 5%</div>
                        </div>
                        
                        <div class="mockup-card green large">
                            <div style="font-weight: bold; font-size: 18px;">DMS</div>
                            <div style="margin-top: 20px;">Connected Systems</div>
                        </div>

                        <div class="mockup-card yellow">
                            <div>Status</div>
                            <div style="margin-top: auto;">
                                <div style="background: rgba(255,255,255,0.3); padding: 8px; border-radius: 8px; margin-top: 10px;">Approved</div>
                            </div>
                        </div>

                        <div class="mockup-card">
                            <div>Non-Conformances</div>
                            <div style="font-size: 20px; font-weight: bold; margin-top: auto;">Closure TAT</div>
                        </div>

                        <div class="mockup-card yellow large">
                            <div>John Doe</div>
                            <div style="font-size: 12px; opacity: 0.9;">Quality Manager</div>
                            <div style="margin-top: 15px; font-size: 11px;">User ID: 8</div>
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
</body>
</html>