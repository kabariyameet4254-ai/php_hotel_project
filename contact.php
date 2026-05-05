<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>Contact & Booking | Hotel Neptune Inn Amreli</title>
    <meta name="description" content="Contact Hotel Neptune Inn for room bookings, event reservations, and inquiries. Reach us via phone, WhatsApp, or email. 24/7 front desk available.">
    <meta name="keywords" content="Contact Hotel Neptune Inn, Book Hotel Amreli, Amreli Hotel Number, Hotel Customer Care Gujarat">
    <meta name="author" content="Neptune Inn">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" /> />
    <style>
        /* --- Premium Color Palette --- */
        :root {
            --bg-color: #f8f9fa; /* Off-White */
            --primary: #2f3640;  /* Charcoal Gray */
            --accent: #fd79a8;   /* Baby Pink */
            --whatsapp: #25D366; /* Official WhatsApp Green */
            --white: #ffffff;
            --border: #dcdde1;
        }

        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg-color);
            color: var(--primary);
        }

        /* --- Animations --- */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate { animation: fadeIn 0.8s ease-out forwards; }

        /* --- Navbar --- */
        .navbar {
            background: var(--primary);
            padding: 20px 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar .logo { color: var(--white); font-size: 24px; font-weight: bold; text-decoration: none; letter-spacing: 2px;}
        .nav-links a { color: var(--white); text-decoration: none; margin-left: 20px; font-weight: 600; transition: 0.3s; }
        .nav-links a:hover { color: var(--accent); }

        /* --- Contact Header --- */
        .contact-header {
            text-align: center;
            padding: 60px 20px;
            background: var(--white);
            border-bottom: 1px solid var(--border);
            position: relative;
            overflow: hidden;
        }
        .contact-header::after {
            content: '';
            position: absolute;
            bottom: 0; left: 50%;
            transform: translateX(-50%);
            width: 100px; height: 4px;
            background: var(--accent);
            border-radius: 2px;
        }
        .contact-header h1 { font-size: 40px; margin: 0; color: var(--primary); }
        .contact-header p { color: #7f8fa6; margin-top: 15px; font-size: 16px; }

        /* --- Contact Content Layout --- */
        .container {
            max-width: 1100px;
            margin: 50px auto;
            display: grid;
            grid-template-columns: 1fr 1.5fr;
            gap: 40px;
            padding: 0 20px;
        }

        /* --- Info Cards & Direct Links --- */
        .contact-info { display: flex; flex-direction: column; gap: 20px; }
        .info-card {
            background: var(--white);
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: 0.3s;
            border-left: 5px solid transparent;
        }
        .info-card:hover { transform: translateX(5px); border-left: 5px solid var(--accent); }
        
        .info-header { display: flex; align-items: center; gap: 15px; margin-bottom: 10px; }
        .info-header i { font-size: 24px; color: var(--accent); width: 30px; text-align: center; }
        .info-header h3 { margin: 0; font-size: 18px; }
        .info-card p { margin: 0 0 15px 45px; color: #7f8fa6; font-size: 14px; line-height: 1.5; }

        /* Quick Action Buttons (Call & WhatsApp) */
        .action-buttons { margin-left: 45px; display: flex; gap: 10px; }
        .btn-action {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 8px 15px; border-radius: 6px;
            text-decoration: none; font-size: 13px; font-weight: bold;
            transition: 0.3s; color: var(--primary); background: #f1f2f6;
        }
        .btn-action.call:hover { background: var(--accent); color: var(--white); }
        .btn-action.whatsapp { background: #e8f9f0; color: var(--whatsapp); border: 1px solid #bdf1d0; }
        .btn-action.whatsapp:hover { background: var(--whatsapp); color: var(--white); box-shadow: 0 5px 15px rgba(37, 211, 102, 0.3); }

        /* --- Contact Form --- */
        .contact-form {
            background: var(--white);
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }
        .contact-form h2 { margin-top: 0; color: var(--primary); margin-bottom: 25px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px; }
        .form-group input, .form-group textarea {
            width: 100%; padding: 14px; border: 1px solid var(--border);
            border-radius: 6px; background: #fdfdfd; outline: none; transition: 0.3s; box-sizing: border-box;
        }
        .form-group input:focus, .form-group textarea:focus { border-color: var(--accent); box-shadow: 0 0 8px rgba(253, 121, 168, 0.2); }
        
        .btn-send {
            background: var(--primary); color: var(--white); border: none;
            padding: 15px 30px; border-radius: 6px; font-weight: bold;
            cursor: pointer; width: 100%; transition: 0.3s; text-transform: uppercase; letter-spacing: 1px;
        }
        .btn-send:hover { background: var(--accent); box-shadow: 0 5px 15px rgba(253, 121, 168, 0.4); transform: translateY(-2px); }

        /* --- Matching Footer --- */
        .footer { background: var(--primary); color: var(--white); padding: 50px 20px 20px; margin-top: 50px; }
        .footer-grid { max-width: 1100px; margin: 0 auto; display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; }
        .footer-col h3 { color: var(--accent); margin-bottom: 15px; }
        .footer-col p, .footer-col li a { font-size: 14px; color: #dcdde1; text-decoration: none; line-height: 1.8; }
        .footer-col ul { list-style: none; padding: 0; }
        .footer-col li a:hover { color: var(--accent); }
        .footer-bottom { text-align: center; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 20px; margin-top: 30px; font-size: 12px; color: #7f8fa6; }

        @media (max-width: 768px) {
            .container { grid-template-columns: 1fr; }
            .navbar { padding: 20px; }
            .action-buttons { flex-direction: column; }
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="index.php" class="logo">NEPTUNE INN</a>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="about.php">About</a>
            <a href="contact.php" style="color: var(--accent);">Contact</a>
        </div>
    </nav>

    <div class="contact-header animate">
        <h1>We Are Here to Help</h1>
        <p>Bookings, inquiries, or special requests? Connect with our 24/7 front desk team.</p>
    </div>

    <div class="container animate">
        <div class="contact-info">
            
            <div class="info-card">
                <div class="info-header">
                    <i class="fab fa-whatsapp" style="color: var(--whatsapp);"></i>
                    <h3>Chat or Call Us</h3>
                </div>
                <p>Need a quick reply? Send us a message on WhatsApp or give us a direct call anytime.</p>
                <div class="action-buttons">
                    <a href="tel:+919824021679" class="btn-action call"><i class="fas fa-phone-alt"></i> Call Now</a>
                    
                    <a href="https://wa.me/+919824021679?text=Hello%20Neptune%20Inn,%20I%20would%20like%20to%20inquire%20about%20room%20booking." target="_blank" class="btn-action whatsapp">
                        <i class="fab fa-whatsapp"></i> WhatsApp Us
                    </a>
                </div>
            </div>

            <div class="info-card">
                <div class="info-header">
                    <i class="fas fa-map-marker-alt"></i>
                    <h3>Visit Our Hotel</h3>
                </div>
                <p>St no:-5 Manekpara,<br>Amreli, Gujarat 365601</p>
                <div class="action-buttons">
                    <a href="https://maps.google.com" target="_blank" class="btn-action call"><i class="fas fa-map"></i> View on Map</a>
                </div>
            </div>

            <div class="info-card">
                <div class="info-header">
                    <i class="fas fa-envelope"></i>
                    <h3>Email Support</h3>
                </div>
                <p>Drop us an email for corporate bookings or bulk reservations.</p>
                <div class="action-buttons">
                    <a href="mailto:hotelneptuneinn@gmail.com" class="btn-action call"><i class="fas fa-paper-plane"></i> Send Email</a>
                </div>
            </div>

        </div>

        <div class="contact-form">
            <h2>Send an Inquiry</h2>
            <form action="#" method="POST">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" placeholder="Enter your name" required>
                </div>
                <div class="form-group">
                    <label>Mobile Number</label>
                    <input type="text" placeholder="Enter your 10-digit number" required>
                </div>
                <div class="form-group">
                    <label>Message</label>
                    <textarea rows="4" placeholder="How can we help you?" required></textarea>
                </div>
                <button type="submit" class="btn-send">Submit Inquiry</button>
            </form>
        </div>
    </div>

    <footer class="footer">
        <div class="footer-grid">
            <div class="footer-col">
                <h3>Neptune Inn</h3>
                <p>Providing quality 3-star hospitality with modern comfort, clean rooms, and 24/7 service.</p>
            </div>
            <div class="footer-col">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="#">Rooms & Amenities</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h3>Contact</h3>
                <p>St no:-5 Manekpara,Amreli, Gujarat<br>+919824021679<br>hotelneptuneinn@gmail.com</p>
            </div>
        </div>
        <div class="footer-bottom">
            © 2024 Hotel Neptune Inn. All Rights Reserved.
        </div>
    </footer>

</body>
</html>