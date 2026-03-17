<?php
// progress.php - View progress and charts
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

try {
    // Get total exercises
    $stmt = $conn->prepare("SELECT COUNT(*) FROM exercises WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($total_exercises);
    $stmt->fetch();
    $stmt->close();

    // Get workout days
    $stmt = $conn->prepare("SELECT COUNT(DISTINCT DATE(created_at)) FROM exercises WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($workout_days);
    $stmt->fetch();
    $stmt->close();

    // Get exercises by muscle group
    $stmt = $conn->prepare("SELECT muscle_group, COUNT(*) as count FROM exercises WHERE user_id = ? GROUP BY muscle_group");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $muscle_data = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    // Get heaviest lifts
    $stmt = $conn->prepare("SELECT exercise_name, MAX(weight) as max_weight, weight_unit FROM exercises WHERE user_id = ? AND weight > 0 GROUP BY exercise_name ORDER BY max_weight DESC LIMIT 5");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $heaviest = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    // Get recent progress (last 7 days)
    $stmt = $conn->prepare("SELECT DATE(created_at) as workout_date, COUNT(*) as exercises_count FROM exercises WHERE user_id = ? AND created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY) GROUP BY workout_date ORDER BY workout_date DESC");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $recent = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
} catch (mysqli_sql_exception $e) {
    $total_exercises = 0;
    $workout_days = 0;
    $muscle_data = [];
    $heaviest = [];
    $recent = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Progress - Eli Fitness</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f5f5f5;
        }
        .navbar {
            background-color: #2c3e50;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .navbar h1 {
            font-size: 1.5rem;
        }
        .nav-links {
            display: flex;
            gap: 2rem;
            list-style: none;
        }
        .nav-links a {
            color: white;
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            transition: background-color 0.3s;
        }
        .nav-links a:hover {
            background-color: #34495e;
        }
        .nav-links a.active {
            background-color: #e74c3c;
        }
        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
        }
        h2 {
            color: #2c3e50;
            margin-bottom: 2rem;
            text-align: center;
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
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        .stat-card h3 {
            color: #7f8c8d;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }
        .stat-card .number {
            font-size: 2.5rem;
            color: #e74c3c;
            font-weight: bold;
        }
        .charts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }
        .chart-container {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .chart-container h3 {
            color: #2c3e50;
            margin-bottom: 1rem;
            font-size: 1.1rem;
        }
        .chart-wrapper {
            position: relative;
            height: 300px;
        }
        .heaviest-lifts {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .heaviest-lifts h3 {
            color: #2c3e50;
            margin-bottom: 1rem;
            font-size: 1.1rem;
        }
        .lift-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.8rem;
            border-bottom: 1px solid #ecf0f1;
            transition: background-color 0.3s;
        }
        .lift-item:hover {
            background-color: #f8f9fa;
        }
        .lift-name {
            color: #2c3e50;
            font-weight: bold;
        }
        .lift-weight {
            color: #e74c3c;
            font-weight: bold;
            font-size: 1.1rem;
        }
        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #7f8c8d;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .empty-state h3 {
            color: #2c3e50;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <h1>🏋️ Eli Fitness</h1>
        <ul class="nav-links">
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="log_exercise.php">Log Exercise</a></li>
            <li><a href="history.php">History</a></li>
            <li><a href="progress.php" class="active">Progress</a></li>
            <li><a href="records.php">Records</a></li>
            <li><a href="profile.php">Profile</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </nav>

    <div class="container">
        <h2>Your Progress 📈</h2>

        <?php if ($total_exercises == 0): ?>
            <div class="empty-state">
                <h3>No data yet</h3>
                <p>Start logging exercises to see your progress and stats!</p>
                <a href="log_exercise.php" style="display: inline-block; margin-top: 1rem; padding: 0.75rem 2rem; background-color: #e74c3c; color: white; text-decoration: none; border-radius: 4px; font-weight: bold;">Log Exercise</a>
            </div>
        <?php else: ?>
            <div class="stats-grid">
                <div class="stat-card">
                    <h3>Total Exercises</h3>
                    <div class="number"><?php echo $total_exercises; ?></div>
                </div>
                <div class="stat-card">
                    <h3>Workout Days</h3>
                    <div class="number"><?php echo $workout_days; ?></div>
                </div>
                <div class="stat-card">
                    <h3>Muscle Groups</h3>
                    <div class="number"><?php echo count($muscle_data); ?></div>
                </div>
                <div class="stat-card">
                    <h3>Average/Day</h3>
                    <div class="number"><?php echo $workout_days > 0 ? round($total_exercises / $workout_days, 1) : 0; ?></div>
                </div>
            </div>

            <div class="charts-grid">
                <?php if (!empty($muscle_data)): ?>
                    <div class="chart-container">
                        <h3>Exercises by Muscle Group</h3>
                        <div class="chart-wrapper">
                            <canvas id="muscleChart"></canvas>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if (!empty($recent)): ?>
                    <div class="chart-container">
                        <h3>Last 7 Days Activity</h3>
                        <div class="chart-wrapper">
                            <canvas id="activityChart"></canvas>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <?php if (!empty($heaviest)): ?>
                <div class="heaviest-lifts">
                    <h3>Your Heaviest Lifts 💪</h3>
                    <?php foreach ($heaviest as $lift): ?>
                        <div class="lift-item">
                            <span class="lift-name"><?php echo htmlspecialchars($lift['exercise_name']); ?></span>
                            <span class="lift-weight"><?php echo htmlspecialchars($lift['max_weight']); ?> <?php echo htmlspecialchars($lift['weight_unit']); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <script>
        <?php if (!empty($muscle_data) && $total_exercises > 0): ?>
            // Muscle Group Chart
            const muscleCtx = document.getElementById('muscleChart').getContext('2d');
            new Chart(muscleCtx, {
                type: 'doughnut',
                data: {
                    labels: <?php echo json_encode(array_column($muscle_data, 'muscle_group')); ?>,
                    datasets: [{
                        data: <?php echo json_encode(array_column($muscle_data, 'count')); ?>,
                        backgroundColor: [
                            '#e74c3c', '#3498db', '#2ecc71', '#f39c12',
                            '#9b59b6', '#1abc9c', '#34495e', '#e67e22'
                        ]
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });
        <?php endif; ?>

        <?php if (!empty($recent)): ?>
            // Activity Chart
            const activityCtx = document.getElementById('activityChart').getContext('2d');
            new Chart(activityCtx, {
                type: 'bar',
                data: {
                    labels: <?php echo json_encode(array_column($recent, 'workout_date')); ?>,
                    datasets: [{
                        label: 'Exercises',
                        data: <?php echo json_encode(array_column($recent, 'exercises_count')); ?>,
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
