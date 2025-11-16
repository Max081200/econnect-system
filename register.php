<?php
include('db.php');

if (isset($_POST['register'])) {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $role = $_POST['role'];

    // Student-only fields
    $subject_code = ($role === 'student') ? $_POST['subject_code'] : NULL;
    $course = ($role === 'student') ? $_POST['course'] : NULL;

    // Handle profile picture upload
    $profile_pic = NULL;
    if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] == 0) {
        $uploadDir = 'uploads/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        $filename = time() . '_' . basename($_FILES['profile_pic']['name']);
        $targetFile = $uploadDir . $filename;
        if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], $targetFile)) {
            $profile_pic = $filename;
        }
    }

    // Insert into database
    $stmt = $conn->prepare("INSERT INTO users_new (fullname, email, password, role, subject_code, course, profile_pic) VALUES (?,?,?,?,?,?,?)");
    $stmt->bind_param("sssssss", $fullname, $email, $password, $role, $subject_code, $course, $profile_pic);

    if ($stmt->execute()) {
        echo "<p style='color:green;'>Registration successful!</p>";
    } else {
        echo "<p style='color:red;'>Error: " . $conn->error . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register | E-Connect</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <script>
        function toggleStudentFields() {
            var role = document.getElementById('role').value;
            var studentFields = document.getElementById('studentFields');

            var subjectCode = document.querySelector("input[name='subject_code']");
            var course = document.querySelector("input[name='course']");

            if (role === 'student') {
                studentFields.style.display = 'block';
                subjectCode.required = true;
                course.required = true;
            } else {
                studentFields.style.display = 'none';
                subjectCode.required = false;
                course.required = false;
            }
        }

        // Run once on page load
        window.onload = toggleStudentFields;
    </script>

</head>
<body class="auth-body">

<div class="auth-container">
    <div class="auth-card">
        <h2 class="auth-title">Create an Account</h2>
        <p class="auth-subtitle">Join E-Connect and start scheduling your consultations</p>

        <form method="POST" enctype="multipart/form-data" class="auth-form">

            <input type="text" name="fullname" class="input-field" placeholder="Full Name" required>
            <input type="email" name="email" class="input-field" placeholder="Email" required>
            <input type="password" name="password" class="input-field" placeholder="Password" required>

            <select name="role" id="role" class="input-field" onchange="toggleStudentFields()" required>
                <option value="student">Student</option>
                <option value="teacher">Teacher</option>
            </select>

            <!-- Student-only fields -->
            <div id="studentFields" style="display:none;">
                <input type="text" name="subject_code" class="input-field" placeholder="Subject Code">
                <input type="text" name="course" class="input-field" placeholder="Course">
            </div>

            <!-- Profile picture for all roles -->
            <div>
                <label>Upload Profile Picture:</label>
                <input type="file" name="profile_pic" accept="image/*">
            </div>

            <button type="submit" name="register" class="btn primary full-btn">Register</button>
        </form>

        <p class="auth-footer">Already have an account?
            <a href="login.php" class="link">Login here</a>
        </p>
    </div>
</div>

</body>
</html>
