<?php
// records.php - Personal Records tracker
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$success_msg = "";
$error_msg = "";

// Handle adding/updating personal record
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $exercise_name = trim($_POST['exercise_name']);
    $weight = floatval($_POST['weight']);
    $weight_unit = trim($_POST['weight_unit']);
    $reps = intval($_POST['reps']);
    $notes = trim($_POST['notes']);

    if (empty($exercise_name)) {
        $error_msg = "Exercise name is required.";
    } else if ($weight <= 0) {
        $error_msg = "Weight must be greater than 0.";
    } else if ($reps <= 0) {
        $error_msg = "Reps must be greater than 0.";
    } else {
        try {
            // Check if record exists
            $stmt = $conn->prepare("SELECT id FROM personal_records WHERE user_id = ? AND exercise_name = ?");
            $stmt->bind_param("is", $user_id, $exercise_name);
            $stmt->execute();
            $result = $stmt->get_result();
            $exists = $result->num_rows > 0;
            $stmt->close();

            if ($exists) {
                // Update existing record
                $stmt = $conn->prepare("UPDATE personal_records SET weight = ?, weight_unit = ?, reps = ?, notes = ?, set_date = CURDATE() WHERE user_id = ? AND exercise_name = ?");
                $stmt->bind_param("ddsisi", $weight, $weight_unit, $reps, $notes, $user_id, $exercise_name);
                if ($stmt->execute()) {
                    $success_msg = "Personal record updated! 🎉";
                }
                $stmt->close();
            } else {
                // Insert new record
                $stmt = $conn->prepare("INSERT INTO personal_records (user_id, exercise_name, weight, weight_unit, reps, notes, set_date) VALUES (?, ?, ?, ?, ?, ?, CURDATE())");
                $stmt->bind_param("isddis", $user_id, $exercise_name, $weight, $weight_unit, $reps, $notes);
                if ($stmt->execute()) {
                    $success_msg = "Personal record added! 🎉";
                }
                $stmt->close();
            }
            $_POST = [];
        } catch (mysqli_sql_exception $e) {
            $error_msg = "Failed to save record. Please try again.";
        }
    }
}

// Get all personal records
try {
    $stmt = $conn->prepare("SELECT id, exercise_name, weight, weight_unit, reps, notes, set_date FROM personal_records WHERE user_id = ? ORDER BY weight DESC");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $records = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
} catch (mysqli_sql_exception $e) {
    $records = [];
}

