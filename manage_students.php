<?php
include 'db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') { header("Location: login.php"); exit(); }

// ADD STUDENT LOGIC
if (isset($_POST['add_student'])) {
    $name = $_POST['name'];
    $stu_id = $_POST['student_id'];
    $email = $_POST['email'];
    $pass = $_POST['password'];
    $mobile = $_POST['mobile'];
    $faculty = $_POST['faculty'];
    $batch = $_POST['batch'];

    $check = $conn->query("SELECT * FROM students WHERE student_id='$stu_id' OR email='$email'");
    if ($check->num_rows > 0) {
        echo "<script>alert('Error: Student ID or Email already exists!');</script>";
    } else {
        $sql = "INSERT INTO students (name, student_id, email, password, mobile_number, faculty, batch) 
                VALUES ('$name', '$stu_id', '$email', '$pass', '$mobile', '$faculty', '$batch')";
        
        if ($conn->query($sql)) {
            echo "<script>alert('Student Added Successfully!'); window.location='manage_students.php';</script>";
        } else {
            echo "<script>alert('Database Error: " . $conn->error . "');</script>";
        }
    }
}

// DELETE STUDENT LOGIC
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM students WHERE id='$id'");
    header("Location: manage_students.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Manage Students</title>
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
        .form-control:focus { outline: none !important; border-color: #66b2ff !important; box-shadow: 0 0 10px rgba(102,178,255,0.4) !important; }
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
        <div class="logo"><i class="fas fa-user-graduate" style="color:#66b2ff;"></i> Manage Students</div>
        <div class="nav-links"><a href="admin_dashboard.php"><i class="fas fa-arrow-left"></i> Dashboard</a></div>
    </nav>

    <div class="container" style="flex-direction: column; padding: 25px 15px; max-width: 1000px; margin: 0 auto;">
        
        <div class="glass-card" style="width: 100%; box-sizing: border-box;">
            <h3 style="margin: 0 0 20px 0; color: #ffffff;"><i class="fas fa-user-plus" style="color: #66b2ff;"></i> Add New Student Account</h3>
            <form method="POST" style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <input type="text" name="name" placeholder="Full Name" required class="form-control">
                <input type="text" name="student_id" placeholder="Student ID (e.g. S005)" required class="form-control">
                <input type="email" name="email" placeholder="Email Address" required class="form-control">
                <input type="password" name="password" placeholder="Account Password" required class="form-control">
                <input type="text" name="mobile" placeholder="Mobile Number" required class="form-control">
                
                <select name="faculty" class="form-control" required>
                    <option value="" disabled selected>Select Faculty</option>
                    <option value="Computing">Computing</option>
                    <option value="Engineering">Engineering</option>
                    <option value="Business">Business</option>
                    <option value="Science">Science</option>
                </select>

                <input type="text" name="batch" placeholder="Batch (e.g. 22.1)" required class="form-control" style="grid-column: span 2;">
                
                <button type="submit" name="add_student" class="btn btn-success" style="grid-column: span 2; padding: 14px; background: #007bff; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer;">
                    <i class="fas fa-user-check"></i> Register Student
                </button>
            </form>
        </div>

        <div class="glass-card" style="width: 100%; padding: 0; overflow: hidden; box-sizing: border-box;">
            <h3 style="margin: 0; padding: 20px; background: rgba(0,0,0,0.2); color: #fff; font-size: 1.2rem;">
                <i class="fas fa-users"></i> Registered Students Directory
            </h3>
            <table>
                <tr><th>ID</th><th>Name</th><th>Email</th><th>Faculty</th><th>Batch</th><th style="text-align: center;">Action</th></tr>
                <?php
                $sql = "SELECT * FROM students ORDER BY id DESC";
                $result = $conn->query($sql);
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>
                                <td style='font-weight: bold; color: #66b2ff;'>{$row['student_id']}</td>
                                <td>{$row['name']}</td>
                                <td style='color: #d0d5db;'>{$row['email']}</td>
                                <td>{$row['faculty']}</td>
                                <td>{$row['batch']}</td>
                                <td style='text-align: center;'>
                                    <a href='manage_students.php?delete={$row['id']}' onclick=\"return confirm('Delete student?');\" style='color: #ff6b6b; background: rgba(220,53,69,0.2); padding: 6px 12px; border-radius: 6px; text-decoration: none;'><i class='fas fa-trash'></i></a>
                                </td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='6' style='text-align: center; padding: 30px; color: #a0aab5;'>No students found.</td></tr>";
                }
                ?>
            </table>
        </div>
    </div>
</body>
</html>