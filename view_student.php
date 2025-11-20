
<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

requireLogin();

$student_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Get student information
$student = $conn->query("SELECT * FROM students WHERE id=$student_id")->fetch_assoc();

if (!$student) {
    header("Location: students.php");
    exit();
}

// Get latest health record
$latest_health = $conn->query("SELECT * FROM health_records WHERE student_id=$student_id ORDER BY record_date DESC LIMIT 1")->fetch_assoc();

// Get all health records
$health_records = $conn->query("SELECT * FROM health_records WHERE student_id=$student_id ORDER BY record_date DESC");

// Get vaccinations
$vaccinations = $conn->query("SELECT * FROM vaccinations WHERE student_id=$student_id ORDER BY scheduled_date DESC");

// Get growth logs
$growth_logs = $conn->query("SELECT * FROM growth_logs WHERE student_id=$student_id ORDER BY measurement_date DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Student - PediaCare</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .student-profile {
            background: linear-gradient(135deg, var(--primary-color), var(--info-color));
            color: var(--white);
            padding: 30px;
            border-radius: 12px;
            margin-bottom: 30px;
        }
        .profile-content {
            display: flex;
            align-items: center;
            gap: 30px;
        }
        .profile-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: var(--white);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
            color: var(--primary-color);
        }
        .profile-info h1 {
            margin-bottom: 10px;
        }
        .profile-meta {
            display: flex;
            gap: 30px;
            margin-top: 15px;
        }
        .profile-meta-item {
            display: flex;
            flex-direction: column;
        }
        .profile-meta-item strong {
            font-size: 12px;
            opacity: 0.8;
        }
        .profile-meta-item span {
            font-size: 18px;
            font-weight: 600;
        }
        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }
        .info-item {
            padding: 15px;
            background: var(--gray-light);
            border-radius: 8px;
        }
        .info-item label {
            font-size: 12px;
            color: var(--gray-dark);
            display: block;
            margin-bottom: 5px;
        }
        .info-item .value {
            font-weight: 600;
            color: var(--dark-color);
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="main-container">
        <div class="content">
            <div class="student-profile">
                <div class="profile-content">
                    <div class="profile-avatar">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="profile-info">
                        <h1><?php echo $student['first_name'] . ' ' . $student['middle_name'] . ' ' . $student['last_name']; ?></h1>
                        <p>Student ID: <?php echo $student['student_id']; ?></p>
                        
                        <div class="profile-meta">
                            <div class="profile-meta-item">
                                <strong>Age</strong>
                                <span><?php echo calculateAge($student['birthdate']); ?> years</span>
                            </div>
                            <div class="profile-meta-item">
                                <strong>Gender</strong>
                                <span><?php echo $student['sex']; ?></span>
                            </div>
                            <div class="profile-meta-item">
                                <strong>Grade Level</strong>
                                <span><?php echo $student['grade_level']; ?></span>
                            </div>
                            <?php if ($latest_health): ?>
                            <div class="profile-meta-item">
                                <strong>BMI</strong>
                                <span><?php echo $latest_health['bmi']; ?></span>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-6">
                    <div class="card">
                        <div class="card-header">
                            <h2><i class="fas fa-info-circle"></i> Personal Information</h2>
                        </div>
                        <div class="card-body">
                            <div class="info-grid">
                                <div class="info-item">
                                    <label>Date of Birth</label>
                                    <div class="value"><?php echo formatDate($student['birthdate']); ?></div>
                                </div>
                                <div class="info-item">
                                    <label>Blood Type</label>
                                    <div class="value"><?php echo $student['blood_type'] ?: 'Not specified'; ?></div>
                                </div>
                                <div class="info-item" style="grid-column: span 2;">
                                    <label>Address</label>
                                    <div class="value"><?php echo $student['address']; ?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card">
                        <div class="card-header">
                            <h2><i class="fas fa-users"></i> Parent/Guardian Information</h2>
                        </div>
                        <div class="card-body">
                            <div class="info-grid">
                                <div class="info-item" style="grid-column: span 2;">
                                    <label>Name</label>
                                    <div class="value"><?php echo $student['parent_name']; ?></div>
                                </div>
                                <div class="info-item">
                                    <label>Contact Number</label>
                                    <div class="value"><?php echo $student['parent_contact']; ?></div>
                                </div>
                                <div class="info-item">
                                    <label>Email</label>
                                    <div class="value"><?php echo $student['parent_email'] ?: 'Not provided'; ?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-6">
                    <div class="card">
                        <div class="card-header">
                            <h2><i class="fas fa-heartbeat"></i> Latest Health Status</h2>
                        </div>
                        <div class="card-body">
                            <?php if ($latest_health): ?>
                            <div class="info-grid">
                                <div class="info-item">
                                    <label>Height</label>
                                    <div class="value"><?php echo $latest_health['height']; ?> cm</div>
                                </div>
                                <div class="info-item">
                                    <label>Weight</label>
                                    <div class="value"><?php echo $latest_health['weight']; ?> kg</div>
                                </div>
                                <div class="info-item">
                                    <label>BMI</label>
                                    <div class="value"><?php echo $latest_health['bmi']; ?></div>
                                </div>
                                <div class="info-item">
                                    <label>BMI Category</label>
                                    <div class="value"><?php echo $latest_health['bmi_category']; ?></div>
                                </div>
                                <div class="info-item" style="grid-column: span 2;">
                                    <label>Last Check Date</label>
                                    <div class="value"><?php echo formatDate($latest_health['record_date']); ?></div>
                                </div>
                            </div>
                            <?php else: ?>
                            <p style="text-align: center; color: var(--gray-dark);">No health records available</p>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="card">
                        <div class="card-header">
                            <h2><i class="fas fa-file-medical"></i> Medical Information</h2>
                        </div>
                        <div class="card-body">
                            <div class="info-item" style="margin-bottom: 15px;">
                                <label>Known Allergies</label>
                                <div class="value"><?php echo $student['allergies'] ?: 'None reported'; ?></div>
                            </div>
                            <div class="info-item">
                                <label>Medical Conditions</label>
                                <div class="value"><?php echo $student['medical_conditions'] ?: 'None reported'; ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Recent Growth Records -->
            <div class="card">
                <div class="card-header">
                    <h2><i class="fas fa-chart-line"></i> Recent Growth Records</h2>
                </div>
                <div class="card-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Height (cm)</th>
                                <th>Weight (kg)</th>
                                <th>BMI</th>
                                <th>Notes</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($growth_logs->num_rows > 0): ?>
                                <?php while($log = $growth_logs->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo formatDate($log['measurement_date']); ?></td>
                                    <td><?php echo $log['height']; ?></td>
                                    <td><?php echo $log['weight']; ?></td>
                                    <td><?php echo $log['bmi']; ?></td>
                                    <td><?php echo $log['notes'] ?: '-'; ?></td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" style="text-align: center;">No growth records available</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Vaccinations -->
            <div class="card">
                <div class="card-header">
                    <h2><i class="fas fa-syringe"></i> Vaccination Records</h2>
                </div>
                <div class="card-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Vaccine</th>
                                <th>Dose</th>
                                <th>Scheduled Date</th>
                                <th>Status</th>
                                <th>Notes</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($vaccinations->num_rows > 0): ?>
                                <?php while($vax = $vaccinations->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $vax['vaccine_name']; ?></td>
                                    <td>Dose <?php echo $vax['dose_number']; ?></td>
                                    <td><?php echo formatDate($vax['scheduled_date']); ?></td>
                                    <td><span class="badge badge-<?php echo $vax['status']; ?>"><?php echo ucfirst($vax['status']); ?></span></td>
                                    <td><?php echo $vax['notes'] ?: '-'; ?></td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" style="text-align: center;">No vaccination records available</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <div class="form-actions">
                <?php if (!hasRole('parent')): ?>
                <a href="edit_student.php?id=<?php echo $student_id; ?>" class="btn btn-warning">
                    <i class="fas fa-edit"></i> Edit Student
                </a>
                <?php endif; ?>
                <a href="students.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to List
                </a>
                <button onclick="window.print()" class="btn btn-primary">
                    <i class="fas fa-print"></i> Print Profile
                </button>
            </div>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>