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

    $order = Adm::one_order();
    ?>

    <form method="POST" action="/update_order">

        <input type="hidden" name="id" value="<?= $order['id'] ?>">

        <select name="status">
            <option <?= $order['status'] == 'В обработке' ? 'selected' : '' ?>>В обработке</option>
            <option <?= $order['status'] == 'Доставляется' ? 'selected' : '' ?>>Доставляется</option>
            <option <?= $order['status'] == 'Выдан' ? 'selected' : '' ?>>Выдан</option>
        </select>

        <input type="text" name="address" value="<?= $order['pvz'] ?>">

        <input type="date" name="date_order" value="<?= $order['order_date'] ?>">
        <input type="date" name="date_delivery" value="<?= $order['delivery_date'] ?>">

        <button>Сохранить</button>
    </form>
</body>

</html>