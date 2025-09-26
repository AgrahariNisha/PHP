<!DOCTYPE html>
<html>
<head>
    <title>College/Admin Login - SIWS College</title>
</head>
<body>
    <h1>College / Admin Login</h1>
    <form method="post" action="admin_login.php">
        <input type="text" name="username" placeholder="Enter Username" required><br><br>
        <input type="password" name="password" placeholder="Enter Password" required><br><br>
        <input type="submit" name="login" value="Login">
    </form>

    <?php
    if (isset($_POST['login'])) {
        $user = $_POST['username'];
        $pass = $_POST['password'];

        if ($user == "admin" && $pass == "admin123") {
            header("Location: admin_dashboard.php");
            exit();
        } else {
            echo "<p style='color:red;'>Invalid username or password</p>";
        }
    }
    ?>
</body>
</html>
