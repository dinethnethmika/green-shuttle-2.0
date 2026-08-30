<?php
session_start();
session_destroy();
header("Location: login.php"); // Send them back to login directly
exit();
?>