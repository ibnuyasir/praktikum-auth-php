<?php
ob_start();
session_start();
//$session = $_SESSION["user_name"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome <?= $_SESSION["user_name"] ?? "GUEST" ?></title>
</head>
<body>
    <h1>The quick brown fox jumps over the lazy dog</h1>
    <p>Welcome to our website <?=$_SESSION["user_name"] ?? ""?>!</p>
    <table>
        <tr>
            <td>Your account name: </td>
            <td><?= (isset($_SESSION["user_name"])) ? $_SESSION["user_name"] : "<a href=page/login>You must login first</a>" ?></td>
        </tr>
        <tr>
            <td>Is loggedin: </td>
            <td><?= var_export(isset($_SESSION["user_name"]), true) ?></td>
        </tr>
    </table>
    <button>
        <a href="page/logout">Logout</a>
    </button>
    <?php if (isset($_SESSION["user_name"])): ?>
    <button>
        <a href="page/edit/?u=<?= $_SESSION["user_name"] ?>">Edit akun</a>
    </button>
    <?php else: ?>
        <button disabled>
            Edit akun
        </button>
    <?php endif;?>
</body>
</html>