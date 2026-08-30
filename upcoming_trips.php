<?php
include 'db.php';

// Security Check (Fixed to match unified login)
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['user_id'];
$current_date = date('Y-m-d');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upcoming Trips</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* --- PREMIUM GLASS STYLES FOR TRIPS --- */
        .trip-header {
            width: 100%;
            max-width: 800px;
            margin: 40px auto 20px auto;
            text-align: left;
            padding: 0 15px;
            box-sizing: border-box;
        }

        .trip-header h1 {
            color: #ffffff;
            font-size: 2.2rem;
            margin: 0 0 5px 0;
            text-shadow: 0 2px 4px rgba(0,0,0,0.5);
        }

        .trip-header p {
            color: #2ecc71;
            font-size: 1.05rem;
            margin: 0;
            font-weight: 500;
        }

        .trip-card {
            width: 100%; 
            max-width: 800px; 
            background: rgba(255, 255, 255, 0.08) !important;
            backdrop-filter: blur(15px) !important;
            -webkit-backdrop-filter: blur(15px) !important;
            border: 1px solid rgba(255, 255, 255, 0.15) !important;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.25) !important;
            border-left: 5px solid #28a745 !important;
            margin-bottom: 25px; 
            padding: 30px; 
            border-radius: 12px;
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            flex-wrap: wrap;
            gap: 20px;
            animation: fadeInPage 0.6s ease-out forwards;
            transition: transform 0.3s ease;
            box-sizing: border-box;
        }

        .trip-card:hover {
            transform: translateY(-5px);
            background: rgba(255, 255, 255, 0.12) !important;
        }

        .trip-date-badge {
            background: rgba(40, 167, 69, 0.2);
            color: #2ecc71;
            padding: 8px 16px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1.1rem;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 15px;
            border: 1px solid rgba(40, 167, 69, 0.3);
        }

        .trip-details h3 {
            color: #ffffff;
            font-size: 1.5rem;
            margin: 0 0 10px 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .time-pill {
            background: rgba(0, 123, 255, 0.2); 
            color: #66b2ff; 
            padding: 4px 10px; 
            border-radius: 6px; 
            font-size: 0.9rem;
            font-weight: 500;
        }

        .trip-route {
            text-align: right;
        }

        .trip-route .label {
            font-size: 0.9rem; color: #a0aab5; margin-bottom: 5px; text-transform: uppercase; letter-spacing: 1px;
        }

        .trip-route .route-text {
            font-weight: 600; color: #ffffff; font-size: 1.2rem; display: flex; align-items: center; gap: 10px; justify-content: flex-end;
        }

        .driver-contact {
            margin-top: 15px; font-size: 0.95rem; color: #d0d5db; display: flex; flex-direction: column; align-items: flex-end; gap: 5px;
        }

        .driver-contact a {
            color: #28a745; text-decoration: none; font-weight: 600; background: rgba(40,167,69,0.1); padding: 4px 12px; border-radius: 20px;
            display: inline-flex; align-items: center; gap: 6px;
        }

        @media (max-width: 600px) {
            .trip-card { flex-direction: column; align-items: flex-start; }
            .trip-route { text-align: left; margin-top: 10px; width: 100%; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 15px; }
            .trip-route .route-text { justify-content: flex-start; }
            .driver-contact { align-items: flex-start; }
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

    <div class="trip-header">
        <h1><i class="fas fa-calendar-check" style="color: #28a745; margin-right: 10px;"></i> Upcoming Trips</h1>
        <p>Your confirmed travel schedule</p>
    </div>

    <div class="container" style="flex-direction: column; align-items: center; padding: 0 15px;">
        <?php
        $upcoming_sql = "SELECT b.booking_date, d.bus_number, d.departure_time, d.route_to, d.route_from, d.name as driver_name, d.mobile_number 
                         FROM bookings b 
                         JOIN drivers d ON b.driver_id = d.id 
                         WHERE b.student_id='$student_id' AND b.booking_date >= '$current_date' AND b.status='confirmed'
                         ORDER BY b.booking_date ASC";
        $upcoming_res = $conn->query($upcoming_sql);

        if ($upcoming_res->num_rows > 0) {
            while ($trip = $upcoming_res->fetch_assoc()) {
                $dep_time = date('h:i A', strtotime($trip['departure_time']));
                
                echo "
                <div class='trip-card'>
                    <div class='trip-details'>
                        <div class='trip-date-badge'>
                            <i class='far fa-calendar-alt'></i> {$trip['booking_date']}
                        </div>
                        <h3>
                            <i class='fas fa-bus' style='color: #28a745;'></i> Bus {$trip['bus_number']}
                            <span class='time-pill'><i class='far fa-clock'></i> $dep_time</span>
                        </h3>
                    </div>
                    
                    <div class='trip-route'>
                        <div class='label'>Route</div>
                        <div class='route-text'>
                            {$trip['route_from']} <i class='fas fa-arrow-right' style='color: #28a745; opacity: 0.7; font-size: 0.9rem;'></i> {$trip['route_to']}
                        </div>
                        <div class='driver-contact'>
                            <span><i class='fas fa-user-tie'></i> {$trip['driver_name']}</span>
                            <a href='tel:{$trip['mobile_number']}'><i class='fas fa-phone-alt'></i> {$trip['mobile_number']}</a>
                        </div>
                    </div>
                </div>";
            }
        } else {
            // Premium Empty State
            echo "<div class='trip-card' style='flex-direction: column; text-align: center; justify-content: center; padding: 60px 20px; border-left: 1px solid rgba(255, 255, 255, 0.15) !important;'>
                    <i class='fas fa-calendar-times' style='font-size: 4rem; color: rgba(255, 255, 255, 0.15); margin-bottom: 15px;'></i>
                    <h3 style='color: #ffffff; font-weight: 500; margin-bottom: 5px; font-size: 1.5rem;'>No Upcoming Trips</h3>
                    <p style='font-size: 1rem; color: #d0d5db; margin-bottom: 25px;'>You don't have any booked seats right now.</p>
                    <a href='student_home.php' style='background: #28a745; color: white; padding: 12px 30px; border-radius: 8px; text-decoration: none; font-weight: 600; box-shadow: 0 4px 15px rgba(40,167,69,0.3); transition: 0.3s;'>Book a Ride</a>
                  </div>";
        }
        ?>
    </div>
</body>
</html>