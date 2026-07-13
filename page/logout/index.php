<?php
session_start();
session_destroy();
session_unset();
$_SESSION["user_name"] = "";

header("Refresh: 3; url=/");
?>
<h1>You will be redirecting</h1>
<p>Please wait for a few moments....</p>