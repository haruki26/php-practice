<?php
function connectDatabase() {
    $dsn = "mysql:host=dev_mysql;port=3306;dbname=user104db;";
    $username = "root";
    $password = "oc@pASS2024";

    try {
        $pdo = new PDO($dsn, $username, $password);
    } catch (PDOException $e) {
        echo 'Connection failed: ' . $e->getMessage();
        exit();
    }
    return $pdo;
}
