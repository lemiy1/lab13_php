<?php
// register_process.php
// Обработка формы регистрации: проверка и добавление пользователя в БД
require "db_connect.php";

$login = mysqli_real_escape_string($conn, $_POST['login']);
$email = mysqli_real_escape_string($conn, $_POST['email']);
$password = $_POST['password'];
$password2 = $_POST['password2'];

if ($login == "" or $email == "" or $password == "") {
    header("Location: register.php?error=Заполните все поля");
    exit;
}

if ($password != $password2) {
    header("Location: register.php?error=Пароли не совпадают");
    exit;
}

// проверяем, не занят ли логин
$result = mysqli_query($conn, "SELECT id FROM users WHERE login = '$login'");

if (mysqli_num_rows($result) > 0) {
    header("Location: register.php?error=Такой логин уже занят");
    exit;
}

// хэшируем пароль, чтобы не хранить его в открытом виде в базе
$password_hash = password_hash($password, PASSWORD_DEFAULT);

mysqli_query($conn, "INSERT INTO users (login, email, password) VALUES ('$login', '$email', '$password_hash')");

header("Location: login.php?success=Регистрация прошла успешно, теперь войдите");
exit;
?>
