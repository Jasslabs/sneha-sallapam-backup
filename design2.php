<!DOCTYPE html>
<html lang="ml">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>സ്നേഹസല്ലാപം - സഹായ കേന്ദ്രം</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Noto Sans Malayalam', 'Manjari', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: #f8fafc;
            overflow-x: hidden;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Hero Banner */
        .hero-banner {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 100px 20px;
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .hero-banner::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 500px;
            height: 500px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }

        .hero-banner::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -10%;
            width: 400px;
            height: 400px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-badge {
            display: inline-block;
            background: rgba(255, 255, 255, 0.2);
            padding: 8px 20px;
            border-radius: 50px;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 20px;
            backdrop-filter: blur(10px);
        }

        .hero-title {
            font-size: 56px;
            font-weight: 800;
            margin-bottom: 20px;
            line-height: 1.2;
        }

        .hero-description {
            font-size: 20px;
            opacity: 0.95;
            max-width: 800px;
            margin: 0 auto 40px;
            line-height: 1.7;
        }

        /* Statistics Section */
        .stats-section {
            background: white;
            padding: 80px 20px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-top: 50px;
        }

        .stat-card {
            text-align: center;
            padding: 40px 20px;
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            border-radius: 20px;
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        .stat-number {
            font-size: 48px;
            font-weight: 800;
            color: #2563eb;
            margin-bottom: 10px;
        }

        .stat-label {
            font-size: 16px;
            color: #64748b;
            font-weight: 600;
        }

        /* Tab Buttons */
        .tabs-section {
            background: linear-gradient(180deg, #e0f2fe 0%, #f0f9ff 100%);
            padding: 80px 20px;
        }

        .section-header {
            text-align: center;
            margin-bottom: 60px;
        }

        .section-badge {
            display: inline-block;
            background: #6366f1;
            color: white;
            padding: 8px 20px;
            border-radius: 50px;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .section-title {
            font-size: 42px;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 15px;
        }

        .section-subtitle {
            font-size: 18px;
            color: #64748b;
            max-width: 700px;
            margin: 0 auto;
        }

        .tab-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
            margin-bottom: 60px;
        }

        .tab-btn {
            padding: 14px 32px;
            border: 2px solid #2563eb;
            background: white;
            color: #2563eb;
            border-radius: 50px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: inherit;
        }

        .tab-btn:hover {
            background: #eff6ff;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2);
        }

        .tab-btn.active {
            background: #2563eb;
            color: white;
            box-shadow: 0 4px 15px rgba(37, 99, 235, 0.4);
        }

        /* Content Section */
        .content-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            align-items: start;
        }

        .left-content {
            background: white;
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        }

        .content-title {
            font-size: 32px;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 25px;
        }

        .content-description {
            font-size: 16px;
            color: #64748b;
            line-height: 1.8;
            margin-bottom: 35px;
        }

        .features-list {
            display: flex;
            flex-direction: column;
            gap: 25px;
        }

        .feature-item {
            display: flex;
            gap: 20px;
            align-items: flex-start;
        }

        .feature-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
        }

        .feature-icon svg {
            width: 24px;
            height: 24px;
            color: white;
        }

        .feature-content h3 {
            font-size: 18px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 8px;
        }

        .feature-content p {
            font-size: 15px;
            color: #64748b;
            line-height: 1.6;
        }

        /* Testimonial Card */
        .testimonial-card {
            background: linear-gradient(135deg, #8b5cf6 0%, #6366f1 100%);
            border-radius: 24px;
            padding: 40px;
            color: white;
            box-shadow: 0 20px 60px rgba(99, 102, 241, 0.3);
            position: relative;
            overflow: hidden;
            min-height: 500px;
            display: flex;
            flex-direction: column;
        }

        .testimonial-card::before {
            content: '"';
            position: absolute;
            top: -20px;
            left: 30px;
            font-size: 150px;
            opacity: 0.1;
            font-family: Georgia, serif;
        }

        .testimonial-content {
            position: relative;
            z-index: 2;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .testimonial-text {
            font-size: 20px;
            line-height: 1.7;
            margin-bottom: auto;
            padding-bottom: 30px;
        }

        .testimonial-footer {
            display: flex;
            align-items: center;
            gap: 20px;
            padding-top: 30px;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
        }

        .testimonial-image {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
        }

        .author-name {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .author-role {
            font-size: 16px;
            opacity: 0.9;
            margin-bottom: 8px;
        }

        .author-org {
            font-size: 14px;
            opacity: 0.8;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: grid;
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .decorative-blob {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            pointer-events: none;
        }

        .blob-1 {
            width: 200px;
            height: 200px;
            top: -50px;
            right: -50px;
        }

        .blob-2 {
            width: 150px;
            height: 150px;
            bottom: -30px;
            left: -30px;
        }

        /* Services Grid */
        .services-section {
            background: white;
            padding: 80px 20px;
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 50px;
        }

        .service-card {
            background: white;
            border-radius: 20px;
            padding: 35px;
            border: 2px solid #e2e8f0;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .service-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, #6366f1, #8b5cf6);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }

        .service-card:hover {
            border-color: #6366f1;
            box-shadow: 0 20px 40px rgba(99, 102, 241, 0.15);
            transform: translateY(-5px);
        }

        .service-card:hover::before {
            transform: scaleX(1);
        }

        .service-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }

        .service-icon svg {
            width: 30px;
            height: 30px;
            color: white;
        }

        .service-card h3 {
            font-size: 22px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 15px;
        }

        .service-card p {
            color: #64748b;
            line-height: 1.7;
            margin-bottom: 20px;
        }

        .service-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #6366f1;
            font-weight: 600;
            text-decoration: none;
            transition: gap 0.3s ease;
        }

        .service-link:hover {
            gap: 12px;
        }

        /* Team Section */
        .team-section {
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            padding: 80px 20px;
        }

        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            margin-top: 50px;
        }

        .team-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }

        .team-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.15);
        }

        .team-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            margin: 0 auto 20px;
            border: 4px solid #e0f2fe;
            object-fit: cover;
        }

        .team-name {
            font-size: 20px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 8px;
        }

        .team-role {
            font-size: 15px;
            color: #6366f1;
            font-weight: 600;
            margin-bottom: 15px;
        }

        .team-bio {
            font-size: 14px;
            color: #64748b;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .social-links {
            display: flex;
            gap: 10px;
            justify-content: center;
        }

        .social-link {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #64748b;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .social-link:hover {
            background: #6366f1;
            color: white;
            transform: translateY(-2px);
        }

        /* Timeline Section */
        .timeline-section {
            background: white;
            padding: 80px 20px;
        }

        .timeline {
            max-width: 900px;
            margin: 50px auto 0;
            position: relative;
        }

        .timeline::before {
            content: '';
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            width: 2px;
            height: 100%;
            background: #e2e8f0;
        }

        .timeline-item {
            display: flex;
            gap: 30px;
            margin-bottom: 50px;
            position: relative;
        }

        .timeline-item:nth-child(even) {
            flex-direction: row-reverse;
        }

        .timeline-content {
            flex: 1;
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            border: 2px solid #e2e8f0;
        }

        .timeline-item:nth-child(even) .timeline-content {
            text-align: right;
        }

        .timeline-dot {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            width: 20px;
            height: 20px;
            background: #6366f1;
            border-radius: 50%;
            border: 4px solid white;
            box-shadow: 0 0 0 4px #e0f2fe;
        }

        .timeline-year {
            font-size: 14px;
            font-weight: 700;
            color: #6366f1;
            margin-bottom: 10px;
        }

        .timeline-content h4 {
            font-size: 20px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 10px;
        }

        .timeline-content p {
            color: #64748b;
            line-height: 1.6;
        }

        /* FAQ Section */
        .faq-section {
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            padding: 80px 20px;
        }

        .faq-container {
            max-width: 900px;
            margin: 50px auto 0;
        }

        .faq-item {
            background: white;
            border-radius: 15px;
            margin-bottom: 20px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        .faq-question {
            padding: 25px;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: 700;
            color: #0f172a;
            font-size: 18px;
            transition: all 0.3s ease;
        }

        .faq-question:hover {
            background: #f8fafc;
        }

        .faq-icon {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: #6366f1;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.3s ease;
        }

        .faq-item.active .faq-icon {
            transform: rotate(180deg);
        }

        .faq-answer {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
        }

        .faq-item.active .faq-answer {
            max-height: 500px;
        }

        .faq-answer-content {
            padding: 0 25px 25px 25px;
            color: #64748b;
            line-height: 1.8;
        }

        /* Contact Section */
        .contact-section {
            background: white;
            padding: 80px 20px;
        }

        .contact-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            margin-top: 50px;
            align-items: center;
        }

        .contact-info {
            display: flex;
            flex-direction: column;
            gap: 25px;
        }

        .contact-item {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 20px;
            background: #f8fafc;
            border-radius: 15px;
            transition: all 0.3s ease;
        }

        .contact-item:hover {
            background: #eff6ff;
            transform: translateX(10px);
        }

        .contact-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .contact-icon svg {
            width: 24px;
            height: 24px;
            color: white;
        }

        .contact-details h4 {
            font-size: 16px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 5px;
        }

        .contact-details p {
            color: #64748b;
            font-size: 15px;
        }

        .contact-form {
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            padding: 40px;
            border-radius: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            color: #0f172a;
            margin-bottom: 8px;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 14px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-family: inherit;
            font-size: 15px;
            transition: all 0.3s ease;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #6366f1;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 120px;
        }

        .submit-btn {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(99, 102, 241, 0.3);
        }

        /* CTA Section */
        .cta-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 80px 20px;
            text-align: center;
            color: white;
        }

        .cta-title {
            font-size: 42px;
            font-weight: 800;
            margin-bottom: 20px;
        }

        .cta-description {
            font-size: 18px;
            opacity: 0.95;
            margin-bottom: 40px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .cta-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .cta-btn {
            padding: 16px 40px;
            border-radius: 50px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .cta-btn-primary {
            background: white;
            color: #6366f1;
        }

        .cta-btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(255, 255, 255, 0.3);
        }

        .cta-btn-secondary {
            background: transparent;
            color: white;
            border: 2px solid white;
        }

        .cta-btn-secondary:hover {
            background: white;
            color: #6366f1;
        }

        /* Footer */
        .footer {
            background: #0f172a;
            color: white;
            padding: 60px 20px 30px;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
        }

        .footer-column h3 {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 12px;
        }

        .footer-links a {
            color: #94a3b8;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-links a:hover {
            color: white;
        }

        .footer-bottom {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: #94a3b8;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .content-section,
            .contact-grid {
                grid-template-columns: 1fr;
            }

            .hero-title,
            .section-title,
            .cta-title {
                font-size: 36px;
            }

            .timeline::before {
                left: 0;
            }

            .timeline-item,
            .timeline-item:nth-child(even) {
                flex-direction: column;
            }

            .timeline-dot {
                left: 0;
                transform: translateX(-50%);
            }

            .timeline-item:nth-child(even) .timeline-content {
                text-align: left;
            }
        }

        @media (max-width: 768px) {
            body {
                font-size: 14px;
            }

            .hero-banner {
                padding: 60px 20px;
            }

            .hero-title {
                font-size: 32px;
            }

            .hero-description {
                font-size: 16px;
            }

            .stats-section,
            .tabs-section,
            .services-section,
            .team-section,
            .timeline-section,
            .faq-section,
            .contact-section,
            .cta-section {
                padding: 60px 15px;
            }

            .section-title {
                font-size: 28px;
            }

            .left-content,
            .testimonial-card,
            .contact-form {
                padding: 25px;
            }

            .content-title {
                font-size: 24px;
            }

            .testimonial-text {
                font-size: 16px;
            }

            .tab-buttons {
                flex-direction: column;
                max-width: 400px;
                margin-left: auto;
                margin-right: auto;
            }

            .tab-btn {
                width: 100%;
            }

            .testimonial-footer {
                flex-direction: column;
                text-align: center;
            }

            .testimonial-image {
                width: 100px;
                height: 100px;
            }

            .cta-buttons {
                flex-direction: column;
                align-items: center;
            }

            .cta-btn {
                width: 100%;
                max-width: 300px;
            }
        }
    </style>
</head>
<body>
    <!-- Hero Banner -->
    <div class="hero-banner">
        <div class="hero-content container">
            <div class="hero-badge">✨ സമൂഹ സേവനത്തിൽ മുൻനിര</div>
            <h1 class="hero-title">സമയബന്ധിതവും ബജറ്റിനുള്ളിലും<br>കുറഞ്ഞ റിസ്കോടെയും സേവനങ്ങൾ</h1>
            <p class="hero-description">
                സ്നേഹസല്ലാപം സമൂഹത്തിലെ ആവശ്യക്കാരെ സഹായിക്കാൻ സമർപ്പിതരായ നേതാക്കൾക്ക് ആവശ്യമായ സുതാര്യതയും കാര്യക്ഷമതയും നൽകുന്നു
            </p>
        </div>
    </div>

    <!-- Statistics Section -->
    <div class="stats-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">ഞങ്ങളുടെ സ്വാധീനം</h2>
                <p class="section-subtitle">സംഖ്യകളിലൂടെ ഞങ്ങളുടെ യാത്ര</p>
            </div>
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number">10,000+</div>
                    <div class="stat-label">സഹായിച്ച കുടുംബങ്ങൾ</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">500+</div>
                    <div class="stat-label">സന്നദ്ധ സേവകർ</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">₹50L+</div>
                    <div class="stat-label">വിതരണം ചെയ