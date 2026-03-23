<?php session_start(); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация</title>
</head>
<body>

<h1>Регистрация</h1>

<?php
if(isset($_SESSION["ms"])){
    echo $_SESSION["ms"];
    unset($_SESSION["ms"]);
}
?>

<form action="/reg" method="POST">
    <input type="text" name="login" placeholder="Логин" required><br>
    <input type="email" name="email" placeholder="Email" required><br>
    <input type="password" name="passwor" placeholder="Пароль" required><br>
    <button type="submit">Зарегистрироваться</button>
</form>

<br>

<form action="/auntification">
    <button type="submit">На страницу входа</button>
</form>

</body>
</html>