

<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

requireLogin();

// Handle delete action
if (isset($_GET['delete']) && hasRole('admin')) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM students WHERE id = $id");
    header("Location: students.php?msg=deleted");
    exit();
}

// Get all students
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$where = '';
if ($search) {
    $where = "WHERE first_name LIKE '%$search%' OR last_name LIKE '%$search%' OR student_id LIKE '%$search%'";
}

$students = $conn->query("SELECT * FROM students $where ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students - PediaCare</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="main-container">
        <div class="content">
            <div class="page-header">
                <div>
                    <h1><i class="fas fa-users"></i> Student Management</h1>
                    <p>Manage all student records</p>
                </div>
                <?php if (!hasRole('parent')): ?>
                <a href="add_student.php" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add New Student
                </a>
                <?php endif; ?>
            </div>
            
            <?php if (isset($_GET['msg'])): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <?php 
                        if ($_GET['msg'] == 'added') echo 'Student added successfully!';
                        if ($_GET['msg'] == 'updated') echo 'Student updated successfully!';
                        if ($_GET['msg'] == 'deleted') echo 'Student deleted successfully!';
                    ?>
                </div>
            <?php endif; ?>
            
            <div class="card">
                <div class="card-header">
                    <h2><i class="fas fa-list"></i> All Students</h2>
                    <form method="GET" class="search-form">
                        <input type="text" name="search" placeholder="Search students..." value="<?php echo $search; ?>">
                        <button type="submit"><i class="fas fa-search"></i></button>
                    </form>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Student ID</th>
                                    <th>Name</th>
                                    <th>Age</th>
                                    <th>Sex</th>
                                    <th>Grade</th>
                                    <th>Parent Contact</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($student = $students->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $student['student_id']; ?></td>
                                    <td>
                                        <?php echo $student['first_name'] . ' ' . $student['last_name']; ?>
                                    </td>
                                    <td><?php echo calculateAge($student['birthdate']); ?> years</td>
                                    <td><?php echo $student['sex']; ?></td>
                                    <td><?php echo $student['grade_level']; ?></td>
                                    <td><?php echo $student['parent_contact']; ?></td>
                                    <td class="actions">
                                        <a href="view_student.php?id=<?php echo $student['id']; ?>" class="btn btn-sm btn-info" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <?php if (!hasRole('parent')): ?>
                                        <a href="edit_student.php?id=<?php echo $student['id']; ?>" class="btn btn-sm btn-warning" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <?php if (hasRole('admin')): ?>
                                        <a href="students.php?delete=<?php echo $student['id']; ?>" 
                                           class="btn btn-sm btn-danger" 
                                           title="Delete"
                                           onclick="return confirm('Are you sure you want to delete this student?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                        <?php endif; ?>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
    <script src="assets/js/script.js"></script>
</body>
</html>