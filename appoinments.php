<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['doctor_id'])) {
    header("Location: login.php");
    exit();
}

$doctor_id = $_SESSION['doctor_id'];
$error = '';
$success = '';

// Handle status updates
if (isset($_GET['update']) && isset($_GET['status'])) {
    $appointment_id = intval($_GET['update']);
    $status = $_GET['status'];
    
    if (in_array($status, ['confirmed', 'cancelled'])) {
        $stmt = $conn->prepare("UPDATE appointments SET status = ? WHERE id = ? AND doctor_id = ?");
        $stmt->bind_param("sii", $status, $appointment_id, $doctor_id);
        
        if ($stmt->execute()) {
            $success = "Appointment status updated successfully!";
        } else {
            $error = "Failed to update appointment status.";
        }
    }
}

// Get appointments
$appointments = $conn->query("
    SELECT a.*, p.name as patient_name, p.phone as patient_phone 
    FROM appointments a 
    JOIN patients p ON a.patient_id = p.id 
    WHERE a.doctor_id = $doctor_id
    ORDER BY a.appointment_date DESC, a.appointment_time DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Appointments</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container">
        <h1>My Appointments</h1>
        
        <?php if ($success): ?>
            <div class="success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>

        <h2>Appointment Requests</h2>
        <?php if ($appointments->num_rows > 0): ?>
            <table class="appointments-table">
                <thead>
                    <tr>
                        <th>Patient</th>
                        <th>Phone</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($app = $appointments->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($app['patient_name']); ?></td>
                        <td><?php echo htmlspecialchars($app['patient_phone']); ?></td>
                        <td><?php echo date('M j, Y', strtotime($app['appointment_date'])); ?></td>
                        <td><?php echo date('g:i A', strtotime($app['appointment_time'])); ?></td>
                        <td class="status-<?php echo strtolower($app['status']); ?>">
                            <?php echo htmlspecialchars($app['status']); ?>
                        </td>
                        <td>
                            <?php if ($app['status'] == 'pending'): ?>
                                <a href="appointments.php?update=<?php echo $app['id']; ?>&status=confirmed" 
                                   class="btn confirm"
                                   onclick="return confirm('Confirm this appointment?')">
                                    Confirm
                                </a>
                                <a href="appointments.php?update=<?php echo $app['id']; ?>&status=cancelled" 
                                   class="btn cancel"
                                   onclick="return confirm('Cancel this appointment?')">
                                    Cancel
                                </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>You have no appointment requests.</p>
        <?php endif; ?>
        
        <div class="actions">
            <a href="dashboard.php" class="btn">Back to Dashboard</a>
        </div>
    </div>
</body>
</html>
