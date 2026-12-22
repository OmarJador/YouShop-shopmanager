-- Active: 1797354237434@@127.0.0.1@3306@shopmanager
CREATE DATABASE IF NOT EXISTS `shopmanager` CHARACTER SET utf8mb4;
USE `shopmanager`;
CREATE TABLE `categories` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `nom` VARCHAR(100) NOT NULL UNIQUE,
  `description` TEXT NOT NULL
);
CREATE TABLE `tags` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `nom` VARCHAR(50) NOT NULL UNIQUE
);
CREATE TABLE `produits` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `nom` VARCHAR(100) NOT NULL,
  `description` TEXT NOT NULL,
  `prix` DECIMAL(10,2) NOT NULL,
  `stock` INT NOT NULL,
  `image` TEXT,
  `created_on` TIMESTAMP DEFAULT (CURRENT_TIMESTAMP),
  `id_categorie` INT NOT NULL
);
CREATE TABLE `associer` (
  `id_produit` INT,
  `id_tag` INT,
  PRIMARY KEY (`id_produit`, `id_tag`)
);
ALTER TABLE `produits` ADD FOREIGN KEY (`id_categorie`) REFERENCES `categories` (`id`);
ALTER TABLE `associer` ADD FOREIGN KEY (`id_produit`) REFERENCES `produits` (`id`) ON DELETE CASCADE;
ALTER TABLE `associer` ADD FOREIGN KEY (`id_tag`) REFERENCES `tags` (`id`) ON DELETE CASCADE;

