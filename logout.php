<?php
session_start();
session_unset();
session_destroy();

// Remove cookie
setcookie("username", "", time() - 3600, "/");

header("Location: admin.php");
exit;
?>
