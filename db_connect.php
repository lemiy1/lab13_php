<?php
// db_connect.php
// Подключаемся к базе данных

$conn = mysqli_connect("localhost", "root", "", "visitka_db");

if (!$conn) {
    die("Не удалось подключиться к базе данных: " . mysqli_connect_error());
}

mysqli_query($conn, "SET NAMES 'utf8'");

session_start();
?>
