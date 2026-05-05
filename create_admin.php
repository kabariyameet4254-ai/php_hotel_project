<?php
require 'db.php';

// Tame magela Username ane Password ahiya set karela chhe
$username = "Admin";
$password = "01"; 

// Password ne secure hash ma ferve chhe (Jethi system aane oalkhi shake)
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Database ma insert karvani query
$stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'admin')");
$stmt->bind_param("ss", $username, $hashed_password);

if($stmt->execute()) {
    echo "<h2 style='color: green;'>✅ Default Admin Created Successfully!</h2>";
    echo "<b>Username:</b> " . $username . "<br>";
    echo "<b>Password:</b> " . $password . "<br><br>";
    echo "<a href='login.php' style='padding: 10px 15px; background: #2f3640; color: white; text-decoration: none; border-radius: 5px;'>Click here to Login</a>";
} else {
    echo "<h2 style='color: red;'>❌ Error: 'Admin' naam no user kadach pehla thi j database ma chhe.</h2>";
}
?>