<?php
// view_card.php
// Страница 5: без id - список всех визиток, с ?id=N - одна выбранная визитка
require "db_connect.php";

if (isset($_GET['id'])) {

    $id = (int) $_GET['id'];
    $result = mysqli_query($conn, "SELECT * FROM cards WHERE id = '$id'");
    $card = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Визитка</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<?php if ($card) { ?>
    <h1><?php echo $card['full_name']; ?></h1>
    <p><?php echo $card['position']; ?>, <?php echo $card['company']; ?></p>
    <p>Тел: <?php echo $card['phone']; ?></p>
    <p>E-mail: <?php echo $card['email']; ?></p>
    <p><?php echo $card['description']; ?></p>
<?php } else { ?>
    <p>Карточка не найдена</p>
<?php } ?>

<p><a href="view_card.php">Назад к списку</a></p>

</body>
</html>
<?php

} else {

    $result = mysqli_query($conn, "SELECT * FROM cards");
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Все визитки</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Все визитные карточки</h1>

<ul>
<?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <li><a href="view_card.php?id=<?php echo $row['id']; ?>"><?php echo $row['full_name']; ?></a></li>
<?php } ?>
</ul>

<p><a href="profile.php">Назад в профиль</a></p>

</body>
</html>
<?php
}
?>
