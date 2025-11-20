

<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

requireLogin();

// Get statistics
$total_students = $conn->query("SELECT COUNT(*) as count FROM students")->fetch_assoc()['count'];
$total_vaccinations = $conn->query("SELECT COUNT(*) as count FROM vaccinations WHERE status='scheduled'")->fetch_assoc()['count'];
$pending_notifications = $conn->query("SELECT COUNT(*) as count FROM notifications WHERE status='pending'")->fetch_assoc()['count'];

// Get recent students
$recent_students = $conn->query("SELECT * FROM students ORDER BY created_at DESC LIMIT 5");

// Get upcoming vaccinations
$upcoming_vaccinations = $conn->query("
    SELECT v.*, s.first_name, s.last_name 
    FROM vaccinations v 
    JOIN students s ON v.student_id = s.id 
    WHERE v.status='scheduled' AND v.scheduled_date >= CURDATE() 
    ORDER BY v.scheduled_date ASC 
    LIMIT 5
");

// BMI Statistics
$bmi_stats = $conn->query("
    SELECT 
        SUM(CASE WHEN bmi < 18.5 THEN 1 ELSE 0 END) as underweight,
        SUM(CASE WHEN bmi >= 18.5 AND bmi < 25 THEN 1 ELSE 0 END) as normal,
        SUM(CASE WHEN bmi >= 25 AND bmi < 30 THEN 1 ELSE 0 END) as overweight,
        SUM(CASE WHEN bmi >= 30 THEN 1 ELSE 0 END) as obese
    FROM health_records
    WHERE id IN (
        SELECT MAX(id) FROM health_records GROUP BY student_id
    )
")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - PediaCare</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="main-container">
        <div class="content">
            <div class="page-header">
                <h1><i class="fas fa-chart-line"></i> Dashboard</h1>
                <p>Welcome back, <?php echo $_SESSION['full_name']; ?>!</p>
            </div>
            
            <!-- Statistics Cards -->
            <div class="stats-grid">
                <div class="stat-card stat-primary">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo $total_students; ?></h3>
                        <p>Total Students</p>
                    </div>
                </div>
                
                <div class="stat-card stat-warning">
                    <div class="stat-icon">
                        <i class="fas fa-syringe"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo $total_vaccinations; ?></h3>
                        <p>Scheduled Vaccinations</p>
                    </div>
                </div>
                
                <div class="stat-card stat-info">
                    <div class="stat-icon">
                        <i class="fas fa-bell"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo $pending_notifications; ?></h3>
                        <p>Pending Notifications</p>
                    </div>
                </div>
                
                <div class="stat-card stat-success">
                    <div class="stat-icon">
                        <i class="fas fa-chart-pie"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo $bmi_stats['normal']; ?></h3>
                        <p>Normal BMI Students</p>
                    </div>
                </div>
            </div>
            
            <!-- BMI Distribution Chart -->
            <div class="card">
                <div class="card-header">
                    <h2><i class="fas fa-chart-bar"></i> BMI Distribution</h2>
                </div>
                <div class="card-body">
                    <div class="bmi-chart">
                        <div class="bmi-bar">
                            <div class="bmi-item" style="width: <?php echo ($bmi_stats['underweight']/$total_students)*100; ?>%;">
                                <span>Underweight: <?php echo $bmi_stats['underweight']; ?></span>
                            </div>
                        </div>
                        <div class="bmi-bar">
                            <div class="bmi-item bmi-normal" style="width: <?php echo ($bmi_stats['normal']/$total_students)*100; ?>%;">
                                <span>Normal: <?php echo $bmi_stats['normal']; ?></span>
                            </div>
                        </div>
                        <div class="bmi-bar">
                            <div class="bmi-item bmi-overweight" style="width: <?php echo ($bmi_stats['overweight']/$total_students)*100; ?>%;">
                                <span>Overweight: <?php echo $bmi_stats['overweight']; ?></span>
                            </div>
                        </div>
                        <div class="bmi-bar">
                            <div class="bmi-item bmi-obese" style="width: <?php echo ($bmi_stats['obese']/$total_students)*100; ?>%;">
                                <span>Obese: <?php echo $bmi_stats['obese']; ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <!-- Recent Students -->
                <div class="col-6">
                    <div class="card">
                        <div class="card-header">
                            <h2><i class="fas fa-user-plus"></i> Recent Students</h2>
                        </div>
                        <div class="card-body">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Student ID</th>
                                        <th>Name</th>
                                        <th>Grade</th>
                                        <th>Age</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($student = $recent_students->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo $student['student_id']; ?></td>
                                        <td><?php echo $student['first_name'] . ' ' . $student['last_name']; ?></td>
                                        <td><?php echo $student['grade_level']; ?></td>
                                        <td><?php echo calculateAge($student['birthdate']); ?></td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
                <!-- Upcoming Vaccinations -->
                <div class="col-6">
                    <div class="card">
                        <div class="card-header">
                            <h2><i class="fas fa-calendar-check"></i> Upcoming Vaccinations</h2>
                        </div>
                        <div class="card-body">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Student</th>
                                        <th>Vaccine</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($vax = $upcoming_vaccinations->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo $vax['first_name'] . ' ' . $vax['last_name']; ?></td>
                                        <td><?php echo $vax['vaccine_name']; ?></td>
                                        <td><?php echo formatDate($vax['scheduled_date']); ?></td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
    <script src="assets/js/script.js"></script>
</body>
</html>