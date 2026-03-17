<?php
// admin_activity.php - User activity reports
include 'config.php';

if (!isset($_SESSION['user_id']) || !isset($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1) {
    header("Location: admin_login.php");
    exit;
}

try {
    // Get top exercisers
    $stmt = $conn->prepare("SELECT u.username, COUNT(e.id) as total_exercises FROM users u LEFT JOIN exercises e ON u.id = e.user_id WHERE u.is_admin = 0 GROUP BY u.id ORDER BY total_exercises DESC LIMIT 10");
    $stmt->execute();
    $result = $stmt->get_result();
    $top_exercisers = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    // Get most logged exercises
    $stmt = $conn->prepare("SELECT exercise_name, COUNT(*) as count FROM exercises GROUP BY exercise_name ORDER BY count DESC LIMIT 10");
    $stmt->execute();
    $result = $stmt->get_result();
    $popular_exercises = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    // Get exercises by muscle group
    $stmt = $conn->prepare("SELECT muscle_group, COUNT(*) as count FROM exercises GROUP BY muscle_group ORDER BY count DESC");
    $stmt->execute();
    $result = $stmt->get_result();
    $muscle_stats = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    // Get recent activity
    $stmt = $conn->prepare("SELECT u.username, e.exercise_name, e.weight, e.weight_unit, e.created_at FROM exercises e JOIN users u ON e.user_id = u.id ORDER BY e.created_at DESC LIMIT 20");
    $stmt->execute();
    $result = $stmt->get_result();
    $recent_activity = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

} catch (mysqli_sql_exception $e) {
    $top_exercisers = [];
    $popular_exercises = [];
    $muscle_stats = [];
    $recent_activity = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activity Reports - Eli Fitness Admin</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
        .charts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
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
        .chart-wrapper {
            position: relative;
            height: 300px;
        }
        .list-item {
            padding: 1rem;
            border-bottom: 1px solid #ecf0f1;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .list-item:last-child {
            border-bottom: none;
        }
        .list-item-name {
            color: #2c3e50;
            font-weight: bold;
        }
        .list-item-count {
            color: #e74c3c;
            font-weight: bold;
            font-size: 1.1rem;
        }
        .activity-table {
            width: 100%;
            border-collapse: collapse;
        }
        .activity-table th {
            background-color: #2c3e50;
            color: white;
            padding: 1rem;
            text-align: left;
            font-weight: bold;
        }
        .activity-table td {
            padding: 0.8rem;
            border-bottom: 1px solid #ecf0f1;
        }
        .activity-table tr:hover {
            background-color: #f8f9fa;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h1>🏋️ Admin Panel</h1>
        <ul class="sidebar-menu">
            <li><a href="admin_dashboard.php">📊 Dashboard</a></li>
            <li><a href="admin_users.php">👥 Users</a></li>
            <li><a href="admin_exercises.php">💪 Exercises</a></li>
            <li><a href="admin_activity.php" class="active">📈 Activity</a></li>
            <li><a href="admin_settings.php">⚙️ Settings</a></li>
        </ul>
        <div class="sidebar-footer">
            <a href="dashboard.php">← User Dashboard</a>
            <a href="logout.php" style="display: block; margin-top: 1rem;">Logout</a>
        </div>
    </div>

    <div class="main-content">
        <div class="header">
            <h2>Activity Reports 📈</h2>
        </div>

        <div class="charts-grid">
            <div class="card">
                <h3>Top Exercisers 🏆</h3>
                <?php foreach ($top_exercisers as $user): ?>
                    <div class="list-item">
                        <span class="list-item-name"><?php echo htmlspecialchars($user['username']); ?></span>
                        <span class="list-item-count"><?php echo $user['total_exercises']; ?></span>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="card">
                <h3>Most Popular Exercises</h3>
                <?php foreach ($popular_exercises as $ex): ?>
                    <div class="list-item">
                        <span class="list-item-name"><?php echo htmlspecialchars($ex['exercise_name']); ?></span>
                        <span class="list-item-count"><?php echo $ex['count']; ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <?php if (!empty($muscle_stats)): ?>
            <div class="card" style="margin-bottom: 2rem;">
                <h3>Exercises by Muscle Group</h3>
                <div class="chart-wrapper">
                    <canvas id="muscleChart"></canvas>
                </div>
            </div>
        <?php endif; ?>

        <div class="card">
            <h3>Recent Activity</h3>
            <table class="activity-table">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Exercise</th>
                        <th>Weight</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recent_activity as $activity): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($activity['username']); ?></td>
                            <td><?php echo htmlspecialchars($activity['exercise_name']); ?></td>
                            <td><?php echo htmlspecialchars($activity['weight']); ?> <?php echo htmlspecialchars($activity['weight_unit']); ?></td>
                            <td><?php echo date('M d, Y H:i', strtotime($activity['created_at'])); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        <?php if (!empty($muscle_stats)): ?>
            const muscleCtx = document.getElementById('muscleChart').getContext('2d');
            new Chart(muscleCtx, {
                type: 'bar',
                data: {
                    labels: <?php echo json_encode(array_column($muscle_stats, 'muscle_group')); ?>,
                    datasets: [{
                        label: 'Number of Exercises',
                        data: <?php echo json_encode(array_column($muscle_stats, 'count')); ?>,
                        backgroundColor: '#e74c3c',
                        borderColor: '#c0392b',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        <?php endif; ?>
    </script>
</body>
</html>
