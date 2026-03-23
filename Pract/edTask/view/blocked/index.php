<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Банлист</title>
</head>
<body>

<h2>Продавцы</h2>

<?php
use controller\Adm;
    $seller_id = $_GET['id']; 
    $seller = Adm::get_sellers();
    foreach($seller as $item)
{?>

<p>Продавец: <?=$item['login']?></p>
<form action="/ban_seller" method="POST">
    <input type="hidden" name="id" value="<?=$item['id']?>">
    <button>Заблокировать</button>
</form>

<?php
}
?>

<hr>

<h2>Пользователи</h2>

<?php
$seller_id = $_GET['id']; 
$seller = Adm::get_users();
foreach($seller as $item)
{?>

<p>Пользователь: <?=$item['login']?></p>

<form action="/ban_user" method="POST">
    <input type="hidden" name="id" value="<?=$item['id']?>">
    <button>Заблокировать</button>
</form>

<?php
}?>


<hr>

<form action="/">
        <button type="submit">Главная</button>
    </form>
</body>
</html>