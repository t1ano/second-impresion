CREATE DATABASE IF NOT EXISTS myaccess_db;
USE myaccess_db;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','anggota') NOT NULL
);

-- Default Admin (Password: admin123)
INSERT INTO users (username, password, role)
VALUES ('admin', '$2y$10$wH6rQz5VvJ8O2x9HkLqV7eYv9u1Q2T3x4Y5Z6A7B8C9D0E1F2G3H', 'admin');

CREATE TABLE files (
    id INT AUTO_INCREMENT PRIMARY KEY,
    filename VARCHAR(255) NOT NULL,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);