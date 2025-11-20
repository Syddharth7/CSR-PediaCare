

<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

requireLogin();

$success = '';
$error = '';

// Send pending notifications
if (isset($_GET['send_all']) && !hasRole('parent')) {
    $pending = $conn->query("
        SELECT n.*, s.parent_email, s.first_name, s.last_name 
        FROM notifications n 
        JOIN students s ON n.student_id = s.id 
        WHERE n.status = 'pending' AND s.parent_email != ''
    ");
    
    $sent_count = 0;
    while($notification = $pending->fetch_assoc()) {
        $subject = $notification['title'];
        $message = "
            <h2>PediaCare Notification</h2>
            <p><strong>Student:</strong> {$notification['first_name']} {$notification['last_name']}</p>
            <p><strong>Type:</strong> " . ucfirst($notification['type']) . "</p>
            <p><strong>Message:</strong></p>
            <p>{$notification['message']}</p>
            <hr>
            <p><small>This is an automated message from PediaCare Health Monitoring System</small></p>
        ";
        
        if (sendEmailNotification($notification['parent_email'], $subject, $message)) {
            $conn->query("UPDATE notifications SET status='sent', sent_date=NOW() WHERE id={$notification['id']}");
            $sent_count++;
        }
    }
    
    $success = "$sent_count notification(s) sent successfully!";
}

// Get all notifications
$notifications = $conn->query("
    SELECT n.*, s.student_id, s.first_name, s.last_name, s.parent_email 
    FROM notifications n 
    JOIN students s ON n.student_id = s.id 
    ORDER BY n.created_at DESC
");

$pending_count = $conn->query("SELECT COUNT(*) as count FROM notifications WHERE status='pending'")->fetch_assoc()['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifications - PediaCare</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
        }
        .badge-pending {
            background: #fff3cd;
            color: #856404;
        }
        .badge-sent {
            background: #d4edda;
            color: #155724;
        }
        .badge-failed {
            background: #f8d7da;
            color: #721c24;
        }
        .badge-scheduled {
            background: #d1ecf1;
            color: #0c5460;
        }
        .badge-completed {
            background: #d4edda;
            color: #155724;
        }
        .badge-missed {
            background: #f8d7da;
            color: #721c24;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="main-container">
        <div class="content">
            <div class="page-header">
                <div>
                    <h1><i class="fas fa-bell"></i> Email Notifications</h1>
                    <p>Manage and send notifications to parents</p>
                </div>
                <?php if (!hasRole('parent') && $pending_count > 0): ?>
                <a href="notifications.php?send_all=1" class="btn btn-primary" onclick="return confirm('Send all pending notifications?')">
                    <i class="fas fa-paper-plane"></i> Send All Pending (<?php echo $pending_count; ?>)
                </a>
                <?php endif; ?>
            </div>
            
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                </div>
            <?php endif; ?>
            
            <div class="card">
                <div class="card-header">
                    <h2><i class="fas fa-list"></i> All Notifications</h2>
                </div>
                <div class="card-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Type</th>
                                <th>Title</th>
                                <th>Message</th>
                                <th>Scheduled Date</th>
                                <th>Status</th>
                                <th>Sent Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($notif = $notifications->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $notif['first_name'] . ' ' . $notif['last_name']; ?></td>
                                <td><span class="badge badge-<?php echo $notif['type']; ?>"><?php echo ucfirst($notif['type']); ?></span></td>
                                <td><?php echo $notif['title']; ?></td>
                                <td><?php echo substr($notif['message'], 0, 50) . '...'; ?></td>
                                <td><?php echo $notif['scheduled_date'] ? formatDate($notif['scheduled_date']) : '-'; ?></td>
                                <td><span class="badge badge-<?php echo $notif['status']; ?>"><?php echo ucfirst($notif['status']); ?></span></td>
                                <td><?php echo $notif['sent_date'] ? date('M d, Y H:i', strtotime($notif['sent_date'])) : '-'; ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
</body>