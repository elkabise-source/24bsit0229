<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StrengthForge - Fitness & Strength Training</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <style>
        :root {
            --primary: #ff6600;
            --dark: #121212;
            --accent: #28a745;
        }
        body {
            background: linear-gradient(135deg, #121212 0%, #1a1a1a 100%);
            color: #fff;
            font-family: 'Segoe UI', sans-serif;
        }
        .navbar {
            background: rgba(18, 18, 18, 0.95) !important;
            backdrop-filter: blur(10px);
        }
        .hero {
            background: url('https://picsum.photos/id/1015/1920/1080') center/cover no-repeat;
            height: 100vh;
            position: relative;
        }
        .hero::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.85));
        }
        .hero-content {
            position: relative;
            z-index: 2;
        }
        .btn-primary {
            background: var(--primary);
            border: none;
            padding: 12px 30px;
            font-weight: 700;
            transition: all 0.3s;
        }
        .btn-primary:hover {
            transform: scale(1.05);
            background: #ff8533;
        }
        .card {
            background: #1f1f1f;
            border: 2px solid var(--primary);
            transition: transform 0.3s;
        }
        .card:hover {
            transform: translateY(-10px);
        }
        .profile-img {
            width: 180px;
            height: 180px;
            object-fit: cover;
            border: 5px solid var(--primary);
            border-radius: 50%;
        }
        .modal-content {
            background: #1f1f1f;
            border: 2px solid var(--primary);
        }
        .nav-link {
            color: #fff !important;
            font-weight: 600;
        }
        .nav-link:hover, .nav-link.active {
            color: var(--primary) !important;
        }
    </style>
</head>
<body>

<!-- ==================== LANDING PAGE (index.php) ==================== -->
<?php
// index.php - Public landing page
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">
        <a class="navbar-brand fw-bold fs-3 text-warning" href="index.php">🏋️ StrengthForge</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="#features">Features</a></li>
                <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
                <li class="nav-item"><a class="nav-link" href="admin_login.php">Admin</a></li>
                <li class="nav-item"><a class="nav-link btn btn-primary text-white ms-3 px-4" href="register.php">Join Now</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="hero d-flex align-items-center">
    <div class="container hero-content text-center">
        <h1 class="display-3 fw-bold mb-3">BUILD YOUR <span class="text-warning">STRENGTH</span></h1>
        <p class="lead mb-5">Track workouts • Log PRs • Crush goals.<br>The ultimate platform for serious lifters.</p>
        <a href="register.php" class="btn btn-primary btn-lg me-3">Start Free Training</a>
        <a href="login.php" class="btn btn-outline-light btn-lg">Login</a>
    </div>
</div>

<!-- Features section -->
<section id="features" class="py-5">
    <div class="container">
        <h2 class="text-center mb-5 display-5">Why StrengthForge?</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card p-4 text-center h-100">
                    <h3 class="text-warning">📊 Progress Tracker</h3>
                    <p>Log every lift and watch your numbers climb.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 text-center h-100">
                    <h3 class="text-warning">🏋️ Workout Library</h3>
                    <p>300+ strength exercises with form guides.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 text-center h-100">
                    <h3 class="text-warning">👤 Your Profile</h3>
                    <p>Fully editable avatar + bio right in your dashboard.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<footer class="bg-black py-4 text-center">
    <p>&copy; 2026 StrengthForge • Built for lifters, by lifters</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>