<?php
session_start();
require 'db.php';

// Security Check: Only Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
   header("Location:admin_login.php");
    exit;
}

$admin_msg = "";

// =========================================
// 1. DIRECT BOOKING (WITH AADHAR)
// =========================================
if (isset($_POST['admin_book_room'])) {
    $g_name = $_POST['g_name'];
    $a_no = $_POST['a_no'];
    $r_type = $_POST['r_type'];
    $c_in = $_POST['c_in'];
    $c_out = $_POST['c_out'];

    $ext_f = strtolower(pathinfo($_FILES["a_front"]["name"], PATHINFO_EXTENSION));
    $ext_b = strtolower(pathinfo($_FILES["a_back"]["name"], PATHINFO_EXTENSION));
    $allowed_ext = array('jpg', 'jpeg', 'png');

    if(!in_array($ext_f, $allowed_ext) || !in_array($ext_b, $allowed_ext)) {
        $admin_msg = "<div class='msg red'>❌ Error: KYC ma fkt JPG ke PNG photo j chalse!</div>";
    } else {
        $target_dir = "uploads/aadhar/";
        if (!is_dir($target_dir)) { mkdir($target_dir, 0777, true); }

        $front_path = $target_dir . time() . "_f_" . basename($_FILES["a_front"]["name"]);
        move_uploaded_file($_FILES["a_front"]["tmp_name"], $front_path);

        $back_path = $target_dir . time() . "_b_" . basename($_FILES["a_back"]["name"]);
        move_uploaded_file($_FILES["a_back"]["tmp_name"], $back_path);

        $stmt = $conn->prepare("INSERT INTO bookings (guest_name, aadhar_no, room_type, check_in, check_out, aadhar_front, aadhar_back, status, actual_checkin) VALUES (?, ?, ?, ?, ?, ?, ?, 'Checked In', NOW())");
        $stmt->bind_param("sssssss", $g_name, $a_no, $r_type, $c_in, $c_out, $front_path, $back_path);
        
        if($stmt->execute()) { $admin_msg = "<div class='msg green'>✅ Direct Booking Done & KYC Saved!</div>"; }
    }
}

// =========================================
// 2. ADD NEW ROOM
// =========================================
if (isset($_POST['add_new_room'])) {
    $r_name = $_POST['r_name']; 
    $r_price = $_POST['r_price']; 
    $r_total = $_POST['r_total'];

    $ext_r = strtolower(pathinfo($_FILES["r_image"]["name"], PATHINFO_EXTENSION));
    $allowed_ext = array('jpg', 'jpeg', 'png');

    if ($r_total > 12) {
        $admin_msg = "<div class='msg red'>❌ Error: Room ni sankhya 12 thi vadhare na hovi joye!</div>";
    } elseif (!in_array($ext_r, $allowed_ext)) {
        $admin_msg = "<div class='msg red'>❌ Error: Room photo ma fkt JPG ke PNG j chalse!</div>";
    } else {
        $target_dir_room = "uploads/rooms/";
        if (!is_dir($target_dir_room)) { mkdir($target_dir_room, 0777, true); }
        
        $room_img = $target_dir_room . time() . "_" . basename($_FILES["r_image"]["name"]);
        move_uploaded_file($_FILES["r_image"]["tmp_name"], $room_img);

        $stmt = $conn->prepare("INSERT INTO rooms (room_name, price, image_url, total_rooms) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sdsi", $r_name, $r_price, $room_img, $r_total);
        if($stmt->execute()) { $admin_msg = "<div class='msg green'>✅ New Room Category Added!</div>"; }
    }
}

// =========================================
// 3. ADD NEW ADMIN
// =========================================
if (isset($_POST['new_admin_id'])) {
    $user = trim($_POST['new_admin_id']);
    $pass = $_POST['new_admin_pass'];
    if (!empty($user) && !empty($pass)) {
        $hashed = password_hash($pass, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'admin')");
        $stmt->bind_param("ss", $user, $hashed);
        if($stmt->execute()) { $admin_msg = "<div class='msg green'>✅ New Admin Access Created!</div>"; }
    }
}

