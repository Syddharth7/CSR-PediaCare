
<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

requireLogin();

$success = '';
$error = '';

// Get all students for dropdown
$students = $conn->query("SELECT id, student_id, first_name, last_name FROM students ORDER BY last_name");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = intval($_POST['student_id']);
    $height = floatval($_POST['height']);
    $weight = floatval($_POST['weight']);
    $measurement_date = sanitize($_POST['measurement_date']);
    $notes = sanitize($_POST['notes']);
    
    // Calculate BMI
    $bmi = calculateBMI($weight, $height);
    
    // Get student age for BMI category
    $student = $conn->query("SELECT birthdate FROM students WHERE id=$student_id")->fetch_assoc();
    $age = calculateAge($student['birthdate']);
    $bmi_category = getBMICategory($bmi, $age);
    
    // Insert into growth logs
    $stmt = $conn->prepare("INSERT INTO growth_logs (student_id, height, weight, bmi, measurement_date, notes) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("idddss", $student_id, $height, $weight, $bmi, $measurement_date, $notes);
    
    if ($stmt->execute()) {
        // Also insert into health records
        $recorded_by = $_SESSION['user_id'];
        $stmt2 = $conn->prepare("INSERT INTO health_records (student_id, height, weight, bmi, bmi_category, record_date, recorded_by, notes) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt2->bind_param("idddsis", $student_id, $height, $weight, $bmi, $bmi_category, $measurement_date, $recorded_by, $notes);
        $stmt2->execute();
        
        $success = "Growth record added successfully!";
    } else {
        $error = "Failed to add growth record.";
    }
}

// Get recent growth records
$recent_records = $conn->query("
    SELECT gl.*, s.student_id, s.first_name, s.last_name 
    FROM growth_logs gl 
    JOIN students s ON gl.student_id = s.id 
    ORDER BY gl.measurement_date DESC 
    LIMIT 10
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Growth Tracker - PediaCare</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="main-container">
        <div class="content">
            <div class="page-header">
                <div>
                    <h1><i class="fas fa-chart-area"></i> Growth Tracker</h1>
                    <p>Record and track student growth measurements</p>
                </div>
            </div>
            
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                </div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <div class="row">
                <div class="col-6">
                    <div class="card">
                        <div class="card-header">
                            <h2><i class="fas fa-plus-circle"></i> Add Growth Record</h2>
                        </div>
                        <div class="card-body">
                            <form method="POST">
                                <div class="form-group">
                                    <label>Select Student *</label>
                                    <select name="student_id" required>
                                        <option value="">Choose student...</option>
                                        <?php while($student = $students->fetch_assoc()): ?>
                                            <option value="<?php echo $student['id']; ?>">
                                                <?php echo $student['student_id'] . ' - ' . $student['first_name'] . ' ' . $student['last_name']; ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <label>Height (cm) *</label>
                                    <input type="number" step="0.01" name="height" required placeholder="e.g., 120.5">
                                </div>
                                
                                <div class="form-group">
                                    <label>Weight (kg) *</label>
                                    <input type="number" step="0.01" name="weight" required placeholder="e.g., 25.5">
                                </div>
                                
                                <div class="form-group">
                                    <label>Measurement Date *</label>
                                    <input type="date" name="measurement_date" value="<?php echo date('Y-m-d'); ?>" required>
                                </div>
                                
                                <div class="form-group">
                                    <label>Notes</label>
                                    <textarea name="notes" rows="3" placeholder="Optional notes..."></textarea>
                                </div>
                                
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Save Record
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                
                <div class="col-6">
                    <div class="card">
                        <div class="card-header">
                            <h2><i class="fas fa-history"></i> Recent Records</h2>
                        </div>
                        <div class="card-body">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Student</th>
                                        <th>Height</th>
                                        <th>Weight</th>
                                        <th>BMI</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($record = $recent_records->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo $record['first_name'] . ' ' . $record['last_name']; ?></td>
                                        <td><?php echo $record['height']; ?> cm</td>
                                        <td><?php echo $record['weight']; ?> kg</td>
                                        <td><?php echo $record['bmi']; ?></td>
                                        <td><?php echo formatDate($record['measurement_date']); ?></td>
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
</body>
</html>
