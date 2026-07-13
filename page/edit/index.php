<?php
session_start();
if (!isset($_SESSION["user_name"])) {
    header("Location: /");
    exit();
}
require __DIR__ . "/../../configs/database.php";

$sql = "SELECT u_username, u_password FROM tbl_user WHERE u_username = ?";
$stmt = mysqli_prepare($conn, $sql);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "s", $_SESSION["user_name"]);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
} else {
    die("Gagal menyiapkan query database.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit <?= htmlspecialchars($_SESSION["user_name"]) ?> account</title>
</head>
<body>
    <h1>Edit akun</h1>
    <form action="/page/edit/edit.php" method="post">
        <label for="user">Username</label><br>
        <input type="text" id="user" name="user" value="<?= htmlspecialchars($row["u_username"] ?? '') ?>">
        <br><br>
        <label for="password">Password Baru</label><br>
        <input type="password" id="password" name="password" placeholder="Masukkan password baru">
        <br><br>
        <button type="submit" name="edit_" value="1">Simpan Perubahan</button>
    </form>
</body>
</html>
