<?php
// Fill in your student database details before using the site.
if (PHP_SAPI === 'cli-server') {
    // Local PHP server connects through the SSH tunnel.
    $host = '127.0.0.1;port=3307';
} else {
    // The student server connects to its local MySQL server.
    $host = 'localhost';
}

$db = 'your_database_name';
$user = 'your_username';
$pass = 'your_password';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
