<?php 

// Biến môi trường, dùng chung toàn hệ thống
// Khai báo dưới dạng HẰNG SỐ để không phải dùng $GLOBALS

define('BASE_URL'       , 'http://localhost/Du_an_1/Du-an-1-master/');
define('BASE_URL_ADMIN' , 'http://localhost/Du_an_1/Du-an-1-master/?act=admin');

define('DB_HOST'    , 'localhost');
define('DB_PORT'    , 3306);
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'du_an_1');

define('PATH_ROOT'    , __DIR__ . '/../');
