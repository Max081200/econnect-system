<?php 
include('db.php');
if (session_status() === PHP_SESSION_NONE) { session_start(); }

if (!isset($_SESSION['user_id'])) header("Location: login.php");

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

// Handle reschedule
if (isset($_POST['reschedule'])) {
    $consult_id = $_POST['consult_id'];
    $new_date = $_POST['new_date'];
    $new_time = $_POST['new_time'];
    $zoom_link = $_POST['zoom_link'];
    $mode = $_POST['mode'];

    if (!empty($new_date) && !empty($new_time) && !empty($mode)) {
        if($mode == 'Online' && empty($zoom_link)){
            echo "<script>alert('Please provide Zoom link for online consultation.');</script>";
        } else {
            $stmt = $conn->prepare(
                "UPDATE consultations_new SET status='rescheduled', resched_date=?, resched_time=?, zoom_link=?, mode=? WHERE consult_id=?"
            );
            $stmt->bind_param("ssssi", $new_date, $new_time, $zoom_link, $mode, $consult_id);
            $stmt->execute();
            echo "<script>alert('Consultation rescheduled successfully!');window.location='".$_SERVER['PHP_SELF']."';</script>";
            exit;
        }
    } else {
        echo "<script>alert('Please provide date, time, and mode.');</script>";
    }
}

// Handle accept consultation
if (isset($_GET['accept'])) {
    $id = $_GET['accept'];

    // Get consultation info
    $consult = $conn->query("SELECT resched_date, resched_time FROM consultations_new WHERE consult_id=$id")->fetch_assoc();

    // Save original schedule if empty
    if (empty($consult['resched_date']) || empty($consult['resched_time'])) {
        $original_date = date('Y-m-d'); // default to today
        $original_time = date('H:i');   // default to current time
        $conn->query("UPDATE consultations_new SET resched_date='$original_date', resched_time='$original_time' WHERE consult_id=$id");
    }

    if (isset($_GET['zoom_link']) && !empty($_GET['zoom_link'])) {
        $zoom_link = $_GET['zoom_link'];
        $mode = $_GET['mode'] ?? 'Online';

        $stmt = $conn->prepare("UPDATE consultations_new SET status='accepted', zoom_link=?, mode=? WHERE consult_id=?");
        $stmt->bind_param("ssi", $zoom_link, $mode, $id);
        $stmt->execute();

        header("Location: ".$_SERVER['PHP_SELF']);
        exit;
    } else {
        // Show accept form
        $row = $conn->query("SELECT resched_date, resched_time FROM consultations_new WHERE consult_id=$id")->fetch_assoc();
        $original_schedule = (!empty($row['resched_date']) && !empty($row['resched_time'])) 
                             ? "{$row['resched_date']} {$row['resched_time']}" 
                             : "-";

        echo "<form method='GET' style='padding:20px; border:1px solid #ddd; max-width:400px; margin:20px auto; text-align:center; border-radius:10px; box-shadow:0 4px 10px rgba(0,0,0,0.2);'>
                <h3>Accept Consultation</h3>
                <p>Original Schedule: <strong>$original_schedule</strong></p>
                <input type='hidden' name='accept' value='$id'>
                <label>Mode:</label>
                <select name='mode' required style='width:100%; padding:8px; margin:10px 0; border-radius:5px;'>
                    <option value='Online'>Online</option>
                    <option value='Face-to-Face'>Face-to-Face</option>
                </select>
                <label>Zoom Link (for Online only):</label>
                <input type='url' name='zoom_link' placeholder='https://zoom.us/...' style='width:100%; padding:8px; margin:10px 0; border-radius:5px;'>
                <button type='submit' style='padding:10px 20px; background:#4A90E2; color:#fff; border:none; border-radius:5px; margin-top:10px;'>Confirm Accept</button>
              </form>";
        exit;
    }
}

