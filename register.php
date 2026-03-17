<?php
// register.php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    try {
        $stmt = $conn->prepare("INSERT INTO users (username, email, password, profile_pic, bio) VALUES (?, ?, ?, 'default.jpg', 'Welcome to StrengthForge!')");
        $stmt->bind_param("sss", $username, $email, $pass);
        
        if ($stmt->execute()) {
            $_SESSION['success'] = "Account created! Login now.";
            header("Location: login.php");
            exit;
        }
        $stmt->close();
    } catch (mysqli_sql_exception $e) {
        if (strpos($e->getMessage(), 'Duplicate entry') !== false) {
            $error = "This email is already registered. Please login or use a different email.";
        } else if (strpos($e->getMessage(), 'email') !== false) {
            $error = "Email is invalid or already exists.";
        } else {
            $error = "Registration failed. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - StrengthForge</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>body { background: #121212; color: #fff; }</style>
</head>
<body class="d-flex align-items-center min-vh-100">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card bg-dark text-white">
                <div class="card-body p-5">
                    <h2 class="text-center mb-4 text-warning">Join StrengthForge</h2>
                    <?php if (isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
                    <form method="POST">
                        <div class="mb-3">
                            <input type="text" name="username" class="form-control bg-secondary text-white" placeholder="Username" required>
                        </div>
                        <div class="mb-3">
                            <input type="email" name="email" class="form-control bg-secondary text-white" placeholder="Email" required>
                        </div>
                        <div class="mb-3">
                            <input type="password" name="password" class="form-control bg-secondary text-white" placeholder="Password" required>
                        </div>
                        <button type="submit" class="btn btn-warning w-100 py-3">CREATE ACCOUNT</button>
                    </form>
                    <p class="text-center mt-3">Already have an account? <a href="login.php" class="text-warning">Login</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>