<?php
// Session check ane database connection
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require 'db.php'; 

// Check karo ke user login chhe ke nahi (Smart Button mate)
$is_logged_in = isset($_SESSION['user_id']) && $_SESSION['role'] === 'user';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Rooms - Hotel Neptune Inn</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* Premium Gray & White Theme */
        body {
            background: linear-gradient(135deg, #fafafa 0%, #fafafa 50%, #e0e0e0 50%, #e0e0e0 100%);
            font-family: 'Segoe UI', sans-serif;
            margin: 0; padding: 40px 20px; color: #2d3436;
        }
        
        /* Daabi baju Home par javu nu button */
        .back-home { position: absolute; top: 20px; left: 20px; text-decoration: none; color: #7f8fa6; font-weight: bold; font-size: 14px; transition: 0.3s; }
        .back-home:hover { color: #2f3640; }

        .header-title { text-align: center; color: #2f3640; font-size: 36px; font-weight: 900; margin-bottom: 40px; text-transform: uppercase; }
        
        .room-container { display: flex; flex-wrap: wrap; justify-content: center; gap: 30px; max-width: 1200px; margin: 0 auto; }
        
        .room-card { 
            background: #ffffff; border-radius: 15px; overflow: hidden; width: 320px; 
            box-shadow: 0 10px 25px rgba(0,0,0,0.05); border-top: 5px solid #2f3640;
            transition: 0.3s; position: relative;
        }
        .room-card:hover { transform: translateY(-10px); box-shadow: 0 15px 35px rgba(0,0,0,0.1); }
        
        .room-img { width: 100%; height: 220px; object-fit: cover; }
        
        .price-tag { 
            position: absolute; top: 15px; right: 0; background: #2f3640; color: white; 
            padding: 8px 15px; font-weight: 900; border-radius: 20px 0 0 20px; 
        }
        
        .room-details { padding: 20px; text-align: center; }
        .room-title { font-size: 20px; font-weight: 900; margin: 0 0 10px; color: #2f3640; }
        
        .availability { font-size: 14px; font-weight: bold; margin-bottom: 20px; color: #7f8fa6; }

        .book-btn { 
            display: block; background: #2f3640; color: white; text-decoration: none; 
            padding: 12px; border-radius: 6px; font-weight: 900; transition: 0.3s; 
        }
        .book-btn:hover { background: #1e272e; box-shadow: 0 5px 15px rgba(47, 54, 64, 0.2); }
        
        .login-btn { 
            display: block; background: #7f8fa6; color: white; text-decoration: none; 
            padding: 12px; border-radius: 6px; font-weight: 900; transition: 0.3s;
        }
        .login-btn:hover { background: #2f3640; }
    </style>
</head>
<body>

    <a href="index.php" class="back-home">← Back to Home</a>
    <h1 class="header-title">Our Premium Accommodations</h1>

    <div class="room-container">
        <?php
        // Database mathi room fetch karvani query
        $room_query = $conn->query("SELECT * FROM rooms");
        
        if($room_query && $room_query->num_rows > 0) {
            while($r = $room_query->fetch_assoc()):
                $room_type = $r['room_name'];
                
                // Availability check karva mate booking count
                $booked_q = $conn->query("SELECT COUNT(*) as c FROM bookings WHERE room_type='$room_type' AND status != 'Cancelled'");
                $booked = $booked_q->fetch_assoc()['c'];
                $available = $r['total_rooms'] - $booked;
        ?>
        <div class="room-card">
            <img src="<?php echo $r['image_url']; ?>" alt="Room Image" class="room-img">
            <div class="price-tag">₹<?php echo $r['price']; ?> / Night</div>
            
            <div class="room-details">
                <h3 class="room-title"><?php echo $room_type; ?></h3>
                <p class="availability">Available: <?php echo ($available > 0) ? $available : 0; ?> Rooms</p>
                
                <?php if($available > 0): ?>
                    <?php if($is_logged_in): ?>
                        <a href="book_room.php?type=<?php echo urlencode($room_type); ?>" class="book-btn">BOOK NOW</a>
                    <?php else: ?>
                        <a href="login.php?redirect=rooms.php" class="login-btn">LOGIN TO BOOK</a>
                    <?php endif; ?>
                <?php else: ?>
                    <button class="login-btn" disabled style="background:#eee; color:#999; cursor:not-allowed;">SOLD OUT</button>
                <?php endif; ?>
            </div>
        </div>
        <?php 
            endwhile; 
        } else {
            echo "<h3 style='color: #d63031;'>Haju sudhi admin panel mathi koi room add karvama aavya nathi.</h3>";
        }
        ?>
    </div>

</body>
</html>