<?php
namespace services;

class Connect{
    public static function connect(){
        $connect = mysqli_connect('127.0.0.1:3306', 'root','','Shoe_Store_DB');

        return $connect;
    }
}
?>