<?php
include 'db.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: login_student.php");
    exit();
}

if (isset($_POST['submit_rating'])) {
    $student_id = $_SESSION['user_id'];
    $driver_id = $_POST['driver_id'];
    $rating = $_POST['rating'];
    $comment = $conn->real_escape_string($_POST['comment']);

    // Check if user already rated this driver (Optional: Remove this check if you want multiple ratings)
    $check = $conn->query("SELECT * FROM feedback WHERE student_id='$student_id' AND driver_id='$driver_id'");

    if ($check->num_rows > 0) {
        // Update existing rating
        $sql = "UPDATE feedback SET rating='$rating', comment='$comment' WHERE student_id='$student_id' AND driver_id='$driver_id'";
    } else {
        // Insert new rating
        $sql = "INSERT INTO feedback (student_id, driver_id, rating, comment) VALUES ('$student_id', '$driver_id', '$rating', '$comment')";
    }

    if ($conn->query($sql)) {
        echo "<script>alert('Thank you for your feedback! ⭐'); window.location='history_completed.php';</script>";
    } else {
        echo "<script>alert('Error saving rating.'); window.location='history_completed.php';</script>";
    }
} else {
    header("Location: history_completed.php");
}
?>