// Handle delete
if (isset($_GET['delete'])) {
    $record_id = intval($_GET['delete']);
    try {
        $stmt = $conn->prepare("DELETE FROM personal_records WHERE id = ? AND user_id = ?");
        $stmt->bind_param("ii", $record_id, $user_id);
        if ($stmt->execute()) {
            $success_msg = "Record deleted.";
        }
        $stmt->close();
        header("Location: records.php");
        exit;
    } catch (mysqli_sql_exception $e) {
        $error_msg = "Failed to delete record.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personal Records - Eli Fitness</title>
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
        .content-grid {
            display: grid;
            grid-template-columns: 350px 1fr;
            gap: 2rem;
            margin-bottom: 2rem;
        }
        .alert {
            padding: 1rem;
            border-radius: 4px;
            margin-bottom: 1rem;
            grid-column: 1 / -1;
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
        .form-card {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            height: fit-content;
            position: sticky;
            top: 1rem;
        }
        .form-card h3 {
            color: #2c3e50;
            margin-bottom: 1.5rem;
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
        .form-group input {
            width: 100%;
            padding: 0.6rem;
            border: 1px solid #bdc3c7;
            border-radius: 4px;
            font-family: 'Arial', sans-serif;
        }
        .form-group input:focus {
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
        .records-container {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .records-header {
            background-color: #2c3e50;
            color: white;
            padding: 1.5rem;
        }
        .records-header h2 {
            margin: 0;
        }
        .records-list {
            max-height: 600px;
            overflow-y: auto;
        }
        .record-item {
            padding: 1.5rem;
            border-bottom: 1px solid #ecf0f1;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: background-color 0.3s;
        }
        .record-item:hover {
            background-color: #f8f9fa;
        }
        .record-info h4 {
            color: #2c3e50;
            margin-bottom: 0.3rem;
        }
        .record-stats {
            color: #7f8c8d;
            font-size: 0.9rem;
        }
        .record-weight {
            text-align: right;
        }
        .weight-display {
            font-size: 1.5rem;
            color: #e74c3c;
            font-weight: bold;
        }
        .reps-display {
            color: #7f8c8d;
            font-size: 0.85rem;
        }
        .record-actions {
            display: flex;
            gap: 0.5rem;
            margin-top: 0.5rem;
        }
        .btn-delete {
            padding: 0.4rem 0.8rem;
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
        .empty-state {
            text-align: center;
            padding: 2rem;
            color: #7f8c8d;
        }
        .empty-state h3 {
            color: #2c3e50;
            margin-bottom: 0.5rem;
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
            <li><a href="progress.php">Progress</a></li>
            <li><a href="records.php" class="active">Records</a></li>
            <li><a href="profile.php">Profile</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </nav>

    <div class="container">
        <?php if ($success_msg): ?>
            <div class="alert success"><?php echo htmlspecialchars($success_msg); ?></div>
        <?php endif; ?>
        
        <?php if ($error_msg): ?>
            <div class="alert error"><?php echo htmlspecialchars($error_msg); ?></div>
        <?php endif; ?>

        <div class="content-grid">
            <div class="form-card">
                <h3>Add/Update PR 🎯</h3>
                <form method="POST">
                    <div class="form-group">
                        <label for="exercise_name">Exercise</label>
                        <input type="text" id="exercise_name" name="exercise_name" placeholder="e.g., Bench Press" required>
                    </div>

                    <div class="form-group">
                        <label for="weight">Weight</label>
                        <input type="number" id="weight" name="weight" min="0" step="0.5" placeholder="0" required>
                    </div>

                    <div class="form-group">
                        <label for="weight_unit">Unit</label>
                        <select id="weight_unit" name="weight_unit" style="width: 100%; padding: 0.6rem; border: 1px solid #bdc3c7; border-radius: 4px;">
                            <option value="lbs">Pounds (lbs)</option>
                            <option value="kg">Kilograms (kg)</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="reps">Reps</label>
                        <input type="number" id="reps" name="reps" min="1" value="1" required>
                    </div>

                    <div class="form-group">
                        <label for="notes">Notes</label>
                        <textarea id="notes" name="notes" style="width: 100%; padding: 0.6rem; border: 1px solid #bdc3c7; border-radius: 4px; min-height: 80px; font-family: 'Arial', sans-serif;" placeholder="Any notes about this PR?"></textarea>
                    </div>

                    <button type="submit" class="btn">Save PR</button>
                </form>
            </div>

            <div class="records-container">
                <div class="records-header">
                    <h2>Your Personal Records 💪</h2>
                </div>
                <div class="records-list">
                    <?php if (empty($records)): ?>
                        <div class="empty-state">
                            <h3>No PRs yet</h3>
                            <p>Add your first personal record to get started!</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($records as $record): ?>
                            <div class="record-item">
                                <div class="record-info">
                                    <h4><?php echo htmlspecialchars($record['exercise_name']); ?></h4>
                                    <div class="record-stats">
                                        Set on <?php echo date('M d, Y', strtotime($record['set_date'])); ?>
                                        <?php if ($record['notes']): ?>
                                            <br><em><?php echo htmlspecialchars($record['notes']); ?></em>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="record-weight">
                                    <div class="weight-display"><?php echo htmlspecialchars($record['weight']); ?> <?php echo htmlspecialchars($record['weight_unit']); ?></div>
                                    <div class="reps-display"><?php echo htmlspecialchars($record['reps']); ?> rep<?php echo $record['reps'] != 1 ? 's' : ''; ?></div>
                                    <div class="record-actions">
                                        <a href="records.php?delete=<?php echo $record['id']; ?>" class="btn-delete" onclick="return confirm('Delete this record?')">Delete</a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
