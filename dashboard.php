<?php
// dashboard.php
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Get user info
$stmt = $conn->prepare("SELECT username, profile_pic, bio FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($username, $profile_pic, $bio);
$stmt->fetch();
$stmt->close();

// Get total exercises completed (with error handling for missing table)
$total_exercises = 0;
$workout_days = 0;

try {
    $stmt = $conn->prepare("SELECT COUNT(*) FROM exercises WHERE user_id = ?");
    if ($stmt) {
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $stmt->bind_result($total_exercises);
        $stmt->fetch();
        $stmt->close();
    }
} catch (mysqli_sql_exception $e) {
    // Exercises table doesn't exist yet, set defaults
    $total_exercises = 0;
}

// Get progress stats (with error handling for missing table)
try {
    $stmt = $conn->prepare("SELECT COUNT(DISTINCT DATE(created_at)) FROM exercises WHERE user_id = ?");
    if ($stmt) {
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $stmt->bind_result($workout_days);
        $stmt->fetch();
        $stmt->close();
    }
} catch (mysqli_sql_exception $e) {
    // Exercises table doesn't exist yet, set defaults
    $workout_days = 0;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Eli Fitness</title>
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
        .dashboard-grid {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 2rem;
        }
        .profile-card {
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        .profile-pic {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            margin: 0 auto 1rem;
            object-fit: cover;
            border: 4px solid #e74c3c;
        }
        .profile-card h2 {
            color: #2c3e50;
            margin-bottom: 0.5rem;
        }
        .profile-card p {
            color: #7f8c8d;
            margin-bottom: 1.5rem;
        }
        .btn {
            display: inline-block;
            padding: 0.7rem 1.5rem;
            background-color: #e74c3c;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .btn:hover {
            background-color: #c0392b;
        }
        .stats-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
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
        .quick-actions {
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .quick-actions h3 {
            color: #2c3e50;
            margin-bottom: 1rem;
        }
        .action-buttons {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }
        .action-btn {
            flex: 1;
            min-width: 150px;
            padding: 1rem;
            background-color: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            text-align: center;
            transition: background-color 0.3s;
        }
        .action-btn:hover {
            background-color: #2980b9;
        }
        .action-btn.primary {
            background-color: #e74c3c;
        }
        .action-btn.primary:hover {
            background-color: #c0392b;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <h1>🏋️ Eli Fitness</h1>
        <ul class="nav-links">
            <li><a href="dashboard.php" class="active">Dashboard</a></li>
            <li><a href="log_exercise.php">Log Exercise</a></li>
            <li><a href="history.php">History</a></li>
            <li><a href="progress.php">Progress</a></li>
            <li><a href="records.php">Records</a></li>
            <li><a href="profile.php">Profile</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </nav>

    <div class="container">
        <div class="dashboard-grid">
            <div class="profile-card">
                <img src="uploads/<?php echo htmlspecialchars($profile_pic); ?>" alt="Profile" class="profile-pic">
                <h2><?php echo htmlspecialchars($username); ?></h2>
                <p><?php echo htmlspecialchars($bio ?? 'No bio added yet'); ?></p>
                <a href="profile.php" class="btn">Edit Profile</a>
            </div>

            <div>
                <div class="stats-container">
                    <div class="stat-card">
                        <h3>Total Exercises</h3>
                        <div class="number"><?php echo $total_exercises; ?></div>
                    </div>
                    <div class="stat-card">
                        <h3>Workout Days</h3>
                        <div class="number"><?php echo $workout_days; ?></div>
                    </div>
                    <div class="stat-card">
                        <h3>Current Streak</h3>
                        <div class="number">5</div>
                    </div>
                </div>

                <div class="quick-actions">
                    <h3>Quick Actions</h3>
                    <div class="action-buttons">
                        <a href="log_exercise.php" class="action-btn primary">Log Exercise</a>
                        <a href="history.php" class="action-btn">View History</a>
                        <a href="records.php" class="action-btn">My Records</a>
                        <a href="progress.php" class="action-btn">Progress</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>