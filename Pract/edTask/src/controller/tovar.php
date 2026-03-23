<?php

namespace controller;

use services\Connect;

class tovar
{
    public static function product()
    {
        $connect = Connect::connect();

        $search = $_GET['search'] ?? null;
        $sort = $_GET['sort'] ?? null;

        $sql = "SELECT id, name, description, prise FROM products WHERE 1";

        if (!empty($search)) {
            $search = $connect->real_escape_string($search);
            $sql .= " AND (
                name LIKE '%$search%' OR
                description LIKE '%$search%'
            )";
        }

        if ($sort == 'price_asc') {
            $sql .= " ORDER BY prise ASC";
        } elseif ($sort == 'price_desc') {
            $sql .= " ORDER BY prise DESC";
        } elseif ($sort == 'name_asc') {
            $sql .= " ORDER BY name COLLATE utf8mb4_unicode_ci ASC";
        } elseif ($sort == 'name_desc') {
            $sql .= " ORDER BY name COLLATE utf8mb4_unicode_ci DESC";
        } else {
            $sql .= " ORDER BY id DESC";
        }

        $result = $connect->query($sql);

        if(!$result){
            die("Ошибка SQL: " . $connect->error);
        }

        return $result;
    }

    public static function filtr()
    {
        $connect = Connect::connect();

        return $connect->query("SELECT id, name FROM suppliers");
    }

    public static function seller_product_filtr()
    {
        $connect = Connect::connect();

    return $connect->query("
        SELECT 
    p.id,
    p.name,
    p.description,
    p.prise AS price,
    m.name AS manufacturer_name,
    st.quantity
    FROM products p
    LEFT JOIN stock st ON st.product_id = p.id
    LEFT JOIN manufacturers m ON m.id = p.manufacturer_id
    ");
    }

    public static function add_product()
    {
        $connect = Connect::connect();

        $name = $_POST['name'];
        $description = $_POST['description'];
        $price = $_POST['price'];
        $manufacturer_id = (int)$_POST['manufacturer_id'];

        $res = $connect->query("SELECT MAX(id) as max_id FROM products");
        $row = $res->fetch_assoc();
        $new_id = $row['max_id'] + 1;

        $sql = "
        INSERT INTO products (id, name, description, prise, manufacturer_id)
        VALUES ('$new_id', '$name', '$description', '$price','$manufacturer_id')
        ";

        if(!$connect->query($sql)){
            die("Ошибка SQL: " . $connect->error);
        }

        header("Location:/my_products");
    }

    public static function update_prod()
    {
        $connect = Connect::connect();

        $name = $_POST['name'];
        $description = $_POST['description'];
        $price = $_POST['price'];
        $discount = $_POST['discount'];
        $category = $_POST['category'];
        $manufacturer = $_POST['manufacturer'];
        $supplier = $_POST['supplier'];
        $unit = $_POST['unit'];
        $quantity = $_POST['quantity'];
        $id = $_POST['id'];

        $connect->query("
        UPDATE products SET 
            name = '$name',
            description = '$description',
            prise = '$price',
            discount = '$discount',
            category_id = '$category',
            manufacturer_id = '$manufacturer',
            supplier_id = '$supplier',
            unit_id = '$unit'
        WHERE id = '$id'
        ");

        $connect->query("
        UPDATE stock 
        SET quantity = '$quantity'
        WHERE product_id = '$id'
        ");

        header("Location:/my_products");
    }

    public static function get_info($product_id)
    {
        $connect = Connect::connect();

        return $connect->query("
        SELECT 
            p.*,
            st.quantity
        FROM products p
        LEFT JOIN stock st ON st.product_id = p.id
        WHERE p.id = '$product_id'
        ");
    }

    public static function delete_prod()
    {
        $connect = Connect::connect();
        $id = $_POST['id'];

        $connect->query("DELETE FROM stock WHERE product_id = '$id'");
        $connect->query("DELETE FROM products WHERE id = '$id'");

        header("Location:/my_products");
    }
}