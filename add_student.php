

<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

requireLogin();

if (hasRole('parent')) {
    header("Location: dashboard.php");
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = generateStudentID();
    $first_name = sanitize($_POST['first_name']);
    $last_name = sanitize($_POST['last_name']);
    $middle_name = sanitize($_POST['middle_name']);
    $birthdate = sanitize($_POST['birthdate']);
    $sex = sanitize($_POST['sex']);
    $grade_level = sanitize($_POST['grade_level']);
    $address = sanitize($_POST['address']);
    $parent_name = sanitize($_POST['parent_name']);
    $parent_contact = sanitize($_POST['parent_contact']);
    $parent_email = sanitize($_POST['parent_email']);
    $emergency_contact = sanitize($_POST['emergency_contact']);
    $blood_type = sanitize($_POST['blood_type']);
    $allergies = sanitize($_POST['allergies']);
    $medical_conditions = sanitize($_POST['medical_conditions']);
    
    $age = calculateAge($birthdate);
    
    $stmt = $conn->prepare("INSERT INTO students (student_id, first_name, last_name, middle_name, birthdate, age, sex, grade_level, address, parent_name, parent_contact, parent_email, emergency_contact, blood_type, allergies, medical_conditions) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    $stmt->bind_param("sssssissssssssss", 
        $student_id, $first_name, $last_name, $middle_name, $birthdate, $age, $sex, 
        $grade_level, $address, $parent_name, $parent_contact, $parent_email, 
        $emergency_contact, $blood_type, $allergies, $medical_conditions
    );
    
    if ($stmt->execute()) {
        // Generate QR Code
        $new_student_id = $conn->insert_id;
        $qr_data = "http://yourwebsite.com/view_student.php?id=" . $new_student_id;
        $qr_path = generateQRCode($new_student_id, $qr_data);
        
        // Update student with QR path
        $conn->query("UPDATE students SET qr_code_path='$qr_path' WHERE id=$new_student_id");
        
        // Insert into QR codes table
        $qr_token = bin2hex(random_bytes(16));
        $conn->query("INSERT INTO qr_codes (student_id, qr_token, qr_path) VALUES ($new_student_id, '$qr_token', '$qr_path')");
        
        header("Location: students.php?msg=added");
        exit();
    } else {
        $error = "Failed to add student. Please try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student - PediaCare</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="main-container">
        <div class="content">
            <div class="page-header">
                <h1><i class="fas fa-user-plus"></i> Add New Student</h1>
                <p>Enter student information</p>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" class="form-horizontal">
                <div class="card">
                    <div class="card-header">
                        <h2><i class="fas fa-info-circle"></i> Personal Information</h2>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-4">
                                <div class="form-group">
                                    <label>First Name *</label>
                                    <input type="text" name="first_name" required>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="form-group">
                                    <label>Middle Name</label>
                                    <input type="text" name="middle_name">
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="form-group">
                                    <label>Last Name *</label>
                                    <input type="text" name="last_name" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-4">
                                <div class="form-group">
                                    <label>Birthdate *</label>
                                    <input type="date" name="birthdate" required>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="form-group">
                                    <label>Sex *</label>
                                    <select name="sex" required>
                                        <option value="">Select...</option>
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="form-group">
                                    <label>Grade Level *</label>
                                    <input type="text" name="grade_level" placeholder="e.g., Grade 1" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>Address *</label>
                            <textarea name="address" rows="2" required></textarea>
                        </div>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header">
                        <h2><i class="fas fa-users"></i> Parent/Guardian Information</h2>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-6">
                                <div class="form-group">
                                    <label>Parent/Guardian Name *</label>
                                    <input type="text" name="parent_name" required>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label>Contact Number *</label>
                                    <input type="text" name="parent_contact" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-6">
                                <div class="form-group">
                                    <label>Email Address</label>
                                    <input type="email" name="parent_email">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label>Emergency Contact</label>
                                    <input type="text" name="emergency_contact">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header">
                        <h2><i class="fas fa-heartbeat"></i> Medical Information</h2>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label>Blood Type</label>
                            <select name="blood_type">
                                <option value="">Select...</option>
                                <option value="A+">A+</option>
                                <option value="A-">A-</option>
                                <option value="B+">B+</option>
                                <option value="B-">B-</option>
                                <option value="O+">O+</option>
                                <option value="O-">O-</option>
                                <option value="AB+">AB+</option>
                                <option value="AB-">AB-</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>Known Allergies</label>
                            <textarea name="allergies" rows="2" placeholder="List any known allergies..."></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label>Medical Conditions</label>
                            <textarea name="medical_conditions" rows="2" placeholder="List any existing medical conditions..."></textarea>
                        </div>
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save Student
                    </button>
                    <a href="students.php" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
    <script src="assets/js/script.js"></script>
</body>
</html>
