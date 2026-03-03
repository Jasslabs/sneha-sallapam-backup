<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact – Snehasallapam</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #fffaf4;
        }

        /* HEADER */
        .contact-header {
            text-align: center;
            padding: 80px 20px;
            background: linear-gradient(120deg, #ff7f50, #ff9643, #ffc740);
            color: white;
        }

        .contact-header h1 {
            font-size: 3rem;
            font-weight: 800;
        }

        .contact-header p {
            font-size: 1.2rem;
            margin-top: 10px;
            opacity: 0.9;
        }

        /* MAIN LAYOUT */
        .contact-container {
            margin-top: -60px;
            padding: 40px;
        }

        /* CONTACT CARD */
        .contact-card {
            background: white;
            border-radius: 22px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(255, 140, 63, 0.15);
        }

        /* Form */
        .form-control {
            border-radius: 14px;
            border: 1px solid #ffc782;
            padding: 14px;
            box-shadow: inset 3px 3px 8px #ffe8c9, inset -3px -3px 8px #ffffff;
        }

        .btn-submit {
            background: linear-gradient(135deg, #ff7f50, #ff9643);
            border: none;
            padding: 14px 32px;
            border-radius: 50px;
            font-weight: 600;
            color: white;
            transition: 0.3s ease;
        }

        .btn-submit:hover {
            opacity: 0.85;
            transform: translateY(-2px);
        }

        /* INFO BOX */
        .info-box {
            background: white;
            padding: 30px;
            border-radius: 22px;
            box-shadow: 0 10px 30px rgba(255, 140, 63, 0.12);
        }

        .info-item i {
            font-size: 26px;
            color: #ff7f50;
            padding-right: 12px;
        }

        .info-item {
            margin: 18px 0;
            display: flex;
            align-items: center;
            font-size: 1.05rem;
        }

        /* MAP */
        .map-container {
            margin-top: 40px;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(255, 140, 63, 0.15);
        }

    </style>
</head>

<body>

    <!-- HEADER -->
    <div class="contact-header">
        <h1>Contact Snehasallapam</h1>
        <p>Together we create compassion, connection, and community support.</p>
    </div>

    <!-- MAIN CONTENT -->
    <div class="container contact-container">

        <div class="row g-4">

            <!-- CONTACT FORM -->
            <div class="col-lg-7">
                <div class="contact-card">

                    <h3 class="mb-4">Send us a message ❤️</h3>

                    <form>
                        <div class="mb-3">
                            <label class="form-label">Your Name</label>
                            <input type="text" class="form-control" placeholder="Enter your full name">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" class="form-control" placeholder="Enter your email">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="tel" class="form-control" placeholder="Enter your phone number">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Message</label>
                            <textarea class="form-control" rows="5" placeholder="Write your message"></textarea>
                        </div>

                        <button type="submit" class="btn-submit">Send Message</button>
                    </form>

                </div>
            </div>

            <!-- INFO BOX -->
            <div class="col-lg-5">
                <div class="info-box">

                    <h3 class="mb-4">Contact Information</h3>

                    <div class="info-item">
                        <i class="bi bi-envelope-fill"></i>
                        <span>admin@snehasallapam.in</span>
                    </div>

                    <div class="info-item">
                        <i class="bi bi-telephone-fill"></i>
                        <span>+918086401212</span>
                    </div>

                    <div class="info-item">
                        <i class="bi bi-geo-alt-fill"></i>
                        <span>Snehasallapam Community, Kerala, India</span>
                    </div>

                </div>
            </div>

        </div>

        <!-- MAP SECTION -->
        <div class="map-container mt-5">
            <!-- Replace this with your own Google Maps Iframe -->
            <iframe src="https://maps.google.com/maps?q=Kerala&t=&z=9&ie=UTF8&iwloc=&output=embed" width="100%"
                height="400" style="border:0;" allowfullscreen loading="lazy"></iframe>
        </div>

    </div>

    <!-- Floating WhatsApp Button -->
<a href="https://wa.me/918086401212" target="_blank" class="whatsapp-float">
    <i class="bi bi-whatsapp"></i>
</a>

<style>
    .whatsapp-float {
        position: fixed;
        bottom: 25px;
        right: 25px;
        background: #25d366;
        color: white;
        font-size: 26px;
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        z-index: 9999;
        box-shadow: 0 10px 20px rgba(0,0,0,0.25);
        animation: popIn 0.6s ease-out;
    }

    .whatsapp-float:hover {
        background: #1ebe5d;
        transform: scale(1.08);
        transition: 0.3s;
        box-shadow: 0 12px 25px rgba(0,0,0,0.3);
    }

    @keyframes popIn {
        0% { transform: scale(0); }
        80% { transform: scale(1.1); }
        100% { transform: scale(1); }
    }
</style>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
