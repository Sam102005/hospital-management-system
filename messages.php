<?php
session_start();
require_once '../config/db.php';

// Redirect if not logged in as doctor
if (!isset($_SESSION['doctor_id'])) {
    header("Location: ../doctor/login.php");
    exit();
}

$doctor_id = $_SESSION['doctor_id'];
$error = '';
$success = '';

// Handle message sending
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['send_message'])) {
    $patient_id = intval($_POST['patient_id']);
    $message = trim($_POST['message']);
    
    if (!empty($message)) {
        try {
            $stmt = $conn->prepare("INSERT INTO messages (sender_id, receiver_id, message, is_doctor, created_at) VALUES (?, ?, ?, 1, NOW())");
            $stmt->bind_param("iis", $doctor_id, $patient_id, $message);
            
            if ($stmt->execute()) {
                $success = "Message sent successfully!";
                // Mark patient's messages as read
                $conn->query("UPDATE messages SET is_read = 1 WHERE sender_id = $patient_id AND receiver_id = $doctor_id");
            } else {
                $error = "Failed to send message: " . $conn->error;
            }
        } catch (Exception $e) {
            $error = "Database error: " . $e->getMessage();
        }
    } else {
        $error = "Message cannot be empty";
    }
}

// Get all patients who have messaged this doctor
$conversations = $conn->query("
    SELECT p.id, p.name, 
           (SELECT COUNT(*) FROM messages WHERE sender_id = p.id AND receiver_id = $doctor_id AND is_read = 0) as unread_count
    FROM messages m
    JOIN patients p ON m.sender_id = p.id
    WHERE m.receiver_id = $doctor_id
    GROUP BY p.id, p.name
    ORDER BY MAX(m.created_at) DESC
");

// Get messages for specific patient if selected
$current_patient = null;
$messages = [];
if (isset($_GET['patient_id'])) {
    $patient_id = intval($_GET['patient_id']);
    
    // Verify patient exists
    $patient = $conn->query("SELECT id, name FROM patients WHERE id = $patient_id")->fetch_assoc();
    if ($patient) {
        $current_patient = $patient;
        
        // Get conversation history - FIXED QUERY
        $messages = $conn->query("
            SELECT m.*, 
                   IF(m.is_doctor = 1, 'You', p.name) as sender_name,
                   DATE_FORMAT(m.created_at, '%b %d, %Y %h:%i %p') as formatted_date
            FROM messages m
            LEFT JOIN patients p ON (m.is_doctor = 0 AND p.id = m.sender_id)
            WHERE (m.sender_id = $patient_id AND m.receiver_id = $doctor_id)
               OR (m.sender_id = $doctor_id AND m.receiver_id = $patient_id)
            ORDER BY m.created_at ASC
        ");
        
        // Mark messages as read
        $conn->query("UPDATE messages SET is_read = 1 WHERE sender_id = $patient_id AND receiver_id = $doctor_id AND is_read = 0");
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Messages | Hospital Management</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .message-container {
            display: flex;
            gap: 20px;
            margin-top: 20px;
        }
        .conversation-sidebar {
            flex: 1;
            max-width: 300px;
            background: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
        }
        .message-main {
            flex: 3;
            display: flex;
            flex-direction: column;
        }
        .message-thread {
            flex: 1;
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            overflow-y: auto;
            max-height: 500px;
            margin-bottom: 15px;
        }
        .message {
            margin-bottom: 15px;
            padding: 10px 15px;
            border-radius: 8px;
            max-width: 70%;
        }
        .received {
            background: #e3f2fd;
            margin-right: auto;
        }
        .sent {
            background: #d5f5e3;
            margin-left: auto;
        }
        .message-meta {
            font-size: 0.8rem;
            color: #666;
            margin-top: 5px;
            display: flex;
            justify-content: space-between;
        }
        .unread-badge {
            background: #e74c3c;
            color: white;
            border-radius: 50%;
            padding: 2px 6px;
            font-size: 0.8rem;
        }
        .message-form textarea {
            width: 100%;
            min-height: 100px;
            margin-bottom: 10px;
        }
        .conversation-list li {
            margin-bottom: 10px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 10px;
        }
        .conversation-list li.active {
            background: #e3f2fd;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <?php include '../partials/doctor_header.php'; ?>
    
    <div class="container">
        <h1><i class="fas fa-comments"></i> Messages</h1>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="message-container">
            <!-- Conversation List -->
            <div class="conversation-sidebar">
                <h3>Conversations</h3>
                <?php if ($conversations->num_rows > 0): ?>
                    <ul class="conversation-list">
                        <?php while ($conv = $conversations->fetch_assoc()): ?>
                            <li class="<?php echo ($current_patient && $current_patient['id'] == $conv['id']) ? 'active' : ''; ?>">
                                <a href="messages.php?patient_id=<?php echo $conv['id']; ?>">
                                    <div class="patient-info">
                                        <span class="patient-name"><?php echo htmlspecialchars($conv['name']); ?></span>
                                        <?php if ($conv['unread_count'] > 0): ?>
                                            <span class="unread-badge"><?php echo $conv['unread_count']; ?></span>
                                        <?php endif; ?>
                                    </div>
                                </a>
                            </li>
                        <?php endwhile; ?>
                    </ul>
                <?php else: ?>
                    <p class="no-conversations">No conversations yet</p>
                <?php endif; ?>
            </div>

            <!-- Message Area -->
            <div class="message-main">
                <?php if ($current_patient): ?>
                    <div class="message-header">
                        <h2>Conversation with <?php echo htmlspecialchars($current_patient['name']); ?></h2>
                    </div>
                    
                    <div class="message-thread">
                        <?php if ($messages->num_rows > 0): ?>
                            <?php while ($msg = $messages->fetch_assoc()): ?>
                                <div class="message <?php echo $msg['is_doctor'] ? 'sent' : 'received'; ?>">
                                    <div class="message-content">
                                        <p><?php echo nl2br(htmlspecialchars($msg['message'])); ?></p>
                                        <div class="message-meta">
                                            <span class="message-time"><?php echo $msg['formatted_date']; ?></span>
                                            <?php if (!$msg['is_doctor'] && !$msg['is_read']): ?>
                                                <span class="read-status">New</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <p class="no-messages">No messages in this conversation yet</p>
                        <?php endif; ?>
                    </div>

                    <form class="message-form" method="POST">
                        <input type="hidden" name="patient_id" value="<?php echo $current_patient['id']; ?>">
                        <textarea name="message" placeholder="Type your message..." required></textarea>
                        <button type="submit" name="send_message" class="btn btn-primary">
                            <i class="fas fa-paper-plane"></i> Send
                        </button>
                    </form>
                <?php else: ?>
                    <div class="no-conversation-selected">
                        <i class="fas fa-comment-slash"></i>
                        <p>Select a conversation from the sidebar</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php include '../partials/footer.php'; ?>
</body>
</html>