<?php
session_start();

session_unset();
session_destroy();

session_start();
$_SESSION['success'] = "logout";

header("Location: index.php");
exit();
?>