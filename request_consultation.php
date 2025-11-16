<?php
include('db.php');
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') header("Location: login.php");

$student_id = $_SESSION['user_id'];
$teacher_id = $_GET['teacher_id'];

if (isset($_POST['request'])) {
    $schedule_id = $_POST['schedule_id'];
    $message = $_POST['message'];
    $stmt = $conn->prepare("INSERT INTO consultations_new (student_id, teacher_id, schedule_id, message) VALUES (?,?,?,?)");
    $stmt->bind_param("iiis", $student_id, $teacher_id, $schedule_id, $message);
    $stmt->execute();
    $conn->query("UPDATE schedules_new SET status='booked' WHERE schedule_id=$schedule_id");
    echo "<p class='success-message'>Consultation requested successfully!</p>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Request Consultation</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
</head>
<body class="request-body">

    <div class="navbar">
        <div class="logo">E-Connect</div>
        <div class="nav-links">
            <a href="dashboard.php" class="btn logout">Back</a>
        </div>
    </div>

    <div class="request-container">
        <div class="request-card">
            <h2 class="request-title">📅 Request Consultation</h2>
            <p class="request-subtitle">Choose your teacher's available schedule and send a request</p>

            <form method="POST" class="request-form">
                <label for="schedule_id">Select Available Schedule:</label>
                <select name="schedule_id" id="schedule_id" required class="input-field">
                    <?php
                    $sql = "SELECT * FROM schedules_new WHERE teacher_id=$teacher_id AND status='available'";
                    $result = $conn->query($sql);
                    while ($row = $result->fetch_assoc()) {
                        echo "<option value='{$row['schedule_id']}'>{$row['available_date']} - {$row['available_time']}</option>";
                    }
                    ?>
                </select>

                <label for="message">Subject/Course & year/ Purpose</label>
                <textarea name="message" id="message" placeholder="Write your message here..." required class="textarea-field"></textarea>

                <button type="submit" name="request" class="btn primary full-btn">Send Request</button>
            </form>
        </div>
    </div>

</body>
</html>
