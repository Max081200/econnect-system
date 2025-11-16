<?php
include('db.php');
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'teacher') header("Location: login.php");

$teacher_id = $_SESSION['user_id'];

if (isset($_POST['add'])) {
    $date = $_POST['available_date'];
    $time = $_POST['available_time'];
    $stmt = $conn->prepare("INSERT INTO schedules_new (teacher_id, available_date, available_time) VALUES (?,?,?)");
    $stmt->bind_param("iss", $teacher_id, $date, $time);
    $stmt->execute();
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM schedules_new WHERE schedule_id=$id AND teacher_id=$teacher_id");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Schedule | E-Connect</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
</head>
<body class="schedule-body">

    <div class="navbar">
        <div class="logo">E-Connect</div>
        <div class="nav-links">
            <a href="dashboard.php" class="btn logout">Back to Dashboard</a>
        </div>
    </div>

    <div class="schedule-container">
        <div class="schedule-card">
            <h2 class="schedule-title">📅 Manage Your Schedule</h2>
            <p class="schedule-subtitle">Add your available dates and times for student consultations</p>

            <form method="POST" class="schedule-form">
                <div class="form-row">
                    <label>Date:</label>
                    <input type="date" name="available_date" required class="input-field">
                </div>

                <div class="form-row">
                    <label>Time:</label>
                    <input type="time" name="available_time" required class="input-field">
                </div>

                <button type="submit" name="add" class="btn primary full-btn">Add Schedule</button>
            </form>
        </div>

        <div class="schedule-list">
            <h3 class="list-title">🗓 Current Schedule</h3>
            <table class="styled-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT * FROM schedules_new WHERE teacher_id=$teacher_id";
                    $result = $conn->query($sql);
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>
                                    <td>{$row['available_date']}</td>
                                    <td>{$row['available_time']}</td>
                                    <td><span class='status {$row['status']}'>{$row['status']}</span></td>
                                    <td><a href='teacher_schedule.php?delete={$row['schedule_id']}' class='btn danger small-btn'>Delete</a></td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4' class='empty-row'>No schedules added yet.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>
