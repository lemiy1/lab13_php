<?php
// profile.php
// Страница 4: профиль пользователя
require "db_connect.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$result = mysqli_query($conn, "SELECT * FROM users WHERE id = '$user_id'");
$user = mysqli_fetch_assoc($result);

$result2 = mysqli_query($conn, "SELECT * FROM cards WHERE user_id = '$user_id'");
$card = mysqli_fetch_assoc($result2);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Профиль</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Профиль пользователя <?php echo $user['login']; ?></h1>
<p>E-mail: <?php echo $user['email']; ?></p>

<hr>

<?php if ($card) { ?>
    <h2>Ваша визитная карточка</h2>
    <p><b><?php echo $card['full_name']; ?></b></p>
    <p><?php echo $card['position']; ?>, <?php echo $card['company']; ?></p>
    <p>Тел: <?php echo $card['phone']; ?></p>
    <p>E-mail: <?php echo $card['email']; ?></p>
    <p><?php echo $card['description']; ?></p>
    <p><a href="card_form.php">Редактировать визитку</a></p>
<?php } else { ?>
    <p>У вас ещё нет визитной карточки.</p>
    <p><a href="card_form.php">Создать визитку</a></p>
<?php } ?>

<hr>
<p>
<a href="view_card.php">Посмотреть все визитки</a> |
<a href="logout.php">Выйти</a>
</p>

</body>
</html>
