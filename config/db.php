<?php
// config/db.php

$host = 'localhost'; // cPanel mein ye hamesha 'localhost' hi rehta hai
$db   = 'u752056606_clubosof_main'; // cPanel username aage lagta hai, dhyan rakhein
$user = 'u752056606_clubosof_main';
$pass = 'Admin@#$0069'; // Jo password aapne cPanel mein banaya tha
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    // Agar DB connect nahi hoga, toh ab blank screen ki jagah ye error likha aayega
    die("Database Connection Failed: " . $e->getMessage());
}
?>