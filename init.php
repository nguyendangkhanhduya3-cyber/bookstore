<?php
require '/var/www/html/config/config.php';
for ($i=0;$i<40;$i++) {
    try {
        $db=new PDO('mysql:host='.HOST.';port='.DB_PORT.';dbname='.DB_NAME.';charset=utf8mb4',DB_USER,DB_PASS);
        break;
    } catch (PDOException $e) { sleep(2); }
}
if (!isset($db)) {fwrite(STDERR,"Check the five MYSQL variables.\n"); exit(1);}
$db->exec(file_get_contents('/app/seed.sql'));
if (!$db->query('SELECT COUNT(*) FROM book')->fetchColumn()) exit(1);
