<?php
$host = 'localhost';
$port = 3306;
$dbName = 'product_db';
$username = 'root';
$password = '';

try {
    $pdo = new PDO(
        "mysql:host={$host};port={$port};charset=utf8mb4",
        $username,
        $password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `{$dbName}`");

    // Create Pets table
    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS pets (
            pet_id VARCHAR(50) PRIMARY KEY,
            pet_name VARCHAR(150) NOT NULL,
            pet_type VARCHAR(100) NOT NULL,
            description TEXT NULL,
            color VARCHAR(80) NOT NULL,
            is_deleted TINYINT(1) DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )'
    );

    // Safely attempt to add is_deleted column if the table was created previously without it
    try {
        $pdo->exec("ALTER TABLE pets ADD COLUMN is_deleted TINYINT(1) DEFAULT 0");
    } catch (PDOException $e) {
        // Column already exists, ignore error
    }

    // Create Products table with an auto-incrementing primary key
    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS products (
            product_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
            product_name VARCHAR(150) NOT NULL,
            price DECIMAL(10,2) NOT NULL,
            stock INT NOT NULL DEFAULT 0,
            description TEXT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ,PRIMARY KEY (product_id)
        )'
    );

    try {
        $pdo->exec("ALTER TABLE products MODIFY product_id INT UNSIGNED NOT NULL AUTO_INCREMENT");
    } catch (PDOException $e) {
        // Table already matches the desired schema or cannot be altered safely.
    }

} catch (PDOException $exception) {
    die('Database connection failed. Check XAMPP MySQL is running. Error: ' . $exception->getMessage());
}
?>