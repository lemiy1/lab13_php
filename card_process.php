<?php
// card_process.php
// Сохраняет визитную карточку: создаёт новую запись или обновляет старую
require "db_connect.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
$position = mysqli_real_escape_string($conn, $_POST['position']);
$company = mysqli_real_escape_string($conn, $_POST['company']);
$phone = mysqli_real_escape_string($conn, $_POST['phone']);
$email = mysqli_real_escape_string($conn, $_POST['email']);
$photo_url = mysqli_real_escape_string($conn, $_POST['photo_url']);
$description = mysqli_real_escape_string($conn, $_POST['description']);

// проверяем, есть ли уже визитка у этого пользователя
$result = mysqli_query($conn, "SELECT id FROM cards WHERE user_id = '$user_id'");

if (mysqli_num_rows($result) > 0) {
    // визитка уже есть - обновляем её
    $sql = "UPDATE cards SET 
        full_name = '$full_name',
        position = '$position',
        company = '$company',
        phone = '$phone',
        email = '$email',
        photo_url = '$photo_url',
        description = '$description'
        WHERE user_id = '$user_id'";
} else {
    // визитки ещё нет - создаём новую
    $sql = "INSERT INTO cards (user_id, full_name, position, company, phone, email, photo_url, description)
        VALUES ('$user_id', '$full_name', '$position', '$company', '$phone', '$email', '$photo_url', '$description')";
}

mysqli_query($conn, $sql);

header("Location: profile.php");
exit;
?>
