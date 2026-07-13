<?php
session_start();
if (isset($_SESSION["user_name"])) {
    header("Location: /");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
</head>
<body>
    <h1>Register</h1>
    <form action="/page/register/register.php" method="POST">
        <label for="user">Username</label><br>
        <input type="text" id="user" name="user" value="<?php echo htmlspecialchars($_POST['user'] ?? ''); ?>" required><br>
        <label for="password">Password</label><br>
        <input type="password" id="password" name="password" required><br>
        <label for="password_confirm">Confirm password</label><br>
        <input type="password" id="password_confirm" name="password_confirm" required><br>
        <button type="submit" name="register_" value="1">Register</button>
    </form>
</body>
</html>