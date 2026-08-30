<?php
include 'db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') { header("Location: login.php"); exit(); }

// ADD EVENT BUS
if (isset($_POST['add_event'])) {
    $bus = $_POST['bus_number'];
    $route = $_POST['route']; // Used as Event Name
    $destination = $_POST['destination']; // NEW: Destination
    $driver = $_POST['driver_name'];
    $phone = $_POST['driver_phone'];
    $stand = $_POST['bus_stand'];
    $date = $_POST['event_date'];
    $time = $_POST['departure_time'];
    $email = $_POST['email'];
    $price = $_POST['ticket_price'];
    $seats = $_POST['total_seats']; 

    // Insert into Database (Added destination column)
    $stmt = $conn->prepare("INSERT INTO event_buses (bus_number, route, destination, driver_name, driver_phone, bus_stand, event_date, departure_time, contact_email, ticket_price, total_seats) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssssssdi", $bus, $route, $destination, $driver, $phone, $stand, $date, $time, $email, $price, $seats);
    
    if($stmt->execute()) {
        echo "<script>alert('Event Bus Added Successfully!'); window.location='manage_events.php';</script>";
    } else {
        echo "<script>alert('Error adding bus. Did you run the ALTER TABLE command?');</script>";
    }
}

// DELETE EVENT BUS
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM event_buses WHERE id='$id'");
    header("Location: manage_events.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Manage Events</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            background: linear-gradient(rgba(15, 20, 25, 0.8), rgba(15, 20, 25, 0.9)), url('bus-bg.jpg') no-repeat center center fixed !important;
            background-size: cover !important;
            font-family: 'Poppins', 'Segoe UI', sans-serif;
            color: #ffffff; margin: 0; padding: 0;
        }
        nav { 
            background: rgba(0, 0, 0, 0.4) !important; backdrop-filter: blur(15px); 
            border-bottom: 1px solid rgba(255, 255, 255, 0.1); padding: 15px 30px; 
            display: flex; justify-content: space-between; align-items: center; 
        }
        .logo { font-size: 1.3rem; font-weight: 700; color: #fff; }
        .nav-links a { color: #fff; text-decoration: none; background: rgba(255,255,255,0.1); padding: 8px 15px; border-radius: 6px; transition: 0.3s; }
        .nav-links a:hover { background: rgba(255,255,255,0.2); }

        .glass-card {
            background: rgba(255, 255, 255, 0.08) !important;
            backdrop-filter: blur(15px) !important;
            border: 1px solid rgba(255, 255, 255, 0.15) !important;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.25) !important;
            border-radius: 12px; padding: 30px; margin-bottom: 30px;
        }
        .form-control {
            background: rgba(15, 20, 25, 0.65) !important; border: 1px solid rgba(255, 255, 255, 0.2) !important;
            color: #ffffff !important; padding: 12px 15px !important; border-radius: 8px; width: 100%; box-sizing: border-box;
        }
        .form-control:focus { outline: none !important; border-color: #ffc107 !important; box-shadow: 0 0 10px rgba(255,193,7,0.4) !important; }
        .form-control::placeholder { color: rgba(255,255,255,0.4); }

        table { width: 100%; border-collapse: collapse; background: transparent !important; }
        th { background: rgba(0, 0, 0, 0.4); padding: 15px; text-align: left; color: #a0aab5; font-size: 0.9rem; text-transform: uppercase; }
        td { padding: 15px; border-bottom: 1px solid rgba(255, 255, 255, 0.1); color: #ffffff; }
        tr:hover { background: rgba(255, 255, 255, 0.05); }
    </style>
</head>
<body>
    <nav>
        <div class="logo"><i class="fas fa-calendar-star" style="color:#ffc107;"></i> Manage Event Rides</div>
        <div class="nav-links"><a href="admin_dashboard.php"><i class="fas fa-arrow-left"></i> Dashboard</a></div>
    </nav>

    <div class="container" style="flex-direction: column; padding: 25px 15px; max-width: 1100px; margin: 0 auto;">
        
        <div class="glass-card" style="width: 100%; box-sizing: border-box;">
            <h3 style="margin: 0 0 20px 0; color: #ffffff;"><i class="fas fa-bus" style="color: #ffc107;"></i> Add Special Event Bus</h3>
            <form method="POST" style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <input type="text" name="bus_number" placeholder="Bus Number (e.g. NB-9999)" required class="form-control">
                <input type="text" name="route" placeholder="Event Name (e.g. Batch Trip)" required class="form-control">
                
                <input type="text" name="bus_stand" placeholder="Pickup Stand / Location" required class="form-control">
                <input type="text" name="destination" placeholder="Destination (e.g. Ella)" required class="form-control">

                <input type="text" name="driver_name" placeholder="Driver Name" required class="form-control">
                <input type="text" name="driver_phone" placeholder="Driver Mobile Number" required class="form-control">
                
                <input type="date" name="event_date" required class="form-control">
                <input type="time" name="departure_time" required class="form-control">
                
                <input type="number" name="total_seats" placeholder="Total Seats" value="45" required class="form-control">
                <input type="number" step="0.01" name="ticket_price" placeholder="Ticket Price (LKR)" required class="form-control">
                
                <input type="email" name="email" placeholder="Contact Email" class="form-control" style="grid-column: span 2;">
                
                <button type="submit" name="add_event" class="btn" style="grid-column: span 2; padding: 14px; background: #ffc107; color: #000; border: none; border-radius: 8px; font-weight: 600; cursor: pointer;">
                    <i class="fas fa-plus-circle"></i> Schedule Event Bus
                </button>
            </form>
        </div>

        <div class="glass-card" style="width: 100%; padding: 0; overflow: hidden; box-sizing: border-box;">
            <h3 style="margin: 0; padding: 20px; background: rgba(0,0,0,0.2); color: #fff; font-size: 1.2rem;">
                <i class="fas fa-calendar-alt"></i> Scheduled Event Buses
            </h3>
            <table>
                <tr><th>Date</th><th>Event</th><th>Destination</th><th>Bus No</th><th>Seats</th><th>Price</th><th>Action</th></tr>
                <?php
                $res = $conn->query("SELECT * FROM event_buses ORDER BY event_date ASC");
                if($res->num_rows > 0) {
                    while($row = $res->fetch_assoc()) {
                        $price = isset($row['ticket_price']) ? $row['ticket_price'] : '200.00';
                        $seats = isset($row['total_seats']) ? $row['total_seats'] : '45'; 
                        
                        echo "<tr>
                            <td>{$row['event_date']}</td>
                            <td style='font-weight: 600; color: #ffc107;'>{$row['route']}</td>
                            <td style='color: #d0d5db;'>{$row['destination']}</td>
                            <td>{$row['bus_number']}</td>
                            <td>$seats Seats</td>
                            <td style='font-weight:bold; color:#2ecc71;'>Rs. $price</td>
                            <td><a href='manage_events.php?delete={$row['id']}' onclick=\"return confirm('Delete this event?');\" style='color: #ff6b6b; background: rgba(220,53,69,0.2); padding: 6px 12px; border-radius: 6px; text-decoration: none;'><i class='fas fa-trash'></i></a></td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='7' style='text-align: center; padding: 30px; color: #a0aab5;'>No upcoming events scheduled.</td></tr>";
                }
                ?>
            </table>
        </div>
    </div>
</body>
</html>