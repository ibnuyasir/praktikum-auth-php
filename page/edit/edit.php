<?php
if ($_SERVER['REQUEST_METHOD'] !== "PUT" && $_SERVER['REQUEST_METHOD'] !== "POST") {
    http_response_code(405);
    echo "Method not allowed";
    exit;
}
session_start();
if (!isset($_SESSION["user_name"])) {
    http_response_code(401);
    header("Content-Type: application/json");
    echo json_encode(["success" => false, "errors" => ["Unauthorized"]]);
    exit;
}
if (isset($_SESSION["user_name"])) {
    header("Location: /");
    exit;
}

require __DIR__ . "/../../configs/database.php";

parse_str(file_get_contents("php://input"), $data);

$currentUser = $_SESSION["user_name"];
$user        = trim($data["user"] ?? "");
$password    = $data["password"] ?? "";

$errors = [];

if ($user === "") {
    $errors[] = "Username tidak boleh kosong.";
}
if (strlen($user) < 3 || strlen($user) > 50) {
    $errors[] = "Username harus antara 3 dan 50 karakter.";
}
if (!preg_match('/^[A-Za-z0-9_]+$/', $user)) {
    $errors[] = "Username hanya boleh berisi huruf, angka, dan garis bawah.";
}
if ($password !== "" && strlen($password) < 8) {
    $errors[] = "Password baru minimal 8 karakter.";
}
if ($password !== "" && strlen($password) > 72) {
    $errors[] = "Password baru maksimal 72 karakter.";
}
if (empty($errors) && $user !== $currentUser) {
    $checkSql  = "SELECT u_username FROM tbl_user WHERE u_username = ?";
    $checkStmt = mysqli_prepare($conn, $checkSql);

    if ($checkStmt) {
        mysqli_stmt_bind_param($checkStmt, "s", $user);
        mysqli_stmt_execute($checkStmt);
        $checkRes = mysqli_stmt_get_result($checkStmt);

        if ($checkRes && mysqli_num_rows($checkRes) > 0) {
            $errors[] = "Username sudah digunakan.";
        }
        mysqli_stmt_close($checkStmt);
    } else {
        $errors[] = "Gagal memvalidasi username, silakan coba lagi.";
    }
}

if (!empty($errors)) {
    http_response_code(422);
    header("Content-Type: application/json");
    echo json_encode(["success" => false, "errors" => $errors]);
    exit;
}

if ($password !== "") {
    $hashed    = password_hash($password, PASSWORD_DEFAULT);
    $updateSql = "UPDATE tbl_user SET u_username = ?, u_password = ? WHERE u_username = ?";
    $updateStmt = mysqli_prepare($conn, $updateSql);
    if ($updateStmt) {
        mysqli_stmt_bind_param($updateStmt, "sss", $user, $hashed, $currentUser);
    }
} else {
    $updateSql  = "UPDATE tbl_user SET u_username = ? WHERE u_username = ?";
    $updateStmt = mysqli_prepare($conn, $updateSql);
    if ($updateStmt) {
        mysqli_stmt_bind_param($updateStmt, "ss", $user, $currentUser);
    }
}

header("Content-Type: application/json");

if ($updateStmt) {
    if (mysqli_stmt_execute($updateStmt)) {
        $_SESSION["user_name"] = $user; // keep session in sync with the new username
        http_response_code(200);
        echo json_encode(["success" => true]);
        header("Location: /");
    } else {
        http_response_code(500);
        echo json_encode(["success" => false, "errors" => ["Gagal menyimpan perubahan, silakan coba lagi."]]);
    }
    mysqli_stmt_close($updateStmt);
} else {
    http_response_code(500);
    echo json_encode(["success" => false, "errors" => ["Gagal menyimpan perubahan, silakan coba lagi."]]);
}
?>