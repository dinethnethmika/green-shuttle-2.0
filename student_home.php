<?php
include 'db.php';

// Security Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: login_student.php");
    exit();
}

$student_id = $_SESSION['user_id'];
$current_date = date('Y-m-d');

// Get Student Name (Kept for other uses, but hidden from display now)
$student_name = "Student";
$query = "SELECT name FROM students WHERE id='$student_id'";
if ($stmt = $conn->prepare($query)) {
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $student_name = $row['name'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        /* --- LAYOUT & MICRO-ANIMATIONS (Colors handled by style.css) --- */
        
        /* Action Cubes */
        .action-container { display: flex; gap: 20px; width: 100%; max-width: 1000px; margin: 30px auto 20px auto; padding: 0 10px; box-sizing: border-box; }
        .action-cube { flex: 1; text-align: center; text-decoration: none; display: flex; flex-direction: column; align-items: center; justify-content: center; border-bottom: 4px solid transparent; border-radius: 12px; }
        .cube-upcoming { border-bottom-color: #28a745; }
        .cube-upcoming i { color: #28a745; font-size: 2rem; margin-bottom: 10px; }
        .cube-history { border-bottom-color: #007bff; }
        .cube-history i { color: #007bff; font-size: 2rem; margin-bottom: 10px; }
        .action-cube i { transition: transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275) !important; }
        .action-cube:hover i { transform: translateY(-8px) scale(1.15) !important; }

        /* --- Floating Typographic Greeting (No Box) --- */
        .dashboard-greeting {
            width: 100%;
            max-width: 1000px;
            margin: 45px auto 25px auto;
            padding: 0 10px;
            box-sizing: border-box;
            text-align: left;
            animation: fadeInPage 0.8s ease-out forwards;
        }

        .date-display {
            color: #28a745 !important; /* Brand green */
            font-size: 0.95rem;
            font-weight: 600;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 8px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.4);
        }

        .dashboard-greeting h1 {
            font-size: 2.8rem;
            font-weight: 700;
            color: #ffffff;
            margin: 0;
            text-shadow: 0 4px 15px rgba(0,0,0,0.5); /* Strong shadow to pop against the image */
        }

        .dashboard-greeting h1 span {
            color: #28a745; 
        }

        .dashboard-greeting .subtitle {
            font-size: 1.15rem;
            color: #d0d5db;
            margin-top: 8px;
            font-weight: 400;
            text-shadow: 0 2px 4px rgba(0,0,0,0.5);
        }
        /* --- Premium Search Form Visibility --- */
        .form-group label {
            color: #ffffff !important;
            font-weight: 600 !important;
            font-size: 1.05rem !important;
            letter-spacing: 0.5px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.8) !important; /* Forces the labels to pop against the background */
            margin-bottom: 8px;
            display: block;
        }

        .form-control { 
            transition: all 0.3s ease !important; 
            /* Darker semi-transparent background makes the white text inside highly legible */
            background: rgba(15, 20, 25, 0.65) !important; 
            border: 1px solid rgba(255, 255, 255, 0.3) !important; 
            color: #ffffff !important; 
            font-weight: 500 !important;
            padding: 12px 15px !important;
        }

        .form-control:focus { 
            outline: none !important; 
            border-color: #28a745 !important; 
            box-shadow: 0 0 12px rgba(40, 167, 69, 0.5) !important; 
            background: rgba(15, 20, 25, 0.85) !important; 
        }

        .form-control option { 
            background: #1a1e23; /* Keeps dropdowns readable in dark mode */
            color: white; 
        }

        /* Bus Result Card */
        @keyframes slideUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .bus-result-card { display: flex; justify-content: space-between; align-items: center; padding: 20px 25px; margin-bottom: 20px; border-radius: 12px; border-left: 6px solid #28a745; animation: slideUp 0.5s ease-out forwards; width: 100%; max-width: 1000px; }
        .bus-left { display: flex; align-items: center; gap: 20px; flex: 2; }
        .bus-icon-circle { width: 50px; height: 50px; background: rgba(40,167,69,0.2); color: #28a745; border-radius: 50%; display: flex; justify-content: center; align-items: center; font-size: 1.5rem; }
        .bus-details h3 { margin: 0; font-size: 1.2rem; }
        .bus-route { font-size: 0.95rem; margin-top: 5px; display: flex; align-items: center; gap: 8px; }
        .bus-time { color: #fff; font-weight: bold; background: rgba(0,123,255,0.5); padding: 2px 8px; border-radius: 4px; font-size: 0.85rem; }
        .driver-info { font-size: 0.85rem; margin-top: 5px; display: flex; align-items: center; gap: 10px; }
        .driver-phone { color: #28a745; text-decoration: none; font-weight: bold; display: flex; align-items: center; gap: 4px; }
        
        .bus-right { text-align: right; display: flex; flex-direction: column; align-items: flex-end; justify-content: center; min-width: 150px; }
        .price-tag { font-size: 1.4rem; color: #28a745; font-weight: bold; margin-bottom: 5px; }

        /* Buttons & Badges */
        @keyframes pulse-soft { 0% { opacity: 1; transform: scale(1); } 50% { opacity: 0.75; transform: scale(0.98); } 100% { opacity: 1; transform: scale(1); } }
        .seats-left { background: rgba(220, 53, 69, 0.2); border: 1px solid rgba(220, 53, 69, 0.4); padding: 5px 12px; border-radius: 20px; display: inline-block; animation: pulse-soft 2.5s infinite; font-size: 0.9rem; color: #ff6b6b; font-weight: bold; margin-bottom: 10px; }
        
        .btn-primary, .btn-book { transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1) !important; padding: 10px 25px; border-radius: 8px; font-size: 1rem; cursor: pointer; border: none; text-decoration: none; display: inline-block; }
        .btn-primary:hover, .btn-book:hover:not(:disabled) { transform: translateY(-3px) !important; box-shadow: 0 7px 20px rgba(40, 167, 69, 0.4) !important; }
        .btn-book { background: #28a745; color: white; }
        .btn-book:disabled { background: #555; color: #999; cursor: not-allowed; }

        @keyframes slide-arrow { 0% { transform: translateX(0); } 50% { transform: translateX(6px); } 100% { transform: translateX(0); } }
        .bus-route i.fa-arrow-right { animation: slide-arrow 1.5s infinite ease-in-out; color: #28a745 !important; }

        /* Mobile Responsiveness */
        @media (max-width: 768px) {
            .bus-result-card { flex-direction: column; align-items: flex-start; gap: 20px; }
            .bus-right { width: 100%; flex-direction: row; justify-content: space-between; align-items: center; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 15px; }
            .price-tag { margin-bottom: 0; }
        }
        /* --- NOTIFICATION BADGE --- */
        .notification-badge {
            position: absolute;
            top: -10px;
            right: -10px;
            background: #ff4757; /* Vibrant Red */
            color: white;
            font-size: 0.9rem;
            font-weight: bold;
            padding: 4px 10px;
            border-radius: 20px;
            box-shadow: 0 4px 10px rgba(255, 71, 87, 0.4);
            border: 2px solid rgba(255,255,255,0.2);
            z-index: 10;
            animation: popIn 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
        }



    </style>
</head>
<body>

    <nav>
        <div class="logo"><i class="fas fa-bus-alt"></i> Green Shuttle</div>
        <div class="nav-links">
            <a href="bus_list.php"><i class="fas fa-list"></i> All Buses</a>
            <a href="event_ride.php"><i class="fas fa-star"></i> Event Ride</a>
            <a href="profile.php"><i class="fas fa-user-circle"></i> Profile</a>
            <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </nav>

    <div class="dashboard-greeting">
        <p class="date-display"><i class="far fa-calendar-alt"></i> <?php echo date('l, F j, Y'); ?></p>
        <h1>Welcome back, <span><?php echo htmlspecialchars($student_name); ?></h1>
        <p class="subtitle">Ready to book your next ride?</p>
    </div>

    <?php
    // --- QUICK QUERY: Count Upcoming Trips ---
    $count_sql = "SELECT COUNT(*) as trip_count FROM bookings 
                  WHERE student_id='$student_id' 
                  AND booking_date >= '$current_date' 
                  AND status='confirmed'";
    $count_res = $conn->query($count_sql);
    $upcoming_count = $count_res->fetch_assoc()['trip_count'];
    ?>

    <div class="action-container">
        <a href="upcoming_trips.php" class="action-cube cube-upcoming" style="position: relative;">
            <?php if ($upcoming_count > 0) { ?>
                <!-- Displays the red badge if they have trips -->
                <div class="notification-badge"><?php echo $upcoming_count; ?></div>
            <?php } ?>
            
            <i class="fas fa-calendar-check"></i>
            <h3>Upcoming Trips</h3>
        </a>

        <a href="booking_history.php" class="action-cube cube-history">
            <i class="fas fa-history"></i>
            <h3>Booking History</h3>
        </a>
    </div>

    <div class="card" style="width: 100%; max-width: 1000px; margin: 20px auto; text-align: left;">
        <h3 style="margin-bottom: 15px;"><i class="fas fa-search"></i> Find a Bus</h3>
        <form method="GET" style="display: flex; gap: 20px; flex-wrap: wrap;">
            <div class="form-group" style="flex: 1;">
                <label>From</label>
                <select name="from" class="form-control" required>
                    <option value="" disabled selected>Select Location</option>
                    <?php
                    $loc_sql = "SELECT DISTINCT route_from FROM drivers ORDER BY route_from ASC";
                    $loc_res = $conn->query($loc_sql);
                    while($loc = $loc_res->fetch_assoc()) {
                        if(!empty($loc['route_from'])) {
                            $selected = (isset($_GET['from']) && $_GET['from'] == $loc['route_from']) ? 'selected' : '';
                            echo "<option value='" . $loc['route_from'] . "' $selected>" . $loc['route_from'] . "</option>";
                        }
                    }
                    ?>
                </select>
            </div>
            <div class="form-group" style="flex: 1;">
                <label>To</label>
                <select name="to" class="form-control" required>
                    <option value="" disabled selected>Select Destination</option>
                    <?php
                    $loc_sql2 = "SELECT DISTINCT route_to FROM drivers ORDER BY route_to ASC";
                    $loc_res2 = $conn->query($loc_sql2);
                    while($loc = $loc_res2->fetch_assoc()) {
                        if(!empty($loc['route_to'])) {
                            $selected = (isset($_GET['to']) && $_GET['to'] == $loc['route_to']) ? 'selected' : '';
                            echo "<option value='" . $loc['route_to'] . "' $selected>" . $loc['route_to'] . "</option>";
                        }
                    }
                    ?>
                </select>
            </div>
            <div class="form-group" style="flex: 1;">
                <label>Date</label>
                <input type="date" name="travel_date" class="form-control" 
                       value="<?php echo isset($_GET['travel_date']) ? $_GET['travel_date'] : date('Y-m-d'); ?>" 
                       min="<?php echo date('Y-m-d'); ?>" required>
            </div>
            <div style="flex: 0 0 150px; display: flex; align-items: flex-end; margin-bottom: 15px;">
                <button type="submit" class="btn btn-primary" style="height: 45px; width: 100%;">Search</button>
            </div>
        </form>
    </div>

    <div id="search-results" class="container" style="flex-direction: column; align-items: center; margin-top: 20px;">
        <?php
        if (isset($_GET['from']) && isset($_GET['to'])) {
            
            // --- AUTO SCROLL SCRIPT ---
            echo "<script>
                document.addEventListener('DOMContentLoaded', function() {
                    document.getElementById('search-results').scrollIntoView({ behavior: 'smooth', block: 'start' });
                });
            </script>";
            
            $from = $_GET['from'];
            $to = $_GET['to'];
            $search_date = isset($_GET['travel_date']) ? $_GET['travel_date'] : date('Y-m-d');
            
            echo "<h3 style='width: 100%; max-width: 1000px; margin-bottom: 15px; text-align: left;'>Available Buses for $search_date</h3>";

            $sql = "SELECT * FROM drivers WHERE route_from='$from' AND route_to='$to'";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    $d_id = $row['id'];
                    $b_count = $conn->query("SELECT count(*) as total FROM bookings WHERE driver_id='$d_id' AND booking_date='$search_date' AND status='confirmed'")->fetch_assoc()['total'];
                    $avail_seats = $row['total_seats'] - $b_count;
                    $is_full = ($avail_seats <= 0);
                    $price = isset($row['ticket_price']) ? $row['ticket_price'] : '150.00';
                    $dep_time = date('h:i A', strtotime($row['departure_time']));
                    $mobile = !empty($row['mobile_number']) ? $row['mobile_number'] : "N/A";

                    echo "
                    <div class='bus-result-card'>
                        <div class='bus-left'>
                            <div class='bus-icon-circle'><i class='fas fa-bus'></i></div>
                            <div class='bus-details'>
                                <h3>{$row['bus_number']}</h3>
                                <div class='bus-route'>
                                    <span>{$row['route_from']}</span> <i class='fas fa-arrow-right'></i> <span>{$row['route_to']}</span>
                                    <span class='bus-time'>$dep_time</span>
                                </div>
                                <div class='driver-info'>
                                    <i class='fas fa-user-tie'></i> {$row['name']} &nbsp;|&nbsp; 
                                    <a href='tel:$mobile' class='driver-phone'><i class='fas fa-phone-alt'></i> $mobile</a>
                                </div>
                            </div>
                        </div>
                        <div class='bus-right'>
                            <div class='price-tag'>Rs. $price</div>
                            <div class='seats-left'>" . ($is_full ? "SOLD OUT" : "$avail_seats Seats Left") . "</div>
                            <form action='payment.php' method='POST'>
                                <input type='hidden' name='driver_id' value='$d_id'>
                                <input type='hidden' name='travel_date' value='$search_date'>
                                <input type='hidden' name='source_page' value='regular'>
                                <button type='submit' class='btn-book' " . ($is_full ? "disabled" : "") . ">" . ($is_full ? "Full" : "Book & Pay") . "</button>
                            </form>
                        </div>
                    </div>";
                }
            } else { 
                echo "<div class='card' style='width: 100%; max-width: 1000px; text-align: center; padding: 60px 20px;'>
                        <i class='fas fa-route' style='font-size: 4rem; color: rgba(255, 255, 255, 0.15); margin-bottom: 15px;'></i>
                        <h3 style='color: #ffffff; font-weight: 500; margin-bottom: 5px;'>No Routes Available</h3>
                        <p style='font-size: 0.95rem; color: #d0d5db;'>We couldn't find any buses for this date and route. Try adjusting your search.</p>
                      </div>"; 
            }
        }
        ?>
    </div>
</body>
</html>