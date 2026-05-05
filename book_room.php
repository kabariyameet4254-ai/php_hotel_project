<?php
session_start();
require 'db.php';

// 1. Security Check: User login hovo joye [cite: 4]
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit;
}

$msg = "";
$pre_selected_room = isset($_GET['type']) ? urldecode($_GET['type']) : '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $guest_name = $_POST['guest_name'];
    $aadhar_no = $_POST['aadhar_no'];
    $room_type = $_POST['room_type'];
    $check_in = $_POST['check_in'];
    $check_out = $_POST['check_out'];
    $guests = 2; // Default guests

    // ==========================================
    // AADHAR VALIDATION LOGIC 
    // ==========================================
    
    // Check 1: Aadhar Number Format (12 digits, pehlo aakdo 2-9) 
    if (!preg_match('/^[2-9][0-9]{11}$/', $aadhar_no)) {
        $msg = "<div class='error-box'>⚠️ Invalid Aadhar Number! Sacho 12-digit number nakho.</div>";
    } 
    // Check 2: Photos upload thaya chhe ke nahi [cite: 3]
    elseif (empty($_FILES['aadhar_front']['name']) || empty($_FILES['aadhar_back']['name'])) {
        $msg = "<div class='error-box'>⚠️ Aadhar na banne side na photo upload karva farajiyat chhe.</div>";
    }
    else {
        $allowed_types = ['image/jpeg', 'image/png', 'image/jpg'];
        $front_file = $_FILES['aadhar_front'];
        $back_file = $_FILES['aadhar_back'];

        // Check 3: File Type ane Size (< 2MB) 
        if (!in_array($front_file['type'], $allowed_types) || !in_array($back_file['type'], $allowed_types)) {
            $msg = "<div class='error-box'>⚠️ Fkt JPG/PNG photo j upload karo.</div>";
        } elseif ($front_file['size'] > 2000000 || $back_file['size'] > 2000000) {
            $msg = "<div class='error-box'>⚠️ Photo ni size 2MB thi nani rakho.</div>";
        } else {
            // Badhu OK hoy toh photo save karo [cite: 3]
            $target_dir = "images/";
            $front_path = $target_dir . time() . "_f_" . basename($front_file["name"]);
            $back_path = $target_dir . time() . "_b_" . basename($back_file["name"]);

            if (move_uploaded_file($front_file["tmp_name"], $front_path) && move_uploaded_file($back_file["tmp_name"], $back_path)) {
                
                // Room Availability Check 
                $check_cap = $conn->query("SELECT total_rooms FROM rooms WHERE room_name='$room_type'");
                $cap_data = $check_cap->fetch_assoc();
                $check_booked = $conn->query("SELECT COUNT(*) as count FROM bookings WHERE room_type='$room_type' AND status != 'Cancelled'");
                $booked_data = $check_booked->fetch_assoc();

                if ($booked_data['count'] >= $cap_data['total_rooms']) {
                    $msg = "<div class='error-box'>⚠️ Sorry! $room_type is SOLD OUT.</div>";
                } else {
                    // Database Entry [cite: 3]
                    $stmt = $conn->prepare("INSERT INTO bookings (guest_name, aadhar_no, aadhar_front, aadhar_back, room_type, check_in, check_out, guest_count, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Confirmed')");
                    $stmt->bind_param("sssssssi", $guest_name, $aadhar_no, $front_path, $back_path, $room_type, $check_in, $check_out, $guests);
                    
                    if ($stmt->execute()) {
                        $msg = "<div class='success-box'>🎉 Booking Confirm Thai Gayu Chhe!</div>";
                    } else {
                        $msg = "<div class='error-box'>⚠️ Database error. Fari try karo.</div>";
                    }
                }
            } else {
                $msg = "<div class='error-box'>⚠️ Photo upload fail thayo. Folder permissions check karo.</div>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Room - Hotel Neptune Inn</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body { background: linear-gradient(135deg, #fafafa 0%, #fafafa 50%, #e0e0e0 50%, #e0e0e0 100%); font-family: 'Segoe UI', sans-serif; padding: 20px; }
        .booking-card { background: #ffffff; max-width: 600px; margin: 0 auto; padding: 30px; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); border-top: 5px solid #2f3640; }
        .booking-card h2 { color: #2f3640; text-align: center; margin-bottom: 25px; text-transform: uppercase; font-weight: 900; }
        .input-group { margin-bottom: 20px; }
        .input-group label { display: block; color: #2f3640; font-weight: bold; margin-bottom: 8px; font-size: 13px; text-transform: uppercase; }
        .input-group input, .input-group select { width: 100%; padding: 12px; background: #f8f9fa; border: 1px solid #dcdde1; border-radius: 6px; box-sizing: border-box; }
        .input-group input[type="file"] { padding: 10px; background: #ffffff; border: 1px dashed #7f8fa6; cursor: pointer; }
        .btn-submit { width: 100%; background: #2f3640; color: white; padding: 15px; border: none; border-radius: 6px; font-weight: 900; cursor: pointer; text-transform: uppercase; margin-top: 10px; transition: 0.3s; }
        .btn-submit:hover { background: #1e272e; transform: translateY(-2px); }
        .error-box { background: #ffeaa7; color: #d63031; padding: 15px; border-radius: 6px; font-weight: bold; text-align: center; margin-bottom: 20px; border: 1px solid #d63031; }
        .success-box { background: #e8f8f5; color: #27ae60; padding: 15px; border-radius: 6px; font-weight: bold; text-align: center; margin-bottom: 20px; border: 1px solid #27ae60; }
        .nav-btns { display: flex; justify-content: space-between; margin-bottom: 20px; max-width: 600px; margin-left: auto; margin-right: auto; }
        .nav-link { text-decoration: none; color: #7f8fa6; font-weight: bold; font-size: 14px; }
    </style>
</head>
<body>

<div class="nav-btns">
    <a href="rooms.php" class="nav-link">← Back to Rooms</a>
    <a href="logout.php" class="nav-link" style="color: #e84118;">Logout Securely</a>
</div>

<div class="booking-card">
    <h2>Book Your Stay</h2>
    <?php echo $msg; ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="input-group">
            <label>Guest Full Name</label>
            <input type="text" name="guest_name" required placeholder="Jem ke, Meet Patel">
        </div>
        
        <div class="input-group">
            <label>Aadhar Card Number</label>
            <input type="text" name="aadhar_no" required pattern="[2-9][0-9]{11}" title="12 digit Aadhar number nakho" placeholder="12 Digit Number">
        </div>

        <div style="display: flex; gap: 15px;">
            <div class="input-group" style="flex: 1;">
                <label>Aadhar Front Photo</label>
                <input type="file" name="aadhar_front" accept="image/*" required>
            </div>
            <div class="input-group" style="flex: 1;">
                <label>Aadhar Back Photo</label>
                <input type="file" name="aadhar_back" accept="image/*" required>
            </div>
        </div>

        <div class="input-group">
            <label>Select Room Type</label>
            <select name="room_type" required>
                <option value="">-- Choose a Room --</option>
                <?php 
                $rq = $conn->query("SELECT room_name FROM rooms");
                while($rm = $rq->fetch_assoc()) {
                    $selected = ($pre_selected_room === $rm['room_name']) ? 'selected' : '';
                    echo "<option value='{$rm['room_name']}' $selected>{$rm['room_name']}</option>";
                }
                ?>
            </select>
        </div>

        <div style="display: flex; gap: 15px;">
            <div class="input-group" style="flex: 1;">
                <label>Check-In Date</label>
                <input type="date" name="check_in" required min="<?php echo date('Y-m-d'); ?>">
            </div>
            <div class="input-group" style="flex: 1;">
                <label>Check-Out Date</label>
                <input type="date" name="check_out" required min="<?php echo date('Y-m-d'); ?>">
            </div>
        </div>

        <button type="submit" class="btn-submit">Confirm Booking</button>
    </form>
</div>

</body>
</html>