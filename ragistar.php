<?php
session_start();
require 'db.php'; 

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' || isset($_POST['submit'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']); 
    $mobile = trim($_POST['mobile']); // NAVU: Mobile receive karyo
    $password = $_POST['password'];
    $role = 'user'; 

    if (strlen($password) < 6 || !preg_match('/[A-Z]/', $password) || !preg_match('/[^a-zA-Z0-9]/', $password)) {
        $message = "<div class='error-msg animate__animated animate__shakeX' style='color: #e74c3c; font-size: 13px; font-weight: bold; margin-bottom: 15px; background: #fdedec; padding: 10px; border-radius: 5px; text-align: left;'>⚠️ Password ma minimum 6 chars, 1 Capital ane 1 Special character farajiyat chhe!</div>";
    } else {
        // Check karo ke Username, Email ke Mobile pehla thi register toh nathi ne?
        $check_user = $conn->prepare("SELECT id FROM users WHERE username=? OR email=? OR mobile=?");
        $check_user->bind_param("sss", $username, $email, $mobile);
        $check_user->execute();
        
        if ($check_user->get_result()->num_rows > 0) {
            $message = "<div class='error-msg animate__animated animate__shakeX' style='color: #e74c3c; font-size: 13px; font-weight: bold; margin-bottom: 15px; background: #fdedec; padding: 10px; border-radius: 5px; text-align: left;'>⚠️ Aa Username, Email ke Mobile pehla thi j register chhe!</div>";
        } else {
            $hashed_pwd = password_hash($password, PASSWORD_DEFAULT);
            
            // Database ma Email ane Mobile banne insert karo
            $stmt = $conn->prepare("INSERT INTO users (username, email, mobile, password, role) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $username, $email, $mobile, $hashed_pwd, $role);
            
            if ($stmt->execute()) {
                $message = "<div class='success-msg animate__animated animate__bounceIn' style='color: #27ae60; font-size: 13px; font-weight: bold; margin-bottom: 15px; background: #e8f8f5; padding: 10px; border-radius: 5px; text-align: left;'>🎉 Registration successful! <a href='login.php' style='color: #2f3640;'>Login Here</a></div>";
            } else {
                $message = "<div class='error-msg' style='color: red;'>Error: Database connection failed.</div>";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account - Hotel Neptune Inn</title>
    <link rel="stylesheet" href="css/style.css"> 
    <style>
        /* =========================================
           PREMIUM REGISTER PAGE DESIGN
           ========================================= */
        body {
            /* Background fari thi ahiya aapi didhu chhe jethi header vagar pan design sarakhi rahe */
            background: linear-gradient(135deg, #fafafa 0%, #fafafa 50%, #e0e0e0 50%, #e0e0e0 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            color: #2d3436;
        }

        .auth-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .auth-card {
            background: #ffffff;
            width: 100%;
            max-width: 450px; /* Register form ma thodi vadhu jagya joye tethi 450px */
            padding: 40px 30px;
            border-radius: 8px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            border-top: 4px solid #2f3640; /* Dark Charcoal Border */
            text-align: center;
            position: relative;
        }

        .auth-title {
            color: #2f3640;
            font-size: 24px;
            font-weight: 900;
            margin: 0 0 5px 0;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .auth-subtitle {
            color: #7f8fa6;
            font-size: 14px;
            margin: 0 0 30px 0;
            font-weight: 500;
        }

        .input-group {
            text-align: left;
            margin-bottom: 20px;
        }

        .input-group label {
            display: block;
            color: #2f3640;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 8px;
            text-transform: uppercase;
        }

        .input-group input {
            width: 100%;
            padding: 14px 15px;
            background: #f8f9fa;
            border: 1px solid #dcdde1;
            border-radius: 4px;
            font-size: 14px;
            color: #2f3640;
            box-sizing: border-box;
            transition: all 0.3s ease;
        }

        .input-group input:focus {
            border-color: #7f8fa6;
            background: #ffffff;
            outline: none;
            box-shadow: 0 0 0 3px rgba(127, 143, 166, 0.1);
        }

        .auth-btn {
            width: 100%;
            padding: 15px;
            background: #2f3640;
            color: #ffffff;
            border: none;
            border-radius: 4px;
            font-size: 14px;
            font-weight: 900;
            cursor: pointer;
            transition: 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 10px;
        }

        .auth-btn:hover {
            background: #1e272e;
            box-shadow: 0 5px 15px rgba(47, 54, 64, 0.2);
            transform: translateY(-2px);
        }

        .auth-links {
            margin-top: 25px;
            font-size: 13px;
            color: #636e72;
        }

        .auth-links a {
            color: #2f3640;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
            border-bottom: 1px solid transparent;
        }

        .auth-links a:hover {
            color: #7f8fa6;
            border-bottom: 1px solid #7f8fa6;
        }

        /* Upar daabi baju 'Back to Home' nu button */
        .back-home {
            position: absolute;
            top: 20px;
            left: 20px;
            text-decoration: none;
            color: #7f8fa6;
            font-weight: bold;
            font-size: 13px;
            transition: 0.3s;
        }
        .back-home:hover {
            color: #2f3640;
        }
    </style>
</head>
<body>

    <div class="auth-wrapper">
        <div class="auth-card">
            
            <a href="index.php" class="back-home">← Home</a>

            <h2 class="auth-title">Create Account</h2>
            <p class="auth-subtitle">Join Hotel Neptune Inn</p>

            <?php if($message != "") echo $message; ?>

            <form method="POST" action="">
                <div class="input-group">
                    <label>Full Name</label>
                    <input type="text" name="name" placeholder="Ex: Rahul Sharma" required>
                </div>
                
                <div class="input-group">
                    <label>Mobile Number</label>
                    <input type="text" name="mobile" placeholder="10-Digit Number" required pattern="[0-9]{10}">
                </div>

                <div class="input-group">
                    <label>Email Address</label>
                    <input type="email" name="email" placeholder="yourname@email.com" required>
                </div>

                <div class="input-group">
                    <label>Username / User ID</label>
                    <input type="text" name="username" placeholder="Choose a username" required>
                </div>

                <div class="input-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="••••••••" required>
                </div>

                <button type="submit" name="submit" class="auth-btn">Register Now</button>
            </form>

            <div class="auth-links">
                Already have an account? <a href="login.php">Sign In Here</a>
            </div>
            
        </div>
    </div>

</body>
</html>