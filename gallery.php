<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Photo Gallery - Hotel Nepture Inn</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .gallery-header {
            text-align: center;
            color: #d63031;
            text-transform: uppercase;
            letter-spacing: 3px;
            margin-top: 30px;
            text-shadow: 2px 2px 5px rgba(0,0,0,0.2);
            background: rgba(255, 255, 255, 0.8);
            display: inline-block;
            padding: 15px 40px;
            border-radius: 30px;
            border: 3px solid #ff6b6b;
        }

        /* Photo Gallery Grid */
        .photo-gallery {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            justify-content: center;
            margin: 40px auto;
            max-width: 1200px;
        }

        .photo-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            width: 280px;
            border: 4px solid transparent;
            transition: transform 0.4s ease, border-color 0.4s ease;
            position: relative;
        }

        .photo-card:hover {
            transform: scale(1.08) translateY(-10px);
            border-color: #74EBD5;
            box-shadow: 0 15px 35px rgba(116, 235, 213, 0.5);
            z-index: 10;
        }

        .photo-card img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            display: block;
            transition: opacity 0.3s ease;
        }

        .photo-card:hover img {
            opacity: 0.9;
        }

        .photo-title {
            text-align: center;
            padding: 15px;
            font-weight: bold;
            color: #2c3e50;
            text-transform: uppercase;
            letter-spacing: 1px;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        }
    </style>
</head>
<body>

    <div style="text-align: center;">
        <h1 class="gallery-header animate__animated animate__bounceInDown">📸 Hotel Gallery</h1>
        <p class="animate__animated animate__fadeIn animate__delay-1s" style="color: #333; font-weight: bold; font-size: 18px;">
            Aamari luxury ane suvidhao ni ek zalak!
        </p>
    </div>

    <div class="photo-gallery">
        
        <div class="photo-card animate__animated animate__zoomIn animate__delay-1s">
            <img src="images/hotel location  photo.webp" alt="Hotel Exterior">
            <div class="photo-title">Our Location</div>
        </div>

        <div class="photo-card animate__animated animate__zoomIn" style="animation-delay: 1.2s;">
            <img src="images/hotrl recption photo.webp" alt="Reception Hall">
            <div class="photo-title">Reception Area</div>
        </div>

        <div class="photo-card animate__animated animate__zoomIn" style="animation-delay: 1.4s;">
            <img src="images/suite.jpg.webp" alt="Hotel Corridor">
            <div class="photo-title">Luxury Corridors</div>
        </div>

        <div class="photo-card animate__animated animate__zoomIn" style="animation-delay: 1.6s;">
            <img src="images/images.jpg" alt="Super Deluxe Room">
            <div class="photo-title">Super Deluxe Room</div>
        </div>

        <div class="photo-card animate__animated animate__zoomIn" style="animation-delay: 1.8s;">
            <img src="images/premium.jpg.webp" alt="Twin Bed Room">
            <div class="photo-title">Deluxe Twin Room</div>
        </div>

        <div class="photo-card animate__animated animate__zoomIn" style="animation-delay: 2.0s;">
            <img src="images/2_bad.webp" alt="Standard Room">
            <div class="photo-title">Standard Room</div>
        </div>

        <div class="photo-card animate__animated animate__zoomIn" style="animation-delay: 2.2s;">
            <img src="images\superior.jpg.webp" alt="Dining Area">
            <div class="photo-title">In-Room Dining</div>
        </div>

        <div class="photo-card animate__animated animate__zoomIn" style="animation-delay: 2.4s;">
            <img src="images/wash_room.webp" alt="Washroom">
            <div class="photo-title">Modern Washroom</div>
        </div>

    </div>

   

</body>
</html>