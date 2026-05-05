<?php
require 'db.php';
$msg = "";

// URL mathi token lavo
$token = $_GET['token'] ?? '';

// Jo link ma token na hoy toh page bandh kari dyo
if (empty($token)) {
    die("<h2 style='text-align:center; color:red; margin-top:50px;'>Invalid or Broken Reset Link!</h2>");
}

if (isset($_POST['update_password'])) {
    $new_pass = $_POST['new_pass'];

    // Password na niyam check karo (1 Capital, 1 Special character)
    if (!preg_match('/[A-Z]/', $new_pass) || !preg_match('/[^a-zA-Z0-9]/', $new_pass)) {
        $msg = "<div class='msg red'>⚠️ Password must have 1 Capital & 1 Special Character.</div>";
    } else {
        $hashed = password_hash($new_pass, PASSWORD_DEFAULT);
        
        // Database ma password update karo ane token delete (NULL) kari dyo jethi link fari use na thay
        $stmt = $conn->prepare("UPDATE users SET password=?, reset_token=NULL WHERE reset_token=?");
        $stmt->bind_param("ss", $hashed, $token);
        $stmt->execute();

        if ($stmt->affected_rows > 0) {
            $msg = "<div class='msg green'>✅ Password Successfully Updated!<br><br><a href='login.php' style='color:#27ae60; font-weight:bold; text-decoration:underline;'>Click Here to Login</a></div>";
        } else {
            $msg = "<div class='msg red'>❌ Invalid Token or Link has Expired.</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Set New Password - Neptune Inn</title>
    <style>
        :root { --charcoal: #2f3640; --off-white: #f4f6f9; --white: #ffffff; --border: #dcdde1; --slate-gray: #7f8fa6; }
        body { background: var(--off-white); display: flex; justify-content: center; align-items: center; height: 100vh; font-family: 'Segoe UI', sans-serif; margin: 0; }
        .form-container { background: var(--white); padding: 40px; border-radius: 12px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); width: 100%; max-width: 400px; text-align: center; border: 1px solid var(--border); }
        .form-container h2 { margin-top: 0; color: var(--charcoal); }
        .form-container p { color: var(--slate-gray); font-size: 14px; margin-bottom: 20px; }
        input { width: 100%; padding: 12px; margin-bottom: 15px; border: 1px solid var(--border); border-radius: 6px; box-sizing: border-box; background: var(--off-white); outline: none; }
        input:focus { border-color: var(--slate-gray); }
        .btn-submit { background: #27ae60; color: white; border: none; padding: 12px; width: 100%; border-radius: 6px; font-weight: bold; cursor: pointer; transition: 0.3s; }
        .btn-submit:hover { background: #219150; }
        .msg { padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: left; font-size: 14px; border-left: 5px solid; }
        .msg.green { background: #e8f8f5; color: #27ae60; border-color: #27ae60; }
        .msg.red { background: #fdedec; color: #e74c3c; border-color: #e74c3c; }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Create New Password</h2>
    <p>Please enter your new strong password below.</p>
    
    <?php echo $msg; ?>

    <form method="POST">
        <input type="password" name="new_pass" placeholder="New Password (1 Cap, 1 Special)" required>
        <button type="submit" name="update_password" class="btn-submit">Save New Password</button>
    </form>
</div>

</body>
</html>