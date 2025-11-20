

<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

requireLogin();

$student_id = isset($_GET['student_id']) ? intval($_GET['student_id']) : 0;
$students = $conn->query("SELECT id, student_id, first_name, last_name FROM students ORDER BY last_name");

$records = [];
if ($student_id > 0) {
    $records = $conn->query("SELECT * FROM health_records WHERE student_id=$student_id ORDER BY record_date DESC");
    $student_info = $conn->query("SELECT * FROM students WHERE id=$student_id")->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Health History - PediaCare</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="main-container">
        <div class="content">
            <div class="page-header">
                <div>
                    <h1><i class="fas fa-file-medical"></i> Health History</h1>
                    <p>Complete health records timeline</p>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h2><i class="fas fa-user"></i> Select Student</h2>
                </div>
                <div class="card-body">
                    <form method="GET">
                        <select name="student_id" onchange="this.form.submit()" style="min-width: 300px; padding: 10px;">
                            <option value="">Choose student...</option>
                            <?php while($student = $students->fetch_assoc()): ?>
                                <option value="<?php echo $student['id']; ?>" <?php echo ($student_id == $student['id']) ? 'selected' : ''; ?>>
                                    <?php echo $student['student_id'] . ' - ' . $student['first_name'] . ' ' . $student['last_name']; ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </form>
                </div>
            </div>
            
            <?php if ($student_id > 0 && $records->num_rows > 0): ?>
            <div class="card">
                <div class="card-header">
                    <h2><i class="fas fa-history"></i> Health Records for <?php echo $student_info['first_name'] . ' ' . $student_info['last_name']; ?></h2>
                </div>
                <div class="card-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Height (cm)</th>
                                <th>Weight (kg)</th>
                                <th>BMI</th>
                                <th>Category</th>
                                <th>Temperature</th>
                                <th>Blood Pressure</th>
                                <th>Notes</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($record = $records->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo formatDate($record['record_date']); ?></td>
                                <td><?php echo $record['height']; ?></td>
                                <td><?php echo $record['weight']; ?></td>
                                <td><?php echo $record['bmi']; ?></td>
                                <td><span class="badge badge-<?php echo strtolower($record['bmi_category']); ?>"><?php echo $record['bmi_category']; ?></span></td>
                                <td><?php echo $record['temperature'] ? $record['temperature'] . '°C' : '-'; ?></td>
                                <td><?php echo $record['blood_pressure'] ?: '-'; ?></td>
                                <td><?php echo $record['notes'] ?: '-'; ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php elseif ($student_id > 0): ?>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> No health records found for this student.
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>