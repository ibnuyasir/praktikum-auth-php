<?php
if ($_SERVER['REQUEST_METHOD'] === "GET") {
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

    if ($_SERVER['REQUEST_METHOD'] === "POST" && isset($_POST["login_"])) {
        $user = trim($_POST["user"] ?? "");
        $password = $_POST["password"] ?? "";

        if ($user === "" || $password === "") {
            echo "Username / password kosong";
        } else {
            $sql = select_where("tbl_user", "u_username");
            $stmt = mysqli_prepare($conn, $sql);

            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "s", $user);
                mysqli_stmt_execute($stmt);

                $res = mysqli_stmt_get_result($stmt);
                if ($res && mysqli_num_rows($res) === 1) {
                    $row = mysqli_fetch_assoc($res);
                    if (password_verify($password, $row["u_password"])) {
                        session_regenerate_id(true);
                        $_SESSION["user_name"] = $row["u_username"];
                        echo "Login berhasil. Tunggu untuk pengarahan ke halaman utama";
                        header("Refresh: 3; url=/");
                    } else {
                        echo "Password salah!";
                    }
                } else {
                    echo "Username tidak ada";
                }

                mysqli_stmt_close($stmt);
            } else {
                echo "Error: could not process login, please try again.";
            }
        }
    }
}
?>