<?php
session_start();

if (isset($_SESSION['user']) && $_SESSION['user']['role'] == 5) {
    die("Вас заблокировали, данная страница недоступна");
}

use controller\tovar;

$seller_products = tovar::seller_product_filtr();
$classes = tovar::filtr();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Мои Товары</title>
</head>
<body>

<h1>Товары <?= $_SESSION['user']['email'] ?></h1>
<a href="/">На главную</a>

<form action="/add_product" method="POST">
    <input type="text" name="name" placeholder="Имя">
    <input type="number" name="manufacturer_id" placeholder="Производитель">
    <input type="number" name="price" placeholder="Цена">

    <input type="hidden" name="name_user" value="<?= $_SESSION['user']['email'] ?>">

    <textarea name="description" placeholder="Описание"></textarea>

    <select name="class">
        <?php foreach ($classes as $item) { ?>
            <option value="<?= $item['id'] ?>">
                <?= $item['name'] ?>
            </option>
        <?php } ?>
    </select>

    <button type="submit">Добавить</button>
</form>

<hr>

<?php foreach ($seller_products as $item) { ?>

    <p><b>Название:</b> <?= $item['name'] ?></p>

    <p><b>Производитель:</b>
        <?= $item['manufacturer_name'] ?? '—' ?>
    </p>

    <p><b>Цена:</b> <?= $item['price'] ?></p>

    <p><b>Описание:</b> <?= $item['description'] ?></p>

    <p><b>Количество на складе:</b>
        <?= $item['quantity'] ?? 0 ?>
    </p>

    <form action="/update_product" method="POST">
        <input type="hidden" name="id" value="<?= $item['id'] ?>">
        <button type="submit">Обновить</button>
    </form>

    <form action="/delete_prod" method="POST">
        <input type="hidden" name="id" value="<?= $item['id'] ?>">
        <input type="hidden" name="return_url" value="<?= $_SERVER['REQUEST_URI'] ?>">
        <button type="submit">Удалить</button>
    </form>

    <p>------------------------------------------</p>

<?php } ?>

</body>
</html>