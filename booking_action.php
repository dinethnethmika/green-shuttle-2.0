<?php
// --- 1. ENABLE DEBUGGING (Shows the real error instead of 500) ---
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// --- 2. PHPMAILER SETUP ---
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Load PHPMailer safely
if (file_exists('PHPMailer/PHPMailer.php')) {
    require 'PHPMailer/Exception.php';
    require 'PHPMailer/PHPMailer.php';
    require 'PHPMailer/SMTP.php';
}

// --- 3. DATABASE CONNECTION ---
include 'db.php';

// --- 4. FIX SESSION CRASH ---
// Only start session if one isn't already active
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// --- 5. SECURITY CHECK ---
if (!isset($_SESSION['user_id'])) {
    die("Error: User not logged in.");
}

// --- 6. GET DATA ---
$student_id = $_SESSION['user_id'];
$driver_id  = $_POST['driver_id']; // This might be an Event Bus ID or Driver ID
$date       = $_POST['travel_date'];
$price      = $_POST['price'];
$pay_method = $_POST['pay_method'];
$source     = isset($_POST['source_page']) ? $_POST['source_page'] : 'regular';

// --- 7. GENERATE TICKET CODE ---
$ticket_code = "TKT-" . rand(1000, 9999);

// --- 8. DETERMINE STATUS ---
$pay_status = ($pay_method == 'Online') ? 'Paid' : 'Unpaid';

// --- 9. INSERT INTO DATABASE ---
$sql = "INSERT INTO bookings (student_id, driver_id, booking_date, status, payment_status, payment_method, ticket_code) 
        VALUES ('$student_id', '$driver_id', '$date', 'confirmed', '$pay_status', '$pay_method', '$ticket_code')";

if ($conn->query($sql) === TRUE) {
    
    // --- 10. SEND EMAILS (SAFE MODE) ---
    // We wrap this in TRY/CATCH so email errors don't crash the whole page
    try {
        if (class_exists('PHPMailer\PHPMailer\PHPMailer')) {
            
            // Get Student Info
            $s_q = $conn->query("SELECT name, email FROM students WHERE id='$student_id'");
            $s_data = $s_q->fetch_assoc();
            $student_email = $s_data['email'] ?? ''; 

            // Get Driver/Bus Info
            if ($source == 'event') {
                $d_q = $conn->query("SELECT contact_email as email, bus_number, route FROM event_buses WHERE id='$driver_id'");
            } else {
                $d_q = $conn->query("SELECT email, bus_number, route_to as route FROM drivers WHERE id='$driver_id'");
            }
            
            if ($d_q && $d_q->num_rows > 0) {
                $d_data = $d_q->fetch_assoc();
                $driver_email = $d_data['email'];
                $bus_number = $d_data['bus_number'];

                $mail = new PHPMailer(true);
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'greenshuttlensbm@gmail.com'; // YOUR EMAIL
                $mail->Password = 'YOUR_APP_PASSWORD_HERE';       // YOUR APP PASSWORD
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port = 587;
                $mail->setFrom($mail->Username, 'Green Shuttle');

                // Email to Driver
                if (!empty($driver_email)) {
                    $mail->addAddress($driver_email);
                    $mail->Subject = "New Booking: $pay_method";
                    $mail->Body = "New Booking ($ticket_code)\nStudent: {$s_data['name']}\nBus: $bus_number";
                    $mail->send();
                    $mail->clearAddresses();
                }

                // Email to Student
                if (!empty($student_email)) {
                    $mail->addAddress($student_email);
                    $mail->Subject = "Ticket Confirmed: #$ticket_code";
                    $mail->Body = "Booking Successful!\nTicket: #$ticket_code\nBus: $bus_number\nAmount: $price LKR";
                    $mail->send();
                }
            }
        }
    } catch (Exception $e) {
        // Email failed? Don't stop the script! Just log it.
        // error_log("Email Error: " . $mail->ErrorInfo);
    }

    // --- 11. REDIRECT TO SUCCESS PAGE ---
    header("Location: booking_success.php?code=" . $ticket_code);
    exit();

} else {
    // Database Error
    die("Database Error: " . $conn->error);
}
?>