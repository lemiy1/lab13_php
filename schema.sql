-- schema.sql
-- Структура базы данных для лабораторной работы №13
-- Импортируйте этот файл через phpMyAdmin (кнопка "Импорт")

CREATE DATABASE IF NOT EXISTS visitka_db CHARACTER SET utf8;
USE visitka_db;

-- таблица пользователей
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    login VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL
);

-- таблица визитных карточек
CREATE TABLE cards (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    position VARCHAR(100),
    company VARCHAR(100),
    phone VARCHAR(30),
    email VARCHAR(100),
    photo_url VARCHAR(255),
    description TEXT
);
