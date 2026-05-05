<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $mobile = $_POST['mobile'];
    $feedback = $_POST['feedback'];

    $stmt = $conn->prepare("INSERT INTO footer_messages (name, mobile, feedback) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $mobile, $feedback);
    
    if($stmt->execute()) {
        echo "<script>alert('Message sent successfully!'); window.location.href='index.php';</script>";
    } else {
        echo "<script>alert('Error: Message not sent.'); window.location.href='index.php';</script>";
    }
}
?>