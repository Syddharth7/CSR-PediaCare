

<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

requireLogin();

// Get statistics
$total_students = $conn->query("SELECT COUNT(*) as count FROM students")->fetch_assoc()['count'];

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

// Gender distribution
$gender_stats = $conn->query("
    SELECT sex, COUNT(*) as count 
    FROM students 
    GROUP BY sex
");

// Grade level distribution
$grade_stats = $conn->query("
    SELECT grade_level, COUNT(*) as count 
    FROM students 
    GROUP BY grade_level 
    ORDER BY grade_level
");

// Vaccination statistics
$vax_stats = $conn->query("
    SELECT status, COUNT(*) as count 
    FROM vaccinations 
    GROUP BY status
");

// Recent health records
$recent_records = $conn->query("
    SELECT hr.*, s.student_id, s.first_name, s.last_name 
    FROM health_records hr 
    JOIN students s ON hr.student_id = s.id 
    ORDER BY hr.record_date DESC 
    LIMIT 20
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - PediaCare</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @media print {
            .sidebar, .page-header .btn, .no-print, .main-footer {
                display: none !important;
            }
            .main-container {
                margin-left: 0 !important;
            }
            .card {
                page-break-inside: avoid;
            }
        }
        .report-header {
            text-align: center;
            margin-bottom: 30px;
            padding: 20px;
            background: var(--white);
            border-radius: 12px;
        }
        .report-header h1 {
            color: var(--primary-color);
            margin-bottom: 5px;
        }
        .report-date {
            color: var(--gray-dark);
            font-size: 14px;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="main-container">
        <div class="content">
            <div class="page-header">
                <div>
                    <h1><i class="fas fa-file-alt"></i> Health Reports</h1>
                    <p>Comprehensive health statistics and reports</p>
                </div>
                <button onclick="window.print()" class="btn btn-primary no-print">
                    <i class="fas fa-print"></i> Print Report
                </button>
            </div>
            
            <div class="report-header">
                <h1>PediaCare Health Monitoring Report</h1>
                <p class="report-date">Brgy. Patun-an - <?php echo date('F d, Y'); ?></p>
            </div>
            
            <!-- Summary Statistics -->
            <div class="card">
                <div class="card-header">
                    <h2><i class="fas fa-chart-pie"></i> Summary Statistics</h2>
                </div>
                <div class="card-body">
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
                        
                        <div class="stat-card stat-success">
                            <div class="stat-icon">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div class="stat-content">
                                <h3><?php echo $bmi_stats['normal']; ?></h3>
                                <p>Normal BMI</p>
                            </div>
                        </div>
                        
                        <div class="stat-card stat-warning">
                            <div class="stat-icon">
                                <i class="fas fa-exclamation-triangle"></i>
                            </div>
                            <div class="stat-content">
                                <h3><?php echo $bmi_stats['underweight']; ?></h3>
                                <p>Underweight</p>
                            </div>
                        </div>
                        
                        <div class="stat-card stat-info">
                            <div class="stat-icon">
                                <i class="fas fa-weight"></i>
                            </div>
                            <div class="stat-content">
                                <h3><?php echo $bmi_stats['overweight'] + $bmi_stats['obese']; ?></h3>
                                <p>Overweight/Obese</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- BMI Distribution -->
            <div class="card">
                <div class="card-header">
                    <h2><i class="fas fa-chart-bar"></i> BMI Distribution</h2>
                </div>
                <div class="card-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Category</th>
                                <th>Count</th>
                                <th>Percentage</th>
                                <th>Visual</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Underweight</td>
                                <td><?php echo $bmi_stats['underweight']; ?></td>
                                <td><?php echo round(($bmi_stats['underweight']/$total_students)*100, 1); ?>%</td>
                                <td>
                                    <div style="width: <?php echo ($bmi_stats['underweight']/$total_students)*100; ?>%; height: 20px; background: var(--warning-color); border-radius: 4px;"></div>
                                </td>
                            </tr>
                            <tr>
                                <td>Normal</td>
                                <td><?php echo $bmi_stats['normal']; ?></td>
                                <td><?php echo round(($bmi_stats['normal']/$total_students)*100, 1); ?>%</td>
                                <td>
                                    <div style="width: <?php echo ($bmi_stats['normal']/$total_students)*100; ?>%; height: 20px; background: var(--success-color); border-radius: 4px;"></div>
                                </td>
                            </tr>
                            <tr>
                                <td>Overweight</td>
                                <td><?php echo $bmi_stats['overweight']; ?></td>
                                <td><?php echo round(($bmi_stats['overweight']/$total_students)*100, 1); ?>%</td>
                                <td>
                                    <div style="width: <?php echo ($bmi_stats['overweight']/$total_students)*100; ?>%; height: 20px; background: var(--warning-color); border-radius: 4px;"></div>
                                </td>
                            </tr>
                            <tr>
                                <td>Obese</td>
                                <td><?php echo $bmi_stats['obese']; ?></td>
                                <td><?php echo round(($bmi_stats['obese']/$total_students)*100, 1); ?>%</td>
                                <td>
                                    <div style="width: <?php echo ($bmi_stats['obese']/$total_students)*100; ?>%; height: 20px; background: var(--danger-color); border-radius: 4px;"></div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <div class="row">
                <!-- Gender Distribution -->
                <div class="col-6">
                    <div class="card">
                        <div class="card-header">
                            <h2><i class="fas fa-venus-mars"></i> Gender Distribution</h2>
                        </div>
                        <div class="card-body">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Gender</th>
                                        <th>Count</th>
                                        <th>Percentage</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($gender = $gender_stats->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo $gender['sex']; ?></td>
                                        <td><?php echo $gender['count']; ?></td>
                                        <td><?php echo round(($gender['count']/$total_students)*100, 1); ?>%</td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
                <!-- Vaccination Status -->
                <div class="col-6">
                    <div class="card">
                        <div class="card-header">
                            <h2><i class="fas fa-syringe"></i> Vaccination Status</h2>
                        </div>
                        <div class="card-body">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Status</th>
                                        <th>Count</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($vax = $vax_stats->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo ucfirst($vax['status']); ?></td>
                                        <td><?php echo $vax['count']; ?></td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Grade Level Distribution -->
            <div class="card">
                <div class="card-header">
                    <h2><i class="fas fa-graduation-cap"></i> Students by Grade Level</h2>
                </div>
                <div class="card-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Grade Level</th>
                                <th>Number of Students</th>
                                <th>Percentage</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($grade = $grade_stats->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $grade['grade_level']; ?></td>
                                <td><?php echo $grade['count']; ?></td>
                                <td><?php echo round(($grade['count']/$total_students)*100, 1); ?>%</td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Recent Health Records -->
            <div class="card">
                <div class="card-header">
                    <h2><i class="fas fa-file-medical"></i> Recent Health Records</h2>
                </div>
                <div class="card-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Student</th>
                                <th>Height (cm)</th>
                                <th>Weight (kg)</th>
                                <th>BMI</th>
                                <th>Category</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($record = $recent_records->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo formatDate($record['record_date']); ?></td>
                                <td><?php echo $record['first_name'] . ' ' . $record['last_name']; ?></td>
                                <td><?php echo $record['height']; ?></td>
                                <td><?php echo $record['weight']; ?></td>
                                <td><?php echo $record['bmi']; ?></td>
                                <td><span class="badge badge-<?php echo strtolower($record['bmi_category']); ?>"><?php echo $record['bmi_category']; ?></span></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <div class="card" style="margin-top: 30px;">
                <div class="card-body" style="text-align: center;">
                    <p><strong>Report Generated:</strong> <?php echo date('F d, Y \a\t h:i A'); ?></p>
                    <p><strong>Generated By:</strong> <?php echo $_SESSION['full_name']; ?></p>
                    <p style="margin-top: 20px; color: var(--gray-dark);">
                        <small>PediaCare - Brgy. Patun-an Health Monitoring System</small>
                    </p>
                </div>
            </div>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>