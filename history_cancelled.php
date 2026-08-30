<?php
include 'db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') { header("Location: login_student.php"); exit(); }
$student_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html lang="en">
<head><title>Cancelled Bookings</title><link rel="stylesheet" href="style.css">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body style="background: #a9dbe4;">
    <nav>
        <div class="logo">Cancelled Trips</div>
        <div class="nav-links"><a href="booking_history.php">Back</a></div>
    </nav>

    <div class="container" style="flex-direction: column; align-items: center; margin-top: 20px;">
        <?php
        $sql = "SELECT b.booking_date, d.bus_number, d.route_from, d.route_to 
                FROM bookings b JOIN drivers d ON b.driver_id = d.id 
                WHERE b.student_id='$student_id' AND b.status='cancelled' 
                ORDER BY b.booking_date DESC";
        $res = $conn->query($sql);

        if ($res->num_rows > 0) {
            while($row = $res->fetch_assoc()) {
                echo "<div class='card' style='width: 95%; max-width: 600px; text-align: left; background:#ffe6e6; border-left: 5px solid #dc3545; margin-bottom: 15px;'>
                    <h3 style='color: #dc3545; text-decoration: line-through;'>📅 {$row['booking_date']}</h3>
                    <p><strong>Bus:</strong> {$row['bus_number']}</p>
                    <p style='color:#666;'>{$row['route_from']} ➝ {$row['route_to']}</p>
                    <p style='color:#dc3545; font-weight:bold; margin-top:5px;'>Status: Cancelled</p>
                </div>";
            }
        } else { echo "<div class='card' style='text-align:center;'><p>No cancelled trips.</p></div>"; }
        ?>
    </div>
</body>
</html>