<?php
require 'db.php';

$username = "Admin";
$password = "01";
$hashed_password = password_hash($password, PASSWORD_DEFAULT);
$role = "admin";

// Pehla check kariye ke Admin pehla thi chhe ke nahi
$check = $conn->query("SELECT id FROM users WHERE username='Admin'");

if($check->num_rows > 0) {
    // Jo hoy toh fkt sacho password update karo
    $conn->query("UPDATE users SET password='$hashed_password', role='admin' WHERE username='Admin'");
    echo "<h2 style='color:green;'>✅ Admin Password Updated Successfully!</h2>";
} else {
    // Jo na hoy toh navo Admin aapo-aap banavi dyo
    $conn->query("INSERT INTO users (username, password, role) VALUES ('$username', '$hashed_password', '$role')");
    echo "<h2 style='color:blue;'>✅ New Admin Account Created Successfully!</h2>";
}

echo "<h3>Have tame login page par jaine niche ni details thi login kari shako chho:</h3>";
echo "<b>ID:</b> Admin<br>";
echo "<b>Password:</b> 01<br><br>";
echo "<a href='login.php' style='padding: 10px 20px; background: #2f3640; color: white; text-decoration: none; border-radius: 5px;'>Go to Login Page</a>";
?>