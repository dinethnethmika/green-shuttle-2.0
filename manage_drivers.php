<?php
include 'db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') { header("Location: login.php"); exit(); }

// ADD DRIVER (Manual Admin Add)
if (isset($_POST['add_driver'])) {
    $name = $_POST['name'];
    $bus_num = $_POST['bus_number'];
    $pass = $_POST['password'];
    $route_id = $_POST['route_id'];
    
    // Fetch route details
    $r_query = $conn->query("SELECT * FROM routes WHERE id='$route_id'");
    $route_data = $r_query->fetch_assoc();
    $from = $route_data['start_location'];
    $to = $route_data['end_location'];

    $time = $_POST['departure_time'];
    $seats = $_POST['total_seats'];
    $mobile = $_POST['mobile'];
    $email = $_POST['email'];
    $price = $_POST['ticket_price']; 
    $status = 'active'; 

    $stmt = $conn->prepare("INSERT INTO drivers (name, bus_number, password, route_from, route_to, departure_time, total_seats, mobile_number, email, ticket_price, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssissds", $name, $bus_num, $pass, $from, $to, $time, $seats, $mobile, $email, $price, $status);
    
    if($stmt->execute()) {
        echo "<script>alert('Driver Added Successfully!'); window.location='manage_drivers.php';</script>";
    } else {
        echo "<script>alert('Error adding driver.');</script>";
    }
}

// DELETE DRIVER
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM drivers WHERE id='$id'");
    header("Location: manage_drivers.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Manage Drivers</title>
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
        .form-control:focus { outline: none !important; border-color: #28a745 !important; box-shadow: 0 0 10px rgba(40,167,69,0.4) !important; }
        .form-control option { background: #1a1e23; color: white; }
        .form-control::placeholder { color: rgba(255,255,255,0.4); }

        table { width: 100%; border-collapse: collapse; background: transparent !important; }
        th { background: rgba(0, 0, 0, 0.4); padding: 15px; text-align: left; color: #a0aab5; font-size: 0.9rem; text-transform: uppercase; }
        td { padding: 15px; border-bottom: 1px solid rgba(255, 255, 255, 0.1); color: #ffffff; }
        tr:hover { background: rgba(255, 255, 255, 0.05); }
    </style>
</head>
<body>
    <nav>
        <div class="logo"><i class="fas fa-steering-wheel" style="color:#66b2ff;"></i> Manage Drivers</div>
        <div class="nav-links"><a href="admin_dashboard.php"><i class="fas fa-arrow-left"></i> Dashboard</a></div>
    </nav>

    <div class="container" style="flex-direction: column; padding: 25px 15px; max-width: 1000px; margin: 0 auto;">
        
        <div class="glass-card" style="width: 100%; box-sizing: border-box;">
            <h3 style="margin: 0 0 20px 0; color: #ffffff;"><i class="fas fa-user-plus" style="color: #2ecc71;"></i> Add New Active Driver</h3>
            <form method="POST" style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <input type="text" name="name" placeholder="Driver Full Name" required class="form-control">
                <input type="text" name="bus_number" placeholder="Bus Number (e.g., NB-1234)" required class="form-control">
                <input type="password" name="password" placeholder="Account Password" required class="form-control">
                <input type="number" name="total_seats" placeholder="Total Seats" value="40" required class="form-control">
                
                <div style="grid-column: span 2;">
                    <select name="route_id" class="form-control" required>
                        <option value="" disabled selected>-- Choose an Existing Route --</option>
                        <?php
                        $r_res = $conn->query("SELECT * FROM routes ORDER BY start_location ASC");
                        while($r = $r_res->fetch_assoc()) {
                            echo "<option value='{$r['id']}'>{$r['start_location']} ➝ {$r['end_location']}</option>";
                        }
                        ?>
                    </select>
                </div>

                <input type="time" name="departure_time" required class="form-control">
                <input type="text" name="mobile" placeholder="Mobile Number" class="form-control">
                <input type="email" name="email" placeholder="Email Address" class="form-control">
                <input type="number" step="0.01" name="ticket_price" placeholder="Ticket Price (LKR)" required class="form-control">
                
                <button type="submit" name="add_driver" class="btn btn-success" style="grid-column: span 2; padding: 14px; background: #28a745; border: none; border-radius: 8px; font-weight: 600; color: white; cursor: pointer;">
                    <i class="fas fa-plus"></i> Register & Activate Driver
                </button>
            </form>
        </div>

        <div class="glass-card" style="width: 100%; padding: 0; overflow: hidden; box-sizing: border-box;">
            <h3 style="margin: 0; padding: 20px; background: rgba(0,0,0,0.2); color: #fff; font-size: 1.2rem;">
                <i class="fas fa-bus"></i> Active Drivers List
            </h3>
            <table>
                <tr><th>Bus No</th><th>Driver Name</th><th>Route</th><th>Price</th><th>Action</th></tr>
                <?php
                $res = $conn->query("SELECT * FROM drivers WHERE status='active'");
                if($res->num_rows > 0) {
                    while($row = $res->fetch_assoc()) {
                        $price = isset($row['ticket_price']) ? $row['ticket_price'] : '150.00';
                        echo "<tr>
                            <td><strong>{$row['bus_number']}</strong></td>
                            <td>{$row['name']}</td>
                            <td style='color: #d0d5db;'>{$row['route_from']} ➝ {$row['route_to']}</td>
                            <td style='font-weight:bold; color:#2ecc71;'>Rs. $price</td>
                            <td><a href='manage_drivers.php?delete={$row['id']}' onclick=\"return confirm('Delete this driver?');\" style='color: #ff6b6b; background: rgba(220,53,69,0.2); padding: 6px 12px; border-radius: 6px; text-decoration: none;'><i class='fas fa-trash'></i></a></td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='5' style='text-align: center; padding: 30px; color: #a0aab5;'>No active drivers found.</td></tr>";
                }
                ?>
            </table>
        </div>
    </div>
</body>
</html>