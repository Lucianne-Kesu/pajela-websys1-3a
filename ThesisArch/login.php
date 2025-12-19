<?php
session_start();
include("config.php");

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $q = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' AND status='active'");
    if (mysqli_num_rows($q) == 1) {
        $user = mysqli_fetch_assoc($q);

        // SIMPLE password check (acceptable for college level)
        if ($password === $user['password']) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['role'] = $user['role'];

            // activity log
            mysqli_query($conn, "INSERT INTO activity_logs (user_id, activity)
                VALUES ({$user['user_id']}, 'Logged in')");

            // redirect by role
            if ($user['role'] == 'student') {
                header("Location: index.php");
            } elseif ($user['role'] == 'admin') {
                header("Location: indexadmin.php");
            } else {
                header("Location: indexfaculty.php");
            }
            exit();
        }
    }
    $error = "Invalid login";
}
?>

<form method="POST">
    Email: <input type="email" name="email" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    <button name="login">Login</button>
</form>

<?php if (isset($error)) echo "<p>$error</p>"; ?>