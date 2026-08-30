<?php
include 'db.php';
// Security Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: login_student.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Booking History</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
       <style>
        .history-menu {
            display: flex; 
            flex-direction: column; 
            gap: 35px !important; /* Increases the flexbox spacing */
            width: 100%; 
            max-width: 600px; 
            margin: 40px auto; 
            padding: 20px;
        }
        
        /* --- Premium Glass Cards --- */
        .menu-card {
            margin-bottom: 25px !important; /* Forces extra physical space below each card */
            
            background: rgba(255, 255, 255, 0.08) !important;
            backdrop-filter: blur(15px) !important;
            -webkit-backdrop-filter: blur(15px) !important;
            border: 1px solid rgba(255, 255, 255, 0.15) !important;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.25) !important;
            
            padding: 30px; border-radius: 12px;
            text-decoration: none;
            display: flex; align-items: center; justify-content: space-between;
            transition: all 0.3s ease; 
        }
        
        .menu-card:hover { 
            transform: translateY(-5px); 
            background: rgba(255, 255, 255, 0.15) !important; 
        }
        
        .menu-icon { font-size: 2.2rem; margin-right: 20px; width: 50px; text-align: center; }
        
        /* Highly readable white/silver text */
        .menu-text h3 { margin: 0; font-size: 1.25rem; color: #ffffff !important; text-shadow: 0 1px 3px rgba(0,0,0,0.5); }
        .menu-text p { margin: 5px 0 0; color: #d0d5db !important; font-size: 0.95rem; }
        
        /* Vibrant status accents */
        .c-active { border-left: 5px solid #28a745 !important; }
        .c-completed { border-left: 5px solid #007bff !important; }
        .c-cancelled { border-left: 5px solid #dc3545 !important; }
    </style>
    </style>
</head>
<body>

    <nav>
        <div class="logo"><i class="fas fa-bus-alt"></i> Green Shuttle</div>
        <div class="nav-links">
            <a href="student_home.php"><i class="fas fa-arrow-left"></i> Dashboard</a>
            <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </nav>

    <div class="container" style="flex-direction: column;">
        <h2 style="margin-top: 20px; color: #ffffff; text-shadow: 0 2px 4px rgba(0,0,0,0.5);">📂 Booking History</h2>
        
        <div class="history-menu">
            <a href="history_active.php" class="menu-card c-active">
                <div style="display: flex; align-items: center;">
                    <div class="menu-icon" style="color: #28a745;"><i class="fas fa-ticket-alt"></i></div>
                    <div class="menu-text">
                        <h3>Active Bookings</h3>
                        <p>View and manage upcoming trips</p>
                    </div>
                </div>
                <i class="fas fa-chevron-right" style="color: #ccc;"></i>
            </a>

            <a href="history_completed.php" class="menu-card c-completed">
                <div style="display: flex; align-items: center;">
                    <div class="menu-icon" style="color: #007bff;"><i class="fas fa-check-circle"></i></div>
                    <div class="menu-text">
                        <h3>Completed Bookings</h3>
                        <p>Rate drivers & view past trips</p>
                    </div>
                </div>
                <i class="fas fa-chevron-right" style="color: #ccc;"></i>
            </a>

            <a href="history_cancelled.php" class="menu-card c-cancelled">
                <div style="display: flex; align-items: center;">
                    <div class="menu-icon" style="color: #dc3545;"><i class="fas fa-ban"></i></div>
                    <div class="menu-text">
                        <h3>Cancelled Bookings</h3>
                        <p>View cancelled history</p>
                    </div>
                </div>
                <i class="fas fa-chevron-right" style="color: #ccc;"></i>
            </a>
        </div>
    </div>

</body>
</html>