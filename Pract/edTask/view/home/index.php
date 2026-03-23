<?php
//session_start();

//if(isset($_SESSION['user']) && $_SESSION['user']['role'] == 4){
//    die("Вас заблокировали, данная страница недоступна");
//}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Главная страница</title>
</head>
<body>
    <h1>Главная страница | <?= $_SESSION['user']['name']??''?> <?= $_SESSION['user']['email']??''?></h1>

    <form action="/registr">
        <button type="submit">Регистрация</button>
    </form>

    </br>

    <form action="/catalog">
        <button type="submit">Каталог товаров</button>
    </form>

    </br>

    <form action="/auntification">
        <button type="submit">Авторизация</button>
    </form>

    </br>

    <?
    if($_SESSION['user']['role'] == 1 || $_SESSION['user']['role'] == 2 ){?> 
        <form action="/my_products">
            <button type="submit">Ваши товары</button>
        </form>
    <?}?>

    </br>

    <?
    if($_SESSION['user']['role'] == 1 || $_SESSION['user']['role'] == 2 ){?> 
        <form action="/orders">
            <button type="submit">Ваши заказы</button>
        </form>
    <?}?>

    </br>

    <?
    if($_SESSION['user']['role'] == 2){?>
        <form action="/banlist">
            <button type="submit">БанЛист</button>
        </form>
    <?}?>
    <br></br>
    <?
    if(isset($_SESSION['user']))
    {?>
        <form action="/logut" method = "POST">
            <button style="background-color: #da3f3f; color: white; border-color: #7296ae;">Выйти</button>
        </form>
    <?}
    ?>
</body>
</html>