<?php
include 'db.php';

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $found = false; 

    // 1. CHECK ADMIN
    if (!$found) {
        $sql_admin = "SELECT * FROM admins WHERE email='$email' AND password='$password'";
        $res_admin = $conn->query($sql_admin);
        if ($res_admin->num_rows > 0) {
            $row = $res_admin->fetch_assoc();
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['role'] = 'admin';
            $_SESSION['name'] = $row['username'];
            header("Location: admin_dashboard.php");
            exit();
        }
    }

    // 2. CHECK DRIVER (Integrated Logic)
    if (!$found) {
        $sql_driver = "SELECT * FROM drivers WHERE email='$email' AND password='$password'";
        $res_driver = $conn->query($sql_driver);

        if ($res_driver->num_rows > 0) {
            $row = $res_driver->fetch_assoc();
            $found = true; 

            // --- STATUS CHECK ---
            if ($row['status'] == 'pending') {
                $error = "<i class='fas fa-hourglass-half'></i> <b>Account Pending</b><br>Please wait for Admin approval.";
            } 
            elseif ($row['status'] == 'rejected') {
                $error = "<i class='fas fa-times-circle'></i> <b>Application Rejected</b><br>Contact support.";
            } 
            else {
                // SUCCESS: Log them in
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['role'] = 'driver';
                $_SESSION['name'] = $row['name'];
                header("Location: driver_dashboard.php");
                exit();
            }
        }
    }

    // 3. CHECK STUDENT
    if (!$found) {
        $sql_student = "SELECT * FROM students WHERE email='$email' AND password='$password'";
        $res_student = $conn->query($sql_student);

        if ($res_student->num_rows > 0) {
            $row = $res_student->fetch_assoc();
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['role'] = 'student';
            $_SESSION['name'] = $row['name'];
            header("Location: loading.php");
            exit();
        }
    }

    // If we get here, no match was found
    if (!isset($error)) {
        $error = "<i class='fas fa-exclamation-circle'></i> Invalid Email or Password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Green Shuttle Login</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        /* --- UNIFIED DARK THEME --- */
        body {
            background: linear-gradient(rgba(15, 20, 25, 0.65), rgba(15, 20, 25, 0.75)), url('bus-bg.jpg') no-repeat center center fixed !important;
            background-size: cover !important;
            width: 100%; min-height: 100vh; margin: 0; padding: 0;
            font-family: 'Poppins', 'Segoe UI', sans-serif;
            display: flex; flex-direction: column;
            color: #ffffff;
        }

        /* --- GLASS NAVBAR --- */
        nav { 
            padding: 20px 30px; 
            background: rgba(40, 167, 69, 0.15) !important; 
            backdrop-filter: blur(15px); 
            -webkit-backdrop-filter: blur(15px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1); 
            display: flex; justify-content: space-between; align-items: center; 
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
        }
        
        .logo { font-size: 1.4rem; color: #ffffff; font-weight: 700; text-shadow: 0 2px 4px rgba(0,0,0,0.5); }
        .nav-links a { color: #ffffff; text-decoration: none; font-weight: 500; transition: color 0.3s; }
        .nav-links a:hover { color: #28a745; }

        /* --- PREMIUM GLASS LOGIN CARD --- */
        .login-wrapper { flex-grow: 1; display: flex; justify-content: center; align-items: center; padding: 20px; }
        
        .card { 
            width: 100%; max-width: 420px; 
            background: rgba(255, 255, 255, 0.08) !important; 
            backdrop-filter: blur(20px); 
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.15) !important; 
            padding: 40px; 
            border-radius: 15px; 
            box-shadow: 0 15px 35px rgba(0,0,0,0.3); 
            text-align: center; 
            animation: fadeInPage 0.6s ease-out forwards;
        }

        .icon-circle {
            background: rgba(40, 167, 69, 0.2); 
            width: 70px; height: 70px; 
            border-radius: 50%; 
            display: inline-flex; align-items: center; justify-content: center; 
            margin-bottom: 20px;
            border: 1px solid rgba(40, 167, 69, 0.3);
            box-shadow: 0 4px 15px rgba(40, 167, 69, 0.2);
        }

        .card h2 { color: #ffffff; margin: 0; font-size: 2rem; font-weight: 600; text-shadow: 0 2px 4px rgba(0,0,0,0.5); }
        .card p.subtitle { color: #d0d5db; font-size: 0.95rem; margin-top: 5px; margin-bottom: 25px; }

        /* --- ENHANCED FORM INPUTS --- */
        .form-group label {
            font-size: 0.9rem; font-weight: 500; color: #ffffff; 
            display: block; margin-bottom: 8px; text-shadow: 0 1px 3px rgba(0,0,0,0.5);
        }
        
        .form-control { 
            transition: all 0.3s ease !important; 
            background: rgba(15, 20, 25, 0.65) !important; 
            border: 1px solid rgba(255, 255, 255, 0.2) !important; 
            color: #ffffff !important; 
            padding: 14px 15px !important;
            border-radius: 8px;
            width: 100%;
            box-sizing: border-box;
            margin-bottom: 20px;
        }
        .form-control::placeholder { color: rgba(255,255,255,0.4); }
        .form-control:focus { outline: none !important; border-color: #28a745 !important; box-shadow: 0 0 12px rgba(40, 167, 69, 0.5) !important; background: rgba(15, 20, 25, 0.85) !important; }

        /* --- BUTTONS --- */
        .btn-success {
            background: #28a745; color: white; border: none; padding: 14px; 
            border-radius: 8px; font-size: 1.05rem; font-weight: 600; width: 100%; 
            cursor: pointer; transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
        }
        .btn-success:hover { background: #218838; transform: translateY(-3px); box-shadow: 0 8px 20px rgba(40, 167, 69, 0.4); }

        .btn-register { 
            background: rgba(255, 255, 255, 0.1); color: white; padding: 12px; 
            text-decoration: none; border-radius: 8px; display: block; width: 100%; 
            font-weight: 500; transition: all 0.3s; border: 1px solid rgba(255, 255, 255, 0.2);
            box-sizing: border-box;
        }
        .btn-register:hover { background: rgba(255, 255, 255, 0.2); transform: translateY(-2px); }

        /* --- PREMIUM ERROR MESSAGE --- */
        .error-alert {
            background: rgba(220, 53, 69, 0.15); 
            border-left: 4px solid #dc3545;
            color: #ff6b6b; 
            padding: 12px 15px; 
            border-radius: 5px; 
            margin-bottom: 25px; 
            font-size: 0.9rem;
            text-align: left;
            line-height: 1.4;
        }
        
        @keyframes fadeInPage { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body>

    <nav>
        <div class="logo">
            <i class="fas fa-bus-alt" style="color:#28a745; margin-right: 8px;"></i>Green Shuttle
        </div>
        <div class="nav-links">
            <a href="about.php"><i class="fas fa-info-circle"></i> About</a>
        </div>
    </nav>

    <div class="login-wrapper">
        <div class="card">
            <div class="icon-circle">
                <i class="fas fa-fingerprint" style="font-size:32px; color:#2ecc71;"></i>
            </div>
            <h2>Welcome Back</h2>
            <p class="subtitle">Securely login to your dashboard</p>
            
            <?php if(isset($error)) echo "<div class='error-alert'>$error</div>"; ?>
            
            <form method="POST">
                <div class="form-group" style="text-align:left;">
                    <label>Email Address</label>
                    <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
                </div>
                
                <div class="form-group" style="text-align:left;">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
                
                <button type="submit" name="login" class="btn-success"><i class="fas fa-sign-in-alt" style="margin-right: 8px;"></i> Login</button>
            </form>
            
            <div style="margin-top: 30px; padding-top: 25px; border-top: 1px solid rgba(255,255,255,0.1);">
                <p style="color: #a0aab5; font-size: 0.9rem; margin-bottom: 15px;">Want to join our fleet?</p>
                <a href="register_driver.php" class="btn-register">
                    <i class="fas fa-user-plus" style="margin-right: 8px;"></i> Register as a Driver
                </a>
            </div>
        </div>
    </div>

</body>
</html>