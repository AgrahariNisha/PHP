<!DOCTYPE html>
<html>
<head>
    <title>Contact - SIWS College</title>
</head>
<body>
    <h1>Contact Us</h1>
    <nav>
        <a href="index.php">Home</a> |
        <a href="programs.php">Programs</a> |
        <a href="about.php">About</a> |
        <a href="contact.php">Contact</a> |
        <a href="student_login.php">Student Login</a> |
        <a href="admin_login.php">College Login</a>
    </nav>
    <hr>

    <form method="get" action="contact.php">
        <input type="text" name="name" placeholder="Your Name" required><br><br>
        <input type="email" name="email" placeholder="Your Email" required><br><br>
        <textarea name="message" placeholder="Your Message" required></textarea><br><br>
        <input type="submit" value="Send">
    </form>

    <?php
    if (isset($_GET['name'])) {
        echo "<h3>Thank you, " . htmlspecialchars($_GET['name']) . "! Your message has been received.</h3>";
    }
    ?>
</body>
</html>
