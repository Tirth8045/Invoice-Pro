<?php
session_save_path(__DIR__ . '/sessions');
session_start();
session_destroy();
setcookie("remember_email", "", time() - 3600, "/");
header("Location: index.html");
exit();
?>