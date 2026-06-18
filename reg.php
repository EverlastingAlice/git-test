<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = $_POST['login'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];

    if ($password !== $password_confirm) {
        echo "Пароли не совпадают";
    } else {
        $check = mysqli_query($conn, "SELECT id FROM users WHERE email = '$email'");

        if (mysqli_num_rows($check) > 0) {
            echo "Почта уже занята";
        } else {
            mysqli_query($conn, "INSERT INTO users (login, password, email)
            VALUES ('$login','$password','$email')");
            header('Location: login.php');
            exit;
        }
    }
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
    <form method="post">
        <h2>Регистрация</h2>

        <label for="login">Логин</label>
        <input type="text" name="login" id="login">

        <label for="email">Почта</label>
        <input type="email" name="email" id="email">

        <label for="password">Пароль</label>
        <input type="password" name="password" id="password">

        <label for="password_confirm">Подтверждение пароля</label>
        <input type="password" name="password_confirm" id="password_confirm">

        <button type="submit">Зарегистрироваться</button>
        <p>Уже есть аккаунт? <a href="login.php">Войти</a></p>
    </form>
</body>
</html>