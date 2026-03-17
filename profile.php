<?php
// profile.php - User profile display and edit page
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$success_msg = "";
$error_msg = "";

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bio = trim($_POST['bio']);

    // Get current profile pic
    $stmt = $conn->prepare("SELECT profile_pic FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($current_pic);
    $stmt->fetch();
    $stmt->close();

    $new_pic = $current_pic;

    // Handle profile picture upload
    if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png'];
        $filename = $_FILES['profile_pic']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        if (in_array($ext, $allowed) && $_FILES['profile_pic']['size'] < 5000000) {
            $new_name = uniqid('pf_') . '.' . $ext;
            $target = "uploads/" . $new_name;

            if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], $target)) {
                // Delete old pic if not default
                if ($current_pic !== 'default.jpg' && file_exists("uploads/" . $current_pic)) {
                    unlink("uploads/" . $current_pic);
                }
                $new_pic = $new_name;
            }
        } else {
            $error_msg = "File must be JPG, JPEG, or PNG and under 5MB.";
        }
    }

    // Update database
    if (empty($error_msg)) {
        $stmt = $conn->prepare("UPDATE users SET bio = ?, profile_pic = ? WHERE id = ?");
        $stmt->bind_param("ssi", $bio, $new_pic, $user_id);
        if ($stmt->execute()) {
            $success_msg = "Profile updated successfully!";
        }
        $stmt->close();
    }
}

// Get user info
$stmt = $conn->prepare("SELECT username, email, profile_pic, bio FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($username, $email, $profile_pic, $bio);
$stmt->fetch();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - Eli Fitness</title>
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
            max-width: 800px;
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
        .profile-card {
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .profile-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        .profile-pic {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #e74c3c;
            margin-bottom: 1rem;
        }
        .profile-header h2 {
            color: #2c3e50;
            margin-bottom: 0.5rem;
        }
        .profile-header p {
            color: #7f8c8d;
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
        .form-group .file-input-label {
            display: inline-block;
            padding: 0.75rem 1rem;
            background-color: #3498db;
            color: white;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .form-group .file-input-label:hover {
            background-color: #2980b9;
        }
        .form-group input[type="file"] {
            display: none;
        }
        .form-group .file-name {
            display: block;
            margin-top: 0.5rem;
            color: #7f8c8d;
            font-size: 0.9rem;
        }
        .btn {
            display: inline-block;
            padding: 0.75rem 2rem;
            background-color: #e74c3c;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s;
            font-weight: bold;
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
            margin-top: 2rem;
        }
        .info-section {
            background-color: #ecf0f1;
            padding: 1rem;
            border-radius: 4px;
            margin-bottom: 1.5rem;
        }
        .info-section p {
            color: #2c3e50;
            margin: 0.5rem 0;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <h1>🏋️ Eli Fitness</h1>
        <ul class="nav-links">
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="profile.php" class="active">Profile</a></li>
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

        <div class="profile-card">
            <div class="profile-header">
                <?php if ($profile_pic): ?>
                    <img src="uploads/<?php echo htmlspecialchars($profile_pic); ?>" alt="Profile" class="profile-pic">
                <?php else: ?>
                    <img src="uploads/default.jpg" alt="Profile" class="profile-pic">
                <?php endif; ?>
                <h2><?php echo htmlspecialchars($username); ?></h2>
                <p><?php echo htmlspecialchars($email); ?></p>
            </div>

            <div class="info-section">
                <p><strong>Username:</strong> <?php echo htmlspecialchars($username); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>
                <p><strong>Bio:</strong> <?php echo htmlspecialchars($bio); ?></p>
            </div>

            <h3 style="color: #2c3e50; margin-bottom: 1rem;">Edit Profile</h3>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="profile_pic">Profile Picture</label>
                    <label for="profile_pic" class="file-input-label">Choose Image</label>
                    <input type="file" id="profile_pic" name="profile_pic" accept="image/jpeg,image/png,image/jpg">
                    <span class="file-name" id="file-name">No file chosen</span>
                </div>

                <div class="form-group">
                    <label for="bio">Bio</label>
                    <textarea id="bio" name="bio" placeholder="Tell us about your fitness journey..."><?php echo htmlspecialchars($bio); ?></textarea>
                </div>

                <div class="button-group">
                    <button type="submit" class="btn">Update Profile</button>
                    <a href="dashboard.php" class="btn btn-secondary" style="text-decoration: none;">Back to Dashboard</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('profile_pic').addEventListener('change', function(e) {
            const fileName = e.target.files[0]?.name || 'No file chosen';
            document.getElementById('file-name').textContent = fileName;
        });
    </script>
</body>
</html>
