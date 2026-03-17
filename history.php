<?php
// history.php - View workout history
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$filter_muscle = isset($_GET['muscle']) ? trim($_GET['muscle']) : '';

try {
    // Get user's exercise history
    $query = "SELECT id, exercise_name, muscle_group, sets, reps, weight, weight_unit, notes, created_at 
              FROM exercises WHERE user_id = ?";
    
    if (!empty($filter_muscle)) {
        $query .= " AND muscle_group = ?";
    }
    
    $query .= " ORDER BY created_at DESC LIMIT 100";
    
    $stmt = $conn->prepare($query);
    
    if (!empty($filter_muscle)) {
        $stmt->bind_param("is", $user_id, $filter_muscle);
    } else {
        $stmt->bind_param("i", $user_id);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    $exercises = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
} catch (mysqli_sql_exception $e) {
    $exercises = [];
}

// Get unique muscle groups for filter
try {
    $stmt = $conn->prepare("SELECT DISTINCT muscle_group FROM exercises WHERE user_id = ? ORDER BY muscle_group");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $muscle_result = $stmt->get_result();
    $muscle_groups = $muscle_result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
} catch (mysqli_sql_exception $e) {
    $muscle_groups = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Workout History - Eli Fitness</title>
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
            max-width: 1000px;
            margin: 2rem auto;
            padding: 0 1rem;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }
        .header h2 {
            color: #2c3e50;
        }
        .filters {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }
        .filter-btn {
            padding: 0.6rem 1.2rem;
            border: 2px solid #e74c3c;
            background-color: white;
            color: #e74c3c;
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.3s;
            font-weight: bold;
        }
        .filter-btn:hover,
        .filter-btn.active {
            background-color: #e74c3c;
            color: white;
        }
        .clear-filter {
            padding: 0.6rem 1.2rem;
            background-color: #95a5a6;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            transition: background-color 0.3s;
        }
        .clear-filter:hover {
            background-color: #7f8c8d;
        }
        .exercise-card {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            margin-bottom: 1rem;
            border-left: 5px solid #e74c3c;
        }
        .exercise-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 1rem;
        }
        .exercise-title {
            font-size: 1.3rem;
            font-weight: bold;
            color: #2c3e50;
        }
        .exercise-date {
            color: #7f8c8d;
            font-size: 0.9rem;
        }
        .exercise-stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1rem;
            margin-bottom: 1rem;
        }
        .stat {
            background-color: #ecf0f1;
            padding: 0.8rem;
            border-radius: 4px;
            text-align: center;
        }
        .stat-label {
            color: #7f8c8d;
            font-size: 0.85rem;
            margin-bottom: 0.3rem;
        }
        .stat-value {
            color: #e74c3c;
            font-weight: bold;
            font-size: 1.1rem;
        }
        .exercise-muscle {
            display: inline-block;
            padding: 0.4rem 0.8rem;
            background-color: #3498db;
            color: white;
            border-radius: 20px;
            font-size: 0.85rem;
            margin-bottom: 1rem;
        }
        .exercise-notes {
            background-color: #f8f9fa;
            padding: 1rem;
            border-radius: 4px;
            color: #555;
            font-style: italic;
            margin-top: 1rem;
        }
        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #7f8c8d;
        }
        .empty-state h3 {
            color: #2c3e50;
            margin-bottom: 1rem;
        }
        .btn-log {
            display: inline-block;
            padding: 0.75rem 2rem;
            background-color: #e74c3c;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-weight: bold;
            transition: background-color 0.3s;
            margin-top: 1rem;
        }
        .btn-log:hover {
            background-color: #c0392b;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <h1>🏋️ Eli Fitness</h1>
        <ul class="nav-links">
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="log_exercise.php">Log Exercise</a></li>
            <li><a href="history.php" class="active">History</a></li>
            <li><a href="progress.php">Progress</a></li>
            <li><a href="records.php">Records</a></li>
            <li><a href="profile.php">Profile</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </nav>

    <div class="container">
        <div class="header">
            <h2>Workout History 📋</h2>
            <a href="log_exercise.php" class="btn-log">+ Log New Exercise</a>
        </div>

        <?php if (!empty($muscle_groups)): ?>
            <div class="filters">
                <a href="history.php" class="filter-btn <?php echo empty($filter_muscle) ? 'active' : ''; ?>">All</a>
                <?php foreach ($muscle_groups as $group): ?>
                    <a href="history.php?muscle=<?php echo urlencode($group['muscle_group']); ?>" 
                       class="filter-btn <?php echo $filter_muscle === $group['muscle_group'] ? 'active' : ''; ?>">
                        <?php echo htmlspecialchars($group['muscle_group']); ?>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (empty($exercises)): ?>
            <div class="empty-state">
                <h3>No exercises logged yet</h3>
                <p>Start tracking your workouts to see your progress</p>
                <a href="log_exercise.php" class="btn-log">Log Your First Exercise</a>
            </div>
        <?php else: ?>
            <?php foreach ($exercises as $ex): ?>
                <div class="exercise-card">
                    <div class="exercise-header">
                        <div>
                            <div class="exercise-title"><?php echo htmlspecialchars($ex['exercise_name']); ?></div>
                            <div class="exercise-date"><?php echo date('M d, Y at h:i A', strtotime($ex['created_at'])); ?></div>
                        </div>
                        <?php if ($ex['muscle_group']): ?>
                            <span class="exercise-muscle"><?php echo htmlspecialchars($ex['muscle_group']); ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="exercise-stats">
                        <div class="stat">
                            <div class="stat-label">Sets</div>
                            <div class="stat-value"><?php echo htmlspecialchars($ex['sets']); ?></div>
                        </div>
                        <div class="stat">
                            <div class="stat-label">Reps</div>
                            <div class="stat-value"><?php echo htmlspecialchars($ex['reps']); ?></div>
                        </div>
                        <div class="stat">
                            <div class="stat-label">Weight</div>
                            <div class="stat-value"><?php echo htmlspecialchars($ex['weight']); ?> <?php echo htmlspecialchars($ex['weight_unit']); ?></div>
                        </div>
                        <div class="stat">
                            <div class="stat-label">Volume</div>
                            <div class="stat-value"><?php echo htmlspecialchars($ex['sets'] * $ex['reps'] * $ex['weight']); ?></div>
                        </div>
                    </div>

                    <?php if ($ex['notes']): ?>
                        <div class="exercise-notes">
                            <strong>Notes:</strong> <?php echo htmlspecialchars($ex['notes']); ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</body>
</html>
