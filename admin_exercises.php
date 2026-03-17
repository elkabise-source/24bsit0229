<?php
// admin_exercises.php - Manage exercise library
include 'config.php';

if (!isset($_SESSION['user_id']) || !isset($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1) {
    header("Location: admin_login.php");
    exit;
}

$success = "";
$error = "";

// Handle adding exercise
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $name = trim($_POST['name']);
    $muscle = trim($_POST['muscle_group']);
    $desc = trim($_POST['description']);
    $diff = trim($_POST['difficulty']);

    if (empty($name)) {
        $error = "Exercise name is required.";
    } else {
        try {
            $stmt = $conn->prepare("INSERT INTO exercise_library (name, muscle_group, description, difficulty) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $name, $muscle, $desc, $diff);
            if ($stmt->execute()) {
                $success = "Exercise added successfully!";
            }
            $stmt->close();
        } catch (mysqli_sql_exception $e) {
            if (strpos($e->getMessage(), 'Duplicate') !== false) {
                $error = "This exercise already exists.";
            } else {
                $error = "Failed to add exercise.";
            }
        }
    }
}

// Handle delete exercise
if (isset($_GET['delete'])) {
    $ex_id = intval($_GET['delete']);
    try {
        $stmt = $conn->prepare("DELETE FROM exercise_library WHERE id = ?");
        $stmt->bind_param("i", $ex_id);
        if ($stmt->execute()) {
            $success = "Exercise deleted.";
        }
        $stmt->close();
    } catch (mysqli_sql_exception $e) {
        $error = "Failed to delete exercise.";
    }
}

// Get all exercises
try {
    $stmt = $conn->prepare("SELECT id, name, muscle_group, difficulty FROM exercise_library ORDER BY name");
    $stmt->execute();
    $result = $stmt->get_result();
    $exercises = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
} catch (mysqli_sql_exception $e) {
    $exercises = [];
    $error = "Failed to fetch exercises.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercise Management - Eli Fitness Admin</title>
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
        .alert {
            padding: 1rem;
            border-radius: 4px;
            margin-bottom: 1rem;
        }
        .alert.success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert.error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .content-grid {
            display: grid;
            grid-template-columns: 350px 1fr;
            gap: 2rem;
        }
        .form-card {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            height: fit-content;
        }
        .form-card h3 {
            color: #2c3e50;
            margin-bottom: 1rem;
        }
        .form-group {
            margin-bottom: 1rem;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.3rem;
            color: #2c3e50;
            font-weight: bold;
            font-size: 0.9rem;
        }
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 0.6rem;
            border: 1px solid #bdc3c7;
            border-radius: 4px;
            font-family: 'Arial', sans-serif;
        }
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #e74c3c;
            box-shadow: 0 0 5px rgba(231, 76, 60, 0.3);
        }
        .btn {
            width: 100%;
            padding: 0.75rem;
            background-color: #e74c3c;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            transition: background-color 0.3s;
        }
        .btn:hover {
            background-color: #c0392b;
        }
        .table-card {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .table-responsive {
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th {
            background-color: #2c3e50;
            color: white;
            padding: 1rem;
            text-align: left;
            font-weight: bold;
        }
        td {
            padding: 1rem;
            border-bottom: 1px solid #ecf0f1;
        }
        tr:hover {
            background-color: #f8f9fa;
        }
        .badge {
            display: inline-block;
            padding: 0.3rem 0.8rem;
            border-radius: 4px;
            font-size: 0.85rem;
            background-color: #ecf0f1;
            color: #2c3e50;
        }
        .btn-delete {
            padding: 0.5rem 1rem;
            background-color: #e74c3c;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.85rem;
            transition: background-color 0.3s;
        }
        .btn-delete:hover {
            background-color: #c0392b;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h1>🏋️ Admin Panel</h1>
        <ul class="sidebar-menu">
            <li><a href="admin_dashboard.php">📊 Dashboard</a></li>
            <li><a href="admin_users.php">👥 Users</a></li>
            <li><a href="admin_exercises.php" class="active">💪 Exercises</a></li>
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
            <h2>Exercise Library Management 💪</h2>
        </div>

        <?php if ($success): ?>
            <div class="alert success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert error"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="content-grid">
            <div class="form-card">
                <h3>Add Exercise ➕</h3>
                <form method="POST">
                    <input type="hidden" name="action" value="add">
                    
                    <div class="form-group">
                        <label>Exercise Name</label>
                        <input type="text" name="name" placeholder="e.g., Bench Press" required>
                    </div>

                    <div class="form-group">
                        <label>Muscle Group</label>
                        <select name="muscle_group">
                            <option>Chest</option>
                            <option>Back</option>
                            <option>Legs</option>
                            <option>Shoulders</option>
                            <option>Biceps</option>
                            <option>Triceps</option>
                            <option>Other</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Difficulty</label>
                        <select name="difficulty">
                            <option>Beginner</option>
                            <option>Intermediate</option>
                            <option>Advanced</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" placeholder="Brief description" rows="3"></textarea>
                    </div>

                    <button type="submit" class="btn">Add Exercise</button>
                </form>
            </div>

            <div class="table-card">
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Exercise</th>
                                <th>Muscle Group</th>
                                <th>Difficulty</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($exercises as $ex): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($ex['name']); ?></td>
                                    <td><?php echo htmlspecialchars($ex['muscle_group']); ?></td>
                                    <td><span class="badge"><?php echo htmlspecialchars($ex['difficulty']); ?></span></td>
                                    <td>
                                        <a href="admin_exercises.php?delete=<?php echo $ex['id']; ?>" class="btn-delete" onclick="return confirm('Delete this exercise?')">Delete</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
