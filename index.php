<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>Best 3-Star Hotel in Amreli | Hotel Neptune Inn</title>
    <meta name="description" content="Experience premium comfort at Hotel Neptune Inn, Amreli. Book AC rooms, enjoy free Wi-Fi, delicious food, and 24/7 service. Affordable 3-star luxury.">
    <meta name="keywords" content="Hotel Neptune Inn, Hotel in Amreli, Best 3-Star Hotel Amreli, AC Rooms Amreli, Book Hotel Gujarat, Amreli Room Booking">
    <meta name="author" content="Neptune Inn">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="premium-home">

    <header class="premium-header animate__animated animate__fadeInDown">
        <div class="logo">
            <h2>HOTEL <span class="hollow-text">NEPTUNE</span> INN</h2>
            <span>In the lap of luxury</span>
        </div>
        
        <nav class="nav-links">
            <a href="index.php">HOME</a>
            <a href="gallery.php">GALLERY</a>
            <a href="about.php">ABOUT US</a>
            <a href="location.php">LOCATION</a>
        </nav>

        <div class="auth-buttons">
            <?php if(isset($_SESSION['user_id'])): ?>
                <?php if($_SESSION['role'] == 'admin'): ?>
                    <a href="admin_dashboard.php" class="btn-outline">Admin Panel</a>
                <?php else: ?>
                    <a href="book_room.php" class="btn-outline">My Account</a>
                <?php endif; ?>
                <a href="logout.php" class="btn-solid red">Logout</a>
            <?php else: ?>
                <a href="login.php" class="btn-outline">LOGIN</a>
                <a href="ragistar.php" class="btn-solid">REGISTER</a>
            <?php endif; ?>
        </div>
    </header>

    <section class="hero-section">
        <div class="hero-content animate__animated animate__fadeInLeft">
            <p class="subtitle">GET LUXURY & COMFORT</p>
            <div class="line"></div>
            <h1>The Coolest Place Where Luxury Meets Affordability</h1>
            <p class="description">
                We are delighted to WELCOME you at Hotel Neptune Inn where we believe in "The luxury of being yourself". Our hotel consists of well-furnished and spacious rooms along with other amenities to give you a luxurious stay experience in Amreli.
            </p>
            <div class="hero-actions">
                <a href="book_room.php" class="btn-solid large">BOOK NOW</a>
                <a href="rooms.php" class="btn-outline large">VIEW ROOMS</a>
            </div>
        </div>
        <div class="hero-image-card animate__animated animate__fadeInRight animate__delay-1s">
            <img src="images/premium.jpg.webp" alt="Luxury Room" onerror="this.src='https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=800&q=80';">
        </div>
    </section>

    <section class="facilities-section">
        <div class="facilities-container">
            <h2 class="section-title">Our Premium Facilities</h2>
            <p class="section-subtitle">Experience luxury and comfort with our top-class amenities.</p>
            
            <div class="facilities-grid">
                <div class="facility-card"><i class="fas fa-bed"></i><h3>Luxury Rooms</h3><p>Superior Deluxe, Premium & Suite Rooms</p></div>
                <div class="facility-card"><i class="fas fa-wifi"></i><h3>Wi-Fi Facility</h3><p>High-speed seamless internet access</p></div>
                <div class="facility-card"><i class="fas fa-laptop-house"></i><h3>Online Reservation</h3><p>Easy & quick online room booking</p></div>
                <div class="facility-card"><i class="fas fa-couch"></i><h3>Sitting Lounge</h3><p>Separate comfortable sitting lounge</p></div>
                <div class="facility-card"><i class="fas fa-bolt"></i><h3>Power Backup</h3><p>24/7 Generator power backup</p></div>
                <div class="facility-card"><i class="fas fa-credit-card"></i><h3>Card Accepted</h3><p>All major credit/debit cards accepted</p></div>
                <div class="facility-card"><i class="fas fa-utensils"></i><h3>Canteen Facility</h3><p>Delicious food at our in-house canteen</p></div>
                <div class="facility-card"><i class="fas fa-concierge-bell"></i><h3>Room Service</h3><p>24 Hrs. prompt room service</p></div>
                <div class="facility-card"><i class="fas fa-shower"></i><h3>Hot Water</h3><p>24 Hrs. hot water facility</p></div>
                <div class="facility-card"><i class="fas fa-car"></i><h3>Valet Parking</h3><p>Safe and secure valet parking space</p></div>
            </div>
        </div>
    </section>

    <footer class="light-theme-footer">
        <div class="footer-wrap">
            
            <div class="footer-col">
                <h4>MENU</h4>
                <div class="underline-purple"></div>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="contact.php">Contact Us</a></li>
                    <li><a href="location.php">Location</a></li>
                </ul>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                </div>
            </div>

            <div class="footer-col">
                <h4>ADDRESS INFORMATION</h4>
                <div class="underline-purple"></div>
                <div class="address-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <p>"Hotel Neptune Inn", Street Number 2, Manekpara, Amreli, Gujarat 365601.</p>
                </div>
                <div class="address-item">
                    <i class="fas fa-envelope"></i>
                    <p>hotelneptuneinn@gmail.com</p>
                </div>
                <div class="address-item">
                    <i class="fas fa-phone-alt"></i>
                    <p>+91-9925588885</p>
                </div>
                <div class="address-item">
                    <i class="fas fa-phone-alt"></i>
                    <p>+91- 9824021679</p>
                </div>
            </div>

            <div class="footer-col">
                <h4>LEAVE A MESSAGE</h4>
                <div class="underline-purple"></div>
                <form action="process_message.php" method="POST" class="footer-form">
                    <input type="text" name="name" placeholder="Enter Your Full Name Here*" required>
                    <input type="text" name="mobile" placeholder="Enter 10-Digit Mobile Number Here *" pattern="[0-9]{10}" required>
                    <textarea name="feedback" placeholder="Enter Your Valuable Feedback Here... *" rows="3" required></textarea>
                    <button type="submit" class="theme-footer-btn" style="width: 100%; margin-top: 10px;">SEND TO US</button>
                </form>
            </div>
            
        </div>
        
        <div class="footer-bottom">
            &copy; <?php echo date("Y"); ?> Hotel Neptune Inn. All Rights Reserved.
        </div>
    </footer>

</body>
</html>

