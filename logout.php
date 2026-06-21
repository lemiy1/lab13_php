<?php
// logout.php
// Завершает сессию пользователя
require "db_connect.php";

session_destroy();
header("Location: login.php");
exit;
?>
