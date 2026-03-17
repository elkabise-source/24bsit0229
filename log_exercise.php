<?php
// log_exercise.php - Log new exercises
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$success_msg = "";
$error_msg = "";

// Common exercises list
$common_exercises = [
    'Chest' => ['Bench Press', 'Incline Dumbbell Press', 'Chest Flyes', 'Push-ups', 'Machine Press'],
    'Back' => ['Deadlifts', 'Barbell Rows', 'Pull-ups', 'Lat Pulldowns', 'Bent Over Rows'],
    'Legs' => ['Squats', 'Leg Press', 'Leg Curls', 'Leg Extensions', 'Lunges'],
    'Shoulders' => ['Military Press', 'Lateral Raises', 'Shrugs', 'Overhead Press', 'Reverse Flyes'],
    'Biceps' => ['Barbell Curls', 'Dumbbell Curls', 'Machine Curls', 'Cable Curls', 'Preacher Curls'],
    'Triceps' => ['Triceps Dips', 'Triceps Pushdowns', 'Skull Crushers', 'Close Grip Bench', 'Overhead Extensions']
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $exercise_name = trim($_POST['exercise_name']);
    $muscle_group = trim($_POST['muscle_group']);
    $sets = intval($_POST['sets']);
    $reps = intval($_POST['reps']);
    $weight = floatval($_POST['weight']);
    $weight_unit = trim($_POST['weight_unit']);
    $notes = trim($_POST['notes']);

    if (empty($exercise_name)) {
        $error_msg = "Exercise name is required.";
    } else if ($sets <= 0 || $reps <= 0) {
        $error_msg = "Sets and reps must be greater than 0.";
    } else {
        try {
            $stmt = $conn->prepare("INSERT INTO exercises (user_id, exercise_name, muscle_group, sets, reps, weight, weight_unit, notes) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("issiidss", $user_id, $exercise_name, $muscle_group, $sets, $reps, $weight, $weight_unit, $notes);
            
            if ($stmt->execute()) {
                $success_msg = "Exercise logged successfully! 💪";
                // Clear the form
                $_POST = [];
            }
            $stmt->close();
        } catch (mysqli_sql_exception $e) {
            $error_msg = "Failed to log exercise. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log Exercise - Eli Fitness</title>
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
            max-width: 700px;
            margin: 2rem auto;
            padding: 0 1rem;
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
        .card {
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .card h2 {
            color: #2c3e50;
            margin-bottom: 1.5rem;
            text-align: center;
        }
        .form-group {
            margin-bottom: 1.5rem;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #2c3e50;
            font-weight: bold;
        }
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #bdc3c7;
            border-radius: 4px;
            font-family: 'Arial', sans-serif;
            font-size: 1rem;
        }
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #e74c3c;
            box-shadow: 0 0 5px rgba(231, 76, 60, 0.3);
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }
        .form-row.three {
            grid-template-columns: 1fr 1fr 1fr;
        }
        .form-group textarea {
            resize: vertical;
            min-height: 80px;
        }
        .btn {
            display: inline-block;
            padding: 0.75rem 2rem;
            background-color: #e74c3c;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s;
            font-weight: bold;
            font-size: 1rem;
            width: 100%;
        }
        .btn:hover {
            background-color: #c0392b;
        }
        .btn-secondary {
            background-color: #95a5a6;
        }
        .btn-secondary:hover {
            background-color: #7f8c8d;
        }
        .button-group {
            display: flex;
            gap: 1rem;
        }
        .button-group button,
        .button-group a {
            flex: 1;
        }
        .quick-log {
            background-color: #ecf0f1;
            padding: 1rem;
            border-radius: 4px;
            margin-top: 2rem;
        }
        .quick-log h3 {
            color: #2c3e50;
            margin-bottom: 1rem;
            font-size: 0.95rem;
        }
        .exercise-chips {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
        }
        .chip {
            padding: 0.5rem 1rem;
            background-color: #3498db;
            color: white;
            border-radius: 20px;
            cursor: pointer;
            font-size: 0.9rem;
            transition: background-color 0.3s;
        }
        .chip:hover {
            background-color: #2980b9;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <h1>🏋️ Eli Fitness</h1>
        <ul class="nav-links">
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="log_exercise.php" class="active">Log Exercise</a></li>
            <li><a href="history.php">History</a></li>
            <li><a href="progress.php">Progress</a></li>
            <li><a href="records.php">Records</a></li>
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

        <div class="card">
            <h2>Log Exercise 💪</h2>

            <form method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <label for="muscle_group">Muscle Group</label>
                        <select id="muscle_group" name="muscle_group" onchange="updateExercises()">
                            <option value="">Select Muscle Group</option>
                            <option value="Chest">Chest</option>
                            <option value="Back">Back</option>
                            <option value="Legs">Legs</option>
                            <option value="Shoulders">Shoulders</option>
                            <option value="Biceps">Biceps</option>
                            <option value="Triceps">Triceps</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="exercise_name">Exercise Name</label>
                        <input type="text" id="exercise_name" name="exercise_name" placeholder="e.g., Bench Press" required>
                    </div>
                </div>

                <div class="quick-log" id="quick-exercises" style="display: none;">
                    <h3>Quick Select:</h3>
                    <div class="exercise-chips" id="exercise-list"></div>
                </div>

                <div class="form-row three">
                    <div class="form-group">
                        <label for="sets">Sets</label>
                        <input type="number" id="sets" name="sets" min="1" max="10" value="3" required>
                    </div>
                    <div class="form-group">
                        <label for="reps">Reps</label>
                        <input type="number" id="reps" name="reps" min="1" max="50" value="8" required>
                    </div>
                    <div class="form-group">
                        <label for="weight">Weight</label>
                        <input type="number" id="weight" name="weight" min="0" step="0.5" placeholder="0" value="0">
                    </div>
                </div>

                <div class="form-group">
                    <label for="weight_unit">Weight Unit</label>
                    <select id="weight_unit" name="weight_unit">
                        <option value="lbs">Pounds (lbs)</option>
                        <option value="kg">Kilograms (kg)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="notes">Notes (Optional)</label>
                    <textarea id="notes" name="notes" placeholder="How did it feel? Any observations?"></textarea>
                </div>

                <div class="button-group">
                    <button type="submit" class="btn">Log Exercise</button>
                    <a href="dashboard.php" class="btn btn-secondary" style="text-decoration: none; padding: 0.75rem 2rem;">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        const exercises = <?php echo json_encode($common_exercises); ?>;

        function updateExercises() {
            const muscleGroup = document.getElementById('muscle_group').value;
            const exerciseList = document.getElementById('exercise-list');
            const quickExercises = document.getElementById('quick-exercises');

            if (muscleGroup && exercises[muscleGroup]) {
                exerciseList.innerHTML = '';
                exercises[muscleGroup].forEach(exercise => {
                    const chip = document.createElement('div');
                    chip.className = 'chip';
                    chip.textContent = exercise;
                    chip.onclick = () => {
                        document.getElementById('exercise_name').value = exercise;
                    };
                    exerciseList.appendChild(chip);
                });
                quickExercises.style.display = 'block';
            } else {
                quickExercises.style.display = 'none';
            }
        }
    </script>
</body>
</html>
