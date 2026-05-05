<?php
session_start();
require 'db.php'; // Tamara database connection ni file
$msg = "";

if (isset($_POST['login'])) {
    $login_id = trim($_POST['login_id']); // Aa variable ma Email ke Mobile number aavshe
    $password = $_POST['password'];

    // Database ma Email ATHVA Mobile match thavo joye
    // Database ma Email ATHVA Mobile match thavo joye
    $stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE username=? OR email=? OR mobile=?");
    $stmt->bind_param("sss", $login_id, $login_id, $login_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        // Password verify karo (Hash password sathe match karshe)
        if (password_verify($password, $user['password']) || $password == $user['password']) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] == 'admin') {
                header("Location: admin_dashboard.php");
            } else {
                header("Location: index.php"); // Grahak mate Home page
            }
            exit;
        } else {
            $msg = "<div class='msg red' style='color: #e74c3c; font-weight: bold; margin-bottom: 15px;'>❌ Incorrect Password!</div>";
        }
    } else {
        $msg = "<div class='msg red' style='color: #e74c3c; font-weight: bold; margin-bottom: 15px;'>❌ No account found with this Email or Mobile Number!</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Hotel Neptune Inn</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    <style>
        /* TAMARI DESIGN EMNAM J RAKHI CHHE */
        :root { --charcoal: #2f3640; --off-white: #f4f6f9; --white: #ffffff; --border: #dcdde1; --slate-gray: #7f8fa6; }
        body { background: linear-gradient(135deg, #fafafa 0%, #fafafa 50%, #e0e0e0 50%, #e0e0e0 100%); display: flex; justify-content: center; align-items: center; height: 100vh; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; color: var(--charcoal); }
        
        .form-container { background: var(--white); padding: 40px 30px; border-radius: 8px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); width: 100%; max-width: 400px; text-align: center; border-top: 4px solid var(--charcoal); position: relative; }
        .form-container h2 { margin: 0 0 5px 0; color: var(--charcoal); font-size: 24px; font-weight: 900; text-transform: uppercase; letter-spacing: 1px; }
        .form-container p { color: var(--slate-gray); font-size: 14px; margin: 0 0 25px 0; font-weight: 500; }
        
        .input-group { text-align: left; margin-bottom: 20px; }
        .input-group label { display: block; font-size: 13px; font-weight: bold; color: var(--charcoal); margin-bottom: 8px; text-transform: uppercase; }
        .input-group input { width: 100%; padding: 14px 15px; border: 1px solid var(--border); border-radius: 4px; box-sizing: border-box; background: #f8f9fa; font-size: 14px; outline: none; transition: 0.3s; }
        .input-group input:focus { border-color: var(--slate-gray); background: var(--white); box-shadow: 0 0 0 3px rgba(127,143,166,0.1); }
        
        .btn-submit { background: var(--charcoal); color: white; border: none; padding: 15px; width: 100%; border-radius: 4px; font-weight: 900; font-size: 14px; cursor: pointer; transition: 0.3s; text-transform: uppercase; letter-spacing: 1px; }
        .btn-submit:hover { background: #1e272e; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(47,54,64,0.2); }

        .auth-links { margin-top: 25px; display: flex; flex-direction: column; gap: 12px; text-align: center; }
        .auth-links a { color: var(--charcoal); text-decoration: none; font-size: 13px; font-weight: bold; transition: 0.3s; }
        .auth-links a:hover { color: var(--slate-gray); }

        .back-home { position: absolute; top: 20px; left: 20px; text-decoration: none; color: var(--slate-gray); font-weight: bold; font-size: 13px; transition: 0.3s; }
        .back-home:hover { color: var(--charcoal); }
    </style>
</head>
<body>

<div class="form-container">
    <a href="index.php" class="back-home">← Home</a>
    <h2>Welcome Back</h2>
    <p>Sign in to your account</p>
    
    <?php echo $msg; ?>

    <form method="POST">
        <div class="input-group">
            <label><i class="fas fa-envelope"></i> Email or Mobile No.</label>
            <input type="text" name="login_id" placeholder="Enter Email or Mobile" required>
        </div>
        
        <div class="input-group">
            <label><i class="fas fa-lock"></i> Password</label>
            <input type="password" name="password" placeholder="••••••••" required>
        </div>

        <button type="submit" name="login" class="btn-submit">Sign In</button>
    </form>
    
    <div class="auth-links">
        <div><span style="color: #7f8fa6;">Don't have an account?</span> <a href="ragistar.php">Create an account</a></div>
        <div><a href="forgot_password.php">Forgot Password?</a></div>
    </div>
</div>

</body>
</html>