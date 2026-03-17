<?php
// admin_settings.php - Site settings
include 'config.php';

if (!isset($_SESSION['user_id']) || !isset($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1) {
    header("Location: admin_login.php");
    exit;
}

$success = "";
$error = "";

// Handle settings update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $site_name = trim($_POST['site_name']);
    $site_desc = trim($_POST['site_description']);
    $emails_enabled = isset($_POST['emails_enabled']) ? '1' : '0';

    try {
        // Update or insert site name
        $stmt = $conn->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES ('site_name', ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)");
        $stmt->bind_param("s", $site_name);
        $stmt->execute();
        $stmt->close();

        // Update or insert description
        $stmt = $conn->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES ('site_description', ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)");
        $stmt->bind_param("s", $site_desc);
        $stmt->execute();
        $stmt->close();

        // Update or insert email setting
        $stmt = $conn->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES ('emails_enabled', ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)");
        $stmt->bind_param("s", $emails_enabled);
        $stmt->execute();
        $stmt->close();

        $success = "Settings updated successfully!";
    } catch (mysqli_sql_exception $e) {
        $error = "Failed to update settings.";
    }
}

// Get current settings
try {
    $stmt = $conn->prepare("SELECT setting_key, setting_value FROM site_settings");
    $stmt->execute();
    $result = $stmt->get_result();
    $settings = [];
    while ($row = $result->fetch_assoc()) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }
    $stmt->close();
} catch (mysqli_sql_exception $e) {
    $settings = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - Eli Fitness Admin</title>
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
        .settings-card {
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            max-width: 600px;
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
        .form-group textarea {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #bdc3c7;
            border-radius: 4px;
            font-family: 'Arial', sans-serif;
            font-size: 1rem;
        }
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #e74c3c;
            box-shadow: 0 0 5px rgba(231, 76, 60, 0.3);
        }
        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }
        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        .checkbox-group input {
            width: auto;
            margin: 0;
        }
        .btn {
            padding: 0.8rem 2rem;
            background-color: #e74c3c;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            font-size: 1rem;
            transition: background-color 0.3s;
        }
        .btn:hover {
            background-color: #c0392b;
        }
        .info-box {
            background-color: #ecf0f1;
            padding: 1rem;
            border-left: 4px solid #3498db;
            border-radius: 4px;
            margin-top: 2rem;
        }
        .info-box p {
            color: #2c3e50;
            margin: 0.5rem 0;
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
            <li><a href="admin_activity.php">📈 Activity</a></li>
            <li><a href="admin_settings.php" class="active">⚙️ Settings</a></li>
        </ul>
        <div class="sidebar-footer">
            <a href="dashboard.php">← User Dashboard</a>
            <a href="logout.php" style="display: block; margin-top: 1rem;">Logout</a>
        </div>
    </div>

    <div class="main-content">
        <div class="header">
            <h2>Site Settings ⚙️</h2>
        </div>

        <?php if ($success): ?>
            <div class="alert success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert error"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="settings-card">
            <form method="POST">
                <div class="form-group">
                    <label for="site_name">Site Name</label>
                    <input type="text" id="site_name" name="site_name" value="<?php echo htmlspecialchars($settings['site_name'] ?? 'Eli Fitness'); ?>" placeholder="Eli Fitness">
                </div>

                <div class="form-group">
                    <label for="site_description">Site Description</label>
                    <textarea id="site_description" name="site_description" placeholder="Your site description...">
<?php echo htmlspecialchars($settings['site_description'] ?? 'Your fitness tracking platform'); ?>
                    </textarea>
                </div>

                <div class="form-group checkbox-group">
                    <input type="checkbox" id="emails_enabled" name="emails_enabled" <?php echo isset($settings['emails_enabled']) && $settings['emails_enabled'] ? 'checked' : ''; ?>>
                    <label for="emails_enabled">Enable Email Notifications</label>
                </div>

                <button type="submit" class="btn">Save Settings</button>
            </form>

            <div class="info-box">
                <p><strong>💡 Tips:</strong></p>
                <p>• Site Name appears in page headers and titles</p>
                <p>• Description is shown on the landing page</p>
                <p>• Email notifications are sent to users about updates</p>
            </div>
        </div>
    </div>
</body>
</html>
