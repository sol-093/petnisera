-- 1. Create the database named exactly as it is in your PHP connection string
CREATE DATABASE IF NOT EXISTS product_crud;

-- 2. Select the database to use
USE product_crud;

-- 3. Create the 'pets' table with the columns referenced in your code
CREATE TABLE IF NOT EXISTS pets (
    petID INT AUTO_INCREMENT PRIMARY KEY,
    petName VARCHAR(100) NOT NULL,
    petType VARCHAR(50) NOT NULL,
    description VARCHAR(255) NOT NULL,
    color VARCHAR(50) NOT NULL
);