// Status filter
$status_filter = isset($_GET['status_filter']) ? $_GET['status_filter'] : '';
?>
<!DOCTYPE html>
<html>
<head>
    <title>E-Connect Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family:'Poppins', sans-serif; background:#f5f6fa; margin:0; padding:0; }
        .navbar { background:#4A90E2; padding:10px 20px; color:white; display:flex; justify-content:space-between; align-items:center; }
        .nav-links a { color:white; text-decoration:none; margin-left:10px; }
        .container { padding:20px; max-width:1200px; margin:0 auto; }
        h2.welcome-title { text-align:center; color:#333; }
        p.subtitle { text-align:center; color:#666; margin-bottom:30px; }
        .btn { padding:6px 12px; border:none; border-radius:6px; cursor:pointer; text-decoration:none; font-size:14px; }
        .btn.primary { background:#4A90E2; color:white; }
        .btn.accept { background:#2ecc71; color:white; }
        .btn.resched { background:#f39c12; color:white; }
        .btn.logout { background:#e74c3c; color:white; }
        .card-grid { display:flex; gap:20px; flex-wrap:wrap; justify-content:center; }
        .card { background:white; border:1px solid #ddd; padding:15px; border-radius:10px; text-align:center; width:180px; box-shadow:0 4px 10px rgba(0,0,0,0.05); }
        .avatar img { width:60px; height:60px; border-radius:50%; object-fit:cover; margin-bottom:10px; }
        .avatar-img { width:40px; height:40px; border-radius:50%; object-fit:cover; margin-right:10px; vertical-align:middle; }
        .section { margin-bottom:40px; }
        .history-table { width:100%; border-collapse:collapse; margin-top:15px; }
        .history-table th, .history-table td { border:1px solid #ddd; padding:10px; text-align:left; vertical-align:middle; }
        .history-table th { background:#4A90E2; color:white; }
        .filter-form { margin-bottom:15px; text-align:center; }
        .resched-popup { display:none; background:#fff; padding:20px; border-radius:10px; box-shadow:0 4px 10px rgba(0,0,0,0.3); margin:15px auto; max-width:350px; }
        .resched-popup label { font-weight:600; display:block; margin-top:8px; }
        .teacher-profile-card { background:#fff; padding:20px; max-width:400px; border-radius:15px; box-shadow:0 6px 20px rgba(0,0,0,0.15); text-align:center; margin:0 auto 30px; transition:transform 0.3s; }
        .teacher-profile-card:hover { transform:translateY(-5px); }
        .teacher-avatar { width:120px; height:120px; border-radius:50%; object-fit:cover; border:4px solid #4A90E2; margin-bottom:15px; }
        .teacher-profile-card h2 { margin:10px 0 5px 0; font-size:22px; color:#333; }
        .teacher-role { color:#4A90E2; font-weight:600; margin-bottom:10px; }
        .teacher-bio { color:#666; font-size:14px; line-height:1.4; margin-bottom:15px; }
        .consult-card { background:white; padding:15px; border-radius:10px; margin-bottom:15px; box-shadow:0 4px 10px rgba(0,0,0,0.05); display:flex; justify-content:space-between; align-items:center; }
        .consult-info h4 { margin:0 0 5px 0; font-size:16px; }
        .consult-info p { margin:0; font-size:14px; color:#555; }
        .consult-actions button, .consult-actions a { margin-left:5px; }
    </style>
</head>
<body>
<div class="navbar">
    <div class="logo">E-Connect</div>
    <div class="nav-links">
        <a href="logout.php" class="btn logout">Logout</a>
    </div>
</div>

<div class="container">
<h2 class="welcome-title">Welcome to E-Connect!</h2>
<p class="subtitle">Your digital academic consultation space</p>

<?php if($role=='student'): ?>
<!-- STUDENT VIEW -->
<div class="section">
    <h3>📚 Available Teachers</h3>
    <div class="card-grid">
    <?php
        $sql = "SELECT * FROM users_new WHERE role='teacher'";
        $result = $conn->query($sql);
        while($row=$result->fetch_assoc()){
            $avatar = $row['profile_pic'] ? "uploads/".$row['profile_pic'] : "https://api.dicebear.com/7.x/initials/svg?seed=".urlencode($row['fullname']);
            echo "<div class='card'>
                    <div class='avatar'><img src='{$avatar}'></div>
                    <h4>{$row['fullname']}</h4>
                    <p>Teacher</p>
                    <a href='request_consultation.php?teacher_id={$row['user_id']}' class='btn primary'>Request Consultation</a>
                  </div>";
        }
    ?>
    </div>
</div>

<div class="section">
<h3>🕓 Consultation History</h3>
<form method="GET" class="filter-form">
    <label>Filter by Status:</label>
    <select name="status_filter">
        <option value="">All</option>
        <option value="pending" <?=($status_filter=='pending')?'selected':''?>>Pending</option>
        <option value="accepted" <?=($status_filter=='accepted')?'selected':''?>>Accepted</option>
        <option value="rescheduled" <?=($status_filter=='rescheduled')?'selected':''?>>Rescheduled</option>
        <option value="completed" <?=($status_filter=='completed')?'selected':''?>>Completed</option>
    </select>
    <button type="submit" class="btn primary">Filter</button>
</form>

<table class="history-table">
<tr>
<th>Teacher</th>
<th>Message</th>
<th>Status</th>
<th>Scheduled</th>
<th>Mode / Zoom</th>
</tr>
<?php
$sql="SELECT c.*, u.fullname AS teacher_name, u.profile_pic FROM consultations_new c 
      JOIN users_new u ON c.teacher_id=u.user_id WHERE c.student_id=$user_id";
if($status_filter!="") $sql.=" AND c.status='$status_filter'";
$sql.=" ORDER BY c.consult_id DESC";
$result=$conn->query($sql);
while($row=$result->fetch_assoc()){
    $avatar = $row['profile_pic'] ? "uploads/".$row['profile_pic'] : "https://api.dicebear.com/7.x/initials/svg?seed=".urlencode($row['teacher_name']);
    $resched = (!empty($row['resched_date']) && !empty($row['resched_time'])) ? "{$row['resched_date']} {$row['resched_time']}" : "-";
    $mode = $row['mode'] ?? '-';
    $zoom = $row['zoom_link'] ? "<a href='{$row['zoom_link']}' target='_blank'>Join Zoom</a>" : "";
    echo "<tr>
            <td><img src='{$avatar}' class='avatar-img'>{$row['teacher_name']}</td>
            <td>{$row['message']}</td>
            <td>{$row['status']}</td>
            <td>$resched</td>
            <td>$mode $zoom</td>
          </tr>";
}
?>
</table>
</div>

<?php else: ?>
<!-- TEACHER VIEW -->
<?php
$t = $conn->query("SELECT * FROM users_new WHERE user_id=$user_id")->fetch_assoc();
$teacher_avatar = $t['profile_pic'] ? "uploads/".$t['profile_pic'] : "https://api.dicebear.com/7.x/initials/svg?seed=".urlencode($t['fullname']);
$bio = !empty($t['bio']) ? $t['bio'] : "Welcome to my consultation profile!";
?>
<div class="teacher-profile-card">
<img src="<?= $teacher_avatar ?>" class="teacher-avatar">
<h2><?= $t['fullname'] ?></h2>
<p class="teacher-role">Teacher</p>
<p class="teacher-bio"><?= $bio ?></p>
<a href="teacher_schedule.php" class="btn primary">Manage Schedule</a>
</div>

<div class="section">
<h4>📥 Pending Consultations</h4>
<?php
$sql="SELECT c.*, u.fullname, u.profile_pic FROM consultations_new c 
      JOIN users_new u ON c.student_id=u.user_id 
      WHERE c.teacher_id=$user_id AND c.status='pending'";
$result=$conn->query($sql);
while($row=$result->fetch_assoc()){
    $avatar = $row['profile_pic'] ? "uploads/".$row['profile_pic'] : "https://api.dicebear.com/7.x/initials/svg?seed=".urlencode($row['fullname']);
    $resched = (!empty($row['resched_date']) && !empty($row['resched_time'])) ? "{$row['resched_date']} {$row['resched_time']}" : "-";
    echo "<div class='consult-card'>
            <div class='consult-info'>
                <h4><img src='{$avatar}' class='avatar-img'> Student: {$row['fullname']}</h4>
                <p>{$row['message']}</p>
                <small>Scheduled: $resched</small>
            </div>
            <div class='consult-actions'>
                <a href='?accept={$row['consult_id']}' class='btn accept'>Accept</a>
                <button type='button' onclick=\"document.getElementById('reschedForm{$row['consult_id']}').style.display='block'\" class='btn resched'>Reschedule</button>
            </div>
          </div>
          <div id='reschedForm{$row['consult_id']}' class='resched-popup'>
            <form method='POST'>
                <input type='hidden' name='consult_id' value='{$row['consult_id']}'>
                <label>New Date:</label>
                <input type='date' name='new_date' required><br>
                <label>New Time:</label>
                <input type='time' name='new_time' required><br>
                <label>Mode:</label>
                <select name='mode' required>
                    <option value='Online'>Online</option>
                    <option value='Face-to-Face'>Face-to-Face</option>
                </select><br>
                <label>Zoom Link (for Online only):</label>
                <input type='url' name='zoom_link' placeholder='https://zoom.us/...'><br><br>
                <button type='submit' name='reschedule' class='btn primary'>Confirm</button>
                <button type='button' onclick=\"document.getElementById('reschedForm{$row['consult_id']}').style.display='none'\" class='btn logout'>Cancel</button>
            </form>
          </div>";
}
?>
</div>

<div class="section">
<h3>🗂 Consultation History</h3>
<form method="GET" class="filter-form">
    <label>Filter by Status:</label>
    <select name="status_filter">
        <option value="">All</option>
        <option value="pending" <?=($status_filter=='pending')?'selected':''?>>Pending</option>
        <option value="accepted" <?=($status_filter=='accepted')?'selected':''?>>Accepted</option>
        <option value="rescheduled" <?=($status_filter=='rescheduled')?'selected':''?>>Rescheduled</option>
        <option value="completed" <?=($status_filter=='completed')?'selected':''?>>Completed</option>
    </select>
    <button type="submit" class="btn primary">Filter</button>
</form>

<table class="history-table">
<tr>
<th>Student</th>
<th>Message</th>
<th>Status</th>
<th>Scheduled</th>
<th>Mode / Zoom</th>
</tr>
<?php
$sql="SELECT c.*, u.fullname AS student_name, u.profile_pic FROM consultations_new c 
      JOIN users_new u ON c.student_id=u.user_id WHERE c.teacher_id=$user_id";
if($status_filter!="") $sql.=" AND c.status='$status_filter'";
$sql.=" ORDER BY c.consult_id DESC";
$result=$conn->query($sql);
while($row=$result->fetch_assoc()){
    $avatar = $row['profile_pic'] ? "uploads/".$row['profile_pic'] : "https://api.dicebear.com/7.x/initials/svg?seed=".urlencode($row['student_name']);
    $resched = (!empty($row['resched_date']) && !empty($row['resched_time'])) ? "{$row['resched_date']} {$row['resched_time']}" : "-";
    $mode = $row['mode'] ?? '-';
    $zoom = $row['zoom_link'] ? "<a href='{$row['zoom_link']}' target='_blank'>Join Zoom</a>" : "";
    echo "<tr>
            <td><img src='{$avatar}' class='avatar-img'> {$row['student_name']}</td>
            <td>{$row['message']}</td>
            <td>{$row['status']}</td>
            <td>$resched</td>
            <td>$mode $zoom</td>
          </tr>";
}
?>
</table>
</div>
<?php endif; ?>

</div>
</body>
</html>
