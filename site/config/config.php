<?php
define('ROOT', dirname(__DIR__));
define('HOST', getenv('MYSQLHOST'));
define('DB_PORT', getenv('MYSQLPORT') ?: 3306);
define('DB_NAME', getenv('MYSQLDATABASE'));
define('DB_USER', getenv('MYSQLUSER'));
define('DB_PASS', getenv('MYSQLPASSWORD'));
define('BASE_URL', '/');
