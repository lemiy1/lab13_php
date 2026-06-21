<?php
// register.php
// Страница 1: форма регистрации
require "db_connect.php";
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Регистрация</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Регистрация</h1>

<?php if (isset($_GET['error'])) { ?>
    <p style="color:red;"><?php echo $_GET['error']; ?></p>
<?php } ?>

<form method="post" action="register_process.php">
    Логин: <br>
    <input type="text" name="login"><br>

    E-mail: <br>
    <input type="text" name="email"><br>

    Пароль: <br>
    <input type="password" name="password"><br>

    Повтор пароля: <br>
    <input type="password" name="password2"><br>

    <input type="submit" value="Зарегистрироваться">
</form>

<p><a href="login.php">Уже есть аккаунт? Войти</a></p>

</body>
</html>
