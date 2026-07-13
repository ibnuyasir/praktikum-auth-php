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
    <title>Login</title>
</head>
<body>
    <h1>Login to our website</h1>
    <form action="/page/login/login.php" method="post">
        <label for="user">Username</label><br>
        <input type="text" id="user" name="user" value="<?php echo htmlspecialchars($_POST['user'] ?? ''); ?>" required><br>
        <label for="password">Password</label><br>
        <input type="password" id="password" name="password" required><br>
        <button type="submit" name="login_" value="1">Login</button>
    </form>
</body>
</html>