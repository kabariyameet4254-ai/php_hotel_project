<?php
session_start();
require 'db.php';

// PHPMailer ni files include karvi
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';

$msg = "";

if (isset($_POST['reset_request'])) {
    $email = trim($_POST['email']);

    // Check karo ke email DB ma chhe ke nahi
    $stmt = $conn->prepare("SELECT id, username FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows > 0) {
        $user_data = $res->fetch_assoc();
        $token = bin2hex(random_bytes(32)); 
        
        $mail->Username   = 'kabariyameet4254@gmail.com';
        $mail->Password   = 'llli duml qhwy axny';
        // Token save karo
        $update = $conn->prepare("UPDATE users SET reset_token=? WHERE email=?");
        $update->bind_param("ss", $token, $email);
        $update->execute();

        $reset_link = "http://localhost/hotel_nepture_inn/reset_password.php?token=" . $token;

        // --- PHPMailer SMTP LOGIC ---
        $mail = new PHPMailer(true);

        try {
            // Server settings
            $mail->isSMTP();                                            
            $mail->Host       = 'smtp.gmail.com';                     
            $mail->SMTPAuth   = true;                                   
            
            // AHIYA TAMARU GMAIL ANE APP PASSWORD NAKHO ==========================
            $mail->Username   = 'tamaru.email@gmail.com';   // Tamaru sachu Gmail ID
            $mail->Password   = 'abcd efgh ijkl mnop';      // 16 akshar no App Password (space vagar nakhsho to pan chalse)
            // ====================================================================

            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;         
            $mail->Port       = 587;                                    

            // Recipients
            $mail->setFrom('tamaru.email@gmail.com', 'Neptune Inn Hotel');
            $mail->addAddress($email, $user_data['username']);     // Grahak nu email

            // Content
            $mail->isHTML(true);                                  
            $mail->Subject = 'Password Reset Request - Neptune Inn';
            
            // Email ni Design
            $mail->Body    = "
            <div style='font-family: Arial, sans-serif; max-width: 600px; margin: auto; padding: 20px; border: 1px solid #ddd; border-radius: 10px;'>
                <h2 style='color: #2f3640;'>Neptune Inn Hotel</h2>
                <p>Hello <b>{$user_data['username']}</b>,</p>
                <p>Tamara account no password reset karva mate nicheni link par click karo:</p>
                <div style='text-align: center; margin: 30px 0;'>
                    <a href='{$reset_link}' style='background: #2f3640; color: white; padding: 12px 25px; text-decoration: none; border-radius: 5px; font-weight: bold;'>Reset My Password</a>
                </div>
                <p>Jo tame aa request nathi kari, toh aa email ne ignore karo.</p>
                <hr style='border: none; border-top: 1px solid #eee;' />
                <small style='color: #7f8fa6;'>© 2024 Neptune Inn Hotel. All rights reserved.</small>
            </div>";

            $mail->AltBody = "Reset your password using this link: {$reset_link}";

            $mail->send();
            $msg = "<div class='msg green'>✅ Password reset link tamara email par mokli didhi chhe! (Inbox/Spam check karo)</div>";
        } catch (Exception $e) {
            $msg = "<div class='msg red'>❌ Email mokalva ma bhul: {$mail->ErrorInfo}</div>";
        }

    } else {
        $msg = "<div class='msg red'>❌ Aa Email ID database ma nathi! Sachi detail nakho.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - Neptune Inn</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    <style>
        :root { --charcoal: #2f3640; --off-white: #f4f6f9; --white: #ffffff; --border: #dcdde1; --slate-gray: #7f8fa6; }
        body { background: var(--off-white); display: flex; justify-content: center; align-items: center; height: 100vh; font-family: 'Segoe UI', sans-serif; margin: 0; color: var(--charcoal); }
        .form-container { background: var(--white); padding: 40px; border-radius: 12px; box-shadow: 0 5px 20px rgba(0,0,0,0.04); width: 100%; max-width: 400px; text-align: center; border: 1px solid var(--border); }
        .form-container h2 { margin-top: 0; color: var(--charcoal); font-size: 24px; border-bottom: 2px solid var(--border); padding-bottom: 15px; margin-bottom: 20px; }
        .form-container p { color: var(--slate-gray); font-size: 13px; margin-bottom: 25px; line-height: 1.5; }
        .input-group { text-align: left; margin-bottom: 15px; }
        .input-group label { display: block; font-size: 12px; font-weight: bold; color: var(--slate-gray); margin-bottom: 5px; text-transform: uppercase; }
        .input-group input { width: 100%; padding: 12px 15px; border: 1px solid var(--border); border-radius: 6px; box-sizing: border-box; background: var(--off-white); font-size: 14px; outline: none; transition: 0.3s; }
        .input-group input:focus { border-color: var(--charcoal); }
        .btn-submit { background: var(--charcoal); color: white; border: none; padding: 14px; width: 100%; border-radius: 6px; font-weight: bold; font-size: 14px; cursor: pointer; transition: 0.3s; margin-top: 10px; }
        .btn-submit:hover { background: #1e272e; }
        .msg { padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: left; font-size: 13px; border-left: 5px solid; font-weight: bold; }
        .msg.green { background: #e8f8f5; color: #27ae60; border-color: #27ae60; }
        .msg.red { background: #fdedec; color: #e74c3c; border-color: #e74c3c; }
        .back-link { display: inline-block; margin-top: 25px; color: var(--slate-gray); text-decoration: none; font-size: 13px; font-weight: bold; transition: 0.3s; }
        .back-link:hover { color: var(--charcoal); }
    </style>
</head>
<body>

<div class="form-container">
    <h2><i class="fas fa-lock"></i> Reset Password</h2>
    <p>Please enter your registered Email address. We will send you a secure link to reset your password.</p>
    
    <?php echo $msg; ?>

    <form method="POST">
        <div class="input-group">
            <label>Registered Email</label>
            <input type="email" name="email" placeholder="Enter your email" required>
        </div>
        <button type="submit" name="reset_request" class="btn-submit">Send Reset Link in Mail</button>
    </form>
    
    <a href="login.php" class="back-link"><i class="fas fa-arrow-left"></i> Back to Login</a>
</div>

</body>
</html>