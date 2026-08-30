<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check Login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: login.php");
    exit();
}

// Optimization: Fetch name directly from the session instead of querying the database.
// This makes the backend execution virtually instantaneous.
$student_name = isset($_SESSION['name']) ? $_SESSION['name'] : "Student";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome Back</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* --- UNIFIED DARK THEME --- */
        body {
            background: linear-gradient(rgba(15, 20, 25, 0.8), rgba(15, 20, 25, 0.9)), url('bus-bg.jpg') no-repeat center center fixed !important;
            background-size: cover !important;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            font-family: 'Poppins', 'Segoe UI', sans-serif;
            color: #ffffff;
            overflow: hidden;
        }

        /* --- PREMIUM GLASS CARD --- */
        .welcome-container {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.4);
            padding: 50px 40px;
            border-radius: 20px;
            text-align: center;
            width: 90%;
            max-width: 400px;
            animation: cardFloat 1.5s ease-out forwards;
        }

        @keyframes cardFloat { 
            0% { opacity: 0; transform: translateY(30px) scale(0.95); } 
            100% { opacity: 1; transform: translateY(0) scale(1); } 
        }

        /* --- TYPOGRAPHY & ICON --- */
        /* --- TYPOGRAPHY & ICON --- */
        .user-avatar {
            font-size: 3.5rem;
            color: #28a745;
            margin-bottom: 15px;
            display: inline-block;
            animation: driveBus 1.8s infinite ease-in-out;
        }

        /* Simulates a bus driving in, bouncing slightly on the road, and driving off */
        @keyframes driveBus {
            0% { transform: translateX(-40px); opacity: 0; }
            20% { transform: translateX(-15px) rotate(-3deg); opacity: 1; }
            50% { transform: translateX(0) rotate(0deg) translateY(-4px); opacity: 1; }
            80% { transform: translateX(15px) rotate(3deg); opacity: 1; }
            100% { transform: translateX(40px); opacity: 0; }
        }

        h1 { margin: 0 0 10px 0; font-size: 1.8rem; font-weight: 600; text-shadow: 0 2px 5px rgba(0,0,0,0.5); }
        p { margin: 0 0 30px 0; font-size: 1rem; color: #a0aab5; }

        /* --- SLEEK PROGRESS BAR --- */
        .progress-container {
            width: 100%;
            height: 6px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            overflow: hidden;
            position: relative;
        }

        .progress-bar {
            height: 100%;
            width: 0%;
            background: #28a745;
            border-radius: 10px;
            box-shadow: 0 0 10px #28a745;
            animation: fillBar 1.3s cubic-bezier(0.25, 0.8, 0.25, 1) forwards;
        }

        @keyframes fillBar { 
            0% { width: 0%; } 
            100% { width: 100%; } 
        }
    </style>
    
    <script>
        // Redirect seamlessly as soon as the progress bar finishes (1.5 seconds)
        setTimeout(function() {
            window.location.href = "student_home.php";
        }, 1500);
    </script>
</head>
<body>

    <div class="welcome-container">
        <div class="user-avatar"><i class="fas fa-bus"></i></div>
        <h1>Welcome, <?php echo htmlspecialchars($student_name); ?>!</h1>
        <p>Loading your dashboard...</p>
        
        <div class="progress-container">
            <div class="progress-bar"></div>
        </div>
    </div>

</body>
</html>