/* ========================================
   FILE 2: includes/functions.php
   ======================================== */

<?php
require_once 'config/database.php';

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Check user role
function hasRole($role) {
    return isset($_SESSION['role']) && $_SESSION['role'] === $role;
}

// Redirect if not logged in
function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: index.php");
        exit();
    }
}

// Sanitize input
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

// Calculate BMI
function calculateBMI($weight, $height) {
    if ($height <= 0 || $weight <= 0) return 0;
    $heightInMeters = $height / 100;
    return round($weight / ($heightInMeters * $heightInMeters), 2);
}

// Get BMI category
function getBMICategory($bmi, $age) {
    if ($bmi < 15) return 'Severely Underweight';
    if ($bmi < 18.5) return 'Underweight';
    if ($bmi < 25) return 'Normal';
    if ($bmi < 30) return 'Overweight';
    return 'Obese';
}

// Generate unique student ID
function generateStudentID() {
    return 'STD-' . date('Y') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
}

// Send email notification (requires PHPMailer)
function sendEmailNotification($to, $subject, $message) {
    // PHPMailer implementation would go here
    // For now, using PHP's mail() function
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: PediaCare <noreply@pediacare.com>" . "\r\n";
    
    return mail($to, $subject, $message, $headers);
}

// Generate QR Code
function generateQRCode($studentId, $data) {
    require_once 'phpqrcode/qrlib.php';
    $qrPath = 'qrcodes/';
    if (!file_exists($qrPath)) {
        mkdir($qrPath, 0777, true);
    }
    $filename = $qrPath . 'student_' . $studentId . '.png';
    QRcode::png($data, $filename, QR_ECLEVEL_L, 10);
    return $filename;
}

// Format date
function formatDate($date) {
    return date('F d, Y', strtotime($date));
}

// Get current age from birthdate
function calculateAge($birthdate) {
    $birth = new DateTime($birthdate);
    $today = new DateTime();
    return $birth->diff($today)->y;
}
?>