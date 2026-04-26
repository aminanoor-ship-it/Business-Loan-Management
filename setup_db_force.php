<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', 'wersdfzxcw0ww');
define('DB_NAME', 'business_loan_management');

try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";charset=utf8mb4", DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    $pdo->exec("CREATE DATABASE IF NOT EXISTS " . DB_NAME);
    $pdo->exec("USE " . DB_NAME);
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 0;");
    
    // Drop all tables
    $tables = ['payments', 'credit_sale_items', 'credit_sales', 'products', 'customers', 'users', 'logs', 'sessions', 'settings'];
    foreach ($tables as $table) {
        $pdo->exec("DROP TABLE IF EXISTS " . $table);
    }
    
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 1;");

    $sql = file_get_contents('database/business_loan_management.sql');
    $pdo->exec($sql);
    
    echo "Database setup completed successfully.\n";
} catch (PDOException $e) {
    echo "Error setting up database: " . $e->getMessage();
}
