<?php


use core\Router;

require '../vendor/autoload.php';
require '../vendor/core/libs/functions.php';// подключение нашей дебагфункции
require '../app/controller/Posts.php';


$query = trim($_SERVER['REQUEST_URI'], '/');


Router::add('/^$/', ['controller' => 'Main', 'action' => 'index']);

Router::add('#^(?P<controller>[a-z\-]+)(?:/(?P<action>[a-z\-]+))?$#i');


Router::dispatch($query);

















