<?php
// login.php
// Страница 2: форма авторизации
require "db_connect.php";
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Вход</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Вход</h1>

<?php if (isset($_GET['error'])) { ?>
    <p style="color:red;"><?php echo $_GET['error']; ?></p>
<?php } ?>
<?php if (isset($_GET['success'])) { ?>
    <p style="color:green;"><?php echo $_GET['success']; ?></p>
<?php } ?>

<form method="post" action="login_process.php">
    Логин: <br>
    <input type="text" name="login"><br>

    Пароль: <br>
    <input type="password" name="password"><br>

    <input type="submit" value="Войти">
</form>

<p><a href="register.php">Нет аккаунта? Зарегистрироваться</a></p>

</body>
</html>
