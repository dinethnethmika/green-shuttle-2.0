<?php
include 'db.php';

// Security Check
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

// CAPTURE NEW FIELDS SAFELY WITH FALLBACKS (Prevents Undefined Warnings)
$driver_id = $_POST['driver_id'] ?? '';
$date = $_POST['travel_date'] ?? '';
$price = $_POST['price'] ?? 0; 
$drop_off = $_POST['drop_off'] ?? ''; 
$source_page = $_POST['source_page'] ?? ''; 

if(empty($driver_id) || empty($date)) {
    echo "Error: Missing booking data. Please navigate here from the booking page."; exit();
}

// Fetch Price & Details
if ($source_page == 'event') {
    $q = $conn->query("SELECT * FROM event_buses WHERE id='$driver_id'");
    $bus = $q->fetch_assoc();
    $price = $bus['ticket_price'];
    $bus_num = $bus['bus_number'];
} else {
    $q = $conn->query("SELECT * FROM drivers WHERE id='$driver_id'");
    $bus = $q->fetch_assoc();
    $price = $bus['ticket_price'];
    $bus_num = $bus['bus_number'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Confirm Payment</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        /* --- Premium Glass Payment Card --- */
        .pay-card {
            background: rgba(255, 255, 255, 0.08) !important;
            backdrop-filter: blur(20px) !important;
            -webkit-backdrop-filter: blur(20px) !important;
            border: 1px solid rgba(255, 255, 255, 0.15) !important;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3) !important;
            border-top: 5px solid #28a745;
            
            padding: 40px 30px; 
            max-width: 420px; 
            margin: 80px auto;
            border-radius: 15px; 
            text-align: center; 
            color: white;
            animation: fadeInPage 0.6s ease-out forwards;
        }

        .pay-card h2 { 
            color: #ffffff; 
            text-shadow: 0 2px 4px rgba(0,0,0,0.5); 
            margin: 0 0 25px 0; 
            font-size: 1.8rem; 
        }

        /* Inner box for ticket details */
        .details-box {
            background: rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.05);
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .details-box p { 
            color: #d0d5db; 
            margin: 8px 0; 
            font-size: 1.05rem; 
        }
        
        .details-box strong { color: #ffffff; }

        .price-tag { 
            font-size: 2.5rem; 
            color: #2ecc71; 
            font-weight: bold; 
            margin: 20px 0 5px 0; 
            text-shadow: 0 0 15px rgba(46, 204, 113, 0.3);
        }

        /* Premium Buttons */
        .btn-pay { 
            width: 100%; 
            padding: 15px; 
            margin-top: 15px; 
            border: none; 
            border-radius: 10px; 
            cursor: pointer; 
            font-size: 1.05rem; 
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        .btn-cash { 
            background: rgba(255, 255, 255, 0.1); 
            color: white; 
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .btn-cash:hover { 
            background: rgba(255, 255, 255, 0.2); 
            transform: translateY(-3px); 
        }

        .btn-online { 
            background: #28a745; 
            color: white; 
            box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
        }
        
        .btn-online:hover { 
            background: #218838; 
            transform: translateY(-3px); 
            box-shadow: 0 8px 20px rgba(40, 167, 69, 0.4);
        }
    </style>
</head>
<body>

    <nav>
        <div class="logo"><i class="fas fa-bus-alt"></i> Green Shuttle</div>
        <div class="nav-links">
            <a href="student_home.php"><i class="fas fa-times"></i> Cancel Payment</a>
        </div>
    </nav>

    <div class="pay-card">
        <h2><i class="fas fa-ticket-alt" style="color: #28a745;"></i> Confirm Ticket</h2>
        
        <div class="details-box">
            <p><i class="fas fa-bus" style="color: #28a745; width: 20px;"></i> Bus: <strong><?php echo $bus_num; ?></strong></p>
            <p><i class="far fa-calendar-alt" style="color: #28a745; width: 20px;"></i> Date: <strong><?php echo $date; ?></strong></p>
        </div>
        
        <div class="price-tag">Rs. <?php echo $price; ?></div>
        <p style="color: #a0aab5; font-size: 0.95rem; margin-bottom: 25px;">Select Payment Method</p>

        <form action="booking_action.php" method="POST">
            <input type="hidden" name="driver_id" value="<?php echo $driver_id; ?>">
            <input type="hidden" name="travel_date" value="<?php echo $date; ?>">
            <input type="hidden" name="price" value="<?php echo $price; ?>">
            <input type="hidden" name="drop_off" value="<?php echo $drop_off; ?>">
            <input type="hidden" name="source_page" value="<?php echo $source_page; ?>">

            <button type="submit" name="pay_method" value="Online" class="btn-pay btn-online">
                <i class="fas fa-credit-card"></i> Pay Online (Card)
            </button>

            <button type="submit" name="pay_method" value="Cash" class="btn-pay btn-cash">
                <i class="fas fa-money-bill-wave"></i> Pay Cash to Driver
            </button>
        </form>
    </div>

</body>
</html>