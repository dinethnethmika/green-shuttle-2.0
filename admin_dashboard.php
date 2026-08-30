<?php
include 'db.php';

// Security Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// --- FETCH STATS ---
// 1. Total Active Drivers (Only approved ones)
$total_drivers = $conn->query("SELECT count(*) as c FROM drivers WHERE status='active'")->fetch_assoc()['c'];

// 2. Pending Approvals (New applicants waiting)
$pending_query = $conn->query("SELECT count(*) as c FROM drivers WHERE status='pending'");
$total_pending = ($pending_query) ? $pending_query->fetch_assoc()['c'] : 0;

// 3. Students & Bookings
$total_students = $conn->query("SELECT count(*) as c FROM students")->fetch_assoc()['c'];
$total_bookings = $conn->query("SELECT count(*) as c FROM bookings")->fetch_assoc()['c'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        /* --- UNIFIED DARK THEME --- */
        body {
            background: linear-gradient(rgba(15, 20, 25, 0.8), rgba(15, 20, 25, 0.9)), url('bus-bg.jpg') no-repeat center center fixed !important;
            background-size: cover !important;
            font-family: 'Poppins', 'Segoe UI', sans-serif;
            color: #ffffff;
            margin: 0;
            padding: 0;
        }

        /* --- GLASS NAVBAR & INPUT OPTIONS --- */
        .admin-nav { 
            background: rgba(0, 0, 0, 0.4) !important; 
            backdrop-filter: blur(15px); 
            -webkit-backdrop-filter: blur(15px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1); 
            padding: 15px 30px; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        
        .admin-nav .logo {
            font-size: 1.4rem; font-weight: 700; text-shadow: 0 2px 4px rgba(0,0,0,0.5); display: flex; align-items: center; gap: 10px;
        }

        .nav-actions {
            display: flex; gap: 15px; flex-wrap: wrap;
        }

        /* Upgraded Navigation Buttons */
        .nav-btn {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #ffffff;
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            position: relative;
        }

        .nav-btn:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }

        .nav-btn.highlight { border-color: rgba(255, 193, 7, 0.5); color: #ffc107; }
        .nav-btn.highlight:hover { background: rgba(255, 193, 7, 0.15); box-shadow: 0 4px 15px rgba(255, 193, 7, 0.2); }
        
        .nav-btn.danger { border-color: rgba(220, 53, 69, 0.4); color: #ff6b6b; }
        .nav-btn.danger:hover { background: rgba(220, 53, 69, 0.15); box-shadow: 0 4px 15px rgba(220, 53, 69, 0.2); }

        /* --- PULSING BADGE --- */
        @keyframes pulseAlert { 0% { box-shadow: 0 0 0 0 rgba(220, 53, 69, 0.7); } 70% { box-shadow: 0 0 0 10px rgba(220, 53, 69, 0); } 100% { box-shadow: 0 0 0 0 rgba(220, 53, 69, 0); } }
        .badge {
            background: #dc3545; color: white; font-size: 0.75rem; font-weight: bold;
            padding: 3px 8px; border-radius: 20px; position: absolute; top: -10px; right: -10px;
            animation: pulseAlert 2s infinite; border: 2px solid rgba(0,0,0,0.5);
        }

        /* --- DASHBOARD LAYOUT & CARDS --- */
        .dashboard-header {
            width: 100%; max-width: 1100px; margin: 40px auto 20px auto; padding: 0 20px;
        }
        .dashboard-header h2 { margin: 0; font-size: 2rem; font-weight: 600; text-shadow: 0 2px 4px rgba(0,0,0,0.5); }
        .dashboard-header p { margin: 5px 0 0 0; color: #a0aab5; }

        .stats-grid {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 20px;
            width: 100%; max-width: 1100px; margin: 0 auto; padding: 0 20px; box-sizing: border-box;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.08) !important;
            backdrop-filter: blur(15px) !important;
            -webkit-backdrop-filter: blur(15px) !important;
            border: 1px solid rgba(255, 255, 255, 0.15) !important;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.25) !important;
            padding: 30px 20px; 
            border-radius: 12px;
            text-align: center;
            transition: all 0.3s ease;
            animation: fadeInPage 0.6s ease-out forwards;
        }
        
        .stat-card:hover { transform: translateY(-5px); background: rgba(255, 255, 255, 0.12) !important; }
        
        .stat-card h1 { margin: 0 0 10px 0; font-size: 3rem; text-shadow: 0 0 20px rgba(255,255,255,0.2); }
        .stat-card p { margin: 0; font-size: 0.95rem; text-transform: uppercase; letter-spacing: 1px; font-weight: 500; }
        .stat-card i { font-size: 2rem; opacity: 0.8; margin-bottom: 15px; display: block; }

        @keyframes fadeInPage { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }

        /* Responsive Nav */
        @media (max-width: 768px) {
            .admin-nav { flex-direction: column; align-items: flex-start; padding: 15px; }
            .nav-actions { margin-top: 15px; width: 100%; justify-content: flex-start; }
            .nav-btn { flex: 1; justify-content: center; text-align: center; }
        }
    </style>
</head>
<body>

    <div class="admin-nav">
        <div class="logo"><i class="fas fa-cogs" style="color: #a0aab5;"></i> Admin Control</div>
        <div class="nav-actions">
            <a href="manage_drivers.php" class="nav-btn"><i class="fas fa-steering-wheel"></i> Drivers</a>
            
            <a href="admin_approvals.php" class="nav-btn highlight">
                <i class="fas fa-user-check"></i> Approvals 
                <?php if($total_pending > 0) echo "<span class='badge'>$total_pending</span>"; ?>
            </a>

            <a href="manage_students.php" class="nav-btn"><i class="fas fa-user-graduate"></i> Students</a>
            <a href="manage_events.php" class="nav-btn"><i class="fas fa-calendar-star"></i> Events</a>
            <a href="logout.php" class="nav-btn danger"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <div class="dashboard-header">
        <h2>System Overview</h2>
        <p>Live metrics for the Green Shuttle platform</p>
    </div>

    <div class="stats-grid">
        <!-- Pending Approvals Card -->
        <div class="stat-card" style="border-top: 4px solid <?php echo ($total_pending > 0) ? '#ffc107' : 'rgba(255,255,255,0.1)'; ?>;">
            <i class="fas fa-user-clock" style="color: <?php echo ($total_pending > 0) ? '#ffc107' : '#a0aab5'; ?>;"></i>
            <h1 style="color: <?php echo ($total_pending > 0) ? '#ffc107' : '#a0aab5'; ?>;">
                <?php echo $total_pending; ?>
            </h1>
            <p style="color: <?php echo ($total_pending > 0) ? '#ffc107' : '#a0aab5'; ?>;">Pending Approvals</p>
        </div>

        <!-- Active Drivers Card -->
        <div class="stat-card" style="border-top: 4px solid #28a745;">
            <i class="fas fa-bus-alt" style="color: #2ecc71;"></i>
            <h1 style="color: #2ecc71;"><?php echo $total_drivers; ?></h1>
            <p style="color: #d0d5db;">Active Drivers</p>
        </div>

        <!-- Registered Students Card -->
        <div class="stat-card" style="border-top: 4px solid #007bff;">
            <i class="fas fa-users" style="color: #66b2ff;"></i>
            <h1 style="color: #66b2ff;"><?php echo $total_students; ?></h1>
            <p style="color: #d0d5db;">Registered Students</p>
        </div>

        <!-- Total Bookings Card -->
        <div class="stat-card" style="border-top: 4px solid #17a2b8;">
            <i class="fas fa-ticket-alt" style="color: #48dbfb;"></i>
            <h1 style="color: #48dbfb;"><?php echo $total_bookings; ?></h1>
            <p style="color: #d0d5db;">Total Bookings</p>
        </div>
    </div>

</body>
</html>