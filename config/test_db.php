<?php

$db = require __DIR__ . '/db.php';
// test database! Important not to run tests on production or development databases
$host = getenv('DB_HOST') ?: 'localhost';
$port = getenv('DB_PORT') ?: '3306';
$db['dsn'] = "mysql:host={$host};port={$port};dbname=yii2basic_test";

return $db;
