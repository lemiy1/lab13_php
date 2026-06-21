<?php
// card_form.php
// Страница 3: форма добавления / редактирования визитной карточки
require "db_connect.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// ищем визитку этого пользователя, если она уже есть
$result = mysqli_query($conn, "SELECT * FROM cards WHERE user_id = '$user_id'");
$card = mysqli_fetch_assoc($result);

// если визитки ещё нет, делаем пустой массив, чтобы поля формы не ругались
if (!$card) {
    $card = array(
        "full_name" => "",
        "position" => "",
        "company" => "",
        "phone" => "",
        "email" => "",
        "photo_url" => "",
        "description" => ""
    );
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Визитная карточка</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Визитная карточка</h1>

<form method="post" action="card_process.php">
    Имя и фамилия: <br>
    <input type="text" name="full_name" value="<?php echo $card['full_name']; ?>"><br>

    Должность: <br>
    <input type="text" name="position" value="<?php echo $card['position']; ?>"><br>

    Компания: <br>
    <input type="text" name="company" value="<?php echo $card['company']; ?>"><br>

    Телефон: <br>
    <input type="text" name="phone" value="<?php echo $card['phone']; ?>"><br>

    E-mail: <br>
    <input type="text" name="email" value="<?php echo $card['email']; ?>"><br>

    Ссылка на фото: <br>
    <input type="text" name="photo_url" value="<?php echo $card['photo_url']; ?>"><br>

    О себе: <br>
    <textarea name="description" rows="5"><?php echo $card['description']; ?></textarea><br>

    <input type="submit" value="Сохранить">
</form>

<p><a href="profile.php">Назад в профиль</a></p>

</body>
</html>
