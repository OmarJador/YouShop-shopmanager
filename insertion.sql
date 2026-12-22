-- Active: 1797354237434@@127.0.0.1@3306@shopmanager
-- 1. Categories (ids 1 to 5)
INSERT INTO categories (nom, description) VALUES
('Informatique', 'Ordinateurs et périphériques'),
('Téléphonie', 'Smartphones et accessoires'),
('Audio', 'Casques, écouteurs et enceintes'),
('Gaming', 'Équipements pour les joueurs'),
('Maison connectée', 'Objets intelligents pour la maison');
SELECT * FROM categories;

-- 2. Tags (ids 1 to 5)
INSERT INTO tags (nom) VALUES
('Nouveau'), ('Promo'), ('Best-seller'), ('Sans fil'), ('USB-C');
SELECT * FROM tags;

-- 3. Products (ids 1 to 20)
INSERT INTO produits (nom, description, prix, stock, image, id_categorie) VALUES
('PC portable 15"', 'Core i5, 16 Go de RAM, SSD 512 Go', 6499.00, 12, 'pc-portable.jpg', 1),
('Clavier mécanique', 'Clavier sans fil rétroéclairé', 549.00, 30, 'clavier.jpg', 1),
('Souris sans fil', 'Souris ergonomique 2,4 GHz', 149.00, 50, 'souris.jpg', 1),
('Écran 24"', 'Écran Full HD IPS', 1299.00, 15, 'ecran.jpg', 1),
('Smartphone 128 Go', 'Écran AMOLED 6,5 pouces', 2999.00, 20, 'smartphone.jpg', 2),
('Coque silicone', 'Coque de protection souple', 79.00, 100, 'coque.jpg', 2),
('Chargeur USB-C 30W', 'Charge rapide', 129.00, 60, 'chargeur.jpg', 2),
('Batterie externe', '10 000 mAh', 199.00, 0, 'batterie.jpg', 2),
('Casque Bluetooth', 'Réduction de bruit active', 699.00, 18, 'casque.jpg', 3),
('Écouteurs sans fil', 'Boîtier de charge inclus', 349.00, 40, 'ecouteurs.jpg', 3),
('Enceinte portable', 'Résistante à l''eau', 299.00, 25, 'enceinte.jpg', 3),
('Microphone USB-C', 'Idéal pour le streaming', 449.00, 10, 'micro.jpg', 3),
('Manette sans fil', 'Compatible PC', 399.00, 22, 'manette.jpg', 4),
('Casque gaming', 'Son surround et micro', 499.00, 14, 'casque-gaming.jpg', 4),
('Tapis de souris XL', 'Surface antidérapante', 99.00, 70, 'tapis.jpg', 4),
('Chaise gaming', 'Dossier inclinable', 1899.00, 0, 'chaise.jpg', 4),
('Ampoule connectée', 'LED multicolore Wi-Fi', 89.00, 80, 'ampoule.jpg', 5),
('Prise connectée', 'Contrôle à distance', 119.00, 45, 'prise.jpg', 5),
('Caméra de surveillance', 'Full HD avec vision nocturne', 379.00, 16, 'camera.jpg', 5),
('Thermostat connecté', 'Programmable depuis le mobile', 899.00, 8, 'thermostat.jpg', 5);
SELECT * FROM produits;

-- 4. Associer (id_produit, id_tag)
INSERT INTO associer (id_produit, id_tag) VALUES
(1,3), (2,4), (2,3), (3,4), (3,2), (4,2), (5,1), (5,5), (6,2),
(7,5), (7,3), (8,5), (9,4), (9,3), (10,4), (10,1), (10,5), (11,4),
(12,5), (13,4), (13,3), (14,2), (15,2), (16,1), (17,4), (17,1),
(18,4), (19,4), (19,2), (20,4), (20,1);
SELECT * FROM associer;