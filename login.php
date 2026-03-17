<?php
// login.php
include 'config.php'; // This starts the session

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $pass = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $hashed);
        $stmt->fetch();
        if (password_verify($pass, $hashed)) {
            $_SESSION['user_id'] = $id;
            header("Location: dashboard.php");
            exit;
        }
    }
    $error = "Invalid email or password.";
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - StrengthForge</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>body { background: #121212; color: #fff; }</style>
</head>
<body class="d-flex align-items-center min-vh-100">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card bg-dark text-white">
                <div class="card-body p-5">
                    <h2 class="text-center mb-4 text-warning">Welcome Back</h2>
                    <?php if (isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
                    <?php if (isset($_SESSION['success'])) { echo "<div class='alert alert-success'>".$_SESSION['success']."</div>"; unset($_SESSION['success']); } ?>
                    <form method="POST">
                        <div class="mb-3">
                            <input type="email" name="email" class="form-control bg-secondary text-white" placeholder="Email" required>
                        </div>
                        <div class="mb-3">
                            <input type="password" name="password" class="form-control bg-secondary text-white" placeholder="Password" required>
                        </div>
                        <button type="submit" class="btn btn-warning w-100 py-3">LOGIN</button>
                    </form>
                    <p class="text-center mt-3">New here? <a href="register.php" class="text-warning">Create account</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>