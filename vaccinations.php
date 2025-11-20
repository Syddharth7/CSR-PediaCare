
<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

requireLogin();

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = intval($_POST['student_id']);
    $vaccine_name = sanitize($_POST['vaccine_name']);
    $dose_number = intval($_POST['dose_number']);
    $scheduled_date = sanitize($_POST['scheduled_date']);
    $notes = sanitize($_POST['notes']);
    
    $stmt = $conn->prepare("INSERT INTO vaccinations (student_id, vaccine_name, dose_number, scheduled_date, status, notes) VALUES (?, ?, ?, ?, 'scheduled', ?)");
    $stmt->bind_param("isiss", $student_id, $vaccine_name, $dose_number, $scheduled_date, $notes);
    
    if ($stmt->execute()) {
        // Create notification
        $message = "Vaccination scheduled: $vaccine_name (Dose $dose_number) on " . formatDate($scheduled_date);
        $stmt2 = $conn->prepare("INSERT INTO notifications (student_id, type, title, message, scheduled_date, status) VALUES (?, 'vaccination', 'Vaccination Reminder', ?, ?, 'pending')");
        $stmt2->bind_param("iss", $student_id, $message, $scheduled_date);
        $stmt2->execute();
        
        $success = "Vaccination scheduled successfully!";
    } else {
        $error = "Failed to schedule vaccination.";
    }
}

// Get students for dropdown
$students = $conn->query("SELECT id, student_id, first_name, last_name FROM students ORDER BY last_name");

// Get all vaccinations
$vaccinations = $conn->query("
    SELECT v.*, s.student_id, s.first_name, s.last_name 
    FROM vaccinations v 
    JOIN students s ON v.student_id = s.id 
    ORDER BY v.scheduled_date DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vaccinations - PediaCare</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="main-container">
        <div class="content">
            <div class="page-header">
                <div>
                    <h1><i class="fas fa-syringe"></i> Vaccination Management</h1>
                    <p>Schedule and track vaccinations</p>
                </div>
            </div>
            
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                </div>
            <?php endif; ?>
            
            <?php if (!hasRole('parent')): ?>
            <div class="card">
                <div class="card-header">
                    <h2><i class="fas fa-calendar-plus"></i> Schedule Vaccination</h2>
                </div>
                <div class="card-body">
                    <form method="POST" class="form-horizontal">
                        <div class="row">
                            <div class="col-4">
                                <div class="form-group">
                                    <label>Student *</label>
                                    <select name="student_id" required>
                                        <option value="">Choose student...</option>
                                        <?php while($student = $students->fetch_assoc()): ?>
                                            <option value="<?php echo $student['id']; ?>">
                                                <?php echo $student['first_name'] . ' ' . $student['last_name']; ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="form-group">
                                    <label>Vaccine Name *</label>
                                    <input type="text" name="vaccine_name" required placeholder="e.g., MMR">
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="form-group">
                                    <label>Dose Number *</label>
                                    <input type="number" name="dose_number" min="1" value="1" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-6">
                                <div class="form-group">
                                    <label>Scheduled Date *</label>
                                    <input type="date" name="scheduled_date" required>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label>Notes</label>
                                    <input type="text" name="notes" placeholder="Optional notes">
                                </div>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-calendar-check"></i> Schedule Vaccination
                        </button>
                    </form>
                </div>
            </div>
            <?php endif; ?>
            
            <div class="card">
                <div class="card-header">
                    <h2><i class="fas fa-list"></i> All Vaccinations</h2>
                </div>
                <div class="card-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Vaccine</th>
                                <th>Dose</th>
                                <th>Scheduled Date</th>
                                <th>Status</th>
                                <th>Notes</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($vax = $vaccinations->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $vax['first_name'] . ' ' . $vax['last_name']; ?></td>
                                <td><?php echo $vax['vaccine_name']; ?></td>
                                <td>Dose <?php echo $vax['dose_number']; ?></td>
                                <td><?php echo formatDate($vax['scheduled_date']); ?></td>
                                <td>
                                    <span class="badge badge-<?php echo $vax['status']; ?>">
                                        <?php echo ucfirst($vax['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo $vax['notes']; ?></td>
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
</html>