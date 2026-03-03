<?php
require_once 'db_connect.php';

// 1. Fetch Static Images (Hero, etc.)
$site_images = [];
$img_res = $conn->query("SELECT * FROM site_images");
while($row = $img_res->fetch_assoc()) {
    $site_images[$row['section_key']] = $row['image_path'];
}

// Helper to get image path (handles uploaded vs external links)
function getImgPath($path, $default = '') {
    if (empty($path)) return $default;
    // If it's http, use as is, else prepend 'uploads/' logic (assuming relative to root)
    if (strpos($path, 'http') === 0) return $path;
    return $path; // In root index.php, just the path is fine (e.g. uploads/img.jpg)
}

// 2. Fetch Events
$events_query = "SELECT * FROM events ORDER BY event_date ASC";
$events_result = $conn->query($events_query);
$events_data = [];
while($e = $events_result->fetch_assoc()) {
    $events_data[] = $e;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modern Events Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css">
    <style>
        /* [KEEP ALL YOUR EXISTING CSS HERE] */
        /* I am hiding the CSS block for brevity, paste your CSS from the uploaded file here */
        :root { --primary-color: #4361ee; --secondary-color: #3a0ca3; --accent-color: #4cc9f0; --light-color: #f8f9fa; --dark-color: #212529; }
        .hero-section { text-align: center; margin-bottom: 60px; }
        .hero-title { font-size: 48px; font-weight: 800; color: #0f172a; margin-bottom: 20px; line-height: 1.2; }
        .hero-description { font-size: 18px; color: #475569; max-width: 800px; margin: 0 auto 40px; line-height: 1.7; }
        .tab-buttons { display: flex; gap: 15px; justify-content: center; flex-wrap: wrap; margin-bottom: 60px; }
        .tab-btn { padding: 14px 32px; border: 2px solid #2563eb; background: white; color: #2563eb; border-radius: 50px; font-size: 16px; font-weight: 600; cursor: pointer; transition: all 0.3s ease; }
        .tab-btn:hover { background: #eff6ff; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2); }
        .tab-btn.active { background: #2563eb; color: white; box-shadow: 0 4px 15px rgba(37, 99, 235, 0.4); }
        .content-section { display: grid; grid-template-columns: 1fr 1fr; gap: 40px; align-items: start; }
        .left-content { background: white; border-radius: 24px; padding: 40px; box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08); }
        .testimonial-card { background: linear-gradient(135deg, #8b5cf6 0%, #6366f1 100%); border-radius: 24px; padding: 40px; color: white; box-shadow: 0 20px 60px rgba(99, 102, 241, 0.3); position: relative; overflow: hidden; min-height: 500px; display: flex; flex-direction: column; }
        .testimonial-content { position: relative; z-index: 2; flex: 1; display: flex; flex-direction: column; }
        .testimonial-footer { display: flex; align-items: center; gap: 20px; padding-top: 30px; border-top: 1px solid rgba(255, 255, 255, 0.2); }
        .testimonial-image { width: 120px; height: 120px; border-radius: 50%; object-fit: cover; border: 4px solid rgba(255, 255, 255, 0.3); }
        .tab-content { display: none; }
        .tab-content.active { display: grid; animation: fadeIn 0.5s ease; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        /* Events Grid CSS */
        .event-card { border-radius: 12px; overflow: hidden; transition: all 0.3s ease; border: none; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08); height: 100%; }
        .event-card:hover { transform: translateY(-8px); box-shadow: 0 12px 25px rgba(0, 0, 0, 0.15); }
        .event-img { height: 200px; object-fit: cover; }
        .event-date { background: var(--primary-color); color: white; width: 70px; height: 70px; border-radius: 8px; display: flex; flex-direction: column; justify-content: center; align-items: center; position: absolute; top: 15px; left: 15px; z-index: 2; }
        .event-date .day { font-size: 1.5rem; font-weight: bold; line-height: 1; }
        .event-date .month { font-size: 0.85rem; text-transform: uppercase; }
        .event-category { position: absolute; top: 15px; right: 15px; background: rgba(255, 255, 255, 0.9); padding: 5px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; }
        .filter-btn { border-radius: 30px; padding: 8px 20px; margin: 5px; transition: all 0.3s; }
        .filter-btn.active { background-color: var(--primary-color); color: white; border-color: var(--primary-color); }
        .event-details { color: #6c757d; font-size: 0.9rem; }
        .event-details i { color: var(--primary-color); margin-right: 5px; }

        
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

    </style>
</head>
<body>


        <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php"><i class="bi bi-calendar-event me-2"></i>Snehasallapam</a>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link active" href="#">Events</a></li>
                </ul>
            </div>
        </div>
    </nav>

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


    

    <section class="hero-section" style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); color: white; padding: 5rem 0;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold mb-3">Discover Amazing Events</h1>
                    <p class="lead mb-4">Find and join the most exciting events in your area.</p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="#events" class="btn btn-light btn-lg px-4">Browse Events</a>
                    </div>
                </div>
                <div class="col-lg-6 text-center">
                    <img src="<?php echo getImgPath($site_images['events_hero'], 'https://placehold.co/600x400'); ?>" 
                         alt="Events Hero" class="img-fluid rounded-3 shadow-lg">
                </div>
            </div>
        </div>
    </section>

    <div class="container">
        <div class="hero-section">
            <h1 class="hero-title">Leadership Messages</h1>
            <div class="tab-buttons">
                <button class="tab-btn active" onclick="switchTab('president')">President</button>
                <button class="tab-btn" onclick="switchTab('secretary')">Secretary</button>
                <button class="tab-btn" onclick="switchTab('treasurer')">Treasurer</button>
            </div>
        </div>

        <div class="content-section tab-content active" id="president">
            <div class="left-content">
                <h2 class="section-title">Help Center</h2>
                <p>Bringing positive change by identifying and assisting those in need.</p>
            </div>
            <div class="testimonial-card">
                <div class="testimonial-content">
                    <p class="testimonial-text">"Snehasallapam has helped us centralize all aid activities..."</p>
                    <div class="testimonial-footer">
                        <img src="<?php echo getImgPath($site_images['president_profile'], 'https://ui-avatars.com/api/?name=President'); ?>" alt="President" class="testimonial-image">
                        <div class="testimonial-author">
                            <div class="author-name">Muhammed Rafeeq</div>
                            <div class="author-role">President</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="content-section tab-content" id="secretary">
            <div class="left-content">
                <h2 class="section-title">Service Efficiency</h2>
                <p>Technology meets human touch.</p>
            </div>
            <div class="testimonial-card" style="background: linear-gradient(135deg, #ec4899 0%, #8b5cf6 100%);">
                <div class="testimonial-content">
                    <p class="testimonial-text">"Efficiency is key in social service..."</p>
                    <div class="testimonial-footer">
                        <img src="<?php echo getImgPath($site_images['secretary_profile'], 'https://ui-avatars.com/api/?name=Secretary'); ?>" alt="Secretary" class="testimonial-image">
                        <div class="testimonial-author">
                            <div class="author-name">Fathima Sulaiman</div>
                            <div class="author-role">Secretary</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="content-section tab-content" id="treasurer">
            <div class="left-content">
                <h2 class="section-title">Financial Transparency</h2>
                <p>Every penny counted and transparent.</p>
            </div>
            <div class="testimonial-card" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                <div class="testimonial-content">
                    <p class="testimonial-text">"Transparency builds trust..."</p>
                    <div class="testimonial-footer">
                        <img src="<?php echo getImgPath($site_images['treasurer_profile'], 'https://ui-avatars.com/api/?name=Treasurer'); ?>" alt="Treasurer" class="testimonial-image">
                        <div class="testimonial-author">
                            <div class="author-name">Ahmed Ali</div>
                            <div class="author-role">Treasurer</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section id="events" class="py-5">
        <div class="container">
            <div class="row mb-5">
                <div class="col-12 text-center">
                    <h2 class="fw-bold mb-3">Upcoming Events</h2>
                    <p class="text-muted">Find events that match your interests</p>
                </div>
            </div>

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

            <div class="row g-4" id="events-container">
                <?php 
                if (empty($events_data)) {
                    echo '<div class="col-12 text-center py-5">No events found.</div>';
                } else {
                    foreach($events_data as $evt): 
                        $dateObj = new DateTime($evt['event_date']);
                        $img = getImgPath($evt['image_url'], 'https://placehold.co/600x400?text=Event');
                        $cat = strtolower($evt['category']);
                        $price = ($evt['price'] > 0) ? '$'.number_format($evt['price']) : 'Free';
                ?>
                <div class="col-lg-4 col-md-6" data-category="<?php echo $cat; ?>">
                    <div class="card event-card">
                        <div class="position-relative">
                            <img src="<?php echo $img; ?>" class="card-img-top event-img" alt="<?php echo htmlspecialchars($evt['title']); ?>">
                            <div class="event-date">
                                <span class="day"><?php echo $dateObj->format('d'); ?></span>
                                <span class="month"><?php echo $dateObj->format('M'); ?></span>
                            </div>
                            <div class="event-category"><?php echo ucfirst($cat); ?></div>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($evt['title']); ?></h5>
                            <p class="card-text small text-muted"><?php echo htmlspecialchars(substr($evt['description'], 0, 100)) . '...'; ?></p>
                            <div class="event-details mb-3">
                                <div><i class="bi bi-geo-alt"></i> <?php echo htmlspecialchars($evt['location']); ?></div>
                                <div><i class="bi bi-clock"></i> <?php echo $evt['event_time'] ? date('h:i A', strtotime($evt['event_time'])) : 'TBA'; ?></div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-primary"><?php echo $price; ?></span>
                                <a href="#" class="btn btn-primary btn-sm">Details</a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; 
                } ?>
            </div>
        </div>
    </section>

    <footer class="footer" style="background-color: #212529; color: white; padding: 3rem 0;">
        <div class="container text-center">
            <p>&copy; 2023 Snehasallapam. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Tab Switcher
        function switchTab(tabName) {
            document.querySelectorAll('.tab-content').forEach(t => t.classList.remove('active'));
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            document.getElementById(tabName).classList.add('active');
            event.target.classList.add('active');
        }

        // Filter Logic
        document.addEventListener('DOMContentLoaded', function() {
            const filterButtons = document.querySelectorAll('.filter-btn');
            const events = document.querySelectorAll('#events-container .col-lg-4');
            
            filterButtons.forEach(button => {
                button.addEventListener('click', function() {
                    filterButtons.forEach(btn => btn.classList.remove('active'));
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