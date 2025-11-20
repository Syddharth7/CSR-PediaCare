
<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

requireLogin();

// Get student for chart
$student_id = isset($_GET['student_id']) ? intval($_GET['student_id']) : 0;
$students = $conn->query("SELECT id, student_id, first_name, last_name FROM students ORDER BY last_name");

$chart_data = [];
if ($student_id > 0) {
    $growth_records = $conn->query("
        SELECT measurement_date, height, weight, bmi 
        FROM growth_logs 
        WHERE student_id = $student_id 
        ORDER BY measurement_date ASC
    ");
    
    while($record = $growth_records->fetch_assoc()) {
        $chart_data[] = $record;
    }
    
    $student_info = $conn->query("SELECT * FROM students WHERE id=$student_id")->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Growth Charts - PediaCare</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="main-container">
        <div class="content">
            <div class="page-header">
                <div>
                    <h1><i class="fas fa-chart-bar"></i> Growth Charts</h1>
                    <p>Visualize student growth over time</p>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h2><i class="fas fa-user"></i> Select Student</h2>
                </div>
                <div class="card-body">
                    <form method="GET" class="search-form">
                        <select name="student_id" onchange="this.form.submit()" style="min-width: 300px;">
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
            
            <?php if ($student_id > 0 && !empty($chart_data)): ?>
            <div class="row">
                <div class="col-6">
                    <div class="card">
                        <div class="card-header">
                            <h2><i class="fas fa-arrows-alt-v"></i> Height Progress</h2>
                        </div>
                        <div class="card-body">
                            <canvas id="heightChart"></canvas>
                        </div>
                    </div>
                </div>
                
                <div class="col-6">
                    <div class="card">
                        <div class="card-header">
                            <h2><i class="fas fa-weight"></i> Weight Progress</h2>
                        </div>
                        <div class="card-body">
                            <canvas id="weightChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h2><i class="fas fa-chart-line"></i> BMI Trend</h2>
                </div>
                <div class="card-body">
                    <canvas id="bmiChart"></canvas>
                </div>
            </div>
            
            <script>
                const chartData = <?php echo json_encode($chart_data); ?>;
                const dates = chartData.map(d => d.measurement_date);
                const heights = chartData.map(d => parseFloat(d.height));
                const weights = chartData.map(d => parseFloat(d.weight));
                const bmis = chartData.map(d => parseFloat(d.bmi));
                
                // Height Chart
                new Chart(document.getElementById('heightChart'), {
                    type: 'line',
                    data: {
                        labels: dates,
                        datasets: [{
                            label: 'Height (cm)',
                            data: heights,
                            borderColor: '#4A90E2',
                            backgroundColor: 'rgba(74, 144, 226, 0.1)',
                            tension: 0.4
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: { display: true }
                        }
                    }
                });
                
                // Weight Chart
                new Chart(document.getElementById('weightChart'), {
                    type: 'line',
                    data: {
                        labels: dates,
                        datasets: [{
                            label: 'Weight (kg)',
                            data: weights,
                            borderColor: '#50C878',
                            backgroundColor: 'rgba(80, 200, 120, 0.1)',
                            tension: 0.4
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: { display: true }
                        }
                    }
                });
                
                // BMI Chart
                new Chart(document.getElementById('bmiChart'), {
                    type: 'line',
                    data: {
                        labels: dates,
                        datasets: [{
                            label: 'BMI',
                            data: bmis,
                            borderColor: '#F5A623',
                            backgroundColor: 'rgba(245, 166, 35, 0.1)',
                            tension: 0.4
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: { display: true }
                        }
                    }
                });
            </script>
            <?php elseif ($student_id > 0): ?>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> No growth records found for this student.
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>