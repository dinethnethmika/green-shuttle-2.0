<?php
include 'db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') { header("Location: login_student.php"); exit(); }
$student_id = $_SESSION['user_id'];
$today = date('Y-m-d');
?>

<!DOCTYPE html>
<html lang="en">
<head><title>Completed Bookings</title><link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
    /* Modal & Rating Styles */
    .modal { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); }
    .modal-content { background: white; margin: 15% auto; padding: 25px; width: 90%; max-width: 400px; border-radius: 10px; text-align: center; }
    .close-btn { float: right; font-size: 24px; cursor: pointer; }
    .rating-stars { display: flex; flex-direction: row-reverse; justify-content: center; gap: 5px; margin: 15px 0; }
    .rating-stars input { display: none; }
    .rating-stars label { font-size: 30px; color: #ccc; cursor: pointer; }
    .rating-stars input:checked ~ label, .rating-stars label:hover, .rating-stars label:hover ~ label { color: #ffc107; }
</style>
</head>
<body style="background: #a9dbe4;;">
    <nav>
        <div class="logo">Completed Trips</div>
        <div class="nav-links"><a href="booking_history.php">Back</a></div>
    </nav>

    <div class="container" style="flex-direction: column; align-items: center; margin-top: 20px;">
        <?php
        // Fetch Past Confirmed Bookings
        $sql = "SELECT b.id, b.booking_date, b.driver_id, d.bus_number, d.name as driver_name, d.route_from, d.route_to 
                FROM bookings b JOIN drivers d ON b.driver_id = d.id 
                WHERE b.student_id='$student_id' AND b.status='confirmed' AND b.booking_date < '$today' 
                ORDER BY b.booking_date DESC";
        $res = $conn->query($sql);

        if ($res->num_rows > 0) {
            while($row = $res->fetch_assoc()) {
                echo "<div class='card' style='width: 95%; max-width: 600px; text-align: left; border-left: 5px solid #007bff; margin-bottom: 15px;'>
                    <h3 style='color: #007bff;'>✅ Completed: {$row['booking_date']}</h3>
                    <p><strong>Driver:</strong> {$row['driver_name']} ({$row['bus_number']})</p>
                    <p style='color:#666;'>{$row['route_from']} ➝ {$row['route_to']}</p>
                    <div style='margin-top: 10px; text-align: right;'>
                        <button onclick=\"openRateModal('{$row['driver_id']}', '{$row['driver_name']}')\" class='btn' style='background:#ffc107; color:black; padding:5px 15px; font-weight:bold;'>⭐ Rate Driver</button>
                    </div>
                </div>";
            }
        } else { echo "<div class='card' style='text-align:center;'><p>No completed trips yet.</p></div>"; }
        ?>
    </div>

    <div id="rateModal" class="modal">
        <div class="modal-content">
            <span class="close-btn" onclick="document.getElementById('rateModal').style.display='none'">&times;</span>
            <h3>Rate Driver</h3>
            <p id="d_name" style="color:#666;">Driver Name</p>
            <form action="rate_driver.php" method="POST">
                <input type="hidden" name="driver_id" id="d_id">
                <div class="rating-stars">
                    <input type="radio" name="rating" id="s5" value="5"><label for="s5">★</label>
                    <input type="radio" name="rating" id="s4" value="4"><label for="s4">★</label>
                    <input type="radio" name="rating" id="s3" value="3"><label for="s3">★</label>
                    <input type="radio" name="rating" id="s2" value="2"><label for="s2">★</label>
                    <input type="radio" name="rating" id="s1" value="1"><label for="s1">★</label>
                </div>
                <textarea name="comment" placeholder="Any comments?" style="width:100%; margin-bottom:10px; padding:8px;"></textarea>
                <button type="submit" name="submit_rating" class="btn" style="background:#28a745; width:100%; color:white;">Submit Review</button>
            </form>
        </div>
    </div>

    <script>
        function openRateModal(id, name) {
            document.getElementById('rateModal').style.display = 'block';
            document.getElementById('d_id').value = id;
            document.getElementById('d_name').innerText = "Driver: " + name;
        }
        window.onclick = function(event) { if (event.target == document.getElementById('rateModal')) { document.getElementById('rateModal').style.display = "none"; } }
    </script>
</body>
</html>