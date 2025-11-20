

<nav class="sidebar">
    <div class="sidebar-header">
        <i class="fas fa-heartbeat"></i>
        <h2>PediaCare</h2>
    </div>
    
    <ul class="sidebar-menu">
        <li><a href="dashboard.php"><i class="fas fa-chart-line"></i> Dashboard</a></li>
        <li><a href="students.php"><i class="fas fa-users"></i> Students</a></li>
        <li><a href="growth_tracker.php"><i class="fas fa-chart-area"></i> Growth Tracker</a></li>
        <li><a href="growth_charts.php"><i class="fas fa-chart-bar"></i> Growth Charts</a></li>
        <li><a href="health_history.php"><i class="fas fa-file-medical"></i> Health History</a></li>
        <li><a href="vaccinations.php"><i class="fas fa-syringe"></i> Vaccinations</a></li>
        <li><a href="notifications.php"><i class="fas fa-bell"></i> Notifications</a></li>
        <li><a href="qrcode_page.php"><i class="fas fa-qrcode"></i> QR Codes</a></li>
        <li><a href="chatbot.php"><i class="fas fa-comments"></i> Health Chatbot</a></li>
        <li><a href="reports.php"><i class="fas fa-file-alt"></i> Reports</a></li>
        <?php if (hasRole('admin')): ?>
        <li><a href="settings.php"><i class="fas fa-cog"></i> Settings</a></li>
        <?php endif; ?>
    </ul>
    
    <div class="sidebar-footer">
        <div class="user-info">
            <i class="fas fa-user-circle"></i>
            <span><?php echo $_SESSION['full_name']; ?></span>
            <small><?php echo ucfirst($_SESSION['role']); ?></small>
        </div>
        <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
</nav>

<footer class="main-footer">
    <p>&copy; <?php echo date('Y'); ?> PediaCare - Brgy. Patun-an Health Monitoring System</p>
</footer>
