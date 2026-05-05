<?php
session_start();
require 'db.php'; // Database connection file
$msg = "";

if (isset($_POST['admin_login'])) {
    $username = trim($_POST['username']);
    $pass_input = $_POST['password'];
    
    // Array error ne aatkavva mate
    $password = is_array($pass_input) ? $pass_input[0] : $pass_input;
    $password = (string) $password;

    // Database ma fkt 'admin' role vala ne j shodhavanu logic
    $stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE username=? AND role='admin'");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        if (password_verify($password, $user['password'])) {
            // Admin sessions set karo
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = 'admin';

            // Login thaya pachi sidha dashboard par moklo
            header("Location: admin_dashboard.php");
            exit;
        } else {
            $msg = "<div class='error-msg'>❌ Incorrect Password!</div>";
        }
    } else {
        $msg = "<div class='error-msg'>❌ Invalid Admin ID or Access Denied!</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Portal - Hotel Neptune Inn</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    <style>
        /* --- Premium Color Palette --- */
        :root {
            --bg-color: #f8f9fa; /* Off-White */
            --primary: #2f3640;  /* Charcoal Gray */
            --accent: #fd79a8;   /* Baby Pink */
            --white: #ffffff;
            --border: #dcdde1;
        }

        body {
            margin: 0;
            background-color: var(--bg-color);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* --- Animations --- */
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* --- Admin Card Design --- */
        .admin-card {
            background: var(--white);
            padding: 40px 35px;
            border-radius: 12px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 380px;
            text-align: center;
            border-top: 6px solid var(--primary);
            animation: slideDown 0.6s ease-out forwards;
        }

        .admin-icon {
            font-size: 55px;
            color: var(--primary);
            margin-bottom: 10px;
        }

        .admin-card h2 {
            margin: 0 0 5px 0;
            color: var(--primary);
            font-size: 26px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .admin-card p {
            color: #7f8fa6;
            font-size: 14px;
            margin-bottom: 25px;
            font-weight: 600;
        }

        /* --- Form Inputs --- */
        .form-group {
            text-align: left;
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            color: var(--primary);
            margin-bottom: 8px;
            text-transform: uppercase;
        }

        .form-group input {
            width: 100%;
            padding: 14px;
            border: 1px solid var(--border);
            border-radius: 6px;
            background: #fdfdfd;
            font-size: 14px;
            outline: none;
            transition: 0.3s;
            box-sizing: border-box;
        }

        .form-group input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 8px rgba(253, 121, 168, 0.2);
        }

        /* --- Login Button --- */
        .btn-login {
            background: var(--primary);
            color: var(--white);
            border: none;
            padding: 15px;
            width: 100%;
            border-radius: 6px;
            font-weight: 900;
            font-size: 15px;
            cursor: pointer;
            transition: 0.3s;
            text-transform: uppercase;
            letter-spacing: 1.5px;
        }

        .btn-login:hover {
            background: var(--accent);
            box-shadow: 0 5px 15px rgba(253, 121, 168, 0.4);
            transform: translateY(-2px);
        }

        /* --- Utilities --- */
        .error-msg {
            background: #fdedec;
            color: #e74c3c;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 13px;
            font-weight: bold;
            border-left: 4px solid #e74c3c;
        }

        .back-link {
            display: inline-block;
            margin-top: 25px;
            color: #7f8fa6;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            transition: 0.3s;
        }

        .back-link:hover {
            color: var(--accent);
        }
    </style>
</head>
<body>

    <div class="admin-card">
        <i class="fas fa-user-shield admin-icon"></i>
        <h2>Admin Portal</h2>
        <p>Restricted Access Only</p>
        
        <?php echo $msg; ?>

        <form method="POST">
            <div class="form-group">
                <label>Admin ID</label>
                <input type="text" name="username" placeholder="Enter Admin ID" required>
            </div>
            
            <div class="form-group">
                <label>Secret Password</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>

            <button type="submit" name="admin_login" class="btn-login">Secure Login</button>
        </form>

        <a href="index.php" class="back-link"><i class="fas fa-arrow-left"></i> Return to Website</a>
    </div>

</body>
</html>