<?php
session_start();
require 'db.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $course_name = $_POST['course_name'];
    $start_date = $_POST['start_date'];
    $payment_method = $_POST['payment_method'];

    mysqli_query($conn, "INSERT INTO request (user_id, course_name, start_date, payment_method, status)
    VALUES ('$user_id','$course_name','$start_date','$payment_method','новая')");
    header("Location: requests.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="container">
        <div class="request-menu">
            <a href="requests.php">Назад</a>
        </div>
    
        <form method="POST">
            <label for="course_name">Название курса:</label>
            <input type="text" name="course_name" id="course_name">

            <label for="start_date">Дата начала:</label>
            <input type="date" name="start_date" id="start_date">

            <label for="payment_method">Метод оплаты:</label>
            <select name="payment_method" id="payment_method">
                <option value="наличные">Наличными</option>
                <option value="безнал">Перевод по номеру телефона</option>
            </select>
            <button type="submit">Создать заявку</button>
        </form>
    </div>
</body>
</html>