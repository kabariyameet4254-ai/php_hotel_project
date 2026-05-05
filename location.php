<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Location - Hotel Nepture Inn</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .location-card {
            background: rgba(255, 255, 255, 0.95);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            text-align: center;
            max-width: 800px;
            margin: 50px auto;
            border-top: 5px solid #00b894;
        }

        .location-card h2 {
            color: #00b894;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 20px;
        }

        .map-container {
            margin-top: 30px;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            border: 3px solid #dfe6e9;
        }

        .address-box {
            background: #e8f8f5;
            padding: 20px;
            border-radius: 10px;
            margin-top: 20px;
            font-size: 18px;
            color: #2d3436;
            border-left: 5px solid #00b894;
            text-align: left;
        }
    </style>
</head>
<body>

    <div class="location-card animate__animated animate__fadeInUp">
        
        <h2 class="animate__animated animate__pulse animate__infinite">📍 Our Location</h2>
        <p>We are located in the heart(center) of Amreli. Reaching here is very easy!</p>

        <div class="address-box animate__animated animate__fadeInLeft animate__delay-1s">
            <strong>🏢 Hotel Nepture Inn</strong><br>
            St no:-5 Manekpara,<br>
            Amreli, Gujarat, 365601.<br>
            <strong>Landmark:</strong> Near SBI Agriculture Bank.
        </div>

        <div class="map-container animate__animated animate__zoomIn animate__delay-1s">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3709.6723560853466!2d71.21498577466869!3d21.598708780197!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x395881f2bbe59221%3A0x1b6cc88dce40d1b4!2sHOTEL%20neptune%20inn%20-%20Best%20Hotel%2C%20Room%20Booking%2C%20Budget%20Hotels%2C%20Ac%20Hotels!5e0!3m2!1sen!2sin!4v1776856989108!5m2!1sen!2sin" 
                width="100%" 
                height="350" 
                style="border:0;" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade">
        ,    </iframe>
        </div>
        
    </div>

    

</body>
</html>