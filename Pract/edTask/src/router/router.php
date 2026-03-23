<?php

use utils\myController\Router;
use controller\info;
use controller\tovar;
use controller\Adm;

Router::MyGet('/','home');
Router::MyGet('/registr','reg');
Router::MyGet('/auntification', 'aut');
Router::MyGet('/catalog', 'catalog');
Router::MyGet('/my_products','seller');
Router::MyGet('/update_prod','update');
Router::MyGet('/banlist','blocked');
Router::MyGet('/orders','order');
Router::MyGet('/add_orders','add_order');
Router::MyGet('/edit_orders','update_order');

Router::MyPost('/catalog',info::class, 'catalog');
Router::MyPost('/aut',info::class, 'aut');
Router::MyPost('/reg',info::class,'reg');
Router::MyPost('/logut',info::class,'logut');
Router::MyPost('/add_product', tovar::class,'add_product');
Router::MyPost('/update_product', tovar::class, 'update_prod');
Router::MyPost('/delete_prod',tovar::class, 'delete_prod');
Router::MyPost('/ban_user', Adm::class, 'ban_user');
Router::MyPost('/ban_seller', Adm::class, 'ban_seller');
Router::MyPost('/order',Adm::class, 'order');
Router::MyPost('/add_order',Adm::class, 'add_order');
Router::MyPost('/update_order',Adm::class, 'update_order');
Router::MyPost('/delete_order',Adm::class, 'delete_order');

Router::Content();