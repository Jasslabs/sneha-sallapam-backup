<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modern Events Page</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-color: #4361ee;
            --secondary-color: #3a0ca3;
            --accent-color: #4cc9f0;
            --light-color: #f8f9fa;
            --dark-color: #212529;
        }

           /* Hero Section */
        .hero-section {
            text-align: center;
            margin-bottom: 60px;
        }

        .hero-title {
            font-size: 48px;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 20px;
            line-height: 1.2;
        }

        .hero-description {
            font-size: 18px;
            color: #475569;
            max-width: 800px;
            margin: 0 auto 40px;
            line-height: 1.7;
        }

        /* Tab Buttons */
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

        /* Left Content */
        .left-content {
            background: white;
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        }

        .section-title {
            font-size: 32px;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 25px;
        }

        .section-description {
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

        /* Right Content - Testimonial */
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

        .testimonial-author {
            flex: 1;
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

        /* Tab Content */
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

        /* Decorative Elements */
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

        /* Responsive */
        @media (max-width: 1024px) {
            .content-section {
                grid-template-columns: 1fr;
                gap: 30px;
            }

            .hero-title {
                font-size: 36px;
            }

            .section-title {
                font-size: 28px;
            }
        }

        @media (max-width: 768px) {
            body {
                padding: 40px 15px;
            }

            .hero-title {
                font-size: 28px;
            }

            .hero-description {
                font-size: 16px;
            }

            .left-content,
            .testimonial-card {
                padding: 25px;
            }

            .section-title {
                font-size: 24px;
            }

            .testimonial-text {
                font-size: 18px;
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
        }

                .container4 {
            max-width: 1400px;
            margin: 0 auto;
        }

        .section-header4 {
            text-align: center;
            margin-bottom: 60px;
        }

        .badge4 {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: #6366f1;
            color: white;
            padding: 10px 24px;
            border-radius: 50px;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .badge4::before {
            content: '';
            width: 8px;
            height: 8px;
            background: white;
            border-radius: 50%;
        }

        .section-title4 {
            font-size: 42px;
            font-weight: 800;
            color: #1e293b;
            margin-bottom: 20px;
            line-height: 1.3;
        }

        .services-grid4 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 30px;
        }

        .service-card4 {
            background: white;
            border-radius: 24px;
            padding: 30px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .service-card4::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #6366f1, #8b5cf6);
            transform: scaleX(0);
            transition: transform 0.4s ease;
        }

        .service-card4:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 60px rgba(99, 102, 241, 0.2);
        }

        .service-card4:hover::before {
            transform: scaleX(1);
        }

        .service-card4.large {
            grid-column: span 2;
        }

        .card-header4 {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 20px;
        }

        .card-title4 {
            font-size: 24px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 15px;
        }

        .card-description4 {
            color: #64748b;
            line-height: 1.7;
            font-size: 16px;
            margin-bottom: 25px;
        }

        .card-visual4 {
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            border-radius: 16px;
            padding: 20px;
            margin: 20px 0;
            position: relative;
            overflow: hidden;
        }

        .mini-card4 {
            background: white;
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.06);
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all 0.3s ease;
        }

        .mini-card4:hover {
            transform: translateX(5px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
        }

        .mini-card4:last-child {
            margin-bottom: 0;
        }

        .status-badge4 {
            padding: 6px 14px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }

        .status-progress4 {
            background: #fef3c7;
            color: #f59e0b;
        }

        .status-completed4 {
            background: #dcfce7;
            color: #16a34a;
        }

        .status-planned4 {
            background: #dbeafe;
            color: #2563eb;
        }

        .avatars4 {
            display: flex;
            gap: 8px;
            margin-top: 15px;
        }

        .avatar4 {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 12px;
            font-weight: 600;
            border: 2px solid white;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .avatar4:nth-child(2) {
            background: linear-gradient(135deg, #f093fb, #f5576c);
        }

        .avatar4:nth-child(3) {
            background: linear-gradient(135deg, #4facfe, #00f2fe);
        }

        .avatar4:nth-child(4) {
            background: linear-gradient(135deg, #43e97b, #38f9d7);
        }

        .donut-chart {
            width: 150px;
            height: 150px;
            margin: 20px auto;
            position: relative;
        }

        .donut-chart svg {
            transform: rotate(-90deg);
        }

        .donut-chart circle {
            fill: none;
            stroke-width: 20;
        }

        .donut-bg {
            stroke: #e2e8f0;
        }

        .donut-fill {
            stroke: url(#gradient);
            stroke-dasharray: 440;
            stroke-dashoffset: 110;
            stroke-linecap: round;
        }

        .chart-center {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
        }

        .chart-value {
            font-size: 32px;
            font-weight: 800;
            color: #1e293b;
        }

        .chart-label {
            font-size: 12px;
            color: #64748b;
            margin-top: 4px;
        }

        .cta-link4 {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #6366f1;
            font-weight: 600;
            font-size: 16px;
            text-decoration: none;
            margin-top: 20px;
            transition: all 0.3s ease;
        }

        .cta-link4:hover {
            gap: 12px;
            color: #4f46e5;
        }

        .cta-link4::after {
            content: '→';
            font-size: 20px;
        }

        .checklist4 {
            background: #faf5ff;
            border-radius: 12px;
            padding: 20px;
            margin-top: 20px;
        }

        .checklist-item4 {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 15px;
            padding: 12px;
            background: white;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .checklist-item4:hover {
            transform: translateX(5px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .checklist-item4:last-child {
            margin-bottom: 0;
        }

        .checkbox4 {
            width: 20px;
            height: 20px;
            border-radius: 6px;
            background: #6366f1;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 12px;
            flex-shrink: 0;
            margin-top: 2px;
        }

        .checkbox4.pending {
            background: #e2e8f0;
            color: #64748b;
        }

        .meta-info4 {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid #e2e8f0;
        }

        .meta-item4 {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            color: #64748b;
        }

        .meta-label4 {
            font-weight: 600;
            color: #1e293b;
        }

        .tag4 {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .tag-primary4 {
            background: #dbeafe;
            color: #1e40af;
        }

        .tag-success4 {
            background: #d1fae5;
            color: #065f46;
        }

        .tag-warning4 {
            background: #fef3c7;
            color: #92400e;
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            body {
                padding: 40px 15px;
            }

            .section-title4 {
                font-size: 28px;
            }

            .services-grid4 {
                grid-template-columns: 1fr;
            }

            .service-card4.large {
                grid-column: span 1;
            }

            .card-title4 {
                font-size: 20px;
            }

            .card-description4 {
                font-size: 14px;
            }

            .donut-chart {
                width: 120px;
                height: 120px;
            }

            .chart-value {
                font-size: 24px;
            }

            .meta-info4 {
                flex-direction: column;
                gap: 10px;
            }
        }

        @media (max-width: 480px) {
            .section-title4 {
                font-size: 24px;
            }

            .service-card4 {
                padding: 20px;
            }

            .badge4 {
                font-size: 12px;
                padding: 8px 16px;
            }
        }
        
        body {
            font-family: 'Segoe UI', system-ui, sans-serif;
            background-color: #f8fafc;
            color: var(--dark-color);
        }
        
        .hero-section {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 5rem 0;
            margin-bottom: 3rem;
        }
        
        .event-card {
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.3s ease;
            border: none;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            height: 100%;
        }
        
        .event-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.15);
        }
        
        .event-img {
            height: 200px;
            object-fit: cover;
        }
        
        .event-date {
            background: var(--primary-color);
            color: white;
            width: 70px;
            height: 70px;
            border-radius: 8px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            position: absolute;
            top: 15px;
            left: 15px;
            z-index: 2;
        }
        
        .event-date .day {
            font-size: 1.5rem;
            font-weight: bold;
            line-height: 1;
        }
        
        .event-date .month {
            font-size: 0.85rem;
            text-transform: uppercase;
        }
        
        .event-category {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(255, 255, 255, 0.9);
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .filter-btn {
            border-radius: 30px;
            padding: 8px 20px;
            margin: 5px;
            transition: all 0.3s;
        }
        
        .filter-btn.active {
            background-color: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }
        
        .event-details {
            color: #6c757d;
            font-size: 0.9rem;
        }
        
        .event-details i {
            color: var(--primary-color);
            margin-right: 5px;
        }
        
        .newsletter-section {
            background: linear-gradient(135deg, var(--secondary-color), #7209b7);
            color: white;
            padding: 4rem 0;
            margin-top: 5rem;
        }
        
        .footer {
            background-color: var(--dark-color);
            color: white;
            padding: 3rem 0 2rem;
        }
        
        .social-icons a {
            color: white;
            font-size: 1.2rem;
            margin-right: 15px;
            transition: color 0.3s;
        }
        
        .social-icons a:hover {
            color: var(--accent-color);
        }
        
        .featured-event {
            border: 2px solid var(--accent-color);
        }
        
        .badge-featured {
            background-color: var(--accent-color);
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">
                <i class="bi bi-calendar-event me-2"></i>Snehasallapam
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="#">Events</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Categories</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">About</a>
                    </li>
                </ul>
                <div class="d-flex">
                    <a href="#" class="btn btn-outline-light me-2">Login</a>
                    <a href="#" class="btn btn-primary">Sign Up</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold mb-3">Discover Amazing Events</h1>
                    <p class="lead mb-4">Find and join the most exciting events in your area. From tech conferences to music festivals, we have something for everyone.</p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="#events" class="btn btn-light btn-lg px-4">Browse Events</a>
                        <a href="#" class="btn btn-outline-light btn-lg px-4">Create Event</a>
                    </div>
                </div>
                <div class="col-lg-6 text-center">
                    <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80" alt="Events" class="img-fluid rounded-3 shadow-lg">
                </div>
            </div>
        </div>
    </section>

    <!-- Events Section -->
    <section id="events" class="py-5">
        <div class="container">
            <div class="row mb-5">
                <div class="col-12 text-center">
                    <h2 class="fw-bold mb-3">Upcoming Events</h2>
                    <p class="text-muted">Find events that match your interests</p>
                </div>
            </div>

            <!-- Filter Buttons -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="d-flex flex-wrap justify-content-center">
                        <button class="btn filter-btn active" data-filter="all">All Events</button>
                        <button class="btn filter-btn" data-filter="conference">Conferences</button>
                        <button class="btn filter-btn" data-filter="workshop">Workshops</button>
                        <button class="btn filter-btn" data-filter="music">Music</button>
                        <button class="btn filter-btn" data-filter="networking">Networking</button>
                        <button class="btn filter-btn" data-filter="sports">Sports</button>
                    </div>
                </div>
            </div>

            <!-- Events Grid -->
            <div class="row g-4" id="events-container">
                <!-- Event 1 -->
                <div class="col-lg-4 col-md-6" data-category="conference">
                    <div class="card event-card featured-event">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80" class="card-img-top event-img" alt="Tech Conference">
                            <div class="event-date">
                                <span class="day">15</span>
                                <span class="month">Jun</span>
                            </div>
                            <div class="event-category">Conference</div>
                            <span class="badge badge-featured position-absolute top-0 start-0 m-2">Featured</span>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Tech Innovation Summit 2023</h5>
                            <p class="card-text">Join industry leaders to explore the latest trends in technology and innovation.</p>
                            <div class="event-details mb-3">
                                <div><i class="bi bi-geo-alt"></i> Convention Center, Downtown</div>
                                <div><i class="bi bi-clock"></i> 9:00 AM - 6:00 PM</div>
                                <div><i class="bi bi-people"></i> 250+ Attendees</div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-primary">$149</span>
                                <a href="#" class="btn btn-primary">Get Tickets</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Event 2 -->
                <div class="col-lg-4 col-md-6" data-category="workshop">
                    <div class="card event-card">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1515187029135-18ee286d815b?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80" class="card-img-top event-img" alt="Web Design Workshop">
                            <div class="event-date">
                                <span class="day">22</span>
                                <span class="month">Jun</span>
                            </div>
                            <div class="event-category">Workshop</div>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Web Design Masterclass</h5>
                            <p class="card-text">Learn modern web design techniques from industry experts in this hands-on workshop.</p>
                            <div class="event-details mb-3">
                                <div><i class="bi bi-geo-alt"></i> Creative Hub, Arts District</div>
                                <div><i class="bi bi-clock"></i> 10:00 AM - 4:00 PM</div>
                                <div><i class="bi bi-people"></i> 30 Attendees</div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-primary">$79</span>
                                <a href="#" class="btn btn-primary">Get Tickets</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Event 3 -->
                <div class="col-lg-4 col-md-6" data-category="music">
                    <div class="card event-card">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1501281668745-f7f57925c3b4?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80" class="card-img-top event-img" alt="Summer Music Festival">
                            <div class="event-date">
                                <span class="day">30</span>
                                <span class="month">Jun</span>
                            </div>
                            <div class="event-category">Music</div>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Summer Music Festival</h5>
                            <p class="card-text">Enjoy live performances from top artists in an unforgettable outdoor setting.</p>
                            <div class="event-details mb-3">
                                <div><i class="bi bi-geo-alt"></i> Riverside Park</div>
                                <div><i class="bi bi-clock"></i> 2:00 PM - 11:00 PM</div>
                                <div><i class="bi bi-people"></i> 5000+ Attendees</div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-primary">$45</span>
                                <a href="#" class="btn btn-primary">Get Tickets</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Event 4 -->
                <div class="col-lg-4 col-md-6" data-category="networking">
                    <div class="card event-card">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1559136555-9303baea8ebd?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80" class="card-img-top event-img" alt="Business Networking">
                            <div class="event-date">
                                <span class="day">05</span>
                                <span class="month">Jul</span>
                            </div>
                            <div class="event-category">Networking</div>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Entrepreneurs Networking Night</h5>
                            <p class="card-text">Connect with fellow entrepreneurs, investors, and business professionals.</p>
                            <div class="event-details mb-3">
                                <div><i class="bi bi-geo-alt"></i> Skyline Lounge</div>
                                <div><i class="bi bi-clock"></i> 6:00 PM - 9:00 PM</div>
                                <div><i class="bi bi-people"></i> 100+ Attendees</div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-primary">Free</span>
                                <a href="#" class="btn btn-primary">Register</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Event 5 -->
                <div class="col-lg-4 col-md-6" data-category="sports">
                    <div class="card event-card">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80" class="card-img-top event-img" alt="Charity Marathon">
                            <div class="event-date">
                                <span class="day">12</span>
                                <span class="month">Jul</span>
                            </div>
                            <div class="event-category">Sports</div>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">City Marathon 2023</h5>
                            <p class="card-text">Join thousands of runners in this annual charity marathon through the city.</p>
                            <div class="event-details mb-3">
                                <div><i class="bi bi-geo-alt"></i> City Center</div>
                                <div><i class="bi bi-clock"></i> 7:00 AM - 12:00 PM</div>
                                <div><i class="bi bi-people"></i> 2000+ Participants</div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-primary">$35</span>
                                <a href="#" class="btn btn-primary">Register</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Event 6 -->
                <div class="col-lg-4 col-md-6" data-category="conference">
                    <div class="card event-card">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1542744173-8e7e53415bb0?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80" class="card-img-top event-img" alt="Business Conference">
                            <div class="event-date">
                                <span class="day">20</span>
                                <span class="month">Jul</span>
                            </div>
                            <div class="event-category">Conference</div>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Future of Business Conference</h5>
                            <p class="card-text">Explore emerging business trends and strategies with top industry leaders.</p>
                            <div class="event-details mb-3">
                                <div><i class="bi bi-geo-alt"></i> Grand Hotel Conference Center</div>
                                <div><i class="bi bi-clock"></i> 8:30 AM - 5:00 PM</div>
                                <div><i class="bi bi-people"></i> 300+ Attendees</div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-primary">$199</span>
                                <a href="#" class="btn btn-primary">Get Tickets</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Load More Button -->
            <div class="row mt-5">
                <div class="col-12 text-center">
                    <button class="btn btn-outline-primary btn-lg px-5">Load More Events</button>
                </div>
            </div>
        </div>
    </section>

    <!-- Newsletter Section -->
    <!-- <section class="newsletter-section">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-6">
                    <h2 class="fw-bold mb-3">Stay Updated</h2>
                    <p class="mb-4">Subscribe to our newsletter to get the latest event updates and exclusive offers.</p>
                    <form class="d-flex flex-column flex-md-row gap-2">
                        <input type="email" class="form-control form-control-lg" placeholder="Your email address">
                        <button type="submit" class="btn btn-light btn-lg px-4">Subscribe</button>
                    </form>
                </div>
            </div>
        </div>
    </section> -->

    
    <div class="container">
        <!-- Hero Section -->
        <div class="hero-section">
            <h1 class="hero-title">സമയബന്ധിതവും ബജറ്റിനുള്ളിലും കുറഞ്ഞ റിസ്കോടെയും സേവനങ്ങൾ നൽകുന്നു</h1>
            <p class="hero-description">
                സ്നേഹസല്ലാപം സമൂഹത്തിലെ ആവശ്യക്കാരെ സഹായിക്കാൻ സമർപ്പിതരായ നേതാക്കൾക്ക് ആവശ്യമായ സുതാര്യതയും കാര്യക്ഷമതയും നൽകുന്നു. അതുല്യമായ അനുഭവങ്ങൾ സൃഷ്ടിക്കുന്നു.
            </p>

            <!-- Tab Buttons -->
            <div class="tab-buttons">
                <button class="tab-btn active" onclick="switchTab('president')">അധ്യക്ഷൻറെ സന്ദേശം</button>
                <button class="tab-btn" onclick="switchTab('secretary')">സെക്രട്ടറിയുടെ വീക്ഷണം</button>
                <button class="tab-btn" onclick="switchTab('treasurer')">ട്രഷററുടെ വാക്കുകൾ</button>
            </div>
        </div>

        <!-- President Tab Content -->
        <div class="content-section tab-content active" id="president">
            <div class="left-content">
                <h2 class="section-title">സഹായ കേന്ദ്രം</h2>
                <p class="section-description">
                    ദാരിദ്ര്യം, രോഗം, വിദ്യാഭ്യാസക്കുറവ് എന്നിവയാൽ ബുദ്ധിമുട്ടുന്നവരെ തിരിച്ചറിയുകയും വിലയിരുത്തുകയും സഹായിക്കുകയും ചെയ്തുകൊണ്ട് സമൂഹത്തിൽ പോസിറ്റീവ് മാറ്റം കൊണ്ടുവരുന്നു.
                </p>

                <div class="features-list">
                    <div class="feature-item">
                        <div class="feature-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                        <div class="feature-content">
                            <h3>സജീവ റിസ്ക് മാനേജ്മെന്റ്</h3>
                            <p>സാമൂഹിക പ്രവർത്തനങ്ങളിലെ തടസ്സങ്ങൾ നേരത്തെ തന്നെ തിരിച്ചറിഞ്ഞ് പരിഹരിക്കുന്നു, ഫലപ്രദമായ സഹായം ഉറപ്പാക്കുന്നു.</p>
                        </div>
                    </div>

                    <div class="feature-item">
                        <div class="feature-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                        <div class="feature-content">
                            <h3>പ്രക്രിയാ ഉത്തരവാദിത്വം</h3>
                            <p>എല്ലാ സഹായ പ്രവർത്തനങ്ങൾക്കും വ്യക്തമായ ഉത്തരവാദിത്തവും സുതാര്യമായ വർക്ക്ഫ്ലോയും സ്ഥാപിക്കുന്നു.</p>
                        </div>
                    </div>

                    <div class="feature-item">
                        <div class="feature-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                            </svg>
                        </div>
                        <div class="feature-content">
                            <h3>നിയന്ത്രണ അനുയോജ്യത</h3>
                            <p>മാറിക്കൊണ്ടിരിക്കുന്ന മാനദണ്ഡങ്ങൾക്കും നിയമങ്ങൾക്കും അനുസൃതമായി പ്രവർത്തിച്ച് വഴക്കം വർദ്ധിപ്പിക്കുന്നു.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="testimonial-card">
                <div class="decorative-blob blob-1"></div>
                <div class="decorative-blob blob-2"></div>
                
                <div class="testimonial-content">
                    <p class="testimonial-text">
                        "സ്നേഹസല്ലാപം ഞങ്ങളെ സഹായിച്ചത് എല്ലാ സഹായ പ്രവർത്തനങ്ങളും ഒരിടത്ത് കേന്ദ്രീകരിക്കാൻ ആണ്. എല്ലാ രേഖകളും വിശദാംശങ്ങളും ഒരു സ്ഥലത്ത് കൈകാര്യം ചെയ്യുന്നത് നമ്മുടെ സഹായം തടസ്സമില്ലാത്തതും സുതാര്യവുമാക്കുന്നു. ദരിദ്രരെയും രോഗികളെയും വിദ്യാർത്ഥികളെയും സഹായിക്കുന്ന നമ്മുടെ ദൗത്യം കൂടുതൽ ശക്തമായി."
                    </p>

                    <div class="testimonial-footer">
                        <img src="" alt="President" class="testimonial-image">
                        <div class="testimonial-author">
                            <div class="author-name">മുഹമ്മദ് റഫീക്</div>
                            <div class="author-role">അധ്യക്ഷൻ</div>
                            <div class="author-org">സ്നേഹസല്ലാപം</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Secretary Tab Content -->
        <div class="content-section tab-content" id="secretary">
            <div class="left-content">
                <h2 class="section-title">സേവന കാര്യക്ഷമത</h2>
                <p class="section-description">
                    ഞങ്ങളുടെ സംവിധാനം മികച്ച സേവനം നൽകുന്നതിന് സഹായകമാകുന്നു. സാങ്കേതികവിദ്യയും മനുഷ്യസ്പർശവും സംയോജിപ്പിച്ച് അത്യാവശ്യമുള്ളവരിലേക്ക് എത്തിച്ചേരുന്നു.
                </p>

                <div class="features-list">
                    <div class="feature-item">
                        <div class="feature-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                        </div>
                        <div class="feature-content">
                            <h3>ദ്രുതഗതിയിലുള്ള പ്രതികരണം</h3>
                            <p>അടിയന്തര സാഹചര്യങ്ങളിൽ ഉടനടി പ്രതികരിക്കാൻ സജ്ജമായ സംവിധാനം.</p>
                        </div>
                    </div>

                    <div class="feature-item">
                        <div class="feature-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                        </div>
                        <div class="feature-content">
                            <h3>ഡാറ്റാ അടിസ്ഥാന തീരുമാനങ്ങൾ</h3>
                            <p>വിശകലനവും റിപ്പോർട്ടുകളും ഉപയോഗിച്ച് മികച്ച തീരുമാനങ്ങൾ എടുക്കുന്നു.</p>
                        </div>
                    </div>

                    <div class="feature-item">
                        <div class="feature-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        </div>
                        <div class="feature-content">
                            <h3>സന്നദ്ധ സേവകരുടെ ശൃംഖല</h3>
                            <p>വിപുലമായ സന്നദ്ധസേവക ശൃംഖല വഴി സമൂഹത്തിലെത്തുന്നു.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="testimonial-card" style="background: linear-gradient(135deg, #ec4899 0%, #8b5cf6 100%);">
                <div class="decorative-blob blob-1"></div>
                <div class="decorative-blob blob-2"></div>
                
                <div class="testimonial-content">
                    <p class="testimonial-text">
                        "സമൂഹസേവനത്തിൽ കാര്യക്ഷമത വളരെ പ്രധാനമാണ്. സ്നേഹസല്ലാപത്തിന്റെ സംവിധാനം ഉപയോഗിച്ച് ഞങ്ങൾക്ക് കൂടുതൽ കുടുംബങ്ങളിൽ എത്താൻ സാധിച്ചു, ഓരോ സഹായവും ശരിയായ ആളിലേക്ക് എത്തുന്നുവെന്ന് ഉറപ്പാക്കാൻ കഴിയുന്നു. സുതാര്യത ഞങ്ങളുടെ ശക്തിയാണ്."
                    </p>

                    <div class="testimonial-footer">
                        <img src="" alt="Secretary" class="testimonial-image">
                        <div class="testimonial-author">
                            <div class="author-name">ഫാത്തിമ സുലൈമാൻ</div>
                            <div class="author-role">ജനറൽ സെക്രട്ടറി</div>
                            <div class="author-org">സ്നേഹസല്ലാപം</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Treasurer Tab Content -->
        <div class="content-section tab-content" id="treasurer">
            <div class="left-content">
                <h2 class="section-title">സാമ്പത്തിക സുതാര്യത</h2>
                <p class="section-description">
                    ഞങ്ങളുടെ സാമ്പത്തിക കൈകാര്യം പൂർണ്ണ സുതാര്യതയോടെയാണ്. ഓരോ രൂപയുടെയും കണക്ക് വ്യക്തമായി രേഖപ്പെടുത്തുകയും സാധാരണക്കാർക്ക് പരിശോധിക്കാൻ സാധിക്കുകയും ചെയ്യുന്നു.
                </p>

                <div class="features-list">
                    <div class="feature-item">
                        <div class="feature-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="feature-content">
                            <h3>ബജറ്റ് ട്രാക്കിംഗ്</h3>
                            <p>തത്സമയ ബജറ്റ് നിരീക്ഷണം വഴി സാമ്പത്തിക അച്ചടക്കം പാലിക്കുന്നു.</p>
                        </div>
                    </div>

                    <div class="feature-item">
                        <div class="feature-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <div class="feature-content">
                            <h3>ഓട്ടോമാറ്റിക് റിപ്പോർട്ടിംഗ്</h3>
                            <p>പ്രതിമാസ സാമ്പത്തിക റിപ്പോർട്ടുകൾ സ്വയമേവ തയ്യാറാക്കുന്നു.</p>
                        </div>
                    </div>

                    <div class="feature-item">
                        <div class="feature-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </div>
                        <div class="feature-content">
                            <h3>ഡോണർ ട്രാൻസ്പരൻസി</h3>
                            <p>ദാതാക്കൾക്ക് അവരുടെ സംഭാവനയുടെ ഉപയോഗം കാണാം.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="testimonial-card" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                <div class="decorative-blob blob-1"></div>
                <div class="decorative-blob blob-2"></div>
                
                <div class="testimonial-content">
                    <p class="testimonial-text">
"സാമ്പത്തിക കൈകാര്യം സമൂഹസേവനത്തിൽ വളരെ നിർണായകമാണ്. ഞങ്ങളുടെ സംവിധാനം വഴി ഓരോ പൈസയുടെയും കണക്ക് വ്യക്തമാണ്. ദാതാക്കളുടെ വിശ്വാസം നിലനിർത്താനും കൂടുതൽ സഹായിക്കാനുള്ള പ്രചോദനം നൽകാനും ഈ സുതാര്യത സഹായിക്കുന്നു. ഞങ്ങൾ ഉത്തരവാദിത്തത്തിൽ വിശ്വസിക്കുന്നു."
</p>
                <div class="testimonial-footer">
                    <img src="" alt="Treasurer" class="testimonial-image">
                    <div class="testimonial-author">
                        <div class="author-name">അഹമ്മദ് അലി</div>
                        <div class="author-role">ട്രഷറർ</div>
                        <div class="author-org">സ്നേഹസല്ലാപം</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
  <div class="container4">
        <div class="section-header4">
            <div class="badge4">സേവനങ്ങൾ</div>
            <h1 class="section-title4">സമൂഹത്തിലെ എല്ലാ മേഖലകൾക്കുമുള്ള സേവനങ്ങൾ</h1>
        </div>

        <div class="services-grid4">
            <!-- Card 1: Document Management -->
            <div class="service-card4">
                <div class="card-heade4r">
                    <div>
                        <h2 class="card-title4">രേഖാ നിയന്ത്രണം</h2>
                        <p class="card-description4">സമൂഹ പ്രവർത്തനങ്ങളുടെ എല്ലാ രേഖകളും സുരക്ഷിതമായി സൂക്ഷിക്കുകയും കൈകാര്യം ചെയ്യുകയും ചെയ്യുന്നു.</p>
                    </div>
                </div>

                <div class="card-visual4">
                    <div class="mini-card4">
                        <span class="tag tag-warning4">പുരോഗമിക്കുന്നു</span>
                        <div style="flex: 1;">
                            <div style="font-weight: 600; font-size: 14px;">സഹായ റിപ്പോർട്ട് #07</div>
                            <div style="font-size: 12px; color: #64748b; margin-top: 4px;">അന്നദാന പദ്ധതി അവലോകനം</div>
                        </div>
                    </div>

                    <div class="donut-chart">
                        <svg width="150" height="150">
                            <defs>
                                <linearGradient id="gradient" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" style="stop-color:#6366f1" />
                                    <stop offset="100%" style="stop-color:#8b5cf6" />
                                </linearGradient>
                            </defs>
                            <circle class="donut-bg" cx="75" cy="75" r="70"></circle>
                            <circle class="donut-fill" cx="75" cy="75" r="70"></circle>
                        </svg>
                        <div class="chart-center">
                            <div class="chart-value">75%</div>
                            <div class="chart-label">പൂർത്തീകരണം</div>
                        </div>
                    </div>
                </div>

                <a href="#" class="cta-link4">കൂടുതൽ അറിയുക</a>
            </div>

            <!-- Card 2: Quality Management - Large -->
            <div class="service-card4 large">
                <div class="card-header4">
                    <div>
                        <h2 class="card-title4">ഗുണനിലവാര നിയന്ത്രണം</h2>
                        <p class="card-description4">സേവനങ്ങളുടെ ഗുണനിലവാരം ഉറപ്പാക്കുകയും മെച്ചപ്പെടുത്തുകയും ചെയ്യുന്നു. എല്ലാ പ്രവർത്തനങ്ങളുടെയും ഓഡിറ്റ് നടത്തി മികച്ച ഫലങ്ങൾ നേടുന്നു.</p>
                    </div>
                </div>

                <div class="card-visual4" style="background: linear-gradient(135deg, #fff7ed 0%, #ffedd5 100%);">
                    <div class="mini-card4">
                        <span class="status-badge status-progress">പുരോഗതിയിൽ</span>
                        <div style="flex: 1;">
                            <div style="font-weight: 700; font-size: 16px; margin-bottom: 4px;">ISO 9001 ആന്തരിക ഓഡിറ്റ്</div>
                            <div style="font-size: 13px; color: #64748b;">സ്റ്റാൻഡേർഡ്: ISO 9001 | ഓഡിറ്റ് തീയതി: 24 ഓഗസ്റ്റ് 2024</div>
                        </div>
                        <div class="avatars4">
                            <div class="avatar4">അ</div>
                            <div class="avatar4">മ</div>
                            <div class="avatar4">ര</div>
                            <div class="avatar4">സ</div>
                        </div>
                    </div>
                </div>

                <a href="#" class="cta-link4">ഓഡിറ്റ് വിശദാംശങ്ങൾ കാണുക</a>
            </div>

            <!-- Card 3: Product Lifecycle -->
            <!-- <div class="service-card4">
                <div class="card-header4">
                    <div>
                        <h2 class="card-title">പദ്ധതി ജീവിത ചക്രം</h2>
                        <p class="card-description">പദ്ധതികളുടെ ആരംഭം മുതൽ പൂർത്തീകരണം വരെയുള്ള എല്ലാ ഘട്ടങ്ങളും നിരീക്ഷിക്കുകയും നിയന്ത്രിക്കുകയും ചെയ്യുന്നു.</p>
                    </div>
                </div>

                <div class="checklist">
                    <div style="font-weight: 700; margin-bottom: 15px; display: flex; align-items: center; gap: 8px;">
                        <span style="font-size: 18px;">✓</span> പരിശോധന പട്ടിക
                    </div>
                    
                    <div class="checklist-item">
                        <div class="checkbox">✓</div>
                        <div>
                            <div style="font-weight: 600; font-size: 14px;">റിസ്ക് ഐഡി: RA-2024-002</div>
                            <div style="font-size: 12px; color: #64748b; margin-top: 4px;">തീയതി: 18 ഓഗസ്റ്റ് 2024</div>
                        </div>
                    </div>

                    <div class="checklist-item">
                        <div class="checkbox pending">○</div>
                        <div>
                            <div style="font-weight: 600; font-size: 14px;">ലക്ഷ്യം</div>
                            <div style="font-size: 12px; color: #64748b; margin-top: 4px; line-height: 1.5;">
                                പുതിയ പ്രൊഡക്ഷൻ ലൈനുമായി ബന്ധപ്പെട്ട് ഉയർന്ന-കൃത്യത ഘടകങ്ങളുടെ നിർവ്വഹണവുമായി ബന്ധപ്പെട്ട സാധ്യതയുള്ള റിസ്ക് തിരിച്ചറിയുകയും വിലയിരുത്തുകയും ചെയ്യുക.
                            </div>
                        </div>
                    </div>
                </div>

                <a href="#" class="cta-link">പദ്ധതികൾ പര്യവേക്ഷണം ചെയ്യുക</a>
            </div> -->

            <!-- Card 4: Manufacturing Execution -->
            <!-- <div class="service-card large">
                <div class="card-header">
                    <div>
                        <h2 class="card-title">നിർവ്വഹണ സംവിധാനം</h2>
                        <p class="card-description">തത്സമയ നിരീക്ഷണവും പ്രക്രിയകളുടെ ഒപ്റ്റിമൈസേഷനും എളുപ്പത്തിൽ നടത്തുന്നു. സുതാര്യതയും കാര്യക്ഷമതയും ഉറപ്പാക്കുന്നു.</p>
                    </div>
                </div>

                <div class="card-visual" style="background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);">
                    <div class="mini-card">
                        <span class="tag tag-success">പൂർത്തിയായി</span>
                        <div style="flex: 1;">
                            <div style="font-weight: 700; font-size: 16px; margin-bottom: 4px;">ഡിസൈൻ അവലോകനം</div>
                            <div style="font-size: 13px; color: #64748b;">പ്രക്രിയ / ഡിസൈൻ കൺട്രോൾ | ഡിസൈൻ കൺട്രോൾ #07</div>
                            <div class="meta-info">
                                <div class="meta-item">
                                    <span class="meta-label">സ്റ്റാറ്റസ്:</span> പൂർത്തിയായി
                                </div>
                            </div>
                        </div>
                        <div class="avatars">
                            <div class="avatar">വ</div>
                            <div class="avatar">പ</div>
                            <div class="avatar">ക</div>
                        </div>
                    </div>

                    <div class="mini-card" style="margin-top: 12px;">
                        <span class="tag tag-primary">എഡിറ്റ് ഡോക്യുമെന്റ്</span>
                        <div style="flex: 1;">
                            <div style="font-weight: 700; font-size: 16px; margin-bottom: 4px;">പ്രൊഡക്ഷൻ പ്ലാൻ</div>
                            <div style="font-size: 13px; color: #64748b;">പ്രക്രിയ / ഡോക്യുമെന്റ് | APQP #18</div>
                            <div class="meta-info">
                                <div class="meta-item">
                                    <span class="meta-label">അവസ്ഥ:</span> പുരോഗമിക്കുന്നു
                                </div>
                            </div>
                        </div>
                        <div class="avatars">
                            <div class="avatar">ശ</div>
                            <div class="avatar">ഹ</div>
                            <div class="avatar">ജ</div>
                        </div>
                    </div>
                </div>

                <a href="#" class="cta-link">നിർവ്വഹണ വിശദാംശങ്ങൾ</a>
            </div>
        </div>-->
    </div> 
<br><br>
    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <h4 class="fw-bold mb-3">Snehasallapam</h4>
                    <p class="mb-4">Discover and join amazing events in your area. From conferences to festivals, we bring people together.</p>
                    <div class="social-icons">
                        <a href="#"><i class="bi bi-facebook"></i></a>
                        <a href="#"><i class="bi bi-twitter"></i></a>
                        <a href="#"><i class="bi bi-instagram"></i></a>
                        <a href="#"><i class="bi bi-linkedin"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 mb-4 mb-md-0">
                    <h5 class="fw-bold mb-3">Quick Links</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#" class="text-decoration-none text-light">Home</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-light">Events</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-light">Categories</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-light">About Us</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-4 mb-4 mb-md-0">
                    <h5 class="fw-bold mb-3">Support</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#" class="text-decoration-none text-light">Help Center</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-light">Contact Us</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-light">FAQs</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-light">Privacy Policy</a></li>
                    </ul>
                </div>
                <div class="col-lg-4 col-md-4">
                    <h5 class="fw-bold mb-3">Contact Info</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="bi bi-geo-alt me-2"></i> 123 Event Street, City, State 12345</li>
                        <li class="mb-2"><i class="bi bi-telephone me-2"></i> +1 (555) 123-4567</li>
                        <li class="mb-2"><i class="bi bi-envelope me-2"></i> info@Snehasallapam.com</li>
                    </ul>
                </div>
            </div>
            <hr class="my-4">
            <div class="row">
                <div class="col-12 text-center">
                    <p class="mb-0">&copy; 2023 Snehasallapam. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>
  
<script>
    function switchTab(tabName) {
        // Hide all tab contents
        const allTabs = document.querySelectorAll('.tab-content');
        allTabs.forEach(tab => {
            tab.classList.remove('active');
        });

        // Remove active class from all buttons
        const allButtons = document.querySelectorAll('.tab-btn');
        allButtons.forEach(btn => {
            btn.classList.remove('active');
        });

        // Show selected tab
        document.getElementById(tabName).classList.add('active');

        // Add active class to clicked button
        event.target.classList.add('active');
    }
</script>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Filter functionality
        document.addEventListener('DOMContentLoaded', function() {
            const filterButtons = document.querySelectorAll('.filter-btn');
            const events = document.querySelectorAll('.col-lg-4');
            
            filterButtons.forEach(button => {
                button.addEventListener('click', function() {
                    // Remove active class from all buttons
                    filterButtons.forEach(btn => btn.classList.remove('active'));
                    
                    // Add active class to clicked button
                    this.classList.add('active');
                    
                    const filterValue = this.getAttribute('data-filter');
                    
                    events.forEach(event => {
                        if (filterValue === 'all' || event.getAttribute('data-category') === filterValue) {
                            event.style.display = 'block';
                        } else {
                            event.style.display = 'none';
                        }
                    });
                });
            });
        });
    </script>
</body>
</html>