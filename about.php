<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>About Us | Best 3-Star Hotel in Amreli - Neptune Inn</title>
    <meta name="description" content="Learn about Hotel Neptune Inn, a premium 3-star hotel in Amreli offering luxurious AC rooms, fine dining, and world-class hospitality.">
    <meta name="keywords" content="About Hotel Neptune Inn, 3-Star Hotel Amreli, Luxury Stay Gujarat, Best Hospitality Amreli">
    <meta name="author" content="Neptune Inn">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    <style>
        /* --- Premium Color Palette --- */
        :root {
            --bg-color: #f8f9fa; /* Off-White */
            --primary: #2f3640;  /* Charcoal Gray */
            --accent: #fd79a8;   /* Baby Pink */
            --text-light: #7f8fa6;
            --white: #ffffff;
        }

        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg-color);
            color: var(--primary);
            overflow-x: hidden;
        }

        /* --- Animations --- */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .animate-up {
            animation: fadeInUp 1s ease-out forwards;
        }

        /* --- Navbar --- */
        .navbar {
            background: var(--primary);
            padding: 20px 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar .logo { color: var(--white); font-size: 24px; font-weight: bold; text-decoration: none; letter-spacing: 2px;}
        .nav-links a {
            color: var(--white);
            text-decoration: none;
            margin-left: 20px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .nav-links a:hover {
            color: var(--accent);
            text-shadow: 0 0 10px rgba(253, 121, 168, 0.5);
        }

        /* --- Hero Section --- */
        .about-hero {
            height: 60vh;
            background: linear-gradient(rgba(47, 54, 64, 0.8), rgba(47, 54, 64, 0.8)), url('images/about-hero.jpg') center/cover;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: var(--white);
            text-align: center;
            padding: 0 20px;
        }
        .about-hero h1 { font-size: 50px; margin-bottom: 10px; color: var(--accent); }
        .about-hero p { font-size: 18px; max-width: 600px; line-height: 1.6; }

        /* --- Content Layout --- */
        .container {
            max-width: 1200px;
            margin: 50px auto;
            padding: 0 20px;
        }
        
        .story-section {
            display: flex;
            gap: 40px;
            align-items: center;
            margin-bottom: 80px;
            opacity: 0;
            animation-delay: 0.3s;
        }
        .story-text { flex: 1; line-height: 1.8; }
        .story-text h2 { font-size: 36px; border-left: 5px solid var(--accent); padding-left: 15px; }
        .story-image { flex: 1; border-radius: 12px; overflow: hidden; box-shadow: 0 20px 40px rgba(0,0,0,0.1); }
        .story-image img { width: 100%; height: auto; display: block; transition: transform 0.5s; }
        .story-image:hover img { transform: scale(1.05); }

        /* --- Buttons --- */
        .btn {
            display: inline-block;
            background: var(--primary);
            color: var(--white);
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            transition: all 0.3s ease;
            margin-top: 20px;
            border: none;
            cursor: pointer;
        }
        .btn:hover, .btn:active {
            background: var(--accent);
            box-shadow: 0 8px 20px rgba(253, 121, 168, 0.4);
            transform: translateY(-3px);
        }

        /* --- Amenities Grid --- */
        .amenities {
            text-align: center;
            margin-bottom: 80px;
            opacity: 0;
            animation-delay: 0.6s;
        }
        .amenities-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }
        .amenity-card {
            background: var(--white);
            padding: 40px 20px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            transition: all 0.3s;
            border-bottom: 4px solid transparent;
        }
        .amenity-card i { font-size: 40px; color: var(--primary); margin-bottom: 15px; transition: color 0.3s; }
        .amenity-card:hover { transform: translateY(-10px); border-bottom: 4px solid var(--accent); }
        .amenity-card:hover i { color: var(--accent); }

        /* --- Professional Footer --- */
        .footer {
            background: var(--primary);
            color: var(--white);
            padding: 60px 20px 20px;
        }
        .footer-grid {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 40px;
        }
        .footer-col h3 { color: var(--accent); margin-bottom: 20px; }
        .footer-col p, .footer-col ul { color: #dcdde1; line-height: 1.8; font-size: 14px; }
        .footer-col ul { list-style: none; padding: 0; }
        .footer-col ul li { margin-bottom: 10px; }
        .footer-col ul li a { color: #dcdde1; text-decoration: none; transition: 0.3s; }
        .footer-col ul li a:hover { color: var(--accent); }
        .footer-col i { width: 25px; color: var(--accent); }
        .footer-bottom { text-align: center; padding-top: 30px; margin-top: 40px; border-top: 1px solid rgba(255,255,255,0.1); font-size: 13px; color: #7f8fa6;}

        @media (max-width: 768px) {
            .story-section { flex-direction: column; }
            .footer-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="index.php" class="logo">NEPTUNE INN</a>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="about.php" style="color: var(--accent);">About</a>
            <a href="login.php">Login</a>
        </div>
    </nav>

    <div class="about-hero animate-up">
        <h1>Comfort & Quality Hospitality</h1>
        <p>Experience a perfect blend of comfort, cleanliness, and excellent service. At Neptune Inn, we ensure your stay is relaxing, secure, and memorable.</p>
    </div>

    <div class="container">
        <div class="story-section animate-up">
            <div class="story-text">
                <h2>Who We Are</h2>
                <p>Hotel Neptune Inn is a premium 3-star property dedicated to providing exceptional hospitality at affordable prices. Whether you are traveling for business, a family trip, or a weekend getaway, we have the perfect space for you.</p>
                <p>We take pride in our well-maintained rooms, delicious in-house food, and a highly trained staff that is available 24/7. Our goal is simple: to make you feel at home.</p>
                <a href="index.php" class="btn">Explore Our Rooms</a>
            </div>
            <div class="story-image">
                <img src="images/hotel-view.jpg" alt="Hotel Neptune Inn Building" onerror="this.src='https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=800&q=80'">
            </div>
        </div>

        <div class="amenities animate-up">
            <h2>Our Facilities</h2>
            <div class="amenities-grid">
                <div class="amenity-card">
                    <i class="fas fa-bed"></i>
                    <h3>AC Premium Rooms</h3>
                    <p>Spacious, daily-cleaned, and air-conditioned rooms designed for your comfort.</p>
                </div>
                <div class="amenity-card">
                    <i class="fas fa-utensils"></i>
                    <h3>In-house Restaurant</h3>
                    <p>Enjoy delicious, hygienic, and freshly prepared local and multi-cuisine meals.</p>
                </div>
                <div class="amenity-card">
                    <i class="fas fa-wifi"></i>
                    <h3>Free Wi-Fi</h3>
                    <p