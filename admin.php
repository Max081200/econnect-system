<?php
include('db.php');
if (session_status() === PHP_SESSION_NONE) { session_start(); }

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

// Handle Add User
if (isset($_POST['add_user'])) {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];
    $subject_code = $_POST['subject_code'] ?? null;

    $stmt = $conn->prepare("INSERT INTO users (fullname, email, password, role, subject_code) VALUES (?,?,?,?,?)");
    $stmt->bind_param("sssss", $fullname, $email, $password, $role, $subject_code);
    $stmt->execute();

    echo "<p class='success-message'>User added successfully!</p>";
}

// Statistics
$total_students = $conn->query("SELECT COUNT(*) as total FROM users WHERE role='student'")->fetch_assoc()['total'];
$total_teachers = $conn->query("SELECT COUNT(*) as total FROM users WHERE role='teacher'")->fetch_assoc()['total'];

$pending_consults = $conn->query("SELECT COUNT(*) as total FROM consultations WHERE status='pending'")->fetch_assoc()['total'];
$accepted_consults = $conn->query("SELECT COUNT(*) as total FROM consultations WHERE status='accepted'")->fetch_assoc()['total'];
$completed_consults = $conn->query("SELECT COUNT(*) as total FROM consultations WHERE status='completed'")->fetch_assoc()['total'];
$total_consults = $pending_consults + $accepted_consults + $completed_consults;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
body { font-family:'Poppins', sans-serif; margin:0; background:#f5f6fa; }
.navbar { background:#4A90E2; padding:10px 20px; color:white; display:flex; justify-content:space-between; align-items:center; }
.nav-links a { color:white; text-decoration:none; margin-left:10px; }
.container { padding:20px; max-width:1200px; margin:0 auto; }
h2 { text-align:center; color:#333; }
.stats { display:flex; justify-content:space-around; margin:20px 0; flex-wrap:wrap; }
.stat-card { background:#fff; padding:20px; border-radius:10px; width:200px; text-align:center; box-shadow:0 4px 10px rgba(0,0,0,0.05); margin:10px; }
.stat-card h3 { margin:10px 0; color:#4A90E2; }
.form-card { background:#fff; padding:20px; border-radius:10px; max-width:500px; margin:20px auto; box-shadow:0 4px 10px rgba(0,0,0,0.05); }
.form-card input, .form-card select { width:100%; padding:10px; margin:10px 0; border-radius:5px; border:1px solid #ddd; }
.btn { padding:10px 15px; border:none; border-radius:5px; cursor:pointer; background:#4A90E2; color:white; font-weight:600; }
.success-message { text-align:center; color:green; font-weight:600; }
.charts { display:flex; justify-content:space-around; flex-wrap:wrap; margin-top:30px; }
.chart-card { background:#fff; padding:20px; border-radius:10px; margin:10px; width:400px; box-shadow:0 4px 10px rgba(0,0,0,0.05); text-align:center; }
</style>
</head>
<body>
<div class="navbar">
    <div class="logo">E-Connect Admin</div>
    <div class="nav-links">
        <a href="logout.php" class="btn">Logout</a>
    </div>
</div>

<div class="container">
<h2>Admin Dashboard</h2>

<div class="stats">
    <div class="stat-card">
        <h3>Total Students</h3>
        <p><?= $total_students ?></p>
    </div>
    <div class="stat-card">
        <h3>Total Teachers</h3>
        <p><?= $total_teachers ?></p>
    </div>
    <div class="stat-card">
        <h3>Total Consultations</h3>
        <p><?= $total_consults ?></p>
    </div>
</div>

<div class="charts">
    <div class="chart-card">
        <h3>Students vs Teachers</h3>
        <canvas id="userChart"></canvas>
    </div>
    <div class="chart-card">
        <h3>Consultation Status</h3>
        <canvas id="statusChart"></canvas>
    </div>
</div>

<div class="form-card">
<h3>Add Student / Teacher</h3>
<form method="POST">
    <input type="text" name="fullname" placeholder="Full Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <select name="role" required>
        <option value="">Select Role</option>
        <option value="student">Student</option>
        <option value="teacher">Teacher</option>
    </select>
    <input type="text" name="subject_code" placeholder="Subject Code (for teacher)">
    <button type="submit" name="add_user" class="btn">Add User</button>
</form>
</div>
</div>

<script>
// Students vs Teachers Pie
const ctx1 = document.getElementById('userChart').getContext('2d');
const userChart = new Chart(ctx1, {
    type: 'pie',
    data: {
        labels: ['Students', 'Teachers'],
        datasets: [{
            label: 'Users',
            data: [<?= $total_students ?>, <?= $total_teachers ?>],
            backgroundColor: ['#4A90E2', '#f39c12'],
            borderWidth: 1
        }]
    }
});

// Consultation Status Pie
const ctx2 = document.getElementById('statusChart').getContext('2d');
const statusChart = new Chart(ctx2, {
    type: 'pie',
    data: {
        labels: ['Pending', 'Accepted', 'Completed'],
        datasets: [{
            label: 'Consultations',
            data: [<?= $pending_consults ?>, <?= $accepted_consults ?>, <?= $completed_consults ?>],
            backgroundColor: ['#f39c12', '#2ecc71', '#3498db'],
            borderWidth: 1
        }]
    }
});
</script>

</body>
</html>
