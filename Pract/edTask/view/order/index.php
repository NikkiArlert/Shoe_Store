<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?

    use controller\Adm;

    $orders = Adm::orders();
    ?>

    <h1>Заказы</h1>

    <? if ($_SESSION['user']['role'] == 2 || 1) { ?>
        <a href="/add_orders">Добавить заказ</a>
    <? } ?>

    <? foreach ($orders as $item) { ?>
        <div>
            <p>Артикул: <?= $item['id'] ?></p>
            <p>Статус: <?= $item['status'] ?></p>
            <p>Дата заказа: <?= $item['order_date'] ?></p>

            <? if ($_SESSION['user']['role'] == 0) { ?>
                <a href="/edit_orders?id=<?= $item['id'] ?>">Редактировать</a>

                <form method="POST" action="/delete_order">
                    <input type="hidden" name="id" value="<?= $item['id'] ?>">
                    <button>Удалить</button>
                </form>
            <? } ?>
        </div>
        <hr>
    <? } ?>
    <a href="/">Главная</a>
</body>

</html>