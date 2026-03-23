<?php session_start(); ?>

<!DOCTYPE html>
<html>
<head>
    <title>Вход</title>
</head>
<body>

<h2>Вход</h2>

<?php
if(isset($_SESSION['ms'])){
    echo $_SESSION['ms'];
    unset($_SESSION['ms']);
}
?>

<form method="POST" action="/aut">
    <input type="login" name="login" placeholder="Логин" required><br>
    <input type="password" name="pass" placeholder="Пароль" required><br>
    <button type="submit">Войти</button>
</form>

<br>


<!--<form action="/">
    <button type="submit">Главная</button>
</form>
<br>
-->


<form action="/">
    <button type="submit">Войти как гость</button>
</form>

<br>

<form action="/registr">
    <button type="submit">Регистрация</button>
</form>

</body>
</html>