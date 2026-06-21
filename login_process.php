<?php
// login_process.php
// Проверяем логин и пароль, открываем сессию пользователю
require "db_connect.php";

$login = mysqli_real_escape_string($conn, $_POST['login']);
$password = $_POST['password'];

$result = mysqli_query($conn, "SELECT * FROM users WHERE login = '$login'");
$user = mysqli_fetch_assoc($result);

// password_verify сравнивает введённый пароль с хэшем, сохранённым в БД
if ($user and password_verify($password, $user['password'])) {
    $_SESSION['user_id'] = $user['id'];
    header("Location: profile.php");
    exit;
} else {
    header("Location: login.php?error=Неверный логин или пароль");
    exit;
}
?>
