<?php
include 'db.php';

// Security Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: login_student.php");
    exit();
}

$student_id = $_SESSION['user_id'];
$today = date('Y-m-d'); // This page is always for "Today's" bookings

// Get Student Info
$student_name = "Student"; 
$student_phone = "N/A";
$query = "SELECT name, mobile_number FROM students WHERE id='$student_id'";
if ($stmt = $conn->prepare($query)) {
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $student_name = $row['name'];
        $student_phone = !empty($row['mobile_number']) ? $row['mobile_number'] : "N/A";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>All Buses</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
    <nav>
        <div class="logo"><i class="fas fa-bus-alt"></i> Green Shuttle</div>
        <div class="nav-links">
            <a href="student_home.php"><i class="fas fa-home"></i> Home</a>
            <a href="bus_list.php"><i class="fas fa-list"></i> All Buses</a>
            <a href="event_ride.php"><i class="fas fa-star"></i> Event Ride</a>
            <a href="profile.php"><i class="fas fa-user-circle"></i> Profile</a>
            <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </nav>

    <div class="container" style="flex-direction: column; align-items: center; padding: 20px;">
        <!-- Clean Glass Header -->
        <div style="width: 100%; max-width: 1000px; margin-bottom: 25px; border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 15px; text-align: left;">
            <h2 style="color: #ffffff; text-shadow: 0 2px 4px rgba(0,0,0,0.5); margin: 0 0 5px 0;">All Scheduled Buses</h2>
            <p style="color: #d0d5db; font-size: 0.95rem; margin: 0;">Showing available trips for TODAY (<?php echo $today; ?>)</p>
        </div>

        <?php
        $sql = "SELECT * FROM drivers WHERE status='active' ORDER BY bus_number ASC";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $d_id = $row['id'];
                
                // Ratings Logic
                $rate_q = $conn->query("SELECT AVG(rating) as avg, COUNT(*) as count FROM feedback WHERE driver_id='$d_id'");
                $rate_data = $rate_q->fetch_assoc();
                $avg_rating = round($rate_data['avg'], 1);
                $count_rating = $rate_data['count'];
                $star_display = ($count_rating > 0) ? "⭐ $avg_rating ($count_rating)" : "<span style='opacity: 0.6;'>New</span>";

                // Seat Logic
                $b_count = $conn->query("SELECT count(*) as total FROM bookings WHERE driver_id='$d_id' AND booking_date='$today' AND status='confirmed'")->fetch_assoc()['total'];
                $avail = $row['total_seats'] - $b_count;
                $is_full = ($avail <= 0);

                // Details
                $dep_time = date('h:i A', strtotime($row['departure_time']));
                $driver_phone = !empty($row['mobile_number']) ? $row['mobile_number'] : "N/A";
                $price = isset($row['ticket_price']) ? $row['ticket_price'] : '150.00';

                // THE UPGRADED CARD
                echo "
                <div class='bus-item' style='width: 100%; max-width: 1000px; border-radius: 15px; display: flex; justify-content: space-between; align-items: center; padding: 25px; margin-bottom: 20px; border-left: 5px solid #28a745; box-sizing: border-box; flex-wrap: wrap; gap: 20px;'>
                    
                    <div class='bus-info' style='flex: 2; text-align: left; min-width: 250px;'>
                        <!-- Header with Icon Circle and Rating Pill -->
                        <h3 style='margin: 0 0 15px 0; font-size: 1.4rem; display: flex; align-items: center; gap: 12px; color: #fff;'>
                            <div style='background: rgba(40,167,69,0.2); color: #28a745; width: 45px; height: 45px; border-radius: 50%; display: flex; justify-content: center; align-items: center; box-shadow: 0 4px 10px rgba(0,0,0,0.1);'>
                                <i class='fas fa-bus'></i>
                            </div> 
                            Bus {$row['bus_number']} 
                            <span style='font-size: 0.85rem; background: rgba(245, 197, 24, 0.15); color: #f5c518; padding: 4px 10px; border-radius: 20px; border: 1px solid rgba(245, 197, 24, 0.3); font-weight: normal;'>$star_display</span>
                        </h3>
                        
                        <!-- Route & Driver Details -->
                        <div style='display: flex; flex-direction: column; gap: 10px; font-size: 0.95rem; color: #d0d5db;'>
                            <div style='display: flex; align-items: center; gap: 8px;'>
                                <i class='fas fa-map-marker-alt' style='color: #28a745;'></i> 
                                <span>{$row['route_from']}</span> 
                                <i class='fas fa-arrow-right' style='opacity: 0.4; font-size: 0.8rem;'></i> 
                                <span>{$row['route_to']}</span>
                            </div>
                            <div style='display: flex; align-items: center; gap: 8px;'>
                                <i class='fas fa-user-tie' style='color: #28a745;'></i> {$row['name']} 
                                <span style='opacity: 0.5;'>|</span> 
                                <a href='tel:$driver_phone' style='color: #28a745; text-decoration: none;'><i class='fas fa-phone-alt'></i> $driver_phone</a>
                            </div>
                        </div>

                        <!-- Data Pills (Time & Price) -->
                        <div style='display: flex; gap: 12px; margin-top: 15px;'>
                            <span style='background: rgba(0, 123, 255, 0.2); color: #66b2ff; padding: 5px 12px; border-radius: 8px; font-size: 0.9rem; font-weight: 500;'><i class='far fa-clock'></i> $dep_time</span>
                            <span style='background: rgba(40, 167, 69, 0.2); color: #2ecc71; padding: 5px 12px; border-radius: 8px; font-size: 0.9rem; font-weight: 500;'><i class='fas fa-tag'></i> Rs. $price</span>
                        </div>
                    </div>

                    <!-- Booking Section -->
                    <div style='text-align: right; display: flex; flex-direction: column; align-items: flex-end;'>
                        <div style='font-size: 1rem; font-weight: bold; margin-bottom: 12px; " . ($is_full ? "color: #ff6b6b; border-color: rgba(255,107,107,0.3);" : "color: #2ecc71; border-color: rgba(46,204,113,0.3);") . " background: rgba(255,255,255,0.05); padding: 6px 16px; border-radius: 20px; border: 1px solid; display: inline-block;'>
                            " . ($is_full ? "SOLD OUT" : "$avail Seats Left") . "
                        </div>
                        
                        <form action='payment.php' method='POST' style='margin: 0;'>
                            <input type='hidden' name='driver_id' value='$d_id'>
                            <input type='hidden' name='travel_date' value='$today'>
                            <input type='hidden' name='source_page' value='regular'>
                            
                            <button type='submit' class='btn-book' style='padding: 12px 28px; border-radius: 8px; font-weight: 600; cursor: pointer; border: none; transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1); box-shadow: 0 4px 15px rgba(0,0,0,0.2); " . ($is_full ? "background: #555; color: #999;" : "background: #28a745; color: white;") . "' " . ($is_full ? "disabled" : "") . " onmouseover='this.style.transform=\"translateY(-2px)\"' onmouseout='this.style.transform=\"translateY(0)\"'>
                                " . ($is_full ? "Full" : "Book & Pay") . "
                            </button>
                        </form>
                    </div>
                </div>";
            }
        } else { 
            echo "<div class='card' style='width: 100%; text-align: center; padding: 60px 20px;'>
                    <i class='fas fa-bus-slash' style='font-size: 4rem; color: rgba(255, 255, 255, 0.15); margin-bottom: 15px;'></i>
                    <h3 style='color: #ffffff; font-weight: 500; margin-bottom: 5px;'>No Buses Scheduled</h3>
                    <p style='font-size: 0.95rem; color: #d0d5db;'>There are currently no active buses scheduled for today.</p>
                  </div>"; 
        }
        ?>
    </div>
</body>
</html>