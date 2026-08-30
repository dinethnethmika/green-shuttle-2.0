<?php
include 'db.php';

// Security Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// --- APPROVE DRIVER ---
if (isset($_POST['approve_driver'])) {
    $driver_id = $_POST['driver_id'];
    $route_id = $_POST['route_id']; 

    $r_query = $conn->query("SELECT * FROM routes WHERE id='$route_id'");
    if($r_query->num_rows > 0) {
        $route_data = $r_query->fetch_assoc();
        $final_from = $route_data['start_location'];
        $final_to = $route_data['end_location'];

        $stmt = $conn->prepare("UPDATE drivers SET status='active', route_from=?, route_to=? WHERE id=?");
        $stmt->bind_param("ssi", $final_from, $final_to, $driver_id);
        
        if($stmt->execute()) {
            echo "<script>alert('✅ Driver Approved Successfully!'); window.location='admin_approvals.php';</script>";
        }
    } else {
        echo "<script>alert('Please select a valid route.');</script>";
    }
}

// --- REJECT DRIVER ---
if (isset($_GET['reject'])) {
    $id = $_GET['reject'];
    $conn->query("DELETE FROM drivers WHERE id='$id'");
    echo "<script>alert('❌ Application Rejected.'); window.location='admin_approvals.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Pending Approvals</title>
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

        .approval-card {
            background: rgba(255, 255, 255, 0.08) !important;
            backdrop-filter: blur(15px) !important;
            border: 1px solid rgba(255, 255, 255, 0.15) !important;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.25) !important;
            border-left: 5px solid #ffc107;
            margin-bottom: 20px; border-radius: 12px;
            padding: 25px; width: 100%; max-width: 800px; box-sizing: border-box;
            animation: fadeInPage 0.5s ease-out forwards;
        }
        .approval-card h3 { color: #fff; margin: 0 0 10px 0; font-size: 1.3rem; }
        .approval-card h3 small { color: #ffc107; font-weight: normal; }
        .approval-card p { color: #d0d5db; margin: 6px 0; font-size: 0.95rem; }

        .form-control-custom {
            background: rgba(15, 20, 25, 0.65) !important; border: 1px solid rgba(255, 255, 255, 0.2) !important;
            color: #ffffff !important; padding: 10px 15px !important; border-radius: 8px; flex-grow: 1;
        }
        .form-control-custom option { background: #1a1e23; color: white; }

        .btn { padding: 10px 20px; border: none; border-radius: 8px; cursor: pointer; color: white; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; transition: 0.2s; }
        .btn:hover { transform: translateY(-2px); }
        @keyframes fadeInPage { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body>

    <nav>
        <div class="logo"><i class="fas fa-user-clock" style="color:#ffc107;"></i> Pending Approvals</div>
        <div class="nav-links"><a href="admin_dashboard.php"><i class="fas fa-arrow-left"></i> Dashboard</a></div>
    </nav>

    <div class="container" style="flex-direction: column; align-items: center; padding: 30px 15px;">
        <h2 style="margin-top: 0; margin-bottom: 25px; font-weight: 600; text-shadow: 0 2px 4px rgba(0,0,0,0.5);">⏳ Driver Applications Review</h2>

        <?php
        $sql = "SELECT * FROM drivers WHERE status='pending' ORDER BY id DESC";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                ?>
                <div class="approval-card">
                    <h3><?php echo htmlspecialchars($row['name']); ?> <small>(Bus: <?php echo htmlspecialchars($row['bus_number']); ?>)</small></h3>
                    <p><strong><i class="fas fa-route" style="color:#2ecc71;"></i> Route Description:</strong> <?php echo htmlspecialchars($row['route_cities']); ?></p>
                    <p><strong><i class="fas fa-phone"></i> Mobile:</strong> <?php echo htmlspecialchars($row['mobile_number']); ?> | <strong>Email:</strong> <?php echo htmlspecialchars($row['email']); ?></p>
                    <p><strong><i class="fas fa-tag" style="color:#2ecc71;"></i> Price:</strong> Rs. <?php echo htmlspecialchars($row['ticket_price']); ?></p>
                    
                    <div style="margin-top: 20px; padding-top: 15px; border-top: 1px solid rgba(255,255,255,0.1);">
                        <form method="POST" style="display:flex; gap:12px; align-items:center; flex-wrap: wrap;">
                            <input type="hidden" name="driver_id" value="<?php echo $row['id']; ?>">
                            
                            <select name="route_id" class="form-control-custom" required>
                                <option value="" disabled selected>-- Assign Official Route --</option>
                                <?php
                                $routes = $conn->query("SELECT * FROM routes");
                                while($r = $routes->fetch_assoc()) {
                                    echo "<option value='{$r['id']}'>{$r['start_location']} ➝ {$r['end_location']}</option>";
                                }
                                ?>
                            </select>

                            <button type="submit" name="approve_driver" class="btn" style="background: #28a745;">
                                <i class="fas fa-check"></i> Approve
                            </button>
                            <a href="admin_approvals.php?reject=<?php echo $row['id']; ?>" onclick="return confirm('Reject and delete this application?');" class="btn" style="background: #dc3545;">
                                <i class="fas fa-times"></i> Reject
                            </a>
                        </form>
                    </div>
                </div>
                <?php
            }
        } else {
            echo "<div class='approval-card' style='text-align: center; border-left-color: #6c757d; padding: 50px;'>
                    <i class='fas fa-inbox' style='font-size: 3rem; color: rgba(255,255,255,0.2); margin-bottom: 15px; display: block;'></i>
                    <p style='color: #a0aab5; font-size: 1.1rem; margin: 0;'>No pending driver applications found.</p>
                  </div>";
        }
        ?>
    </div>
</body>
</html>