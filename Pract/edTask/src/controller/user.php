<?php
namespace controller;

use services\Connect;

class info{

    public static function reg(){
        $connect = Connect::connect();

        $login = $_POST['login'];
        $email = $_POST['email'];
        $password = $_POST['passwor'];

        $user = $connect->query("SELECT * FROM users WHERE email = '$email'");
        
        if(mysqli_num_rows($user) == 0){

            $connect->query("INSERT INTO users (`login`, `password`, `email`, `role_id`) VALUES ('$login', '$password', '$email', '1')");
            
            $_SESSION['user'] = [
                'email' => $email,
                'role' => 1,
                'login' => $login
            ];
            #var_dump($connect); die();
            header("Location:/");

        } else {
            $_SESSION['ms'] = "Такой пользователь уже есть";
            header("Location:/registr");
        }
        
    }

    public static function logut(){
        unset($_SESSION['user']);
        header("Location:/");
    }

    public static function aut(){
        $connect = Connect::connect();

        $login = $_POST['login'];
        $password = $_POST['pass'];

        $user = $connect->query("SELECT `id`, `login`, `email`, `password`, `role_id` FROM users WHERE `login` = '$login'");

        if(mysqli_num_rows($user) == 1){

            $data = $user->fetch_assoc();

            if($data['password'] == $password){

                $_SESSION['user'] = [
                    'email' => $data['email'],
                    'role' => $data['role_id'],
                    'login' => $data['login']
                ];

                header("Location:/");

            } else {
                echo "Неверный логин или пароль";
            }

        } else {
            $_SESSION['ms'] = "Пользователь не найден";
            header("Location:/auntification");
        }
    }

}