<?php
include 'db.php';

// Define upload directory
$upload_dir = 'uploads/';
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

if (isset($_POST['register'])) {
    // --- 1. HANDLE FILE UPLOADS ---
    $licence_path = "";
    $driver_photo_path = "";
    
    if(isset($_FILES['licence_pic']) && $_FILES['licence_pic']['error'] == 0) {
        $ext = pathinfo($_FILES['licence_pic']['name'], PATHINFO_EXTENSION);
        $licence_path = $upload_dir . time() . '_licence.' . $ext;
        move_uploaded_file($_FILES['licence_pic']['tmp_name'], $licence_path);
    }
    
    if(isset($_FILES['driver_pic']) && $_FILES['driver_pic']['error'] == 0) {
        $ext = pathinfo($_FILES['driver_pic']['name'], PATHINFO_EXTENSION);
        $driver_photo_path = $upload_dir . time() . '_photo.' . $ext;
        move_uploaded_file($_FILES['driver_pic']['tmp_name'], $driver_photo_path);
    }

    // --- 2. COLLECT DATA ---
    $name = $_POST['name']; 
    $nic = $_POST['nic']; 
    $phone = $_POST['phone'];
    $whatsapp = $_POST['whatsapp']; 
    $email = $_POST['email'];
    $emg_name = $_POST['emg_name']; 
    $emg_phone = $_POST['emg_phone'];
    
    $role = $_POST['driver_role']; 
    $alt_driver = $_POST['alt_driver']; 
    $bus_number = $_POST['bus_number'];
    $seats = $_POST['seats']; 
    $child_count = $_POST['child_count'];

    $route_desc = $_POST['route_desc'];
    $ticket_price = $_POST['ticket_price']; 
    
    // Time Schedule
    $t_m_start = $_POST['t_m_start']; $t_m_arr = $_POST['t_m_arr'];
    $t_a_start = $_POST['t_a_start']; $t_a_arr = $_POST['t_a_arr'];
    
    // Stops
    $s1=$_POST['s1']; $p1=$_POST['p1']; $s2=$_POST['s2']; $p2=$_POST['p2'];
    $s3=$_POST['s3']; $p3=$_POST['p3']; $s4=$_POST['s4']; $p4=$_POST['p4'];
    $s5=$_POST['s5']; $p5=$_POST['p5'];

    $password = $_POST['password']; 

    // --- CRITICAL FIX: Set Status to Pending ---
    $status = 'pending'; 
    $default_route = 'Pending Assignment';

    $check = $conn->query("SELECT * FROM drivers WHERE email='$email'");
    if ($check->num_rows > 0) {
        echo "<script>alert('Error: Email already registered!'); window.location='register_driver.php';</script>";
    } else {
        $sql = "INSERT INTO drivers (
            name, nic_number, mobile_number, whatsapp_number, email, emergency_name, emergency_phone, 
            driver_role, licence_photo, driver_photo,
            alt_driver_details, bus_number, total_seats, current_child_count,
            route_cities, ticket_price, time_morning_start, time_morning_arrival, time_afternoon_start, time_afternoon_arrival,
            stop_1, price_1, stop_2, price_2, stop_3, price_3, stop_4, price_4, stop_5, price_5,
            password, status, route_from, route_to
        ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";

        $stmt = $conn->prepare($sql);
        
        // Old line had 32 chars, we need 34. I added 'ss' at the end.
$stmt->bind_param("ssssssssssssissdsssssdsdsdsdsdsdssss", 
    $name, $nic, $phone, $whatsapp, $email, $emg_name, $emg_phone,
    $role, $licence_path, $driver_photo_path,
    $alt_driver, $bus_number, $seats, $child_count,
    $route_desc, $ticket_price, $t_m_start, $t_m_arr, $t_a_start, $t_a_arr,
    $s1, $p1, $s2, $p2, $s3, $p3, $s4, $p4, $s5, $p5,
    $password, $status, $default_route, $default_route
);
        
        if ($stmt->execute()) {
            echo "<script>alert('✅ Application Submitted!\\n\\nPlease wait for Admin approval.'); window.location='login.php';</script>";
        } else {
            echo "<script>alert('Database Error: " . $stmt->error . "');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Driver Registration</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        /* --- GLOBAL RESETS --- */
        body { 
            background: #f0f2f5; 
            font-family: 'Poppins', sans-serif; 
            margin: 0; padding: 20px; 
            display: flex; justify-content: center; align-items: center; min-height: 100vh;
        }

        /* --- WIZARD CONTAINER --- */
        .wizard-container { 
            width: 100%; max-width: 750px; 
            background: white; 
            padding: 40px; 
            border-radius: 20px; 
            box-shadow: 0 15px 35px rgba(0,0,0,0.1); 
            position: relative; overflow: hidden;
        }

        h2 { text-align: center; color: #333; margin-bottom: 10px; font-weight: 600; }
        p.subtitle { text-align: center; color: #777; font-size: 0.9rem; margin-bottom: 30px; }

        /* --- MODERN PROGRESS BAR --- */
        .progress-bar-container { position: relative; margin-bottom: 40px; margin-top: 20px; }
        .progress-line-bg { 
            position: absolute; top: 50%; left: 0; width: 100%; height: 4px; background: #e9ecef; z-index: 1; transform: translateY(-50%);
        }
        .progress-line-fill {
            position: absolute; top: 50%; left: 0; height: 4px; background: #28a745; z-index: 2; transform: translateY(-50%); transition: width 0.4s ease; width: 0%;
        }
        .progress-steps { display: flex; justify-content: space-between; position: relative; z-index: 3; }
        .step-ind { 
            width: 35px; height: 35px; background: #e9ecef; border-radius: 50%; 
            display: flex; justify-content: center; align-items: center; 
            font-weight: 600; color: #999; border: 3px solid white; 
            transition: all 0.4s ease; box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .step-ind.active { background: #28a745; color: white; transform: scale(1.1); box-shadow: 0 4px 10px rgba(40,167,69,0.3); }

        /* --- FORM STEPS & ANIMATIONS --- */
        .form-step { display: none; animation: slideUp 0.5s cubic-bezier(0.25, 1, 0.5, 1); }
        .form-step.active { display: block; }
        @keyframes slideUp { 
            from { opacity: 0; transform: translateY(20px); } 
            to { opacity: 1; transform: translateY(0); } 
        }

        /* --- INPUT FIELDS (Modern & Clean) --- */
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: 500; color: #444; font-size: 0.95rem; }
        
        input[type="text"], input[type="email"], input[type="number"], input[type="password"], input[type="time"], textarea, select, input[type="file"] { 
            width: 100%; padding: 14px 16px; 
            border: 1px solid #e1e1e1; border-radius: 10px; 
            background: #f9f9f9; color: #333; 
            font-family: 'Poppins', sans-serif; font-size: 0.95rem;
            transition: all 0.3s ease; box-sizing: border-box;
        }

        input:focus, textarea:focus, select:focus { 
            border-color: #28a745; background: white; 
            outline: none; box-shadow: 0 0 0 4px rgba(40, 167, 69, 0.1); 
        }

        textarea { resize: vertical; min-height: 80px; }

        /* --- BUTTONS (Gradient & Lift) --- */
        .btn-group { display: flex; justify-content: space-between; margin-top: 30px; }
        
        .btn { 
            padding: 12px 30px; border: none; border-radius: 50px; 
            cursor: pointer; font-weight: 600; font-size: 1rem; 
            transition: all 0.3s ease; display: flex; align-items: center; gap: 8px;
        }

        .btn-next { 
            background: linear-gradient(135deg, #28a745 0%, #218838 100%); 
            color: white; box-shadow: 0 4px 15px rgba(40,167,69,0.3);
        }
        .btn-next:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(40,167,69,0.4); }

        .btn-prev { 
            background: #e9ecef; color: #666; 
        }
        .btn-prev:hover { background: #dde2e6; color: #333; }

        /* --- SECTION HEADERS --- */
        h3 { 
            color: #28a745; margin-bottom: 20px; font-size: 1.3rem; 
            border-bottom: 2px solid #f0f0f0; padding-bottom: 10px; 
        }
        h4 { color: #555; margin-top: 25px; margin-bottom: 15px; }

        /* --- GRID LAYOUTS --- */
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .stop-row { display: grid; grid-template-columns: 2fr 1fr; gap: 15px; margin-bottom: 10px; }

        /* --- MOBILE RESPONSIVE --- */
        @media (max-width: 600px) {
            .wizard-container { padding: 25px; }
            .grid-2 { grid-template-columns: 1fr; }
            .btn { width: 100%; justify-content: center; }
            .btn-group { flex-direction: column-reverse; gap: 10px; }
        }
    </style>
</head>
<body>

    <div class="wizard-container">
        <h2>Driver Application</h2>
        <p class="subtitle">Join the Green Shuttle Team</p>
        
        <div class="progress-bar-container">
            <div class="progress-line-bg"></div>
            <div class="progress-line-fill" id="progressLine"></div>
            <div class="progress-steps">
                <div class="step-ind active">1</div>
                <div class="step-ind">2</div>
                <div class="step-ind">3</div>
                <div class="step-ind">4</div>
                <div class="step-ind">5</div>
            </div>
        </div>

        <form method="POST" enctype="multipart/form-data" id="regForm">
            
            <div class="form-step active" id="step1">
                <h3><i class="fas fa-user"></i> Personal Information</h3>
                <div class="form-group"><label>Full Name</label><input type="text" name="name" required placeholder="Ex: John Doe"></div>
                
                <div class="grid-2">
                    <div class="form-group"><label>NIC Number</label><input type="text" name="nic" required placeholder="Ex: 981234567V"></div>
                    <div class="form-group"><label>Phone Number</label><input type="text" name="phone" required placeholder="07XXXXXXXX"></div>
                </div>

                <div class="grid-2">
                    <div class="form-group"><label>WhatsApp Number</label><input type="text" name="whatsapp" required placeholder="07XXXXXXXX"></div>
                    <div class="form-group"><label>Email Address</label><input type="email" name="email" required placeholder="john@example.com"></div>
                </div>

                <h4>Emergency Contact</h4>
                <div class="grid-2">
                    <div class="form-group"><label>Contact Name</label><input type="text" name="emg_name" required></div>
                    <div class="form-group"><label>Contact Phone</label><input type="text" name="emg_phone" required></div>
                </div>

                <div class="btn-group">
                    <div></div> <button type="button" class="btn btn-next" onclick="nextStep(1)">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>

            <div class="form-step" id="step2">
                <h3><i class="fas fa-id-card"></i> Role & Documents</h3>
                <div class="form-group"><label>I am a:</label>
                    <select name="driver_role">
                        <option value="owner">Bus Owner & Driver</option>
                        <option value="driver">Hired Driver</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Upload Driver's Licence (Photo)</label>
                    <input type="file" name="licence_pic" required style="padding: 10px; background: white;">
                </div>
                <div class="form-group">
                    <label>Upload Your Photo (Selfie)</label>
                    <input type="file" name="driver_pic" required style="padding: 10px; background: white;">
                </div>

                <div class="btn-group">
                    <button type="button" class="btn btn-prev" onclick="prevStep(2)">Back</button>
                    <button type="button" class="btn btn-next" onclick="nextStep(2)">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>

            <div class="form-step" id="step3">
                <h3><i class="fas fa-bus"></i> Vehicle Details</h3>
                <div class="grid-2">
                    <div class="form-group"><label>Bus Number</label><input type="text" name="bus_number" required placeholder="Ex: NB-1234"></div>
                    <div class="form-group"><label>Total Seats</label><input type="number" name="seats" required placeholder="Ex: 40"></div>
                </div>
                
                <div class="form-group"><label>Current Daily Child Count</label><input type="number" name="child_count" value="0" required></div>
                <div class="form-group"><label>Other Driver (Optional)</label><input type="text" name="alt_driver" placeholder="Name - Phone Number"></div>

                <div class="btn-group">
                    <button type="button" class="btn btn-prev" onclick="prevStep(3)">Back</button>
                    <button type="button" class="btn btn-next" onclick="nextStep(3)">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>

            <div class="form-step" id="step4">
                <h3><i class="fas fa-map-marked-alt"></i> Route & Schedule</h3>
                <div class="form-group">
                    <label>Route Description (City by City)</label>
                    <textarea name="route_desc" required placeholder="Start: Kalutara -> Panadura -> Moratuwa -> End: NSBM"></textarea>
                </div>
                <div class="form-group"><label>Full Route Ticket Price (LKR)</label><input type="number" name="ticket_price" required placeholder="Ex: 350"></div>
                
                <h4>Daily Schedule</h4>
                <div class="grid-2">
                    <div class="form-group"><label>Morning Start</label><input type="time" name="t_m_start"></div>
                    <div class="form-group"><label>Morning Arrive</label><input type="time" name="t_m_arr"></div>
                </div>
                <div class="grid-2">
                    <div class="form-group"><label>Afternoon Start</label><input type="time" name="t_a_start"></div>
                    <div class="form-group"><label>Afternoon Arrive</label><input type="time" name="t_a_arr"></div>
                </div>

                <h4>Intermediate Stops & Prices</h4>
                <div class="stop-row"><input type="text" name="s1" placeholder="Stop 1 Name"><input type="number" name="p1" placeholder="Price"></div>
                <div class="stop-row"><input type="text" name="s2" placeholder="Stop 2 Name"><input type="number" name="p2" placeholder="Price"></div>
                <div class="stop-row"><input type="text" name="s3" placeholder="Stop 3 Name"><input type="number" name="p3" placeholder="Price"></div>

                <div class="btn-group">
                    <button type="button" class="btn btn-prev" onclick="prevStep(4)">Back</button>
                    <button type="button" class="btn btn-next" onclick="nextStep(4)">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>

            <div class="form-step" id="step5">
                <h3><i class="fas fa-lock"></i> Account Security</h3>
                <div class="form-group">
                    <label>Create a Secure Password</label>
                    <input type="password" name="password" required placeholder="Minimum 6 characters">
                </div>
                
                <div class="btn-group">
                    <button type="button" class="btn btn-prev" onclick="prevStep(5)">Back</button>
                    <button type="submit" name="register" class="btn btn-next" style="background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);">Submit Application <i class="fas fa-check-circle"></i></button>
                </div>
            </div>

        </form>
        
        <div style="text-align:center; margin-top:25px; font-size:0.9rem;">
            <a href="login.php" style="color:#666; text-decoration:none;">Already have an account? <span style="color:#28a745; font-weight:bold;">Login</span></a>
        </div>
    </div>

    <script>
        function updateProgress(stepIndex) {
            // Update circles
            const steps = document.querySelectorAll('.step-ind');
            steps.forEach((step, index) => {
                if(index <= stepIndex) step.classList.add('active');
                else step.classList.remove('active');
            });

            // Update line width (0% to 100% based on 5 steps)
            const percentage = (stepIndex / 4) * 100;
            document.getElementById('progressLine').style.width = percentage + "%";
        }

        function nextStep(current) {
            // Validation
            const currentStepDiv = document.getElementById('step' + current);
            const inputs = currentStepDiv.querySelectorAll('input[required], textarea[required], select[required]');
            let valid = true;
            
            inputs.forEach(input => {
                if (!input.value) {
                    input.style.borderColor = "#dc3545"; // Red border
                    valid = false;
                } else {
                    input.style.borderColor = "#e1e1e1"; // Reset
                }
            });

            if(valid) {
                document.getElementById('step'+current).classList.remove('active');
                document.getElementById('step'+(current+1)).classList.add('active');
                updateProgress(current); // current is 1-based index effectively for next step calculation
            } else {
                // Shake animation or alert could go here
                alert("Please fill in all required fields.");
            }
        }

        function prevStep(current) {
            document.getElementById('step'+current).classList.remove('active');
            document.getElementById('step'+(current-1)).classList.add('active');
            updateProgress(current-2); // Go back
        }
    </script>
</body>
</html>