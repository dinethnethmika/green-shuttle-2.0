<?php
include 'db.php'; 

// Get the Ticket Code from the URL (sent by booking_action.php)
$ticket_code = isset($_GET['code']) ? $_GET['code'] : 'CONFIRMED';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Confirmed</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* --- Keep Flexbox Centering, but let style.css handle the background --- */
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        /* --- Premium Glass Success Card --- */
        .success-card {
            background: rgba(255, 255, 255, 0.08) !important;
            backdrop-filter: blur(20px) !important;
            -webkit-backdrop-filter: blur(20px) !important;
            border: 1px solid rgba(255, 255, 255, 0.15) !important;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3) !important;
            padding: 50px 40px;
            border-radius: 15px;
            text-align: center;
            width: 90%;
            max-width: 420px;
            animation: popIn 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
        }
        
        /* --- UPGRADED CHECKMARK ANIMATION --- */
        .checkmark-circle {
            width: 90px; height: 90px; position: relative;
            display: inline-block; vertical-align: top;
            margin-bottom: 20px;
            box-shadow: 0 0 25px rgba(40, 167, 69, 0.4);
            border-radius: 50%;
        }
        .checkmark-circle .background {
            width: 90px; height: 90px;
            border-radius: 50%; background: #28a745;
            position: absolute; left: 0; top: 0;
            animation: scaleIn 0.5s cubic-bezier(0.65, 0, 0.45, 1) forwards;
        }
        .checkmark-circle .checkmark {
            width: 90px; height: 90px;
            position: absolute; left: 0; top: 0;
            display: block; stroke-width: 4; stroke: #fff; stroke-miterlimit: 10;
            box-shadow: inset 0px 0px 0px #28a745;
            animation: fill .4s ease-in-out .4s forwards, scale .3s ease-in-out .9s both;
        }
        .checkmark-circle .check {
            transform-origin: 50% 50%; stroke-dasharray: 48; stroke-dashoffset: 48;
            animation: stroke .3s cubic-bezier(0.65, 0, 0.45, 1) 0.5s forwards;
        }
        
        @keyframes stroke { 100% { stroke-dashoffset: 0; } }
        @keyframes scale { 0%, 100% { transform: none; } 50% { transform: scale3d(1.1, 1.1, 1); } }
        @keyframes fill { 100% { box-shadow: inset 0px 0px 0px 50px #28a745; } }
        @keyframes popIn { 0% { opacity: 0; transform: scale(0.8) translateY(20px); } 100% { opacity: 1; transform: scale(1) translateY(0); } }
        @keyframes scaleIn { 0% { transform: scale(0); } 100% { transform: scale(1); } }

        /* --- TEXT STYLES --- */
        .success-card h2 { 
            color: #ffffff !important; 
            margin: 10px 0; 
            font-size: 1.8rem; 
            text-shadow: 0 2px 4px rgba(0,0,0,0.5);
        }
        
        .success-card p { 
            color: #d0d5db !important; 
            font-size: 1.05rem; 
            line-height: 1.5; 
            margin-bottom: 25px; 
        }

        /* --- Glowing Ticket Pill --- */
        .ticket-box {
            background: rgba(40, 167, 69, 0.15); 
            color: #2ecc71;
            padding: 15px; 
            border-radius: 8px;
            font-weight: 700; 
            font-size: 1.2rem; 
            letter-spacing: 1px;
            margin-bottom: 30px; 
            border: 1px dashed rgba(46, 204, 113, 0.5);
            text-shadow: 0 0 10px rgba(46, 204, 113, 0.2);
        }

        /* --- Premium Dashboard Button --- */
        .btn-home {
            background: #007bff; 
            color: white; 
            padding: 14px 30px;
            text-decoration: none; 
            border-radius: 30px; 
            font-weight: 600;
            display: inline-flex; 
            align-items: center;
            gap: 10px;
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            box-shadow: 0 4px 15px rgba(0, 123, 255, 0.3);
        }
        
        .btn-home:hover { 
            background: #0056b3; 
            transform: translateY(-3px); 
            box-shadow: 0 8px 25px rgba(0, 123, 255, 0.4);
        }
    </style>
</head>
<body>

    <div class="success-card">
        <div class="checkmark-circle">
            <div class="background"></div>
            <svg class="checkmark" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 52 52">
                <path class="check" fill="none" d="M14.1 27.2l7.1 7.2 16.7-16.8"/>
            </svg>
        </div>

        <h2>Booking Successful!</h2>
        
        <p>Your seat has been reserved. Please check your email for the trip details.</p>
        
        <div class="ticket-box">
            <i class="fas fa-ticket-alt"></i> <?php echo htmlspecialchars($ticket_code); ?>
        </div>

        <a href="student_home.php" class="btn-home">
            Go to Dashboard <i class="fas fa-arrow-right"></i>
        </a>
    </div>

</body>
</html>