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
    $seller_products = tovar::seller_product_filtr();
    $classes = tovar::filtr();
    $prod_id = $_GET['id'];  
    $prod_get_info = (tovar::get_info($prod_id)) -> fetch_assoc();
    ?>

    <form action="/update_prod" method = "POST">
        <input type="hidden" name ='id' value="<?=$prod_id?>">
        <input type="text" name='name'  placeholder="Название" value= "<?=$prod_get_info['name']?>">
        <input type="text" name='manufacturers'  placeholder="Производитель" value= "<?=$prod_get_info['brand']?>">
        <input type="text" name='price' placeholder="Цена" value= "<?=$prod_get_info['price']?>">
        <select name="class">
            <?foreach($classes as $item){?>
                <option value="<?=$item['id']?>"><?=$item['name']?></option>
            <?}?>
        </select>
        <button>Обновить</button>
        
    </form>
</body>
</html>