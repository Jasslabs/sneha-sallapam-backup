<!DOCTYPE html>
<html lang="ml">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>സ്നേഹസല്ലാപം - സേവനങ്ങൾ</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Noto Sans Malayalam', 'Manjari', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #e3f2fd 0%, #f3e5f5 100%);
            padding: 60px 20px;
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
    </style>
</head>
<body>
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
            <div class="service-card4">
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
            </div>

            <!-- Card 4: Manufacturing Execution -->
            <div class="service-card large">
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
        </div>
    </div>
</body>
</html>