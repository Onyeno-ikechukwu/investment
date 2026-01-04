<?php
session_start();
require "../vendor/autoloader.php";



define('APP_ROOT', dirname(__DIR__));
define('DS', DIRECTORY_SEPARATOR);
define('ROOT', 'oop_mvc_file_submission');
define('SITE_TITLE', 'bincomphptest');


$url = @explode('/', trim(parse_url($_SERVER['REQUEST_URI'])['path'], '/'))[2];
$url = empty($url) ? '/' : $url;

$requestUri = $_SERVER['REQUEST_URI'];
$method = $_SERVER['REQUEST_METHOD'];

$controller = new \app\control\FormControl;
if ($requestUri == "/investment%20site/public/save" && $method == 'POST') {
$controller -> insertData();
} else if ($requestUri == "/investment%20site/public/login" && $method == 'POST') {
$controller -> login();
} else if ($requestUri == "/investment%20site/public/invest" && $method == 'POST'){
$controller -> invest();
} else if ($requestUri == "/investment%20site/public/withdraw" && $method == 'POST'){
$controller -> withdraw();
} else if ($requestUri == "/investment%20site/public/update" && $method == 'POST'){
$controller -> deleteButton();
} else if ($requestUri == "/investment%20site/public/change" && $method == 'POST'){
$controller -> passwordReset();
}




$routes = [
    // 
    '/'=> '../classes/view/form.php',
    'dashboard'=>'../classes/view/dashboard.php',
    'form'=>'../classes/view/form.php',
    'login'=>'../classes/view/login.php',
    'admin'=>'../classes/view/admin.php',
    'change-profile'=>'../classes/view/change-profile.php',
    'change-profile-admin'=>'../classes/view/change-profile-admin.php',
    'deposit'=>'../classes/view/deposit.php',
    'invest'=>'../classes/view/invest.php',
    'pending'=>'../classes/view/pending.php',
    'withdraw'=>'../classes/view/withdraw.php',
    '404'=>'../classes/view/404.php',    
    'distroy'=>'../classes/helper/session_distroy.php',    
];



if (@in_array($routes[$url], $routes)) {
    require $routes[$url];
}else{
    require $routes['404'];
    die;
}
