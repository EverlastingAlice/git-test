<?php
session_start();
require 'db.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Обработка отзыва
if(isset($_POST['submit_review'])) {
    $request_id = $_POST['request_id'];
    $review = $_POST['review'];
    mysqli_query($conn, "UPDATE request SET review='$review' WHERE id='$request_id'");
}

// Получение заявок
$requests = mysqli_query($conn, "SELECT * FROM request WHERE user_id='$user_id' ORDER BY id DESC");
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
        <a href="create_request.php">Создать заявку</a>
        <a href="logout.php">Выйти из профиля</a>
        </div>
    
        <div class="item">
            <?php if(mysqli_num_rows($requests)): ?>
                <?php while($req = mysqli_fetch_assoc($requests)): ?>
                <h3>Заявка №<?php echo $req['id'] ?></h3>
                <p><b>Курс:</b> <?php echo $req['course_name'] ?></p>
                <p><b>Дата начала:</b> <?php echo $req['start_date'] ?></p>
                <p><b>Способ оплаты:</b> <?php echo $req['payment_method'] ?></p>
                <p><b>Статус:</b> <?php echo $req['status'] ?></p>
                <?php endwhile; ?>
            <?php else: ?>
                <p>У вас пока нет заявок</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>