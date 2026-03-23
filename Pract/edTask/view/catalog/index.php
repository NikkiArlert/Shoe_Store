<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <?

    use controller\tovar;

    $product = tovar::product();
    $filtr = tovar::filtr();

    if ($_SESSION['user']['role'] == 1 || $_SESSION['user']['role'] == 2) { ?>
        <input type="text" id="search" placeholder="Поиск...">

        <select id="brand">
            <option value="">Все бренды</option>
            <? foreach ($filtr as $item) { ?>
                <option value="<?= $item['brand'] ?>"><?= $item['brand'] ?></option>
            <? } ?>
        </select>

        <select id="sort">
            <option value="">Без сортировки</option>
            <option value="price_asc">Цена ↓</option>
            <option value="price_desc">Цена ↑</option>
            <option value="name_asc">Название А-Я</option>
            <option value="name_desc">Название Я-А</option>
        </select>
    <?    } ?>
    <br></br>


    <div id="results">
        <? foreach ($product as $item) { ?>
            <p>Название: <?= $item['name'] ?></p>
            <p>Бренд: <?= $item['manufacturer_id'] ?></p>
            <p>Цена: <?= $item['prise'] ?></p>
            <button>Заказать</button>
            <hr>
        <? } ?>
    </div>

    <form action="/">
        <button type="submit">Главная</button>
    </form>

    <script>
        let params = {
            search: '',
            brand: '',
            sort: ''
        };

        function loadData() {
            fetch(`?search=${params.search}&brand=${params.brand}&sort=${params.sort}`)
                .then(res => res.text())
                .then(data => {
                    let parser = new DOMParser();
                    let doc = parser.parseFromString(data, 'text/html');
                    document.getElementById('results').innerHTML =
                        doc.getElementById('results').innerHTML;
                });
        }

        // поиск
        document.getElementById('search').addEventListener('input', function(e) {
            params.search = e.target.value;
            loadData();
        });

        // фильтр
        document.getElementById('brand').addEventListener('change', function(e) {
            params.brand = e.target.value;
            loadData();
        });

        // сортировка
        document.getElementById('sort').addEventListener('change', function(e) {
            params.sort = e.target.value;
            loadData();
        });
    </script>

</body>

</html>