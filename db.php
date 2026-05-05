<?php
$servername = "localhost";
$username = "root"; // Tamaro MySQL username (mota bhage 'root' hoy chhe)
$password = "";     // Tamaro MySQL password (mota bhage khali hoy chhe)
$dbname = "hotel_nepture_inn";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ==========================================
// 🚀 AUTO-UPDATE DATABASE LOGIC (Magic Code)
// ==========================================
// 1. Check karo ke 'bookings' table database ma chhe ke nahi
$check_table = $conn->query("SHOW TABLES LIKE 'bookings'");

if ($check_table && $check_table->num_rows > 0) {
    // 2. Jo table hoy, toh check karo ke 'assigned_room_no' ni column chhe ke nahi
    $check_column = $conn->query("SHOW COLUMNS FROM bookings LIKE 'assigned_room_no'");
    
    // 3. Jo column na male, toh automatic add kari dyo!
    if ($check_column && $check_column->num_rows == 0) {
        $conn->query("ALTER TABLE bookings ADD assigned_room_no VARCHAR(20) DEFAULT 'Pending'");
    }
}
?>