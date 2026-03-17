<?php
// admin_users.php - Manage users
include 'config.php';

if (!isset($_SESSION['user_id']) || !isset($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1) {
    header("Location: admin_login.php");
    exit;
}

$success = "";
$error = "";

// Handle user deletion
if (isset($_GET['delete'])) {
    $user_id = intval($_GET['delete']);
    try {
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ? AND is_admin = 0");
        $stmt->bind_param("i", $user_id);
        if ($stmt->execute()) {
            $success = "User deleted successfully.";
        }
        $stmt->close();
    } catch (mysqli_sql_exception $e) {
        $error = "Failed to delete user.";
    }
}

// Handle make admin
if (isset($_GET['make_admin'])) {
    $user_id = intval($_GET['make_admin']);
    try {
        $stmt = $conn->prepare("UPDATE users SET is_admin = 1 WHERE id = ?");
        $stmt->bind_param("i", $user_id);
        if ($stmt->execute()) {
            $success = "User promoted to admin.";
        }
        $stmt->close();
    } catch (mysqli_sql_exception $e) {
        $error = "Failed to update user.";
    }
}

// Get all users
try {
    $stmt = $conn->prepare("SELECT id, username, email, is_admin, created_at FROM users ORDER BY created_at DESC");
    $stmt->execute();
    $result = $stmt->get_result();
    $users = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
} catch (mysqli_sql_exception $e) {
    $users = [];
    $error = "Failed to fetch users.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management - Eli Fitness Admin</title>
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
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: bold;
        }
        .badge.admin {
            background-color: #e74c3c;
            color: white;
        }
        .badge.user {
            background-color: #3498db;
            color: white;
        }
        .btn-small {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.85rem;
            margin-right: 0.5rem;
            text-decoration: none;
            display: inline-block;
            transition: background-color 0.3s;
        }
        .btn-admin {
            background-color: #f39c12;
            color: white;
        }
        .btn-admin:hover {
            background-color: #e67e22;
        }
        .btn-delete {
            background-color: #e74c3c;
            color: white;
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
            <li><a href="admin_users.php" class="active">👥 Users</a></li>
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
            <h2>User Management 👥</h2>
        </div>

        <?php if ($success): ?>
            <div class="alert success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert error"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="table-card">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Type</th>
                            <th>Joined</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($user['username']); ?></td>
                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                <td>
                                    <?php if ($user['is_admin']): ?>
                                        <span class="badge admin">Admin</span>
                                    <?php else: ?>
                                        <span class="badge user">User</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                                <td>
                                    <?php if (!$user['is_admin']): ?>
                                        <a href="admin_users.php?make_admin=<?php echo $user['id']; ?>" class="btn-small btn-admin">Make Admin</a>
                                        <a href="admin_users.php?delete=<?php echo $user['id']; ?>" class="btn-small btn-delete" onclick="return confirm('Delete this user?')">Delete</a>
                                    <?php else: ?>
                                        <span style="color: #7f8c8d;">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
