<?php
require_once 'db_connect.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donate | Bhavana Sallapam</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&family=Manjari:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        :root {
            --primary: #00b894;
            --dark: #1e272e;
            --light: #fdfbf7;
            --glass: rgba(255, 255, 255, 0.85);
            --glass-border: rgba(255, 255, 255, 0.5);
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: #f0f2f5;
            color: var(--dark);
            overflow-x: hidden;
            position: relative;
        }

        /* --- Animated Mesh Background --- */
        .mesh-background {
            position: fixed;
            top: 0; left: 0; width: 100vw; height: 100vh;
            z-index: -1;
            background: 
                radial-gradient(at 0% 0%, hsla(158,82%,57%,0.2) 0px, transparent 50%),
                radial-gradient(at 100% 0%, hsla(196,77%,55%,0.2) 0px, transparent 50%),
                radial-gradient(at 100% 100%, hsla(38,93%,77%,0.2) 0px, transparent 50%),
                radial-gradient(at 0% 100%, hsla(158,82%,57%,0.1) 0px, transparent 50%);
            filter: blur(40px);
        }

        /* --- Navbar --- */
        .glass-nav {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }

        /* --- Main Layout --- */
        .donate-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 100px 0 50px;
        }

        .split-card {
            background: var(--glass);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            border-radius: 30px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            display: flex;
            flex-wrap: wrap;
        }

        /* Left Side: Emotional/Visual */
        .donate-visual {
            background: linear-gradient(135deg, #00b894 0%, #0984e3 100%);
            padding: 60px;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .visual-pattern {
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }

        /* Right Side: Payment Details */
        .donate-details {
            padding: 50px;
            background: white;
        }

        /* Tabs Styling */
        .nav-pills .nav-link {
            color: #636e72;
            font-weight: 600;
            border-radius: 12px;
            padding: 12px 24px;
            margin-right: 10px;
            transition: all 0.3s ease;
            background: #f1f2f6;
        }
        .nav-pills .nav-link.active {
            background-color: var(--primary);
            color: white;
            box-shadow: 0 5px 15px rgba(0, 184, 148, 0.3);
        }

        /* Data Fields */
        .data-group {
            margin-bottom: 25px;
        }
        .data-label {
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #b2bec3;
            font-weight: 700;
            margin-bottom: 8px;
        }
        .data-value-box {
            background: #f8f9fa;
            border: 1px solid #dfe6e9;
            border-radius: 12px;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-family: 'Outfit', monospace;
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--dark);
            transition: 0.2s;
        }
        .data-value-box:hover {
            border-color: var(--primary);
            background: white;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }

        .copy-btn {
            background: none;
            border: none;
            color: var(--primary);
            cursor: pointer;
            width: 35px; height: 35px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            transition: 0.2s;
        }
        .copy-btn:hover { background: rgba(0, 184, 148, 0.1); }

        /* Malayalam Text */
        .malayalam-quote {
            font-family: 'Manjari', sans-serif;
            font-size: 1.4rem;
            line-height: 1.6;
            font-weight: 700;
            opacity: 0.95;
        }

        /* QR Frame */
        .qr-container {
            border: 2px dashed #dfe6e9;
            border-radius: 20px;
            padding: 20px;
            text-align: center;
            transition: 0.3s;
        }
        .qr-container:hover { border-color: var(--primary); }
        .qr-img { width: 400px; height: 400px; border-radius: 10px; }

        /* Toast */
        .toast-custom {
            background: var(--dark);
            color: white;
            border-radius: 12px;
        }

        /* Responsive */
        @media (max-width: 991px) {
            .donate-visual { padding: 40px; }
            .donate-details { padding: 30px; }
            .malayalam-quote { font-size: 1.2rem; }
        }
    </style>
</head>
<body>

    <div class="mesh-background"></div>

    <nav class="navbar navbar-light fixed-top glass-nav">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                <i class="fas fa-arrow-left me-2 text-primary"></i> 
                <span class="text-dark">Bhavana Sallapam</span>
            </a>
        </div>
    </nav>

    <section class="donate-wrapper">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-10 col-lg-11">
                    
                    <div class="split-card" data-aos="fade-up">
                        
                        <div class="col-lg-5 donate-visual d-flex flex-column justify-content-between">
                            <div class="visual-pattern"></div>
                            
                            <div class="position-relative z-1">
                                <span class="badge bg-white text-primary px-3 py-2 rounded-pill mb-4 fw-bold shadow-sm">
                                    <i class="fas fa-heart me-1"></i> Official Donation
                                </span>
                                <h1 class="display-5 fw-bold mb-4">Support Our Vision</h1>
                            </div>

                            <div class="position-relative z-1 mt-5">
                                <div class="bg-white bg-opacity-10 p-4 rounded-4 backdrop-blur border border-white border-opacity-25">
                                    <i class="fas fa-quote-left fa-2x mb-3 opacity-50"></i>
                                    <p class="malayalam-quote mb-3">
                                        "ഒരു നല്ല നാളെയ്ക്കായി, കിടപ്പാടമില്ലാത്തവർക്ക് തണലേകാൻ നിങ്ങളുടെ ചെറിയ സഹായം വലിയ മാറ്റമുണ്ടാക്കും."
                                    </p>
                                    <small class="opacity-75 d-block">Your generosity builds homes and restores dignity.</small>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-7 donate-details">
                            
                            <ul class="nav nav-pills mb-4" id="pills-tab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="pills-bank-tab" data-bs-toggle="pill" data-bs-target="#pills-bank" type="button" role="tab">
                                        <i class="fas fa-university me-2"></i> Bank Transfer
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="pills-qr-tab" data-bs-toggle="pill" data-bs-target="#pills-qr" type="button" role="tab">
                                        <i class="fas fa-qrcode me-2"></i> Scan QR
                                    </button>
                                </li>
                            </ul>

                            <div class="tab-content" id="pills-tabContent">
                                
                                <div class="tab-pane fade show active" id="pills-bank" role="tabpanel">
                                    <h4 class="fw-bold mb-4 text-dark">Account Details</h4>
                                    
                                    <div class="data-group">
                                        <div class="data-label">Account Name</div>
                                        <div class="data-value-box">
                                            <span>Bhavana sallapam</span>
                                            <button class="copy-btn" onclick="copyToClipboard('Bhavana sallapam')" title="Copy">
                                                <i class="far fa-copy"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <div class="data-group">
                                        <div class="data-label">Account Number</div>
                                        <div class="data-value-box text-primary">
                                            <span>146 10 2000 14 173</span>
                                            <button class="copy-btn" onclick="copyToClipboard('14610200014173')" title="Copy">
                                                <i class="far fa-copy"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="data-group">
                                                <div class="data-label">IFSC Code</div>
                                                <div class="data-value-box">
                                                    <span>FDRL0001461</span>
                                                    <button class="copy-btn" onclick="copyToClipboard('FDRL0001461')">
                                                        <i class="far fa-copy"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="data-group">
                                                <div class="data-label">Branch</div>
                                                <div class="data-value-box bg-white border-0 ps-0">
                                                    <span>South Bazar</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-3 p-3 bg-light rounded-3 d-flex align-items-start gap-3">
                                        <i class="fas fa-info-circle text-primary mt-1"></i>
                                        <small class="text-muted">Donations are eligible for tax benefits. Please save your transaction ID for receipt generation.</small>
                                    </div>
                                </div>

                                <div class="tab-pane fade" id="pills-qr" role="tabpanel">
                                    <div class="text-center py-3">
                                        <h4 class="fw-bold mb-2">Scan to Pay</h4>
                                        <p class="text-muted mb-4">Use GPay, PhonePe, Paytm or any UPI app</p>
                                        
                                        <div class="d-inline-block qr-container">
                                            <img src="images/donatebhavan.jpeg" alt="QR Code" class="qr-img">
                                        </div>

                                        <div class="mt-4">
                                            <span class="badge bg-light text-dark border px-3 py-2">
                                                UPI ID: <strong>bhavanasallapam@fed</strong> </span>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                    </div>
                    
                    <div class="text-center mt-5 text-muted" data-aos="fade-up" data-aos-delay="100">
                        <small>Need help? Contact our treasurer at <strong class="text-dark">+91 8086 40 12 12</strong></small>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11">
        <div id="copyToast" class="toast toast-custom hide" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex align-items-center p-2">
                <i class="fas fa-check-circle text-success fs-4 ms-2"></i>
                <div class="toast-body ms-2">
                    Copied to clipboard!
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 800, once: true });

        function copyToClipboard(text) {
            // Remove spaces for pure number copying if needed, or keep as is
            const cleanText = text.replace(/\s/g, ''); 
            navigator.clipboard.writeText(cleanText).then(() => {
                const toastEl = document.getElementById('copyToast');
                const toast = new bootstrap.Toast(toastEl);
                toast.show();
            });
        }
    </script>
</body>
</html>