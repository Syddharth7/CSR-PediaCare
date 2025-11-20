

<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

requireLogin();

if (hasRole('parent')) {
    header("Location: dashboard.php");
    exit();
}

$student_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$student = $conn->query("SELECT * FROM students WHERE id=$student_id")->fetch_assoc();

if (!$student) {
    header("Location: students.php");
    exit();
}

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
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
    
    $stmt = $conn->prepare("UPDATE students SET first_name=?, last_name=?, middle_name=?, birthdate=?, age=?, sex=?, grade_level=?, address=?, parent_name=?, parent_contact=?, parent_email=?, emergency_contact=?, blood_type=?, allergies=?, medical_conditions=? WHERE id=?");
    
    $stmt->bind_param("ssssissssssssssi", 
        $first_name, $last_name, $middle_name, $birthdate, $age, $sex, 
        $grade_level, $address, $parent_name, $parent_contact, $parent_email, 
        $emergency_contact, $blood_type, $allergies, $medical_conditions, $student_id
    );
    
    if ($stmt->execute()) {
        header("Location: students.php?msg=updated");
        exit();
    } else {
        $error = "Failed to update student. Please try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student - PediaCare</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="main-container">
        <div class="content">
            <div class="page-header">
                <h1><i class="fas fa-user-edit"></i> Edit Student</h1>
                <p>Update student information</p>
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
                                    <input type="text" name="first_name" value="<?php echo $student['first_name']; ?>" required>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="form-group">
                                    <label>Middle Name</label>
                                    <input type="text" name="middle_name" value="<?php echo $student['middle_name']; ?>">
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="form-group">
                                    <label>Last Name *</label>
                                    <input type="text" name="last_name" value="<?php echo $student['last_name']; ?>" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-4">
                                <div class="form-group">
                                    <label>Birthdate *</label>
                                    <input type="date" name="birthdate" value="<?php echo $student['birthdate']; ?>" required>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="form-group">
                                    <label>Sex *</label>
                                    <select name="sex" required>
                                        <option value="Male" <?php echo ($student['sex']=='Male')?'selected':''; ?>>Male</option>
                                        <option value="Female" <?php echo ($student['sex']=='Female')?'selected':''; ?>>Female</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="form-group">
                                    <label>Grade Level *</label>
                                    <input type="text" name="grade_level" value="<?php echo $student['grade_level']; ?>" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>Address *</label>
                            <textarea name="address" rows="2" required><?php echo $student['address']; ?></textarea>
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
                                    <input type="text" name="parent_name" value="<?php echo $student['parent_name']; ?>" required>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label>Contact Number *</label>
                                    <input type="text" name="parent_contact" value="<?php echo $student['parent_contact']; ?>" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-6">
                                <div class="form-group">
                                    <label>Email Address</label>
                                    <input type="email" name="parent_email" value="<?php echo $student['parent_email']; ?>">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label>Emergency Contact</label>
                                    <input type="text" name="emergency_contact" value="<?php echo $student['emergency_contact']; ?>">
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
                                <?php 
                                $blood_types = ['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'];
                                foreach($blood_types as $type) {
                                    $selected = ($student['blood_type'] == $type) ? 'selected' : '';
                                    echo "<option value='$type' $selected>$type</option>";
                                }
                                ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>Known Allergies</label>
                            <textarea name="allergies" rows="2"><?php echo $student['allergies']; ?></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label>Medical Conditions</label>
                            <textarea name="medical_conditions" rows="2"><?php echo $student['medical_conditions']; ?></textarea>
                        </div>
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Student
                    </button>
                    <a href="view_student.php?id=<?php echo $student_id; ?>" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>