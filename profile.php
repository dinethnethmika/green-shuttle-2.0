<?php
include 'db.php';

// Security Check (Fixed to match your unified login)
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['user_id'];

// --- GET STUDENT INFO ---
$sql = "SELECT * FROM students WHERE id='$student_id'";
$result = $conn->query($sql);
$user = $result->fetch_assoc();

// Fallback values if empty (Secured with htmlspecialchars)
$mobile = !empty($user['mobile_number']) ? htmlspecialchars($user['mobile_number']) : "Not Set";
$email = !empty($user['email']) ? htmlspecialchars($user['email']) : "Not Set";
$faculty = !empty($user['faculty']) ? htmlspecialchars($user['faculty']) : "Not Set";
$batch = !empty($user['batch']) ? htmlspecialchars($user['batch']) : "Not Set";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>My Profile</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        /* --- PREMIUM GLASS CARD --- */
        .profile-card {
            width: 100%; 
            max-width: 600px; 
            background: rgba(255, 255, 255, 0.08) !important;
            backdrop-filter: blur(20px) !important;
            -webkit-backdrop-filter: blur(20px) !important;
            border: 1px solid rgba(255, 255, 255, 0.15) !important;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3) !important;
            border-radius: 15px;
            overflow: hidden;
            animation: fadeInPage 0.6s ease-out forwards;
            margin: 40px auto;
        }

        /* --- HEADER & AVATAR --- */
        .profile-header {
            text-align: center;
            padding: 40px 20px 30px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            background: rgba(0, 0, 0, 0.2);
        }

        .profile-img {
            width: 110px; height: 110px;
            border-radius: 50%;
            background: rgba(40, 167, 69, 0.15);
            display: flex; align-items: center; justify-content: center;
            color: #28a745; font-size: 45px;
            margin: 0 auto 20px;
            border: 2px solid rgba(40, 167, 69, 0.4);
            box-shadow: 0 0 25px rgba(40, 167, 69, 0.3);
        }

        .profile-header h2 { color: #ffffff; margin: 0 0 5px 0; font-size: 1.8rem; text-shadow: 0 2px 4px rgba(0,0,0,0.5); }
        .profile-header p { color: #2ecc71; margin: 0; font-weight: 600; font-size: 1rem; letter-spacing: 1px; text-transform: uppercase; }

        /* --- INFO ROWS --- */
        .info-list { padding: 10px 30px 30px 30px; }
        
        .info-row {
            display: flex; justify-content: space-between; align-items: center;
            padding: 18px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        .info-row:last-child { border-bottom: none; }
        
        .info-label { 
            font-weight: 500; 
            color: #a0aab5; 
            display: flex; align-items: center; gap: 10px;
        }
        .info-label i { color: #28a745; width: 20px; text-align: center; }
        
        .info-value { color: #ffffff; font-weight: 500; text-align: right; }

        /* --- FOOTER BUTTON --- */
        .profile-footer {
            text-align: center; 
            padding: 25px; 
            background: rgba(0, 0, 0, 0.25);
            border-top: 1px solid rgba(255, 255, 255, 0.05);
        }
        
        .btn-edit {
            background: rgba(255, 255, 255, 0.1); 
            color: white; 
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 12px 30px; 
            border-radius: 8px; 
            font-size: 1rem; font-weight: 600; 
            cursor: pointer; 
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            display: inline-flex; align-items: center; gap: 8px;
        }
        
        .btn-edit:hover { 
            background: rgba(255, 255, 255, 0.2); 
            transform: translateY(-2px); 
        }
    </style>
</head>
<body>

    <nav>
        <div class="logo"><i class="fas fa-bus-alt" style="color:#28a745; margin-right:8px;"></i> Green Shuttle</div>
        <div class="nav-links">
            <a href="student_home.php"><i class="fas fa-arrow-left"></i> Dashboard</a>
            <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </nav>

    <div class="container" style="flex-direction: column; align-items: center; padding: 0 15px;">
        
        <div class="profile-card">
            
            <div class="profile-header">
                <div class="profile-img">
                    <i class="fas fa-user-graduate"></i>
                </div>
                <h2><?php echo htmlspecialchars($user['name']); ?></h2>
                <p>Student Account</p>
            </div>

            <div class="info-list">
                <div class="info-row">
                    <span class="info-label"><i class="fas fa-id-card"></i> Student ID</span>
                    <span class="info-value"><?php echo htmlspecialchars($user['student_id']); ?></span>
                </div>

                <div class="info-row">
                    <span class="info-label"><i class="fas fa-envelope"></i> Email</span>
                    <span class="info-value"><?php echo $email; ?></span>
                </div>

                <div class="info-row">
                    <span class="info-label"><i class="fas fa-phone-alt"></i> Mobile</span>
                    <span class="info-value"><?php echo $mobile; ?></span>
                </div>
                
                <div class="info-row">
                    <span class="info-label"><i class="fas fa-university"></i> Faculty</span>
                    <span class="info-value"><?php echo $faculty; ?></span>
                </div>

                <div class="info-row">
                    <span class="info-label"><i class="fas fa-users"></i> Batch</span>
                    <span class="info-value"><?php echo $batch; ?></span>
                </div>

                <div class="info-row">
                    <span class="info-label"><i class="fas fa-lock"></i> Password</span>
                    <span class="info-value" style="letter-spacing: 2px;">••••••••</span>
                </div>
            </div>

            <div class="profile-footer">
                <button onclick="alert('Profile editing is currently locked. Please contact the Admin to update your details.')" class="btn-edit">
                    <i class="fas fa-user-edit"></i> Edit Profile
                </button>
            </div>

        </div>

    </div>

</body>
</html>