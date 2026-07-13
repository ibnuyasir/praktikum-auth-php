<?php
if ($_SERVER['REQUEST_METHOD'] == "GET") {
    http_response_code(405);
    echo "Method not allowed";
    exit;
} else {
    session_start();

    if (isset($_SESSION["user_name"])) {
        header("Location: /");
        exit;
    }

    require __DIR__ . "/../../configs/database.php";
    require __DIR__ . "/../../configs/query.php";

    $errors = [];
    $success = false;

    if ($_SERVER['REQUEST_METHOD'] === "POST" && isset($_POST["register_"])) {
        $user = trim($_POST["user"] ?? "");
        $password = $_POST["password"] ?? "";
        $confirm = $_POST["password_confirm"] ?? "";

        if ($user === "" || $password === "") {
            $errors[] = "Username and password are required.";
        }
        if (strlen($user) < 3 || strlen($user) > 50) {
            $errors[] = "Username must be between 3 and 50 characters.";
        }
        if (!preg_match('/^[A-Za-z0-9_]+$/', $user)) {
            $errors[] = "Username may only contain letters, numbers, and underscores.";
        }
        if (strlen($password) < 8) {
            $errors[] = "Password must be at least 8 characters long.";
        }
        if (strlen($password) > 72) {
            $errors[] = "Password must be no more than 72 characters long.";
        }
        if ($password !== $confirm) {
            $errors[] = "Passwords do not match.";
        }

        if (empty($errors)) {
            $checkSql = select_where("tbl_user", "u_username");
            $checkStmt = mysqli_prepare($conn, $checkSql);

            if ($checkStmt) {
                mysqli_stmt_bind_param($checkStmt, "s", $user);
                mysqli_stmt_execute($checkStmt);
                $checkRes = mysqli_stmt_get_result($checkStmt);

                if ($checkRes && mysqli_num_rows($checkRes) > 0) {
                    $errors[] = "That username is already taken.";
                }
                mysqli_stmt_close($checkStmt);
            } else {
                $errors[] = "Could not validate username, please try again.";
            }
        }

        if (empty($errors)) {
            $hashed = password_hash($password, PASSWORD_DEFAULT);

            $insertSql = insert_user("tbl_user", "(u_username, u_password)");
            $insertStmt = mysqli_prepare($conn, $insertSql);

            if ($insertStmt) {
                mysqli_stmt_bind_param($insertStmt, "ss", $user, $hashed);

                if (mysqli_stmt_execute($insertStmt)) {
                    $success = true;
                } else {
                    $errors[] = "Registration failed, please try again.";
                }
                mysqli_stmt_close($insertStmt);
            } else {
                $errors[] = "Registration failed, please try again.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Register</title>
</head>

<body>
    <?php if ($success): ?>
        <h1>Registration successful!</h1>
        <p>You can now <a href="/page/login">log in</a>.</p>
    <?php else: ?>
        <h1>Registration failed</h1>
        <?php if (!empty($errors)): ?>
            <ul style="color: red;">
                <?php foreach ($errors as $error): ?>
                    <li><?php echo htmlspecialchars($error); ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
        <p><a href="/page/register/">Back to registration</a></p>
    <?php endif; ?>
</body>

</html>