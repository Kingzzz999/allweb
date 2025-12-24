<?php
// dashboard.php
require_once 'config.php';
checkLogin();

$name = $_SESSION['name'];
$email = $_SESSION['email'];
$joinDate = $_SESSION['join_date'] ?? date('Y-m-d');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SuperDashboard</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Sidebar -->
    <nav class="sidebar">
        <div class="sidebar-header">
            <div class="logo">
                <i class="fas fa-rocket"></i>
                <h2>SuperDashboard</h2>
            </div>
            <div class="user-info">
                <div class="avatar">
                    <?php echo strtoupper(substr($name, 0, 1)); ?>
                </div>
                <div class="user-details">
                    <strong><?php echo htmlspecialchars($name); ?></strong>
                    <small><?php echo htmlspecialchars($email); ?></small>
                </div>
            </div>
        </div>
        
        <ul class="sidebar-menu">
            <li class="active">
                <a href="dashboard.php">
                    <i class="fas fa-home"></i> Dashboard
                </a>
            </li>
            <li>
                <a href="payment.php">
                    <i class="fas fa-credit-card"></i> Payment
                    <span class="badge">New</span>
                </a>
            </li>
            <li>
                <a href="profile.php">
                    <i class="fas fa-user"></i> Profile
                </a>
            </li>
            <li>
                <a href="#">
                    <i class="fas fa-chart-line"></i> Analytics
                </a>
            </li>
            <li>
                <a href="#">
                    <i class="fas fa-cog"></i> Settings
                </a>
            </li>
            <li class="divider"></li>
            <li>
                <a href="#">
                    <i class="fas fa-question-circle"></i> Help
                </a>
            </li>
            <li>
                <a href="logout.php" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </li>
        </ul>
        
        <div class="sidebar-footer">
            <p>Member since: <?php echo $joinDate; ?></p>
        </div>
    </nav>
    
    <!-- Main Content -->
    <main class="main-content">
        <!-- Top Bar -->
        <header class="top-bar">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Search anything...">
            </div>
            <div class="top-bar-actions">
                <button class="btn-notification">
                    <i class="fas fa-bell"></i>
                    <span class="notification-count">3</span>
                </button>
                <button class="btn-theme">
                    <i class="fas fa-moon"></i>
                </button>
            </div>
        </header>
        
        <!-- Welcome Section -->
        <section class="welcome-section">
            <h1>Welcome back, <?php echo htmlspecialchars($name); ?>! 👋</h1>
            <p>Here's what's happening with your dashboard today.</p>
        </section>
        
        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon" style="background: #4f46e5;">
                    <i class="fas fa-wallet"></i>
                </div>
                <div class="stat-info">
                    <h3>$12,450</h3>
                    <p>Total Balance</p>
                </div>
                <span class="stat-change positive">+12%</span>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon" style="background: #10b981;">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <div class="stat-info">
                    <h3>342</h3>
                    <p>Transactions</p>
                </div>
                <span class="stat-change positive">+8%</span>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon" style="background: #f59e0b;">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-info">
                    <h3>1,234</h3>
                    <p>Users</p>
                </div>
                <span class="stat-change positive">+23%</span>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon" style="background: #ef4444;">
                    <i class="fas fa-chart-bar"></i>
                </div>
                <div class="stat-info">
                    <h3>89%</h3>
                    <p>Growth</p>
                </div>
                <span class="stat-change negative">-2%</span>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <section class="quick-actions">
            <h2>Quick Actions</h2>
            <div class="actions-grid">
                <a href="payment.php" class="action-card">
                    <div class="action-icon">
                        <i class="fas fa-credit-card"></i>
                    </div>
                    <h3>Make Payment</h3>
                    <p>Send money to anyone</p>
                </a>
                
                <a href="#" class="action-card">
                    <div class="action-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3>Analytics</h3>
                    <p>View detailed reports</p>
                </a>
                
                <a href="#" class="action-card">
                    <div class="action-icon">
                        <i class="fas fa-cog"></i>
                    </div>
                    <h3>Settings</h3>
                    <p>Customize dashboard</p>
                </a>
                
                <a href="profile.php" class="action-card">
                    <div class="action-icon">
                        <i class="fas fa-user-edit"></i>
                    </div>
                    <h3>Edit Profile</h3>
                    <p>Update your information</p>
                </a>
            </div>
        </section>
        
        <!-- Recent Activity -->
        <section class="recent-activity">
            <h2>Recent Activity</h2>
            <div class="activity-list">
                <div class="activity-item">
                    <div class="activity-icon success">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="activity-details">
                        <p><strong>Payment completed</strong> to John Doe</p>
                        <small>2 minutes ago • $250.00</small>
                    </div>
                </div>
                
                <div class="activity-item">
                    <div class="activity-icon warning">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <div class="activity-details">
                        <p><strong>Login from new device</strong></p>
                        <small>Yesterday • Chrome on Windows</small>
                    </div>
                </div>
                
                <div class="activity-item">
                    <div class="activity-icon info">
                        <i class="fas fa-info-circle"></i>
                    </div>
                    <div class="activity-details">
                        <p><strong>Profile updated</strong></p>
                        <small>2 days ago • Changed profile picture</small>
                    </div>
                </div>
            </div>
        </section>
    </main>
    
    <!-- Mobile Bottom Nav -->
    <nav class="mobile-nav">
        <a href="dashboard.php" class="active">
            <i class="fas fa-home"></i>
            <span>Home</span>
        </a>
        <a href="payment.php">
            <i class="fas fa-credit-card"></i>
            <span>Pay</span>
        </a>
        <a href="#">
            <i class="fas fa-chart-line"></i>
            <span>Stats</span>
        </a>
        <a href="profile.php">
            <i class="fas fa-user"></i>
            <span>Profile</span>
        </a>
    </nav>
    
    <script>
    // Theme toggle
    document.querySelector('.btn-theme').addEventListener('click', function() {
        document.body.classList.toggle('dark-theme');
        const icon = this.querySelector('i');
        if (document.body.classList.contains('dark-theme')) {
            icon.className = 'fas fa-sun';
            localStorage.setItem('theme', 'dark');
        } else {
            icon.className = 'fas fa-moon';
            localStorage.setItem('theme', 'light');
        }
    });
    
    // Load saved theme
    if (localStorage.getItem('theme') === 'dark') {
        document.body.classList.add('dark-theme');
        document.querySelector('.btn-theme i').className = 'fas fa-sun';
    }
    
    // Notification bell
    document.querySelector('.btn-notification').addEventListener('click', function() {
        alert('You have 3 unread notifications');
    });
    
    // Auto logout after 30 minutes idle
    let idleTime = 0;
    const idleInterval = setInterval(timerIncrement, 60000); // 1 minute
    
    function timerIncrement() {
        idleTime++;
        if (idleTime > 30) { // 30 minutes
            if (confirm('Session expired. Logout?')) {
                window.location.href = 'logout.php';
            } else {
                idleTime = 0;
            }
        }
    }
    
    // Reset idle time on user activity
    ['mousemove', 'keypress', 'click'].forEach(event => {
        document.addEventListener(event, () => {
            idleTime = 0;
        });
    });
    </script>
</body>
</html>