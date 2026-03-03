<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Support Sneha Sallapam - The Social Group</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background-color: #f9f9f9;
            color: #2d2d2d;
            line-height: 1.6;
        }

        .navbar {
            background: white;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            padding: 15px 20px;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .navbar-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .logo {
            font-size: 1.5em;
            font-weight: bold;
            color: #1e3c72;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 40px;
        }

        .main-content {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .hero-image {
            width: 100%;
            height: 400px;
            background: url('images/snehalogo.jpeg') no-repeat center center/contain;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 3em;
            font-weight: bold;
            text-align: center;
            padding: 20px;
        }

        .content-body {
            padding: 40px;
        }

        .campaign-title {
            font-size: 2em;
            font-weight: bold;
            color: #2d2d2d;
            margin-bottom: 10px;
        }

        .organizer-info {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #e5e5e5;
        }

        .organizer-avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 1.2em;
        }

        .organizer-details {
            flex: 1;
        }

        .organizer-name {
            font-weight: 600;
            color: #2d2d2d;
        }

        .organizer-label {
            font-size: 0.9em;
            color: #777;
        }

        .description {
            font-size: 1.05em;
            color: #2d2d2d;
            line-height: 1.8;
            margin-bottom: 30px;
        }

        .location-card {
            background: #f7f9fc;
            border-radius: 8px;
            padding: 20px;
            margin-top: 30px;
            border-left: 4px solid #1e3c72;
        }

        .location-card h3 {
            color: #1e3c72;
            margin-bottom: 12px;
            font-size: 1.1em;
        }

        .location-card p {
            color: #555;
            margin: 0;
        }

        .sidebar {
            position: sticky;
            top: 90px;
            height: fit-content;
        }

        .donation-card {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .donation-header {
            text-align: center;
            margin-bottom: 25px;
            padding-bottom: 20px;
            border-bottom: 1px solid #e5e5e5;
        }

        .donation-header h2 {
            font-size: 1.5em;
            color: #2d2d2d;
            margin-bottom: 5px;
        }

        .donation-header p {
            color: #777;
            font-size: 0.95em;
        }

        .payment-methods {
            margin-bottom: 25px;
        }

        .payment-tab {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        .tab-btn {
            flex: 1;
            padding: 12px;
            background: #f5f5f5;
            border: 2px solid #e5e5e5;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .tab-btn.active {
            background: #1e3c72;
            color: white;
            border-color: #1e3c72;
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        .qr-section {
            text-align: center;
            padding: 20px;
        }

        .qr-container {
            background: white;
            padding: 15px;
            border-radius: 12px;
            display: inline-block;
            border: 2px solid #e5e5e5;
            margin-bottom: 15px;
        }

        .qr-container img {
            width: 200px;
            height: 200px;
            display: block;
        }

        .upi-id {
            font-weight: 600;
            color: #1e3c72;
            background: #f7f9fc;
            padding: 12px;
            border-radius: 8px;
            font-size: 0.95em;
        }

        .bank-details {
            background: #f7f9fc;
            border-radius: 8px;
            padding: 20px;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid #e5e5e5;
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-label {
            font-weight: 500;
            color: #777;
            font-size: 0.9em;
        }

        .detail-value-container {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .detail-value {
            font-weight: 600;
            color: #2d2d2d;
        }

        .copy-btn {
            background: #1e3c72;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.8em;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .copy-btn:hover {
            background: #2a5298;
            transform: translateY(-1px);
        }

        .copy-btn:active {
            transform: translateY(0);
        }

        .share-section {
            margin-top: 25px;
            padding-top: 25px;
            border-top: 1px solid #e5e5e5;
            text-align: center;
        }

        .share-section h3 {
            font-size: 1em;
            margin-bottom: 15px;
            color: #2d2d2d;
        }

        .share-buttons {
            display: flex;
            gap: 10px;
            justify-content: center;
        }

        .share-btn {
            flex: 1;
            padding: 10px;
            border: 2px solid #e5e5e5;
            background: white;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            color: #555;
            transition: all 0.2s ease;
        }

        .share-btn:hover {
            border-color: #1e3c72;
            color: #1e3c72;
        }

        .trust-badge {
            text-align: center;
            margin-top: 20px;
            padding: 15px;
            background: #f0fdf4;
            border-radius: 8px;
            font-size: 0.85em;
            color: #166534;
        }

        .toast {
            position: fixed;
            top: 80px;
            right: 20px;
            background: #10b981;
            color: white;
            padding: 15px 25px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            display: none;
            animation: slideIn 0.3s ease;
            z-index: 1000;
        }

        @keyframes slideIn {
            from {
                transform: translateX(400px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        @media (max-width: 968px) {
            .container {
                grid-template-columns: 1fr;
                gap: 30px;
            }

            .sidebar {
                position: static;
            }

            .hero-image {
                height: 300px;
                font-size: 2em;
            }

            .content-body {
                padding: 25px;
            }

            .campaign-title {
                font-size: 1.6em;
            }

            .detail-row {
                flex-direction: column;
                align-items: flex-start;
                gap: 8px;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="navbar-content">
            <div class="logo">SNEHA SALLAPAM</div>
        </div>
    </div>

    <div class="container">
        <div class="main-content">
            <div class="hero-image">
              
            </div>
            <div class="content-body">
                <h1 class="campaign-title">Support Sneha Sallapam - Charitable Trust in Kannur City</h1>
                
                <div class="organizer-info">
                    <div class="organizer-avatar">SS</div>
                    <div class="organizer-details">
                        <div class="organizer-name">Sneha Sallapam</div>
                        <div class="organizer-label">Organizer</div>
                    </div>
                </div>

                <div class="description">
                    <p>Sneha Sallapam is a dedicated Chatritable Trust working to make a positive impact in Kannur City. Our mission is to support community development initiatives, provide assistance to those in need, and create meaningful change through collective action.</p>
                    <br>
                    <p>Your generous contribution helps us continue our vital work in the community, supporting various social welfare programs and initiatives that benefit the people of Kannur.</p>
                    <br>
                    <p>Every donation, no matter the size, makes a real difference in the lives of those we serve. Join us in building a stronger, more compassionate community.</p>
                </div>

                <div class="location-card">
                    <h3>📍 Our Location</h3>
                    <p>
                        Snehasallapam<br>
                        Near Eesingante Palli<br>
                        Thayatheru Road<br>
                        Kannur City, Kannur<br>
                        Kerala - 670003
                    </p>
                </div>
            </div>
        </div>

        <div class="sidebar">
            <div class="donation-card">
                <div class="donation-header">
                    <h2>Make a Donation</h2>
                    <p>Support our cause today</p>
                </div>

                <div class="payment-methods">
                    <div class="payment-tab">
                        <button class="tab-btn active" onclick="switchTab('qr')">Scan QR Code</button>
                        <button class="tab-btn" onclick="switchTab('bank')">Bank Transfer</button>
                    </div>

                    <div id="qr-tab" class="tab-content active">
                        <div class="qr-section">
                            <div class="qr-container">
                                <img src="images/qrcode.jpeg" alt="Payment QR Code" />
                            </div>
                            <div class="upi-id">UPI ID: snehasallapam1@fbl</div>
                        </div>
                    </div>

                    <div id="bank-tab" class="tab-content">
                        <div class="bank-details">
                            <div class="detail-row">
                                <span class="detail-label">Account Name</span>
                                <span class="detail-value">Sneha Sallapam</span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Bank Name</span>
                                <span class="detail-value">Federal Bank</span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Account Number</span>
                                <div class="detail-value-container">
                                    <span class="detail-value" id="accountNo">10980200324474</span>
                                    <button class="copy-btn" onclick="copyToClipboard('accountNo', 'Account Number')">Copy</button>
                                </div>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">IFSC Code</span>
                                <div class="detail-value-container">
                                    <span class="detail-value" id="ifscCode">FDRL0001098</span>
                                    <button class="copy-btn" onclick="copyToClipboard('ifscCode', 'IFSC Code')">Copy</button>
                                </div>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Branch</span>
                                <span class="detail-value">Kannur</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="share-section">
                    <h3>Share this campaign</h3>
                    <div class="share-buttons">
                        <button class="share-btn" onclick="shareOnWhatsApp()">WhatsApp</button>
                        <button class="share-btn" onclick="shareOnFacebook()">Facebook</button>
                        <button class="share-btn" onclick="copyLink()">Copy Link</button>
                    </div>
                </div>

                <div class="trust-badge">
                    ✓ Secure donation process<br>
                    ✓ Direct to organization account
                </div>
            </div>
        </div>
    </div>

    <div class="toast" id="toast">Copied to clipboard!</div>

    <script>
        function switchTab(tab) {
            // Update buttons
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            event.target.classList.add('active');

            // Update content
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.remove('active');
            });
            document.getElementById(tab + '-tab').classList.add('active');
        }

        function copyToClipboard(elementId, fieldName) {
            const element = document.getElementById(elementId);
            const text = element.textContent;
            
            navigator.clipboard.writeText(text).then(() => {
                showToast(fieldName + ' copied to clipboard!');
            }).catch(err => {
                console.error('Failed to copy:', err);
            });
        }

        function showToast(message) {
            const toast = document.getElementById('toast');
            toast.textContent = message;
            toast.style.display = 'block';
            
            setTimeout(() => {
                toast.style.display = 'none';
            }, 2500);
        }

        function shareOnWhatsApp() {
            const text = encodeURIComponent('Support Sneha Sallapam - The Social Group in Kannur City');
            const url = encodeURIComponent(window.location.href);
            window.open(`https://wa.me/?text=${text}%20${url}`, '_blank');
        }

        function shareOnFacebook() {
            const url = encodeURIComponent(window.location.href);
            window.open(`https://www.facebook.com/sharer/sharer.php?u=${url}`, '_blank');
        }

        function copyLink() {
            navigator.clipboard.writeText(window.location.href).then(() => {
                showToast('Link copied to clipboard!');
            });
        }
    </script>
</body>
</html>