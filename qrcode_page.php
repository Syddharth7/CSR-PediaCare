

<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

requireLogin();

// Get all students with QR codes
$students = $conn->query("
    SELECT s.*, qr.qr_path, qr.qr_token 
    FROM students s 
    LEFT JOIN qr_codes qr ON s.id = qr.student_id 
    ORDER BY s.last_name
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Codes - PediaCare</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .qr-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        .qr-card {
            background: var(--white);
            border: 2px solid var(--light-color);
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            transition: var(--transition);
        }
        .qr-card:hover {
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transform: translateY(-5px);
        }
        .qr-image {
            width: 180px;
            height: 180px;
            margin: 15px auto;
            border: 3px solid var(--primary-color);
            padding: 10px;
            border-radius: 8px;
        }
        .qr-image img {
            width: 100%;
            height: 100%;
        }
        .student-name {
            font-weight: 600;
            font-size: 16px;
            margin: 10px 0 5px 0;
        }
        .student-id {
            color: var(--gray-dark);
            font-size: 14px;
        }
        .btn-download {
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="main-container">
        <div class="content">
            <div class="page-header">
                <div>
                    <h1><i class="fas fa-qrcode"></i> QR Codes</h1>
                    <p>Student health record QR codes</p>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h2><i class="fas fa-info-circle"></i> About QR Codes</h2>
                </div>
                <div class="card-body">
                    <p>Each student has a unique QR code that can be scanned to quickly access their health records. 
                    Parents can save these QR codes for easy access to their child's health information.</p>
                </div>
            </div>
            
            <div class="qr-grid">
                <?php while($student = $students->fetch_assoc()): ?>
                <div class="qr-card">
                    <div class="qr-image">
                        <?php if ($student['qr_path'] && file_exists($student['qr_path'])): ?>
                            <img src="<?php echo $student['qr_path']; ?>" alt="QR Code">
                        <?php else: ?>
                            <i class="fas fa-qrcode" style="font-size: 120px; color: var(--gray);"></i>
                            <p style="font-size: 12px; color: var(--gray-dark);">QR not generated</p>
                        <?php endif; ?>
                    </div>
                    <div class="student-name">
                        <?php echo $student['first_name'] . ' ' . $student['last_name']; ?>
                    </div>
                    <div class="student-id">
                        <?php echo $student['student_id']; ?>
                    </div>
                    <?php if ($student['qr_path']): ?>
                    <a href="<?php echo $student['qr_path']; ?>" download class="btn btn-sm btn-primary btn-download">
                        <i class="fas fa-download"></i> Download
                    </a>
                    <?php endif; ?>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>