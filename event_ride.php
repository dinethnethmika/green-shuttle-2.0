<?php
include 'db.php';

// Security Check (Fixed to unified login)
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: login.php");
    exit();
}
$student_id = $_SESSION['user_id'];
$today = date('Y-m-d');

// Student Info
$sq = $conn->query("SELECT name, mobile_number FROM students WHERE id='$student_id'");
$s_data = $sq->fetch_assoc();
$s_name = $s_data['name'];
$s_phone = $s_data['mobile_number'];

// Booking Logic
if (isset($_POST['book_event'])) {
    $event_bus_id = $_POST['event_bus_id'];
    $event_date = $_POST['event_date'];
    
    $check = $conn->query("SELECT * FROM bookings WHERE student_id='$student_id' AND booking_date='$event_date' AND status='confirmed'");
    if ($check->num_rows > 0) {
        echo "<script>alert('You already have a booking for this date!');</script>";
    } else {
        if ($conn->query("INSERT INTO bookings (student_id, driver_id, booking_date, status) VALUES ('$student_id', '$event_bus_id', '$event_date', 'confirmed')")) {
            
            // Redirect straight to payment page to complete transaction
            echo "<script>
                // We send a POST request via JS to payment.php
                var form = document.createElement('form');
                form.method = 'POST';
                form.action = 'payment.php';
                
                var input1 = document.createElement('input');
                input1.type = 'hidden'; input1.name = 'driver_id'; input1.value = '$event_bus_id';
                
                var input2 = document.createElement('input');
                input2.type = 'hidden'; input2.name = 'travel_date'; input2.value = '$event_date';
                
                var input3 = document.createElement('input');
                input3.type = 'hidden'; input3.name = 'source_page'; input3.value = 'event';
                
                form.appendChild(input1); form.appendChild(input2); form.appendChild(input3);
                document.body.appendChild(form);
                form.submit();
            </script>";
        } else {
            echo "<script>alert('Error booking seat.');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Special Event Rides</title>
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

        /* --- EVENT GLASS CARD --- */
        .event-card {
            background: rgba(255, 255, 255, 0.08) !important;
            backdrop-filter: blur(15px) !important;
            -webkit-backdrop-filter: blur(15px) !important;
            border: 1px solid rgba(255, 193, 7, 0.3) !important; /* Gold Border for Events */
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.25) !important;
            border-left: 5px solid #ffc107 !important;
            width: 100%; max-width: 900px; margin-bottom: 25px; padding: 30px;
            border-radius: 12px; 
            display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px;
            animation: fadeInPage 0.5s ease-out forwards;
            box-sizing: border-box;
        }

        .event-badge { 
            background: rgba(255, 193, 7, 0.2); 
            color: #ffc107; 
            padding: 6px 12px; 
            border-radius: 20px; 
            font-size: 0.85rem; 
            font-weight: 600; 
            margin-bottom: 15px; 
            display: inline-block;
            border: 1px solid rgba(255, 193, 7, 0.4);
        }

        .event-title {
            color: #ffffff; font-size: 1.8rem; margin: 0 0 10px 0; text-shadow: 0 2px 4px rgba(0,0,0,0.5);
        }

        .event-details p { color: #d0d5db; margin: 8px 0; font-size: 1rem; }
        .event-details p strong { color: #ffffff; }
        
        .route-pill {
            background: rgba(0, 123, 255, 0.2); color: #66b2ff; padding: 2px 8px; border-radius: 6px; font-size: 0.9rem;
        }

        .btn-event {
            background: #ffc107; color: #000; padding: 12px 25px; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; transition: 0.3s; box-shadow: 0 4px 15px rgba(255, 193, 7, 0.3);
        }
        .btn-event:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(255, 193, 7, 0.4); background: #e0a800; }
        .btn-event:disabled { background: #555; color: #999; box-shadow: none; cursor: not-allowed; transform: none; }

        @keyframes fadeInPage { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

        @media (max-width: 600px) {
            .event-card { flex-direction: column; align-items: flex-start; }
            .booking-section { width: 100%; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 15px; text-align: left; }
        }
    </style>
</head>
<body>
    <nav style="background: rgba(0, 0, 0, 0.4); backdrop-filter: blur(15px); padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid rgba(255,255,255,0.1);">
        <div class="logo" style="font-size: 1.3rem; font-weight: 700; color: #fff;"><i class="fas fa-bus-alt" style="color:#28a745;"></i> Green Shuttle</div>
        <div class="nav-links" style="display: flex; gap: 15px;">
            <a href="student_home.php" style="color: #fff; text-decoration: none;"><i class="fas fa-arrow-left"></i> Dashboard</a>
        </div>
    </nav>

    <div class="container" style="flex-direction: column; align-items: center; padding: 30px 15px;">
        <div style="text-align: center; margin-bottom: 30px;">
            <h1 style="color: #ffffff; text-shadow: 0 2px 4px rgba(0,0,0,0.5);"><i class="fas fa-glass-cheers" style="color: #ffc107;"></i> Special Event Rides</h1>
            <p style="color: #a0aab5;">Reserve your seat for upcoming university events.</p>
        </div>

        <?php
        $sql = "SELECT * FROM event_buses WHERE event_date >= '$today' ORDER BY event_date ASC";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $e_id = $row['id'];
                $e_date = $row['event_date'];
                
                // Seat logic
                $booked = $conn->query("SELECT count(*) as booked FROM bookings WHERE driver_id='$e_id' AND booking_date='$e_date'")->fetch_assoc()['booked'];
                $available = $row['total_seats'] - $booked;
                $is_full = ($available <= 0);

                // Fetch new destination if it exists, otherwise use fallback
                $destination = isset($row['destination']) && !empty($row['destination']) ? $row['destination'] : "Special Location";

                ?>
                <div class="event-card">
                    <div class="event-details" style="flex: 2;">
                        <span class="event-badge"><i class="fas fa-calendar-star"></i> <?php echo $row['event_date']; ?></span>
                        
                        <!-- Event Name as the Main Title -->
                        <h2 class="event-title"><?php echo htmlspecialchars($row['route']); ?></h2>
                        
                        <!-- Clear Route Mapping -->
                        <p style="margin-bottom: 15px;">
                            <span class="route-pill"><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($row['bus_stand']); ?></span>
                            <i class="fas fa-arrow-right" style="color: #ffc107; font-size: 0.9rem; margin: 0 10px;"></i>
                            <span class="route-pill"><i class="fas fa-flag-checkered"></i> <?php echo htmlspecialchars($destination); ?></span>
                        </p>
                        
                        <p><i class="fas fa-bus" style="color:#ffc107; width:20px;"></i> Bus: <strong><?php echo htmlspecialchars($row['bus_number']); ?></strong></p>
                        <p><i class="far fa-clock" style="color:#ffc107; width:20px;"></i> Departs: <strong><?php echo date('h:i A', strtotime($row['departure_time'])); ?></strong></p>
                        <p><i class="fas fa-tag" style="color:#2ecc71; width:20px;"></i> Ticket: <strong>Rs. <?php echo htmlspecialchars($row['ticket_price']); ?></strong></p>
                        
                        <p style="color:#a0aab5; font-size:0.9rem; margin-top:15px; border-top:1px solid rgba(255,255,255,0.05); padding-top:10px;">
                            Driver: <?php echo htmlspecialchars($row['driver_name']); ?> | <a href="tel:<?php echo $row['driver_phone']; ?>" style="color:#66b2ff; text-decoration:none;"><i class="fas fa-phone-alt"></i> <?php echo htmlspecialchars($row['driver_phone']); ?></a>
                        </p>
                    </div>
                    
                    <div class="booking-section" style="text-align: right; min-width: 150px;">
                        <h3 style="color: <?php echo $is_full ? '#ff6b6b' : '#2ecc71'; ?>; margin-bottom: 15px; font-size: 1.2rem;">
                            <?php echo $is_full ? "SOLD OUT" : "$available Seats Left"; ?>
                        </h3>
                        <form method="POST">
                            <input type="hidden" name="event_bus_id" value="<?php echo $row['id']; ?>">
                            <input type="hidden" name="event_date" value="<?php echo $row['event_date']; ?>">
                            <button type="submit" name="book_event" class="btn-event" <?php echo $is_full ? "disabled" : ""; ?>>
                                <?php echo $is_full ? "Bus Full" : "Book Event Ride"; ?>
                            </button>
                        </form>
                    </div>
                </div>
                <?php
            }
        } else { 
            echo "<div style='text-align:center; padding:50px; background:rgba(255,255,255,0.05); border-radius:12px; border: 1px dashed rgba(255,255,255,0.2); width:100%; max-width:600px;'>
                    <i class='fas fa-calendar-times' style='font-size:3rem; color:rgba(255,255,255,0.2); margin-bottom:15px;'></i>
                    <p style='color:#a0aab5; font-size:1.1rem; margin:0;'>No special events are currently scheduled.</p>
                  </div>"; 
        }
        ?>
    </div>
</body>
</html>