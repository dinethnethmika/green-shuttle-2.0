<?php
include 'db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') { header("Location: login.php"); exit(); }

// ADD NEW ROUTE PAIR
if (isset($_POST['add_route'])) {
    $start = $_POST['start_location'];
    $end = $_POST['end_location'];
    
    $check = $conn->query("SELECT * FROM routes WHERE start_location='$start' AND end_location='$end'");
    if ($check->num_rows > 0) {
        echo "<script>alert('Error: This route already exists!');</script>";
    } else {
        $conn->query("INSERT INTO routes (start_location, end_location) VALUES ('$start', '$end')");
        echo "<script>alert('New Route Added Successfully!'); window.location='manage_routes.php';</script>";
    }
}

// DELETE ROUTE
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM routes WHERE id='$id'");
    header("Location: manage_routes.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Manage Routes</title>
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
        .form-control::placeholder { color: rgba(255,255,255,0.4); }

        table { width: 100%; border-collapse: collapse; background: transparent !important; }
        th { background: rgba(0, 0, 0, 0.4); padding: 15px; text-align: left; color: #a0aab5; font-size: 0.9rem; text-transform: uppercase; }
        td { padding: 15px; border-bottom: 1px solid rgba(255, 255, 255, 0.1); color: #ffffff; }
        tr:hover { background: rgba(255, 255, 255, 0.05); }
    </style>
</head>
<body>
    <nav>
        <div class="logo"><i class="fas fa-map-signs" style="color:#2ecc71;"></i> Manage Routes</div>
        <div class="nav-links"><a href="manage_drivers.php"><i class="fas fa-arrow-left"></i> Drivers Panel</a></div>
    </nav>

    <div class="container" style="flex-direction: column; padding: 25px 15px; max-width: 900px; margin: 0 auto;">
        
        <div class="glass-card" style="width: 100%; box-sizing: border-box;">
            <h3 style="margin: 0 0 10px 0; color: #ffffff;"><i class="fas fa-plus-circle" style="color: #2ecc71;"></i> Add New Route Pair</h3>
            <p style="color: #a0aab5; font-size: 0.9rem; margin-bottom: 20px;">Define destination points for your transport network.</p>
            
            <form method="POST" style="display: flex; gap: 15px; align-items: flex-end; flex-wrap: wrap;">
                <div style="flex: 1; min-width: 250px;">
                    <label style="font-size: 0.85rem; color: #a0aab5; display: block; margin-bottom: 5px;">Starting Point</label>
                    <input type="text" name="start_location" placeholder="e.g. Kandy" required class="form-control">
                </div>
                
                <div style="flex: 1; min-width: 250px;">
                    <label style="font-size: 0.85rem; color: #a0aab5; display: block; margin-bottom: 5px;">Destination</label>
                    <input type="text" name="end_location" placeholder="e.g. Colombo" required class="form-control">
                </div>

                <button type="submit" name="add_route" class="btn btn-success" style="height: 45px; padding: 0 25px; background: #28a745; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer;">
                    <i class="fas fa-plus"></i> Add Route
                </button>
            </form>
        </div>

        <div class="glass-card" style="width: 100%; padding: 0; overflow: hidden; box-sizing: border-box;">
            <h3 style="margin: 0; padding: 20px; background: rgba(0,0,0,0.2); color: #fff; font-size: 1.2rem;">
                <i class="fas fa-list"></i> Configured Routes
            </h3>
            <table>
                <tr><th>Starting Point</th><th style="text-align: center;">Direction</th><th>Destination</th><th style="text-align: center;">Action</th></tr>
                <?php
                $sql = "SELECT * FROM routes ORDER BY start_location ASC";
                $result = $conn->query($sql);
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>
                                <td style='font-weight: 600;'>{$row['start_location']}</td>
                                <td style='text-align: center; color: #2ecc71;'><i class='fas fa-long-arrow-alt-right'></i></td>
                                <td style='font-weight: 600;'>{$row['end_location']}</td>
                                <td style='text-align: center;'>
                                    <a href='manage_routes.php?delete={$row['id']}' onclick=\"return confirm('Delete route?');\" style='color: #ff6b6b; background: rgba(220,53,69,0.2); padding: 6px 12px; border-radius: 6px; text-decoration: none;'><i class='fas fa-trash'></i></a>
                                </td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='4' style='text-align: center; padding: 30px; color: #a0aab5;'>No routes configured yet.</td></tr>";
                }
                ?>
            </table>
        </div>
    </div>
</body>
</html>