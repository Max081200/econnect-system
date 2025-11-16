<?php 
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>E-Connect | IT Department</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body.landing-body { font-family: 'Poppins', sans-serif; margin:0; padding:0; background:#f5f6fa; }
        .landing-nav { display:flex; justify-content:space-between; align-items:center; padding:15px 30px; background:#4A90E2; color:white; }
        .landing-nav .logo { font-weight:600; font-size:20px; }
        .landing-nav nav a { color:white; text-decoration:none; margin-left:20px; font-weight:500; }
        .hero { display:flex; flex-direction:column; align-items:center; justify-content:center; text-align:center; padding:100px 20px; background:#e0f0ff; }
        .hero-title { font-size:36px; color:#333; margin-bottom:15px; }
        .hero-subtitle { font-size:18px; color:#555; max-width:600px; margin-bottom:30px; }
        .hero-buttons a { text-decoration:none; padding:12px 25px; margin:0 10px; border-radius:6px; font-weight:600; }
        .btn.primary { background:#4A90E2; color:white; }
        .btn.secondary { background:#2ecc71; color:white; }
        .features { display:flex; justify-content:center; gap:20px; flex-wrap:wrap; padding:60px 20px; text-align:center; }
        .feature-card { background:white; padding:25px; border-radius:12px; box-shadow:0 4px 12px rgba(0,0,0,0.1); max-width:300px; }
        .feature-card h3 { margin-bottom:10px; color:#4A90E2; }
        .feature-card p { color:#555; font-size:14px; }
        .footer { text-align:center; padding:20px; background:#333; color:white; font-size:14px; }
    </style>
</head>
<body class="landing-body">

    <!-- Navbar -->
    <header class="landing-nav">
        <div class="logo">E-Connect IT Department</div>
        <nav>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <h1 class="hero-title">Bridge the Gap Between Students & Teachers</h1>
        <p class="hero-subtitle">E-Connect simplifies academic consultations — enabling students to book meetings and teachers to manage schedules seamlessly.</p>
        <div class="hero-buttons">
            <a href="login.php" class="btn primary">Login</a>
            <a href="register.php" class="btn secondary">Register</a>
        </div>
    </section>

    <!-- Features -->
    <section class="features">
        <div class="feature-card">
            <h3>📅 Smart Scheduling</h3>
            <p>Teachers can easily post their availability, and students can book the perfect time slot in seconds.</p>
        </div>
        <div class="feature-card">
            <h3>💬 Direct Communication</h3>
            <p>Facilitates effective interaction between students and teachers in real time.</p>
        </div>
        <div class="feature-card">
            <h3>📊 Track Your History</h3>
            <p>Review your past consultations and never lose track of important academic discussions.</p>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <p>© <?php echo date('Y'); ?> E-Connect. All rights reserved.</p>
    </footer>

</body>
</html>
