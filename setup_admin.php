<?php
require 'db.php'; // Database connection

$username = "Admin";
$password = "neptune";

// 1. Ekdam perfect PHP thi password hash banavo
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// 2. Juna badha khota admin accounts delete kari nakhiye jethi duplicate error na aave
$conn->query("DELETE FROM users WHERE role='admin' OR username='Admin' OR username='admin'");

// 3. Navo ekdam fresh Admin account insert kariye (Tamara tables na columns mujab)
$sql = "INSERT INTO users (name, email, mobile, username, password, role) 
        VALUES ('Master Admin', 'admin@neptuneinn.com', '9876543210', ?, ?, 'admin')";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $username, $hashed_password);

if ($stmt->execute()) {
    echo "<div style='font-family:sans-serif; text-align:center; margin-top:50px;'>";
    echo "<h1 style='color:green;'>✅ Admin Account Successfully Created!</h1>";
    echo "<h3>ID: <b>Admin</b></h3>";
    echo "<h3>Password: <b>neptune</b></h3>";
    echo "<br><a href='admin_login.php' style='padding:10px 20px; background:#2f3640; color:white; text-decoration:none; border-radius:5px;'>Go to Admin Login</a>";
    echo "</div>";
} else {
    echo "<h1>❌ Error Setup: " . $conn->error . "</h1>";
}
?>