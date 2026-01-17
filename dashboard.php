<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['doctor_id'])) {
    header("Location: login.php");
    exit();
}

$doctor_id = $_SESSION['doctor_id'];

// Get doctor details
$stmt = $conn->prepare("SELECT * FROM doctors WHERE id = ?");
$stmt->bind_param("i", $doctor_id);
$stmt->execute();
$doctor = $stmt->get_result()->fetch_assoc();

// Count appointments
$appointment_count = $conn->query("SELECT COUNT(*) FROM appointments WHERE doctor_id = $doctor_id")->fetch_row()[0];

// Count unread messages
$message_count = $conn->query("SELECT COUNT(*) FROM messages WHERE receiver_id = $doctor_id AND is_doctor = 0 AND is_read = 0")->fetch_row()[0];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Doctor Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container">
        <h1>Welcome, Dr. <?php echo $doctor['name']; ?></h1>
        <div class="dashboard">
            <div class="card">
                <h3>Specialization</h3>
                <p><?php echo $doctor['specialization']; ?></p>
            </div>
            <div class="card">
                <h3>Appointments</h3>
                <p><?php echo $appointment_count; ?></p>
                <a href="appoinments.php">View All</a>
            </div>
            <div class="card">
                <h3>Messages</h3>
                <p><?php echo $message_count; ?> unread</p>
                <a href="messages.php">View All</a>
            </div>
        </div>
        <a href="../logout.php" class="logout">Logout</a>
    </div>
</body>
</html>