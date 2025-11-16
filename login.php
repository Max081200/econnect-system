<?php include('db.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>E-Connect Login</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
</head>
<body class="login-body">

    <div class="login-container">
        <div class="login-card">
            <h2 class="login-title">Welcome to <span>E-Connect</span></h2>
            <p class="login-subtitle">Sign in to continue your consultation journey</p>

            <form method="POST" class="login-form">
                <input type="email" name="email" placeholder="Email" required class="input-field">
                <input type="password" name="password" placeholder="Password" required class="input-field">
                <button type="submit" name="login" class="btn login-btn">Login</button>
            </form>

            <p class="login-footer">No account? <a href="register.php">Register here</a></p>
        </div>
    </div>

</body>
</html>

<?php
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = $conn->prepare("SELECT * FROM users_new WHERE email=?");
    $query->bind_param("s", $email);
    $query->execute();
    $result = $query->get_result();

    if ($result->num_rows > 0) {
        $user_new = $result->fetch_assoc();
        if (password_verify($password, $user_new['password'])) {
            $_SESSION['user_id'] = $user_new['user_id'];
            $_SESSION['role'] = $user_new['role'];
            header("Location: dashboard.php");
        } else {
            echo "<p class='error-message'>Invalid password.</p>";
        }
    } else {
        echo "<p class='error-message'>No account found.</p>";
    }
}
?>
