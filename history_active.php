<?php
include 'db.php';
// Security Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') { header("Location: login_student.php"); exit(); }
$student_id = $_SESSION['user_id'];
$today = date('Y-m-d');

// HANDLE CANCELLATION
if (isset($_POST['cancel_booking'])) {
    $id = $_POST['booking_id'];
    $conn->query("UPDATE bookings SET status='cancelled' WHERE id='$id' AND student_id='$student_id'");
    echo "<script>alert('Booking Cancelled'); window.location='history_active.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head><title>Active Bookings</title><link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body style="background: #a9dbe4;">
    <nav>
        <div class="logo">Active Bookings</div>
        <div class="nav-links"><a href="booking_history.php">Back</a></div>
    </nav>

    <div class="container" style="flex-direction: column; align-items: center; margin-top: 20px;">
        <?php
        // Fetch Future Confirmed Bookings
        $sql = "SELECT b.id, b.booking_date, d.bus_number, d.route_from, d.route_to, d.departure_time 
                FROM bookings b JOIN drivers d ON b.driver_id = d.id 
                WHERE b.student_id='$student_id' AND b.status='confirmed' AND b.booking_date >= '$today' 
                ORDER BY b.booking_date ASC";
        $res = $conn->query($sql);

        if ($res->num_rows > 0) {
            while($row = $res->fetch_assoc()) {
                echo "<div class='card' style='width: 95%; max-width: 600px; text-align: left; border-left: 5px solid #28a745; margin-bottom: 15px;'>
                    <h3 style='color: #28a745;'>📅 {$row['booking_date']}</h3>
                    <p><strong>Bus:</strong> {$row['bus_number']} | <strong>Time:</strong> {$row['departure_time']}</p>
                    <p style='color:#666;'>{$row['route_from']} ➝ {$row['route_to']}</p>
                    <div style='margin-top: 10px; text-align: right;'>
                        <form method='POST' onsubmit='return confirm(\"Cancel this trip?\");'>
                            <input type='hidden' name='booking_id' value='{$row['id']}'>
                            <button type='submit' name='cancel_booking' class='btn' style='background:#dc3545; color:white; padding:5px 15px; font-size:0.9rem;'>Cancel Booking</button>
                        </form>
                    </div>
                </div>";
            }
        } else { echo "<div class='card' style='text-align:center;'><p>No active bookings.</p></div>"; }
        ?>
    </div>
</body>
</html>