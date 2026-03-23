<?php
namespace utils\myController;

class Router{
    public static $list=[];

    public static function MyGet($url,$namepages){
        self::$list[]=[
            'url'=>$url,
            'namepages'=>$namepages
        ];
    }
    public static function MyPost($url, $class, $method){
        self::$list[]=[
            'url'=>$url,
            'class'=>$class,
            'method'=>$method
        ];
    }

    public static function Content(){
        $rout=$_GET['rout']??'';
        foreach(self::$list as $item){
            if('/'.$rout===$item['url']){
                if($_SERVER['REQUEST_METHOD']==='POST'){
                    $class=new $item['class'];
                    $method=$item['method'];
                    $class->$method();
                die();    
                }else{
                    require_once __DIR__ .'./../../../view/'.$item['namepages'].'/index.php';
                    die();
                }
            }
        }
    }
    
}