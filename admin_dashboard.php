<?php
// admin_dashboard.php - Admin dashboard
include 'config.php';

if (!isset($_SESSION['user_id']) || !isset($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1) {
    header("Location: admin_login.php");
    exit;
}

try {
    // Get stats
    $stmt = $conn->prepare("SELECT COUNT(*) FROM users WHERE is_admin = 0");
    $stmt->execute();
    $stmt->bind_result($total_users);
    $stmt->fetch();
    $stmt->close();

    $stmt = $conn->prepare("SELECT COUNT(*) FROM exercises");
    $stmt->execute();
    $stmt->bind_result($total_exercises);
    $stmt->fetch();
    $stmt->close();

    $stmt = $conn->prepare("SELECT COUNT(*) FROM personal_records");
    $stmt->execute();
    $stmt->bind_result($total_prs);
    $stmt->fetch();
    $stmt->close();

    $stmt = $conn->prepare("SELECT COUNT(DISTINCT user_id) FROM exercises");
    $stmt->execute();
    $stmt->bind_result($active_users);
    $stmt->fetch();
    $stmt->close();

    // Get recent users
    $stmt = $conn->prepare("SELECT id, username, email, created_at FROM users WHERE is_admin = 0 ORDER BY created_at DESC LIMIT 5");
    $stmt->execute();
    $result = $stmt->get_result();
    $recent_users = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

} catch (mysqli_sql_exception $e) {
    $total_users = 0;
    $total_exercises = 0;
    $total_prs = 0;
    $active_users = 0;
    $recent_users = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Eli Fitness</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Arial', sans-serif;
            background-color: #ecf0f1;
        }
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 250px;
            height: 100vh;
            background-color: #2c3e50;
            color: white;
            padding: 1.5rem;
            overflow-y: auto;
            box-shadow: 2px 0 5px rgba(0,0,0,0.1);
        }
        .sidebar h1 {
            font-size: 1.3rem;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #34495e;
        }
        .sidebar-menu {
            list-style: none;
        }
        .sidebar-menu li {
            margin-bottom: 0.5rem;
        }
        .sidebar-menu a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 0.8rem 1rem;
            border-radius: 4px;
            transition: background-color 0.3s;
        }
        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background-color: #e74c3c;
        }
        .sidebar-footer {
            position: absolute;
            bottom: 1.5rem;
            left: 1.5rem;
            right: 1.5rem;
            border-top: 1px solid #34495e;
            padding-top: 1rem;
        }
        .sidebar-footer a {
            color: #bdc3c7;
            text-decoration: none;
            font-size: 0.9rem;
            padding: 0.5rem 0;
        }
        .sidebar-footer a:hover {
            color: white;
        }
        .main-content {
            margin-left: 250px;
            padding: 2rem;
        }
        .header {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            margin-bottom: 2rem;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .header h2 {
            color: #2c3e50;
            margin: 0;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            border-left: 5px solid #e74c3c;
        }
        .stat-card h3 {
            color: #7f8c8d;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }
        .stat-card .number {
            font-size: 2rem;
            color: #e74c3c;
            font-weight: bold;
        }
        .content-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }
        .card {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .card h3 {
            color: #2c3e50;
            margin-bottom: 1rem;
            font-size: 1.1rem;
        }
        .user-item {
            padding: 1rem;
            border-bottom: 1px solid #ecf0f1;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .user-item:last-child {
            border-bottom: none;
        }
        .user-info h4 {
            color: #2c3e50;
            margin-bottom: 0.2rem;
        }
        .user-info p {
            color: #7f8c8d;
            font-size: 0.85rem;
        }
        .user-date {
            color: #95a5a6;
            font-size: 0.85rem;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                margin-bottom: 1rem;
            }
            .main-content {
                margin-left: 0;
            }
            .content-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h1>🏋️ Admin Panel</h1>
        <ul class="sidebar-menu">
            <li><a href="admin_dashboard.php" class="active">📊 Dashboard</a></li>
            <li><a href="admin_users.php">👥 Users</a></li>
            <li><a href="admin_exercises.php">💪 Exercises</a></li>
            <li><a href="admin_activity.php">📈 Activity</a></li>
            <li><a href="admin_settings.php">⚙️ Settings</a></li>
        </ul>
        <div class="sidebar-footer">
            <a href="dashboard.php">← User Dashboard</a>
            <a href="logout.php" style="display: block; margin-top: 1rem;">Logout</a>
        </div>
    </div>

    <div class="main-content">
        <div class="header">
            <h2>Admin Dashboard 📊</h2>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Users</h3>
                <div class="number"><?php echo $total_users; ?></div>
            </div>
            <div class="stat-card">
                <h3>Exercises Logged</h3>
                <div class="number"><?php echo $total_exercises; ?></div>
            </div>
            <div class="stat-card">
                <h3>Personal Records</h3>
                <div class="number"><?php echo $total_prs; ?></div>
            </div>
            <div class="stat-card">
                <h3>Active Users</h3>
                <div class="number"><?php echo $active_users; ?></div>
            </div>
        </div>

        <div class="content-grid">
            <div class="card">
                <h3>Recent Users 👥</h3>
                <?php if (empty($recent_users)): ?>
                    <p style="color: #7f8c8d;">No users yet.</p>
                <?php else: ?>
                    <?php foreach ($recent_users as $user): ?>
                        <div class="user-item">
                            <div class="user-info">
                                <h4><?php echo htmlspecialchars($user['username']); ?></h4>
                                <p><?php echo htmlspecialchars($user['email']); ?></p>
                            </div>
                            <div class="user-date">
                                <?php echo date('M d, Y', strtotime($user['created_at'])); ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <div class="card">
                <h3>Quick Actions 🚀</h3>
                <div style="display: grid; gap: 1rem;">
                    <a href="admin_users.php" style="display: block; padding: 1rem; background: linear-gradient(135deg, #3498db, #2980b9); color: white; text-decoration: none; border-radius: 4px; text-align: center; font-weight: bold;">Manage Users</a>
                    <a href="admin_exercises.php" style="display: block; padding: 1rem; background: linear-gradient(135deg, #2ecc71, #27ae60); color: white; text-decoration: none; border-radius: 4px; text-align: center; font-weight: bold;">Manage Exercises</a>
                    <a href="admin_activity.php" style="display: block; padding: 1rem; background: linear-gradient(135deg, #f39c12, #e67e22); color: white; text-decoration: none; border-radius: 4px; text-align: center; font-weight: bold;">View Activity</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