// =========================================
// 4. CANCEL, CHECKIN, CHECKOUT, DELETE
// =========================================
if (isset($_POST['action'])) {
    $id = $_POST['item_id'];
    if ($_POST['action'] == 'cancel_booking') {
        $conn->query("UPDATE bookings SET status='Cancelled' WHERE id=$id");
        $admin_msg = "<div class='msg red'>❌ Booking Cancelled.</div>";
    } elseif ($_POST['action'] == 'checkin_guest') {
        $conn->query("UPDATE bookings SET status='Checked In', actual_checkin=NOW() WHERE id=$id");
        $admin_msg = "<div class='msg green'>🔑 Guest Checked In!</div>";
    } elseif ($_POST['action'] == 'checkout_guest') {
        $conn->query("UPDATE bookings SET status='Completed', actual_checkout=NOW() WHERE id=$id");
        $admin_msg = "<div class='msg green'>✅ Guest Checked Out. Room Free.</div>";
    } elseif ($_POST['action'] == 'delete_room') {
        $conn->query("DELETE FROM rooms WHERE id=$id");
        $admin_msg = "<div class='msg red'>🗑️ Room Deleted.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Neptune Inn</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    <style>
        /* CSS VARIABLES FOR EASY DARK MODE SWITCHING */
        :root { 
            --charcoal: #2f3640; 
            --dark-charcoal: #1e272e; 
            --slate-gray: #7f8fa6; 
            --off-white: #f4f6f9; 
            --white: #ffffff; 
            --border: #e1e8ed; 
        }

        /* DARK MODE VARIABLES */
        body.dark-mode {
            --charcoal: #f4f6f9;         /* Text becomes light */
            --dark-charcoal: #11141a;    /* Deeper dark for sidebar */
            --slate-gray: #a4b0be;       /* Lighter gray for secondary text */
            --off-white: #1e272e;        /* Background becomes dark */
            --white: #2f3640;            /* Cards become charcoal */
            --border: #4a5460;           /* Borders become dark */
        }

        body { background: var(--off-white); display: flex; margin: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: var(--charcoal); transition: background 0.3s, color 0.3s; }
        
        .sidebar { width: 260px; background: var(--dark-charcoal); color: #fff; min-height: 100vh; padding: 30px 20px; box-sizing: border-box; flex-shrink: 0; transition: background 0.3s; }
        .sidebar h2 { font-size: 20px; border-bottom: 2px solid #3d4652; padding-bottom: 15px; margin-top: 0; letter-spacing: 1px; }
        .nav-item { padding: 14px 15px; color: #dcdde1; text-decoration: none; display: block; border-radius: 6px; margin-bottom: 10px; font-weight: bold; transition: 0.3s; }
        .nav-item:hover, .nav-item.active { background: var(--charcoal); color: var(--white); }
        
        .main-content { flex: 1; padding: 40px; box-sizing: border-box; overflow-y: auto; height: 100vh; }
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; border-bottom: 1px solid var(--border); padding-bottom: 15px; }
        .top-bar h1 { margin: 0; font-size: 26px; color: var(--charcoal); }
        
        /* Dark Mode Toggle Button */
        .theme-toggle { background: none; border: none; font-size: 24px; cursor: pointer; color: var(--charcoal); transition: 0.3s; outline: none; }
        .theme-toggle:hover { transform: scale(1.1); }

        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 35px; }
        .stat-card { background: var(--white); padding: 25px; border-radius: 10px; border-left: 5px solid var(--slate-gray); box-shadow: 0 4px 6px rgba(0,0,0,0.04); transition: background 0.3s; }
        .stat-card h3 { margin: 0; font-size: 13px; color: var(--slate-gray); text-transform: uppercase; }
        .stat-card p { margin: 10px 0 0 0; font-size: 26px; font-weight: 900; }
        
        .data-card { background: var(--white); padding: 30px; border-radius: 10px; margin-bottom: 35px; box-shadow: 0 4px 10px rgba(0,0,0,0.03); border: 1px solid var(--border); transition: background 0.3s; }
        .data-card h2 { margin-top: 0; font-size: 18px; border-bottom: 1px solid var(--border); padding-bottom: 15px; margin-bottom: 20px; color: var(--charcoal); }
        
        .form-group label { font-size: 12px; font-weight: bold; color: var(--slate-gray); text-transform: uppercase; margin-bottom: 5px; display: block; }
        input, select { padding: 10px 15px; border: 1px solid var(--border); border-radius: 6px; background: var(--off-white); color: var(--charcoal); font-size: 14px; width: 100%; box-sizing: border-box; outline: none; transition: 0.3s; }
        input:focus, select:focus { border-color: var(--slate-gray); }
        .btn-save { background: var(--charcoal); color: var(--white); border: none; padding: 11px; border-radius: 6px; cursor: pointer; font-weight: bold; font-size: 14px; transition: 0.3s; width: 100%; }
        .btn-save:hover { opacity: 0.8; }
        
        .table-responsive { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; min-width: 800px; }
        th { text-align: left; background: var(--off-white); padding: 14px; font-size: 12px; text-transform: uppercase; color: var(--slate-gray); border-bottom: 2px solid var(--border); transition: background 0.3s; }
        td { padding: 14px; border-bottom: 1px solid var(--border); font-size: 14px; vertical-align: middle; transition: border-color 0.3s; }
        
        .status-badge { padding: 5px 12px; border-radius: 20px; font-size: 11px; font-weight: bold; color: #fff; display: inline-block; }
        .action-btn { border: none; padding: 8px 12px; border-radius: 4px; cursor: pointer; font-size: 11px; font-weight: bold; color: #fff; text-decoration: none; display: inline-block; transition: 0.3s; margin: 2px 0; }
        .action-btn:hover { opacity: 0.8; }
        .btn-checkin { background: #3498db; } .btn-checkout { background: #27ae60; } .btn-cancel { background: #e74c3c; } .btn-kyc { background: #7f8fa6; }
        
        .msg { padding: 15px 20px; border-radius: 8px; margin-bottom: 25px; font-weight: bold; border-left: 5px solid; font-size: 14px; }
        .msg.green { background: rgba(39, 174, 96, 0.1); color: #27ae60; border-color: #27ae60; }
        .msg.red { background: rgba(231, 76, 60, 0.1); color: #e74c3c; border-color: #e74c3c; }

        @media screen and (max-width: 900px) {
            body { flex-direction: column; }
            .sidebar { width: 100%; min-height: auto; display: flex; flex-wrap: wrap; justify-content: space-between; padding: 15px 20px; }
            .main-content { padding: 20px; height: auto; }
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>Neptune Admin</h2>
    <div style="display:flex; flex-direction:column; gap: 5px; margin-top: 20px;">
        <a href="#" class="nav-item active"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        <a href="index.php" class="nav-item"><i class="fas fa-eye"></i> View Site</a>
        <a href="logout.php" class="nav-item" style="color: #ff7675; margin-top: 30px;"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
</div>

<div class="main-content">
    <div class="top-bar">
        <h1>Dashboard Control</h1>
        <div style="display: flex; align-items: center; gap: 20px;">
            <div style="font-weight: bold; color: var(--slate-gray);"><i class="far fa-calendar-alt"></i> <?php echo date('D, d M Y'); ?></div>
            <button id="theme-toggle" class="theme-toggle" title="Toggle Dark Mode">
                <i class="fas fa-moon"></i>
            </button>
        </div>
    </div>
    
    <?php echo $admin_msg; ?>

    <div class="stats-grid">
        <div class="stat-card"><h3>Total Bookings</h3><p><?php echo $conn->query("SELECT id FROM bookings")->num_rows; ?></p></div>
        <div class="stat-card"><h3>Active Stays</h3><p><?php echo $conn->query("SELECT id FROM bookings WHERE status='Checked In'")->num_rows; ?></p></div>
        <div class="stat-card"><h3>Cancelled</h3><p><?php echo $conn->query("SELECT id FROM bookings WHERE status='Cancelled'")->num_rows; ?></p></div>
        <div class="stat-card"><h3>Total Revenue</h3><p>₹<?php 
            $rev = $conn->query("SELECT SUM(price) as total FROM bookings JOIN rooms ON bookings.room_type = rooms.room_name WHERE status='Completed'")->fetch_assoc();
            echo number_format($rev['total'] ?? 0);
        ?></p></div>
    </div>

    <div class="data-card" style="border-top: 4px solid var(--charcoal);">
        <h2>🛎️ Direct Room Booking (Walk-in)</h2>
        <form method="POST" enctype="multipart/form-data" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; align-items: end;">
            <div class="form-group"><label>Guest Name</label><input type="text" name="g_name" required></div>
            <div class="form-group"><label>Aadhar No.</label><input type="text" name="a_no" required></div>
            <div class="form-group"><label>Room Type</label>
                <select name="r_type" required>
                    <option value="">Select Room</option>
                    <?php $rs = $conn->query("SELECT room_name FROM rooms"); while($r = $rs->fetch_assoc()) echo "<option value='".$r['room_name']."'>".$r['room_name']."</option>"; ?>
                </select>
            </div>
            <div class="form-group"><label>Check-in Time</label><input type="datetime-local" name="c_in" required></div>
            <div class="form-group"><label>Check-out Time</label><input type="datetime-local" name="c_out" required></div>
            <div class="form-group"><label>Aadhar Front (JPG/PNG)</label><input type="file" name="a_front" accept=".jpg, .jpeg, .png" required></div>
            <div class="form-group"><label>Aadhar Back (JPG/PNG)</label><input type="file" name="a_back" accept=".jpg, .jpeg, .png" required></div>
            <div class="form-group"><button type="submit" name="admin_book_room" class="btn-save">Book & Check-In</button></div>
        </form>
    </div>

    <div class="data-card">
        <h2>➕ Add New Room Category</h2>
        <form method="POST" enctype="multipart/form-data" style="display: flex; gap: 15px; align-items: flex-end; flex-wrap: wrap;">
            <div class="form-group" style="flex: 1.2; min-width: 130px;"><label>Room Name</label><input type="text" name="r_name" required></div>
            <div class="form-group" style="flex: 1; min-width: 100px;"><label>Price (₹)</label><input type="number" name="r_price" required></div>
            <div class="form-group" style="flex: 1; min-width: 100px;"><label>Total (Max 12)</label><input type="number" name="r_total" min="1" max="12" required></div>
            <div class="form-group" style="flex: 1.5; min-width: 180px;"><label>Room Photo (JPG/PNG)</label><input type="file" name="r_image" accept=".jpg, .jpeg, .png" required style="padding: 7px;"></div>
            <div class="form-group" style="flex: 1; min-width: 120px;"><button type="submit" name="add_new_room" class="btn-save">Save Room</button></div>
        </form>
    </div>

    <div class="data-card">
        <h2>🛏️ Manage Existing Rooms</h2>
        <div class="table-responsive">
            <table>
                <tr><th>Room Name</th><th>Price</th><th>Stock</th><th>Action</th></tr>
                <?php $rm = $conn->query("SELECT * FROM rooms"); while($r = $rm->fetch_assoc()): ?>
                <tr>
                    <td><b><?php echo $r['room_name']; ?></b></td>
                    <td>₹<?php echo $r['price']; ?></td>
                    <td><?php echo $r['total_rooms']; ?> Units</td>
                    <td><form method="POST" onsubmit="return confirm('Delete this room?');"><input type="hidden" name="action" value="delete_room"><input type="hidden" name="item_id" value="<?php echo $r['id']; ?>"><button class="action-btn btn-cancel"><i class="fas fa-trash"></i> Delete</button></form></td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>

    <div class="data-card">
        <h2>📋 Guest History & KYC Documents</h2>
        <div class="table-responsive">
            <table>
                <tr><th>Guest Name</th><th>Status</th><th>Actual Time (In/Out)</th><th>KYC Photos</th><th>Actions</th></tr>
                <?php $gs = $conn->query("SELECT * FROM bookings ORDER BY id DESC LIMIT 50"); while($g = $gs->fetch_assoc()): 
                    $bg = '#7f8fa6'; if($g['status'] == 'Confirmed') $bg = '#f39c12'; elseif($g['status'] == 'Checked In') $bg = '#3498db'; elseif($g['status'] == 'Completed') $bg = '#27ae60'; elseif($g['status'] == 'Cancelled') $bg = '#e74c3c';
                ?>
                <tr>
                    <td><b><?php echo $g['guest_name']; ?></b><br><small style="color:var(--slate-gray);"><?php echo $g['aadhar_no']; ?></small></td>
                    <td><span class="status-badge" style="background:<?php echo $bg; ?>;"><?php echo $g['status']; ?></span></td>
                    <td style="color:var(--charcoal);">
                        <small><b>In:</b> <?php echo $g['actual_checkin'] ? date('d M, h:i A', strtotime($g['actual_checkin'])) : "---"; ?><br>
                        <b>Out:</b> <?php echo $g['actual_checkout'] ? date('d M, h:i A', strtotime($g['actual_checkout'])) : "---"; ?></small>
                    </td>
                    <td>
                        <?php if($g['aadhar_front'] != ""): ?>
                            <a href="<?php echo $g['aadhar_front']; ?>" target="_blank" class="action-btn btn-kyc">Front</a> 
                            <a href="<?php echo $g['aadhar_back']; ?>" target="_blank" class="action-btn btn-kyc">Back</a>
                        <?php else: echo "---"; endif; ?>
                    </td>
                    <td style="display: flex; gap: 5px; flex-wrap: wrap;">
                        <?php if($g['status'] == 'Confirmed'): ?>
                            <form method="POST"><input type="hidden" name="action" value="checkin_guest"><input type="hidden" name="item_id" value="<?php echo $g['id']; ?>"><button class="action-btn btn-checkin">Check-in</button></form>
                            <form method="POST" onsubmit="return confirm('Cancel Booking?');"><input type="hidden" name="action" value="cancel_booking"><input type="hidden" name="item_id" value="<?php echo $g['id']; ?>"><button class="action-btn btn-cancel">Cancel</button></form>
                        <?php elseif($g['status'] == 'Checked In'): ?>
                            <form method="POST"><input type="hidden" name="action" value="checkout_guest"><input type="hidden" name="item_id" value="<?php echo $g['id']; ?>"><button class="action-btn btn-checkout">Check-out</button></form>
                            <form method="POST" onsubmit="return confirm('Cancel Stay?');"><input type="hidden" name="action" value="cancel_booking"><input type="hidden" name="item_id" value="<?php echo $g['id']; ?>"><button class="action-btn btn-cancel">Cancel</button></form>
                        <?php else: echo "<span style='color:var(--slate-gray);font-weight:bold;'>Closed</span>"; endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>

</div>

<script>
    const toggleBtn = document.getElementById('theme-toggle');
    const body = document.body;

    // Check saved theme in LocalStorage
    if(localStorage.getItem('theme') === 'dark') {
        body.classList.add('dark-mode');
        toggleBtn.innerHTML = '<i class="fas fa-sun" style="color: #f1c40f;"></i>';
    }

    // Toggle button click event
    toggleBtn.addEventListener('click', () => {
        body.classList.toggle('dark-mode');
        
        if(body.classList.contains('dark-mode')) {
            localStorage.setItem('theme', 'dark');
            toggleBtn.innerHTML = '<i class="fas fa-sun" style="color: #f1c40f;"></i>';
        } else {
            localStorage.setItem('theme', 'light');
            toggleBtn.innerHTML = '<i class="fas fa-moon"></i>';
        }
    });
</script>

</body>
</html>