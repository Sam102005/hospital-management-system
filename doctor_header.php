<?php
// doctor_header.php
if (!isset($_SESSION)) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Portal | Hospital Management</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <header class="doctor-header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <a href="dashboard.php">
                        <i class="fas fa-hospital"></i>
                        <span>Hospital Management</span>
                    </a>
                </div>
                <nav class="doctor-nav">
                    <ul>
                        <li><a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
                        <li><a href="appointments.php"><i class="fas fa-calendar-check"></i> Appointments</a></li>
                        <li><a href="messages.php" class="active"><i class="fas fa-comments"></i> Messages</a></li>
                        <li><a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>
    <main class="container"></main>