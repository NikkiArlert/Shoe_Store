<?
namespace controller;
use services\Connect;

class Adm{
    public static function get_sellers(){
        $connect = Connect::connect();
        $sellers = $connect->query("SELECT `id`, `email` FROM `users` WHERE `role_id` = 2");
        return $sellers;
    }

    public static function get_users(){
        $connect = Connect::connect();
        $users = $connect->query("SELECT `id`, `email` FROM `users` WHERE `role_id` = 1");
        return $users;
    }

    public static function ban_user(){
        $connect = Connect::connect();
        $id = $_POST['id'];
        $connect->query("UPDATE `users` SET `role_id` = 5 WHERE `id` = '$id'");

        header("Location:/banlist");
    }

    public static function ban_seller(){
        $connect = Connect::connect();
        $id = $_POST['id'];
        $connect->query("UPDATE `users` SET `role_id` = 5 WHERE `id` = '$id'");
        $connect->query("DELETE FROM `product` WHERE `id_user` = '$id'");

        header("Location:/banlist");
    }

    public static function orders()
    {
        $connect = Connect::connect();

        $orders = $connect->query(
            "SELECT * FROM `Orders`"
        );

        return $orders;
    }
    public static function add_order()
    {
        $connect = Connect::connect();
        $user_name = $_SESSION['user']['login'];
        $user_sql = $connect -> query("SELECT `id` FROM `users` WHERE `login` = '$user_name'")->fetch_assoc()['id'];
        $user_id = $user_sql;
        $status = $_POST['status'];
        $date_order = $_POST['date_order'];

        $connect->query(
            "INSERT INTO `Orders`(`user_id `, `status`) VALUES ('$user_id','$status')"
        );

        header("Location: /orders");
    }
    public static function delete_order()
    {
        $connect = Connect::connect();

        $id = $_POST['id'];

        $connect->query("DELETE FROM `Orders` WHERE `id` = '$id'");

        header("Location: /orders");
    }
    public static function one_order()
    {
        $connect = Connect::connect();

        $id = $_GET['id'];

        $order = $connect->query("SELECT * FROM `Orders` WHERE `id` = '$id'");

        return $order->fetch_assoc();
    }
    public static function update_order()
    {
        $connect = Connect::connect();

        $id = $_POST['id'];
        $status = $_POST['status'];
        $address = $_POST['address'];
        $date_order = $_POST['date_order'];
        $date_delivery = $_POST['date_delivery'];

        $connect->query(
            "UPDATE `Orders` SET `status`='$status',`pvz`='$address',`order_date`='$date_order',`delivery_date`='$date_delivery'
            WHERE `id`='$id'"
        );

        header("Location: /orders");
    }
}
