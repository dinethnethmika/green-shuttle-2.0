<?php
include 'db.php';

// Security Check (Fixed to match unified login)
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'driver') {
    header("Location: login.php");
    exit();
}

$driver_id = $_SESSION['user_id'];
$today = date('Y-m-d');

// --- GET DRIVER INFO ---
$sql = "SELECT * FROM drivers WHERE id='$driver_id'";
$result = $conn->query($sql);
$driver = $result->fetch_assoc();

// --- COUNT PASSENGERS FOR TODAY ---
$count_query = $conn->query("SELECT count(*) as total FROM bookings WHERE driver_id='$driver_id' AND booking_date='$today' AND status='confirmed'");
$passenger_count = $count_query->fetch_assoc()['total'];
$seats_left = $driver['total_seats'] - $passenger_count;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Driver Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        /* --- UNIFIED DARK THEME --- */
        body {
            background: linear-gradient(rgba(15, 20, 25, 0.75), rgba(15, 20, 25, 0.85)), url('bus-bg.jpg') no-repeat center center fixed !important;
            background-size: cover !important;
            font-family: 'Poppins', 'Segoe UI', sans-serif;
            color: #ffffff;
            margin: 0;
            padding: 0;
        }

        /* --- GLASS NAVBAR --- */
        nav { 
            padding: 20px 30px; 
            background: rgba(0, 123, 255, 0.15) !important; 
            backdrop-filter: blur(15px); 
            border-bottom: 1px solid rgba(255, 255, 255, 0.1); 
            display: flex; justify-content: space-between; align-items: center; 
        }

        /* --- PREMIUM GLASS PANELS --- */
        .glass-panel {
            background: rgba(255, 255, 255, 0.08) !important;
            backdrop-filter: blur(15px) !important;
            -webkit-backdrop-filter: blur(15px) !important;
            border: 1px solid rgba(255, 255, 255, 0.15) !important;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.25) !important;
            border-radius: 12px;
            padding: 30px;
            margin-bottom: 25px;
            animation: fadeInPage 0.6s ease-out forwards;
        }

        /* --- DRIVER HEADER --- */
        .driver-header {
            border-left: 6px solid #007bff;
        }
        .driver-header h2 { margin: 0 0 10px 0; font-size: 2rem; text-shadow: 0 2px 4px rgba(0,0,0,0.5); }
        .driver-header p { margin: 5px 0; color: #d0d5db; font-size: 1.05rem; }
        .driver-header .route-pill {
            background: rgba(0, 123, 255, 0.2);
            color: #66b2ff;
            padding: 4px 12px;
            border-radius: 6px;
            display: inline-block;
            margin-top: 5px;
            border: 1px solid rgba(0, 123, 255, 0.3);
        }

        /* --- STATS GRID --- */
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }

        .stat-card {
            text-align: center;
            padding: 30px 20px;
            transition: transform 0.3s ease;
        }
        .stat-card:hover { transform: translateY(-5px); background: rgba(255, 255, 255, 0.12) !important; }
        .stat-card h1 { font-size: 3.5rem; margin: 0 0 10px 0; text-shadow: 0 0 20px rgba(255,255,255,0.2); }
        .stat-card p { margin: 0; color: #a0aab5; font-size: 1.1rem; text-transform: uppercase; letter-spacing: 1px; }
        
        .stat-blue h1 { color: #66b2ff; text-shadow: 0 0 20px rgba(0, 123, 255, 0.4); }
        .stat-green h1 { color: #2ecc71; text-shadow: 0 0 20px rgba(46, 204, 113, 0.4); }

        /* --- MODERN DATA TABLE --- */
        .table-container { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th { 
            background: rgba(0, 0, 0, 0.3); 
            padding: 15px; 
            text-align: left; 
            color: #a0aab5; 
            font-weight: 600; 
            text-transform: uppercase; 
            font-size: 0.9rem;
            letter-spacing: 0.5px;
        }
        td { 
            padding: 15px; 
            border-bottom: 1px solid rgba(255, 255, 255, 0.1); 
            color: #ffffff;
        }
        tr { transition: background 0.2s; }
        tr:hover { background: rgba(255, 255, 255, 0.05); }

        .status-pill {
            background: rgba(40, 167, 69, 0.2);
            color: #2ecc71;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            border: 1px solid rgba(40, 167, 69, 0.4);
        }

        .phone-link {
            color: #66b2ff;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .phone-link:hover { text-decoration: underline; }
    </style>
</head>
<body>

    <nav>
        <div class="logo" style="font-size: 1.4rem; font-weight: bold; text-shadow: 0 2px 4px rgba(0,0,0,0.5);">
            <i class="fas fa-steering-wheel" style="color: #66b2ff; margin-right: 8px;"></i> Driver Panel
        </div>
        <div class="nav-links">
            <a href="logout.php" style="color: #fff; text-decoration: none; font-weight: 500;"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </nav>

    <div class="container" style="flex-direction: column; align-items: center; padding: 20px;">
        
        <div class="glass-panel driver-header" style="width: 100%; max-width: 900px;">
            <h2>Welcome, <?php echo htmlspecialchars($driver['name']); ?>! 🚌</h2>
            <p>Bus Number: <strong><?php echo htmlspecialchars($driver['bus_number']); ?></strong></p>
            <div class="route-pill">
                <i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($driver['route_from']); ?> 
                <i class="fas fa-arrow-right" style="margin: 0 5px; opacity: 0.7;"></i> 
                <?php echo htmlspecialchars($driver['route_to']); ?>
            </div>
        </div>

        <div class="stats-container" style="width: 100%; max-width: 900px;">
            <div class="glass-panel stat-card stat-blue">
                <h1><?php echo $passenger_count; ?></h1>
                <p><i class="fas fa-users"></i> Passengers Today</p>
            </div>
            <div class="glass-panel stat-card stat-green">
                <h1><?php echo $seats_left; ?></h1>
                <p><i class="fas fa-chair"></i> Seats Available</p>
            </div>
        </div>

        <div class="glass-panel" style="width: 100%; max-width: 900px;">
            <h3 style="margin: 0 0 15px 0; padding-bottom: 15px; border-bottom: 1px solid rgba(255,255,255,0.1); color: #ffffff; font-size: 1.3rem;">
                <i class="fas fa-clipboard-list" style="color: #66b2ff;"></i> Today's Passenger List (<?php echo $today; ?>)
            </h3>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Student Name</th>
                            <th>Mobile Number</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $list_sql = "SELECT s.name, s.mobile_number, b.status 
                                     FROM bookings b 
                                     JOIN students s ON b.student_id = s.id 
                                     WHERE b.driver_id='$driver_id' AND b.booking_date='$today' AND b.status='confirmed'";
                        
                        $list_res = $conn->query($list_sql);

                        if ($list_res->num_rows > 0) {
                            while($row = $list_res->fetch_assoc()) {
                                $phone = !empty($row['mobile_number']) ? htmlspecialchars($row['mobile_number']) : "N/A";
                                
                                echo "<tr>
                                        <td style='font-weight: 500;'>" . htmlspecialchars($row['name']) . "</td>
                                        <td>
                                            <a href='tel:$phone' class='phone-link'><i class='fas fa-phone-alt'></i> $phone</a>
                                        </td>
                                        <td>
                                            <span class='status-pill'><i class='fas fa-check-circle'></i> Confirmed</span>
                                        </td>
                                      </tr>";
                            }
                        } else {
                            echo "<tr>
                                    <td colspan='3' style='padding: 40px 20px; text-align: center;'>
                                        <i class='fas fa-folder-open' style='font-size: 3rem; color: rgba(255,255,255,0.1); margin-bottom: 10px; display: block;'></i>
                                        <span style='color: #a0aab5; font-size: 1.1rem;'>No bookings for today yet.</span>
                                    </td>
                                  </tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</body>
</html>